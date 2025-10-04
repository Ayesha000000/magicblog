<?php
namespace Magic_Blog;

/**
 * AJAX Handler for MagicBlog
 * 
 * Handles all AJAX requests for engagement tracking
 */
class Ajax_Handler {
    
    public function __construct() {
        add_action('wp_ajax_magicblog_track_engagement', array($this, 'track_engagement'));
        add_action('wp_ajax_nopriv_magicblog_track_engagement', array($this, 'track_engagement'));
        
        add_action('wp_ajax_magicblog_get_stats', array($this, 'get_stats'));
        add_action('wp_ajax_nopriv_magicblog_get_stats', array($this, 'get_stats'));
        
        // Add clear rate limits action for admins
        add_action('wp_ajax_magicblog_clear_rate_limits', array($this, 'clear_rate_limits'));
    }
    
    public function track_engagement() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'magicblog_nonce')) {
            wp_die('Security check failed');
        }
        
        $post_id = intval($_POST['post_id']);
        $type = sanitize_text_field($_POST['type']);
        
        // FIX: Handle missing 'value' parameter properly
        $value = isset($_POST['value']) ? intval($_POST['value']) : 1;
        
        // Validate engagement type
        $allowed_types = array('view', 'like', 'dislike', 'rating');
        if (!in_array($type, $allowed_types)) {
            wp_send_json_error('Invalid engagement type');
        }
        
        // FIX: Don't rate limit views, only other engagement types
        if ($type !== 'view' && !$this->check_rate_limit($post_id, $type)) {
            wp_send_json_error('Rate limit exceeded');
        }
        
        require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-database.php';
        $result = Database::track_engagement($post_id, $type, $value);
        
        if ($result !== false) {
            $stats = Database::get_post_stats($post_id);
            wp_send_json_success(array(
                'message' => 'Engagement tracked successfully',
                'stats' => $stats,
                'type' => $type,
                'value' => $value
            ));
        } else {
            wp_send_json_error('Failed to track engagement');
        }
    }
    
    public function get_stats() {
        $post_id = intval($_GET['post_id']);
        
        require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-database.php';
        $stats = Database::get_post_stats($post_id);
        
        wp_send_json_success($stats);
    }
    
    /**
     * Rate limiting - only for non-view engagements
     */
    private function check_rate_limit($post_id, $type) {
        // Views are not rate limited
        if ($type === 'view') {
            return true;
        }
        
        $user_id = get_current_user_id();
        $ip_address = $_SERVER['REMOTE_ADDR'];
        
        // Create unique key for rate limiting
        $rate_key = 'magicblog_rate_' . md5($ip_address . $user_id . $post_id . $type);
        
        // Different rate limits for different engagement types
        $rate_limits = array(
            'like' => 10,      // 30 seconds for likes
            'dislike' => 10,   // 30 seconds for dislikes  
            'rating' => 10     // 1 minute for ratings
        );
        
        $rate_limit_time = isset($rate_limits[$type]) ? $rate_limits[$type] : 30;
        
        // Check if rate limited
        $last_action = get_transient($rate_key);
        
        if ($last_action) {
            return false; // Rate limited
        }
        
        // Set rate limit
        set_transient($rate_key, time(), $rate_limit_time);
        return true;
    }
    
    /**
     * Clear rate limits for testing (admin only)
     */
    public function clear_rate_limits() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }
        
        global $wpdb;
        
        // Delete all MagicBlog rate limit transients
        $deleted = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_magicblog_rate_%'");
        $deleted += $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_magicblog_rate_%'");
        
        wp_send_json_success(array(
            'message' => 'Rate limits cleared',
            'deleted' => $deleted
        ));
    }
}