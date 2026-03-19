<?php
/**
 * Plugin Name: WooCommerce Dependency Checker
 * Description: Activates only if WooCommerce is installed and active.
 * Version: 1.0
 * Author: Pratik Soni
 * Requires Plugins: woocommerce
 */

 if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Function to check if WooCommerce is active
function check_woocommerce_active() {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', 'woocommerce_missing_notice');
        deactivate_plugins(plugin_basename(__FILE__));
    }
}

// Function to show admin notice if WooCommerce is not active
function woocommerce_missing_notice() {
    echo '<div class="error"><p><strong>WooCommerce Dependency Checker:</strong> This plugin requires WooCommerce to be installed and active.</p></div>';
}

// Register activation hook
register_activation_hook(__FILE__, 'check_woocommerce_active');

// Widget for latest products
class Latest_Products_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'latest_products_widget',
            __('Latest Products', 'text_domain'),
            array('description' => __('Displays the latest WooCommerce products.', 'text_domain'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        echo do_shortcode('[latest_products count="' . ($instance['count'] ?? 4) . '"]');
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Latest Products', 'text_domain');
        $count = !empty($instance['count']) ? $instance['count'] : 4;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">Title:</label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('count')); ?>">Number of Products:</label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('count')); ?>" name="<?php echo esc_attr($this->get_field_name('count')); ?>" type="number" value="<?php echo esc_attr($count); ?>">
        </p>
        <?php
    }
}
add_action('widgets_init', function() {
    register_widget('Latest_Products_Widget');
});

// Shortcode for latest products
function latest_products_shortcode($atts) {
    $atts = shortcode_atts(array('count' => 4), $atts, 'latest_products');
    $query = new WP_Query(array(
        'post_type' => 'product',
        'posts_per_page' => intval($atts['count'])
    ));
    ob_start();
    if ($query->have_posts()) {
        echo '<ul class="latest-products">';
        while ($query->have_posts()) {
            $query->the_post();
            global $product;
            echo '<li class="product">';
            echo '<a href="' . get_permalink() . '">' . get_the_post_thumbnail(get_the_ID(), 'thumbnail') . '</a>';
            echo '<a href="' . get_permalink() . '"><h2>' . get_the_title() . '</h2></a>';
            echo '<p>SKU: ' . $product->get_sku() . '</p>';
            echo '<p>Stock: ' . ($product->is_in_stock() ? $product->get_stock_quantity() . ' Available' : 'Out of stock') . '</p>';
            if ($product->is_on_sale()) {
                echo '<p><del>' . wc_price($product->get_regular_price()) . '</del> <strong>' . wc_price($product->get_sale_price()) . '</strong></p>';
            } else {
                echo '<p>' . wc_price($product->get_regular_price()) . '</p>';
            }
            if ($product->is_type('variable')) {
                echo '<a href="' . esc_url(get_permalink()) . '" class="button">' . esc_html__('More Options Available', 'text_domain') . '</a>';
            } else {
                echo '<a href="' . esc_url($product->add_to_cart_url()) . '" class="button">' . esc_html__('Add to Cart', 'text_domain') . '</a>';
            }
            echo '</li>';
        }
        echo '</ul>';
    }
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('latest_products', 'latest_products_shortcode');

// Enqueue assets function
function plugin_enqueue_assets() {
    wp_enqueue_style('plugin-styles', plugin_dir_url(__FILE__) . 'assets/css/style.min.css', array(), '1.0.0');
    wp_enqueue_script('plugin-scripts', plugin_dir_url(__FILE__) . 'assets/js/scripts.min.js', array('jquery'), '1.0.0', true);
}

add_action('wp_enqueue_scripts', 'plugin_enqueue_assets');