<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles Template Hierarchy and Fallback Loading
 * Allows theme developers to override by creating single-city_service.php in theme root.
 */
class WPCSE_Template_Loader {

    public function __construct() {
        add_filter('template_include', array($this, 'load_single_template'));
    }

    /**
     * Intercept template_include to load plugin's high-speed template if not present in theme
     */
    public function load_single_template($template) {
        if (is_singular('city_service')) {
            // Check if active theme has single-city_service.php
            $theme_template = locate_template(array('single-city_service.php', 'templates/single-city_service.php'));

            if (!empty($theme_template)) {
                return $theme_template;
            }

            // Fallback to plugin's built-in optimized template
            $plugin_template = WPCSE_PATH . 'templates/single-city-service.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        return $template;
    }
}

new WPCSE_Template_Loader();
