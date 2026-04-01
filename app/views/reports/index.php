<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --secondary: #6c757d; --success: #28a745; --danger: #dc3545; --warning: #ffc107; --info: #17a2b8; }
        body { background-color: #f5f7fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; left: 0; top: 0; background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%); color: white; padding-top: 20px; overflow-y: auto; z-index: 1000; }
        .sidebar-brand { padding: 20px; font-size: 1.3rem; font-weight: bold; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand i { color: var(--primary); }
        .sidebar-menu a { display: block; padding: 12px 20px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid var(--primary); }
        .sidebar-menu a i { width: 25px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .top-bar { background: white; padding: 15px 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #eee; padding: 15px 20px; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .report-card { background: white; border: none; border-radius: 12px; padding: 30px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); transition: all 0.3s; cursor: pointer; text-decoration: none; display: block; }
        .report-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .report-card .icon-wrapper { width: 70px; height: 70px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 15px; }
        .report-card h5 { color: #333; font-weight: 600; margin-bottom: 8px; }
        .report-card p { color: #6c757d; font-size: 0.9rem; margin-bottom: 0; }
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #357abd; border-color: #357abd; }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); color: white; }
        .export-section { background: white; border: none; border-radius: 12px; padding: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/books"><i class="fas fa-book"></i><span>Books</span></a>
            <a href="<?php echo APP_URL; ?>/members"><i class="fas fa-users"></i><span>Members</span></a>
            <a href="<?php echo APP_URL; ?>/borrowings"><i class="fas fa-exchange-alt"></i><span>Borrowings</span></a>
            <a href="<?php echo APP_URL; ?>/reports" class="active"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold">Reports & Analytics</h4>
                <p class="text-muted mb-0 small">View comprehensive library reports and statistics</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <!-- Report Cards Grid -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/books" class="report-card text-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5>Books Report</h5>
                    <p>View complete inventory of all books</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/borrowings" class="report-card text-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h5>Borrowings</h5>
                    <p>View all borrowing records</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/overdue" class="report-card text-center">
                    <div class="icon-wrapper bg-danger bg-opacity-10 text-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h5>Overdue Books</h5>
                    <p>View all overdue items</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/popular" class="report-card text-center">
                    <div class="icon-wrapper bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5>Popular Books</h5>
                    <p>Most frequently borrowed books</p>
                </a>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/members" class="report-card text-center">
                    <div class="icon-wrapper bg-info bg-opacity-10 text-info">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Members</h5>
                    <p>Member statistics and activity</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="<?php echo APP_URL; ?>/reports/fines" class="report-card text-center">
                    <div class="icon-wrapper bg-secondary bg-opacity-10 text-secondary">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h5>Fines</h5>
                    <p>Fine management and payments</p>
                </a>
            </div>
        </div>

        <!-- Export Section -->
        <div class="export-section">
            <h5 class="mb-4"><i class="fas fa-download me-2"></i>Export Data</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo APP_URL; ?>/reports/export/books" class="btn btn-outline-primary">
                    <i class="fas fa-file-csv me-2"></i>Export Books
                </a>
                <a href="<?php echo APP_URL; ?>/reports/export/borrowings" class="btn btn-outline-success">
                    <i class="fas fa-file-csv me-2"></i>Export Borrowings
                </a>
                <a href="<?php echo APP_URL; ?>/reports/export/overdue" class="btn btn-outline-danger">
                    <i class="fas fa-file-csv me-2"></i>Export Overdue
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>