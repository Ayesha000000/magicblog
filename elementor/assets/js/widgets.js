/**
 * MagicBlog Elementor Widgets JavaScript
 * 
 * Handles all widget interactions, AJAX calls, and animations
 */

(function($) {
    'use strict';

    // Initialize when Elementor frontend is ready
    $(window).on('elementor/frontend/init', function() {
        
        // Post Slider Widget Handler
        elementorFrontend.hooks.addAction('frontend/element_ready/magicblog-post-slider.default', function($scope) {
            initPostSlider($scope);
        });

        // Rating Widget Handler
        elementorFrontend.hooks.addAction('frontend/element_ready/magicblog-rating.default', function($scope) {
            initRatingWidget($scope);
        });

        // Views Counter Widget Handler
        elementorFrontend.hooks.addAction('frontend/element_ready/magicblog-views-counter.default', function($scope) {
            initViewsCounterWidget($scope);
        });

        // Post Grid Widget Handler (for any dynamic interactions)
        elementorFrontend.hooks.addAction('frontend/element_ready/magicblog-post-grid.default', function($scope) {
            initPostGridWidget($scope);
        });
    });

    /**
     * Initialize Post Slider Widget
     */
    function initPostSlider($scope) {
        var $slider = $scope.find('.magicblog-post-slider');
        
        if ($slider.length === 0) return;

        // Load Swiper if not already loaded
        if (typeof Swiper === 'undefined') {
            // Load Swiper from CDN
            loadSwiper(function() {
                initSwiperSlider($slider);
            });
        } else {
            initSwiperSlider($slider);
        }
    }

    /**
     * Initialize Swiper Slider
     */
    function initSwiperSlider($slider) {
        var config = $slider.data('config') || {};
        
        // Default configuration
        var defaultConfig = {
            slidesPerView: 3,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: $slider.find('.swiper-button-next')[0],
                prevEl: $slider.find('.swiper-button-prev')[0],
            },
            pagination: {
                el: $slider.find('.swiper-pagination')[0],
                clickable: true,
            },
            breakpoints: {
                320: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            }
        };

        // Merge configurations
        var finalConfig = $.extend(true, {}, defaultConfig, config);

        // Initialize Swiper
        new Swiper($slider[0], finalConfig);
    }

    /**
     * Load Swiper from CDN
     */
    function loadSwiper(callback) {
        if ($('link[href*="swiper"]').length === 0) {
            $('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.7/swiper-bundle.min.css">').appendTo('head');
        }
        
        if ($('script[src*="swiper"]').length === 0) {
            $.getScript('https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.7/swiper-bundle.min.js', function() {
                if (callback) callback();
            });
        } else {
            if (callback) callback();
        }
    }

    /**
     * Initialize Rating Widget
     */
    function initRatingWidget($scope) {
        var $widget = $scope.find('.magicblog-rating-widget');
        
        if ($widget.length === 0) return;

        var postId = $widget.data('post-id');
        var $stars = $widget.find('.magicblog-interactive-rating .magicblog-star');
        var $successMsg = $widget.find('.magicblog-rating-success');
        var $errorMsg = $widget.find('.magicblog-rating-error');
        var allowGuest = $widget.find('.magicblog-allow-guest').val() === 'yes';

        // Star hover effects
        $stars.on('mouseenter', function() {
            var rating = parseInt($(this).data('rating'));
            highlightStars($stars, rating);
        });

        $stars.on('mouseleave', function() {
            $stars.removeClass('hover');
        });

        // Star click handler
        $stars.on('click', function() {
            var rating = parseInt($(this).data('rating'));
            submitRating(postId, rating, $widget, $successMsg, $errorMsg);
        });

        function highlightStars($stars, rating) {
            $stars.each(function(index) {
                $(this).toggleClass('hover', index < rating);
            });
        }

        function submitRating(postId, rating, $widget, $successMsg, $errorMsg) {
            // Hide previous messages
            $successMsg.hide();
            $errorMsg.hide();

            // Prepare AJAX data
            var ajaxData = {
                action: 'magicblog_track_engagement',
                post_id: postId,
                type: 'rating',
                value: rating,
                nonce: $widget.find('.magicblog-rating-nonce').val()
            };

            // Send AJAX request
            $.ajax({
                url: magicblogAjax.ajaxurl,
                type: 'POST',
                data: ajaxData,
                beforeSend: function() {
                    $stars.css('opacity', '0.5');
                },
                success: function(response) {
                    if (response.success) {
                        $successMsg.show();
                        $stars.off('click'); // Disable further ratings
                        updateRatingDisplay($widget, response.data);
                    } else {
                        $errorMsg.text(response.data || 'Rating failed. Please try again.').show();
                    }
                },
                error: function() {
                    $errorMsg.text('Network error. Please try again.').show();
                },
                complete: function() {
                    $stars.css('opacity', '1');
                }
            });
        }

        function updateRatingDisplay($widget, data) {
            if (data.average && data.count) {
                var $currentRating = $widget.find('.magicblog-current-rating');
                var $stats = $widget.find('.magicblog-rating-stats');
                
                // Update average rating display
                if ($currentRating.length) {
                    var stars = Math.round(data.average);
                    $currentRating.find('.magicblog-star').each(function(index) {
                        $(this).toggleClass('active', index < stars);
                    });
                }
                
                // Update statistics
                $stats.find('.magicblog-average-rating').text('Average: ' + parseFloat(data.average).toFixed(1) + '/5');
                $stats.find('.magicblog-rating-count').text(data.count + (data.count === 1 ? ' rating' : ' ratings'));
            }
        }
    }

    /**
     * Initialize Views Counter Widget
     */
    function initViewsCounterWidget($scope) {
        var $widget = $scope.find('.magicblog-views-counter');
        
        if ($widget.length === 0) return;

        // Animation and real-time updates are handled in the widget's inline scripts
        // This function can be used for additional enhancements
        
        // Add loading animation
        var $number = $widget.find('.magicblog-counter-number');
        $number.addClass('magicblog-counter-loading');
        
        setTimeout(function() {
            $number.removeClass('magicblog-counter-loading');
        }, 500);
    }

    /**
     * Initialize Post Grid Widget
     */
    function initPostGridWidget($scope) {
        var $grid = $scope.find('.magicblog-post-grid');
        
        if ($grid.length === 0) return;

        // Handle masonry layout if needed
        if ($grid.hasClass('magicblog-layout-masonry')) {
            initMasonryLayout($grid);
        }

        // Add hover effects for engagement stats
        var $engagementStats = $grid.find('.magicblog-engagement-stats');
        $engagementStats.on('click', function(e) {
            e.preventDefault();
            // Could add modal or tooltip with detailed stats
        });
    }

    /**
     * Initialize Masonry Layout (if needed)
     */
    function initMasonryLayout($grid) {
        // Simple CSS Grid masonry fallback
        // For more complex masonry, you could load Masonry.js from CDN
        $grid.addClass('magicblog-masonry-ready');
    }

    /**
     * Global function to track views (used by widgets)
     */
    window.magicblogTrackView = function(postId) {
        if (typeof magicblogAjax === 'undefined') return;
        
        $.ajax({
            url: magicblogAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'magicblog_track_engagement',
                post_id: postId,
                type: 'view',
                nonce: magicblogAjax.nonce
            }
        });
    };

    /**
     * Global utility functions
     */
    window.magicblogUtils = {
        formatNumber: function(num, format) {
            switch(format) {
                case 'comma':
                    return num.toLocaleString();
                case 'short':
                    if (num >= 1000000) return (num/1000000).toFixed(1) + 'M';
                    if (num >= 1000) return (num/1000).toFixed(1) + 'K';
                    return num.toString();
                default:
                    return num.toString();
            }
        },
        
        debounce: function(func, wait, immediate) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                var later = function() {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                var callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        }
    };

})(jQuery);