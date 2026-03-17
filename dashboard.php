<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$page_title = 'My Dashboard';

$db->query("SELECT * FROM users WHERE id = :id");
$db->bind(':id', $_SESSION['user_id']);
$user = $db->single();

$db->query("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
$db->bind(':user_id', $_SESSION['user_id']);
$orders = $db->resultSet();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip_code = sanitize($_POST['zip_code']);
    $country = sanitize($_POST['country']);
    
    $db->query("UPDATE users SET name = :name, email = :email, phone = :phone, address = :address, city = :city, state = :state, zip_code = :zip_code, country = :country WHERE id = :id");
    $db->bind(':name', $name);
    $db->bind(':email', $email);
    $db->bind(':phone', $phone);
    $db->bind(':address', $address);
    $db->bind(':city', $city);
    $db->bind(':state', $state);
    $db->bind(':zip_code', $zip_code);
    $db->bind(':country', $country);
    $db->bind(':id', $_SESSION['user_id']);
    
    if ($db->execute()) {
        $_SESSION['user_name'] = $name;
        $_SESSION['success'] = 'Profile updated successfully';
        redirect(SITE_URL . '/dashboard.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>My Dashboard</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="dashboard-page py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-sidebar">
                    <div class="user-info text-center mb-4">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle fa-4x"></i>
                        </div>
                        <h5><?php echo $_SESSION['user_name']; ?></h5>
                        <p class="text-muted"><?php echo $_SESSION['user_email']; ?></p>
                    </div>
                    <ul class="nav flex-column">
                         <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/dashboard.php"><i class="fas fa-cog me-2"></i> Settings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/orders.php"><i class="fas fa-shopping-bag me-2"></i> My Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/wishlist.php"><i class="fas fa-heart me-2"></i> Wishlist</a>
                        </li>
                      
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-9">
                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <div class="dashboard-content">
                    <h4 class="mb-4">Edit Profile</h4>
                    
                    <form method="POST" class="profile-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo $user['address']; ?></textarea>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo $user['city']; ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="<?php echo $user['state']; ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">ZIP Code</label>
                                <input type="text" name="zip_code" class="form-control" value="<?php echo $user['zip_code']; ?>">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="<?php echo $user['country'] ?? ''; ?>">
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
