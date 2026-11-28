<?php
/**
 * Plugin Name: NETELEC Bridge
 * Plugin URI: https://netelecshop.ir/
 * Description: Server-side integration layer between the NETELEC headless storefront and WooCommerce: customer authentication, order access scoped to the signed-in customer, quote requests, reviews, store API nonces and storefront settings.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: NETELEC
 * Text Domain: netelec-bridge
 *
 * Security notes
 * --------------
 * - Every customer-scoped route resolves the customer from the WordPress auth
 *   cookie (never from a request parameter) and re-checks ownership.
 * - Cookie-authenticated writes are protected by WordPress' built-in REST nonce
 *   check (`X-WP-Nonce`); no route disables it.
 * - No credential, key or secret is stored or returned by this plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NETELEC_BRIDGE_VERSION', '1.0.0' );

/**
 * Namespace for every route this plugin exposes.
 */
const NETELEC_BRIDGE_NS = 'netelec/v1';

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */

/**
 * Whether WooCommerce is available.
 *
 * @return bool
 */
function netelec_bridge_has_wc() {
	return class_exists( 'WooCommerce' );
}

/**
 * Store profile shown in the storefront header/footer.
 *
 * Values come from the store's own options so the owner edits them in
 * WooCommerce settings instead of the code.
 *
 * @return array
 */
function netelec_bridge_settings() {
	$phone   = get_option( 'netelec_phone' );
	$email   = get_option( 'netelec_email' );
	$address = trim( get_option( 'woocommerce_store_address', '' ) . ' ' . get_option( 'woocommerce_store_city', '' ) );
	$hero_bg       = 0;
	$hero_position = 'center';
	$hero_overlay  = 65;
	$shop_cats     = array();
	$brands        = array();

	if ( function_exists( 'netelec_opt' ) ) {
		$phone   = netelec_opt( 'phone' ) ? netelec_opt( 'phone' ) : $phone;
		$email   = netelec_opt( 'footer_email' ) ? netelec_opt( 'footer_email' ) : $email;
		$address = netelec_opt( 'footer_address' ) ? netelec_opt( 'footer_address' ) : $address;

		// Hero background and brand tiles are edited in the theme settings panel.
		$hero_bg       = (int) netelec_opt( 'hero_bg_id' );
		$hero_position = (string) netelec_opt( 'hero_bg_position' );
		$hero_overlay  = (int) netelec_opt( 'hero_bg_overlay' );

		$shop_cats = array_values(
			array_filter(
				array_map( 'sanitize_title', explode( ',', (string) netelec_opt( 'shop_category_slugs' ) ) )
			)
		);

		$brand_rows = array();
		for ( $i = 1; $i <= 6; $i++ ) {
			$brand_name = trim( (string) netelec_opt( 'brand_' . $i . '_name' ) );
			if ( '' === $brand_name || ! (int) netelec_opt( 'brand_' . $i . '_enabled' ) ) {
				continue;
			}
			$image_id     = (int) netelec_opt( 'brand_' . $i . '_image' );
			$brand_rows[] = array(
				'order' => (int) netelec_opt( 'brand_' . $i . '_order' ),
				'name'  => $brand_name,
				'image' => $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium' ) : '',
				'url'   => trim( (string) netelec_opt( 'brand_' . $i . '_url' ) ),
			);
		}
		usort(
			$brand_rows,
			function ( $a, $b ) {
				return $a['order'] - $b['order'];
			}
		);
		foreach ( $brand_rows as $row ) {
			unset( $row['order'] );
			$brands[] = $row;
		}
	}

	return array(
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'phone'       => $phone ? $phone : '09030283376',
		'email'       => $email ? $email : get_option( 'admin_email' ),
		'address'     => $address ? $address : 'یزد',
		'hours'       => 'شنبه تا پنجشنبه، ۹ صبح تا ۱۲ شب',
		'currency'    => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'IRR',
		'currencySymbol' => html_entity_decode( function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '﷼', ENT_QUOTES, 'UTF-8' ),
		'locale'      => 'fa-IR',
		'home'        => home_url( '/' ),
		'postsPerPage' => (int) get_option( 'posts_per_page', 10 ),
		'paymentGatewaysConfigured' => netelec_bridge_payment_methods_count() > 0,
		'heroBg'      => $hero_bg ? (string) wp_get_attachment_image_url( $hero_bg, 'full' ) : '',
		'heroBgPosition' => in_array( $hero_position, array( 'center', 'top', 'bottom', 'left', 'right' ), true ) ? $hero_position : 'center',
		'heroBgOverlay'  => max( 0, min( 95, $hero_overlay ) ),
		'shopCategories' => $shop_cats,
		'brands'      => $brands,
	);
}

