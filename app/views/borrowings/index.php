<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowings - <?php echo APP_NAME; ?></title>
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
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #eee; padding: 15px 20px; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .table thead th { border-bottom: 2px solid #e9ecef; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; transform: translateY(-1px); transition: all 0.2s; }
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.1); }
        .badge { padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .search-box { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .action-btn { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }
        .pagination { margin-top: 20px; }
        .pagination .page-link { border-radius: 8px; margin: 0 3px; color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .overdue-row { background-color: #fff5f5 !important; }
        .status-borrowed { background: #e3f2fd; color: #1565c0; }
        .status-returned { background: #e8f5e9; color: #2e7d32; }
        .status-overdue { background: #ffebee; color: #c62828; }
        .book-icon { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; }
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
            <a href="<?php echo APP_URL; ?>/borrowings" class="active"><i class="fas fa-exchange-alt"></i><span>Borrowings</span></a>
            <a href="<?php echo APP_URL; ?>/reports"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold">Borrowing Management</h4>
                <p class="text-muted mb-0 small">Track book loans and returns</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <!-- Quick Actions & Search -->
        <div class="search-box">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="<?php echo APP_URL; ?>/borrowings/issue" class="btn btn-primary w-100"><i class="fas fa-plus me-2"></i>Issue Book</a>
                </div>
                <div class="col-md-3">
                    <a href="<?php echo APP_URL; ?>/borrowings/returnBook" class="btn btn-success w-100"><i class="fas fa-undo me-2"></i>Return Book</a>
                </div>
                <div class="col-md-3">
                    <form method="GET" class="d-flex">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="borrowed" <?php echo (($status ?? '') === 'borrowed') ? 'selected' : ''; ?>>Borrowed</option>
                            <option value="returned" <?php echo (($status ?? '') === 'returned') ? 'selected' : ''; ?>>Returned</option>
                            <option value="overdue" <?php echo (($status ?? '') === 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                        </select>
                        <button type="submit" class="btn btn-outline-secondary ms-2">Filter</button>
                    </form>
                </div>
                <div class="col-md-3">
                    <a href="<?php echo APP_URL; ?>/borrowings" class="btn btn-outline-secondary w-100">Clear Filter</a>
                </div>
            </div>
        </div>

        <!-- Borrowings Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-exchange-alt me-2"></i>Borrowings List</span>
                <span class="badge bg-primary"><?php echo $total; ?> Records</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Book</th>
                                <th>Member</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Return Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($borrowings)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-book-reader fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">No borrowings found</p>
                                </td>
                            </tr>
                            <?php else: $i = 1; foreach ($borrowings as $br): ?>
                            <?php 
                            $isOverdue = ($br['status'] === 'borrowed' || $br['status'] === 'overdue') && strtotime($br['due_date']) < strtotime(date('Y-m-d'));
                            $rowClass = $isOverdue ? 'overdue-row' : '';
                            ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td class="text-muted"><?php echo $i++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="book-icon me-3"><i class="fas fa-book"></i></div>
                                        <div>
                                            <strong><?php echo truncate($br['book_title'], 25); ?></strong>
                                            <br><small class="text-muted"><?php echo $br['book_author']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong><?php echo $br['member_name']; ?></strong>
                                    <br><small class="text-muted"><?php echo $br['member_email']; ?></small>
                                </td>
                                <td><?php echo formatDate($br['issue_date']); ?></td>
                                <td>
                                    <?php echo formatDate($br['due_date']); ?>
                                    <?php if ($isOverdue): ?>
                                    <?php $daysOverdue = daysBetween($br['due_date'], date('Y-m-d')); ?>
                                    <br><span class="badge bg-danger"><?php echo $daysOverdue; ?> days late</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $br['return_date'] ? formatDate($br['return_date']) : '<span class="text-muted">-</span>'; ?></td>
                                <td class="text-center">
                                    <?php 
                                    $statusClass = ($br['status'] === 'returned') ? 'status-returned' : ($isOverdue ? 'status-overdue' : 'status-borrowed');
                                    $statusText = ($br['status'] === 'returned') ? 'Returned' : ($isOverdue ? 'Overdue' : 'Borrowed');
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($br['status'] !== 'returned'): ?>
                                    <a href="<?php echo APP_URL; ?>/borrowings/processReturn/<?php echo $br['id']; ?>" class="btn btn-sm btn-success" title="Process Return" onclick="return confirm('Process return for this book?')">
                                        <i class="fas fa-check"></i> Return
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted"><i class="fas fa-check-circle"></i> Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php 
        $baseUrl = APP_URL . '/borrowings';
        if (!empty($status)) $baseUrl .= '?status=' . $status;
        echo paginate($total, $page, ITEMS_PER_PAGE, $baseUrl);
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>