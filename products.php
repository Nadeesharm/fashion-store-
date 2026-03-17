<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Shop';

$category_slug = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$where = "WHERE p.status = 'active'";
$params = [];

$category_name = '';
if ($category_slug) {
    $db->query("SELECT id, name FROM categories WHERE slug = :slug");
    $db->bind(':slug', $category_slug);
    $category = $db->single();
    if ($category) {
        $category_name = $category['name'];
        $where .= " AND p.category_id = :category_id";
        $params[':category_id'] = $category['id'];
    }
}

if ($search) {
    $where .= " AND (p.name LIKE :search OR p.description LIKE :search2)";
    $params[':search'] = "%$search%";
    $params[':search2'] = "%$search%";
}

if ($min_price) {
    $where .= " AND COALESCE(p.discount_price, p.price) >= :min_price";
    $params[':min_price'] = $min_price;
}

if ($max_price) {
    $where .= " AND COALESCE(p.discount_price, p.price) <= :max_price";
    $params[':max_price'] = $max_price;
}

switch ($sort) {
    case 'price_low':
        $order = "ORDER BY COALESCE(p.discount_price, p.price) ASC";
        break;
    case 'price_high':
        $order = "ORDER BY COALESCE(p.discount_price, p.price) DESC";
        break;
    case 'name':
        $order = "ORDER BY p.name ASC";
        break;
    default:
        $order = "ORDER BY p.created_at DESC";
}

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            $where $order");

foreach ($params as $key => $value) {
    $db->bind($key, $value);
}

$products = $db->resultSet();

$db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$categories = $db->resultSet();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1><?php echo $category_name ? $category_name : 'Shop'; ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/products.php">Shop</a></li>
                        <?php if ($category_name): ?>
                        <li class="breadcrumb-item active"><?php echo $category_name; ?></li>
                        <?php endif; ?>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="products-page py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="filter-section">
                        <h5 class="filter-title">Categories</h5>
                        <ul class="filter-list">
                            <li><a href="<?php echo SITE_URL; ?>/products.php" class="<?php echo !$category_slug ? 'active' : ''; ?>">All Products</a></li>
                            <?php foreach ($categories as $cat): ?>
                            <li><a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $cat['slug']; ?>" class="<?php echo $category_slug == $cat['slug'] ? 'active' : ''; ?>"><?php echo $cat['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="filter-section">
                        <h5 class="filter-title">Price Range</h5>
                        <form action="<?php echo SITE_URL; ?>/products.php" method="GET">
                            <?php if ($category_slug): ?>
                            <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                            <?php endif; ?>
                            <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?php echo $search; ?>">
                            <?php endif; ?>
                            <div class="price-inputs">
                                <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo $min_price; ?>">
                                <span>-</span>
                                <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo $max_price; ?>">
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100 mt-2">Apply</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="products-header">
                    <div class="results-count">
                        Showing <?php echo count($products); ?> products
                    </div>
                    <div class="sort-options">
                        <form action="<?php echo SITE_URL; ?>/products.php" method="GET">
                            <?php if ($category_slug): ?>
                            <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                            <?php endif; ?>
                            <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?php echo $search; ?>">
                            <?php endif; ?>
                            <?php if ($min_price): ?>
                            <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                            <?php endif; ?>
                            <?php if ($max_price): ?>
                            <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                            <?php endif; ?>
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A to Z</option>
                            </select>
                        </form>
                    </div>
                </div>
                
                <?php if ($search): ?>
                <div class="alert alert-info">
                    Search results for: <strong><?php echo sanitize($search); ?></strong>
                    <a href="<?php echo SITE_URL; ?>/products.php<?php echo $category_slug ? '?category=' . $category_slug : ''; ?>" class="float-end">Clear Search</a>
                </div>
                <?php endif; ?>
                
                <?php if (count($products) > 0): ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>" alt="<?php echo $product['name']; ?>">
                                <div class="product-actions">
                                    <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $product['slug']; ?>" class="btn btn-light"><i class="fas fa-eye"></i></a>
                                    <button class="btn btn-light add-to-wishlist" data-product-id="<?php echo $product['id']; ?>"><i class="far fa-heart"></i></button>
                                </div>
                                <?php if ($product['discount_price']): ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-content">
                                <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $product['slug']; ?>" class="product-title"><?php echo $product['name']; ?></a>
                                <p class="product-category"><?php echo $product['category_name']; ?></p>
                                <div class="product-price">
                                    <?php if ($product['discount_price']): ?>
                                    <span class="new-price">$<?php echo number_format($product['discount_price'], 2); ?></span>
                                    <span class="old-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    <?php else: ?>
                                    <span class="new-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-primary btn-sm w-100 add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-search fa-4x text-muted mb-3"></i>
                    <h4>No products found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">View All Products</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
