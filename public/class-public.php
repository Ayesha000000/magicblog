<?php
namespace Magic_Blog;

class Frontend {
    private $plugin_name;
    private $version;
    
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }
    
    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name . '-public',
            MAGIC_BLOG_PLUGIN_URL . 'public/css/frontend.css',
            array(),
            $this->version,
            'all'
        );
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name . '-public',
            MAGIC_BLOG_PLUGIN_URL . 'public/js/frontend.js',
            array('jquery'),
            $this->version,
            true
        );
        
        // Localize script for AJAX
        wp_localize_script($this->plugin_name . '-public', 'magicblog_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('magicblog_nonce'),
            'rest_url' => rest_url('magicblog/v1/')
        ));
    }
    
    public function add_view_tracking() {
        if (is_single()) {
            global $post;
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    // Track page view
                    jQuery.post(magicblog_ajax.ajax_url, {
                        action: "magicblog_track_engagement",
                        post_id: ' . $post->ID . ',
                        type: "view",
                        nonce: magicblog_ajax.nonce
                    });
                });
            </script>';
        }
    }
}