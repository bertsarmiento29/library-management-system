<?php
/**
 * Auth Controller
 * Handles authentication (login, logout, register)
 */

class AuthController extends Controller {
    
    /**
     * Login page
     */
    public function login() {
        if (isLoggedIn()) {
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $this->view('auth/login');
    }
    
    /**
     * Process login
     */
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/auth/login');
        }
        
        // Validate CSRF token
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->view('auth/login');
            return;
        }
        
        // Validate input
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $this->setMessage('Email and password are required', 'error');
            $this->view('auth/login');
            return;
        }
        
        // Find user
        $user = findUserByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            $this->setMessage('Invalid email or password', 'error');
            $this->view('auth/login');
            return;
        }
        
        if ($user['status'] !== 'active') {
            $this->setMessage('Your account is inactive', 'error');
            $this->view('auth/login');
            return;
        }
        
        // Get role name
        $role = $this->db->selectOne("SELECT name FROM roles WHERE id = ?", [$user['role_id']]);
        $user['role'] = $role['name'] ?? 'member';
        
        // Login user
        loginUser($user);
        
        $this->setMessage('Welcome back, ' . $user['name'] . '!', 'success');
        
        // Redirect based on role
        if ($user['role'] === 'member') {
            $this->redirect(APP_URL . '/member/dashboard');
        } else {
            $this->redirect(APP_URL . '/dashboard');
        }
    }
    
    /**
     * Logout
     */
    public function logout() {
        logoutUser();
        $this->setMessage('You have been logged out', 'success');
        $this->redirect(APP_URL . '/auth/login');
    }
    
    /**
     * Register page - Public registration for members
     */
    public function register() {
        // If already logged in, redirect to dashboard
        if (isLoggedIn()) {
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $this->view('auth/register');
    }
    
    /**
     * Process registration (public - members only)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/auth/register');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/auth/register');
        }
        
        // Sanitize and validate
        $data = $this->sanitize($_POST);
        
        $rules = [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Check if email exists
        if (findUserByEmail($data['email'])) {
            $errors['email'] = 'Email already exists';
        }
        
        if (!empty($errors)) {
            $this->view('auth/register', ['errors' => $errors, 'old' => $data]);
            return;
        }
        
        // Create user as member (role_id = 3)
        $userId = $this->db->insert('users', [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'phone' => $data['phone'] ?? '',
            'role_id' => 3, // Member role
            'address' => $data['address'] ?? '',
            'status' => 'active'
        ]);
        
        $this->setMessage('Account created successfully! Please login.', 'success');
        $this->redirect(APP_URL . '/auth/login');
    }
    
    /**
     * Forgot password page
     */
    public function forgotPassword() {
        $this->view('auth/forgot-password');
    }
    
    /**
     * Process forgot password
     */
    public function resetPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/auth/forgotPassword');
        }
        
        $email = sanitize($_POST['email'] ?? '');
        
        if (empty($email)) {
            $this->setMessage('Email is required', 'error');
            $this->redirect(APP_URL . '/auth/forgotPassword');
        }
        
        $user = findUserByEmail($email);
        
        if (!$user) {
            $this->setMessage('If the email exists, a reset link has been sent.', 'info');
            $this->redirect(APP_URL . '/auth/login');
        }
        
        // Generate reset token (in a real app, would send email)
        $token = bin2hex(random_bytes(32));
        $this->db->update('users', ['reset_token' => $token], 'id = :id', ['id' => $user['id']]);
        
        $this->setMessage('Password reset link sent to your email!', 'success');
        $this->redirect(APP_URL . '/auth/login');
    }
    
    /**
     * Profile page
     */
    public function profile() {
        $this->requireLogin();
        
        $userId = getUserId();
        if (!$userId) {
            $this->redirect(APP_URL . '/auth/login');
            return;
        }
        
        $user = findUserById($userId);
        if (!$user) {
            $this->setMessage('User not found', 'error');
            $this->redirect(APP_URL . '/auth/login');
            return;
        }
        
        // Get role
        $role = $this->db->selectOne("SELECT name FROM roles WHERE id = ?", [$user['role_id'] ?? 3]);
        $user['role_name'] = $role['name'] ?? 'member';
        
        // Get stats
        $user['stats'] = [
            'total_borrowed' => $this->db->selectOne("SELECT COUNT(*) as cnt FROM borrowings WHERE user_id = ?", [$userId])['cnt'] ?? 0,
            'returned' => $this->db->selectOne("SELECT COUNT(*) as cnt FROM borrowings WHERE user_id = ? AND status = 'returned'", [$userId])['cnt'] ?? 0,
            'current' => $this->db->selectOne("SELECT COUNT(*) as cnt FROM borrowings WHERE user_id = ? AND status IN ('borrowed', 'overdue')", [$userId])['cnt'] ?? 0,
            'overdue' => $this->db->selectOne("SELECT COUNT(*) as cnt FROM borrowings WHERE user_id = ? AND status = 'overdue'", [$userId])['cnt'] ?? 0
        ];
        
        // Get current books
        $user['current_books'] = $this->db->select("
            SELECT b.title, br.due_date, br.status
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ? AND br.status IN ('borrowed', 'overdue')
            ORDER BY br.due_date ASC
            LIMIT 5
        ", [$userId]);
        
        // Get recent activity
        $activities = $this->db->select("
            SELECT br.issue_date as date, br.return_date, b.title, br.status
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ?
            ORDER BY br.created_at DESC
            LIMIT 10
        ", [$userId]);
        
        $user['recent_activity'] = [];
        foreach ($activities as $act) {
            if ($act['status'] === 'returned') {
                $content = 'Returned book';
                $status = 'returned';
            } elseif ($act['status'] === 'overdue') {
                $content = 'Book overdue';
                $status = 'overdue';
            } else {
                $content = 'Borrowed book';
                $status = 'borrowed';
            }
            $user['recent_activity'][] = [
                'date' => $act['return_date'] ?? $act['date'],
                'content' => $content,
                'sub' => $act['title'],
                'status' => $status
            ];
        }
        
        $this->view('auth/profile', ['user' => $user]);
    }
    
    /**
     * Update profile
     */
    public function updateProfile() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        $data = $this->sanitize($_POST);
        $userId = getUserId();
        
        // Update fields
        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? ''
        ];
        
        // Update password if provided
        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                $this->setMessage('Password must be at least 6 characters', 'error');
                $this->redirect(APP_URL . '/auth/profile');
            }
            $updateData['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        
        $this->db->update('users', $updateData, 'id = :id', ['id' => $userId]);
        
        // Update session
        $_SESSION['user_name'] = $data['name'];
        
        logActivity($userId, 'profile_updated', 'Profile updated');
        
        $this->setMessage('Profile updated successfully', 'success');
        $this->redirect(APP_URL . '/auth/profile');
    }
    
    /**
     * Update avatar
     */
    public function updateAvatar() {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $this->setMessage('Please select an image', 'error');
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        $file = $_FILES['avatar'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            $this->setMessage('Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed', 'error');
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        if ($file['size'] > 2 * 1024 * 1024) {
            $this->setMessage('File size must be less than 2MB', 'error');
            $this->redirect(APP_URL . '/auth/profile');
        }
        
        $userId = getUserId();
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $userId . '_' . time() . '.' . $extension;
        $uploadDir = __DIR__ . '/../../storage/avatars/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $avatarUrl = '/storage/avatars/' . $filename;
            $this->db->update('users', ['avatar' => $avatarUrl], 'id = :id', ['id' => $userId]);
            
            $this->setMessage('Profile photo updated successfully', 'success');
        } else {
            $this->setMessage('Failed to upload image', 'error');
        }
        
        $this->redirect(APP_URL . '/auth/profile');
    }
}
