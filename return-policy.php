<?php
$page_title = 'Return Policy';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Return Policy</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li class="breadcrumb-item active">Return Policy</li>
            </ol>
        </nav>
    </div>
</section>

<section class="policy-page py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="policy-content">
                    <h2>Returns & Exchanges</h2>
                    <p>We want you to be completely satisfied with your purchase. If you're not happy with your order, we make it easy to return or exchange.</p>
                    
                    <h4>Return Window</h4>
                    <p>You have 30 days from the date of delivery to initiate a return. Items must be unused, unwashed, and in original packaging with tags attached.</p>
                    
                    <h4>Eligible Items</h4>
                    <ul>
                        <li>Unworn, unwashed items with original tags attached</li>
                        <li>Items in original packaging</li>
                        <li>Proof of purchase (order confirmation or receipt)</li>
                    </ul>
                    
                    <h4>Non-Returnable Items</h4>
                    <ul>
                        <li>Underwear, swimwear, or intimate apparel</li>
                        <li>Sale items marked as "Final Sale"</li>
                        <li>Customized or personalized orders</li>
                        <li>Gift cards</li>
                    </ul>
                    
                    <h4>How to Return</h4>
                    <ol>
                        <li>Log into your account and go to "My Orders"</li>
                        <li>Select the order containing the item you wish to return</li>
                        <li>Fill out the return form and select your reason</li>
                        <li>Use the prepaid shipping label or ship returns to our warehouse</li>
                    </ol>
                    
                    <h4>Refunds</h4>
                    <p>Once we receive and inspect your return, we'll process your refund within 5-7 business days. Refunds will be credited to your original payment method.</p>
                    
                    <h4>Exchanges</h4>
                    <p>To exchange an item, simply return the original item and place a new order for the desired size or color.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
