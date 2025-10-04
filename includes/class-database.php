<?php
namespace Magic_Blog;

class Database {
    
    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        
        // Engagement tracking table
        $engagement_table = "CREATE TABLE IF NOT EXISTS " . MAGIC_BLOG_ENGAGEMENT_TABLE . " (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            user_id bigint(20) DEFAULT 0,
            ip_hash varchar(64) NOT NULL,
            engagement_type varchar(20) NOT NULL,
            engagement_value int(11) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            INDEX idx_post_id (post_id),
            INDEX idx_engagement_type (engagement_type),
            INDEX idx_created_at (created_at),
            UNIQUE KEY unique_engagement (post_id, user_id, ip_hash, engagement_type)
        ) $charset_collate;";
        
        // Statistics summary table
        $stats_table = "CREATE TABLE IF NOT EXISTS " . MAGIC_BLOG_STATS_TABLE . " (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            post_id bigint(20) NOT NULL,
            total_views int(11) DEFAULT 0,
            total_likes int(11) DEFAULT 0,
            total_dislikes int(11) DEFAULT 0,
            average_rating decimal(3,2) DEFAULT 0.00,
            rating_count int(11) DEFAULT 0,
            last_updated datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_post (post_id),
            INDEX idx_total_views (total_views),
            INDEX idx_average_rating (average_rating)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($engagement_table);
        dbDelta($stats_table);
    }
    
    public static function track_engagement($post_id, $type, $value = 1) {
        global $wpdb;
        
        $user_id = get_current_user_id();
        $ip_hash = hash('sha256', $_SERVER['REMOTE_ADDR'] . NONCE_SALT);
        
        // Insert or update engagement
        $result = $wpdb->replace(
            MAGIC_BLOG_ENGAGEMENT_TABLE,
            array(
                'post_id' => $post_id,
                'user_id' => $user_id,
                'ip_hash' => $ip_hash,
                'engagement_type' => $type,
                'engagement_value' => $value
            ),
            array('%d', '%d', '%s', '%s', '%d')
        );
        
        if ($result !== false) {
            self::update_stats($post_id);
        }
        
        return $result;
    }
    
    private static function update_stats($post_id) {
        global $wpdb;
        
        // Calculate stats
        $stats = $wpdb->get_row($wpdb->prepare("
            SELECT 
                SUM(CASE WHEN engagement_type = 'view' THEN engagement_value ELSE 0 END) as total_views,
                SUM(CASE WHEN engagement_type = 'like' THEN engagement_value ELSE 0 END) as total_likes,
                SUM(CASE WHEN engagement_type = 'dislike' THEN engagement_value ELSE 0 END) as total_dislikes,
                AVG(CASE WHEN engagement_type = 'rating' THEN engagement_value ELSE NULL END) as average_rating,
                COUNT(CASE WHEN engagement_type = 'rating' THEN 1 ELSE NULL END) as rating_count
            FROM " . MAGIC_BLOG_ENGAGEMENT_TABLE . "
            WHERE post_id = %d
        ", $post_id));
        
        // Update stats table
        $wpdb->replace(
            MAGIC_BLOG_STATS_TABLE,
            array(
                'post_id' => $post_id,
                'total_views' => $stats->total_views ?: 0,
                'total_likes' => $stats->total_likes ?: 0,
                'total_dislikes' => $stats->total_dislikes ?: 0,
                'average_rating' => $stats->average_rating ?: 0.00,
                'rating_count' => $stats->rating_count ?: 0
            ),
            array('%d', '%d', '%d', '%d', '%f', '%d')
        );
    }
    
    public static function get_post_stats($post_id) {
        global $wpdb;
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM " . MAGIC_BLOG_STATS_TABLE . " WHERE post_id = %d",
            $post_id
        ));
    }
}