<?php
/**
 * Book Model
 * Handles all database operations for books
 */

class Book {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all books with optional search and filter
     */
    public function getAllBooks($search = '', $categoryId = '', $page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        // Search filter
        if (!empty($search)) {
            $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        // Category filter
        if (!empty($categoryId)) {
            $sql .= " AND b.category_id = ?";
            $params[] = $categoryId;
        }
        
        // Get total count
        $countSql = str_replace('SELECT b.*, c.name as category_name', 'SELECT COUNT(*) as count', $sql);
        $total = $this->db->selectOne($countSql, $params)['count'] ?? 0;
        
        // Add pagination and order
        $sql .= " ORDER BY b.id DESC LIMIT {$perPage} OFFSET {$offset}";
        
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
     * Get book by ID
     */
    public function getBookById($id) {
        return $this->db->selectOne("
            SELECT b.*, c.name as category_name 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            WHERE b.id = ?
        ", [$id]);
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        return $this->db->select("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
    }
    
    /**
     * Create new book
     */
    public function createBook($data) {
        $bookData = [
            'isbn' => $data['isbn'] ?? null,
            'title' => $data['title'],
            'author' => $data['author'],
            'publisher' => $data['publisher'] ?? '',
            'publish_year' => $data['publish_year'] ?? null,
            'edition' => $data['edition'] ?? '',
            'quantity' => (int)$data['quantity'],
            'available' => (int)$data['quantity'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? '',
            'cover_image' => $data['cover_image'] ?? null,
            'shelf_location' => $data['shelf_location'] ?? '',
            'pages' => $data['pages'] ?? null,
            'language' => $data['language'] ?? 'English',
            'status' => 'available'
        ];
        
        return $this->db->insert('books', $bookData);
    }
    
    /**
     * Update book
     */
    public function updateBook($id, $data) {
        // Get current book to calculate available
        $currentBook = $this->db->selectOne("SELECT quantity, available FROM books WHERE id = ?", [$id]);
        
        $oldQuantity = $currentBook['quantity'];
        $newQuantity = (int)$data['quantity'];
        $borrowed = $oldQuantity - $currentBook['available'];
        $newAvailable = max(0, $newQuantity - $borrowed);
        
        $bookData = [
            'isbn' => $data['isbn'] ?? null,
            'title' => $data['title'],
            'author' => $data['author'],
            'publisher' => $data['publisher'] ?? '',
            'publish_year' => $data['publish_year'] ?? null,
            'edition' => $data['edition'] ?? '',
            'quantity' => $newQuantity,
            'available' => $newAvailable,
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? '',
            'shelf_location' => $data['shelf_location'] ?? '',
            'pages' => $data['pages'] ?? null,
            'language' => $data['language'] ?? 'English',
            'status' => $newAvailable > 0 ? 'available' : 'unavailable'
        ];
        
        // Handle cover image
        if (!empty($data['cover_image'])) {
            $bookData['cover_image'] = $data['cover_image'];
        }
        
        return $this->db->update('books', $bookData, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Delete book
     */
    public function deleteBook($id) {
        // Check if book has active borrowings
        $borrowed = $this->db->selectOne("
            SELECT COUNT(*) as count 
            FROM borrowings 
            WHERE book_id = ? AND status IN ('borrowed', 'overdue')
        ", [$id])['count'];
        
        if ($borrowed > 0) {
            return ['success' => false, 'message' => 'Cannot delete book with active borrowings'];
        }
        
        // Get book title for logging
        $book = $this->db->selectOne("SELECT title FROM books WHERE id = ?", [$id]);
        
        $this->db->delete('books', 'id = :id', ['id' => $id]);
        
        return ['success' => true, 'title' => $book['title'] ?? ''];
    }
    
    /**
     * Check if ISBN exists
     */
    public function isbnExists($isbn, $excludeId = null) {
        if (empty($isbn)) {
            return false;
        }
        
        if ($excludeId) {
            $existing = $this->db->selectOne("SELECT id FROM books WHERE isbn = ? AND id != ?", [$isbn, $excludeId]);
        } else {
            $existing = $this->db->selectOne("SELECT id FROM books WHERE isbn = ?", [$isbn]);
        }
        
        return !empty($existing);
    }
    
    /**
     * Get book statistics
     */
    public function getStats() {
        $total = $this->db->selectOne("SELECT COUNT(*) as count FROM books")['count'] ?? 0;
        $available = $this->db->selectOne("SELECT SUM(available) as total FROM books")['total'] ?? 0;
        $categories = $this->db->selectOne("SELECT COUNT(*) as count FROM categories WHERE status = 'active'")['count'] ?? 0;
        
        return [
            'total_books' => $total,
            'available_books' => $available,
            'total_categories' => $categories
        ];
    }
    
    /**
     * Get popular books (most borrowed)
     */
    public function getPopularBooks($limit = 5) {
        return $this->db->select("
            SELECT b.id, b.title, b.author, COUNT(br.id) as borrow_count
            FROM books b
            LEFT JOIN borrowings br ON b.id = br.book_id
            GROUP BY b.id
            ORDER BY borrow_count DESC
            LIMIT {$limit}
        ");
    }
}