<?php
namespace Magic_Blog;

class Activator {
    public static function activate() {
        // Create database tables
        require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-database.php';
        Database::create_tables();
        
        // Add default options
        add_option('magicblog_version', MAGIC_BLOG_VERSION);
        add_option('magicblog_settings', array(
            'enable_views_counter' => true,
            'enable_likes' => true,
            'enable_rating' => true,
            'enable_social_share' => true
        ));
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}