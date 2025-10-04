(function($) {
    'use strict';
    
    // MagicBlog Frontend Object
    window.MagicBlog = {
        
        // Track engagement
        trackEngagement: function(postId, type, value) {
            return $.post(magicblog_ajax.ajax_url, {
                action: 'magicblog_track_engagement',
                post_id: postId,
                type: type,
                value: value || 1,
                nonce: magicblog_ajax.nonce
            });
        },
        
        // Get post statistics
        getStats: function(postId) {
            return $.get(magicblog_ajax.rest_url + 'stats/' + postId);
        },
        
        // Initialize engagement buttons
        initEngagementButtons: function() {
            $('.magicblog-like-btn').on('click', function(e) {
                e.preventDefault();
                var postId = $(this).data('post-id');
                var button = $(this);
                
                MagicBlog.trackEngagement(postId, 'like').done(function(response) {
                    if (response.success) {
                        button.find('.count').text(response.data.stats.total_likes);
                        button.addClass('liked');
                    }
                });
            });
            
            $('.magicblog-rating').on('click', '.star', function() {
                var rating = $(this).data('rating');
                var postId = $(this).closest('.magicblog-rating').data('post-id');
                
                MagicBlog.trackEngagement(postId, 'rating', rating).done(function(response) {
                    if (response.success) {
                        $('.magicblog-rating[data-post-id="' + postId + '"]')
                            .find('.average').text(response.data.stats.average_rating.toFixed(1));
                    }
                });
            });
        }
    };
    
    // Initialize on document ready
    $(document).ready(function() {
        MagicBlog.initEngagementButtons();
    });
    
})(jQuery);