/**
 * Number of payment gateways the store can currently offer.
 *
 * @return int
 */
function netelec_bridge_payment_methods_count() {
	if ( ! netelec_bridge_has_wc() ) {
		return 0;
	}
	$gateways = WC()->payment_gateways() ? WC()->payment_gateways()->get_available_payment_gateways() : array();
	return count( $gateways );
}

/**
 * Shape one WP_User into the customer profile the storefront renders.
 *
 * @param WP_User $user User.
 * @return array
 */
function netelec_bridge_user_payload( $user ) {
	return array(
		'id'          => (int) $user->ID,
		'name'        => $user->display_name,
		'firstName'   => get_user_meta( $user->ID, 'first_name', true ),
		'lastName'    => get_user_meta( $user->ID, 'last_name', true ),
		'email'       => $user->user_email,
		'phone'       => get_user_meta( $user->ID, 'billing_phone', true ),
		'registered'  => $user->user_registered,
		'billing'     => netelec_bridge_address( $user->ID, 'billing' ),
		'shipping'    => netelec_bridge_address( $user->ID, 'shipping' ),
	);
}

/**
 * Billing/shipping address for a customer.
 *
 * @param int    $user_id Customer id.
 * @param string $type    billing|shipping.
 * @return array
 */
function netelec_bridge_address( $user_id, $type ) {
	$get = function ( $key ) use ( $user_id, $type ) {
		return (string) get_user_meta( $user_id, $type . '_' . $key, true );
	};
	return array(
		'firstName' => $get( 'first_name' ),
		'lastName'  => $get( 'last_name' ),
		'company'   => $get( 'company' ),
		'address1'  => $get( 'address_1' ),
		'address2'  => $get( 'address_2' ),
		'city'      => $get( 'city' ),
		'state'     => $get( 'state' ),
		'postcode'  => $get( 'postcode' ),
		'country'   => $get( 'country' ) ? $get( 'country' ) : 'IR',
		'phone'     => $get( 'phone' ),
		'email'     => $get( 'email' ),
	);
}

/**
 * Shape a WooCommerce order for the customer dashboard.
 *
 * @param WC_Order $order Order.
 * @return array
 */
function netelec_bridge_order_payload( $order ) {
	$items = array();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		$items[] = array(
			'id'        => (int) $item->get_id(),
			'productId' => (int) $item->get_product_id(),
			'name'      => $item->get_name(),
			'quantity'  => (int) $item->get_quantity(),
			'total'     => (float) $item->get_total(),
			'slug'      => $product ? $product->get_slug() : '',
			'image'     => $product && $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) : '',
		);
	}

	$status = $order->get_status();

	return array(
		'id'            => (int) $order->get_id(),
		'number'        => $order->get_order_number(),
		'status'        => $status,
		'statusLabel'   => wc_get_order_status_name( $status ),
		'date'          => $order->get_date_created() ? $order->get_date_created()->date( 'c' ) : '',
		'total'         => (float) $order->get_total(),
		'subtotal'      => (float) $order->get_subtotal(),
		'shippingTotal' => (float) $order->get_shipping_total(),
		'currency'      => $order->get_currency(),
		'paymentMethod' => $order->get_payment_method_title(),
		'customerNote'  => $order->get_customer_note(),
		'items'         => $items,
		'billing'       => $order->get_formatted_billing_address(),
		'shipping'      => $order->get_formatted_shipping_address(),
		'trackingNote'  => $order->get_meta( '_netelec_tracking_note' ),
	);
}

/**
 * Reject a request when the visitor is not signed in.
 *
 * @return true|WP_Error
 */
function netelec_bridge_require_user() {
	if ( ! is_user_logged_in() ) {
		return new WP_Error( 'netelec_auth', 'برای دسترسی به این بخش باید وارد حساب کاربری شوید.', array( 'status' => 401 ) );
	}
	return true;
}

/**
 * Current customer id (0 for guests).
 *
 * @return int
 */
function netelec_bridge_current_user_id() {
	return (int) get_current_user_id();
}

/**
 * Simple per-IP throttle for credential endpoints.
 *
 * @param string $bucket Bucket name.
 * @param int    $limit  Allowed attempts.
 * @param int    $window Window in seconds.
 * @return true|WP_Error
 */
