<?php
/**
 * Wishlist account page.
 *
 * The wishlist itself lives in the visitor's browser (see assets/js/chrome.js)
 * and is merged into the customer's account by MOON Companion on the first
 * signed-in page view. This file only adds the dedicated page where a signed-in
 * customer can see the saved products as a real, shoppable grid.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'MOON_WISHLIST_META' ) ) {
	define( 'MOON_WISHLIST_META', '_moon_wishlist_product_ids' );
}

/**
 * Register the `wishlist` endpoint on the My Account page.
 */
function moon_wishlist_endpoint_init() {
	add_rewrite_endpoint( 'wishlist', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'moon_wishlist_endpoint_init' );

/**
 * Add the menu entry right after the dashboard.
 *
 * @param array $items Account menu items.
 * @return array
 */
function moon_wishlist_menu_item( $items ) {
	$sorted = array();

	foreach ( $items as $endpoint => $label ) {
		$sorted[ $endpoint ] = $label;

		if ( 'dashboard' === $endpoint ) {
			$sorted['wishlist'] = __( 'علاقه‌مندی‌ها', 'moon-theme' );
		}
	}

	if ( ! isset( $sorted['wishlist'] ) ) {
		$sorted['wishlist'] = __( 'علاقه‌مندی‌ها', 'moon-theme' );
	}

	return $sorted;
}
add_filter( 'woocommerce_account_menu_items', 'moon_wishlist_menu_item', 20 );

/**
 * Icon for the menu entry.
 *
 * @param string $icon     Icon name.
 * @param string $endpoint Endpoint slug.
 * @return string
 */
function moon_wishlist_endpoint_icon( $icon, $endpoint ) {
	return 'wishlist' === $endpoint ? 'heart' : $icon;
}
add_filter( 'moon_account_endpoint_icon', 'moon_wishlist_endpoint_icon', 10, 2 );

/**
 * Saved product ids for a customer.
 *
 * @param int $user_id User id (defaults to the current user).
 * @return int[]
 */
function moon_wishlist_ids( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();

	if ( ! $user_id ) {
		return array();
	}

	$stored = get_user_meta( $user_id, MOON_WISHLIST_META, true );
	$stored = is_array( $stored ) ? $stored : array();

	return array_values( array_unique( array_filter( array_map( 'absint', $stored ) ) ) );
}

/**
 * URL of the wishlist page for the current visitor.
 *
 * @return string
 */
function moon_wishlist_page_url() {
	if ( is_user_logged_in() && function_exists( 'wc_get_account_endpoint_url' ) ) {
		return wc_get_account_endpoint_url( 'wishlist' );
	}

	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
}

/**
 * Print the endpoint content.
 */
function moon_wishlist_endpoint_content() {
	$ids = moon_wishlist_ids();

	wc_get_template(
		'myaccount/wishlist.php',
		array( 'ids' => $ids ),
		'',
		MOON_THEME_DIR . '/woocommerce/'
	);
}
add_action( 'woocommerce_account_wishlist_endpoint', 'moon_wishlist_endpoint_content' );

/**
 * Flush rewrite rules once after this endpoint is introduced.
 */
function moon_wishlist_maybe_flush() {
	if ( get_option( 'moon_wishlist_endpoint_version' ) === MOON_THEME_VERSION ) {
		return;
	}

	moon_wishlist_endpoint_init();
	flush_rewrite_rules();
	update_option( 'moon_wishlist_endpoint_version', MOON_THEME_VERSION, false );
}
add_action( 'admin_init', 'moon_wishlist_maybe_flush', 30 );
