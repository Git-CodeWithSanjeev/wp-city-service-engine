<?php
/**
 * Plugin Name:       WP City Service Engine & Dynamic Schema
 * Plugin URI:        https://github.com/Git-CodeWithSanjeev/wp-city-service-engine
 * Description:       Scalable engine for 100+ programmatic city service landing pages with dynamic JSON-LD Schema (LocalBusiness, Service, FAQ) and Core Web Vitals optimization.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Git-CodeWithSanjeev
 * License:           GPL v2 or later
 * Text Domain:       wp-city-service
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('WPCSE_VERSION', '1.0.0');
define('WPCSE_PATH', plugin_dir_path(__FILE__));
define('WPCSE_URL', plugin_dir_url(__FILE__));

/**
 * Main Initialization Class
 */
final class WP_City_Service_Engine {

    /**
     * Single instance of the class
     */
    private static $instance = null;

    /**
     * Get class instance
     */
    public static function get_instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Include required core files
     */
    private function load_dependencies() {
        require_once WPCSE_PATH . 'includes/class-cpt.php';
        require_once WPCSE_PATH . 'includes/class-meta-fields.php';
        require_once WPCSE_PATH . 'includes/class-schema-generator.php';
        require_once WPCSE_PATH . 'includes/class-template-loader.php';
        require_once WPCSE_PATH . 'includes/class-performance.php';
    }

    /**
     * Initialize core hooks
     */
    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    /**
     * Enqueue CSS & JS assets on single city service pages
     */
    public function enqueue_frontend_assets() {
        if (is_singular('city_service')) {
            wp_enqueue_style(
                'wpcse-frontend-style',
                WPCSE_URL . 'assets/css/city-service.css',
                array(),
                WPCSE_VERSION
            );

            wp_enqueue_script(
                'wpcse-frontend-script',
                WPCSE_URL . 'assets/js/city-service.js',
                array(),
                WPCSE_VERSION,
                true // Defer to footer for Core Web Vitals
            );
        }
    }

    /**
     * Plugin activation: Flush rewrite rules for CPT
     */
    public function activate() {
        WPCSE_CPT::register_post_type();
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation: Flush rewrite rules
     */
    public function deactivate() {
        flush_rewrite_rules();
    }
}

// Instantiate the plugin
function wpcse_init() {
    return WP_City_Service_Engine::get_instance();
}
add_action('plugins_loaded', 'wpcse_init');
