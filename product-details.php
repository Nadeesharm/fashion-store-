<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = 'Please login to write a review';
        redirect(SITE_URL . '/login.php');
    }
    
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = sanitize($_POST['comment'] ?? '');
    
    if ($product_id > 0 && $rating > 0 && $rating <= 5 && !empty($comment)) {
        // Check if user already reviewed
        $db->query("SELECT id FROM reviews WHERE user_id = :user_id AND product_id = :product_id");
        $db->bind(':user_id', $_SESSION['user_id']);
        $db->bind(':product_id', $product_id);
        if (!$db->single()) {
            $db->query("INSERT INTO reviews (product_id, user_id, rating, comment, status) VALUES (:product_id, :user_id, :rating, :comment, 'pending')");
            $db->bind(':product_id', $product_id);
            $db->bind(':user_id', $_SESSION['user_id']);
            $db->bind(':rating', $rating);
            $db->bind(':comment', $comment);
            $db->execute();
            $_SESSION['success'] = 'Review submitted! It will appear after approval.';
        } else {
            $_SESSION['error'] = 'You have already reviewed this product';
        }
    }
}

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    redirect(SITE_URL . '/products.php');
}

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.slug = :slug AND p.status = 'active'");
$db->bind(':slug', $slug);
$product = $db->single();

if (!$product) {
    redirect(SITE_URL . '/products.php');
}

$db->query("SELECT * FROM product_images WHERE product_id = :product_id ORDER BY is_primary DESC, id ASC");
$db->bind(':product_id', $product['id']);
$product_images = $db->resultSet();

