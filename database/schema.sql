-- ============================================
-- Library Management System Database Schema
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS library_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE library_db;

-- ============================================
-- ROLES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default roles
INSERT INTO roles (name, description) VALUES 
('admin', 'Full system access'),
('librarian', 'Manage books, members, and borrowings'),
('member', 'Borrow and return books');

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    avatar VARCHAR(255),
    role_id INT NOT NULL DEFAULT 3,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT,
    INDEX idx_email (email),
    INDEX idx_role (role_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- CATEGORIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default categories
INSERT INTO categories (name, description) VALUES 
('Fiction', 'Novels and fictional works'),
('Non-Fiction', 'Educational and informational books'),
('Science', 'Science and technology books'),
('Mathematics', 'Math textbooks and references'),
('History', 'Historical books and biographies'),
('Literature', 'Classic and contemporary literature'),
('Technology', 'Computer and technology books'),
('Arts', 'Art and design books'),
('Philosophy', 'Philosophy and psychology'),
('Reference', 'Dictionaries and encyclopedias');

-- ============================================
-- BOOKS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    publish_year YEAR,
    edition VARCHAR(50),
    quantity INT NOT NULL DEFAULT 1,
    available INT NOT NULL DEFAULT 1,
    category_id INT,
    description TEXT,
    cover_image VARCHAR(255),
    shelf_location VARCHAR(50),
    pages INT,
    language VARCHAR(50) DEFAULT 'English',
    status ENUM('available', 'unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn),
    INDEX idx_category (category_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- BORROWINGS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS borrowings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- FINES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS fines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    borrowing_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (borrowing_id) REFERENCES borrowings(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- ACTIVITY LOGS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- CREATE DEFAULT ADMIN USER
-- Password: admin123 (hashed)
-- ============================================
INSERT INTO users (name, email, password, phone, role_id, status) 
VALUES (
    'System Administrator', 
    'admin@library.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    '1234567890', 
    1, 
    'active'
);

-- ============================================
-- CREATE SAMPLE BOOKS
-- ============================================
INSERT INTO books (isbn, title, author, publisher, publish_year, quantity, available, category_id, description) VALUES 
('978-0743273565', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 1925, 5, 5, 1, 'A classic American novel set in the Jazz Age'),
('978-0061120084', 'To Kill a Mockingbird', 'Harper Lee', 'Harper Perennial', 1960, 3, 3, 1, 'A gripping tale of racial injustice'),
('978-0451524935', '1984', 'George Orwell', 'Signet Classic', 1949, 4, 4, 1, 'A dystopian social science fiction'),
('978-0262033848', 'Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 2009, 2, 2, 7, 'Comprehensive algorithms textbook'),
('978-0132350884', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 3, 3, 7, 'Agile software craftsmanship handbook'),
('978-0553380163', 'A Brief History of Time', 'Stephen Hawking', 'Bantam', 1988, 2, 2, 3, 'Exploration of cosmology'),
('978-1590302255', 'The Art of War', 'Sun Tzu', 'Shambhala', 2005, 5, 5, 5, 'Ancient Chinese military treatise'),
('978-0062316097', 'Sapiens', 'Yuval Noah Harari', 'Harper', 2014, 3, 3, 5, 'A brief history of humankind'),
('978-0374533557', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar Straus Giroux', 2011, 2, 2, 9, 'Exploration of the two systems that drive thinking'),
('978-0140449143', 'The Republic', 'Plato', 'Penguin Classics', 2003, 4, 4, 9, 'Dialogue on justice and political philosophy');

-- ============================================
-- CREATE SAMPLE MEMBERS
-- ============================================
INSERT INTO users (name, email, password, phone, role_id, status) VALUES 
('John Smith', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1111111111', 3, 'active'),
('Jane Doe', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2222222222', 3, 'active'),
('Bob Wilson', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '3333333333', 3, 'active');

-- ============================================
-- VIEW: Overdue Books
-- ============================================
CREATE OR REPLACE VIEW v_overdue_books AS
SELECT 
    b.id,
    b.title,
    b.author,
    u.name as member_name,
    u.email as member_email,
    br.issue_date,
    br.due_date,
    DATEDIFF(CURDATE(), br.due_date) as days_overdue
FROM borrowings br
JOIN books b ON br.book_id = b.id
JOIN users u ON br.user_id = u.id
WHERE br.status = 'borrowed' AND br.due_date < CURDATE();

-- ============================================
-- VIEW: Book Statistics
-- ============================================
CREATE OR REPLACE VIEW v_book_stats AS
SELECT 
    c.name as category,
    COUNT(b.id) as total_books,
    SUM(b.quantity) as total_copies,
    SUM(b.available) as available_copies
FROM categories c
LEFT JOIN books b ON c.id = b.category_id
GROUP BY c.id;

-- ============================================
-- VIEW: User Borrowing Summary
-- ============================================
CREATE OR REPLACE VIEW v_user_borrowing_summary AS
SELECT 
    u.id,
    u.name,
    u.email,
    COUNT(br.id) as total_borrowed,
    SUM(CASE WHEN br.status = 'borrowed' THEN 1 ELSE 0 END) as current_borrowed,
    SUM(CASE WHEN br.status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
FROM users u
LEFT JOIN borrowings br ON u.id = br.user_id
WHERE u.role_id = 3
GROUP BY u.id;