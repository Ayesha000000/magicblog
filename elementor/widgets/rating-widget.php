<?php
namespace Magic_Blog\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

/**
 * Rating Widget
 * 
 * Interactive star rating system with AJAX functionality
 */
class Rating_Widget extends Widget_Base {

    public function get_name() {
        return 'magicblog-rating';
    }

    public function get_title() {
        return esc_html__('Star Rating', 'magicblog');
    }

    public function get_icon() {
        return 'eicon-rating';
    }

    public function get_categories() {
        return ['magicblog'];
    }

    public function get_keywords() {
        return ['rating', 'star', 'review', 'feedback', 'magicblog'];
    }

    protected function _register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Rating Settings', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'rating_source',
            [
                'label' => esc_html__('Rating Source', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'current_post',
                'options' => [
                    'current_post' => esc_html__('Current Post', 'magicblog'),
                    'custom_post' => esc_html__('Custom Post', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'custom_post_id',
            [
                'label' => esc_html__('Post ID', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'condition' => [
                    'rating_source' => 'custom_post',
                ],
            ]
        );

        $this->add_control(
            'rating_scale',
            [
                'label' => esc_html__('Rating Scale', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => '5',
                'options' => [
                    '3' => esc_html__('3 Stars', 'magicblog'),
                    '5' => esc_html__('5 Stars', 'magicblog'),
                    '10' => esc_html__('10 Stars', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'show_average',
            [
                'label' => esc_html__('Show Average Rating', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_count',
            [
                'label' => esc_html__('Show Rating Count', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'allow_guest_rating',
            [
                'label' => esc_html__('Allow Guest Rating', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'description' => esc_html__('Allow non-logged-in users to rate', 'magicblog'),
            ]
        );

        $this->add_control(
            'rating_title',
            [
                'label' => esc_html__('Rating Title', 'magicblog'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Rate this post:', 'magicblog'),
                'placeholder' => esc_html__('Enter rating title', 'magicblog'),
            ]
        );

        $this->add_control(
            'thank_you_message',
            [
                'label' => esc_html__('Thank You Message', 'magicblog'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Thank you for your rating!', 'magicblog'),
            ]
        );

        $this->end_controls_section();

        // Display Options
        $this->start_controls_section(
            'display_section',
            [
                'label' => esc_html__('Display Options', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => esc_html__('Alignment', 'magicblog'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'magicblog'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'magicblog'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'magicblog'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-rating-widget' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'star_size',
            [
                'label' => esc_html__('Star Size', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-star' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'star_spacing',
            [
                'label' => esc_html__('Star Spacing', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-star' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .magicblog-star:last-child' => 'margin-right: 0;',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Style', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'star_color',
            [
                'label' => esc_html__('Star Color (Empty)', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ddd',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-star' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'star_active_color',
            [
                'label' => esc_html__('Star Color (Filled)', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffc107',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-star.active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .magicblog-star.hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'star_hover_color',
            [
                'label' => esc_html__('Star Hover Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffeb3b',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-star:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Title Style
        $this->start_controls_section(
            'title_style_section',
            [
                'label' => esc_html__('Title Style', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .magicblog-rating-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Title Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-rating-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_spacing',
            [
                'label' => esc_html__('Title Spacing', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-rating-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Statistics Style
        $this->start_controls_section(
            'stats_style_section',
            [
                'label' => esc_html__('Statistics Style', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'stats_typography',
                'selector' => '{{WRAPPER}} .magicblog-rating-stats',
            ]
        );

        $this->add_control(
            'stats_color',
            [
                'label' => esc_html__('Statistics Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#666',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-rating-stats' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'stats_spacing',
            [
                'label' => esc_html__('Statistics Spacing', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-rating-stats' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get post ID
        $post_id = $this->get_target_post_id($settings);
        
        if (!$post_id) {
            echo '<p>' . esc_html__('No post found for rating.', 'magicblog') . '</p>';
            return;
        }

        // Get current rating data
        $rating_data = $this->get_rating_data($post_id);
        
        $widget_id = 'magicblog-rating-' . $this->get_id();
        
        echo '<div class="magicblog-rating-widget" id="' . esc_attr($widget_id) . '" data-post-id="' . esc_attr($post_id) . '">';
        
        // Title
        if (!empty($settings['rating_title'])) {
            echo '<div class="magicblog-rating-title">' . esc_html($settings['rating_title']) . '</div>';
        }
        
        // Current average rating (display only)
        if ($settings['show_average'] === 'yes' && $rating_data['average'] > 0) {
            echo '<div class="magicblog-current-rating">';
            echo $this->render_stars($rating_data['average'], $settings['rating_scale'], true);
            echo '</div>';
        }
        
        // Interactive rating stars
        echo '<div class="magicblog-interactive-rating" data-scale="' . esc_attr($settings['rating_scale']) . '">';
        echo $this->render_interactive_stars($settings['rating_scale']);
        echo '</div>';
        
        // Rating statistics
        if ($settings['show_count'] === 'yes' || $settings['show_average'] === 'yes') {
            echo '<div class="magicblog-rating-stats">';
            
            if ($settings['show_average'] === 'yes' && $rating_data['average'] > 0) {
                echo '<span class="magicblog-average-rating">';
                echo sprintf(
                    esc_html__('Average: %s/%s', 'magicblog'),
                    number_format($rating_data['average'], 1),
                    $settings['rating_scale']
                );
                echo '</span>';
            }
            
            if ($settings['show_count'] === 'yes' && $rating_data['count'] > 0) {
                if ($settings['show_average'] === 'yes' && $rating_data['average'] > 0) {
                    echo ' | ';
                }
                echo '<span class="magicblog-rating-count">';
                echo sprintf(
                    esc_html(_n('%s rating', '%s ratings', $rating_data['count'], 'magicblog')),
                    number_format_i18n($rating_data['count'])
                );
                echo '</span>';
            }
            
            echo '</div>';
        }
        
        // Messages
        echo '<div class="magicblog-rating-messages">';
        echo '<div class="magicblog-rating-success" style="display: none;">' . esc_html($settings['thank_you_message']) . '</div>';
        echo '<div class="magicblog-rating-error" style="display: none;"></div>';
        echo '</div>';
        
        // Hidden fields for AJAX
        echo '<input type="hidden" class="magicblog-allow-guest" value="' . esc_attr($settings['allow_guest_rating']) . '">';
        echo '<input type="hidden" class="magicblog-rating-nonce" value="' . esc_attr(wp_create_nonce('magicblog_nonce')) . '">';
        
        echo '</div>';
    }

    private function get_target_post_id($settings) {
        if ($settings['rating_source'] === 'custom_post' && !empty($settings['custom_post_id'])) {
            return (int) $settings['custom_post_id'];
        }
        
        return get_the_ID();
    }

  private function get_rating_data($post_id) {
    // Use the Database class method instead of raw query
    $stats = \Magic_Blog\Database::get_post_stats($post_id);
    
    if ($stats) {
        return [
            'average' => (float) $stats->average_rating,
            'count' => (int) $stats->rating_count,
        ];
    }
    
    return [
        'average' => 0,
        'count' => 0,
    ];
}

    private function render_stars($rating, $max_rating = 5, $readonly = false) {
        $output = '<div class="magicblog-stars' . ($readonly ? ' readonly' : '') . '">';
        
        for ($i = 1; $i <= $max_rating; $i++) {
            $active_class = $i <= $rating ? ' active' : '';
            $star_class = 'magicblog-star' . $active_class;
            
            if (!$readonly) {
                $output .= '<span class="' . $star_class . '" data-rating="' . $i . '">★</span>';
            } else {
                $output .= '<span class="' . $star_class . '">★</span>';
            }
        }
        
        $output .= '</div>';
        return $output;
    }

    private function render_interactive_stars($max_rating = 5) {
        $output = '<div class="magicblog-stars interactive">';
        
        for ($i = 1; $i <= $max_rating; $i++) {
            $output .= '<span class="magicblog-star" data-rating="' . $i . '">★</span>';
        }
        
        $output .= '</div>';
        return $output;
    }

    // Check if user has already rated this post
    private function user_has_rated($post_id) {
        global $wpdb;
        
        $user_id = get_current_user_id();
        $ip_hash = hash('sha256', $_SERVER['REMOTE_ADDR'] . NONCE_SALT);
        
        if ($user_id) {
            // Check by user ID
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}magicblog_engagement 
                 WHERE post_id = %d AND user_id = %d AND type = 'rating'",
                $post_id,
                $user_id
            ));
        } else {
            // Check by IP hash
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}magicblog_engagement 
                 WHERE post_id = %d AND ip_hash = %s AND type = 'rating'",
                $post_id,
                $ip_hash
            ));
        }
        
        return (bool) $existing;
    }

    protected function content_template() {
        ?>
        <#
        var post_id = settings.rating_source === 'custom_post' && settings.custom_post_id ? settings.custom_post_id : 'current';
        var widget_id = 'magicblog-rating-' + view.getID();
        #>
        
        <div class="magicblog-rating-widget" id="{{ widget_id }}" data-post-id="{{ post_id }}">
            <# if (settings.rating_title) { #>
                <div class="magicblog-rating-title">{{{ settings.rating_title }}}</div>
            <# } #>
            
            <div class="magicblog-interactive-rating" data-scale="{{ settings.rating_scale }}">
                <div class="magicblog-stars interactive">
                    <# for (var i = 1; i <= settings.rating_scale; i++) { #>
                        <span class="magicblog-star" data-rating="{{ i }}">★</span>
                    <# } #>
                </div>
            </div>
            
            <# if (settings.show_count === 'yes' || settings.show_average === 'yes') { #>
                <div class="magicblog-rating-stats">
                    <# if (settings.show_average === 'yes') { #>
                        <span class="magicblog-average-rating">Average: 0/{{ settings.rating_scale }}</span>
                    <# } #>
                    <# if (settings.show_count === 'yes') { #>
                        <# if (settings.show_average === 'yes') { #> | <# } #>
                        <span class="magicblog-rating-count">0 ratings</span>
                    <# } #>
                </div>
            <# } #>
            
            <div class="magicblog-rating-messages">
                <div class="magicblog-rating-success" style="display: none;">{{{ settings.thank_you_message }}}</div>
                <div class="magicblog-rating-error" style="display: none;"></div>
            </div>
        </div>
        <?php
    }
}