<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popular Books Report - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --warning: #ffc107; }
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
        .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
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
            <a href="<?php echo APP_URL; ?>/reports" class="active"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-star me-2 text-warning"></i>Popular Books</h4>
                <p class="text-muted mb-0 small">Most frequently borrowed books</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-center">
                    <div class="col-auto">
                        <label class="form-label mb-0">Show Top:</label>
                    </div>
                    <div class="col-auto">
                        <select name="limit" class="form-select" onchange="this.form.submit()">
                            <option value="5" <?php echo ($limit == 5) ? 'selected' : ''; ?>>Top 5</option>
                            <option value="10" <?php echo ($limit == 10) ? 'selected' : ''; ?>>Top 10</option>
                            <option value="20" <?php echo ($limit == 20) ? 'selected' : ''; ?>>Top 20</option>
                            <option value="50" <?php echo ($limit == 50) ? 'selected' : ''; ?>>Top 50</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Popular Books</span>
                <span class="badge bg-warning"><?php echo count($popular); ?> Books</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Rank</th>
                                <th>Book</th>
                                <th>ISBN</th>
                                <th>Category</th>
                                <th class="text-center">Total Copies</th>
                                <th class="text-center">Available</th>
                                <th class="text-center">Times Borrowed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($popular as $i => $book): ?>
                            <tr>
                                <td class="text-center">
                                    <?php if ($i == 0): ?>
                                    <span class="badge bg-warning text-dark">1st</span>
                                    <?php elseif ($i == 1): ?>
                                    <span class="badge bg-secondary">2nd</span>
                                    <?php elseif ($i == 2): ?>
                                    <span class="badge bg-info">3rd</span>
                                    <?php else: ?>
                                    <?php echo $i + 1; ?>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo $book['title']; ?></strong><br><small class="text-muted"><?php echo $book['author']; ?></small></td>
                                <td><code><?php echo $book['isbn']; ?></code></td>
                                <td><span class="badge bg-light text-dark"><?php echo $book['category_name'] ?? '-'; ?></span></td>
                                <td class="text-center"><?php echo $book['quantity']; ?></td>
                                <td class="text-center"><?php echo $book['available']; ?></td>
                                <td class="text-center"><span class="badge bg-primary"><?php echo $book['borrow_count']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>