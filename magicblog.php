<?php
/**
 * Plugin Name: Magic Blog
 * Description: A WordPress Plugin that helps website owners design modern blogs with Elementor widgets and engagement features.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Ayesha
 * License: GPL-2.0+
 * Text Domain: magicblog
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Plugin version and paths
define('MAGIC_BLOG_VERSION', '1.0.0');
define('MAGIC_BLOG_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MAGIC_BLOG_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MAGIC_BLOG_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Database table names
global $wpdb;
define('MAGIC_BLOG_ENGAGEMENT_TABLE', $wpdb->prefix . 'magicblog_engagement');
define('MAGIC_BLOG_STATS_TABLE', $wpdb->prefix . 'magicblog_stats');

/**
 * Plugin activation hook
 */
function activate_magicblog() {
    require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-activator.php';
    Magic_Blog\Activator::activate();
}

/**
 * Plugin deactivation hook
 */
function deactivate_magicblog() {
    require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-deactivator.php';
    Magic_Blog\Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_magicblog');
register_deactivation_hook(__FILE__, 'deactivate_magicblog');

/**
 * Initialize the plugin
 */
function run_magicblog() {
    require_once MAGIC_BLOG_PLUGIN_DIR . 'includes/class-plugin.php';
    $plugin = new Magic_Blog\Plugin();
    $plugin->run();
}
run_magicblog();