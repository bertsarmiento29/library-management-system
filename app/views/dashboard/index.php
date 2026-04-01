<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --success: #28a745; --warning: #ffc107; --danger: #dc3545; --info: #17a2b8; }
        body { background-color: #f5f7fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; left: 0; top: 0; background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%); color: white; padding-top: 20px; overflow-y: auto; z-index: 1000; }
        .sidebar-brand { padding: 20px; font-size: 1.3rem; font-weight: bold; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand i { color: var(--primary); }
        .sidebar-menu a { display: block; padding: 12px 20px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid var(--primary); }
        .sidebar-menu a i { width: 25px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .top-bar { background: white; padding: 15px 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.3s, box-shadow 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 30px rgba(0,0,0,0.12); }
        .stat-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stat-icon.primary { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .stat-icon.success { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; }
        .stat-icon.warning { background: linear-gradient(135deg, #f093fb, #f5576c); color: white; }
        .stat-icon.danger { background: linear-gradient(135deg, #eb3349, #f45c43); color: white; }
        .stat-icon.info { background: linear-gradient(135deg, #4facfe, #00f2fe); color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .card-header { background: white; border-bottom: 1px solid #eee; padding: 15px 20px; font-weight: 600; border-radius: 15px 15px 0 0 !important; }
        .table thead th { border-bottom: 2px solid #e9ecef; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
        .badge { padding: 5px 12px; border-radius: 20px; font-weight: 500; font-size: 0.8rem; }
        .activity-item { padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon { width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/books"><i class="fas fa-book"></i><span>Books</span></a>
            <a href="<?php echo APP_URL; ?>/members"><i class="fas fa-users"></i><span>Members</span></a>
            <a href="<?php echo APP_URL; ?>/borrowings"><i class="fas fa-exchange-alt"></i><span>Borrowings</span></a>
            <a href="<?php echo APP_URL; ?>/reports"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold">Dashboard</h4>
                <p class="text-muted mb-0 small">Welcome back! Here's your library overview.</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Books</p>
                            <h2 class="mb-0 fw-bold"><?php echo number_format($stats['total_books'] ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon primary"><i class="fas fa-book"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Available</p>
                            <h2 class="mb-0 fw-bold text-success"><?php echo number_format($stats['available_books'] ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Members</p>
                            <h2 class="mb-0 fw-bold"><?php echo number_format($stats['total_members'] ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon info"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Overdue</p>
                            <h2 class="mb-0 fw-bold text-danger"><?php echo number_format($overdueCount ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Borrowings -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-history me-2"></i>Recent Borrowings</span>
                        <a href="<?php echo APP_URL; ?>/borrowings" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Member</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentBorrowings)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No borrowings yet</td></tr>
                                <?php else: foreach ($recentBorrowings as $br): ?>
                                <tr>
                                    <td><strong><?php echo truncate($br['title'], 25); ?></strong><br><small class="text-muted"><?php echo $br['author']; ?></small></td>
                                    <td><?php echo $br['member_name']; ?></td>
                                    <td><?php echo formatDate($br['issue_date']); ?></td>
                                    <td><?php echo formatDate($br['due_date']); ?></td>
                                    <td>
                                        <?php 
                                        $isOverdue = strtotime($br['due_date']) < strtotime(date('Y-m-d'));
                                        $statusClass = ($br['status'] === 'returned') ? 'success' : ($isOverdue ? 'danger' : 'primary');
                                        $statusText = ($br['status'] === 'returned') ? 'Returned' : ($isOverdue ? 'Overdue' : 'Borrowed');
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><i class="fas fa-bell me-2"></i>Recent Activities</div>
                    <div class="card-body">
                        <?php if (empty($recentActivities)): ?>
                        <p class="text-muted text-center py-4">No activities</p>
                        <?php else: foreach ($recentActivities as $activity): ?>
                        <div class="activity-item d-flex align-items-center">
                            <div class="activity-icon bg-<?php echo (strpos($activity['action'], 'login') !== false) ? 'success' : 'primary'; ?> bg-opacity-10 text-<?php echo (strpos($activity['action'], 'login') !== false) ? 'success' : 'primary'; ?>">
                                <i class="fas fa-<?php echo (strpos($activity['action'], 'login') !== false) ? 'sign-in' : 'cog'; ?>"></i>
                            </div>
                            <div>
                                <strong class="small"><?php echo $activity['action']; ?></strong><br>
                                <small class="text-muted"><?php echo $activity['user_name'] ?? 'System'; ?></small>
                            </div>
                            <small class="text-muted ms-auto"><?php echo formatDate($activity['created_at'], 'M d, Y h:i A'); ?></small>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>