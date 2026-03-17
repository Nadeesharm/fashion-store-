<?php
$page_title = 'Customer Service';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Customer Service</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Customer Service</li>
            </ol>
        </nav>
    </div>
</section>

<section class="policy-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="policy-content">
                    <h2>We're Here to Help</h2>
                    <p>Our dedicated customer service team is ready to assist you with any questions or concerns.</p>
                    
                    <h4>Contact Us</h4>
                    <div class="mb-4">
                        <p><strong>Email:</strong> support@fashionstore.com</p>
                        <p><strong>Phone:</strong> +1 234 567 8900</p>
                        <p><strong>Hours:</strong> Monday - Friday, 9 AM - 6 PM EST</p>
                    </div>
                    
                    <h4>Frequently Asked Questions</h4>
                    <p>Find quick answers to common questions on our <a href="<?php echo SITE_URL; ?>/faq.php">FAQ page</a>.</p>
                    
                    <h4>Shipping & Returns</h4>
                    <p>Learn about our shipping options and return policy:</p>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/shipping-policy.php">Shipping Policy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/return-policy.php">Return Policy</a></li>
                    </ul>
                    
                    <h4>Your Account</h4>
                    <p>Manage your account, track orders, and update your information:</p>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/login.php">Login to your account</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/register.php">Create an account</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/orders.php">Track your orders</a></li>
                    </ul>
                    
                    <h4>Need More Help?</h4>
                    <p>Send us a message through our <a href="<?php echo SITE_URL; ?>/contact.php">Contact page</a> and we'll get back to you within 24 hours.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
