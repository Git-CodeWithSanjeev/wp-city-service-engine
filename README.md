# WP City Service Engine & Dynamic Schema

[![Live Demo](https://img.shields.io/badge/Live%20Demo-GitHub%20Pages-brightgreen)](https://git-codewithsanjeev.github.io/wp-city-service-engine/)
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

🔗 **Live Interactive Demo:** [https://git-codewithsanjeev.github.io/wp-city-service-engine/](https://git-codewithsanjeev.github.io/wp-city-service-engine/)

A production-grade, object-oriented WordPress architecture engineered for **programmatic SEO (pSEO)** and multi-location service businesses. 

Engineered specifically to solve the architectural challenge:
> *"How do you deploy 100+ city/location landing pages sharing a unified layout while delivering unique content, localized phone numbers/addresses, dynamic JSON-LD Schema, and 90+ Core Web Vitals scores without code duplication?"*

---

## 🌟 Architectural Highlights

1. **Scalable Data Model (Custom Post Types + Taxonomies)**
   - Registers `city_service` CPT with Gutenberg and WP REST API support.
   - Decoupled from heavy page builders to eliminate DOM bloating.
   - Built-in hierarchical taxonomy `service_category` for organized geographic grouping.

2. **Automated Schema.org Generator (`LocalBusiness` + `Service` + `FAQPage` + `BreadcrumbList`)**
   - Automatically builds and injects clean, Google-compliant structured data (`application/ld+json`) into `wp_head`.
   - Dynamic geo-coordinates, address specifications, operational hours, price tiers, and localized FAQs.
   - **Transient Caching:** Schema output is cached per post (invalidated automatically on post update/save), eliminating redundant queries on page loads.

3. **Dynamic Single Template with Fallback Hierarchy**
   - Includes an ultra-fast, responsive `templates/single-city-service.php` single layout.
   - Respects theme hierarchy: Developers can override it inside any active WordPress theme (`single-city_service.php`) without modifying core plugin code.

4. **Engineered for Core Web Vitals (CWV)**
   - Zero jQuery dependencies (pure native ES6+ for accessible FAQ accordions).
   - Critical hero image marked with `fetchpriority="high"` and `loading="eager"` for optimal **LCP (Largest Contentful Paint)**.
   - Secondary images and dynamic Google Maps embed use native `loading="lazy"` and `decoding="async"`.
   - Zero Cumulative Layout Shift (CLS) through fixed aspect ratio containers.

---

## 📁 Repository Structure

```text
wp-city-service-engine/
├── assets/
│   ├── css/
│   │   └── city-service.css       # Mobile-first, responsive lightweight styling
│   └── js/
│       └── city-service.js        # Zero-dependency accessible accordion & smooth scroll
├── includes/
│   ├── class-cpt.php              # CPT & Custom Taxonomy registration
│   ├── class-meta-fields.php      # Native meta boxes + ACF integration & sanitization
│   ├── class-schema-generator.php # Dynamic JSON-LD Schema builder with transient caching
│   ├── class-template-loader.php  # Template hierarchy filter and overrides
│   └── class-performance.php      # CWV optimizations (LCP, lazy load, DNS prefetch)
├── templates/
│   └── single-city-service.php    # Reusable dynamic city landing page template
├── .gitignore
├── README.md                      # Architecture documentation
└── wp-city-service-engine.php     # Main plugin bootstrap
```

---

## 🔍 Schema.org JSON-LD Output Example

On any single city page (e.g. `Dubai CCTV Installation`), the plugin injects:

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "SecurityService",
      "@id": "https://example.com/service-area/dubai-cctv/#localbusiness",
      "name": "AiGuard Security Systems - Dubai",
      "url": "https://example.com/service-area/dubai-cctv/",
      "telephone": "+971 4 123 4567",
      "priceRange": "AED 500 - AED 2500",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Business Bay, Tower A",
        "addressLocality": "Dubai",
        "addressRegion": "Dubai",
        "addressCountry": "AE"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 25.1852,
        "longitude": 55.2758
      }
    },
    {
      "@type": "Service",
      "@id": "https://example.com/service-area/dubai-cctv/#service",
      "name": "CCTV Camera Installation in Dubai",
      "areaServed": {
        "@type": "City",
        "name": "Dubai"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Do you offer same-day CCTV maintenance in Business Bay?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, our certified technicians provide 60-minute emergency dispatch across Business Bay and Downtown Dubai."
          }
        }
      ]
    }
  ]
}
```

---

## 🚀 Installation & Usage

1. Copy or clone this folder into `wp-content/plugins/wp-city-service-engine`.
2. Activate the plugin from the **Plugins** dashboard in WordPress.
3. Navigate to **City Services > Add New Page**.
4. Enter service details, city name, phone number, geo coordinates, and FAQ pairs.
5. Publish the post. The single dynamic template automatically renders the layout, map, and schema.

---

## 💻 Tech Stack
- **PHP:** 7.4 - 8.3+ (Object-Oriented, PSR-4 compliant structure)
- **WordPress API:** CPT API, Metadata API, Transients API, Template Hierarchy API
- **Frontend:** Vanilla JavaScript (ES6+), Modern Semantic HTML5, CSS3 Custom Properties
- **SEO Standards:** Schema.org JSON-LD Specification, Google Rich Results Guidelines
