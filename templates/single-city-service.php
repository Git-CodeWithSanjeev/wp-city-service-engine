<?php
/**
 * Single Template: City Service Landing Page
 * Description: High-speed, responsive, SEO-optimized layout sharing 1 structure across 100+ cities.
 */

get_header();

while (have_posts()) : the_post();
    $post_id       = get_the_ID();
    $city_name     = get_post_meta($post_id, '_wpcse_city_name', true) ?: 'Dubai';
    $region        = get_post_meta($post_id, '_wpcse_region', true) ?: 'UAE';
    $street        = get_post_meta($post_id, '_wpcse_street_address', true) ?: 'Business Bay';
    $phone         = get_post_meta($post_id, '_wpcse_phone', true) ?: '+971 4 000 0000';
    $lat           = get_post_meta($post_id, '_wpcse_latitude', true);
    $lng           = get_post_meta($post_id, '_wpcse_longitude', true);
    $price_range   = get_post_meta($post_id, '_wpcse_price_range', true) ?: 'Competitive Rates';
    $hours         = get_post_meta($post_id, '_wpcse_opening_hours', true) ?: '24/7 Available';
    $faq_json      = get_post_meta($post_id, '_wpcse_faq_json', true);
    $faqs          = !empty($faq_json) ? json_decode($faq_json, true) : array();
?>

