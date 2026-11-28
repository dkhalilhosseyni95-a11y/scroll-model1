=== NETELEC Shop Importer ===
Contributors: netelec
Tags: woocommerce, importer, products, catalog, rtl, webp
Requires at least: 6.4
Requires PHP: 7.4
Stable tag: 1.2.0

Imports the six-department NETELEC catalog and connects products, categories, images and category navigation to native WordPress and WooCommerce content.

REQUIREMENTS
- WordPress 6.4 or newer
- WooCommerce active
- NETELEC theme version 2.3.1 or newer active

INSTALLATION
1. Back up the WordPress files and database.
2. Install/replace the NETELEC 2.3.1 theme.
3. Replace NETELEC Shop Importer with this version (1.2.0).
4. Open Tools > ایمپورت نت‌الک.
5. Run the importer and review the report.
6. Purge LiteSpeed Cache after the import.

WHAT IT DOES
- Creates/updates six main product categories and twelve subcategories, each with a description.
- Imports 24 curated WooCommerce products: four per main department and two per subcategory.
- Imports 24 distinct 700×700 transparent WebP product images and 18 category/subcategory WebP images into the WordPress Media Library.
- Replaces earlier importer images for the 24 managed product SKUs and assigns curated thumbnails to all 18 category terms.
- Shows six compact rounded-square category tiles on the homepage and above the main shop archive.
- Builds the desktop mega menu and mobile category accordion from the live WooCommerce product_cat hierarchy; child links include their category thumbnails.
- Keeps products, categories, reviews, pages, posts and menus as native WordPress/WooCommerce content.
- Sets homepage section order, promotional copy, SEO content and four footer trust statements.
- Enables native WooCommerce product reviews and shows only approved customer reviews.

IMPORTANT
- Back up the website and database before importing.
- No products, categories or media are deleted. Existing importer attachments are reused on repeat runs. Older image attachments remain in the Media Library so other pages are not broken.
- Legacy theme demo products are moved to Draft only when their SKU, model metadata and seed-image title match the known theme catalog; manually-created products are not changed.
- Product prices and stock quantities are not fabricated. New catalog products remain quote-only until the real price is entered in WooCommerce.
- Warranty duration is not invented; products use the neutral “اعلام توسط فروشنده” warranty value until the actual policy is entered.
- Images are clean catalog illustrations/visuals and are not guaranteed official manufacturer photographs. Use authorized manufacturer images for exact branded model photography before commercial launch.
- Customer reviews are never fabricated.
- Existing product records with a matching SKU but which are not recognized as NETELEC-managed products are left untouched.
