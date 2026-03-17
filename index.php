<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Home';

$db->query("SELECT * FROM categories WHERE status = 'active' ORDER BY name LIMIT 6");
$categories = $db->resultSet();

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active' AND p.featured = 'yes'
            ORDER BY p.created_at DESC LIMIT 8");
$featured_products = $db->resultSet();

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active'
            ORDER BY p.created_at DESC LIMIT 8");
$new_arrivals = $db->resultSet();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1445205170230-053b83016050?w=1920') center/cover;">
            <div class="container">
                <div class="row min-vh-100 align-items-center">
                    <div class="col-lg-7">
                        <span class="hero-subtitle">New Collection 2026</span>
                        <h1 class="hero-title">Discover Your Style</h1>
                        <p class="hero-text">Explore our latest fashion collection that brings out the best in you. Quality meets style at unbeatable prices.</p>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">Shop Now <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p class="text-muted mb-0">On orders over $100</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h5>Easy Returns</h5>
                    <p class="text-muted mb-0">30-day return policy</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h5>Secure Payment</h5>
                    <p class="text-muted mb-0">100% secure checkout</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted mb-0">Dedicated support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="categories-section py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Shop by Category</h2>
            <p class="text-muted">Browse our wide range of products</p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $index => $category): ?>
            <div class="<?php echo $index < 3 ? 'col-md-4' : 'col-md-2 col-6'; ?>">
                <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $category['slug']; ?>" class="category-card">
                    <div class="category-image">
                        <img src="<?php echo !empty($category['image']) ? UPLOAD_URL . $category['image'] : 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop'; ?>" alt="<?php echo $category['name']; ?>">
                        <div class="category-overlay"></div>
                    </div>
                    <div class="category-content">
                        <h4><?php echo $category['name']; ?></h4>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="products-section py-5 bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Featured Products</h2>
            <p class="text-muted">Handpicked selection of our best sellers</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured_products as $product): ?>
            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>" alt="<?php echo $product['name']; ?>">
                        <div class="product-actions">
                            <button class="btn btn-light quick-view" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-product-id="<?php echo $product['id']; ?>"><i class="fas fa-eye"></i></button>
                            <button class="btn btn-light add-to-wishlist"><i class="far fa-heart"></i></button>
                        </div>
                        <?php if ($product['discount_price']): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-content">
                        <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $product['slug']; ?>" class="product-title"><?php echo $product['name']; ?></a>
                        <p class="product-category"><?php echo $product['category_name'] ?? ''; ?></p>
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
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<section class="banner-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="banner-card banner-1">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600" alt="Summer Collection">
                    <div class="banner-content">
                        <span>Summer Collection</span>
                        <h3>Up to 50% Off</h3>
                        <a href="<?php echo SITE_URL; ?>/products.php?category=women" class="btn btn-white">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="banner-card banner-2">
                    <img src="https://images.unsplash.com/photo-1507680434567-5739c80be1ac?w=600" alt="New Arrivals">
                    <div class="banner-content">
                        <span>New Arrivals</span>
                        <h3>Fresh Styles</h3>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-white">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="products-section py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>New Arrivals</h2>
            <p class="text-muted">Check out our latest products</p>
        </div>
        <div class="row g-4">
            <?php foreach ($new_arrivals as $product): ?>
            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>" alt="<?php echo $product['name']; ?>">
                        <div class="product-actions">
                            <button class="btn btn-light quick-view" data-bs-toggle="modal" data-bs-target="#quickViewModal" data-product-id="<?php echo $product['id']; ?>"><i class="fas fa-eye"></i></button>
                            <button class="btn btn-light add-to-wishlist"><i class="far fa-heart"></i></button>
                        </div>
                        <?php if ($product['discount_price']): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-content">
                        <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $product['slug']; ?>" class="product-title"><?php echo $product['name']; ?></a>
                        <p class="product-category"><?php echo $product['category_name'] ?? ''; ?></p>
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
    </div>
</section>

<section class="newsletter-section py-5 bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 class="text-white mb-3">Subscribe to Our Newsletter</h2>
                <p class="text-white-50 mb-4">Get the latest updates on new products and upcoming sales</p>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-dark" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