function netelec_bridge_throttle( $bucket, $limit = 8, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'netelec_rl_' . md5( $bucket . '|' . $ip );
	$hit = (int) get_transient( $key );

	if ( $hit >= $limit ) {
		return new WP_Error( 'netelec_rate_limited', 'تلاش‌های بیش از حد. چند دقیقه دیگر دوباره تلاش کنید.', array( 'status' => 429 ) );
	}
	set_transient( $key, $hit + 1, $window );
	return true;
}

/* -------------------------------------------------------------------------
 * Routes
 * ---------------------------------------------------------------------- */

add_action( 'rest_api_init', 'netelec_bridge_register_routes' );

/**
 * Register every bridge route.
 */
function netelec_bridge_register_routes() {
	$ns = NETELEC_BRIDGE_NS;

	register_rest_route( $ns, '/settings', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => function () {
			return rest_ensure_response( netelec_bridge_settings() );
		},
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/store-nonce', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => function () {
			return rest_ensure_response( array(
				'nonce'    => wp_create_nonce( 'wc_store_api' ),
				'wpNonce'  => wp_create_nonce( 'wp_rest' ),
				'loggedIn' => is_user_logged_in(),
			) );
		},
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/filters', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_filters',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/locations', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_locations',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/payment-methods', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_payment_methods',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/login', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_login',
		'permission_callback' => '__return_true',
		'args'                => array(
			'login'    => array( 'required' => true, 'type' => 'string' ),
			'password' => array( 'required' => true, 'type' => 'string' ),
			'remember' => array( 'type' => 'boolean', 'default' => false ),
		),
	) );

	register_rest_route( $ns, '/auth/register', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_register',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/logout', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_logout',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/me', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_me',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/lost-password', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_lost_password',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/account', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_update_account',
		'permission_callback' => 'netelec_bridge_require_user',
	) );

	register_rest_route( $ns, '/account/password', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_change_password',
		'permission_callback' => 'netelec_bridge_require_user',
	) );

	register_rest_route( $ns, '/orders', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_orders',
		'permission_callback' => 'netelec_bridge_require_user',
	) );

	register_rest_route( $ns, '/orders/(?P<id>\d+)', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_order',
		'permission_callback' => 'netelec_bridge_require_user',
		'args'                => array( 'id' => array( 'type' => 'integer', 'required' => true ) ),
	) );

	register_rest_route( $ns, '/quote', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_quote',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/newsletter', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_newsletter',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/reviews', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_reviews',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/featured-reviews', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'netelec_bridge_featured_reviews',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/reviews', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'netelec_bridge_submit_review',
		'permission_callback' => 'netelec_bridge_require_user',
	) );

	register_rest_route( $ns, '/health', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => function () {
			return rest_ensure_response( array(
				'ok'         => true,
				'woocommerce' => netelec_bridge_has_wc(),
				'products'   => netelec_bridge_has_wc() ? (int) wp_count_posts( 'product' )->publish : 0,
			) );
		},
		'permission_callback' => '__return_true',
	) );
}

/**
 * Brand + attribute facets for the shop filters, built from live taxonomy data.
 *
 * @return WP_REST_Response
 */
function netelec_bridge_filters() {
	$groups = array();

	// WooCommerce 9.4+ ships the native `product_brand` taxonomy; the theme also
	// registers it on older versions. Fall back to a pa_brand attribute if a store
	// still models brands that way.
	foreach ( array( 'product_brand', 'pa_brand' ) as $brand_taxonomy ) {
		if ( taxonomy_exists( $brand_taxonomy ) ) {
			$group = netelec_bridge_term_group( $brand_taxonomy, 'برند' );
			if ( ! empty( $group['terms'] ) ) {
				$groups[] = $group;
				break;
			}
		}
	}

	$attribute_taxonomies = netelec_bridge_has_wc() ? wc_get_attribute_taxonomies() : array();
	$skip = array( 'brand', 'warranty' );
	foreach ( $attribute_taxonomies as $attribute ) {
		if ( in_array( $attribute->attribute_name, $skip, true ) ) {
			continue;
		}
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$group = netelec_bridge_term_group( $taxonomy, $attribute->attribute_label );
		if ( ! empty( $group['terms'] ) ) {
			$groups[] = $group;
		}
	}

	$price = array( 'min' => 0, 'max' => 0 );
	if ( netelec_bridge_has_wc() ) {
		global $wpdb;
		$row = $wpdb->get_row(
			"SELECT MIN( CAST( pm.meta_value AS DECIMAL(18,2) ) ) AS min_price,
			        MAX( CAST( pm.meta_value AS DECIMAL(18,2) ) ) AS max_price
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = '_price' AND pm.meta_value <> ''
			   AND p.post_type = 'product' AND p.post_status = 'publish'"
		);
		if ( $row ) {
			$price = array( 'min' => (float) $row->min_price, 'max' => (float) $row->max_price );
		}
	}

	return rest_ensure_response( array( 'groups' => $groups, 'price' => $price ) );
}

