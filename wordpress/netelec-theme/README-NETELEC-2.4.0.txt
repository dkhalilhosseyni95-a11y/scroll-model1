NETELEC Theme 2.4.0 — storefront design parity

- The front end now uses the Base44 storefront design system verbatim:
  assets/css/theme-2026.css is generated from web/src/styles (tokens, base,
  ui, layout, pages) by scripts/build-theme-css.sh — one source of truth.
- New shell: dark topbar, brand/search/actions header, department nav with the
  hover mega menu, React mobile drawer, footer with newsletter and trust row.
- Homepage order matches the storefront: hero + trust strip, departments,
  featured, sale, bestsellers, brands, three department collections, new
  arrivals, solutions, reviews, articles, SEO guide. Every section is toggleable
  and reorderable in NETELEC > صفحه اصلی.
- Product cards, shop archive, breadcrumbs, pagination and the filter sidebar
  follow the storefront markup.
- RTL is now guaranteed: the theme prints dir="rtl" itself, so a WordPress
  install without the fa_IR language pack no longer renders mirrored.
- Existing installations migrate their homepage order once on update
  (inc/setup.php, netelec_migrate_home_sections).
- Persian labels for the catalog sorting select.

Still on the previous (2.3.x) markup, restyled with the new tokens: the single
product page, cart, checkout, my-account, blog and the static page templates.
See wordpress/INSTALL-fa.md for the exact parity matrix.
