<?php
/**
 * Member Model
 * Handles user/member operations
 */

class Member {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get member by ID
     */
    public function getMemberById($id) {
        return $this->db->selectOne("
            SELECT u.*, r.name as role_name 
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id 
            WHERE u.id = ?
        ", [$id]);
    }
    
    /**
     * Get member stats
     */
    public function getMemberStats($userId) {
        $totalBorrowed = $this->db->selectOne("
            SELECT COUNT(*) as count FROM borrowings WHERE user_id = ?
        ", [$userId])['count'] ?? 0;
        
        $currentBorrowed = $this->db->selectOne("
            SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND status IN ('borrowed', 'overdue')
        ", [$userId])['count'] ?? 0;
        
        $overdue = $this->db->selectOne("
            SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND status = 'overdue'
        ", [$userId])['count'] ?? 0;
        
        $totalFines = $this->db->selectOne("
            SELECT COALESCE(SUM(amount), 0) as total FROM fines WHERE user_id = ?
        ", [$userId])['total'] ?? 0;
        
        return [
            'total_borrowed' => $totalBorrowed,
            'current_borrowed' => $currentBorrowed,
            'overdue' => $overdue,
            'total_fines' => $totalFines
        ];
    }
    
    /**
     * Get recent activity
     */
    public function getRecentActivity($userId, $limit = 10) {
        return $this->db->select("
            SELECT br.*, b.title, b.author, b.cover_image
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ?
            ORDER BY br.created_at DESC
            LIMIT {$limit}
        ", [$userId]);
    }
    
    /**
     * Get available books
     */
    public function getAvailableBooks($search = '', $categoryId = '', $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.available > 0 AND b.status = 'available'";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($categoryId)) {
            $sql .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }
        
        $countSql = str_replace('SELECT b.*, c.name as category_name', 'SELECT COUNT(*) as count', $sql);
        $total = $this->db->selectOne($countSql, $params)['count'] ?? 0;
        
        $sql .= " ORDER BY b.title ASC LIMIT {$perPage} OFFSET {$offset}";
        
        $books = $this->db->select($sql, $params);
        
        return [
            'books' => $books,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Get user's borrowed books
     */
    public function getMyBooks($userId, $status = '') {
        $sql = "SELECT br.*, b.title, b.author, b.cover_image, b.isbn, c.name as category_name
                FROM borrowings br
                JOIN books b ON br.book_id = b.id
                LEFT JOIN categories c ON b.category_id = c.id
                WHERE br.user_id = ?";
        
        $params = [$userId];
        
        if (!empty($status)) {
            $sql .= " AND br.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY br.created_at DESC";
        
        return $this->db->select($sql, $params);
    }
    
    /**
     * Borrow a book
     */
    public function borrowBook($userId, $bookId) {
        // Check if book is available
        $book = $this->db->selectOne("SELECT * FROM books WHERE id = ? AND available > 0", [$bookId]);
        
        if (!$book) {
            return ['success' => false, 'message' => 'Book not available'];
        }
        
        // Check if user already has this book borrowed
        $existing = $this->db->selectOne("
            SELECT id FROM borrowings 
            WHERE user_id = ? AND book_id = ? AND status IN ('borrowed', 'overdue')
        ", [$userId, $bookId]);
        
        if ($existing) {
            return ['success' => false, 'message' => 'You already have this book'];
        }
        
        // Check max borrow limit
        $currentCount = $this->db->selectOne("
            SELECT COUNT(*) as count FROM borrowings 
            WHERE user_id = ? AND status IN ('borrowed', 'overdue')
        ", [$userId])['count'] ?? 0;
        
        if ($currentCount >= MAX_BOOKS_PER_USER) {
            return ['success' => false, 'message' => 'You have reached maximum borrow limit'];
        }
        
        // Create borrowing record
        $issueDate = date('Y-m-d');
        $dueDate = calculateDueDate(DEFAULT_LOAN_DAYS);
        
        $borrowingId = $this->db->insert('borrowings', [
            'user_id' => $userId,
            'book_id' => $bookId,
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'status' => 'borrowed'
        ]);
        
        // Reduce available count
        $this->db->update('books', 
            ['available' => $book['available'] - 1],
            'id = :id',
            ['id' => $bookId]
        );
        
        return ['success' => true, 'message' => 'Book borrowed successfully!', 'borrowing_id' => $borrowingId];
    }
    
    /**
     * Return a book
     */
    public function returnBook($borrowingId, $userId) {
        // Get borrowing record
        $borrowing = $this->db->selectOne("
            SELECT * FROM borrowings WHERE id = ? AND user_id = ? AND status IN ('borrowed', 'overdue')
        ", [$borrowingId, $userId]);
        
        if (!$borrowing) {
            return ['success' => false, 'message' => 'Borrowing record not found'];
        }
        
        // Check if overdue
        $dueDate = strtotime($borrowing['due_date']);
        $today = strtotime(date('Y-m-d'));
        $isOverdue = $today > $dueDate;
        
        // Update borrowing status
        $this->db->update('borrowings',
            [
                'status' => 'returned',
                'return_date' => date('Y-m-d')
            ],
            'id = :id',
            ['id' => $borrowingId]
        );
        
        // Increase available count
        $book = $this->db->selectOne("SELECT available FROM books WHERE id = ?", [$borrowing['book_id']]);
        $this->db->update('books',
            ['available' => $book['available'] + 1],
            'id = :id',
            ['id' => $borrowing['book_id']]
        );
        
        // Calculate fine if overdue
        $fine = 0;
        if ($isOverdue) {
            $daysLate = ceil(($today - $dueDate) / 86400);
            $fine = $daysLate * FINE_PER_DAY;
            
            $this->db->insert('fines', [
                'user_id' => $userId,
                'borrowing_id' => $borrowingId,
                'amount' => $fine,
                'status' => 'unpaid'
            ]);
        }
        
        return [
            'success' => true,
            'message' => $isOverdue ? "Book returned! Fine: ₱" . number_format($fine, 2) : "Book returned successfully!",
            'fine' => $fine
        ];
    }
    
    /**
     * Get user fines
     */
    public function getMyFines($userId) {
        return $this->db->select("
            SELECT f.*, b.title, br.due_date, br.return_date
            FROM fines f
            JOIN borrowings br ON f.borrowing_id = br.id
            JOIN books b ON br.book_id = b.id
            WHERE f.user_id = ?
            ORDER BY f.created_at DESC
        ", [$userId]);
    }
    
    /**
     * Update profile
     */
    public function updateProfile($userId, $data) {
        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? '',
            'address' => $data['address'] ?? ''
        ];
        
        return $this->db->update('users', $updateData, 'id = :id', ['id' => $userId]);
    }
    
    /**
     * Update password
     */
    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        return $this->db->update('users',
            ['password' => $hashedPassword],
            'id = :id',
            ['id' => $userId]
        );
    }
    
    /**
     * Get total available books
     */
    public function getTotalAvailableBooks() {
        return $this->db->selectOne("SELECT SUM(available) as total FROM books")['total'] ?? 0;
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        return $this->db->select("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
    }
}