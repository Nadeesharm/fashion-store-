<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isAdmin()) {
    redirect(ADMIN_URL . 'dashboard.php');
}

$page_title = 'Admin Login';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        redirect(ADMIN_URL . 'login.php');
    }
    
    if (loginAdmin($email, $password)) {
        redirect(ADMIN_URL . 'dashboard.php');
    } else {
        $_SESSION['error'] = 'Invalid email or password';
        redirect(ADMIN_URL . 'login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FashionStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bs-primary: #A2CB8B; }
        .text-primary { color: #A2CB8B !important; }
        .bg-primary { background-color: #A2CB8B !important; }
        .btn-primary { background-color: #A2CB8B; border-color: #A2CB8B; }
        .btn-primary:hover { background-color: #8ab36d; border-color: #8ab36d; }
        .btn-outline-primary { color: #A2CB8B; border-color: #A2CB8B; }
        .btn-outline-primary:hover { background-color: #A2CB8B; border-color: #A2CB8B; color: #fff; }
        .form-select { border-color: #A2CB8B; color: #3B4953; background-color: #fff; }
        .form-select:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        select.form-select { border-color: #A2CB8B !important; color: #3B4953 !important; }
        /* Dropdown styling */
        .dropdown-menu { border: 1px solid #A2CB8B; }
        .dropdown-item:hover, .dropdown-item:focus { background-color: #A2CB8B; color: #fff; }
        .form-control:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        /* Button focus/active */
        .btn:focus, .btn:active { background-color: #A2CB8B !important; border-color: #A2CB8B !important; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/admin.css">
</head>
<body class="admin-login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header text-center">
                <h3>Fashion<span class="text-primary">Store</span></h3>
                <p>Admin Panel Login</p>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 btn-lg">Login</button>
            </form>
            
            <div class="login-footer text-center mt-4">
                <a href="<?php echo SITE_URL; ?>/index.php" class="text-muted">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
