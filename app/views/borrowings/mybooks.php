<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Books - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --success: #28a745; --warning: #ffc107; --danger: #dc3545; }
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
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
        .stat-box { padding: 20px; border-radius: 10px; text-align: center; }
        .table thead th { border-bottom: 2px solid #e9ecef; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/books"><i class="fas fa-book"></i><span>Books</span></a>
            <a href="<?php echo APP_URL; ?>/members"><i class="fas fa-users"></i><span>Members</span></a>
            <a href="<?php echo APP_URL; ?>/borrowings"><i class="fas fa-exchange-alt"></i><span>Borrowings</span></a>
            <a href="<?php echo APP_URL; ?>/borrowings/myBooks"><i class="fas fa-bookmark"></i><span>My Books</span></a>
            <a href="<?php echo APP_URL; ?>/reports"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-bookmark me-2"></i>My Books</h4>
                <p class="text-muted mb-0 small">View your borrowed books and history</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : ((getUserRole() === 'librarian') ? 'warning' : 'info'); ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-box" style="background: #fff3e0;">
                    <h3 class="mb-1 text-warning"><?php echo $stats['current']; ?></h3>
                    <p class="mb-0 text-muted">Current Books</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box" style="background: #e3f2fd;">
                    <h3 class="mb-1 text-primary"><?php echo $stats['total_borrowed']; ?></h3>
                    <p class="mb-0 text-muted">Total Borrowed</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box" style="background: #e8f5e9;">
                    <h3 class="mb-1 text-success"><?php echo $stats['returned']; ?></h3>
                    <p class="mb-0 text-muted">Returned</p>
                </div>
            </div>
        </div>

        <?php if (!empty($current)): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book me-2"></i>Currently Borrowed</span>
                <span class="badge bg-warning"><?php echo count($current); ?> Books</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th class="text-center">Days Left</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($current as $br): ?>
                            <?php 
                            $daysLeft = daysBetween(date('Y-m-d'), $br['due_date']);
                            $isOverdue = $daysLeft < 0;
                            ?>
                            <tr>
                                <td><strong><?php echo $br['title']; ?></strong><br><small class="text-muted"><?php echo $br['author']; ?></small></td>
                                <td><?php echo date('M d, Y', strtotime($br['issue_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($br['due_date'])); ?></td>
                                <td class="text-center">
                                    <?php if ($isOverdue): ?>
                                    <span class="badge bg-danger">Overdue by <?php echo abs($daysLeft); ?> days</span>
                                    <?php else: ?>
                                    <span class="badge bg-success"><?php echo $daysLeft; ?> days left</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($isOverdue): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                    <?php else: ?>
                                    <span class="badge bg-warning">Borrowed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-history me-2"></i>Borrowing History</span>
                <span class="badge bg-primary"><?php echo count($history); ?> Records</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $br): ?>
                            <tr>
                                <td><strong><?php echo $br['title']; ?></strong><br><small class="text-muted"><?php echo $br['author']; ?></small></td>
                                <td><?php echo date('M d, Y', strtotime($br['issue_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($br['due_date'])); ?></td>
                                <td><?php echo $br['return_date'] ? date('M d, Y', strtotime($br['return_date'])) : '-'; ?></td>
                                <td class="text-center">
                                    <?php if ($br['status'] === 'returned'): ?>
                                    <span class="badge bg-success">Returned</span>
                                    <?php elseif ($br['status'] === 'overdue'): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                    <?php else: ?>
                                    <span class="badge bg-warning">Borrowed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="<?php echo APP_URL; ?>/dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>