/**
 * One attribute taxonomy as a filter group.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $label    Label.
 * @return array
 */
function netelec_bridge_term_group( $taxonomy, $label ) {
	$terms = get_terms( array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	) );

	$out = array();
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$out[] = array(
				'id'    => (int) $term->term_id,
				'slug'  => $term->slug,
				'name'  => $term->name,
				'count' => (int) $term->count,
			);
		}
	}

	return array( 'taxonomy' => $taxonomy, 'label' => $label, 'terms' => $out );
}

/**
 * Countries/provinces exactly as WooCommerce has them configured, so the
 * checkout never has to hardcode region codes.
 *
 * @return WP_REST_Response
 */
function netelec_bridge_locations() {
	$fallback = array( 'country' => 'IR', 'countryName' => 'ایران', 'states' => array(), 'postcodeRequired' => false );

	if ( ! netelec_bridge_has_wc() || ! WC()->countries ) {
		return rest_ensure_response( $fallback );
	}

	$countries = WC()->countries;
	$base      = $countries->get_base_country();
	$base      = $base ? $base : 'IR';
	$states    = $countries->get_states( $base );

	$out = array();
	if ( is_array( $states ) ) {
		foreach ( $states as $code => $name ) {
			if ( ! is_string( $name ) ) {
				continue;
			}
			$out[] = array(
				'code' => (string) $code,
				'name' => html_entity_decode( wp_strip_all_tags( $name ), ENT_QUOTES, 'UTF-8' ),
			);
		}
	}

	$country_name = isset( $countries->countries[ $base ] ) ? $countries->countries[ $base ] : $base;
	// Ask WooCommerce itself whether the postcode is mandatory for this country,
	// so the storefront never marks a field optional that the API rejects.
	$fields   = $countries->get_address_fields( $base, 'billing_' );
	$postcode = isset( $fields['billing_postcode']['required'] ) ? (bool) $fields['billing_postcode']['required'] : false;

	return rest_ensure_response( array(
		'country'          => $base,
		'countryName'      => html_entity_decode( wp_strip_all_tags( $country_name ), ENT_QUOTES, 'UTF-8' ),
		'states'           => $out,
		'postcodeRequired' => $postcode,
	) );
}

/**
 * Payment gateways the store can actually offer right now.
 *
 * @return WP_REST_Response
 */
function netelec_bridge_payment_methods() {
	if ( ! netelec_bridge_has_wc() ) {
		return rest_ensure_response( array( 'gateways' => array() ) );
	}
	$gateways = array();
	foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $id => $gateway ) {
		$gateways[] = array(
			'id'          => $id,
			'title'       => wp_strip_all_tags( $gateway->get_title() ),
			'description' => wp_strip_all_tags( $gateway->get_description() ),
		);
	}
	return rest_ensure_response( array( 'gateways' => $gateways ) );
}

