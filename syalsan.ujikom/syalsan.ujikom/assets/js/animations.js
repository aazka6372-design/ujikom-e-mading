// Animation JavaScript
$(document).ready(function() {
    // Add animation classes to buttons
    $('.btn, .btn-admin, .button').addClass('btn-animated');
    
    // Add animation classes to cards
    $('.card, .content-card, .stats-card').addClass('card-animated');
    
    // Add hover effects to sidebar items
    $('.admin-nav a, .nav-link').addClass('sidebar-item');
    
    // Scroll Animation
    $(window).scroll(function() {
        $('.scroll-animate').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('visible');
            }
        });
    });
    
    // Trigger scroll on load
    $(window).trigger('scroll');
    
    // Add pulse animation to notifications
    $('.notification-badge').addClass('animate-pulse');
    
    // Add smooth transitions to all interactive elements
    $('a, button, input, select, textarea').addClass('smooth-transition');
    
    // Loading animation for forms
    $('form').on('submit', function() {
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.text();
        submitBtn.html('<div class="loading-spinner"></div> Loading...');
        submitBtn.prop('disabled', true);
        
        // Re-enable after 3 seconds (fallback)
        setTimeout(function() {
            submitBtn.html(originalText);
            submitBtn.prop('disabled', false);
        }, 3000);
    });
    
    // Add glow effect to active elements
    $('.active').addClass('hover-glow');
    
    // Animate stats numbers
    $('.stats-card h2').each(function() {
        var $this = $(this);
        var countTo = parseInt($this.text());
        
        $({ countNum: 0 }).animate({
            countNum: countTo
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                $this.text(Math.floor(this.countNum));
            },
            complete: function() {
                $this.text(countTo);
            }
        });
    });
});

// Add animation classes when elements come into view
function addScrollAnimations() {
    // Add scroll animations to various elements
    $('.single-bottom, .single-what-news, .trand-right-single').addClass('scroll-animate');
    $('.stats-card').addClass('hover-lift');
    $('.content-card').addClass('card-animated');
    
    // Add staggered animations
    $('.single-bottom').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
}

// Initialize animations
$(document).ready(function() {
    addScrollAnimations();
});