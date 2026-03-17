<?php
$page_title = 'Shipping Policy';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Shipping Policy</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Shipping Policy</li>
            </ol>
        </nav>
    </div>
</section>

<section class="policy-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="policy-content">
                    <h2>Shipping Information</h2>
                    <p>At FashionStore, we strive to deliver your orders quickly and safely. Here's everything you need to know about our shipping process.</p>
                    
                    <h4>Processing Time</h4>
                    <p>All orders are processed within 1-2 business days. Orders placed on weekends or holidays will be processed on the next business day.</p>
                    
                    <h4>Shipping Methods</h4>
                    <ul>
                        <li><strong>Standard Shipping:</strong> 5-7 business days - Free for orders over $100</li>
                        <li><strong>Express Shipping:</strong> 2-3 business days - $15.00</li>
                        <li><strong>Next Day Delivery:</strong> Next business day - $25.00</li>
                    </ul>
                    
                    <h4>Shipping Charges</h4>
                    <p>Shipping charges are calculated at checkout based on the shipping method selected and delivery address. Orders over $100 qualify for free standard shipping.</p>
                    
                    <h4>Order Tracking</h4>
                    <p>Once your order ships, you'll receive a confirmation email with a tracking number. You can track your order using our tracking page.</p>
                    
                    <h4>International Shipping</h4>
                    <p>We currently ship to select international locations. International shipping times vary by destination. Customs fees may apply and are the responsibility of the customer.</p>
                    
                    <h4>Delivery Address</h4>
                    <p>Please ensure your delivery address is correct and complete. We are not responsible for orders delivered to incorrect addresses provided by the customer.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
