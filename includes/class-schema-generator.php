<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generates dynamic JSON-LD Schema (LocalBusiness, Service, FAQPage, BreadcrumbList)
 * Hooked directly into wp_head with transient caching for Core Web Vitals.
 */
class WPCSE_Schema_Generator {

    public function __construct() {
        add_action('wp_head', array($this, 'output_schema_jsonld'), 1);
    }

    /**
     * Output structured JSON-LD into header
     */
    public function output_schema_jsonld() {
        if (!is_singular('city_service')) {
            return;
        }

        global $post;
        $post_id = $post->ID;

        // Check transient cache for instant rendering
        $transient_key = 'wpcse_schema_' . $post_id;
        $cached_schema = get_transient($transient_key);

        if (false !== $cached_schema) {
            echo "\n<!-- WPCSE Dynamic Local SEO Schema (Cached) -->\n";
            echo '<script type="application/ld+json">' . $cached_schema . "</script>\n";
            return;
        }

        $schema_graph = $this->build_schema_graph($post_id);

        if (!empty($schema_graph)) {
            $json_encoded = wp_json_encode($schema_graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            // Cache for 7 days
            set_transient($transient_key, $json_encoded, WEEK_IN_SECONDS);

            echo "\n<!-- WPCSE Dynamic Local SEO Schema -->\n";
            echo '<script type="application/ld+json">' . $json_encoded . "</script>\n";
        }
    }

    /**
     * Build schema graph array
     */
    private function build_schema_graph($post_id) {
        $post = get_post($post_id);
        $permalink = get_permalink($post_id);
        $site_name = get_bloginfo('name');

        $city_name     = get_post_meta($post_id, '_wpcse_city_name', true) ?: 'Dubai';
        $region        = get_post_meta($post_id, '_wpcse_region', true) ?: 'Dubai';
        $street        = get_post_meta($post_id, '_wpcse_street_address', true) ?: 'Business Bay';
        $phone         = get_post_meta($post_id, '_wpcse_phone', true) ?: '+971 4 000 0000';
        $lat           = get_post_meta($post_id, '_wpcse_latitude', true);
        $lng           = get_post_meta($post_id, '_wpcse_longitude', true);
        $price_range   = get_post_meta($post_id, '_wpcse_price_range', true) ?: '$$';
        $opening_hours = get_post_meta($post_id, '_wpcse_opening_hours', true) ?: 'Mo-Sa 08:00-20:00';
        $faq_json      = get_post_meta($post_id, '_wpcse_faq_json', true);

        $featured_img_url = get_the_post_thumbnail_url($post_id, 'full') ?: '';

        $graph = array();

        // 1. LocalBusiness / ProfessionalService Schema
        $local_business = array(
            '@type'          => 'SecurityService',
            '@id'            => esc_url($permalink . '#localbusiness'),
            'name'           => esc_html($site_name . ' - ' . $city_name),
            'url'            => esc_url($permalink),
            'telephone'      => esc_html($phone),
            'priceRange'     => esc_html($price_range),
            'address'        => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => esc_html($street),
                'addressLocality' => esc_html($city_name),
                'addressRegion'   => esc_html($region),
                'addressCountry'  => 'AE'
            ),
            'openingHours'   => esc_html($opening_hours),
        );

        if (!empty($lat) && !empty($lng)) {
            $local_business['geo'] = array(
                '@type'     => 'GeoCoordinates',
                'latitude'  => floatval($lat),
                'longitude' => floatval($lng)
            );
        }

        if (!empty($featured_img_url)) {
            $local_business['image'] = esc_url($featured_img_url);
        }

        $graph[] = $local_business;

        // 2. Service Schema
        $service = array(
            '@type'        => 'Service',
            '@id'          => esc_url($permalink . '#service'),
            'name'         => esc_html($post->post_title),
            'serviceType'  => esc_html($post->post_title),
            'provider'     => array(
                '@id' => esc_url($permalink . '#localbusiness')
            ),
            'areaServed'   => array(
                '@type' => 'City',
                'name'  => esc_html($city_name)
            ),
            'description'  => wp_strip_all_tags(get_the_excerpt($post_id))
        );
        $graph[] = $service;

        // 3. BreadcrumbList Schema
        $breadcrumbs = array(
            '@type'           => 'BreadcrumbList',
            'itemListElement' => array(
                array(
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => esc_url(home_url('/'))
                ),
                array(
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Service Areas',
                    'item'     => esc_url(home_url('/service-areas/'))
                ),
                array(
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => esc_html($post->post_title),
                    'item'     => esc_url($permalink)
                )
            )
        );
        $graph[] = $breadcrumbs;

        // 4. FAQPage Schema (if defined)
        if (!empty($faq_json)) {
            $faqs = json_decode($faq_json, true);
            if (is_array($faqs) && !empty($faqs)) {
                $faq_elements = array();
                foreach ($faqs as $faq) {
                    if (!empty($faq['q']) && !empty($faq['a'])) {
                        $faq_elements[] = array(
                            '@type'          => 'Question',
                            'name'           => esc_html($faq['q']),
                            'acceptedAnswer' => array(
                                '@type' => 'Answer',
                                'text'  => esc_html($faq['a'])
                            )
                        );
                    }
                }

                if (!empty($faq_elements)) {
                    $graph[] = array(
                        '@type'      => 'FAQPage',
                        'mainEntity' => $faq_elements
                    );
                }
            }
        }

        return array(
            '@context' => 'https://schema.org',
            '@graph'   => $graph
        );
    }
}

new WPCSE_Schema_Generator();
