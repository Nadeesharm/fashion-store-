<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$page_title = 'My Orders';

$db->query("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
$db->bind(':user_id', $_SESSION['user_id']);
$orders = $db->resultSet();

$db->query("SELECT COUNT(*) as total_orders, SUM(total) as total_spent FROM orders WHERE user_id = :user_id AND status != 'cancelled'");
$db->bind(':user_id', $_SESSION['user_id']);
$stats = $db->single();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>My Orders</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="orders-page py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-sidebar">
                    <div class="user-info text-center mb-4">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle fa-4x"></i>
                        </div>
                        <h5><?php echo $_SESSION['user_name']; ?></h5>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/dashboard.php"><i class="fas fa-cog me-2"></i> Settings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo SITE_URL; ?>/orders.php"><i class="fas fa-shopping-bag me-2"></i> My Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/wishlist.php" > <i class="fas fa-heart me-2"></i> Wishlist</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="orders-summary mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="summary-card">
                                <i class="fas fa-shopping-bag"></i>
                                <div>
                                    <h4><?php echo $stats['total_orders'] ?? 0; ?></h4>
                                    <p class="mb-0">Total Orders</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card">
                                <i class="fas fa-rupee-sign"></i>
                                <div>
                                    <h4>$<?php echo number_format($stats['total_spent'] ?? 0, 2); ?></h4>
                                    <p class="mb-0">Total Spent</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <?php
                                    $db->query("SELECT COUNT(*) as pending FROM orders WHERE user_id = :user_id AND status = 'pending'");
                                    $db->bind(':user_id', $_SESSION['user_id']);
                                    $pending = $db->single();
                                    ?>
                                    <h4><?php echo $pending['pending'] ?? 0; ?></h4>
                                    <p class="mb-0">Pending Orders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if (count($orders) > 0): ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <h5>Order #<?php echo $order['order_number']; ?></h5>
                                <p class="text-muted mb-0"><?php echo date('F d, Y - h:i A', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="order-status">
                                <span class="badge bg-<?php 
                                    echo $order['status'] == 'delivered' ? 'success' : 
                                        ($order['status'] == 'shipped' ? 'info' : 
                                        ($order['status'] == 'cancelled' ? 'danger' : 'warning')); 
                                ?>"><?php echo ucfirst($order['status']); ?></span>
                            </div>
                        </div>
                        
                        <div class="order-body">
                            <?php
                            $db->query("SELECT oi.*, 
                                COALESCE(oi.product_image, 
                                    (SELECT pi.image FROM product_images pi WHERE pi.product_id = oi.product_id AND pi.is_primary = 'yes' LIMIT 1), 
                                '') as product_image 
                                FROM order_items oi WHERE oi.order_id = :order_id");
                            $db->bind(':order_id', $order['id']);
                            $items = $db->resultSet();
                            
                            // Debug: check if images exist
                            // print_r($items);
                            ?>
                            <div class="order-items-list">
                                <?php foreach ($items as $item): 
                                    $imgSrc = 'https://via.placeholder.com/60x80?text=No+Image';
                                    if (!empty($item['product_image'])) {
                                        $imgSrc = 'http://localhost/shopping/uploads/' . $item['product_image'];
                                    }
                                ?>
                                <div class="order-item">
                                    <img src="<?php echo $imgSrc; ?>" alt="<?php echo $item['product_name']; ?>" width="60" height="80" style="object-fit: cover;">
                                    <div>
                                        <h6><?php echo $item['product_name']; ?></h6>
                                        <p class="text-muted mb-0">Qty: <?php echo $item['quantity']; ?> x $<?php echo number_format($item['price'], 2); ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="order-total">
                                <div class="total-row">
                                    <span>Subtotal:</span>
                                    <span>$<?php echo number_format($order['subtotal'], 2); ?></span>
                                </div>
                                <div class="total-row">
                                    <span>Shipping:</span>
                                    <span>$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                                </div>
                                <div class="total-row">
                                    <strong>Total:</strong>
                                    <strong>$<?php echo number_format($order['total'], 2); ?></strong>
                                </div>
                            </div>
                        </div>
                        
                        <div class="order-footer">
                            <a href="<?php echo SITE_URL; ?>/order-details.php?order=<?php echo $order['order_number']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                    <h4>No orders yet</h4>
                    <p class="text-muted">Start shopping to see your orders here</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Shop Now</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