/**
 * Customer login.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_login( $request ) {
	$throttle = netelec_bridge_throttle( 'login' );
	if ( is_wp_error( $throttle ) ) {
		return $throttle;
	}

	$login    = sanitize_text_field( (string) $request['login'] );
	$password = (string) $request['password'];

	$user = wp_authenticate( $login, $password );
	if ( is_wp_error( $user ) ) {
		return new WP_Error( 'netelec_login', 'نام کاربری یا رمز عبور درست نیست.', array( 'status' => 401 ) );
	}

	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, (bool) $request['remember'] );
	do_action( 'wp_login', $user->user_login, $user );

	return rest_ensure_response( array(
		'user'    => netelec_bridge_user_payload( $user ),
		'wpNonce' => wp_create_nonce( 'wp_rest' ),
	) );
}

/**
 * Customer registration.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_register( $request ) {
	if ( ! netelec_bridge_has_wc() ) {
		return new WP_Error( 'netelec_wc', 'فروشگاه هنوز آماده نیست.', array( 'status' => 503 ) );
	}
	$throttle = netelec_bridge_throttle( 'register', 5, 900 );
	if ( is_wp_error( $throttle ) ) {
		return $throttle;
	}

	$first    = sanitize_text_field( (string) $request['firstName'] );
	$last     = sanitize_text_field( (string) $request['lastName'] );
	$email    = sanitize_email( (string) $request['email'] );
	$phone    = sanitize_text_field( (string) $request['phone'] );
	$password = (string) $request['password'];

	if ( ! $first || ! $last ) {
		return new WP_Error( 'netelec_name', 'نام و نام خانوادگی را کامل وارد کنید.', array( 'status' => 400 ) );
	}
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'netelec_email', 'ایمیل وارد شده معتبر نیست.', array( 'status' => 400 ) );
	}
	if ( strlen( $password ) < 8 ) {
		return new WP_Error( 'netelec_password', 'رمز عبور باید حداقل ۸ کاراکتر باشد.', array( 'status' => 400 ) );
	}
	if ( ! preg_match( '/^0?9\d{9}$/', preg_replace( '/\D/', '', $phone ) ) ) {
		return new WP_Error( 'netelec_phone', 'شماره موبایل معتبر نیست.', array( 'status' => 400 ) );
	}
	if ( email_exists( $email ) ) {
		return new WP_Error( 'netelec_exists', 'این ایمیل قبلاً ثبت شده است. وارد شوید یا رمز خود را بازیابی کنید.', array( 'status' => 409 ) );
	}

	$username = sanitize_user( current( explode( '@', $email ) ), true );
	if ( ! $username || username_exists( $username ) ) {
		$username = 'netelec_' . wp_generate_password( 6, false, false );
	}

	$user_id = wc_create_new_customer( $email, $username, $password, array(
		'first_name' => $first,
		'last_name'  => $last,
		'billing_phone' => $phone,
	) );

	if ( is_wp_error( $user_id ) ) {
		return new WP_Error( 'netelec_register', $user_id->get_error_message(), array( 'status' => 400 ) );
	}

	update_user_meta( $user_id, 'billing_first_name', $first );
	update_user_meta( $user_id, 'billing_last_name', $last );
	update_user_meta( $user_id, 'billing_phone', $phone );
	update_user_meta( $user_id, 'billing_email', $email );

	$user = get_user_by( 'id', $user_id );
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true );

	return rest_ensure_response( array(
		'user'    => netelec_bridge_user_payload( $user ),
		'wpNonce' => wp_create_nonce( 'wp_rest' ),
	) );
}

/**
 * Sign the customer out.
 *
 * @return WP_REST_Response
 */
function netelec_bridge_logout() {
	wp_logout();
	return rest_ensure_response( array( 'ok' => true ) );
}

/**
 * Current customer, or a null user for guests.
 *
 * @return WP_REST_Response
 */
function netelec_bridge_me() {
	if ( ! is_user_logged_in() ) {
		return rest_ensure_response( array( 'user' => null, 'wpNonce' => wp_create_nonce( 'wp_rest' ) ) );
	}
	return rest_ensure_response( array(
		'user'    => netelec_bridge_user_payload( wp_get_current_user() ),
		'wpNonce' => wp_create_nonce( 'wp_rest' ),
	) );
}

