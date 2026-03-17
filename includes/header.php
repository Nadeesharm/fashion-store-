<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

$db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$categories = $db->resultSet();

$cart_count = 0;
$session_id = session_id();

if (isset($_SESSION['user_id'])) {
    $db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM cart WHERE user_id = :user_id");
    $db->bind(':user_id', $_SESSION['user_id']);
} else {
    $db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM cart WHERE session_id = :session_id");
    $db->bind(':session_id', $session_id);
}
$cart_result = $db->single();
$cart_count = $cart_result['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Clothing Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #A2CB8B;
            --bs-dark: #3B4953;
        }
        .text-primary { color: #A2CB8B !important; }
        .bg-primary { background-color: #A2CB8B !important; }
        .btn-primary { background-color: #A2CB8B; border-color: #A2CB8B; }
        .btn-primary:hover { background-color: #8ab36d; border-color: #8ab36d; }
        .btn-outline-primary { color: #A2CB8B; border-color: #A2CB8B; }
        .btn-outline-primary:hover { background-color: #A2CB8B; border-color: #A2CB8B; color: #fff; }
        .add-to-cart-btn, .add-to-cart-detail { background-color: #A2CB8B !important; border-color: #A2CB8B !important; }
        .add-to-cart-btn:hover, .add-to-cart-detail:hover { background-color: #8ab36d !important; border-color: #8ab36d !important; }
        .form-select { border-color: #A2CB8B; color: #3B4953; background-color: #fff; }
        .form-select:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        select.form-select { 
            border-color: #A2CB8B !important; 
            color: #3B4953 !important;
        }
        select.form-select:focus {
            border-color: #A2CB8B !important;
            box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25) !important;
        }
        /* Dropdown menu styling */
        .dropdown-menu { border: 1px solid #A2CB8B; }
        .dropdown-item { color: #3B4953; }
        .dropdown-item:hover, .dropdown-item:focus { background-color: #A2CB8B; color: #fff; }
        .dropdown-item.active, .dropdown-item:active { background-color: #A2CB8B; color: #fff; }
        .dropdown-divider { border-top-color: #A2CB8B; }
        /* Navbar dropdown toggle */
        .navbar-light .navbar-nav .nav-link.dropdown-toggle::after { border-color: #A2CB8B; }
        /* Form controls focus */
        .form-control:focus { border-color: #A2CB8B; box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25); }
        /* Button focus/active states */
        .btn:focus, .btn:active, .btn-primary:focus, .btn-primary:active { 
            background-color: #A2CB8B !important; 
            border-color: #A2CB8B !important; 
            box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25) !important;
        }
        .btn-outline-primary:focus, .btn-outline-primary:active { 
            background-color: #A2CB8B !important; 
            border-color: #A2CB8B !important; 
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(162, 203, 139, 0.25) !important;
        }
        .link-primary { color: #A2CB8B; }
        .border-primary { border-color: #A2CB8B !important; }
        .text-dark { color: #252525 !important; }
        .bg-dark { background-color: #252525 !important; }
        .navbar { background-color: #fff !important; }
        .top-bar { background-color: #252525 !important; }
        .navbar-light .navbar-nav .nav-link.active,
        .navbar-light .navbar-nav .nav-link:hover { color: #A2CB8B; }
        .dropdown-item:hover,
        .dropdown-item:focus { background-color: #A2CB8B; color: #fff; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/style.css">
</head>
<body>
    <header class="header-section">
        <div class="top-bar bg-dark text-white py-2">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <span><i class="fas fa-phone"></i> +1 234 567 8900</span>
                        <span class="ms-3"><i class="fas fa-envelope"></i> info@clothingstore.com</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand" href="<?php echo SITE_URL; ?>/index.php">
                    <span class="brand-text">Fashion<span class="text-primary">Store</span></span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/index.php">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-bs-toggle="dropdown">
                                Categories
                            </a>
                            <ul class="dropdown-menu">
                                <?php foreach ($categories as $cat): ?>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $cat['slug']; ?>"><?php echo $cat['name']; ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/products.php">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
                        </li>
                    </ul>
                    <form class="d-flex search-form me-3" action="<?php echo SITE_URL; ?>/products.php" method="GET">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search products..." aria-label="Search">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    <div class="d-flex align-items-center">
                        <a href="<?php echo SITE_URL; ?>/wishlist.php" class="btn btn-outline-primary position-relative me-2">
                            <i class="fas fa-heart"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline-primary position-relative me-2">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $cart_count; ?>
                            </span>
                            <?php endif; ?>
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/dashboard.php">My Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/orders.php">My Orders</a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/wishlist.php">My Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                            </ul>
                        </div>
                        <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary me-2"><i class="fas fa-user"></i> Login</a>
                        <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-outline-primary">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
