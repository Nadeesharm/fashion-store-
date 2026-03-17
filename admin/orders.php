<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Orders';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $id = (int)$_POST['id'];
        $status = sanitize($_POST['status']);
        
        $db->query("UPDATE orders SET status = :status WHERE id = :id");
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Order status updated';
        }
        redirect(ADMIN_URL . 'orders.php');
    }
    
    if (isset($_POST['delete_order'])) {
        $id = (int)$_POST['id'];
        
        $db->query("DELETE FROM orders WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Order deleted';
        }
        redirect(ADMIN_URL . 'orders.php');
    }
}

$db->query("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC");
$orders = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="content-header mb-4">
    <h4>Order Management</h4>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['order_number']; ?></td>
                        <td>
                            <strong><?php echo $order['name']; ?></strong><br>
                            <small class="text-muted"><?php echo $order['email']; ?></small>
                        </td>
                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $order['payment_status'] == 'completed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($order['payment_method']); ?> (<?php echo $order['payment_status']; ?>)
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $order['status'] == 'delivered' ? 'success' : 
                                    ($order['status'] == 'shipped' ? 'info' : 
                                    ($order['status'] == 'cancelled' ? 'danger' : 'warning')); 
                            ?>"><?php echo ucfirst($order['status']); ?></span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewOrderModal<?php echo $order['id']; ?>">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal<?php echo $order['id']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteOrderModal<?php echo $order['id']; ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modals -->
<?php foreach ($orders as $order): ?>
<!-- View Order Modal -->
<div class="modal fade" id="viewOrderModal<?php echo $order['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order #<?php echo $order['order_number']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Customer Details</h6>
                        <p><strong>Name:</strong> <?php echo $order['name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                        <p><strong>Address:</strong> <?php echo $order['address']; ?>, <?php echo $order['city']; ?>, <?php echo $order['state']; ?> <?php echo $order['zip_code']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Order Details</h6>
                        <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                        <p><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-<?php echo $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'shipped' ? 'info' : ($order['status'] == 'cancelled' ? 'danger' : 'warning')); ?>"><?php echo ucfirst($order['status']); ?></span></p>
                    </div>
                </div>
                <hr>
                <h6>Order Items</h6>
                <?php
                $db->query("SELECT oi.*, COALESCE(oi.product_image, (SELECT pi.image FROM product_images pi WHERE pi.product_id = oi.product_id AND pi.is_primary = 'yes' LIMIT 1), '') as product_image FROM order_items oi WHERE oi.order_id = :order_id");
                $db->bind(':order_id', $order['id']);
                $items = $db->resultSet();
                ?>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><img src="<?php echo !empty($item['product_image']) ? 'http://localhost/shopping/uploads/' . $item['product_image'] : 'https://via.placeholder.com/50x50?text=No+Image'; ?>" width="50" height="50" style="object-fit: cover;"></td>
                            <td><?php echo $item['product_name']; ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Subtotal</th>
                            <th>$<?php echo number_format($order['subtotal'], 2); ?></th>
                        </tr>
                        <tr>
                            <th colspan="3">Shipping</th>
                            <th>$<?php echo number_format($order['shipping_cost'], 2); ?></th>
                        </tr>
                        <tr>
                            <th colspan="3">Total</th>
                            <th>$<?php echo number_format($order['total'], 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal<?php echo $order['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteOrderModal<?php echo $order['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete order <strong><?php echo $order['order_number']; ?></strong>?</p>
            </div>
            <form method="POST">
                <div class="modal-footer">
                    <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_order" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
