<?php
/**
 * Borrowing Controller
 * Book issue and return management
 */

class BorrowingController extends Controller {
    
    /**
     * List all borrowings
     */
    public function index() {
        $this->requireLibrarian();
        
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        
        $sql = "SELECT br.*, b.title as book_title, b.author as book_author, u.name as member_name, u.email as member_email
                FROM borrowings br
                JOIN books b ON br.book_id = b.id
                JOIN users u ON br.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($status)) {
            if ($status === 'overdue') {
                $sql .= " AND br.status = 'borrowed' AND br.due_date < CURDATE()";
            } else {
                $sql .= " AND br.status = ?";
                $params[] = $status;
            }
        }
        
        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge([$searchTerm, $searchTerm], $params);
        }
        
        // Get total count
        $countSql = preg_replace('/SELECT br\.\*/', 'SELECT COUNT(*) as count', $sql, 1);
        $total = $this->db->selectOne($countSql, $params)['count'] ?? 0;
        
        // Add pagination
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        $sql .= " ORDER BY br.created_at DESC LIMIT " . ITEMS_PER_PAGE . " OFFSET " . $offset;
        
        $borrowings = $this->db->select($sql, $params);
        
        // Add overdue status to each record
        foreach ($borrowings as &$br) {
            if ($br['status'] === 'borrowed' && strtotime($br['due_date']) < strtotime(date('Y-m-d'))) {
                $br['status'] = 'overdue';
            }
        }
        
        $this->view('borrowings/index', [
            'borrowings' => $borrowings,
            'total' => $total,
            'page' => $page,
            'status' => $status,
            'search' => $search
        ]);
    }
    
    /**
     * Issue book form
     */
    public function issue() {
        $this->requireLibrarian();
        
        // Get available books
        $books = $this->db->select("
            SELECT b.*, c.name as category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.available > 0 AND b.status = 'available'
            ORDER BY b.title
        ");
        
        // Get active members
        $members = $this->db->select("
            SELECT * FROM users 
            WHERE role_id = 3 AND status = 'active'
            ORDER BY name
        ");
        
        $this->view('borrowings/issue', [
            'books' => $books,
            'members' => $members
        ]);
    }
    
    /**
     * Process book issue
     */
    public function storeIssue() {
        $this->requireLibrarian();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        $data = $this->sanitize($_POST);
        
        // Validate
        if (empty($data['book_id'])) {
            $this->setMessage('Please select a book', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        if (empty($data['user_id'])) {
            $this->setMessage('Please select a member', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        // Check book availability
        $book = $this->db->selectOne("SELECT * FROM books WHERE id = ?", [$data['book_id']]);
        
        if (!$book || $book['available'] < 1) {
            $this->setMessage('Book is not available', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        // Check member status
        $member = $this->db->selectOne("SELECT * FROM users WHERE id = ?", [$data['user_id']]);
        
        if (!$member || $member['status'] !== 'active') {
            $this->setMessage('Member is not active', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        // Check member's borrow limit
        $currentBorrowed = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE user_id = ? AND status IN ('borrowed', 'overdue')
        ", [$data['user_id']])['count'];
        
        if ($currentBorrowed >= MAX_BOOKS_PER_USER) {
            $this->setMessage('Member has reached maximum book limit (' . MAX_BOOKS_PER_USER . ')', 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
        
        // Calculate due date
        $loanDays = $data['loan_days'] ?? DEFAULT_LOAN_DAYS;
        $issueDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime("+{$loanDays} days"));
        
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Create borrowing record
            $borrowingId = $this->db->insert('borrowings', [
                'user_id' => $data['user_id'],
                'book_id' => $data['book_id'],
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
                'status' => 'borrowed'
            ]);
            
            // Update book availability
            $this->db->query("UPDATE books SET available = available - 1 WHERE id = ?", [$data['book_id']]);
            
            // Update book's status if no copies available
            $this->db->query("
                UPDATE books 
                SET status = 'unavailable' 
                WHERE id = ? AND available = 0
            ", [$data['book_id']]);
            
            $this->db->commit();
            
            logActivity(getUserId(), 'book_issued', 'Issued book ID: ' . $data['book_id'] . ' to user ID: ' . $data['user_id']);
            
            $this->setMessage('Book issued successfully', 'success');
            $this->redirect(APP_URL . '/borrowings');
            
        } catch (Exception $e) {
            $this->db->rollback();
            $this->setMessage('Failed to issue book: ' . $e->getMessage(), 'error');
            $this->redirect(APP_URL . '/borrowings/issue');
        }
    }
    
    /**
     * Return book form
     */
    public function returnBook() {
        $this->requireLibrarian();
        
        // Get borrowed books
        $borrowed = $this->db->select("
            SELECT br.*, b.title as book_title, b.author as book_author, u.name as member_name, u.email as member_email
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            JOIN users u ON br.user_id = u.id
            WHERE br.status IN ('borrowed', 'overdue')
            ORDER BY br.due_date ASC
        ");
        
        // Add days overdue to each record
        foreach ($borrowed as &$br) {
            if (strtotime($br['due_date']) < strtotime(date('Y-m-d'))) {
                $br['days_overdue'] = daysBetween($br['due_date'], date('Y-m-d'));
                $br['fine'] = $br['days_overdue'] * FINE_PER_DAY;
            } else {
                $br['days_overdue'] = 0;
                $br['fine'] = 0;
            }
        }
        
        $this->view('borrowings/return', ['borrowed' => $borrowed]);
    }
    
    /**
     * Process return
     */
    public function processReturn($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Borrowing ID required', 'error');
            $this->redirect(APP_URL . '/borrowings/returnBook');
        }
        
        // Get borrowing record
        $borrowing = $this->db->selectOne("SELECT * FROM borrowings WHERE id = ?", [$id]);
        
        if (!$borrowing) {
            $this->setMessage('Borrowing record not found', 'error');
            $this->redirect(APP_URL . '/borrowings/returnBook');
        }
        
        if ($borrowing['status'] === 'returned') {
            $this->setMessage('Book already returned', 'error');
            $this->redirect(APP_URL . '/borrowings/returnBook');
        }
        
        // Calculate fine if overdue
        $fine = 0;
        $returnDate = date('Y-m-d');
        
        if (strtotime($borrowing['due_date']) < strtotime($returnDate)) {
            $daysOverdue = daysBetween($borrowing['due_date'], $returnDate);
            $fine = $daysOverdue * FINE_PER_DAY;
            
            // Update status to overdue if not already
            if ($borrowing['status'] !== 'overdue') {
                $this->db->update('borrowings', ['status' => 'overdue'], 'id = :id', ['id' => $id]);
            }
        }
        
        // Begin transaction
        $this->db->beginTransaction();
        
        try {
            // Update borrowing record
            $this->db->update('borrowings', [
                'status' => 'returned',
                'return_date' => $returnDate
            ], 'id = :id', ['id' => $id]);
            
            // Update book availability
            $this->db->query("UPDATE books SET available = available + 1 WHERE id = ?", [$borrowing['book_id']]);
            
            // Update book's status if copies available
            $this->db->query("
                UPDATE books 
                SET status = 'available' 
                WHERE id = ? AND available > 0
            ", [$borrowing['book_id']]);
            
            // Create fine record if overdue
            if ($fine > 0) {
                $this->db->insert('fines', [
                    'borrowing_id' => $id,
                    'amount' => $fine,
                    'status' => 'unpaid'
                ]);
            }
            
            $this->db->commit();
            
            logActivity(getUserId(), 'book_returned', 'Returned book ID: ' . $borrowing['book_id'] . ' Fine: $' . $fine);
            
            $fineMessage = $fine > 0 ? " (Fine: $" . number_format($fine, 2) . ")" : "";
            $this->setMessage('Book returned successfully' . $fineMessage, $fine > 0 ? 'warning' : 'success');
            $this->redirect(APP_URL . '/borrowings');
            
        } catch (Exception $e) {
            $this->db->rollback();
            $this->setMessage('Failed to process return: ' . $e->getMessage(), 'error');
            $this->redirect(APP_URL . '/borrowings/returnBook');
        }
    }
    
    /**
     * My borrowings (for members)
     */
    public function myBooks() {
        $this->requireLogin();
        
        $userId = getUserId();
        
        // Get current borrowings
        $current = $this->db->select("
            SELECT br.*, b.title, b.author, b.isbn
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ? AND br.status IN ('borrowed', 'overdue')
            ORDER BY br.due_date ASC
        ", [$userId]);
        
        // Add overdue info
        foreach ($current as &$br) {
            if (strtotime($br['due_date']) < strtotime(date('Y-m-d'))) {
                $br['is_overdue'] = true;
                $br['days_overdue'] = daysBetween($br['due_date'], date('Y-m-d'));
            }
        }
        
        // Get history
        $history = $this->db->select("
            SELECT br.*, b.title, b.author
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ? AND br.status = 'returned'
            ORDER BY br.return_date DESC
            LIMIT 20
        ", [$userId]);
        
        // Stats
        $stats = [
            'current' => count($current),
            'total_borrowed' => $this->db->selectOne("
                SELECT COUNT(*) as count FROM borrowings WHERE user_id = ?", [$userId]
            )['count'],
            'returned' => $this->db->selectOne("
                SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND status = 'returned'", [$userId]
            )['count']
        ];
        
        $this->view('borrowings/mybooks', [
            'current' => $current,
            'history' => $history,
            'stats' => $stats
        ]);
    }
    
    /**
     * Pay fine (placeholder)
     */
    public function payFine($id) {
        $this->requireLibrarian();
        
        // Mark fine as paid
        $this->db->update('fines', ['status' => 'paid'], 'id = :id', ['id' => $id]);
        
        $this->setMessage('Fine marked as paid', 'success');
        $this->redirect(APP_URL . '/borrowings');
    }
}