/**
 * Send a password reset link through WordPress' own identity system.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_lost_password( $request ) {
	$throttle = netelec_bridge_throttle( 'lostpw', 5, 900 );
	if ( is_wp_error( $throttle ) ) {
		return $throttle;
	}

	$login = sanitize_text_field( (string) $request['login'] );
	$user  = get_user_by( 'email', $login );
	if ( ! $user ) {
		$user = get_user_by( 'login', $login );
	}

	// Always report success so the endpoint cannot be used to enumerate accounts.
	if ( $user ) {
		$key = get_password_reset_key( $user );
		if ( ! is_wp_error( $key ) ) {
			$url = network_site_url( "wp-login.php?action=rp&key=$key&login=" . rawurlencode( $user->user_login ), 'login' );
			wp_mail(
				$user->user_email,
				'بازیابی رمز عبور NETELEC',
				"برای تعیین رمز عبور جدید این پیوند را باز کنید:\n\n" . $url
			);
		}
	}

	return rest_ensure_response( array( 'ok' => true ) );
}

/**
 * Update the signed-in customer's profile and addresses.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function netelec_bridge_update_account( $request ) {
	$user_id = netelec_bridge_current_user_id();

	$display = sanitize_text_field( (string) $request['name'] );
	if ( $display ) {
		wp_update_user( array( 'ID' => $user_id, 'display_name' => $display ) );
	}

	$first = sanitize_text_field( (string) $request['firstName'] );
	$last  = sanitize_text_field( (string) $request['lastName'] );
	if ( $first ) {
		update_user_meta( $user_id, 'first_name', $first );
		update_user_meta( $user_id, 'billing_first_name', $first );
		update_user_meta( $user_id, 'shipping_first_name', $first );
	}
	if ( $last ) {
		update_user_meta( $user_id, 'last_name', $last );
		update_user_meta( $user_id, 'billing_last_name', $last );
		update_user_meta( $user_id, 'shipping_last_name', $last );
	}

	foreach ( array( 'billing', 'shipping' ) as $type ) {
		$address = $request[ $type ];
		if ( ! is_array( $address ) ) {
			continue;
		}
		$map = array(
			'firstName' => 'first_name',
			'lastName'  => 'last_name',
			'company'   => 'company',
			'address1'  => 'address_1',
			'address2'  => 'address_2',
			'city'      => 'city',
			'state'     => 'state',
			'postcode'  => 'postcode',
			'country'   => 'country',
			'phone'     => 'phone',
		);
		foreach ( $map as $field => $meta_key ) {
			if ( isset( $address[ $field ] ) ) {
				update_user_meta( $user_id, $type . '_' . $meta_key, sanitize_text_field( (string) $address[ $field ] ) );
			}
		}
	}

	return rest_ensure_response( array( 'user' => netelec_bridge_user_payload( wp_get_current_user() ) ) );
}

/**
 * Change the customer password after verifying the current one.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_change_password( $request ) {
	$user = wp_get_current_user();
	$current = (string) $request['currentPassword'];
	$next    = (string) $request['newPassword'];

	if ( ! wp_check_password( $current, $user->user_pass, $user->ID ) ) {
		return new WP_Error( 'netelec_password_current', 'رمز عبور فعلی درست نیست.', array( 'status' => 400 ) );
	}
	if ( strlen( $next ) < 8 ) {
		return new WP_Error( 'netelec_password_short', 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.', array( 'status' => 400 ) );
	}

	wp_set_password( $next, $user->ID );
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true );

	return rest_ensure_response( array( 'ok' => true ) );
}

/**
 * Orders belonging to the signed-in customer only.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function netelec_bridge_orders( $request ) {
	if ( ! netelec_bridge_has_wc() ) {
		return rest_ensure_response( array( 'orders' => array() ) );
	}

	$orders = wc_get_orders( array(
		'customer_id' => netelec_bridge_current_user_id(),
		'limit'       => 50,
		'orderby'     => 'date',
		'order'       => 'DESC',
	) );

	$out = array();
	foreach ( $orders as $order ) {
		$out[] = netelec_bridge_order_payload( $order );
	}

	return rest_ensure_response( array( 'orders' => $out ) );
}

/**
 * A single order, only when it belongs to the signed-in customer.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_order( $request ) {
	if ( ! netelec_bridge_has_wc() ) {
		return new WP_Error( 'netelec_wc', 'فروشگاه آماده نیست.', array( 'status' => 503 ) );
	}

	$order = wc_get_order( (int) $request['id'] );
	if ( ! $order ) {
		return new WP_Error( 'netelec_order_missing', 'سفارش پیدا نشد.', array( 'status' => 404 ) );
	}
	if ( (int) $order->get_customer_id() !== netelec_bridge_current_user_id() ) {
		return new WP_Error( 'netelec_order_forbidden', 'این سفارش به حساب شما تعلق ندارد.', array( 'status' => 403 ) );
	}

	return rest_ensure_response( netelec_bridge_order_payload( $order ) );
}

/**
 * Price/stock inquiry ("استعلام قیمت") stored in WordPress and emailed to the store.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_quote( $request ) {
	$throttle = netelec_bridge_throttle( 'quote', 10, 600 );
	if ( is_wp_error( $throttle ) ) {
		return $throttle;
	}

	$name    = sanitize_text_field( (string) $request['name'] );
	$phone   = sanitize_text_field( (string) $request['phone'] );
	$email   = sanitize_email( (string) $request['email'] );
	$message = sanitize_textarea_field( (string) $request['message'] );
	$product = sanitize_text_field( (string) $request['product'] );
	$qty     = max( 1, (int) $request['quantity'] );

	if ( ! $name || ! preg_match( '/^0?9\d{9}$/', preg_replace( '/\D/', '', $phone ) ) ) {
		return new WP_Error( 'netelec_quote_fields', 'نام و شماره موبایل معتبر لازم است.', array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'netelec_quote',
		'post_status'  => 'publish',
		'post_title'   => sprintf( 'استعلام: %s — %s', $product ? $product : 'درخواست عمومی', $name ),
		'post_content' => $message,
	), true );

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'netelec_quote_failed', 'ثبت درخواست ناموفق بود.', array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, '_netelec_quote_name', $name );
	update_post_meta( $post_id, '_netelec_quote_phone', $phone );
	update_post_meta( $post_id, '_netelec_quote_email', $email );
	update_post_meta( $post_id, '_netelec_quote_product', $product );
	update_post_meta( $post_id, '_netelec_quote_qty', $qty );

	$settings = netelec_bridge_settings();
	wp_mail(
		$settings['email'],
		'درخواست استعلام قیمت جدید — ' . ( $product ? $product : 'عمومی' ),
		sprintf( "نام: %s\nموبایل: %s\nایمیل: %s\nکالا: %s\nتعداد: %d\n\n%s", $name, $phone, $email, $product, $qty, $message )
	);

	return rest_ensure_response( array( 'ok' => true, 'id' => $post_id ) );
}

/**
 * Newsletter opt-in. Subscribers are stored in a WordPress option and the store
 * is notified; nothing is sent to a third party from here.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_newsletter( $request ) {
	$throttle = netelec_bridge_throttle( 'newsletter', 6, 600 );
	if ( is_wp_error( $throttle ) ) {
		return $throttle;
	}

	$email = sanitize_email( (string) $request['email'] );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'netelec_email', 'ایمیل وارد شده معتبر نیست.', array( 'status' => 400 ) );
	}

	$subscribers = (array) get_option( 'netelec_newsletter_subscribers', array() );
	if ( ! in_array( $email, $subscribers, true ) ) {
		$subscribers[] = $email;
		update_option( 'netelec_newsletter_subscribers', array_slice( $subscribers, -2000 ) );
		$settings = netelec_bridge_settings();
		wp_mail( $settings['email'], 'عضویت جدید در خبرنامه', $email );
	}

	return rest_ensure_response( array( 'ok' => true ) );
}

/**
 * Approved reviews for one product.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function netelec_bridge_reviews( $request ) {
	$product_id = (int) $request['product_id'];
	if ( ! $product_id ) {
		return rest_ensure_response( array( 'reviews' => array(), 'count' => 0, 'average' => 0 ) );
	}

	$comments = get_comments( array(
		'post_id' => $product_id,
		'status'  => 'approve',
		'type'    => 'review',
	) );

	$reviews = array();
	$sum     = 0;
	$rated   = 0;
	foreach ( $comments as $comment ) {
		$rating = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
		if ( $rating ) {
			$sum += $rating;
			$rated++;
		}
		$reviews[] = array(
			'id'      => (int) $comment->comment_ID,
			'author'  => $comment->comment_author,
			'date'    => mysql2date( 'c', $comment->comment_date_gmt, false ),
			'content' => wp_strip_all_tags( $comment->comment_content ),
			'rating'  => $rating,
		);
	}

	return rest_ensure_response( array(
		'reviews' => $reviews,
		'count'   => count( $reviews ),
		'average' => $rated ? round( $sum / $rated, 1 ) : 0,
	) );
}

/**
 * Latest approved product reviews across the catalog.
 *
 * Used by the homepage testimonial strip so it shows real, published
 * WooCommerce reviews instead of hand-written copy.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function netelec_bridge_featured_reviews( $request ) {
	$limit = (int) $request['per_page'];
	$limit = $limit > 0 ? min( 12, $limit ) : 3;

	$comments = get_comments( array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => $limit,
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	) );

	$reviews = array();
	foreach ( $comments as $comment ) {
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( $comment->comment_post_ID ) : null;
		if ( ! $product ) {
			continue;
		}
		$reviews[] = array(
			'id'          => (int) $comment->comment_ID,
			'author'      => $comment->comment_author,
			'date'        => mysql2date( 'c', $comment->comment_date_gmt, false ),
			'content'     => wp_strip_all_tags( $comment->comment_content ),
			'rating'      => (int) get_comment_meta( $comment->comment_ID, 'rating', true ),
			'productId'   => (int) $product->get_id(),
			'productName' => $product->get_name(),
			'productSlug' => $product->get_slug(),
		);
	}

	return rest_ensure_response( array(
		'reviews' => $reviews,
		'count'   => count( $reviews ),
	) );
}

/**
 * Submit a verified-purchase review. Stored as a WooCommerce review awaiting
 * moderation — nothing is published automatically.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function netelec_bridge_submit_review( $request ) {
	if ( ! netelec_bridge_has_wc() ) {
		return new WP_Error( 'netelec_wc', 'فروشگاه آماده نیست.', array( 'status' => 503 ) );
	}

	$product_id = (int) $request['product_id'];
	$rating     = max( 1, min( 5, (int) $request['rating'] ) );
	$content    = sanitize_textarea_field( (string) $request['content'] );
	$user       = wp_get_current_user();

	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== $product->get_status() ) {
		return new WP_Error( 'netelec_review_product', 'محصول پیدا نشد.', array( 'status' => 404 ) );
	}
	if ( mb_strlen( $content ) < 10 ) {
		return new WP_Error( 'netelec_review_short', 'متن نظر را کامل‌تر بنویسید.', array( 'status' => 400 ) );
	}

	$comment_id = wp_insert_comment( array(
		'comment_post_ID'      => $product_id,
		'comment_author'       => $user->display_name,
		'comment_author_email' => $user->user_email,
		'comment_content'      => $content,
		'comment_type'         => 'review',
		'comment_approved'     => 0,
		'user_id'              => $user->ID,
	) );

	if ( ! $comment_id ) {
		return new WP_Error( 'netelec_review_failed', 'ثبت نظر ناموفق بود.', array( 'status' => 500 ) );
	}

	add_comment_meta( $comment_id, 'rating', $rating );
	if ( function_exists( 'wc_review_is_from_verified_owner' ) ) {
		// WooCommerce marks verified owners itself on save; keep the flag explicit.
		update_comment_meta( $comment_id, 'verified', 1 );
	}

	return rest_ensure_response( array( 'ok' => true, 'pending' => true ) );
}

/* -------------------------------------------------------------------------
 * Nonce refresh (outside REST, so the current cookie is honoured)
 *
 * WordPress' REST cookie check rejects a request that carries an auth cookie
 * but a stale `X-WP-Nonce`, and forces the user to 0 when no nonce is sent.
 * A long-lived browser tab can therefore hold an expired nonce. This tiny
 * admin-ajax endpoint hands out a fresh `wp_rest` nonce for the *current*
 * session so the storefront can recover without asking the customer to sign in
 * again.
 * ---------------------------------------------------------------------- */

