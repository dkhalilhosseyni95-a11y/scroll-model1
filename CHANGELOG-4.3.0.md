# MOON Ultimate 4.3.0

- Replaced legacy product categories with six approved fashion categories and 24 product-type subcategories through a one-time WooCommerce migration.
- Added category descriptions and factual product descriptions/attributes based only on the supplied product list.
- Preserved existing product prices and inventory; missing products are created as drafts without invented prices, stock, materials, sizes, or images.
- Archived the obsolete demo cream-shirt product as a draft and saved a backup snapshot of old product categories.
- Disabled the old sample-product importer because it generated unverified demo prices, stock, materials, and sizes.
- Removed the recently-viewed product section and disabled its tracking hook.
- Fixed product-card hover behavior: a second image appears only when a real gallery image exists, with a fixed image frame.
- Fixed the fitting-room CTA to use WooCommerce AJAX add-to-cart for simple products and full-look AJAX for product bundles.
- Updated the rack add-to-cart action, added eye icons to image thumbnails, and removed nested thumbnail scrolling.
- Removed category images from the mega menu and simplified its text-only navigation.
- Added a single SEO content box below the footer.
- Added an account dashboard wishlist section and removed the Downloads endpoint.
- Updated MOON Companion wishlist sync to refresh the account dashboard once after login sync.
