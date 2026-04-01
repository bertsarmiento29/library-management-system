# Library Management System

A complete, production-ready Library Management System built with PHP 8+ and MySQL using MVC architecture.

## 🚀 Features

### Authentication
- ✅ Login/Logout
- ✅ Public Registration (Member signup)
- ✅ Password Reset
- ✅ Role-based access control (Admin, Librarian, Member)
- ✅ CSRF protection

### Book Management (Admin/Librarian)
- ✅ Add, Edit, Delete books
- ✅ Category management
- ✅ Search and filter (title, author, ISBN)
- ✅ Pagination
- ✅ Cover image upload
- ✅ ISBN uniqueness validation
- ✅ Live AJAX search

### Member Dashboard
- ✅ Browse available books
- ✅ Borrow books (with limit check)
- ✅ Return books (with fine calculation)
- ✅ View borrowing history
- ✅ Fine management
- ✅ Profile management

### Reports (Admin/Librarian)
- ✅ Book inventory
- ✅ Borrowing statistics
- ✅ Overdue books
- ✅ Popular books
- ✅ Member statistics

## 🛠️ Tech Stack

- **Backend**: PHP (OOP, MVC)
- **Database**: MySQL with PDO
- **Frontend**: Bootstrap 5, HTML, CSS, JavaScript
- **Security**: Prepared statements, CSRF tokens, password hashing

## 📁 Project Structure

```
library-system/
├── app/
│   ├── config/           # Database, Router, Config
│   ├── controllers/     # Controllers
│   │   ├── BookController.php
│   │   ├── MemberController.php
│   │   ├── MemberDashboardController.php
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   └── ReportController.php
│   ├── models/          # Models
│   │   ├── Book.php
│   │   └── Member.php
│   ├── views/           # UI views
│   │   ├── auth/        # Login, Register, Profile
│   │   ├── books/       # Book management
│   │   ├── member/      # Member dashboard
│   │   ├── borrowings/ # Borrowing pages
│   │   └── reports/     # Report pages
│   ├── helpers.php     # Utility functions
│   └── config/
│       ├── config.php   # Configuration
│       ├── Database.php # Database class
│       └── Router.php   # Routing
├── public/
│   └── index.php       # Entry point & routing
├── database/
│   └── schema.sql       # Database schema
├── storage/
│   └── uploads/        # File uploads
└── README.md
```

## 🔧 Installation

### 1. Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache (XAMPP/WAMP/LAMP)

### 2. Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create database: `library_db`
3. Import `database/schema.sql`

### 3. Configure
Edit `app/config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password
```

### 4. Run
```
http://localhost/library-system/public
```

## 👤 Default Credentials

| Role     | Email                  | Password   |
|----------|------------------------|------------|
| Admin    | admin@library.com     | password   |
| Member   | john@example.com      | password   |

## 📝 Routes

### Authentication
| URL | Description |
|-----|-------------|
| `/auth/login` | Login page |
| `/auth/register` | Registration (public) |
| `/auth/forgotPassword` | Password reset |
| `/auth/logout` | Logout |

### Admin/Librarian
| URL | Description |
|-----|-------------|
| `/dashboard` | Main dashboard |
| `/books` | Book list |
| `/books/create` | Add book |
| `/books/edit/:id` | Edit book |
| `/members` | Member list |
| `/borrowings` | Borrowing management |
| `/reports` | Reports |

### Member Dashboard
| URL | Description |
|-----|-------------|
| `/member/dashboard` | Member dashboard |
| `/member/browse` | Browse available books |
| `/member/myBooks` | My borrowed books |
| `/member/fines` | My fines |
| `/member/profile` | Profile settings |

## 📊 Database Tables

- **users** - User accounts (roles, avatar, reset_token)
- **books** - Book inventory
- **categories** - Book categories
- **borrowings** - Borrowing records
- **fines** - Fine records
- **activity_logs** - Activity tracking
- **roles** - User roles

## 🔐 Security Features

- ✅ PDO prepared statements (SQL injection prevention)
- ✅ CSRF token protection
- ✅ Password hashing (bcrypt)
- ✅ Session-based authentication
- ✅ Input sanitization
- ✅ XSS prevention

## 📦 Configuration Options

Edit `app/config/config.php`:

```php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Settings
define('FINE_PER_DAY', 5.00);           // Fine per day
define('DEFAULT_LOAN_DAYS', 14);        // Loan period
define('MAX_BOOKS_PER_USER', 3);        // Max books per user
define('ITEMS_PER_PAGE', 10);           // Pagination
```

## 📄 Key Files

| File | Description |
|------|-------------|
| `app/config/config.php` | Configuration |
| `app/config/Database.php` | Database class |
| `app/models/Book.php` | Book model |
| `app/models/Member.php` | Member model |
| `app/controllers/BookController.php` | Book CRUD |
| `app/controllers/MemberDashboardController.php` | Member operations |
| `app/views/books/index.php` | Book list with search |
| `app/views/member/dashboard.php` | Member dashboard |

## 🎨 UI Features

- Bootstrap 5 responsive design
- Font Awesome icons
- Sidebar navigation
- Delete confirmation modals
- Flash messages
- Form validation (client + server)
- Card-based dashboard

## 📄 License

MIT License

## 👨‍💻 Developer

Built with PHP 8+, Bootstrap 5, and MySQL