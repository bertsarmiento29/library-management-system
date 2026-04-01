<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?php echo APP_NAME; ?></title>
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
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #357abd; border-color: #357abd; }
        .btn-warning { background: var(--warning); border-color: var(--warning); color: #333; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.1); }
        
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 20px; position: relative; overflow: hidden; }
        .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .profile-avatar-initials { font-size: 36px; font-weight: 600; }
        .avatar-edit-btn { position: absolute; bottom: 0; right: 0; width: 36px; height: 36px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; cursor: pointer; border: 2px solid white; }
        
        .stat-box { padding: 15px; border-radius: 10px; text-align: center; background: #f8f9fa; transition: transform 0.2s; }
        .stat-box:hover { transform: translateY(-3px); }
        .stat-box i { font-size: 24px; margin-bottom: 8px; }
        .stat-box .number { font-size: 24px; font-weight: bold; }
        .stat-box .label { font-size: 12px; color: #6c757d; }
        
        .activity-item { display: flex; align-items: flex-start; padding: 12px 0; border-bottom: 1px solid #eee; }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0; }
        .activity-content { flex-grow: 1; }
        .activity-title { font-weight: 500; margin-bottom: 2px; }
        .activity-meta { font-size: 12px; color: #6c757d; }
        
        .book-item { display: flex; align-items: center; padding: 12px; background: #f8f9fa; border-radius: 8px; margin-bottom: 10px; }
        .book-item:last-child { margin-bottom: 0; }
        .book-cover { width: 40px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 4px; display: flex; align-items: center; justify-content: center; color: white; margin-right: 12px; flex-shrink: 0; }
        .book-info { flex-grow: 1; min-width: 0; }
        .book-title { font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .book-due { font-size: 12px; }
        
        .due-soon { color: var(--warning); }
        .overdue-text { color: var(--danger); font-weight: 600; }
        
        .input-group-text { background: #f8f9fa; border-color: #e0e0e0; }
        
        .quick-link { display: block; padding: 15px; border-radius: 10px; text-decoration: none; transition: all 0.3s; text-align: center; }
        .quick-link:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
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
            <a href="<?php echo APP_URL; ?>/reports"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile" class="active"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold"><i class="fas fa-user-circle me-2"></i>My Profile</h4>
                <p class="text-muted mb-0 small">Manage your account</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : ((getUserRole() === 'librarian') ? 'warning' : 'info'); ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); endif; ?>

        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-4">
                <!-- Profile Card -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="profile-avatar position-relative">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?php echo APP_URL . htmlspecialchars($user['avatar']); ?>" alt="Profile">
                            <?php else: ?>
                                <?php 
                                $initials = '';
                                $nameParts = explode(' ', $user['name']);
                                foreach ($nameParts as $part) {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                                ?>
                                <span class="profile-avatar-initials"><?php echo substr($initials, 0, 2); ?></span>
                            <?php endif; ?>
                            <label for="avatarInput" class="avatar-edit-btn">
                                <i class="fas fa-camera"></i>
                            </label>
                        </div>
                        <form method="POST" action="<?php echo APP_URL; ?>/auth/updateAvatar" id="avatarForm" enctype="multipart/form-data" class="d-none">
                            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
                            <input type="file" id="avatarInput" name="avatar" accept="image/*" onchange="document.getElementById('avatarForm').submit()">
                        </form>
                        
                        <h5 class="mb-1"><?php echo htmlspecialchars($user['name']); ?></h5>
                        <p class="text-muted mb-2"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : ((getUserRole() === 'librarian') ? 'warning' : 'info'); ?>"><?php echo ucfirst($user['role_name'] ?? 'Member'); ?></span>
                    </div>
                </div>

                <!-- Stats -->
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Statistics</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="stat-box">
                                    <i class="fas fa-book text-primary"></i>
                                    <div class="number text-primary"><?php echo intval($user['stats']['total_borrowed'] ?? 0); ?></div>
                                    <div class="label">Total</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <div class="number text-success"><?php echo intval($user['stats']['returned'] ?? 0); ?></div>
                                    <div class="label">Returned</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <i class="fas fa-clock text-warning"></i>
                                    <div class="number text-warning"><?php echo intval($user['stats']['current'] ?? 0); ?></div>
                                    <div class="label">Current</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                    <div class="number text-danger"><?php echo intval($user['stats']['overdue'] ?? 0); ?></div>
                                    <div class="label">Overdue</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-bolt me-2"></i>Quick Links</div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="<?php echo APP_URL; ?>/borrowings/myBooks" class="quick-link bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-book-reader d-block mb-1"></i> My Books
                            </a>
                            <a href="<?php echo APP_URL; ?>/books" class="quick-link bg-success bg-opacity-10 text-success">
                                <i class="fas fa-search d-block mb-1"></i> Browse Books
                            </a>
                            <a href="<?php echo APP_URL; ?>/dashboard" class="quick-link bg-info bg-opacity-10 text-info">
                                <i class="fas fa-home d-block mb-1"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Account Details -->
                <div class="card">
                    <div class="card-header"><i class="fas fa-id-card me-2"></i>Account Details</div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'Not set'); ?></p>
                        <p class="mb-2"><strong>Address:</strong> <?php echo htmlspecialchars($user['address'] ?? 'Not set'); ?></p>
                        <p class="mb-0"><strong>Joined:</strong> <?php echo date('M d, Y', strtotime($user['created_at'] ?? date('Y-m-d'))); ?></p>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Current Books -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-book me-2"></i>Currently Borrowed Books</span>
                        <a href="<?php echo APP_URL; ?>/borrowings/myBooks" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($user['current_books']) && is_array($user['current_books'])): ?>
                            <?php foreach ($user['current_books'] as $book): ?>
                                <?php 
                                $daysLeft = 0;
                                if (!empty($book['due_date'])) {
                                    $dueDate = strtotime($book['due_date']);
                                    $today = strtotime(date('Y-m-d'));
                                    $daysLeft = round(($dueDate - $today) / (60 * 60 * 24));
                                }
                                $dueClass = $daysLeft < 0 ? 'overdue-text' : ($daysLeft <= 3 ? 'due-soon' : '');
                                ?>
                                <div class="book-item">
                                    <div class="book-cover"><i class="fas fa-book"></i></div>
                                    <div class="book-info">
                                        <div class="book-title"><?php echo htmlspecialchars($book['title'] ?? 'Unknown Book'); ?></div>
                                        <div class="book-due <?php echo $dueClass; ?>">
                                            <?php if ($daysLeft < 0): ?>
                                                Overdue by <?php echo abs($daysLeft); ?> days
                                            <?php elseif ($daysLeft == 0): ?>
                                                Due today
                                            <?php else: ?>
                                                Due in <?php echo $daysLeft; ?> days
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
                                <p>No books currently borrowed</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-history me-2"></i>Recent Activity</div>
                    <div class="card-body">
                        <?php if (!empty($user['recent_activity']) && is_array($user['recent_activity'])): ?>
                            <?php foreach ($user['recent_activity'] as $activity): ?>
                                <div class="activity-item">
                                    <?php 
                                    $iconClass = 'bg-success';
                                    $icon = 'fa-check';
                                    if ($activity['status'] ?? '' === 'borrowed') {
                                        $iconClass = 'bg-primary';
                                        $icon = 'fa-book';
                                    } elseif ($activity['status'] ?? '' === 'overdue') {
                                        $iconClass = 'bg-danger';
                                        $icon = 'fa-exclamation';
                                    }
                                    ?>
                                    <div class="activity-icon <?php echo $iconClass; ?>">
                                        <i class="fas <?php echo $icon; ?> text-white"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-title">
                                            <?php echo htmlspecialchars($activity['content'] ?? 'Activity'); ?>
                                        </div>
                                        <div class="activity-meta">
                                            <?php echo htmlspecialchars($activity['sub'] ?? ''); ?> &bull; 
                                            <?php echo date('M d, Y', strtotime($activity['date'] ?? 'now')); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-history fa-3x mb-3 d-block"></i>
                                <p>No recent activity</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Edit Profile Form -->
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-user-edit me-2"></i>Edit Profile</div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo APP_URL; ?>/auth/updateProfile">
                            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                        <input type="text" class="form-control" value="<?php echo ucfirst($user['status'] ?? 'active'); ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card">
                    <div class="card-header"><i class="fas fa-lock me-2"></i>Change Password</div>
                    <div class="card-body">
                        <form method="POST" action="<?php echo APP_URL; ?>/auth/updatePassword">
                            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Current Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" name="new_password" class="form-control" required minlength="6">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-2"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>