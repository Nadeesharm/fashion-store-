<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Order Success';

$order_number = $_GET['order'] ?? '';

if (!$order_number) {
    redirect(SITE_URL . '/index.php');
}

$db->query("SELECT * FROM orders WHERE order_number = :order_number");
$db->bind(':order_number', $order_number);
$order = $db->single();

if (!$order) {
    redirect(SITE_URL . '/index.php');
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="order-success-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="success-card">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Thank You for Your Order!</h2>
                    <p class="text-muted">Your order has been placed successfully.</p>
                    
                    <div class="order-details mt-4">
                        <div class="detail-row">
                            <span>Order Number:</span>
                            <strong><?php echo $order['order_number']; ?></strong>
                        </div>
                        <div class="detail-row">
                            <span>Order Date:</span>
                            <span><?php echo date('F d, Y', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="detail-row">
                            <span>Total Amount:</span>
                            <strong>$<?php echo number_format($order['total'], 2); ?></strong>
                        </div>
                        <div class="detail-row">
                            <span>Payment Method:</span>
                            <span><?php echo ucfirst($order['payment_method']); ?></span>
                        </div>
                    </div>
                    
                    <p class="mt-4">We've sent a confirmation email to <strong><?php echo $order['email']; ?></strong></p>
                    
                    <div class="success-actions mt-4">
                        <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-primary">View My Orders</a>
                        <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline-primary">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
