<?php
/**
 * Dashboard Controller
 * Main dashboard with statistics
 */

class DashboardController extends Controller {
    
    /**
     * Index - Dashboard
     */
    public function index() {
        $this->requireLogin();
        
        // Redirect members to member dashboard
        if (getUserRole() === 'member') {
            $this->redirect(APP_URL . '/member/dashboard');
        }
        
        // Get statistics
        $stats = $this->getStatistics();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        // Get overdue books count
        $overdueCount = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE status = 'borrowed' AND due_date < CURDATE()
        ")['count'];
        
        // Get recent borrowings
        $recentBorrowings = $this->db->select("
            SELECT b.title, b.author, u.name as member_name, br.issue_date, br.due_date, br.status
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            JOIN users u ON br.user_id = u.id
            ORDER BY br.created_at DESC
            LIMIT 10
        ");
        
        $this->view('dashboard/index', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'overdueCount' => $overdueCount,
            'recentBorrowings' => $recentBorrowings
        ]);
    }
    
    /**
     * Get dashboard statistics
     */
    private function getStatistics() {
        $stats = [];
        
        // Total books
        $stats['total_books'] = $this->db->selectOne("SELECT SUM(quantity) as total FROM books")['total'] ?? 0;
        
        // Available books
        $stats['available_books'] = $this->db->selectOne("SELECT SUM(available) as total FROM books")['total'] ?? 0;
        
        // Total members (role_id = 3 for members)
        $stats['total_members'] = $this->db->selectOne("SELECT COUNT(*) as count FROM users WHERE role_id = 3")['count'] ?? 0;
        
        // Currently borrowed
        $stats['borrowed_books'] = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE status IN ('borrowed', 'overdue')
        ")['count'] ?? 0;
        
        // Overdue
        $stats['overdue_books'] = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE status = 'borrowed' AND due_date < CURDATE()
        ")['count'] ?? 0;
        
        // Total fines
        $stats['total_fines'] = $this->db->selectOne("
            SELECT COALESCE(SUM(amount), 0) as total 
            FROM fines 
            WHERE status = 'unpaid'
        ")['total'] ?? 0;
        
        // Categories count
        $stats['categories'] = $this->db->selectOne("SELECT COUNT(*) as count FROM categories")['count'] ?? 0;
        
        return $stats;
    }
    
    /**
     * Get recent activities
     */
    private function getRecentActivities() {
        return $this->db->select("
            SELECT al.*, u.name as user_name
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT 10
        ");
    }
}
