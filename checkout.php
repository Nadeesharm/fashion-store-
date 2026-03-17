<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$page_title = 'Checkout';
$cart_items = getCartItems();
$cart_total = getCartTotal();

if (count($cart_items) == 0) {
    redirect(SITE_URL . '/cart.php');
}

$shipping_cost = $cart_total >= 100 ? 0 : 10;
$total = $cart_total + $shipping_cost;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $state = sanitize($_POST['state']);
    $zip_code = sanitize($_POST['zip_code']);
    $country = sanitize($_POST['country']);
    $payment_method = sanitize($_POST['payment_method']);
    
    $_SESSION['old'] = $_POST;
    
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($city)) {
        $_SESSION['error'] = 'Please fill in all required fields';
        redirect(SITE_URL . '/checkout.php');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address';
        redirect(SITE_URL . '/checkout.php');
    }
    
    $order_data = [
        'user_id' => $_SESSION['user_id'] ?? null,
        'order_number' => generateOrderNumber(),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'city' => $city,
        'state' => $state,
        'zip_code' => $zip_code,
        'country' => $country,
        'payment_method' => $payment_method,
        'subtotal' => $cart_total,
        'shipping_cost' => $shipping_cost,
        'total' => $total
    ];
    
    $order_id = createOrder($order_data, $cart_items);
    
    if ($order_id) {
        unset($_SESSION['old']);
        redirect(SITE_URL . '/order-success.php?order=' . $order_data['order_number']);
    } else {
        $_SESSION['error'] = 'Something went wrong. Please try again.';
        redirect(SITE_URL . '/checkout.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>Checkout</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/cart.php">Cart</a></li>
                        <li class="breadcrumb-item active">Checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="checkout-page py-5">
    <div class="container">
        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="checkout-form">
                        <h4 class="mb-4">Billing Information</h4>
                        
                        <?php if (!isLoggedIn()): ?>
                        <div class="alert alert-info">
                            Already have an account? <a href="<?php echo SITE_URL; ?>/login.php">Login here</a>
                        </div>
                        <?php endif; ?>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" value="<?php echo old('name'); ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" value="<?php echo old('email'); ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo old('phone'); ?>" required>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Address *</label>
                                <input type="text" name="address" class="form-control" value="<?php echo old('address'); ?>" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" value="<?php echo old('city'); ?>" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="<?php echo old('state'); ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">ZIP Code</label>
                                <input type="text" name="zip_code" class="form-control" value="<?php echo old('zip_code'); ?>">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" placeholder="Enter your country" value="<?php echo old('country'); ?>">
                            </div>
                        </div>
                        
                        <h4 class="mt-5 mb-4">Payment Method</h4>
                        
                        <div class="payment-methods">
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                <label class="form-check-label" for="cod">
                                    <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                                </label>
                            </div>
                            
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                                <label class="form-check-label" for="card">
                                    <i class="fas fa-credit-card"></i> Credit/Debit Card
                                </label>
                            </div>
                            
                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    <i class="fab fa-paypal"></i> PayPal
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-5">
                    <div class="order-summary">
                        <h4 class="mb-4">Order Summary</h4>
                        
                        <div class="order-items">
                            <?php foreach ($cart_items as $item): 
                                $price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
                                $item_total = $price * $item['quantity'];
                            ?>
                            <div class="order-item">
                                <img src="<?php echo $item['image'] ? UPLOAD_URL . $item['image'] : 'https://via.placeholder.com/60x80?text=No+Image'; ?>" alt="<?php echo $item['name']; ?>">
                                <div class="item-details">
                                    <h6><?php echo $item['name']; ?></h6>
                                    <p class="text-muted mb-0">Qty: <?php echo $item['quantity']; ?></p>
                                </div>
                                <div class="item-price">$<?php echo number_format($item_total, 2); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-totals">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>$<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>
                                    <?php if ($shipping_cost == 0): ?>
                                    <span class="text-success">Free</span>
                                    <?php else: ?>
                                    $<?php echo number_format($shipping_cost, 2); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <hr>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>$<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                        
                        <p class="text-muted text-center mt-3">
                            <i class="fas fa-shield-alt"></i> Your order is secure
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php 
unset_old();
require_once __DIR__ . '/includes/footer.php'; 
?>
