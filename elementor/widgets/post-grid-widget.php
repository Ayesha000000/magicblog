<?php
namespace Magic_Blog\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Post Grid Widget
 * 
 * Displays posts in grid, masonry, or list layouts with engagement features
 */
class Post_Grid_Widget extends Widget_Base {

    public function get_name() {
        return 'magicblog-post-grid';
    }

    public function get_title() {
        return esc_html__('Post Grid', 'magicblog');
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return ['magicblog'];
    }

    public function get_keywords() {
        return ['post', 'grid', 'blog', 'masonry', 'magicblog'];
    }

    protected function _register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => esc_html__('Layout', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid' => esc_html__('Grid', 'magicblog'),
                    'masonry' => esc_html__('Masonry', 'magicblog'),
                    'list' => esc_html__('List', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'condition' => [
                    'layout!' => 'list',
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-post-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Posts Per Page', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 100,
            ]
        );

        $this->add_control(
            'post_type',
            [
                'label' => esc_html__('Post Type', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'post',
                'options' => $this->get_post_types(),
            ]
        );

        $this->add_control(
            'category',
            [
                'label' => esc_html__('Category', 'magicblog'),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
             'options' => $this->get_post_categories(),
                'condition' => [
                    'post_type' => 'post',
                ],
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => esc_html__('Order By', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => esc_html__('Date', 'magicblog'),
                    'title' => esc_html__('Title', 'magicblog'),
                    'menu_order' => esc_html__('Menu Order', 'magicblog'),
                    'rand' => esc_html__('Random', 'magicblog'),
                    'comment_count' => esc_html__('Comment Count', 'magicblog'),
                    'views' => esc_html__('Views (MagicBlog)', 'magicblog'),
                    'likes' => esc_html__('Likes (MagicBlog)', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'desc',
                'options' => [
                    'asc' => esc_html__('Ascending', 'magicblog'),
                    'desc' => esc_html__('Descending', 'magicblog'),
                ],
            ]
        );

        $this->end_controls_section();

        // Features Section
        $this->start_controls_section(
            'features_section',
            [
                'label' => esc_html__('Features', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_image',
            [
                'label' => esc_html__('Show Featured Image', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image_size',
                'default' => 'medium_large',
                'condition' => [
                    'show_image' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label' => esc_html__('Show Title', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_excerpt',
            [
                'label' => esc_html__('Show Excerpt', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'excerpt_length',
            [
                'label' => esc_html__('Excerpt Length', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 20,
                'condition' => [
                    'show_excerpt' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_meta',
            [
                'label' => esc_html__('Show Meta', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_engagement',
            [
                'label' => esc_html__('Show Engagement (Views/Likes)', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label' => esc_html__('Show Read More', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label' => esc_html__('Read More Text', 'magicblog'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Read More', 'magicblog'),
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Sections
        $this->register_style_controls();
    }

    private function register_style_controls() {
        // Grid Style
        $this->start_controls_section(
            'grid_style',
            [
                'label' => esc_html__('Grid', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'grid_gap',
            [
                'label' => esc_html__('Gap', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-post-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Card Style
        $this->start_controls_section(
            'card_style',
            [
                'label' => esc_html__('Card', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'selector' => '{{WRAPPER}} .magicblog-post-item',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-post-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .magicblog-post-item',
            ]
        );

        $this->add_control(
            'card_padding',
            [
                'label' => esc_html__('Padding', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-post-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Typography
        $this->start_controls_section(
            'typography_section',
            [
                'label' => esc_html__('Typography', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Title', 'magicblog'),
                'selector' => '{{WRAPPER}} .magicblog-post-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'label' => esc_html__('Excerpt', 'magicblog'),
                'selector' => '{{WRAPPER}} .magicblog-post-excerpt',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'label' => esc_html__('Meta', 'magicblog'),
                'selector' => '{{WRAPPER}} .magicblog-post-meta',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $query_args = [
            'post_type' => $settings['post_type'],
            'posts_per_page' => $settings['posts_per_page'],
            'orderby' => $settings['orderby'],
            'order' => $settings['order'],
            'post_status' => 'publish',
        ];

        // Handle category filter
        if (!empty($settings['category']) && $settings['post_type'] === 'post') {
            $query_args['category__in'] = $settings['category'];
        }

        // Handle custom ordering by engagement
        if (in_array($settings['orderby'], ['views', 'likes'])) {
            $query_args['meta_key'] = 'magicblog_' . $settings['orderby'];
            $query_args['orderby'] = 'meta_value_num';
        }

        $query = new \WP_Query($query_args);

        if ($query->have_posts()) {
            $this->render_grid($query, $settings);
        } else {
            echo '<p>' . esc_html__('No posts found.', 'magicblog') . '</p>';
        }

        wp_reset_postdata();
    }

    private function render_grid($query, $settings) {
        $layout_class = 'magicblog-layout-' . $settings['layout'];
        
        echo '<div class="magicblog-post-grid ' . esc_attr($layout_class) . '">';
        
        while ($query->have_posts()) {
            $query->the_post();
            $this->render_post_item($settings);
        }
        
        echo '</div>';
    }

    private function render_post_item($settings) {
        $post_id = get_the_ID();
        
        echo '<article class="magicblog-post-item" data-post-id="' . esc_attr($post_id) . '">';
        
        // Featured Image
        if ($settings['show_image'] === 'yes' && has_post_thumbnail()) {
            echo '<div class="magicblog-post-image">';
            echo '<a href="' . esc_url(get_permalink()) . '">';
            echo wp_get_attachment_image(
                get_post_thumbnail_id(),
                $settings['image_size_size'],
                false,
                ['class' => 'magicblog-featured-image']
            );
            echo '</a>';
            echo '</div>';
        }
        
        echo '<div class="magicblog-post-content">';
        
        // Title
        if ($settings['show_title'] === 'yes') {
            echo '<h3 class="magicblog-post-title">';
            echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
            echo '</h3>';
        }
        
        // Meta
        if ($settings['show_meta'] === 'yes') {
            echo '<div class="magicblog-post-meta">';
            echo '<span class="magicblog-post-date">' . esc_html(get_the_date()) . '</span>';
            echo '<span class="magicblog-post-author">' . esc_html__('by', 'magicblog') . ' ' . esc_html(get_the_author()) . '</span>';
            echo '</div>';
        }
        
        // Excerpt
        if ($settings['show_excerpt'] === 'yes') {
            echo '<div class="magicblog-post-excerpt">';
            echo wp_kses_post($this->get_excerpt($settings['excerpt_length']));
            echo '</div>';
        }
        
        // Engagement Stats
        if ($settings['show_engagement'] === 'yes') {
            $this->render_engagement_stats($post_id);
        }
        
        // Read More
        if ($settings['show_read_more'] === 'yes') {
            echo '<div class="magicblog-post-footer">';
            echo '<a href="' . esc_url(get_permalink()) . '" class="magicblog-read-more">';
            echo esc_html($settings['read_more_text']);
            echo '</a>';
            echo '</div>';
        }
        
        echo '</div>'; // .magicblog-post-content
        echo '</article>';
    }

    private function render_engagement_stats($post_id) {
        // Get stats from your Day 1 database system
        global $wpdb;
        
        $stats = $wpdb->get_row($wpdb->prepare(
            "SELECT total_views, total_likes, total_dislikes 
             FROM {$wpdb->prefix}magicblog_stats 
             WHERE post_id = %d",
            $post_id
        ));
        
        if ($stats) {
            echo '<div class="magicblog-engagement-stats">';
            echo '<span class="magicblog-views"><i class="fas fa-eye"></i> ' . esc_html($stats->total_views) . '</span>';
            echo '<span class="magicblog-likes"><i class="fas fa-heart"></i> ' . esc_html($stats->total_likes) . '</span>';
            echo '</div>';
        }
    }

    private function get_excerpt($length = 20) {
        $excerpt = get_the_excerpt();
        if ($excerpt) {
            return wp_trim_words($excerpt, $length);
        }
        return wp_trim_words(get_the_content(), $length);
    }

    private function get_post_types() {
        $post_types = get_post_types(['public' => true], 'objects');
        $options = [];
        
        foreach ($post_types as $post_type) {
            $options[$post_type->name] = $post_type->label;
        }
        
        return $options;
    }

// RENAMED METHOD:
private function get_post_categories() {
    $categories = get_categories(['hide_empty' => false]);
    $options = [];
    
    foreach ($categories as $category) {
        $options[$category->term_id] = $category->name;
    }
    
    return $options;
}

}