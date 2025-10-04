<?php
class Test_MagicBlog_Basic extends WP_UnitTestCase {
    
    public function setUp() {
        parent::setUp();
        // Activate plugin
        activate_plugin('magic-blog/magicblog.php');
    }
    
    public function test_plugin_activation() {
        $this->assertTrue(is_plugin_active('magic-blog/magicblog.php'));
    }
    
    public function test_database_tables_created() {
        global $wpdb;
        $tables = $wpdb->get_results("SHOW TABLES LIKE '%magicblog%'");
        $this->assertCount(2, $tables);
    }
    
    public function test_ajax_endpoints() {
        $this->assertTrue(has_action('wp_ajax_magicblog_track_engagement'));
        $this->assertTrue(has_action('wp_ajax_nopriv_magicblog_track_engagement'));
    }
    
    public function test_rest_api_endpoints() {
        $routes = rest_get_server()->get_routes();
        $this->assertArrayHasKey('/magicblog/v1/stats/(?P<post_id>\d+)', $routes);
        $this->assertArrayHasKey('/magicblog/v1/engagement', $routes);
    }
}