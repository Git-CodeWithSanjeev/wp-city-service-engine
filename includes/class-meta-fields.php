<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles Meta Fields Registration and Sanitization
 * Provides native custom meta box fallback (works seamlessly with or without ACF).
 */
class WPCSE_Meta_Fields {

    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_city_service', array($this, 'save_meta_fields'), 10, 2);
    }

    /**
     * Add Meta Box to City Service CPT
     */
    public function add_meta_boxes() {
        add_meta_box(
            'wpcse_geo_seo_meta',
            __('City Service & Schema Configuration', 'wp-city-service'),
            array($this, 'render_meta_box'),
            'city_service',
            'normal',
            'high'
        );
    }

    /**
     * Render the admin meta box fields
     */
    public function render_meta_box($post) {
        wp_nonce_field('wpcse_save_meta_action', 'wpcse_meta_nonce');

        $city_name     = get_post_meta($post->ID, '_wpcse_city_name', true);
        $region        = get_post_meta($post->ID, '_wpcse_region', true);
        $street        = get_post_meta($post->ID, '_wpcse_street_address', true);
        $postal_code   = get_post_meta($post->ID, '_wpcse_postal_code', true);
        $latitude      = get_post_meta($post->ID, '_wpcse_latitude', true);
        $longitude     = get_post_meta($post->ID, '_wpcse_longitude', true);
        $phone         = get_post_meta($post->ID, '_wpcse_phone', true);
        $price_range   = get_post_meta($post->ID, '_wpcse_price_range', true);
        $opening_hours = get_post_meta($post->ID, '_wpcse_opening_hours', true);
        $faq_data      = get_post_meta($post->ID, '_wpcse_faq_json', true);
        ?>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
            <div>
                <label for="wpcse_city_name"><strong><?php _e('Target City Name:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_city_name" name="wpcse_city_name" value="<?php echo esc_attr($city_name); ?>" class="widefat" placeholder="e.g. Dubai, Abu Dhabi, Sharjah">
            </div>
            <div>
                <label for="wpcse_region"><strong><?php _e('State / Region / Emirate:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_region" name="wpcse_region" value="<?php echo esc_attr($region); ?>" class="widefat" placeholder="e.g. Dubai">
            </div>
            <div>
                <label for="wpcse_street_address"><strong><?php _e('Local Street Address / Area:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_street_address" name="wpcse_street_address" value="<?php echo esc_attr($street); ?>" class="widefat" placeholder="e.g. Business Bay, Tower A">
            </div>
            <div>
                <label for="wpcse_phone"><strong><?php _e('Local Contact Phone:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_phone" name="wpcse_phone" value="<?php echo esc_attr($phone); ?>" class="widefat" placeholder="e.g. +971 4 123 4567">
            </div>
            <div>
                <label for="wpcse_latitude"><strong><?php _e('Geo Latitude:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_latitude" name="wpcse_latitude" value="<?php echo esc_attr($latitude); ?>" class="widefat" placeholder="e.g. 25.1852">
            </div>
            <div>
                <label for="wpcse_longitude"><strong><?php _e('Geo Longitude:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_longitude" name="wpcse_longitude" value="<?php echo esc_attr($longitude); ?>" class="widefat" placeholder="e.g. 55.2758">
            </div>
            <div>
                <label for="wpcse_price_range"><strong><?php _e('Pricing Range / Starting From:', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_price_range" name="wpcse_price_range" value="<?php echo esc_attr($price_range); ?>" class="widefat" placeholder="e.g. AED 500 - AED 2500">
            </div>
            <div>
                <label for="wpcse_opening_hours"><strong><?php _e('Operating Hours (Schema format):', 'wp-city-service'); ?></strong></label><br>
                <input type="text" id="wpcse_opening_hours" name="wpcse_opening_hours" value="<?php echo esc_attr($opening_hours ? $opening_hours : 'Mo-Sa 08:00-20:00'); ?>" class="widefat">
            </div>
        </div>

        <div style="margin-top: 15px;">
            <label for="wpcse_faq_json"><strong><?php _e('City-Specific FAQs (JSON array of {q: "", a: ""}):', 'wp-city-service'); ?></strong></label><br>
            <textarea id="wpcse_faq_json" name="wpcse_faq_json" rows="4" class="widefat" placeholder='[{"q": "Do you provide emergency CCTV repair in Business Bay?", "a": "Yes, our technicians arrive within 60 minutes across Business Bay."}]'><?php echo esc_textarea($faq_data); ?></textarea>
            <p class="description"><?php _e('Generates Schema.org/FAQPage rich snippets in Google search results automatically.', 'wp-city-service'); ?></p>
        </div>
        <?php
    }

    /**
     * Save and sanitize meta field data
     */
    public function save_meta_fields($post_id, $post) {
        // Nonce verification
        if (!isset($_POST['wpcse_meta_nonce']) || !wp_verify_nonce($_POST['wpcse_meta_nonce'], 'wpcse_save_meta_action')) {
            return;
        }

        // Autosave check
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Permissions check
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $fields = array(
            'wpcse_city_name'       => 'sanitize_text_field',
            'wpcse_region'          => 'sanitize_text_field',
            'wpcse_street_address'  => 'sanitize_text_field',
            'wpcse_postal_code'     => 'sanitize_text_field',
            'wpcse_latitude'        => 'sanitize_text_field',
            'wpcse_longitude'       => 'sanitize_text_field',
            'wpcse_phone'           => 'sanitize_text_field',
            'wpcse_price_range'     => 'sanitize_text_field',
            'wpcse_opening_hours'   => 'sanitize_text_field',
        );

        foreach ($fields as $field => $sanitizer) {
            if (isset($_POST[$field])) {
                $value = call_user_func($sanitizer, $_POST[$field]);
                update_post_meta($post_id, '_' . $field, $value);
            }
        }

        // Handle FAQ JSON
        if (isset($_POST['wpcse_faq_json'])) {
            $raw_faq = wp_unslash($_POST['wpcse_faq_json']);
            $decoded = json_decode($raw_faq, true);
            if (is_array($decoded)) {
                update_post_meta($post_id, '_wpcse_faq_json', wp_json_encode($decoded));
            } else {
                update_post_meta($post_id, '_wpcse_faq_json', '');
            }
        }

        // Clear transient cache for this post's schema
        delete_transient('wpcse_schema_' . $post_id);
    }
}

new WPCSE_Meta_Fields();
