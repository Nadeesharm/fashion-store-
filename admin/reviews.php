<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Reviews';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $id = (int)$_POST['id'];
        $status = $_POST['status'];
        
        $db->query("UPDATE reviews SET status = :status WHERE id = :id");
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Review status updated';
        }
        redirect(ADMIN_URL . 'reviews.php');
    }
    
    if (isset($_POST['delete_review'])) {
        $id = (int)$_POST['id'];
        
        $db->query("DELETE FROM reviews WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Review deleted';
        }
        redirect(ADMIN_URL . 'reviews.php');
    }
}

$db->query("SELECT r.*, p.name as product_name, u.name as user_name 
            FROM reviews r 
            LEFT JOIN products p ON r.product_id = p.id 
            LEFT JOIN users u ON r.user_id = u.id 
            ORDER BY r.created_at DESC");
$reviews = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Review Management</h4>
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
                        <th>ID</th>
                        <th>Product</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?php echo $review['id']; ?></td>
                        <td><?php echo $review['product_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $review['user_name'] ?? 'Unknown'; ?></td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                        </td>
                        <td><?php echo substr($review['comment'], 0, 50); ?><?php echo strlen($review['comment']) > 50 ? '...' : ''; ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo $review['status'] == 'approved' ? 'success' : 
                                    ($review['status'] == 'pending' ? 'warning' : 'secondary'); 
                            ?>">
                                <?php echo ucfirst($review['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                        <td style="position: relative;">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    Action
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" name="update_status" class="dropdown-item">Approve</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" name="update_status" class="dropdown-item">Reject</button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                            <input type="hidden" name="id" value="<?php echo $review['id']; ?>">
                                            <button type="submit" name="delete_review" class="dropdown-item text-danger">Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.table .dropdown {
    position: static;
}
.table .dropdown-menu {
    position: absolute;
    z-index: 1050;
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
