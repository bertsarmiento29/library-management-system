<?php
/**
 * Helper Functions
 * Utility functions for the application
 */

// ==========================================
// AUTHENTICATION HELPERS
// ==========================================

/**
 * Start secure session
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getUserId() {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getUserRole() {
    startSession();
    return $_SESSION['user_role'] ?? null;
}

/**
 * Check if user has specific role
 */
function hasRole($role) {
    return getUserRole() === $role;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return hasRole('admin');
}

/**
 * Check if user is librarian
 */
function isLibrarian() {
    return in_array(getUserRole(), ['admin', 'librarian']);
}

/**
 * Login user
 */
function loginUser($user) {
    startSession();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['login_time'] = time();
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    logActivity($user['id'], 'login', 'User logged in');
}

/**
 * Logout user
 */
function logoutUser() {
    startSession();
    $userId = $_SESSION['user_id'] ?? null;
    
    if ($userId) {
        logActivity($userId, 'logout', 'User logged out');
    }
    
    session_unset();
    session_destroy();
    session_start();
    session_name(SESSION_NAME);
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Get current page URL
 */
function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

// ==========================================
// VALIDATION HELPERS
// ==========================================

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate required field
 */
function validateRequired($value) {
    return !empty(trim($value));
}

/**
 * Validate minimum length
 */
function validateMinLength($value, $min) {
    return strlen(trim($value)) >= $min;
}

/**
 * Validate maximum length
 */
function validateMaxLength($value, $max) {
    return strlen(trim($value)) <= $max;
}

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    startSession();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token (alias for generateCsrfToken)
 */
function csrfToken() {
    return generateCsrfToken();
}

/**
 * Validate CSRF token
 */
function validateCsrfToken($token) {
    startSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ==========================================
// DATABASE HELPERS
// ==========================================

/**
 * Get database instance
 */
function getDb() {
    return Database::getInstance();
}

/**
 * Find user by ID
 */
function findUserById($id) {
    $db = getDb();
    return $db->selectOne("SELECT * FROM users WHERE id = ?", [$id]);
}

/**
 * Find user by email
 */
function findUserByEmail($email) {
    $db = getDb();
    return $db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);
}

// ==========================================
// ACTIVITY LOGGING
// ==========================================

/**
 * Log user activity
 */
function logActivity($userId, $action, $description = '') {
    $db = getDb();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    $db->insert('activity_logs', [
        'user_id' => $userId,
        'action' => $action,
        'description' => $description,
        'ip_address' => $ip
    ]);
}

// ==========================================
// DATE & TIME HELPERS
// ==========================================

/**
 * Format date for display
 */
function formatDate($date, $format = 'M d, Y') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * Get current date
 */
function getCurrentDate() {
    return date(DATE_FORMAT);
}

/**
 * Calculate due date
 */
function calculateDueDate($days = DEFAULT_LOAN_DAYS) {
    return date(DATE_FORMAT, strtotime("+{$days} days"));
}

/**
 * Check if date is overdue
 */
function isOverdue($dueDate) {
    return strtotime($dueDate) < strtotime(getCurrentDate());
}

/**
 * Calculate days between dates
 */
function daysBetween($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    return $end->diff($start)->days;
}

// ==========================================
// PAGINATION HELPERS
// ==========================================

/**
 * Calculate pagination offset
 */
function getOffset($page, $perPage = ITEMS_PER_PAGE) {
    return ($page - 1) * $perPage;
}

/**
 * Generate pagination HTML
 */
function paginate($total, $page, $perPage, $baseUrl) {
    $totalPages = ceil($total / $perPage);
    if ($totalPages <= 1) return '';
    
    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    $prevDisabled = $page <= 1 ? 'disabled' : '';
    $prevUrl = $page > 1 ? $baseUrl . '?page=' . ($page - 1) : '#';
    $html .= "<li class='page-item {$prevDisabled}'><a class='page-link' href='{$prevUrl}'>Previous</a></li>";
    
    // Page numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $page ? 'active' : '';
        $html .= "<li class='page-item {$active}'><a class='page-link' href='{$baseUrl}?page={$i}'>{$i}</a></li>";
    }
    
    // Next button
    $nextDisabled = $page >= $totalPages ? 'disabled' : '';
    $nextUrl = $page < $totalPages ? $baseUrl . '?page=' . ($page + 1) : '#';
    $html .= "<li class='page-item {$nextDisabled}'><a class='page-link' href='{$nextUrl}'>Next</a></li>";
    
    $html .= '</ul></nav>';
    
    return $html;
}

// ==========================================
// FILE UPLOAD HELPERS
// ==========================================

/**
 * Upload file
 */
function uploadFile($file, $destination) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed'];
    }
    
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'message' => 'File too large'];
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
    $targetPath = $destination . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to move file'];
}

// ==========================================
// DISPLAY HELPERS
// ==========================================

/**
 * Show flash message
 */
function showMessage() {
    startSession();
    $html = '';
    
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $class = $type === 'success' ? 'alert-success' : ($type === 'error' ? 'alert-danger' : 'alert-info');
        
        $html = "<div class='alert {$class} alert-dismissible fade show' role='alert'>";
        $html .= $_SESSION['message'];
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
        
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
    
    return $html;
}

/**
 * Set flash message
 */
function setMessage($message, $type = 'info') {
    startSession();
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

/**
 * Get status badge
 */
function statusBadge($status) {
    $colors = [
        'active' => 'success',
        'inactive' => 'secondary',
        'available' => 'success',
        'unavailable' => 'warning',
        'borrowed' => 'primary',
        'returned' => 'success',
        'overdue' => 'danger',
        'paid' => 'success',
        'unpaid' => 'warning'
    ];
    
    $color = $colors[$status] ?? 'secondary';
    return "<span class='badge bg-{$color}'>" . ucfirst($status) . "</span>";
}

/**
 * Truncate text
 */
function truncate($text, $length = 50) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// ==========================================
// ARRAY HELPERS
// ==========================================

/**
 * Get value from array with default
 */
function arrayGet($array, $key, $default = null) {
    return $array[$key] ?? $default;
}

/**
 * Filter array by key value
 */
function arrayFilterBy($array, $key, $value) {
    return array_filter($array, function($item) use ($key, $value) {
        return $item[$key] ?? null === $value;
    });
}