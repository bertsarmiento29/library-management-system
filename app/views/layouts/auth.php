<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Login'; ?> - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-header h3 { margin: 0; font-weight: 600; }
        .login-header p { margin: 5px 0 0; opacity: 0.9; }
        .login-body { padding: 40px; }
        .form-label { font-weight: 500; color: #333; }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            font-size: 1rem;
            transition: transform 0.2s;
        }
        .btn-login:hover { transform: translateY(-2px); }
        .form-check-label { color: #666; }
        .login-footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        .login-footer a { color: #667eea; text-decoration: none; }
        .login-footer a:hover { text-decoration: underline; }
        .error-message { color: #dc3545; font-size: 0.875rem; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <h3><i class="fas fa-book-open me-2"></i><?php echo APP_NAME; ?></h3>
                <p><?php echo $subtitle ?? 'Sign in to your account'; ?></p>
            </div>
            <div class="login-body">
                <!-- Flash Messages -->
                <?php echo showMessage(); ?>
                
                <!-- Page Content -->
                <?php echo $content ?? ''; ?>
            </div>
            <div class="login-footer">
                <?php if (isset($showRegisterLink) && $showRegisterLink): ?>
                    <p class="mb-0">Don't have an account? <a href="<?php echo APP_URL; ?>/auth/register">Register</a></p>
                <?php else: ?>
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
