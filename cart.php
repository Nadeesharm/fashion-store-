<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$page_title = 'Shopping Cart';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $cart_id => $quantity) {
            updateCartQuantity($cart_id, (int)$quantity);
        }
        $_SESSION['success'] = 'Cart updated successfully';
        redirect(SITE_URL . '/cart.php');
    }
    
    if (isset($_POST['remove_item'])) {
        removeFromCart($_POST['cart_id']);
        $_SESSION['success'] = 'Item removed from cart';
        redirect(SITE_URL . '/cart.php');
    }
}

if (isset($_GET['delete'])) {
    removeFromCart((int)$_GET['delete']);
    $_SESSION['success'] = 'Item removed from cart';
    redirect(SITE_URL . '/cart.php');
}

$cart_items = getCartItems();
$cart_total = getCartTotal();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>Shopping Cart</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item active">Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="cart-page py-5">
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if (count($cart_items) > 0): ?>
        <form method="POST">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): 
                                    $price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
                                    $item_total = $price * $item['quantity'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="cart-product">
                                            <img src="<?php echo !empty($item['image']) ? (strpos($item['image'], 'http') === 0 ? $item['image'] : UPLOAD_URL . $item['image']) : 'https://via.placeholder.com/100x120?text=No+Image'; ?>" alt="<?php echo $item['name']; ?>">
                                            <div>
                                                <a href="<?php echo SITE_URL; ?>/product-details.php?slug=<?php echo $item['slug']; ?>" class="product-name"><?php echo $item['name']; ?></a>
                                                <?php if ($item['size']): ?>
                                                <p class="product-variant">Size: <?php echo $item['size']; ?></p>
                                                <?php endif; ?>
                                                <?php if ($item['color']): ?>
                                                <p class="product-variant">Color: <?php echo $item['color']; ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($price, 2); ?></td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="10" class="qty-input">
                                    </td>
                                    <td>$<?php echo number_format($item_total, 2); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $item['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                    
                                    <div class="modal fade" id="deleteModal<?php echo $item['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-sm modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title">Remove Item</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="mb-0">Are you sure you want to remove <strong><?php echo $item['name']; ?></strong> from your cart?</p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                    <a href="<?php echo SITE_URL; ?>/cart.php?delete=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="cart-actions">
                            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button type="submit" name="update_cart" class="btn btn-primary">
                                <i class="fas fa-sync"></i> Update Cart
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4>Cart Summary</h4>
                        <div class="summary-content">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>$<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>
                                    <?php if ($cart_total >= 100): ?>
                                    <span class="text-success">Free</span>
                                    <?php else: ?>
                                    $10.00
                                    <?php endif; ?>
                                </span>
                            </div>
                            <?php if ($cart_total < 100): ?>
                            <div class="free-shipping-note">
                                <i class="fas fa-info-circle"></i> Add $<?php echo number_format(100 - $cart_total, 2); ?> more for free shipping!
                            </div>
                            <?php endif; ?>
                            <hr>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>$<?php echo number_format($cart_total + ($cart_total >= 100 ? 0 : 10), 2); ?></span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary w-100 btn-lg">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="empty-cart text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added any items to your cart yet.</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">Start Shopping</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
