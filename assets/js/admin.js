$(document).ready(function() {
    $('.nav-link').on('click', function(e) {
        const href = $(this).attr('href');
        
        if (href && !href.startsWith('#')) {
            sessionStorage.setItem('activeNav', href);
        }
    });

    const activeNav = sessionStorage.getItem('activeNav');
    if (activeNav) {
        $('.nav-link[href="' + activeNav + '"]').addClass('active');
    }

    $('.delete-btn').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    $('[data-bs-toggle="tooltip"]').tooltip();

    $('.table').DataTable({
        responsive: true,
        lengthMenu: [10, 25, 50, 100],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search..."
        }
    });

    $('.form-control, .form-select').on('focus', function() {
        $(this).closest('.mb-3').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.mb-3').removeClass('focused');
    });

    const sidebar = $('.sidebar');
    const toggleBtn = $('<button class="sidebar-toggle btn btn-primary position-fixed" style="top: 10px; left: 10px; z-index: 1001; display: none;"><i class="fas fa-bars"></i></button>');
    $('body').append(toggleBtn);

    toggleBtn.on('click', function() {
        sidebar.toggleClass('show');
    });

    if ($(window).width() < 992) {
        toggleBtn.show();
    }

    $(window).resize(function() {
        if ($(window).width() < 992) {
            toggleBtn.show();
        } else {
            toggleBtn.hide();
            sidebar.removeClass('show');
        }
    });

    $('.card').hover(
        function() {
            $(this).css('transform', 'translateY(-2px)');
            $(this).css('box-shadow', '0 4px 12px rgba(0, 0, 0, 0.15)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
            $(this).css('box-shadow', '0 1px 3px rgba(0, 0, 0, 0.1)');
        }
    );

    function showNotification(message, type) {
        const notification = $(`
            <div class="alert alert-${type} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.fadeOut(() => {
                notification.remove();
            });
        }, 5000);
    }

    if (window.location.search.includes('success')) {
        showNotification('Operation completed successfully!', 'success');
    }

    if (window.location.search.includes('error')) {
        showNotification('An error occurred. Please try again.', 'danger');
    }

    $('.table tbody tr').each(function() {
        $(this).hover(
            function() {
                $(this).css('background-color', '#f8fafc');
            },
            function() {
                $(this).css('background-color', '');
            }
        );
    });

    const currentPath = window.location.pathname;
    $('.sidebar .nav-link').each(function() {
        const linkPath = $(this).attr('href');
        if (currentPath.includes(linkPath.split('/').pop())) {
            $(this).addClass('active');
        }
    });

    $('input[type="file"]').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $(this).next('.file-name').remove();
            $(this).after(`<small class="file-name text-muted">${fileName}</small>`);
        }
    });

    $('.btn-loading').on('click', function() {
        const btn = $(this);
        const originalText = btn.html();
        
        btn.prop('disabled', true);
        btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Loading...');
        
        setTimeout(() => {
            btn.prop('disabled', false);
            btn.html(originalText);
        }, 2000);
    });
});

window.ADMIN_URL = '<?php echo ADMIN_URL; ?>';
