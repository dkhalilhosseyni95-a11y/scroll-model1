# MOON Ultimate 4.3.1

## Fixes
- Product card add-to-cart and quick-view controls now retain normal product/cart links as a graceful fallback when JavaScript is unavailable.
- Product cards use consistent square image frames and contain-fit presentation.
- Hover image crossfade is enabled only when a genuine second product image exists; single-image products remain visually stable.
- Homepage and catalog cards expose global `pa_color` terms for simple products in addition to variable-product color options and manually configured colorways.
- Product variation forms automatically preselect a sole available attribute value (for example, a single available size).
- Homepage SEO box renders once immediately above the theme footer, including when an Elementor footer is active.

## Validation
- PHP syntax checked across all theme PHP files.
- JavaScript syntax checked for shop.js, chrome.js, and home.js.
- Live WordPress/WooCommerce behavior still requires installation on the target site and testing with its active plugins, product data, cache, and payment gateway.
