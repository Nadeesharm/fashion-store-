<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

$admin_name = $_SESSION['admin_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Dashboard - FashionStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #A2CB8B;
            --bs-dark: #252525;
        }
        .text-primary { color: #A2CB8B !important; }
        .bg-primary { background-color: #A2CB8B !important; }
        .btn-primary { background-color: #A2CB8B; border-color: #A2CB8B; }
        .btn-primary:hover { background-color: #8ab36d; border-color: #8ab36d; }
        .btn-outline-primary { color: #A2CB8B; border-color: #A2CB8B; }
        .btn-outline-primary:hover { background-color: #A2CB8B; border-color: #A2CB8B; color: #fff; }
        .form-select { border-color: #A2CB8B; color: #3B4953; background-color: #fff; }
        .form-select:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        select.form-select { 
            border-color: #A2CB8B !important; 
            color: #3B4953 !important;
        }
        .link-primary { color: #A2CB8B; }
        .border-primary { border-color: #A2CB8B !important; }
        .sidebar .nav-link.active { background-color: #A2CB8B; }
        .sidebar { background-color: #252525 !important; }
        /* Dropdown styling */
        .dropdown-menu { border: 1px solid #A2CB8B; }
        .dropdown-item:hover, .dropdown-item:focus { background-color: #A2CB8B; color: #fff; }
        .dropdown-item.active, .dropdown-item:active { background-color: #A2CB8B; color: #fff; }
        .form-control:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        /* Button focus/active states */
        .btn:focus, .btn:active { background-color: #A2CB8B !important; border-color: #A2CB8B !important; }
        .btn-outline-primary:focus, .btn-outline-primary:active { background-color: #A2CB8B !important; border-color: #A2CB8B !important; color: #fff !important; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/admin.css">
</head>
<body>
    <div class="d-flex">
        <nav class="sidebar bg-dark">
            <div class="sidebar-header">
                <a href="<?php echo ADMIN_URL; ?>dashboard.php" class="brand">
                    <span class="text-white">Fashion</span><span class="text-primary">Store</span>
                    <span class="badge bg-primary">Admin</span>
                </a>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>categories.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>products.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                        <i class="fas fa-box"></i> Products
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>orders.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>reviews.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : ''; ?>">
                        <i class="fas fa-star"></i> Reviews
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="nav-link" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Website
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo ADMIN_URL; ?>logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="main-content flex-grow-1">
            <header class="top-bar bg-white shadow-sm">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0"><?php echo $page_title ?? 'Dashboard'; ?></h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i> <?php echo $admin_name; ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>profile.php">Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>logout.php">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="content-wrapper">
