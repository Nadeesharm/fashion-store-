<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Categories';

function createSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_category'])) {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $slug = createSlug($name);
        $image = '';
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'cat-' . time() . '.' . $ext;
            $upload_path = __DIR__ . '/../uploads/' . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $filename;
            }
        }
        
        $db->query("INSERT INTO categories (name, slug, description, image) VALUES (:name, :slug, :description, :image)");
        $db->bind(':name', $name);
        $db->bind(':slug', $slug);
        $db->bind(':description', $description);
        $db->bind(':image', $image);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Category added successfully';
        }
        redirect(ADMIN_URL . 'categories.php');
    }
    
    if (isset($_POST['update_category'])) {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $slug = createSlug($name);
        
        $image = $_POST['existing_image'] ?? '';
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'cat-' . $id . '-' . time() . '.' . $ext;
            $upload_path = __DIR__ . '/../uploads/' . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                if ($image && file_exists(__DIR__ . '/../uploads/' . $image)) {
                    unlink(__DIR__ . '/../uploads/' . $image);
                }
                $image = $filename;
            }
        }
        
        $db->query("UPDATE categories SET name = :name, slug = :slug, description = :description, image = :image WHERE id = :id");
        $db->bind(':name', $name);
        $db->bind(':slug', $slug);
        $db->bind(':description', $description);
        $db->bind(':image', $image);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Category updated successfully';
        }
        redirect(ADMIN_URL . 'categories.php');
    }
    
    if (isset($_POST['delete_category'])) {
        $id = (int)$_POST['id'];
        
        $db->query("DELETE FROM categories WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Category deleted successfully';
        }
        redirect(ADMIN_URL . 'categories.php');
    }
}

$db->query("SELECT * FROM categories ORDER BY name");
$categories = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="content-header mb-4">
    <h4>Category Management</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus"></i> Add Category
    </button>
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
                        <th>Image</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): 
                        $db->query("SELECT COUNT(*) as count FROM products WHERE category_id = :category_id");
                        $db->bind(':category_id', $category['id']);
                        $count = $db->single();
                    ?>
                    <tr>
                        <td><?php echo $category['id']; ?></td>
                        <td>
                            <?php if ($category['image']): ?>
                            <img src="<?php echo UPLOAD_URL . $category['image']; ?>" alt="<?php echo $category['name']; ?>" width="50" height="50" style="object-fit: cover;">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/50" alt="No Image" width="50" height="50" style="object-fit: cover;">
                            <?php endif; ?>
                        </td>
                        <td><?php echo $category['name']; ?></td>
                        <td><code><?php echo $category['slug']; ?></code></td>
                        <td><span class="badge bg-primary"><?php echo $count['count']; ?></span></td>
                        <td>
                            <span class="badge bg-<?php echo $category['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($category['status']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editCategoryModal<?php echo $category['id']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal<?php echo $category['id']; ?>">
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

<?php foreach ($categories as $category): 
    $db->query("SELECT COUNT(*) as count FROM products WHERE category_id = :category_id");
    $db->bind(':category_id', $category['id']);
    $count = $db->single();
?>
<div class="modal fade" id="editCategoryModal<?php echo $category['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $category['image']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $category['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"><?php echo $category['description']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if ($category['image']): ?>
                        <img src="<?php echo UPLOAD_URL . $category['image']; ?>" alt="Current" width="80" class="mt-2" style="object-fit: cover;">
                        <small class="d-block text-muted">Leave empty to keep current image</small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="update_category" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteCategoryModal<?php echo $category['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong><?php echo $category['name']; ?></strong>?</p>
                <p class="text-danger">This will also delete all products in this category!</p>
            </div>
            <form method="POST">
                <div class="modal-footer">
                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_category" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
