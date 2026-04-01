<?php
/**
 * Member Controller
 * Member/User management
 */

class MemberController extends Controller {
    
    /**
     * List all members
     */
    public function index() {
        $this->requireLibrarian();
        
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        
        $sql = "SELECT u.*, r.name as role_name 
                FROM users u 
                LEFT JOIN roles r ON u.role_id = r.id 
                WHERE u.role_id = 3";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        if (!empty($status)) {
            $sql .= " AND u.status = ?";
            $params[] = $status;
        }
        
        // Get total count
        $countSql = str_replace('SELECT u.*, r.name as role_name', 'SELECT COUNT(*) as count', $sql);
        $total = $this->db->selectOne($countSql, $params)['count'] ?? 0;
        
        // Add pagination
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        $sql .= " ORDER BY u.created_at DESC LIMIT " . ITEMS_PER_PAGE . " OFFSET " . $offset;
        
        $members = $this->db->select($sql, $params);
        
        $this->view('members/index', [
            'members' => $members,
            'total' => $total,
            'page' => $page,
            'search' => $search,
            'status' => $status
        ]);
    }
    
    /**
     * Create member form
     */
    public function create() {
        $this->requireLibrarian();
        
        $this->view('members/create');
    }
    
    /**
     * Store new member
     */
    public function store() {
        $this->requireLibrarian();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/members/create');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/members/create');
        }
        
        $data = $this->sanitize($_POST);
        
        // Validate
        $rules = [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'phone' => 'required'
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Check email uniqueness
        if (findUserByEmail($data['email'])) {
            $errors['email'] = 'Email already exists';
        }
        
        if (!empty($errors)) {
            $this->view('members/create', ['errors' => $errors, 'old' => $data]);
            return;
        }
        
        // Create member (role_id = 3 for member)
        $memberId = $this->db->insert('users', [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'phone' => $data['phone'],
            'address' => $data['address'] ?? '',
            'role_id' => 3,
            'status' => 'active'
        ]);
        
        logActivity(getUserId(), 'member_created', 'Created member: ' . $data['email']);
        
        $this->setMessage('Member added successfully', 'success');
        $this->redirect(APP_URL . '/members');
    }
    
    /**
     * Edit member form
     */
    public function edit($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Member ID required', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        $member = $this->db->selectOne("SELECT * FROM users WHERE id = ? AND role_id = 3", [$id]);
        
        if (!$member) {
            $this->setMessage('Member not found', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        $this->view('members/edit', ['member' => $member]);
    }
    
    /**
     * Update member
     */
    public function update($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Member ID required', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/members/edit/' . $id);
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid token', 'error');
            $this->redirect(APP_URL . '/members/edit/' . $id);
        }
        
        $data = $this->sanitize($_POST);
        
        // Validate
        $rules = [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email',
            'phone' => 'required'
        ];
        
        $errors = $this->validate($data, $rules);
        
        // Check email uniqueness (excluding current member)
        $existing = $this->db->selectOne("SELECT id FROM users WHERE email = ? AND id != ?", [$data['email'], $id]);
        if ($existing) {
            $errors['email'] = 'Email already exists';
        }
        
        if (!empty($errors)) {
            $member = $this->db->selectOne("SELECT * FROM users WHERE id = ?", [$id]);
            $this->view('members/edit', ['errors' => $errors, 'member' => $member]);
            return;
        }
        
        // Update member
        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? '',
            'status' => $data['status'] ?? 'active'
        ];
        
        // Update password if provided
        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        
        $this->db->update('users', $updateData, 'id = :id', ['id' => $id]);
        
        logActivity(getUserId(), 'member_updated', 'Updated member: ' . $data['email']);
        
        $this->setMessage('Member updated successfully', 'success');
        $this->redirect(APP_URL . '/members');
    }
    
    /**
     * Delete member
     */
    public function delete($id) {
        $this->requireAdmin();
        
        if (!$id) {
            $this->setMessage('Member ID required', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        // Check if member has active borrowings
        $activeBorrowings = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE user_id = ? AND status IN ('borrowed', 'overdue')
        ", [$id])['count'];
        
        if ($activeBorrowings > 0) {
            $this->setMessage('Cannot delete member with active borrowings', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        $member = $this->db->selectOne("SELECT email FROM users WHERE id = ?", [$id]);
        $this->db->delete('users', 'id = :id', ['id' => $id]);
        
        logActivity(getUserId(), 'member_deleted', 'Deleted member: ' . $member['email']);
        
        $this->setMessage('Member deleted successfully', 'success');
        $this->redirect(APP_URL . '/members');
    }
    
    /**
     * View member details
     */
    public function show($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Member ID required', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        $member = $this->db->selectOne("SELECT * FROM users WHERE id = ?", [$id]);
        
        if (!$member) {
            $this->setMessage('Member not found', 'error');
            $this->redirect(APP_URL . '/members');
        }
        
        // Get borrowing history
        $borrowings = $this->db->select("
            SELECT b.title, b.author, br.issue_date, br.due_date, br.return_date, br.status, br.id
            FROM borrowings br
            JOIN books b ON br.book_id = b.id
            WHERE br.user_id = ?
            ORDER BY br.created_at DESC
            LIMIT 20
        ", [$id]);
        
        // Get stats
        $stats = [
            'total_borrowed' => $this->db->selectOne("SELECT COUNT(*) as count FROM borrowings WHERE user_id = ?", [$id])['count'],
            'currently_borrowed' => $this->db->selectOne("SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND status IN ('borrowed', 'overdue')", [$id])['count'],
            'overdue' => $this->db->selectOne("SELECT COUNT(*) as count FROM borrowings WHERE user_id = ? AND status = 'overdue'", [$id])['count']
        ];
        
        $this->view('members/show', ['member' => $member, 'borrowings' => $borrowings, 'stats' => $stats]);
    }
    
    /**
     * Require admin role
     */
    private function requireAdmin() {
        $this->requireLogin();
        if (getUserRole() !== 'admin') {
            $this->setMessage('Access denied', 'error');
            $this->redirect(APP_URL . '/dashboard');
        }
    }
}
