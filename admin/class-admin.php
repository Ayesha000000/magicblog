<?php
namespace Magic_Blog;

class Admin {
    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            $this->plugin_name . '-admin',
            plugin_dir_url(__FILE__) . 'css/admin.css',
            array(),
            $this->version,
            'all'
        );
    }

    public function enqueue_scripts() {
        wp_enqueue_script(
            $this->plugin_name . '-admin',
            plugin_dir_url(__FILE__) . 'js/admin.js',
            array('jquery'),
            $this->version,
            false
        );
    }
    
    public function admin_dashboard_page() {
        add_menu_page(
            __('MagicBlog', 'magicblog'),
            __('MagicBlog', 'magicblog'),
            'manage_options',
            'magicblog',
            array($this, 'display_dashboard_page'),
            'dashicons-admin-generic',
            10
        );
    }

    public function display_dashboard_page() {
        include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/dashboard.php';
    }

}