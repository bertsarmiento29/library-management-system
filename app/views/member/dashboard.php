<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --success: #28a745; --danger: #dc3545; --warning: #ffc107; }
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
        .stat-card { border-radius: 12px; padding: 20px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .activity-item { padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon { width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; }
        .book-cover { width: 40px; height: 55px; object-fit: cover; border-radius: 4px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #adb5bd; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/member/dashboard" class="active"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/member/browse"><i class="fas fa-book"></i><span>Browse Books</span></a>
            <a href="<?php echo APP_URL; ?>/member/myBooks"><i class="fas fa-bookmark"></i><span>My Books</span></a>
            <a href="<?php echo APP_URL; ?>/member/fines"><i class="fas fa-wallet"></i><span>My Fines</span></a>
            <a href="<?php echo APP_URL; ?>/member/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-user-circle me-2"></i>Welcome, <?php echo $_SESSION['user_name']; ?>!</h4>
                <p class="text-muted mb-0 small">Your library dashboard</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-info">Member</span>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); endif; ?>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 small opacity-75">Total Available</p>
                            <h3 class="mb-0"><?php echo $totalBooks; ?></h3>
                        </div>
                        <div class="stat-icon bg-white bg-opacity-25"><i class="fas fa-book"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 small opacity-75">Currently Borrowed</p>
                            <h3 class="mb-0"><?php echo $stats['current_borrowed']; ?></h3>
                        </div>
                        <div class="stat-icon bg-white bg-opacity-25"><i class="fas fa-bookmark"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 small opacity-75">Overdue Books</p>
                            <h3 class="mb-0"><?php echo $stats['overdue']; ?></h3>
                        </div>
                        <div class="stat-icon bg-white bg-opacity-25"><i class="fas fa-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 small opacity-75">Total Fines</p>
                            <h3 class="mb-0">₱<?php echo number_format($stats['total_fines'], 2); ?></h3>
                        </div>
                        <div class="stat-icon bg-white bg-opacity-25"><i class="fas fa-wallet"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><i class="fas fa-bolt me-2"></i>Quick Actions</div>
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="<?php echo APP_URL; ?>/member/browse" class="btn btn-primary"><i class="fas fa-search me-2"></i>Browse Books</a>
                            <a href="<?php echo APP_URL; ?>/member/myBooks" class="btn btn-outline-primary"><i class="fas fa-list me-2"></i>My Books</a>
                            <a href="<?php echo APP_URL; ?>/member/profile" class="btn btn-outline-primary"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><i class="fas fa-info-circle me-2"></i>Borrowing Info</div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Max Books:</strong> <?php echo MAX_BOOKS_PER_USER; ?> books</p>
                        <p class="mb-2"><strong>Loan Period:</strong> <?php echo DEFAULT_LOAN_DAYS; ?> days</p>
                        <p class="mb-0"><strong>Fine Rate:</strong> ₱<?php echo FINE_PER_DAY; ?>/day</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header"><i class="fas fa-history me-2"></i>Recent Activity</div>
            <div class="card-body">
                <?php if (empty($recentActivity)): ?>
                <p class="text-muted text-center py-4">No recent activity</p>
                <?php else: ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $activity): ?>
                    <div class="activity-item d-flex align-items-center">
                        <div class="activity-icon bg-<?php echo ($activity['status'] === 'returned') ? 'success' : 'primary'; ?> bg-opacity-10 text-<?php echo ($activity['status'] === 'returned') ? 'success' : 'primary'; ?>">
                            <i class="fas fa-<?php echo ($activity['status'] === 'returned') ? 'undo' : 'book'; ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <strong class="small"><?php echo htmlspecialchars($activity['title']); ?></strong><br>
                            <small class="text-muted"><?php echo ucfirst($activity['status']); ?></small>
                        </div>
                        <small class="text-muted"><?php echo formatDate($activity['created_at'], 'M d, Y h:i A'); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>