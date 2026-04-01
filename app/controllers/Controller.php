<?php
/**
 * Base Controller
 * Parent class for all controllers
 */

class Controller {
    protected $db;
    protected $data = [];
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Render view
     */
    protected function view($view, $data = []) {
        $this->data = array_merge($this->data, $data);
        extract($this->data);
        
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View not found: {$viewFile}");
        }
        
        require_once $viewFile;
    }
    
    /**
     * Capture view content
     */
    private function captureView($viewFile) {
        ob_start();
        extract($this->data);
        require_once $viewFile;
        return ob_get_clean();
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect($url) {
        redirect($url);
    }
    
    /**
     * Set flash message
     */
    protected function setMessage($message, $type = 'info') {
        setMessage($message, $type);
    }
    
    /**
     * Get current user
     */
    protected function getCurrentUser() {
        if (!isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => getUserId(),
            'name' => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => getUserRole()
        ];
    }
    
    /**
     * Require login
     */
    protected function requireLogin() {
        if (!isLoggedIn()) {
            $this->redirect(APP_URL . '/auth/login');
        }
    }
    
    /**
     * Require specific role
     */
    protected function requireRole($role) {
        $this->requireLogin();
        
        if (getUserRole() !== $role) {
            $this->setMessage('Access denied', 'error');
            $this->redirect(APP_URL . '/dashboard');
        }
    }
    
    /**
     * Require librarian or admin
     */
    protected function requireLibrarian() {
        $this->requireLogin();
        
        if (!isLibrarian()) {
            $this->setMessage('Access denied', 'error');
            $this->redirect(APP_URL . '/dashboard');
        }
    }
    
    /**
     * JSON response
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Validate request
     */
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $parts = explode('|', $rule);
            
            foreach ($parts as $part) {
                $value = $data[$field] ?? '';
                
                if ($part === 'required' && empty($value)) {
                    $errors[$field] = ucfirst($field) . ' is required';
                    break;
                }
                
                if ($part === 'email' && !validateEmail($value)) {
                    $errors[$field] = 'Invalid email format';
                    break;
                }
                
                if (strpos($part, 'min:') === 0) {
                    $min = (int)substr($part, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = ucfirst($field) . ' must be at least ' . $min . ' characters';
                        break;
                    }
                }
                
                if (strpos($part, 'max:') === 0) {
                    $max = (int)substr($part, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = ucfirst($field) . ' must not exceed ' . $max . ' characters';
                        break;
                    }
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitize input data
     */
    protected function sanitize($data) {
        return array_map('sanitize', $data);
    }
}
