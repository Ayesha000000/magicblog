<?php
namespace Magic_Blog\Elementor;

use Elementor\Plugin;

/**
 * Main Elementor Extension Class
 * 
 * Registers and manages all MagicBlog Elementor widgets
 */
class Extension {
    
    private static $_instance = null;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action('plugins_loaded', [$this, 'init']);
    }

    public function init() {
        // Check if Elementor is installed and activated
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
            return;
        }

        // Check for required Elementor version
        if (!version_compare(ELEMENTOR_VERSION, '3.18.0', '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return;
        }

        // Add Plugin actions
        add_action('elementor/widgets/widgets_registered', [$this, 'init_widgets']);
        add_action('elementor/controls/controls_registered', [$this, 'init_controls']);
        
        // Register widget styles and scripts
        add_action('elementor/frontend/after_enqueue_styles', [$this, 'enqueue_widget_styles']);
        add_action('elementor/frontend/after_enqueue_scripts', [$this, 'enqueue_widget_scripts']);

        // Register widget categories
        add_action('elementor/elements/categories_registered', [$this, 'add_elementor_widget_categories']);
    }

    /**
     * Init Widgets
     */
    public function init_widgets() {
        // Include Widget files
        require_once MAGIC_BLOG_PLUGIN_DIR . 'elementor/widgets/post-grid-widget.php';
        require_once MAGIC_BLOG_PLUGIN_DIR . 'elementor/widgets/post-slider-widget.php';
        require_once MAGIC_BLOG_PLUGIN_DIR . 'elementor/widgets/rating-widget.php';
        require_once MAGIC_BLOG_PLUGIN_DIR . 'elementor/widgets/views-counter-widget.php';

        // Register widgets
        Plugin::instance()->widgets_manager->register_widget_type(new Widgets\Post_Grid_Widget());
        Plugin::instance()->widgets_manager->register_widget_type(new Widgets\Post_Slider_Widget());
        Plugin::instance()->widgets_manager->register_widget_type(new Widgets\Rating_Widget());
        Plugin::instance()->widgets_manager->register_widget_type(new Widgets\Views_Counter_Widget());
    }

    /**
     * Init Controls
     */
    public function init_controls() {
        // Include Control files if any custom controls needed
        // For now, we'll use Elementor's built-in controls
    }

    /**
     * Enqueue widget styles
     */
    public function enqueue_widget_styles() {
        wp_enqueue_style(
            'magicblog-elementor-widgets',
            MAGIC_BLOG_PLUGIN_URL . 'elementor/assets/css/widgets.css',
            [],
            MAGIC_BLOG_VERSION
        );
    }

    /**
     * Enqueue widget scripts
     */
    public function enqueue_widget_scripts() {
        wp_enqueue_script(
            'magicblog-elementor-widgets',
            MAGIC_BLOG_PLUGIN_URL . 'elementor/assets/js/widgets.js',
            ['jquery', 'elementor-frontend'],
            MAGIC_BLOG_VERSION,
            true
        );

        // Localize script with AJAX data
        wp_localize_script('magicblog-elementor-widgets', 'magicblogAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('magicblog_nonce'),
            'rest_url' => rest_url('magicblog/v1/'),
            'rest_nonce' => wp_create_nonce('wp_rest'),
        ]);
    }

    /**
     * Add widget categories
     */
    public function add_elementor_widget_categories($elements_manager) {
        $elements_manager->add_category(
            'magicblog',
            [
                'title' => esc_html__('MagicBlog', 'magicblog'),
                'icon' => 'fa fa-magic',
            ]
        );
    }

  /**
 * Admin notice for missing Elementor
 */
public function admin_notice_missing_main_plugin() {
    if (isset($_GET['activate'])) unset($_GET['activate']);

    $elementor_install_url = wp_nonce_url(
        self_admin_url('update.php?action=install-plugin&plugin=elementor'),
        'install-plugin_elementor'
    );

    $message = sprintf(
        esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'magicblog'),
        '<strong>' . esc_html__('MagicBlog Elementor Widgets', 'magicblog') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'magicblog') . '</strong>'
    );

    $action_link = sprintf(
        '<p><a href="%s" class="button button-primary">%s</a></p>',
        esc_url($elementor_install_url),
        esc_html__('Install Elementor Now', 'magicblog')
    );

    printf(
        '<div class="notice notice-warning is-dismissible"><p>%1$s</p>%2$s</div>',
        $message,
        $action_link
    );
}

    /**
     * Admin notice for minimum Elementor version
     */
    public function admin_notice_minimum_elementor_version() {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'magicblog'),
            '<strong>' . esc_html__('MagicBlog Elementor Widgets', 'magicblog') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'magicblog') . '</strong>',
            '3.18.0'
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }
}

// Initialize the extension
Extension::instance();