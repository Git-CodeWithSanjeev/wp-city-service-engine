<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles Custom Post Type and Taxonomy Registration
 */
class WPCSE_CPT {

    public function __construct() {
        add_action('init', array(__CLASS__, 'register_post_type'));
        add_action('init', array(__CLASS__, 'register_taxonomies'));
    }

    /**
     * Register City Service Custom Post Type
     */
    public static function register_post_type() {
        $labels = array(
            'name'                  => _x('City Services', 'Post type general name', 'wp-city-service'),
            'singular_name'         => _x('City Service', 'Post type singular name', 'wp-city-service'),
            'menu_name'             => _x('City Services', 'Admin Menu text', 'wp-city-service'),
            'name_admin_bar'        => _x('City Service', 'Add New on Toolbar', 'wp-city-service'),
            'add_new'               => __('Add New Page', 'wp-city-service'),
            'add_new_item'          => __('Add New City Service Page', 'wp-city-service'),
            'new_item'              => __('New City Service', 'wp-city-service'),
            'edit_item'             => __('Edit City Service Page', 'wp-city-service'),
            'view_item'             => __('View City Service Page', 'wp-city-service'),
            'all_items'             => __('All City Services', 'wp-city-service'),
            'search_items'          => __('Search City Services', 'wp-city-service'),
            'parent_item_colon'     => __('Parent City Services:', 'wp-city-service'),
            'not_found'             => __('No city services found.', 'wp-city-service'),
            'not_found_in_trash'    => __('No city services found in Trash.', 'wp-city-service')
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'service-area', 'with_front' => false),
            'capability_type'    => 'post',
            'has_archive'        => 'service-areas',
            'hierarchical'       => false,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-location-alt',
            'show_in_rest'       => true, // Enables Gutenberg & WP REST API
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields')
        );

        register_post_type('city_service', $args);
    }

    /**
     * Register Service Category Taxonomy
     */
    public static function register_taxonomies() {
        $labels = array(
            'name'              => _x('Service Categories', 'taxonomy general name', 'wp-city-service'),
            'singular_name'     => _x('Service Category', 'taxonomy singular name', 'wp-city-service'),
            'search_items'      => __('Search Categories', 'wp-city-service'),
            'all_items'         => __('All Categories', 'wp-city-service'),
            'parent_item'       => __('Parent Category', 'wp-city-service'),
            'parent_item_colon' => __('Parent Category:', 'wp-city-service'),
            'edit_item'         => __('Edit Category', 'wp-city-service'),
            'update_item'       => __('Update Category', 'wp-city-service'),
            'add_new_item'      => __('Add New Service Category', 'wp-city-service'),
            'new_item_name'     => __('New Service Category Name', 'wp-city-service'),
            'menu_name'         => __('Categories', 'wp-city-service'),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
            'rewrite'           => array('slug' => 'service-category'),
        );

        register_taxonomy('service_category', array('city_service'), $args);
    }
}

new WPCSE_CPT();
