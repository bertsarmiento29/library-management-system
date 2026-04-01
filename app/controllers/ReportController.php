<?php
/**
 * Report Controller
 * Generate various reports
 */

class ReportController extends Controller {
    
    /**
     * Reports index
     */
    public function index() {
        $this->requireLibrarian();
        
        $this->view('reports/index');
    }
    
    /**
     * Books report
     */
    public function books() {
        $this->requireLibrarian();
        
        $categoryId = $_GET['category'] ?? '';
        $status = $_GET['status'] ?? '';
        
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($categoryId)) {
            $sql .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }
        
        if (!empty($status)) {
            $sql .= " AND b.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY b.title";
        
        $books = $this->db->select($sql, $params);
        
        $categories = $this->db->select("SELECT * FROM categories ORDER BY name");
        
        // Get stats
        $stats = [
            'total_books' => $this->db->selectOne("SELECT COUNT(*) as count FROM books")['count'],
            'total_copies' => $this->db->selectOne("SELECT SUM(quantity) as total FROM books")['total'] ?? 0,
            'available' => $this->db->selectOne("SELECT SUM(available) as total FROM books")['total'] ?? 0,
            'borrowed' => $this->db->selectOne("SELECT SUM(quantity - available) as total FROM books")['total'] ?? 0
        ];
        
        $this->view('reports/books', [
            'books' => $books,
            'categories' => $categories,
            'stats' => $stats,
            'categoryId' => $categoryId,
            'status' => $status
        ]);
    }
    
