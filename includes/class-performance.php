<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Core Web Vitals & Performance Enhancements
 * Optimized for LCP (Largest Contentful Paint), FID, and CLS (Cumulative Layout Shift)
 */
class WPCSE_Performance {

    public function __construct() {
        add_filter('wp_get_attachment_image_attributes', array($this, 'optimize_image_attributes'), 10, 3);
        add_action('clean_post_cache', array($this, 'flush_post_cache'));
        add_action('wp_head', array($this, 'add_dns_prefetch'), 0);
    }

    /**
     * Ensure lazy loading and async decoding for images (reduces LCP & blocking time)
     */
    public function optimize_image_attributes($attr, $attachment, $size) {
        if (is_singular('city_service')) {
            $attr['decoding'] = 'async';
            // Leave hero/featured image eager for best LCP score
            if (isset($attr['class']) && strpos($attr['class'], 'wpcse-hero-img') !== false) {
                $attr['loading'] = 'eager';
                $attr['fetchpriority'] = 'high';
            } else {
                $attr['loading'] = 'lazy';
            }
        }
        return $attr;
    }

    /**
     * Clear transients when post is updated
     */
    public function flush_post_cache($post_id) {
        delete_transient('wpcse_schema_' . $post_id);
    }

    /**
     * Add DNS prefetch for critical origins
     */
    public function add_dns_prefetch() {
        if (is_singular('city_service')) {
            echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
            echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        }
    }
}

new WPCSE_Performance();
