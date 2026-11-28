# MOON 3.5.0

## Changed
- Header: the comparison control now shows only its icon and product count (text label removed from markup and CSS; badge styled like the wishlist badge).
- My Account: new dashboard, navigation, orders, order view, addresses, account details, lost/reset password templates (`woocommerce/myaccount/*`), `inc/account.php`, `assets/css/account.css`, `assets/js/account.js` (password visibility toggle). All forms keep WooCommerce field names, nonces and handlers.
- Login/registration: phone (OTP) login and phone-verified registration are shown only when the MOON Companion plugin (`Moon_OTP`) is active; otherwise the native WooCommerce login and registration forms are used.
- Shop: one category carousel (`template-parts/shop/category-carousel.php`) replaces the hard-coded tab strip and the unstyled subcategory strip.
- Security: "add look to cart" limited to 12 items and validates item shape.
- Removed duplicated legacy account CSS from `shop.css`, `woocommerce.css`, `polish.css`.