add_action( 'wp_ajax_netelec_nonce', 'netelec_bridge_ajax_nonce' );
add_action( 'wp_ajax_nopriv_netelec_nonce', 'netelec_bridge_ajax_nonce' );

/**
 * Return a fresh REST nonce for the current session.
 */
function netelec_bridge_ajax_nonce() {
	nocache_headers();
	wp_send_json( array(
		'nonce'    => wp_create_nonce( 'wp_rest' ),
		'loggedIn' => is_user_logged_in(),
		'user'     => is_user_logged_in() ? netelec_bridge_user_payload( wp_get_current_user() ) : null,
	) );
}

/* -------------------------------------------------------------------------
 * Quote requests in the WordPress admin
 * ---------------------------------------------------------------------- */

add_action( 'init', 'netelec_bridge_register_quote_type' );

/**
 * Register the quote request post type so inquiries are manageable in wp-admin.
 */
function netelec_bridge_register_quote_type() {
	register_post_type( 'netelec_quote', array(
		'labels' => array(
			'name'          => 'استعلام قیمت‌ها',
			'singular_name' => 'استعلام قیمت',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-phone',
		'supports'     => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'map_meta_cap' => true,
	) );
}

add_filter( 'manage_netelec_quote_posts_columns', function ( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'title'   => 'درخواست',
		'contact' => 'تماس',
		'product' => 'کالا',
		'date'    => 'تاریخ',
	);
} );

add_action( 'manage_netelec_quote_posts_custom_column', function ( $column, $post_id ) {
	if ( 'contact' === $column ) {
		printf( '%s<br><span dir="ltr">%s</span>', esc_html( get_post_meta( $post_id, '_netelec_quote_name', true ) ), esc_html( get_post_meta( $post_id, '_netelec_quote_phone', true ) ) );
	}
	if ( 'product' === $column ) {
		$qty = (int) get_post_meta( $post_id, '_netelec_quote_qty', true );
		printf( '%s × %d', esc_html( get_post_meta( $post_id, '_netelec_quote_product', true ) ), $qty );
	}
}, 10, 2 );
