<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Books - <?php echo APP_NAME; ?></title>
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
        .card-header { background: white; border-bottom: 1px solid #eee; padding: 15px 20px; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .table thead th { border-bottom: 2px solid #e9ecef; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; }
        .book-cover { width: 40px; height: 55px; object-fit: cover; border-radius: 4px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #adb5bd; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/member/dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/member/browse"><i class="fas fa-book"></i><span>Browse Books</span></a>
            <a href="<?php echo APP_URL; ?>/member/myBooks" class="active"><i class="fas fa-bookmark"></i><span>My Books</span></a>
            <a href="<?php echo APP_URL; ?>/member/fines"><i class="fas fa-wallet"></i><span>My Fines</span></a>
            <a href="<?php echo APP_URL; ?>/member/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-bookmark me-2"></i>My Borrowed Books</h4>
                <p class="text-muted mb-0 small">Manage your borrowed books and returns</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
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

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-bookmark me-2"></i><?php echo $stats['current_borrowed']; ?></h5>
                        <p class="mb-0">Currently Borrowed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i><?php echo $stats['overdue']; ?></h5>
                        <p class="mb-0">Overdue</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-history me-2"></i><?php echo $stats['total_borrowed']; ?></h5>
                        <p class="mb-0">Total Borrowed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>Borrowed Books</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($myBooks)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h5>No books borrowed</h5>
                    <p class="text-muted">Browse our collection to borrow books</p>
                    <a href="<?php echo APP_URL; ?>/member/browse" class="btn btn-primary">Browse Books</a>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>ISBN</th>
                                <th>Category</th>
                                <th>Borrowed Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myBooks as $book): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="book-cover me-3"><i class="fas fa-book"></i></div>
                                        <div>
                                            <strong><?php echo truncate($book['title'], 25); ?></strong><br>
                                            <small class="text-muted"><?php echo $book['author']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><code><?php echo $book['isbn'] ?? '-'; ?></code></td>
                                <td><span class="badge bg-light text-dark"><?php echo $book['category_name'] ?? '-'; ?></span></td>
                                <td><?php echo formatDate($book['issue_date']); ?></td>
                                <td>
                                    <?php 
                                    $isOverdue = strtotime($book['due_date']) < strtotime(date('Y-m-d')) && $book['status'] !== 'returned';
                                    echo '<span class="' . ($isOverdue ? 'text-danger fw-bold' : '') . '">' . formatDate($book['due_date']) . '</span>';
                                    ?>
                                </td>
                                <td>
                                    <?php if ($book['status'] === 'borrowed'): ?>
                                    <span class="badge bg-primary">Borrowed</span>
                                    <?php elseif ($book['status'] === 'overdue'): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                    <?php else: ?>
                                    <span class="badge bg-success">Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($book['status'] === 'borrowed' || $book['status'] === 'overdue'): ?>
                                    <a href="<?php echo APP_URL; ?>/member/return/<?php echo $book['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Return this book?<?php echo (strtotime($book['due_date']) < strtotime(date('Y-m-d'))) ? ' It is overdue and a fine may be applied.' : ''; ?>')">
                                        <i class="fas fa-undo me-1"></i>Return
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted">Returned</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>