    /**
     * Borrowings report
     */
    public function borrowings() {
        $this->requireLibrarian();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-t');
        $status = $_GET['status'] ?? '';
        
        $sql = "SELECT br.*, b.title as book_title, b.author as book_author, u.name as member_name
                FROM borrowings br
                JOIN books b ON br.book_id = b.id
                JOIN users u ON br.user_id = u.id
                WHERE DATE(br.issue_date) BETWEEN ? AND ?";
        
        $params = [$startDate, $endDate];
        
        if (!empty($status)) {
            $sql .= " AND br.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY br.issue_date DESC";
        
        $borrowings = $this->db->select($sql, $params);
        
        // Stats
        $stats = [
            'total' => count($borrowings),
            'returned' => count(array_filter($borrowings, fn($b) => $b['status'] === 'returned')),
            'active' => count(array_filter($borrowings, fn($b) => in_array($b['status'], ['borrowed', 'overdue'])))
        ];
        
        $this->view('reports/borrowings', [
            'borrowings' => $borrowings,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status
        ]);
    }
    
    /**
     * Overdue report
     */
    public function overdue() {
        $this->requireLibrarian();
        
        $overdue = $this->db->select("
            SELECT br.*, b.title, b.author, b.isbn, u.name as member_name, u.email as member_email,
            DATEDIFF(CURDATE(), br.due_date) as days_overdue,
            DATEDIFF(CURDATE(), br.due_date) * " . FINE_PER_DAY . " as fine_amount
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            JOIN users u ON br.user_id = u.id
            WHERE br.status = 'borrowed' AND br.due_date < CURDATE()
            ORDER BY days_overdue DESC
        ");
        
        // Stats
        $stats = [
            'total_overdue' => count($overdue),
            'total_fine' => array_sum(array_column($overdue, 'fine_amount'))
        ];
        
        $this->view('reports/overdue', [
            'overdue' => $overdue,
            'stats' => $stats
        ]);
    }
    
    /**
     * Popular books report
     */
    public function popular() {
        $this->requireLibrarian();
        
        $limit = (int)($_GET['limit'] ?? 10);
        
        $popular = $this->db->select("
            SELECT b.*, 
            COUNT(br.id) as borrow_count,
            c.name as category_name
            FROM books b
            LEFT JOIN borrowings br ON b.id = br.book_id
            LEFT JOIN categories c ON b.category_id = c.id
            GROUP BY b.id
            HAVING borrow_count > 0
            ORDER BY borrow_count DESC
            LIMIT ?
        ", [$limit]);
        
        $this->view('reports/popular', [
            'popular' => $popular,
            'limit' => $limit
        ]);
    }
    
    /**
     * Members report
     */
    public function members() {
        $this->requireLibrarian();
        
        $members = $this->db->select("
            SELECT u.*, 
            COUNT(br.id) as total_borrowed,
            SUM(CASE WHEN br.status IN ('borrowed', 'overdue') THEN 1 ELSE 0 END) as current_borrowed,
            SUM(CASE WHEN br.status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
            FROM users u
            LEFT JOIN borrowings br ON u.id = br.user_id
            WHERE u.role_id = 3
            GROUP BY u.id
            ORDER BY total_borrowed DESC
        ");
        
        $this->view('reports/members', ['members' => $members]);
    }
    
    /**
     * Export to CSV
     */
    public function export($type) {
        $this->requireLibrarian();
        
        $filename = $type . '_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        switch ($type) {
            case 'books':
                $books = $this->db->select("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id");
                fputcsv($output, ['ID', 'ISBN', 'Title', 'Author', 'Category', 'Quantity', 'Available', 'Status']);
                foreach ($books as $book) {
                    fputcsv($output, [
                        $book['id'],
                        $book['isbn'],
                        $book['title'],
                        $book['author'],
                        $book['category_name'],
                        $book['quantity'],
                        $book['available'],
                        $book['status']
                    ]);
                }
                break;
                
            case 'borrowings':
                $borrowings = $this->db->select("
                    SELECT br.*, b.title as book_title, u.name as member_name
                    FROM borrowings br
                    JOIN books b ON br.book_id = b.id
                    JOIN users u ON br.user_id = u.id
                    ORDER BY br.issue_date DESC
                ");
                fputcsv($output, ['ID', 'Book', 'Member', 'Issue Date', 'Due Date', 'Return Date', 'Status']);
                foreach ($borrowings as $br) {
                    fputcsv($output, [
                        $br['id'],
                        $br['book_title'],
                        $br['member_name'],
                        $br['issue_date'],
                        $br['due_date'],
                        $br['return_date'] ?? '-',
                        $br['status']
                    ]);
                }
                break;
                
            case 'overdue':
                $overdue = $this->db->select("
                    SELECT br.*, b.title as book_title, u.name as member_name
                    FROM borrowings br
                    JOIN books b ON br.book_id = b.id
                    JOIN users u ON br.user_id = u.id
                    WHERE br.status = 'borrowed' AND br.due_date < CURDATE()
                    ORDER BY br.due_date ASC
                ");
                fputcsv($output, ['ID', 'Book', 'Member', 'Due Date', 'Days Overdue']);
                foreach ($overdue as $br) {
                    $daysOverdue = daysBetween($br['due_date'], date('Y-m-d'));
                    fputcsv($output, [
                        $br['id'],
                        $br['book_title'],
                        $br['member_name'],
                        $br['due_date'],
                        $daysOverdue
                    ]);
                }
                break;
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Fines report
     */
    public function fines() {
        $this->requireLibrarian();
        
        $fines = $this->db->select("
            SELECT f.*, b.title as book_title, u.name as member_name, br.issue_date, br.due_date, br.return_date
            FROM fines f
            JOIN borrowings br ON f.borrowing_id = br.id
            JOIN books b ON br.book_id = b.id
            JOIN users u ON br.user_id = u.id
            ORDER BY f.created_at DESC
        ");
        
        $stats = [
            'total_unpaid' => $this->db->selectOne("SELECT SUM(amount) as total FROM fines WHERE status = 'unpaid'")['total'] ?? 0,
            'total_paid' => $this->db->selectOne("SELECT SUM(amount) as total FROM fines WHERE status = 'paid'")['total'] ?? 0
        ];
        
        $this->view('reports/fines', ['fines' => $fines, 'stats' => $stats]);
    }
}
