<?php
/**
 * Library Management System
 * Entry Point - Simple Routing
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name('LIBRARY_SESSION');
    session_start();
}

// Load configuration and helpers
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/controllers/Controller.php';

// Get the requested path
$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = str_replace('/library-system', '', $requestUri);
$requestUri = str_replace('/public', '', $requestUri);
$requestUri = parse_url($requestUri, PHP_URL_PATH);
$requestUri = rtrim($requestUri, '/');
$requestUri = $requestUri ?: '/';

// Simple routing - map URL to controller/method
$routes = [
    '/' => ['AuthController', 'login'],
    '/auth/login' => ['AuthController', 'login'],
    '/auth/authenticate' => ['AuthController', 'authenticate'],
    '/auth/logout' => ['AuthController', 'logout'],
    '/auth/register' => ['AuthController', 'register'],
    '/auth/store' => ['AuthController', 'store'],
    '/auth/profile' => ['AuthController', 'profile'],
    '/auth/updateProfile' => ['AuthController', 'updateProfile'],
    '/auth/updatePassword' => ['AuthController', 'updatePassword'],
    '/auth/updateAvatar' => ['AuthController', 'updateAvatar'],
    '/auth/forgotPassword' => ['AuthController', 'forgotPassword'],
    '/auth/resetPassword' => ['AuthController', 'resetPassword'],
    '/dashboard' => ['DashboardController', 'index'],
    '/books' => ['BookController', 'index'],
    '/books/create' => ['BookController', 'create'],
    '/books/store' => ['BookController', 'store'],
    '/books/categories' => ['BookController', 'categories'],
    '/books/storeCategory' => ['BookController', 'storeCategory'],
    '/books/edit/:id' => ['BookController', 'edit'],
    '/books/update/:id' => ['BookController', 'update'],
    '/books/show/:id' => ['BookController', 'show'],
    '/books/delete/:id' => ['BookController', 'delete'],
    '/books/search' => ['BookController', 'search'],
    '/borrowings' => ['BorrowingController', 'index'],
    '/borrowings/issue' => ['BorrowingController', 'issue'],
    '/borrowings/storeIssue' => ['BorrowingController', 'storeIssue'],
    '/borrowings/returnBook' => ['BorrowingController', 'returnBook'],
    '/borrowings/processReturn/:id' => ['BorrowingController', 'processReturn'],
    '/borrowings/myBooks' => ['BorrowingController', 'myBooks'],
    '/members' => ['MemberController', 'index'],
    '/members/create' => ['MemberController', 'create'],
    '/members/store' => ['MemberController', 'store'],
    '/members/edit/:id' => ['MemberController', 'edit'],
    '/members/update/:id' => ['MemberController', 'update'],
    '/members/show/:id' => ['MemberController', 'show'],
    '/members/delete/:id' => ['MemberController', 'delete'],
    '/reports' => ['ReportController', 'index'],
    '/reports/books' => ['ReportController', 'books'],
    '/reports/borrowings' => ['ReportController', 'borrowings'],
    '/reports/overdue' => ['ReportController', 'overdue'],
    '/reports/popular' => ['ReportController', 'popular'],
    '/reports/members' => ['ReportController', 'members'],
    '/reports/fines' => ['ReportController', 'fines'],
    '/reports/export/:type' => ['ReportController', 'export'],
    
    // Member Dashboard Routes
    '/member' => ['MemberDashboardController', 'dashboard'],
    '/member/dashboard' => ['MemberDashboardController', 'dashboard'],
    '/member/browse' => ['MemberDashboardController', 'browse'],
    '/member/borrow/:id' => ['MemberDashboardController', 'borrow'],
    '/member/myBooks' => ['MemberDashboardController', 'myBooks'],
    '/member/return/:id' => ['MemberDashboardController', 'returnBook'],
    '/member/fines' => ['MemberDashboardController', 'fines'],
    '/member/profile' => ['MemberDashboardController', 'profile'],
    '/member/updateProfile' => ['MemberDashboardController', 'updateProfile'],
    '/member/updatePassword' => ['MemberDashboardController', 'updatePassword'],
    '/member/ajaxBorrow' => ['MemberDashboardController', 'ajaxBorrow'],
    '/member/ajaxReturn' => ['MemberDashboardController', 'ajaxReturn'],
];

// Handle parameterized routes
function matchRoute($uri, $routes) {
    foreach ($routes as $route => $handler) {
        if (strpos($route, ':') !== false) {
            $pattern = preg_replace('/:[a-z]+/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                return ['handler' => $handler, 'params' => $matches];
            }
        }
    }
    return null;
}

// Find matching route
$handler = null;
$params = [];

// Direct match
if (isset($routes[$requestUri])) {
    $handler = $routes[$requestUri];
}
// Parameterized match
else {
    $result = matchRoute($requestUri, $routes);
    if ($result) {
        $handler = $result['handler'];
        $params = $result['params'];
    }
}

// Execute handler or show 404
if ($handler) {
    $controllerName = $handler[0];
    $methodName = $handler[1];
    
    $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
    
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controller = new $controllerName();
        
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], $params);
        } else {
            die("Method not found: {$methodName}");
        }
    } else {
        die("Controller not found: {$controllerName}");
    }
} else {
    // 404 - Page not found
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>404 - Page Not Found</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container py-5 text-center">
            <h1 class="display-1">404</h1>
            <h3>Page Not Found</h3>
            <p class="text-muted">The page you are looking for does not exist.</p>
            <p>Requested: ' . htmlspecialchars($requestUri) . '</p>
            <a href="' . APP_URL . '/public/auth/login" class="btn btn-primary">Go to Login</a>
        </div>
    </body>
    </html>';
}