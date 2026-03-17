$(document).ready(function() {
    // Add to Cart
    $(document).on('click', '.add-to-cart-btn, .add-to-cart-wishlist', function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        
        if (!productId) {
            return;
        }
        
        $.ajax({
            url: 'ajax/add-to-cart.php',
            type: 'POST',
            data: {
                product_id: productId,
                quantity: 1
            },
            dataType: 'json',
            success: function(response) {
                if (response.login_required) {
                    window.location.href = 'login.php';
                } else {
                    window.location.href = 'cart.php';
                }
            },
            error: function() {
                window.location.href = 'login.php';
            }
        });
    });
    
    // Add to Wishlist
    $(document).on('click', '.add-to-wishlist, .remove-wishlist', function(e) {
        e.preventDefault();
        
        var productId = $(this).data('product-id');
        var btn = $(this);
        
        if (!productId) {
            return;
        }
        
        $.ajax({
            url: 'ajax/wishlist.php',
            type: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(data) {
                if (data.login_required) {
                    window.location.href = 'login.php';
                } else if (btn.hasClass('remove-wishlist')) {
                    location.reload();
                } else {
                    if (data.in_wishlist) {
                        btn.html('<i class="fas fa-heart text-danger"></i>');
                    } else {
                        btn.html('<i class="far fa-heart"></i>');
                    }
                }
            },
            error: function() {
                window.location.href = 'login.php';
            }
        });
    });
});
