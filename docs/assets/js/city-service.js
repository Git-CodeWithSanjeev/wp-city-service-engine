/**
 * WP City Service Engine - Interactive Vanilla JS
 * Zero external libraries (no jQuery needed), high execution speed, zero layout thrashing.
 */

document.addEventListener('DOMContentLoaded', function () {
    // Accessible FAQ Accordion
    const toggles = document.querySelectorAll('.wpcse-accordion-toggle');

    toggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            const panel = this.nextElementSibling;
            const icon = this.querySelector('.wpcse-icon');

            // Close all open panels
            toggles.forEach(function (otherToggle) {
                if (otherToggle !== toggle) {
                    otherToggle.setAttribute('aria-expanded', 'false');
                    if (otherToggle.nextElementSibling) {
                        otherToggle.nextElementSibling.hidden = true;
                    }
                    const otherIcon = otherToggle.querySelector('.wpcse-icon');
                    if (otherIcon) otherIcon.textContent = '+';
                }
            });

            // Toggle current panel
            if (isExpanded) {
                this.setAttribute('aria-expanded', 'false');
                panel.hidden = true;
                if (icon) icon.textContent = '+';
            } else {
                this.setAttribute('aria-expanded', 'true');
                panel.hidden = false;
                if (icon) icon.textContent = '−';
            }
        });
    });

    // Smooth scroll for internal quote links
    const smoothLinks = document.querySelectorAll('a[href^="#quote-form"]');
    smoothLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
