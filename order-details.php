<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$order_number = $_GET['order'] ?? '';

if (!$order_number) {
    redirect(SITE_URL . '/orders.php');
}

$db->query("SELECT * FROM orders WHERE order_number = :order_number AND user_id = :user_id");
$db->bind(':order_number', $order_number);
$db->bind(':user_id', $_SESSION['user_id']);
$order = $db->single();

if (!$order) {
    redirect(SITE_URL . '/orders.php');
}

$db->query("SELECT oi.*, COALESCE(oi.product_image, (SELECT pi.image FROM product_images pi WHERE pi.product_id = oi.product_id AND pi.is_primary = 'yes' LIMIT 1), '') as product_image FROM order_items oi WHERE oi.order_id = :order_id");
$db->bind(':order_id', $order['id']);
$items = $db->resultSet();

$page_title = 'Order Details - ' . $order_number;

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>Order Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/orders.php">My Orders</a></li>
                        <li class="breadcrumb-item active">#<?php echo $order['order_number']; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="order-details-page py-5">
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
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="order-details-card">
                    <div class="order-header mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h3>Order #<?php echo $order['order_number']; ?></h3>
                                <p class="text-muted mb-0">Placed on <?php echo date('F d, Y \a\t h:i A', strtotime($order['created_at'])); ?></p>
                            </div>
                            <span class="badge bg-<?php 
                                echo $order['status'] == 'delivered' ? 'success' : 
                                    ($order['status'] == 'shipped' ? 'info' : 
                                    ($order['status'] == 'cancelled' ? 'danger' : 'warning')); 
                            ?> fs-6"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Shipping Address</h5>
                            <p class="mb-0"><?php echo $order['name']; ?></p>
                            <p class="mb-0"><?php echo $order['address']; ?></p>
                            <p class="mb-0"><?php echo $order['city']; ?>, <?php echo $order['state']; ?> <?php echo $order['zip_code']; ?></p>
                            <p><?php echo $order['country']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5>Payment Information</h5>
                            <p class="mb-0"><strong>Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                            <p><strong>Status:</strong> <span class="badge bg-<?php echo $order['payment_status'] == 'completed' ? 'success' : 'warning'; ?>"><?php echo ucfirst($order['payment_status']); ?></span></p>
                        </div>
                    </div>
                    
                    <h5>Order Items</h5>
                    <div class="order-items-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?php echo !empty($item['product_image']) ? (strpos($item['product_image'], 'http') === 0 ? $item['product_image'] : UPLOAD_URL . $item['product_image']) : 'https://via.placeholder.com/60x80?text=No+Image'; ?>" alt="<?php echo $item['product_name']; ?>" width="60" height="80" style="object-fit: cover;">
                                            <div>
                                                <h6 class="mb-0"><?php echo $item['product_name']; ?></h6>
                                                <?php if ($item['size']): ?>
                                                <small class="text-muted">Size: <?php echo $item['size']; ?></small>
                                                <?php endif; ?>
                                                <?php if ($item['color']): ?>
                                                <br><small class="text-muted">Color: <?php echo $item['color']; ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td>$<?php echo number_format($order['subtotal'], 2); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                    <td>$<?php echo number_format($order['shipping_cost'], 2); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>$<?php echo number_format($order['total'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
