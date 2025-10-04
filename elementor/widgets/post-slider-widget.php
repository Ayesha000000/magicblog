<?php
namespace Magic_Blog\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Post Slider Widget
 * 
 * Creates responsive carousels with touch support and engagement features
 */
class Post_Slider_Widget extends Widget_Base {

    public function get_name() {
        return 'magicblog-post-slider';
    }

    public function get_title() {
        return esc_html__('Post Slider', 'magicblog');
    }

    public function get_icon() {
        return 'eicon-media-carousel';
    }

    public function get_categories() {
        return ['magicblog'];
    }

    public function get_keywords() {
        return ['post', 'slider', 'carousel', 'blog', 'magicblog'];
    }

    public function get_script_depends() {
        return ['swiper'];
    }

    public function get_style_depends() {
        return ['swiper'];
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
            'posts_per_page',
            [
                'label' => esc_html__('Number of Posts', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 50,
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
                'options' => $this->get_categories(),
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

        // Slider Settings
        $this->start_controls_section(
            'slider_settings',
            [
                'label' => esc_html__('Slider Settings', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slides_to_show',
            [
                'label' => esc_html__('Slides to Show', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
            ]
        );

        $this->add_control(
            'slides_to_scroll',
            [
                'label' => esc_html__('Slides to Scroll', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                ],
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__('Autoplay', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__('Autoplay Speed (ms)', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 1000,
                'max' => 10000,
                'step' => 500,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__('Pause on Hover', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'infinite_loop',
            [
                'label' => esc_html__('Infinite Loop', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label' => esc_html__('Show Arrows', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_dots',
            [
                'label' => esc_html__('Show Dots', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Display Options
        $this->start_controls_section(
            'display_options',
            [
                'label' => esc_html__('Display Options', 'magicblog'),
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
                'default' => 15,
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
                'label' => esc_html__('Show Engagement Stats', 'magicblog'),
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

        // Style Controls
        $this->register_style_controls();
    }

    private function register_style_controls() {
        
        // Slider Style
        $this->start_controls_section(
            'slider_style',
            [
                'label' => esc_html__('Slider', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'slide_spacing',
            [
                'label' => esc_html__('Slide Spacing', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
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
            ]
        );

        $this->end_controls_section();

        // Navigation Style
        $this->start_controls_section(
            'navigation_style',
            [
                'label' => esc_html__('Navigation', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'arrows_heading',
            [
                'label' => esc_html__('Arrows', 'magicblog'),
                'type' => Controls_Manager::HEADING,
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrows_size',
            [
                'label' => esc_html__('Arrows Size', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 80,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrows_color',
            [
                'label' => esc_html__('Arrows Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333',
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-next, {{WRAPPER}} .swiper-button-prev' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'dots_heading',
            [
                'label' => esc_html__('Dots', 'magicblog'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
                'condition' => [
                    'show_dots' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'dots_size',
            [
                'label' => esc_html__('Dots Size', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_dots' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'dots_color',
            [
                'label' => esc_html__('Dots Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ccc',
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_dots' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'dots_active_color',
            [
                'label' => esc_html__('Active Dot Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333',
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'show_dots' => 'yes',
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
                'selector' => '{{WRAPPER}} .magicblog-slide-item',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => esc_html__('Border Radius', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-slide-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .magicblog-slide-item',
            ]
        );

        $this->add_control(
            'card_padding',
            [
                'label' => esc_html__('Content Padding', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-slide-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'selector' => '{{WRAPPER}} .magicblog-slide-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'excerpt_typography',
                'label' => esc_html__('Excerpt', 'magicblog'),
                'selector' => '{{WRAPPER}} .magicblog-slide-excerpt',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_typography',
                'label' => esc_html__('Meta', 'magicblog'),
                'selector' => '{{WRAPPER}} .magicblog-slide-meta',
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
            $this->render_slider($query, $settings);
        } else {
            echo '<p>' . esc_html__('No posts found.', 'magicblog') . '</p>';
        }

        wp_reset_postdata();
    }

    private function render_slider($query, $settings) {
        $slider_id = 'magicblog-slider-' . $this->get_id();
        
        // Prepare slider configuration
        $slider_config = [
            'slidesPerView' => (int) $settings['slides_to_show'],
            'slidesPerGroup' => (int) $settings['slides_to_scroll'],
            'spaceBetween' => (int) $settings['slide_spacing']['size'],
            'loop' => $settings['infinite_loop'] === 'yes',
            'autoplay' => $settings['autoplay'] === 'yes' ? [
                'delay' => (int) $settings['autoplay_speed'],
                'pauseOnMouseEnter' => $settings['pause_on_hover'] === 'yes',
                'disableOnInteraction' => false,
            ] : false,
            'navigation' => $settings['show_arrows'] === 'yes' ? [
                'nextEl' => '#' . $slider_id . ' .swiper-button-next',
                'prevEl' => '#' . $slider_id . ' .swiper-button-prev',
            ] : false,
            'pagination' => $settings['show_dots'] === 'yes' ? [
                'el' => '#' . $slider_id . ' .swiper-pagination',
                'clickable' => true,
            ] : false,
            'breakpoints' => [
                320 => ['slidesPerView' => 1],
                768 => ['slidesPerView' => min(2, (int) $settings['slides_to_show'])],
                1024 => ['slidesPerView' => (int) $settings['slides_to_show']],
            ],
        ];

        echo '<div id="' . esc_attr($slider_id) . '" class="magicblog-post-slider swiper-container" data-config="' . esc_attr(json_encode($slider_config)) . '">';
        echo '<div class="swiper-wrapper">';
        
        while ($query->have_posts()) {
            $query->the_post();
            $this->render_slide_item($settings);
        }
        
        echo '</div>'; // .swiper-wrapper
        
        // Navigation
        if ($settings['show_arrows'] === 'yes') {
            echo '<div class="swiper-button-next"></div>';
            echo '<div class="swiper-button-prev"></div>';
        }
        
        // Pagination
        if ($settings['show_dots'] === 'yes') {
            echo '<div class="swiper-pagination"></div>';
        }
        
        echo '</div>'; // .swiper-container
    }

    private function render_slide_item($settings) {
        $post_id = get_the_ID();
        
        echo '<div class="swiper-slide">';
        echo '<article class="magicblog-slide-item" data-post-id="' . esc_attr($post_id) . '">';
        
        // Featured Image
        if ($settings['show_image'] === 'yes' && has_post_thumbnail()) {
            echo '<div class="magicblog-slide-image">';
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
        
        echo '<div class="magicblog-slide-content">';
        
        // Title
        if ($settings['show_title'] === 'yes') {
            echo '<h3 class="magicblog-slide-title">';
            echo '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
            echo '</h3>';
        }
        
        // Meta
        if ($settings['show_meta'] === 'yes') {
            echo '<div class="magicblog-slide-meta">';
            echo '<span class="magicblog-post-date">' . esc_html(get_the_date()) . '</span>';
            echo '<span class="magicblog-post-author">' . esc_html__('by', 'magicblog') . ' ' . esc_html(get_the_author()) . '</span>';
            echo '</div>';
        }
        
        // Excerpt
        if ($settings['show_excerpt'] === 'yes') {
            echo '<div class="magicblog-slide-excerpt">';
            echo wp_kses_post($this->get_excerpt($settings['excerpt_length']));
            echo '</div>';
        }
        
        // Engagement Stats
        if ($settings['show_engagement'] === 'yes') {
            $this->render_engagement_stats($post_id);
        }
        
        // Read More
        if ($settings['show_read_more'] === 'yes') {
            echo '<div class="magicblog-slide-footer">';
            echo '<a href="' . esc_url(get_permalink()) . '" class="magicblog-read-more">';
            echo esc_html($settings['read_more_text']);
            echo '</a>';
            echo '</div>';
        }
        
        echo '</div>'; // .magicblog-slide-content
        echo '</article>';
        echo '</div>'; // .swiper-slide
    }

    private function render_engagement_stats($post_id) {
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

    private function get_excerpt($length = 15) {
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