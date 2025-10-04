<?php
namespace Magic_Blog;

class Rest_API {
    
    public function __construct() {
        add_action('rest_api_init', array($this, 'register_routes'));
    }
    
    public function register_routes() {
        register_rest_route('magicblog/v1', '/stats/(?P<post_id>\d+)', array(
            'methods' => 'GET',
            'callback' => array($this, 'get_post_stats'),
            'permission_callback' => '__return_true',
            'args' => array(
                'post_id' => array(
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                )
            )
        ));
        
        register_rest_route('magicblog/v1', '/engagement', array(
            'methods' => 'POST',
            'callback' => array($this, 'track_engagement'),
            'permission_callback' => '__return_true'
        ));
    }
    
    public function get_post_stats($request) {
        $post_id = $request['post_id'];
        
        require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-database.php';
        $stats = Database::get_post_stats($post_id);
        
        if ($stats) {
            return rest_ensure_response($stats);
        }
        
        return new \WP_Error('no_stats', 'No statistics found for this post', array('status' => 404));
    }
    
    public function track_engagement($request) {
        $post_id = $request['post_id'];
        $type = $request['type'];
        $value = $request['value'] ?: 1;
        
        require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-database.php';
        $result = Database::track_engagement($post_id, $type, $value);
        
        if ($result !== false) {
            return rest_ensure_response(array('success' => true));
        }
        
        return new \WP_Error('tracking_failed', 'Failed to track engagement', array('status' => 500));
    }
}