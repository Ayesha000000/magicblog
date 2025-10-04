<?php
namespace Magic_Blog\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Views Counter Widget
 * 
 * Display post view statistics with real-time tracking
 */
class Views_Counter_Widget extends Widget_Base {

    public function get_name() {
        return 'magicblog-views-counter';
    }

    public function get_title() {
        return esc_html__('Views Counter', 'magicblog');
    }

    public function get_icon() {
        return 'eicon-counter';
    }

    public function get_categories() {
        return ['magicblog'];
    }

    public function get_keywords() {
        return ['views', 'counter', 'statistics', 'analytics', 'magicblog'];
    }

    protected function _register_controls() {
        
        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Counter Settings', 'magicblog'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'counter_source',
            [
                'label' => esc_html__('Counter Source', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'current_post',
                'options' => [
                    'current_post' => esc_html__('Current Post', 'magicblog'),
                    'custom_post' => esc_html__('Custom Post', 'magicblog'),
                    'total_site' => esc_html__('Total Site Views', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'custom_post_id',
            [
                'label' => esc_html__('Post ID', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'condition' => [
                    'counter_source' => 'custom_post',
                ],
            ]
        );

        $this->add_control(
            'display_format',
            [
                'label' => esc_html__('Display Format', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_number_text',
                'options' => [
                    'number_only' => esc_html__('Number Only', 'magicblog'),
                    'icon_number' => esc_html__('Icon + Number', 'magicblog'),
                    'number_text' => esc_html__('Number + Text', 'magicblog'),
                    'icon_number_text' => esc_html__('Icon + Number + Text', 'magicblog'),
                    'text_number' => esc_html__('Text + Number', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'counter_text',
            [
                'label' => esc_html__('Counter Text', 'magicblog'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Views', 'magicblog'),
                'condition' => [
                    'display_format' => ['number_text', 'icon_number_text', 'text_number'],
                ],
            ]
        );

        $this->add_control(
            'counter_icon',
            [
                'label' => esc_html__('Icon', 'magicblog'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-eye',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'display_format' => ['icon_number', 'icon_number_text'],
                ],
            ]
        );

        $this->add_control(
            'number_format',
            [
                'label' => esc_html__('Number Format', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'comma',
                'options' => [
                    'raw' => esc_html__('Raw (1234)', 'magicblog'),
                    'comma' => esc_html__('Comma (1,234)', 'magicblog'),
                    'short' => esc_html__('Short (1.2K)', 'magicblog'),
                ],
            ]
        );

        $this->add_control(
            'auto_track',
            [
                'label' => esc_html__('Auto Track Views', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'description' => esc_html__('Automatically count this page view when widget is displayed', 'magicblog'),
            ]
        );

        $this->add_control(
            'real_time_update',
            [
                'label' => esc_html__('Real-time Updates', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'no',
                'description' => esc_html__('Update counter in real-time (requires additional server resources)', 'magicblog'),
            ]
        );

        $this->add_control(
            'update_interval',
            [
                'label' => esc_html__('Update Interval (seconds)', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 30,
                'min' => 10,
                'max' => 300,
                'condition' => [
                    'real_time_update' => 'yes',
                ],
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
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-views-counter' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'layout',
            [
                'label' => esc_html__('Layout', 'magicblog'),
                'type' => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__('Horizontal', 'magicblog'),
                    'vertical' => esc_html__('Vertical', 'magicblog'),
                ],
                'condition' => [
                    'display_format' => ['icon_number_text', 'text_number'],
                ],
            ]
        );

        $this->add_control(
            'show_animated_counter',
            [
                'label' => esc_html__('Animated Counter', 'magicblog'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'description' => esc_html__('Animate number counting on page load', 'magicblog'),
            ]
        );

        $this->add_control(
            'animation_duration',
            [
                'label' => esc_html__('Animation Duration (ms)', 'magicblog'),
                'type' => Controls_Manager::NUMBER,
                'default' => 2000,
                'min' => 500,
                'max' => 5000,
                'condition' => [
                    'show_animated_counter' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Controls
        $this->register_style_controls();
    }

    private function register_style_controls() {
        
        // Container Style
        $this->start_controls_section(
            'container_style',
            [
                'label' => esc_html__('Container', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'container_background',
            [
                'label' => esc_html__('Background Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .magicblog-views-counter' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'container_border',
                'selector' => '{{WRAPPER}} .magicblog-views-counter',
            ]
        );

        $this->add_control(
            'container_border_radius',
            [
                'label' => esc_html__('Border Radius', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-views-counter' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'container_box_shadow',
                'selector' => '{{WRAPPER}} .magicblog-views-counter',
            ]
        );

        $this->add_control(
            'container_padding',
            [
                'label' => esc_html__('Padding', 'magicblog'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-views-counter' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Icon Style
        $this->start_controls_section(
            'icon_style',
            [
                'label' => esc_html__('Icon', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'display_format' => ['icon_number', 'icon_number_text'],
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'magicblog'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_spacing',
            [
                'label' => esc_html__('Spacing', 'magicblog'),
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
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.magicblog-layout-vertical .magicblog-counter-icon' => 'margin-right: 0; margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Number Style
        $this->start_controls_section(
            'number_style',
            [
                'label' => esc_html__('Number', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'selector' => '{{WRAPPER}} .magicblog-counter-number',
            ]
        );

        $this->add_control(
            'number_color',
            [
                'label' => esc_html__('Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#333',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'number_spacing',
            [
                'label' => esc_html__('Spacing', 'magicblog'),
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
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-number' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}}.magicblog-layout-vertical .magicblog-counter-number' => 'margin-right: 0; margin-bottom: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .magicblog-format-text-number .magicblog-counter-number' => 'margin-right: 0; margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'display_format!' => 'number_only',
                ],
            ]
        );

        $this->end_controls_section();

        // Text Style
        $this->start_controls_section(
            'text_style',
            [
                'label' => esc_html__('Text', 'magicblog'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'display_format' => ['number_text', 'icon_number_text', 'text_number'],
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .magicblog-counter-text',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Color', 'magicblog'),
                'type' => Controls_Manager::COLOR,
                'default' => '#666',
                'selectors' => [
                    '{{WRAPPER}} .magicblog-counter-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get post ID for counter
        $post_id = $this->get_target_post_id($settings);
        
        // Get view count
        $view_count = $this->get_view_count($post_id, $settings['counter_source']);
        
        // Format the number
        $formatted_count = $this->format_number($view_count, $settings['number_format']);
        
        $layout_class = 'magicblog-layout-' . $settings['layout'];
        $format_class = 'magicblog-format-' . str_replace('_', '-', $settings['display_format']);
        
        $widget_id = 'magicblog-counter-' . $this->get_id();

        echo '<div class="magicblog-views-counter ' . esc_attr($layout_class) . ' ' . esc_attr($format_class) . '" id="' . esc_attr($widget_id) . '">';
        
        // Auto track view if enabled
        if ($settings['auto_track'] === 'yes' && $post_id) {
            echo '<script>
                document.addEventListener("DOMContentLoaded", function() {
                    if (typeof magicblogTrackView === "function") {
                        magicblogTrackView(' . intval($post_id) . ');
                    }
                });
            </script>';
        }
        
        // Render counter based on format
        $this->render_counter_content($settings, $view_count, $formatted_count, $post_id);
        
        echo '</div>';
        
        // Real-time update script
        if ($settings['real_time_update'] === 'yes' && $post_id) {
            $this->render_realtime_script($widget_id, $post_id, $settings);
        }
        
        // Animation script
        if ($settings['show_animated_counter'] === 'yes') {
            $this->render_animation_script($widget_id, $view_count, $settings);
        }
    }

    private function render_counter_content($settings, $view_count, $formatted_count, $post_id) {
        switch ($settings['display_format']) {
            case 'number_only':
                echo '<span class="magicblog-counter-number" data-count="' . esc_attr($view_count) . '">' . esc_html($formatted_count) . '</span>';
                break;
                
            case 'icon_number':
                echo '<span class="magicblog-counter-icon">';
                \Elementor\Icons_Manager::render_icon($settings['counter_icon'], ['aria-hidden' => 'true']);
                echo '</span>';
                echo '<span class="magicblog-counter-number" data-count="' . esc_attr($view_count) . '">' . esc_html($formatted_count) . '</span>';
                break;
                
            case 'number_text':
                echo '<span class="magicblog-counter-number" data-count="' . esc_attr($view_count) . '">' . esc_html($formatted_count) . '</span>';
                echo '<span class="magicblog-counter-text">' . esc_html($settings['counter_text']) . '</span>';
                break;
                
            case 'icon_number_text':
                echo '<span class="magicblog-counter-icon">';
                \Elementor\Icons_Manager::render_icon($settings['counter_icon'], ['aria-hidden' => 'true']);
                echo '</span>';
                echo '<span class="magicblog-counter-number" data-count="' . esc_attr($view_count) . '">' . esc_html($formatted_count) . '</span>';
                echo '<span class="magicblog-counter-text">' . esc_html($settings['counter_text']) . '</span>';
                break;
                
            case 'text_number':
                echo '<span class="magicblog-counter-text">' . esc_html($settings['counter_text']) . '</span>';
                echo '<span class="magicblog-counter-number" data-count="' . esc_attr($view_count) . '">' . esc_html($formatted_count) . '</span>';
                break;
        }
    }

    private function render_realtime_script($widget_id, $post_id, $settings) {
        $interval = max(10, intval($settings['update_interval'])) * 1000; // Convert to milliseconds
        
        echo '<script>
        (function() {
            var widgetElement = document.getElementById("' . esc_js($widget_id) . '");
            var numberElement = widgetElement.querySelector(".magicblog-counter-number");
            
            function updateCounter() {
                if (typeof jQuery !== "undefined" && typeof magicblogAjax !== "undefined") {
                    jQuery.ajax({
                        url: magicblogAjax.ajaxurl,
                        type: "POST",
                        data: {
                            action: "magicblog_get_stats",
                            post_id: ' . intval($post_id) . ',
                            nonce: magicblogAjax.nonce
                        },
                        success: function(response) {
                            if (response.success && response.data.views) {
                                var newCount = parseInt(response.data.views);
                                var formattedCount = formatNumber(newCount, "' . esc_js($settings['number_format']) . '");
                                numberElement.textContent = formattedCount;
                                numberElement.setAttribute("data-count", newCount);
                            }
                        }
                    });
                }
            }
            
            function formatNumber(num, format) {
                switch(format) {
                    case "comma":
                        return num.toLocaleString();
                    case "short":
                        if (num >= 1000000) return (num/1000000).toFixed(1) + "M";
                        if (num >= 1000) return (num/1000).toFixed(1) + "K";
                        return num.toString();
                    default:
                        return num.toString();
                }
            }
            
            // Update every interval
            setInterval(updateCounter, ' . intval($interval) . ');
        })();
        </script>';
    }

    private function render_animation_script($widget_id, $view_count, $settings) {
        $duration = max(500, intval($settings['animation_duration']));
        
        echo '<script>
        (function() {
            var widgetElement = document.getElementById("' . esc_js($widget_id) . '");
            var numberElement = widgetElement.querySelector(".magicblog-counter-number");
            var finalCount = ' . intval($view_count) . ';
            var duration = ' . intval($duration) . ';
            
            function animateCounter() {
                var startTime = null;
                var startCount = 0;
                
                function updateNumber(timestamp) {
                    if (!startTime) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    
                    // Easing function (ease-out)
                    var easedProgress = 1 - Math.pow(1 - progress, 3);
                    var currentCount = Math.floor(startCount + (finalCount - startCount) * easedProgress);
                    
                    var formattedCount = formatNumber(currentCount, "' . esc_js($settings['number_format']) . '");
                    numberElement.textContent = formattedCount;
                    
                    if (progress < 1) {
                        requestAnimationFrame(updateNumber);
                    } else {
                        // Ensure final count is exact
                        var finalFormatted = formatNumber(finalCount, "' . esc_js($settings['number_format']) . '");
                        numberElement.textContent = finalFormatted;
                    }
                }
                
                function formatNumber(num, format) {
                    switch(format) {
                        case "comma":
                            return num.toLocaleString();
                        case "short":
                            if (num >= 1000000) return (num/1000000).toFixed(1) + "M";
                            if (num >= 1000) return (num/1000).toFixed(1) + "K";
                            return num.toString();
                        default:
                            return num.toString();
                    }
                }
                
                // Start animation when element comes into view
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            requestAnimationFrame(updateNumber);
                            observer.unobserve(entry.target);
                        }
                    });
                });
                
                observer.observe(widgetElement);
            }
            
            // Start animation when DOM is ready
            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", animateCounter);
            } else {
                animateCounter();
            }
        })();
        </script>';
    }

    private function get_target_post_id($settings) {
        switch ($settings['counter_source']) {
            case 'custom_post':
                return !empty($settings['custom_post_id']) ? (int) $settings['custom_post_id'] : null;
                
            case 'current_post':
                return get_the_ID();
                
            case 'total_site':
                return null; // Will be handled differently in get_view_count
                
            default:
                return get_the_ID();
        }
    }

    private function get_view_count($post_id, $source) {
        global $wpdb;
        
        if ($source === 'total_site') {
            // Get total views across all posts
            $total_views = $wpdb->get_var(
                "SELECT SUM(total_views) FROM {$wpdb->prefix}magicblog_stats"
            );
            return $total_views ? (int) $total_views : 0;
        }
        
        if (!$post_id) {
            return 0;
        }
        
        // Get views for specific post
        $views = $wpdb->get_var($wpdb->prepare(
            "SELECT total_views FROM {$wpdb->prefix}magicblog_stats WHERE post_id = %d",
            $post_id
        ));
        
        return $views ? (int) $views : 0;
    }

    private function format_number($number, $format) {
        switch ($format) {
            case 'raw':
                return (string) $number;
                
            case 'comma':
                return number_format_i18n($number);
                
            case 'short':
                if ($number >= 1000000) {
                    return number_format_i18n($number / 1000000, 1) . 'M';
                } elseif ($number >= 1000) {
                    return number_format_i18n($number / 1000, 1) . 'K';
                }
                return (string) $number;
                
            default:
                return (string) $number;
        }
    }

    protected function content_template() {
        ?>
        <#
        var post_id = settings.counter_source === 'custom_post' && settings.custom_post_id ? settings.custom_post_id : 'current';
        var layout_class = 'magicblog-layout-' + settings.layout;
        var format_class = 'magicblog-format-' + settings.display_format.replace(/_/g, '-');
        var widget_id = 'magicblog-counter-' + view.getID();
        var demo_count = 1234; // Demo count for preview
        var formatted_demo = settings.number_format === 'short' ? '1.2K' : (settings.number_format === 'comma' ? '1,234' : '1234');
        #>
        
        <div class="magicblog-views-counter {{ layout_class }} {{ format_class }}" id="{{ widget_id }}">
            <# if (settings.display_format === 'number_only') { #>
                <span class="magicblog-counter-number" data-count="{{ demo_count }}">{{ formatted_demo }}</span>
                
            <# } else if (settings.display_format === 'icon_number') { #>
                <span class="magicblog-counter-icon">
                    <# if (settings.counter_icon.value) { #>
                        <i class="{{ settings.counter_icon.value }}"></i>
                    <# } #>
                </span>
                <span class="magicblog-counter-number" data-count="{{ demo_count }}">{{ formatted_demo }}</span>
                
            <# } else if (settings.display_format === 'number_text') { #>
                <span class="magicblog-counter-number" data-count="{{ demo_count }}">{{ formatted_demo }}</span>
                <span class="magicblog-counter-text">{{ settings.counter_text }}</span>
                
            <# } else if (settings.display_format === 'icon_number_text') { #>
                <span class="magicblog-counter-icon">
                    <# if (settings.counter_icon.value) { #>
                        <i class="{{ settings.counter_icon.value }}"></i>
                    <# } #>
                </span>
                <span class="magicblog-counter-number" data-count="{{ demo_count }}">{{ formatted_demo }}</span>
                <span class="magicblog-counter-text">{{ settings.counter_text }}</span>
                
            <# } else if (settings.display_format === 'text_number') { #>
                <span class="magicblog-counter-text">{{ settings.counter_text }}</span>
                <span class="magicblog-counter-number" data-count="{{ demo_count }}">{{ formatted_demo }}</span>
            <# } #>
        </div>
        <?php
    }
}