$db->query("SELECT r.*, u.name as user_name FROM reviews r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = :product_id AND r.status = 'approved' 
            ORDER BY r.created_at DESC LIMIT 5");
$db->bind(':product_id', $product['id']);
$reviews = $db->resultSet();

$db->query("SELECT p.*, c.name as category_name,
            (SELECT image FROM product_images WHERE product_id = p.id AND is_primary = 'yes' LIMIT 1) as image
            FROM products p 
            JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = :category_id AND p.id != :product_id AND p.status = 'active'
            ORDER BY p.created_at DESC LIMIT 4");
$db->bind(':category_id', $product['category_id']);
$db->bind(':product_id', $product['id']);
$related_products = $db->resultSet();

$page_title = $product['name'];
$sizes = $product['sizes'] ? explode(',', $product['sizes']) : [];
$colors = $product['colors'] ? explode(',', $product['colors']) : [];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1><?php echo $product['name']; ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/products.php">Shop</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_name']; ?>"><?php echo $product['category_name']; ?></a></li>
                        <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="product-details py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="main-image">
                        <img id="mainImage" src="<?php echo $product['image'] ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/600x800?text=No+Image'; ?>" alt="<?php echo $product['name']; ?>">
                        <?php if ($product['discount_price']): ?>
                        <span class="badge bg-danger">Sale</span>
                        <?php endif; ?>
                    </div>
                    <?php if (count($product_images) > 1): ?>
                    <div class="thumbnail-images">
                        <?php foreach ($product_images as $img): ?>
                        <div class="thumbnail">
                            <img src="<?php echo UPLOAD_URL . $img['image']; ?>" alt="<?php echo $product['name']; ?>" onclick="changeImage('<?php echo UPLOAD_URL . $img['image']; ?>')">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="product-info">
                    <h2 class="product-title"><?php echo $product['name']; ?></h2>
                    <div class="product-meta">
                        <span class="category">Category: <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_name']; ?>"><?php echo $product['category_name']; ?></a></span>
                    </div>
                    
                    <div class="product-price-wrapper">
                        <?php if ($product['discount_price']): ?>
                        <span class="current-price">$<?php echo number_format($product['discount_price'], 2); ?></span>
                        <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <span class="discount-badge"><?php echo round(($product['price'] - $product['discount_price']) / $product['price'] * 100); ?>% OFF</span>
                        <?php else: ?>
                        <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="product-description"><?php echo $product['description']; ?></p>
                    
                    <?php if (count($sizes) > 0): ?>
                    <div class="product-option">
                        <label>Size:</label>
                        <div class="size-options">
                            <?php foreach ($sizes as $size): ?>
                            <button type="button" class="size-btn" data-size="<?php echo trim($size); ?>"><?php echo trim($size); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (count($colors) > 0): ?>
                    <div class="product-option">
                        <label>Color:</label>
                        <div class="color-options">
                            <?php foreach ($colors as $color): ?>
                            <button type="button" class="color-btn" data-color="<?php echo trim($color); ?>" style="background-color: <?php echo trim($color); ?>;"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="product-option">
                        <label>Quantity:</label>
                        <div class="quantity-input">
                            <button type="button" class="qty-btn" onclick="decreaseQty()">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button type="button" class="qty-btn" onclick="increaseQty()">+</button>
                        </div>
                        <?php if ($product['stock'] > 0): ?>
                        <span class="stock-status text-success"><i class="fas fa-check"></i> In Stock (<?php echo $product['stock']; ?>)</span>
                        <?php else: ?>
                        <span class="stock-status text-danger"><i class="fas fa-times"></i> Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    
               <div class="mb-3">
                    <?php if($product['stock'] > 0): ?>
                    <button class="btn btn-primary btn-lg add-to-cart-btn me-2" data-product-id="<?php echo $product['id']; ?>"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                    <button class="btn btn-outline-primary btn-lg add-to-wishlist" data-product-id="<?php echo $product['id']; ?>"><i class="far fa-heart"></i></button>
                    <?php else: ?>
                    <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                    <?php endif; ?>
                </div>
                    </div>
                    <br>
                    
                    <div class="product-share">
                        <span>Share:</span>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12">
                <div class="product-tabs">
                    <ul class="nav nav-tabs" id="productTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button">Description</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button">Reviews (<?php echo count($reviews); ?>)</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="productTabContent">
                        <div class="tab-pane fade show active" id="description">
                            <div class="description-content">
                                <h4>Product Description</h4>
                                <p><?php echo nl2br($product['description']); ?></p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reviews">
                            <div class="reviews-content">
                                <h4>Customer Reviews</h4>
                                
                                <?php if (isset($_SESSION['user_id'])): ?>
                                <div class="review-form mb-4">
                                    <h5>Write a Review</h5>
                                    <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                                    <?php endif; ?>
                                    <?php if (isset($_SESSION['success'])): ?>
                                    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                                    <?php endif; ?>
                                    <form method="POST" action="">
                                        <input type="hidden" name="submit_review" value="1">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Rating</label>
                                            <div class="rating-input">
                                                <input type="radio" name="rating" value="5" id="star5" class="d-none"><label for="star5"><i class="far fa-star"></i></label>
                                                <input type="radio" name="rating" value="4" id="star4" class="d-none"><label for="star4"><i class="far fa-star"></i></label>
                                                <input type="radio" name="rating" value="3" id="star3" class="d-none"><label for="star3"><i class="far fa-star"></i></label>
                                                <input type="radio" name="rating" value="2" id="star2" class="d-none"><label for="star2"><i class="far fa-star"></i></label>
                                                <input type="radio" name="rating" value="1" id="star1" class="d-none"><label for="star1"><i class="far fa-star"></i></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Your Review</label>
                                            <textarea class="form-control" name="comment" rows="3" placeholder="Share your experience with this product..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Submit Review</button>
                                    </form>
                                </div>
                                <?php else: ?>
                                <div class="alert alert-info mb-4">
                                    <a href="<?php echo SITE_URL; ?>/login.php">Login</a> to write a review.
                                </div>
                                <?php endif; ?>
                                
                                <?php if (count($reviews) > 0): ?>
                                <?php foreach ($reviews as $review): ?>
                                <div class="review-item">
                                    <div class="review-header">
                                        <strong><?php echo $review['user_name']; ?></strong>
                                        <div class="rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="review-date"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                                    </div>
                                    <p><?php echo $review['comment']; ?></p>
                                </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (count($related_products) > 0): ?>
        <div class="related-products mt-5">
            <h3 class="mb-4">Related Products</h3>
            <div class="row g-4">
                <?php foreach ($related_products as $related): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo $related['image'] ? UPLOAD_URL . $related['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>" alt="<?php echo $related['name']; ?>">
                            <?php if ($related['discount_price']): ?>
                            <span class="badge bg-danger">Sale</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-content">
                            <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $related['slug']; ?>" class="product-title"><?php echo $related['name']; ?></a>
                            <div class="product-price">
                                <?php if ($related['discount_price']): ?>
                                <span class="new-price">$<?php echo number_format($related['discount_price'], 2); ?></span>
                                <span class="old-price">$<?php echo number_format($related['price'], 2); ?></span>
                                <?php else: ?>
                                <span class="new-price">$<?php echo number_format($related['price'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
let selectedSize = '';
let selectedColor = '';

function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        selectedSize = this.dataset.size;
    });
});

document.querySelectorAll('.color-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        selectedColor = this.dataset.color;
    });
});

function decreaseQty() {
    let qty = document.getElementById('quantity');
    if (qty.value > 1) qty.value--;
}

function increaseQty() {
    let qty = document.getElementById('quantity');
    if (parseInt(qty.value) < parseInt(qty.max)) qty.value++;
}

$(document).ready(function() {
    $('.add-to-cart-btn').click(function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var quantity = $('#quantity').val();
        
        $.ajax({
            url: 'ajax/add-to-cart.php',
            type: 'POST',
            data: {
                product_id: productId,
                quantity: quantity,
                size: selectedSize,
                color: selectedColor
            },
            success: function(response) {
                window.location.href = 'cart.php';
            }
        });
    });
    
    $('.add-to-wishlist').click(function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var btn = $(this);
        
        $.ajax({
            url: 'ajax/wishlist.php',
            type: 'POST',
            data: { product_id: productId },
            success: function(data) {
                if (data.in_wishlist) {
                    btn.find('i').removeClass('far').addClass('fas text-danger');
                } else {
                    btn.find('i').removeClass('fas text-danger').addClass('far');
                }
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
