<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Dashboard';

$db->query("SELECT COUNT(*) as total FROM users");
$total_users = $db->single();

$db->query("SELECT COUNT(*) as total FROM products WHERE status = 'active'");
$total_products = $db->single();

$db->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $db->single();

$db->query("SELECT SUM(total) as total FROM orders WHERE status != 'cancelled'");
$total_revenue = $db->single();

$db->query("SELECT o.*, u.name as user_name FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC LIMIT 10");
$recent_orders = $db->resultSet();

$db->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
$recent_products = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="dashboard-content">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card bg-primary">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3><?php echo $total_users['total'] ?? 0; ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <h3><?php echo $total_products['total'] ?? 0; ?></h3>
                    <p>Total Products</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h3><?php echo $total_orders['total'] ?? 0; ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-info">
                <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="stat-info">
                    <h3>$<?php echo number_format($total_revenue['total'] ?? 0, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Orders</h5>
                    <a href="<?php echo ADMIN_URL; ?>orders.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td><?php echo $order['order_number']; ?></td>
                                    <td><?php echo $order['user_name'] ?? $order['name']; ?></td>
                                    <td>$<?php echo number_format($order['total'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $order['status'] == 'delivered' ? 'success' : 
                                                ($order['status'] == 'shipped' ? 'info' : 
                                                ($order['status'] == 'cancelled' ? 'danger' : 'warning')); 
                                        ?>"><?php echo ucfirst($order['status']); ?></span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Products</h5>
                    <a href="<?php echo ADMIN_URL; ?>products.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="recent-products">
                        <?php foreach ($recent_products as $product): ?>
                        <div class="recent-product-item">
                            <?php
                            $db->query("SELECT image FROM product_images WHERE product_id = :product_id AND is_primary = 'yes' LIMIT 1");
                            $db->bind(':product_id', $product['id']);
                            $img = $db->single();
                            ?>
                            <img src="<?php echo $img ? UPLOAD_URL . $img['image'] : 'https://via.placeholder.com/50'; ?>" alt="<?php echo $product['name']; ?>">
                            <div>
                                <h6><?php echo $product['name']; ?></h6>
                                <p class="mb-0">$<?php echo number_format($product['discount_price'] ?? $product['price'], 2); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
