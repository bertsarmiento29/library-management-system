<?php
/**
 * Application Configuration
 * Database and application settings
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Library Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/library-system/public');

// Fine Settings
define('FINE_PER_DAY', 5.00);
define('DEFAULT_LOAN_DAYS', 14);
define('MAX_BOOKS_PER_USER', 3);

// Session Settings
define('SESSION_NAME', 'LIBRARY_SESSION');
define('SESSION_LIFETIME', 3600);

// Pagination
define('ITEMS_PER_PAGE', 10);

// File Upload Settings
define('UPLOAD_DIR', 'storage/uploads/');
define('MAX_UPLOAD_SIZE', 2097152); // 2MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Date Format
define('DATE_FORMAT', 'Y-m-d');
define('DISPLAY_DATE_FORMAT', 'M d, Y');

// Error Reporting (change to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Auto-load helper functions
require_once dirname(__DIR__) . '/helpers.php';