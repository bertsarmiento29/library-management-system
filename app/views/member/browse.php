<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books - <?php echo APP_NAME; ?></title>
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
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74,144,217,0.1); }
        .book-card { border-radius: 12px; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .book-cover { height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; }
        .badge-available { background: #28a745; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; }
        .pagination { margin-top: 20px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/member/dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/member/browse" class="active"><i class="fas fa-book"></i><span>Browse Books</span></a>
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
                <h4 class="mb-0 fw-bold"><i class="fas fa-book me-2"></i>Browse Available Books</h4>
                <p class="text-muted mb-0 small">Find and borrow books from our collection</p>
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

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by title, author, or ISBN..." value="<?php echo $search ?? ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (($categoryId ?? '') == $cat['id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Search</button>
                    </div>
                    <div class="col-md-2">
                        <a href="<?php echo APP_URL; ?>/member/browse" class="btn btn-outline-secondary w-100">Clear</a>
                    </div>
                    <div class="col-md-1">
                        <span class="badge bg-secondary py-2 px-3"><?php echo $total; ?> Books</span>
                    </div>
                </form>
            </div>
        </div>

        <!-- Books Grid -->
        <div class="row">
            <?php if (empty($books)): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                        <h5>No books found</h5>
                        <p class="text-muted">Try adjusting your search or filter</p>
                    </div>
                </div>
            </div>
            <?php else: foreach ($books as $book): ?>
            <div class="col-md-3 mb-4">
                <div class="card book-card h-100">
                    <div class="book-cover">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="card-body">
                        <h6 class="card-title mb-1"><?php echo truncate($book['title'], 35); ?></h6>
                        <p class="text-muted small mb-2"><?php echo $book['author']; ?></p>
                        <p class="small mb-2"><span class="badge bg-light text-dark"><?php echo $book['category_name'] ?? 'Uncategorized'; ?></span></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge-available"><?php echo $book['available']; ?> available</span>
                            <?php if ($book['available'] > 0): ?>
                            <a href="<?php echo APP_URL; ?>/member/borrow/<?php echo $book['id']; ?>" class="btn btn-sm btn-primary">Borrow</a>
                            <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>Unavailable</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- Pagination -->
        <?php 
        $baseUrl = APP_URL . '/member/browse';
        if (!empty($search)) $baseUrl .= '?search=' . urlencode($search);
        if (!empty($categoryId)) $baseUrl .= (strpos($baseUrl, '?') !== false ? '&' : '?') . 'category=' . $categoryId;
        echo paginate($total, $page, ITEMS_PER_PAGE, $baseUrl);
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>