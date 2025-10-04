<?php
// If uninstall not called from WordPress, then exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up plugin data
function magicblog_cleanup() {
    global $wpdb;
    
    // Delete options
    delete_option('magicblog_version');
    
    // Delete custom tables
    // $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}magicblog_example");
}

magicblog_cleanup();