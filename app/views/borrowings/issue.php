<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --success: #28a745; }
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
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-success { background: var(--success); border-color: var(--success); }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74,144,217,0.1); }
        .info-icon { width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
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

    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-book-reader me-2"></i>Issue Book</h4>
                <p class="text-muted mb-0 small">Assign a book to a member</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); endif; ?>

        <form method="POST" action="<?php echo APP_URL; ?>/borrowings/storeIssue">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-book me-2"></i>Select Book
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Available Books *</label>
                                <select class="form-select" name="book_id" required>
                                    <option value="">Select a book</option>
                                    <?php foreach ($books as $book): ?>
                                    <option value="<?php echo $book['id']; ?>">
                                        <?php echo htmlspecialchars($book['title']); ?> by <?php echo htmlspecialchars($book['author']); ?> 
                                        (<?php echo $book['available']; ?> available)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if (empty($books)): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>No books available for borrowing.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="card-header">
                            <i class="fas fa-user me-2"></i>Select Member
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Active Members *</label>
                                <select class="form-select" name="user_id" required>
                                    <option value="">Select a member</option>
                                    <?php foreach ($members as $member): ?>
                                    <option value="<?php echo $member['id']; ?>">
                                        <?php echo htmlspecialchars($member['name']); ?> (<?php echo htmlspecialchars($member['email']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if (empty($members)): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>No active members found.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-cog me-2"></i>Loan Settings
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Loan Period (days)</label>
                                <input type="number" class="form-control" name="loan_days" 
                                       value="<?php echo DEFAULT_LOAN_DAYS; ?>" min="1" max="90">
                                <small class="text-muted">Default: <?php echo DEFAULT_LOAN_DAYS; ?> days</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success" <?php echo (empty($books) || empty($members)) ? 'disabled' : ''; ?>>
                    <i class="fas fa-check me-2"></i>Issue Book
                </button>
                <a href="<?php echo APP_URL; ?>/borrowings" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>