<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Dashboard'; ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90d9;
            --secondary-color: #6c757d;
            --sidebar-width: 250px;
        }
        body { background-color: #f4f6f9; }
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding-top: 20px;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 1.3rem;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand i { color: var(--primary-color); }
        .sidebar-menu { padding: 10px 0; }
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid var(--primary-color);
        }
        .sidebar-menu a i { width: 25px; }
        .main-content { margin-left: var(--sidebar-width); padding: 20px; }
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .table-responsive { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .badge-overdue { background-color: #dc3545; }
        .badge-returned { background-color: #198754; }
        .badge-borrowed { background-color: #0d6efd; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar-brand, .sidebar-menu a span { display: none; }
            .main-content { margin-left: 60px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-book-open me-2"></i>
            <span>Library</span>
        </div>
        <div class="sidebar-menu">
            <a href="<?php echo APP_URL; ?>/dashboard" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <?php if (isLibrarian()): ?>
            <a href="<?php echo APP_URL; ?>/books">
                <i class="fas fa-book"></i>
                <span>Books</span>
            </a>
            <a href="<?php echo APP_URL; ?>/members">
                <i class="fas fa-users"></i>
                <span>Members</span>
            </a>
            <a href="<?php echo APP_URL; ?>/borrowings">
                <i class="fas fa-exchange-alt"></i>
                <span>Borrowings</span>
            </a>
            <a href="<?php echo APP_URL; ?>/reports">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <?php else: ?>
            <a href="<?php echo APP_URL; ?>/borrowings/myBooks">
                <i class="fas fa-book-reader"></i>
                <span>My Books</span>
            </a>
            <a href="<?php echo APP_URL; ?>/books">
                <i class="fas fa-search"></i>
                <span>Browse Books</span>
            </a>
            <?php endif; ?>
            
            <a href="<?php echo APP_URL; ?>/auth/profile">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="<?php echo APP_URL; ?>/auth/logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><?php echo $title ?? 'Dashboard'; ?></h4>
            <div class="d-flex align-items-center">
                <span class="me-3">Welcome, <strong><?php echo $_SESSION['user_name'] ?? 'User'; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : ((getUserRole() === 'librarian') ? 'warning' : 'info'); ?>">
                    <?php echo ucfirst(getUserRole() ?? 'User'); ?>
                </span>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php echo showMessage(); ?>

        <!-- Page Content -->
        <?php echo $content ?? ''; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        // Auto-dismiss alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
</body>
</html>
