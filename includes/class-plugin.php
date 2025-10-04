<?php
namespace Magic_Blog;

class Plugin {
    protected $loader;
    protected $plugin_name;
    protected $version;

    public function __construct() {
        $this->plugin_name = 'magicblog';
        $this->version = '1.0.0';
        
        $this->load_dependencies();
        $this->set_locale();
        
        $this->define_admin_hooks();
        $this->define_public_hooks();
        $this->define_elementor_hooks();
    }

    private function load_dependencies() {
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-loader.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-i18n.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-database.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-ajax-handler.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-rest-api.php';
        
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-admin.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-public.php';

        // Load Elementor extension
        require_once plugin_dir_path(dirname(__FILE__)) . 'elementor/class-extension.php';

        $this->loader = new Loader();
    }

    private function set_locale() {
        $plugin_i18n = new I18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }
    
    private function define_admin_hooks() {
        $plugin_admin = new Admin($this->get_plugin_name(), $this->get_version());
        
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        
        // Add menu pages
        $this->loader->add_action('admin_menu', $plugin_admin, 'admin_dashboard_page');
    }

    private function define_public_hooks() {
        $plugin_public = new Frontend($this->get_plugin_name(), $this->get_version());
        
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        
        // Initialize engagement tracking
        $database = new Database();
        $this->loader->add_action('init', $database, 'create_tables');
        
        // Initialize AJAX handlers
        $ajax_handler = new Ajax_Handler();
        $this->loader->add_action('wp_ajax_magicblog_track_engagement', $ajax_handler, 'track_engagement');
        $this->loader->add_action('wp_ajax_nopriv_magicblog_track_engagement', $ajax_handler, 'track_engagement');
        $this->loader->add_action('wp_ajax_magicblog_get_stats', $ajax_handler, 'get_stats');
        $this->loader->add_action('wp_ajax_nopriv_magicblog_get_stats', $ajax_handler, 'get_stats');
        
        // Initialize REST API
        $rest_api = new Rest_API();
        $this->loader->add_action('rest_api_init', $rest_api, 'register_routes');
    }

    private function define_elementor_hooks() {
        // Initialize Elementor extension
        $this->loader->add_action('plugins_loaded', 'Magic_Blog\Elementor\Extension', 'instance');
    }

    public function run() {
        $this->loader->run();
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_version() {
        return $this->version;
    }

    public function get_loader() {
        return $this->loader;
    }
}