<main id="primary" class="site-main wpcse-container">

    <!-- Breadcrumbs -->
    <nav class="wpcse-breadcrumbs" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> &raquo;
        <a href="<?php echo esc_url(home_url('/service-areas/')); ?>">Service Areas</a> &raquo;
        <span aria-current="page"><?php the_title(); ?> (<?php echo esc_html($city_name); ?>)</span>
    </nav>

    <!-- Hero Section -->
    <header class="wpcse-hero">
        <div class="wpcse-hero-content">
            <span class="wpcse-badge"><?php echo esc_html($city_name); ?> Branch &bull; Authorized Services</span>
            <h1 class="wpcse-title"><?php the_title(); ?> in <?php echo esc_html($city_name); ?>, <?php echo esc_html($region); ?></h1>
            <p class="wpcse-subtitle">
                Professional security, CCTV surveillance, and access control installations across <?php echo esc_html($city_name); ?>. Certified technicians and rapid on-site response.
            </p>
            <div class="wpcse-hero-cta">
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="wpcse-btn wpcse-btn-primary">
                    📞 Call <?php echo esc_html($phone); ?>
                </a>
                <a href="#quote-form" class="wpcse-btn wpcse-btn-outline">
                    Get a Free Quote
                </a>
            </div>
        </div>
        <?php if (has_post_thumbnail()) : ?>
            <div class="wpcse-hero-media">
                <?php the_post_thumbnail('large', array('class' => 'wpcse-hero-img', 'alt' => get_the_title() . ' in ' . esc_attr($city_name))); ?>
            </div>
        <?php endif; ?>
    </header>

    <!-- Key Info Bar -->
    <section class="wpcse-info-bar">
        <div class="wpcse-info-item">
            <span class="wpcse-info-icon">📍</span>
            <div>
                <strong>Location Served</strong>
                <p><?php echo esc_html($street); ?>, <?php echo esc_html($city_name); ?></p>
            </div>
        </div>
        <div class="wpcse-info-item">
            <span class="wpcse-info-icon">⏰</span>
            <div>
                <strong>Operating Hours</strong>
                <p><?php echo esc_html($hours); ?></p>
            </div>
        </div>
        <div class="wpcse-info-item">
            <span class="wpcse-info-icon">🏷️</span>
            <div>
                <strong>Pricing</strong>
                <p><?php echo esc_html($price_range); ?></p>
            </div>
        </div>
        <div class="wpcse-info-item">
            <span class="wpcse-info-icon">⚡</span>
            <div>
                <strong>Response Time</strong>
                <p>Within 60 Minutes</p>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="wpcse-content-grid">
        <article class="wpcse-main-body">
            <?php the_content(); ?>

            <!-- Local Service Guarantee -->
            <div class="wpcse-highlight-box">
                <h3>Why Choose Our <?php echo esc_html($city_name); ?> Team?</h3>
                <ul>
                    <li><strong>DPS / SIRA Approved:</strong> All equipment meets Dubai Police and SIRA regulatory standards.</li>
                    <li><strong>Local Expertise:</strong> Rapid dispatch to residential and commercial properties in <?php echo esc_html($city_name); ?>.</li>
                    <li><strong>Warranty & Support:</strong> 1-year on-site replacement warranty and 24/7 technical helpdesk.</li>
                </ul>
            </div>

            <!-- FAQ Accordion -->
            <?php if (!empty($faqs)) : ?>
                <section class="wpcse-faq-section">
                    <h2>Frequently Asked Questions in <?php echo esc_html($city_name); ?></h2>
                    <div class="wpcse-accordion">
                        <?php foreach ($faqs as $index => $faq) : ?>
                            <div class="wpcse-accordion-item">
                                <button class="wpcse-accordion-toggle" aria-expanded="false" id="faq-q-<?php echo esc_attr($index); ?>">
                                    <span><?php echo esc_html($faq['q']); ?></span>
                                    <span class="wpcse-icon">+</span>
                                </button>
                                <div class="wpcse-accordion-panel" hidden id="faq-a-<?php echo esc_attr($index); ?>">
                                    <p><?php echo esc_html($faq['a']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </article>

        <!-- Sidebar / Lead Form -->
        <aside class="wpcse-sidebar" id="quote-form">
            <div class="wpcse-card">
                <h3>Request an Estimate in <?php echo esc_html($city_name); ?></h3>
                <p>Speak directly with our local technical specialists:</p>
                <form class="wpcse-quick-form" onsubmit="event.preventDefault(); alert('Lead captured for ' + '<?php echo esc_js($city_name); ?>');">
                    <div class="wpcse-form-group">
                        <label for="lead_name">Your Name</label>
                        <input type="text" id="lead_name" required placeholder="Full Name">
                    </div>
                    <div class="wpcse-form-group">
                        <label for="lead_phone">Phone Number</label>
                        <input type="tel" id="lead_phone" required placeholder="+971 50 123 4567">
                    </div>
                    <div class="wpcse-form-group">
                        <label for="lead_service">Service Needed in <?php echo esc_html($city_name); ?></label>
                        <select id="lead_service">
                            <option>CCTV Camera Installation</option>
                            <option>Access Control & Biometrics</option>
                            <option>Security System AMC Maintenance</option>
                            <option>Alarm & Intercom Systems</option>
                        </select>
                    </div>
                    <button type="submit" class="wpcse-btn wpcse-btn-primary wpcse-btn-block">Get Fast Quote</button>
                </form>
            </div>

            <!-- Map Location Widget -->
            <div class="wpcse-card wpcse-map-widget">
                <h4>Service Coverage Area</h4>
                <p><?php echo esc_html($street); ?>, <?php echo esc_html($city_name); ?>, <?php echo esc_html($region); ?></p>
                <div class="wpcse-map-embed">
                    <iframe 
                        width="100%" 
                        height="200" 
                        style="border:0; border-radius: 6px;" 
                        loading="lazy" 
                        allowfullscreen 
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://maps.google.com/maps?q=<?php echo urlencode($street . ' ' . $city_name . ' ' . $region); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed">
                    </iframe>
                </div>
            </div>
        </aside>
    </div>

    <!-- Mobile Fixed Bottom Action Bar -->
    <div class="wpcse-mobile-bar">
        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="wpcse-btn wpcse-btn-call">
            📞 Call Now
        </a>
        <a href="#quote-form" class="wpcse-btn wpcse-btn-quote">
            Request Quote
        </a>
    </div>

</main>

<?php
endwhile;
get_footer();
