<?php
/**
 * Plugin Name: Pizza Konfigurátor SK
 * Plugin URI: https://github.com/strave50/pizza-configurator-sk
 * Description: WordPress plugin pre pizza konfigurátor v slovenčine s WooCommerce integráciou
 * Version: 1.0.0
 * Author: strave50
 * Text Domain: pizza-configurator-sk
 * Domain Path: /languages
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('PIZZA_CONF_VERSION', '1.0.0');
define('PIZZA_CONF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PIZZA_CONF_PLUGIN_URL', plugin_dir_url(__FILE__));

// Main plugin class
class PizzaConfiguratorSK {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('plugins_loaded', array($this, 'init'));
    }
    
    public function init() {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            add_action('admin_notices', array($this, 'woocommerce_missing_notice'));
            return;
        }
        
        // Load translations
        load_plugin_textdomain('pizza-configurator-sk', false, dirname(plugin_basename(__FILE__)) . '/languages');
        
        // Initialize plugin components
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // Admin hooks
        if (is_admin()) {
            add_action('admin_menu', array($this, 'add_admin_menu'));
            add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        }
        
        // Frontend hooks
        add_action('wp_enqueue_scripts', array($this, 'frontend_enqueue_scripts'));
        add_shortcode('pizza_configurator', array($this, 'render_configurator'));
    }
    
    public function admin_enqueue_scripts() {
        wp_enqueue_style('pizza-configurator-admin', PIZZA_CONF_PLUGIN_URL . 'assets/css/admin.css', array(), PIZZA_CONF_VERSION);
        wp_enqueue_script('pizza-configurator-admin', PIZZA_CONF_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), PIZZA_CONF_VERSION, true);
    }
    
    public function frontend_enqueue_scripts() {
        wp_enqueue_style('pizza-configurator-frontend', PIZZA_CONF_PLUGIN_URL . 'assets/css/frontend.css', array(), PIZZA_CONF_VERSION);
        wp_enqueue_script('pizza-configurator-frontend', PIZZA_CONF_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), PIZZA_CONF_VERSION, true);
        
        wp_localize_script('pizza-configurator-frontend', 'pizzaConfigurator', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('pizza_configurator_nonce')
        ));
    }
    
    public function woocommerce_missing_notice() {
        ?>
        <div class="notice notice-error">
            <p><?php _e('Pizza Konfigurátor SK vyžaduje nainštalovaný a aktívny plugin WooCommerce.', 'pizza-configurator-sk'); ?></p>
        </div>
        <?php
    }
    
    public function render_configurator($atts) {
        ob_start();
        include PIZZA_CONF_PLUGIN_DIR . 'templates/configurator.php';
        return ob_get_clean();
    }
}

// Initialize plugin
function pizza_configurator_sk() {
    return PizzaConfiguratorSK::get_instance();
}

// Start the plugin
pizza_configurator_sk();
