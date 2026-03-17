<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$page_title = 'My Wishlist';
$session_id = session_id();

// Fetch wishlist items
if (isset($_SESSION['user_id'])) {
    $db->query("SELECT w.*, p.name, p.price, p.discount_price, p.slug,
                (SELECT image FROM product_images WHERE product_id = p.id AND is_primary='yes' LIMIT 1) as image
                FROM wishlist w
                JOIN products p ON w.product_id = p.id
                WHERE w.user_id = :user_id");
    $db->bind(':user_id', $_SESSION['user_id']);
} else {
    $db->query("SELECT w.*, p.name, p.price, p.discount_price, p.slug,
                (SELECT image FROM product_images WHERE product_id = p.id AND is_primary='yes' LIMIT 1) as image
                FROM wishlist w
                JOIN products p ON w.product_id = p.id
                WHERE w.session_id = :session_id");
    $db->bind(':session_id', $session_id);
}

$wishlist_items = $db->resultSet();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>My Wishlist</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Wishlist</li>
            </ol>
        </nav>
    </div>
</section>

<section class="wishlist-page py-5">
    <div class="container">
        <?php if(count($wishlist_items) > 0): ?>
        <div class="row g-4">
            <?php foreach($wishlist_items as $item): ?>
            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo !empty($item['image']) ? UPLOAD_URL.$item['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>" alt="<?php echo $item['name']; ?>">
                        <div class="product-actions">
                            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $item['product_id']; ?>"><i class="fas fa-trash text-danger"></i></button>
                            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#cartModal<?php echo $item['product_id']; ?>"><i class="fas fa-shopping-cart text-primary"></i></button>
                        </div>
                    </div>
                    <div class="product-content">
                        <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $item['slug']; ?>" class="product-title"><?php echo $item['name']; ?></a>
                        <div class="product-price">
                            <?php if($item['discount_price']): ?>
                            <span class="new-price">$<?php echo number_format($item['discount_price'], 2); ?></span>
                            <span class="old-price">$<?php echo number_format($item['price'], 2); ?></span>
                            <?php else: ?>
                            <span class="new-price">$<?php echo number_format($item['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal<?php echo $item['product_id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title">Remove from Wishlist</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Are you sure you want to remove <strong><?php echo $item['name']; ?></strong> from your wishlist?</p>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-danger remove-wishlist-btn" data-product-id="<?php echo $item['product_id']; ?>" data-bs-dismiss="modal">Remove</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add to Cart Modal -->
            <div class="modal fade" id="cartModal<?php echo $item['product_id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title">Add to Cart</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center py-4">
                            <i class="fas fa-shopping-cart text-primary fa-3x mb-3"></i>
                            <p class="mb-0">Add <strong><?php echo $item['name']; ?></strong> to your cart?</p>
                        </div>
                        <div class="modal-footer border-0 pt-0 justify-content-center">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary add-to-cart-btn" data-product-id="<?php echo $item['product_id']; ?>">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-heart fa-4x text-muted mb-3"></i>
            <h3>Your wishlist is empty</h3>
            <p class="text-muted">Start adding products to your wishlist!</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Shop Now</a>
        </div>
        <?php endif; ?>
    </div>
</section>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Remove from wishlist
    $(document).on('click', '.remove-wishlist-btn', function() {
        let productId = $(this).data('product-id');
        
        $.ajax({
            url: 'ajax/wishlist.php',
            type: 'POST',
            dataType: 'json',
            data: { product_id: productId },
            success: function(data) {
                if(data.success){
                    location.reload();
                }
            }
        });
    });

    // Add to cart from wishlist
    $(document).on('click', '.add-to-cart-btn', function() {
        let productId = $(this).data('product-id');
        
        $.ajax({
            url: 'ajax/add-to-cart.php',
            type: 'POST',
            dataType: 'json',
            data: { product_id: productId, quantity: 1 },
            success: function(data){
                if(data.success){
                    window.location.href = 'cart.php';
                }
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>