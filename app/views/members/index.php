<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --secondary: #6c757d; --success: #28a745; --danger: #dc3545; --warning: #ffc107; }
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
        .btn-primary:hover { background: #357abd; border-color: #357abd; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.1); }
        .badge { padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .search-box { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .action-btn { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }
        .avatar { width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .pagination { margin-top: 20px; }
        .pagination .page-link { border-radius: 8px; margin: 0 3px; color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/books"><i class="fas fa-book"></i><span>Books</span></a>
            <a href="<?php echo APP_URL; ?>/members" class="active"><i class="fas fa-users"></i><span>Members</span></a>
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
                <h4 class="mb-0 fw-bold">Member Management</h4>
                <p class="text-muted mb-0 small">Manage library members</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-box">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="<?php echo $search ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" <?php echo (($status ?? '') === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (($status ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Search</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo APP_URL; ?>/members" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo APP_URL; ?>/members/create" class="btn btn-success w-100"><i class="fas fa-plus"></i></a>
                </div>
            </form>
        </div>

        <!-- Members Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-2"></i>Members List</span>
                <span class="badge bg-primary"><?php echo $total; ?> Members</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Member</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Joined</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($members)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">No members found</p>
                                </td>
                            </tr>
                            <?php else: $i = 1; foreach ($members as $member): ?>
                            <tr>
                                <td class="text-muted"><?php echo $i++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <?php echo strtoupper(substr($member['name'], 0, 2)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo $member['name']; ?></strong>
                                            <br><small class="text-muted">ID: <?php echo str_pad($member['id'], 4, '0', STR_PAD_LEFT); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $member['email']; ?></td>
                                <td><i class="fas fa-phone me-2 text-muted"></i><?php echo $member['phone']; ?></td>
                                <td><?php echo truncate($member['address'] ?? '-', 25); ?></td>
                                <td class="text-center">
                                    <?php if ($member['status'] === 'active'): ?>
                                    <span class="badge status-active"><i class="fas fa-check-circle me-1"></i>Active</span>
                                    <?php else: ?>
                                    <span class="badge status-inactive"><i class="fas fa-times-circle me-1"></i>Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-muted"><?php echo formatDate($member['created_at']); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo APP_URL; ?>/members/show/<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-info action-btn" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="<?php echo APP_URL; ?>/members/edit/<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-primary action-btn" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="<?php echo APP_URL; ?>/members/delete/<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-danger action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this member?')"><i class="fas fa-trash"></i></a>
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
        $baseUrl = APP_URL . '/members';
        if (!empty($search)) $baseUrl .= '?search=' . urlencode($search);
        if (!empty($status)) $baseUrl .= (strpos($baseUrl, '?') !== false ? '&' : '?') . 'status=' . $status;
        echo paginate($total, $page, ITEMS_PER_PAGE, $baseUrl);
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>