<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Users';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_user'])) {
        $id = (int)$_POST['id'];
        
        if ($id == $_SESSION['admin_id']) {
            $_SESSION['error'] = 'You cannot delete your own account';
            redirect(ADMIN_URL . 'users.php');
        }
        
        $db->query("DELETE FROM users WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'User deleted successfully';
        }
        redirect(ADMIN_URL . 'users.php');
    }
}

$db->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="content-header mb-4">
    <h4>User Management</h4>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): 
                        $db->query("SELECT COUNT(*) as count FROM orders WHERE user_id = :user_id");
                        $db->bind(':user_id', $user['id']);
                        $order_count = $db->single();
                    ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['phone'] ?? '-'; ?></td>
                        <td><span class="badge bg-primary"><?php echo $order_count['count']; ?></span></td>
                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?php echo $user['id']; ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <div class="modal fade" id="deleteUserModal<?php echo $user['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Delete User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Are you sure you want to delete user <strong><?php echo $user['name']; ?></strong>?</p>
                                    <p class="text-danger">This will also delete all their orders!</p>
                                </div>
                                <form method="POST">
                                    <div class="modal-footer">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="delete_user" class="btn btn-danger">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
