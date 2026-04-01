<?php
/**
 * Book Controller
 * Handles all book management operations
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Book.php';

class BookController extends Controller {
    private $bookModel;
    
    public function __construct() {
        parent::__construct();
        $this->bookModel = new Book();
    }
    
    /**
     * List all books with search and filter
     */
    public function index() {
        $this->requireLibrarian();
        
        $search = $_GET['search'] ?? '';
        $categoryId = $_GET['category'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        
        $result = $this->bookModel->getAllBooks($search, $categoryId, $page, ITEMS_PER_PAGE);
        $categories = $this->bookModel->getCategories();
        
        $this->view('books/index', [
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
     * Show add book form
     */
    public function create() {
        $this->requireLibrarian();
        
        $categories = $this->bookModel->getCategories();
        $this->view('books/create', ['categories' => $categories]);
    }
    
    /**
     * Store new book
     */
    public function store() {
        $this->requireLibrarian();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/books/create');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid security token', 'error');
            $this->redirect(APP_URL . '/books/create');
        }
        
        $data = $this->sanitize($_POST);
        
        // Validation rules
        $errors = $this->validateBook($data);
        
        // Check ISBN uniqueness
        if (!empty($data['isbn']) && $this->bookModel->isbnExists($data['isbn'])) {
            $errors['isbn'] = 'ISBN already exists';
        }
        
        if (!empty($errors)) {
            $categories = $this->bookModel->getCategories();
            $this->view('books/create', [
                'errors' => $errors,
                'old' => $data,
                'categories' => $categories
            ]);
            return;
        }
        
        // Handle cover image
        $coverImage = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->handleUpload($_FILES['cover_image']);
            if ($upload['success']) {
                $coverImage = $upload['filename'];
            }
        }
        
        $data['cover_image'] = $coverImage;
        
        // Create book
        $bookId = $this->bookModel->createBook($data);
        
        logActivity(getUserId(), 'book_created', 'Created book: ' . $data['title']);
        
        $this->setMessage('Book added successfully!', 'success');
        $this->redirect(APP_URL . '/books');
    }
    
    /**
     * Show edit book form
     */
    public function edit($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Book ID required', 'error');
            $this->redirect(APP_URL . '/books');
        }
        
        $book = $this->bookModel->getBookById($id);
        
        if (!$book) {
            $this->setMessage('Book not found', 'error');
            $this->redirect(APP_URL . '/books');
        }
        
        $categories = $this->bookModel->getCategories();
        
        $this->view('books/edit', [
            'book' => $book,
            'categories' => $categories
        ]);
    }
    
    /**
     * Update book
     */
    public function update($id) {
        $this->requireLibrarian();
        
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/books');
        }
        
        // Validate CSRF
        $token = $_POST['csrf_token'] ?? '';
        if (!validateCsrfToken($token)) {
            $this->setMessage('Invalid security token', 'error');
            $this->redirect(APP_URL . '/books/edit/' . $id);
        }
        
        $data = $this->sanitize($_POST);
        
        // Validation
        $errors = $this->validateBook($data);
        
        // Check ISBN uniqueness (exclude current book)
        if (!empty($data['isbn']) && $this->bookModel->isbnExists($data['isbn'], $id)) {
            $errors['isbn'] = 'ISBN already exists';
        }
        
        if (!empty($errors)) {
            $book = $this->bookModel->getBookById($id);
            $categories = $this->bookModel->getCategories();
            $this->view('books/edit', [
                'errors' => $errors,
                'book' => $book,
                'categories' => $categories
            ]);
            return;
        }
        
        // Handle cover image
        $existingBook = $this->bookModel->getBookById($id);
        $coverImage = $existingBook['cover_image'] ?? null;
        
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $upload = $this->handleUpload($_FILES['cover_image']);
            if ($upload['success']) {
                $coverImage = $upload['filename'];
            }
        }
        
        $data['cover_image'] = $coverImage;
        
        // Update book
        $this->bookModel->updateBook($id, $data);
        
        logActivity(getUserId(), 'book_updated', 'Updated book: ' . $data['title']);
        
        $this->setMessage('Book updated successfully!', 'success');
        $this->redirect(APP_URL . '/books');
    }
    
    /**
     * Delete book
     */
    public function delete($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->json(['success' => false, 'message' => 'Book ID required'], 400);
            return;
        }
        
        $result = $this->bookModel->deleteBook($id);
        
        if (!$result['success']) {
            $this->setMessage($result['message'], 'error');
            $this->redirect(APP_URL . '/books');
            return;
        }
        
        logActivity(getUserId(), 'book_deleted', 'Deleted book: ' . $result['title']);
        
        $this->setMessage('Book deleted successfully!', 'success');
        $this->redirect(APP_URL . '/books');
    }
    
    /**
     * View book details
     */
    public function show($id) {
        $this->requireLogin();
        
        if (!$id) {
            $this->setMessage('Book ID required', 'error');
            $this->redirect(APP_URL . '/books');
        }
        
        $book = $this->bookModel->getBookById($id);
        
        if (!$book) {
            $this->setMessage('Book not found', 'error');
            $this->redirect(APP_URL . '/books');
        }
        
        // Get borrowing history
        $history = $this->db->select("
            SELECT br.*, u.name as member_name
            FROM borrowings br
            JOIN users u ON br.user_id = u.id
            WHERE br.book_id = ?
            ORDER BY br.created_at DESC
            LIMIT 20
        ", [$id]);
        
        $this->view('books/show', [
            'book' => $book,
            'history' => $history
        ]);
    }
    
    /**
     * Manage categories
     */
    public function categories() {
        $this->requireLibrarian();
        
        $categories = $this->db->select("SELECT * FROM categories ORDER BY name");
        $this->view('books/categories', ['categories' => $categories]);
    }
    
    /**
     * Store category
     */
    public function storeCategory() {
        $this->requireLibrarian();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(APP_URL . '/books/categories');
        }
        
        $data = $this->sanitize($_POST);
        
        if (empty($data['name'])) {
            $this->setMessage('Category name is required', 'error');
            $this->redirect(APP_URL . '/books/categories');
        }
        
        // Check if exists
        $exists = $this->db->selectOne("SELECT id FROM categories WHERE name = ?", [$data['name']]);
        if ($exists) {
            $this->setMessage('Category already exists', 'error');
            $this->redirect(APP_URL . '/books/categories');
        }
        
        $this->db->insert('categories', [
            'name' => $data['name'],
            'description' => $data['description'] ?? ''
        ]);
        
        logActivity(getUserId(), 'category_created', 'Created category: ' . $data['name']);
        
        $this->setMessage('Category added successfully!', 'success');
        $this->redirect(APP_URL . '/books/categories');
    }
    
    /**
     * Delete category
     */
    public function deleteCategory($id) {
        $this->requireLibrarian();
        
        if (!$id) {
            $this->setMessage('Category ID required', 'error');
            $this->redirect(APP_URL . '/books/categories');
        }
        
        // Check if category has books
        $booksCount = $this->db->selectOne(
            "SELECT COUNT(*) as count FROM books WHERE category_id = ?",
            [$id]
        )['count'];
        
        if ($booksCount > 0) {
            $this->setMessage('Cannot delete category with books', 'error');
            $this->redirect(APP_URL . '/books/categories');
        }
        
        $this->db->delete('categories', 'id = :id', ['id' => $id]);
        
        logActivity(getUserId(), 'category_deleted', 'Deleted category ID: ' . $id);
        
        $this->setMessage('Category deleted successfully!', 'success');
        $this->redirect(APP_URL . '/books/categories');
    }
    
    /**
     * Validate book data
     */
    private function validateBook($data) {
        $errors = [];
        
        // Title validation
        if (empty($data['title'])) {
            $errors['title'] = 'Title is required';
        } elseif (strlen($data['title']) < 2 || strlen($data['title']) > 200) {
            $errors['title'] = 'Title must be between 2 and 200 characters';
        }
        
        // Author validation
        if (empty($data['author'])) {
            $errors['author'] = 'Author is required';
        } elseif (strlen($data['author']) < 2 || strlen($data['author']) > 100) {
            $errors['author'] = 'Author must be between 2 and 100 characters';
        }
        
        // Category validation
        if (empty($data['category_id'])) {
            $errors['category_id'] = 'Category is required';
        }
        
        // Quantity validation
        if (empty($data['quantity'])) {
            $errors['quantity'] = 'Quantity is required';
        } elseif (!is_numeric($data['quantity']) || (int)$data['quantity'] < 1) {
            $errors['quantity'] = 'Quantity must be at least 1';
        }
        
        return $errors;
    }
    
    /**
     * Handle file upload
     */
    private function handleUpload($file) {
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
        $filename = uniqid() . '.' . strtolower($ext);
        $destination = __DIR__ . '/../../storage/uploads/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => true, 'filename' => $filename];
        }
        
        return ['success' => false, 'message' => 'Failed to move file'];
    }
    
    /**
     * AJAX live search
     */
    public function search() {
        $this->requireLibrarian();
        
        $search = $_GET['q'] ?? '';
        $categoryId = $_GET['category'] ?? '';
        
        $result = $this->bookModel->getAllBooks($search, $categoryId, 1, 10);
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'books' => $result['books'],
            'total' => $result['total']
        ]);
        exit;
    }
}