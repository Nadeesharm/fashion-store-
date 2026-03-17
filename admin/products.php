<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Products';

function createSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_product'])) {
        $name = sanitize($_POST['name']);
        $category_id = (int)$_POST['category_id'];
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $stock = (int)$_POST['stock'];
        $sizes = sanitize($_POST['sizes']);
        $colors = sanitize($_POST['colors']);
        $featured = $_POST['featured'] ?? 'no';
        $slug = createSlug($name);
        
        $db->query("INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, sizes, colors, featured) 
                    VALUES (:category_id, :name, :slug, :description, :price, :discount_price, :stock, :sizes, :colors, :featured)");
        $db->bind(':category_id', $category_id);
        $db->bind(':name', $name);
        $db->bind(':slug', $slug);
        $db->bind(':description', $description);
        $db->bind(':price', $price);
        $db->bind(':discount_price', $discount_price);
        $db->bind(':stock', $stock);
        $db->bind(':sizes', $sizes);
        $db->bind(':colors', $colors);
        $db->bind(':featured', $featured);
        
        if ($db->execute()) {
            $product_id = $db->lastInsertId();
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $_FILES['image'];
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $filename = $product_id . '-' . time() . '.' . $ext;
                $upload_path = __DIR__ . '/../uploads/' . $filename;
                
                if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                    $db->query("INSERT INTO product_images (product_id, image, is_primary) VALUES (:product_id, :image, 'yes')");
                    $db->bind(':product_id', $product_id);
                    $db->bind(':image', $filename);
                    $db->execute();
                }
            }
            
            $_SESSION['success'] = 'Product added successfully';
        }
        redirect(ADMIN_URL . 'products.php');
    }
    
    if (isset($_POST['update_product'])) {
        $id = (int)$_POST['id'];
        $name = sanitize($_POST['name']);
        $category_id = (int)$_POST['category_id'];
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $stock = (int)$_POST['stock'];
        $sizes = sanitize($_POST['sizes']);
        $colors = sanitize($_POST['colors']);
        $featured = $_POST['featured'] ?? 'no';
        $status = $_POST['status'];
        $slug = createSlug($name);
        
        $db->query("UPDATE products SET category_id = :category_id, name = :name, slug = :slug, description = :description, 
                    price = :price, discount_price = :discount_price, stock = :stock, sizes = :sizes, 
                    colors = :colors, featured = :featured, status = :status WHERE id = :id");
        $db->bind(':category_id', $category_id);
        $db->bind(':name', $name);
        $db->bind(':slug', $slug);
        $db->bind(':description', $description);
        $db->bind(':price', $price);
        $db->bind(':discount_price', $discount_price);
        $db->bind(':stock', $stock);
        $db->bind(':sizes', $sizes);
        $db->bind(':colors', $colors);
        $db->bind(':featured', $featured);
        $db->bind(':status', $status);
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $_FILES['image'];
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $filename = $id . '-' . time() . '.' . $ext;
                $upload_path = __DIR__ . '/../uploads/' . $filename;
                
                if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                    $db->query("SELECT image FROM product_images WHERE product_id = :product_id AND is_primary = 'yes'");
                    $db->bind(':product_id', $id);
                    $existing = $db->single();
                    
                    if ($existing) {
                        @unlink(__DIR__ . '/../uploads/' . $existing['image']);
                        $db->query("UPDATE product_images SET image = :image WHERE product_id = :product_id AND is_primary = 'yes'");
                    } else {
                        $db->query("INSERT INTO product_images (product_id, image, is_primary) VALUES (:product_id, :image, 'yes')");
                    }
                    $db->bind(':product_id', $id);
                    $db->bind(':image', $filename);
                    $db->execute();
                }
            }
            
            $_SESSION['success'] = 'Product updated successfully';
        }
        redirect(ADMIN_URL . 'products.php');
    }
    
    if (isset($_POST['delete_product'])) {
        $id = (int)$_POST['id'];
        
        $db->query("SELECT image FROM product_images WHERE product_id = :product_id");
        $db->bind(':product_id', $id);
        $images = $db->resultSet();
        foreach ($images as $img) {
            @unlink(__DIR__ . '/../uploads/' . $img['image']);
        }
        
        $db->query("DELETE FROM products WHERE id = :id");
        $db->bind(':id', $id);
        
        if ($db->execute()) {
            $_SESSION['success'] = 'Product deleted successfully';
        }
        redirect(ADMIN_URL . 'products.php');
    }
}

$db->query("SELECT c.id, c.name FROM categories c WHERE c.status = 'active' ORDER BY c.name");
$categories = $db->resultSet();

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC");
$products = $db->resultSet();

require_once __DIR__ . '/header.php';
?>

<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <h4>Product Management</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fas fa-plus"></i> Add Product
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
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                         <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/50'; ?>" 
                                  alt="<?php echo $product['name']; ?>" width="50" height="50" style="object-fit: cover;">
                        </td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo $product['category_name']; ?></td>
                        <td>
                            <?php if ($product['discount_price']): ?>
                            <span class="text-decoration-line-through text-muted">$<?php echo number_format($product['price'], 2); ?></span>
                            <span class="text-success">$<?php echo number_format($product['discount_price'], 2); ?></span>
                            <?php else: ?>
                            $<?php echo number_format($product['price'], 2); ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $product['stock']; ?></td>
                        <td>
                            <span class="badge bg-<?php echo $product['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($product['status']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editProductModal<?php echo $product['id']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteProductModal<?php echo $product['id']; ?>">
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

<?php foreach ($products as $product): ?>
<div class="modal fade" id="editProductModal<?php echo $product['id']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount Price</label>
                            <input type="number" step="0.01" name="discount_price" class="form-control" value="<?php echo $product['discount_price']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sizes (comma separated)</label>
                            <input type="text" name="sizes" class="form-control" value="<?php echo $product['sizes']; ?>" placeholder="S, M, L, XL">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Colors (comma separated)</label>
                            <input type="text" name="colors" class="form-control" value="<?php echo $product['colors']; ?>" placeholder="Red, Blue, Green">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Featured</label>
                            <select name="featured" class="form-select">
                                <option value="no" <?php echo $product['featured'] == 'no' ? 'selected' : ''; ?>>No</option>
                                <option value="yes" <?php echo $product['featured'] == 'yes' ? 'selected' : ''; ?>>Yes</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" <?php echo $product['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $product['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?php echo $product['description']; ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep existing image</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteProductModal<?php echo $product['id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong><?php echo $product['name']; ?></strong>?</p>
            </div>
            <form method="POST">
                <div class="modal-footer">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_product" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Product Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Discount Price</label>
                            <input type="number" step="0.01" name="discount_price" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stock *</label>
                            <input type="number" name="stock" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sizes (comma separated)</label>
                            <input type="text" name="sizes" class="form-control" placeholder="S, M, L, XL">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Colors (comma separated)</label>
                            <input type="text" name="colors" class="form-control" placeholder="Red, Blue, Green">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Featured</label>
                            <select name="featured" class="form-select">
                                <option value="no">No</option>
                                <option value="yes">Yes</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Product Image *</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
