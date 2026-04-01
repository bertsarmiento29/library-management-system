<?php
/**
 * Member Dashboard Controller
 * Handles member/user dashboard operations
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Member.php';

class MemberDashboardController extends Controller {
    private $memberModel;
    
    public function __construct() {
        parent::__construct();
        $this->memberModel = new Member();
    }
    
    /**
     * Member dashboard
     */
    public function dashboard() {
        $this->requireLogin();
        
        $userId = getUserId();
        
        // Get stats
        $stats = $this->memberModel->getMemberStats($userId);
        
        // Get recent activity
        $recentActivity = $this->memberModel->getRecentActivity($userId, 5);
        
        // Get total available books
        $totalBooks = $this->memberModel->getTotalAvailableBooks();
        
        $this->view('member/dashboard', [
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'totalBooks' => $totalBooks
        ]);
    }
    
    /**
     * Browse available books
     */
    public function browse() {
        $this->requireLogin();
        
        $search = $_GET['search'] ?? '';
        $categoryId = $_GET['category'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        
        $result = $this->memberModel->getAvailableBooks($search, $categoryId, $page, ITEMS_PER_PAGE);
        $categories = $this->memberModel->getCategories();
        
        $this->view('member/browse', [
            'books' => $result['books'],
            'categories' => $categories,
            'total' => $result['total'],
            'page' => $result['page'],
            'totalPages' => $result['totalPages'],
            'search' => $search,
            'categoryId' => $categoryId
        ]);
    }
    
    /**
     * Borrow a book
     */
    public function borrow($bookId) {
        $this->requireLogin();
        
        if (!is_numeric($bookId)) {
            $this->setMessage('Invalid book', 'error');
            $this->redirect(APP_URL . '/member/browse');
            return;
        }
        
        $userId = getUserId();
        $result = $this->memberModel->borrowBook($userId, $bookId);
        
        if ($result['success']) {
            logActivity($userId, 'book_borrowed', 'Borrowed book ID: ' . $bookId);
            $this->setMessage($result['message'], 'success');
        } else {
            $this->setMessage($result['message'], 'error');
        }
        
        $this->redirect(APP_URL . '/member/browse');
    }
    
    /**
     * My borrowed books
     */
    public function myBooks() {
        $this->requireLogin();
        
        $userId = getUserId();
        $status = $_GET['status'] ?? '';
        
        $myBooks = $this->memberModel->getMyBooks($userId, $status);
        $stats = $this->memberModel->getMemberStats($userId);
        
        $this->view('member/mybooks', [
            'myBooks' => $myBooks,
            'stats' => $stats
        ]);
    }
    
    /**
     * Return a book
     */
    public function returnBook($borrowingId) {
        $this->requireLogin();
        
        if (!is_numeric($borrowingId)) {
            $this->setMessage('Invalid request', 'error');
            $this->redirect(APP_URL . '/member/myBooks');
            return;
        }
        
        $userId = getUserId();
        $result = $this->memberModel->returnBook($borrowingId, $userId);
        
        if ($result['success']) {
            logActivity($userId, 'book_returned', 'Returned book ID: ' . $borrowingId);
            $this->setMessage($result['message'], $result['fine'] > 0 ? 'warning' : 'success');
        } else {
            $this->setMessage($result['message'], 'error');
        }
        
        $this->redirect(APP_URL . '/member/myBooks');
    }
    
    /**
     * My fines
     */
    public function fines() {
        $this->requireLogin();
        
        $userId = getUserId();
        $fines = $this->memberModel->getMyFines($userId);
        
        $this->view('member/fines', ['fines' => $fines]);
    }
    
    /**
     * Profile page
     */
    public function profile() {
        $this->requireLogin();
        
        $userId = getUserId();
        $user = $this->memberModel->getMemberById($userId);
        
        $this->view('member/profile', ['user' => $user]);
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/member/profile');
        }
        
        // CSRF validation
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/member/profile');
        }
        
        $userId = getUserId();
        $data = $this->sanitize($_POST);
        
        $this->memberModel->updateProfile($userId, $data);
        
        // Update session
        $_SESSION['user_name'] = $data['name'];
        
        logActivity($userId, 'profile_updated', 'Profile updated');
        
        $this->setMessage('Profile updated successfully!', 'success');
        $this->redirect(APP_URL . '/member/profile');
    }
    
    /**
     * Update password
     */
    public function updatePassword() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/member/profile');
        }
        
        // CSRF validation
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/member/profile');
        }
        
        $userId = getUserId();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $this->setMessage('All password fields are required', 'error');
            $this->redirect(APP_URL . '/member/profile');
            return;
        }
        
        if ($newPassword !== $confirmPassword) {
            $this->setMessage('New passwords do not match', 'error');
            $this->redirect(APP_URL . '/member/profile');
            return;
        }
        
        if (strlen($newPassword) < 6) {
            $this->setMessage('Password must be at least 6 characters', 'error');
            $this->redirect(APP_URL . '/member/profile');
            return;
        }
        
        // Verify current password
        $user = $this->memberModel->getMemberById($userId);
        if (!password_verify($currentPassword, $user['password'])) {
            $this->setMessage('Current password is incorrect', 'error');
            $this->redirect(APP_URL . '/member/profile');
            return;
        }
        
        // Update password
        $this->memberModel->updatePassword($userId, $newPassword);
        
        logActivity($userId, 'password_changed', 'Password changed');
        
        $this->setMessage('Password updated successfully!', 'success');
        $this->redirect(APP_URL . '/member/profile');
    }
    
    /**
     * AJAX borrow book
     */
    public function ajaxBorrow() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }
        
        $bookId = $_POST['book_id'] ?? 0;
        $userId = getUserId();
        
        $result = $this->memberModel->borrowBook($userId, $bookId);
        
        if ($result['success']) {
            logActivity($userId, 'book_borrowed', 'Borrowed book ID: ' . $bookId);
        }
        
        $this->json($result);
    }
    
    /**
     * AJAX return book
     */
    public function ajaxReturn() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
            return;
        }
        
        $borrowingId = $_POST['borrowing_id'] ?? 0;
        $userId = getUserId();
        
        $result = $this->memberModel->returnBook($borrowingId, $userId);
        
        if ($result['success']) {
            logActivity($userId, 'book_returned', 'Returned borrowing ID: ' . $borrowingId);
        }
        
        $this->json($result);
    }
}