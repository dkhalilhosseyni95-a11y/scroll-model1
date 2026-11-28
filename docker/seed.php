<?php
/**
 * Store seeding for the MOON dev environment.
 *
 * Run with: wp eval-file /scripts/seed.php
 * Idempotent: every step checks what already exists.
 *
 * @package Moon_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$moon_log = static function ( $message ) {
	echo '[seed] ' . $message . PHP_EOL;
};

/* -------------------------------------------------------------------------
 * 1. Store identity and Iranian defaults
 * ---------------------------------------------------------------------- */
update_option( 'blogname', 'MOON' );
update_option( 'blogdescription', 'فروشگاه پوشاک و اکسسوری' );
update_option( 'woocommerce_currency', 'IRT' );
update_option( 'woocommerce_currency_pos', 'right_space' );
update_option( 'woocommerce_price_num_decimals', '0' );
update_option( 'woocommerce_price_thousand_sep', ',' );
update_option( 'woocommerce_price_decimal_sep', '.' );
update_option( 'woocommerce_default_country', 'IR' );
update_option( 'woocommerce_allowed_countries', 'specific' );
update_option( 'woocommerce_specific_allowed_countries', array( 'IR' ) );
update_option( 'woocommerce_ship_to_countries', '' );
update_option( 'woocommerce_specific_ship_to_countries', array( 'IR' ) );
update_option( 'woocommerce_enable_guest_checkout', 'yes' );
update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
update_option( 'woocommerce_enable_reviews', 'yes' );
update_option( 'woocommerce_enable_review_rating', 'yes' );
update_option( 'woocommerce_review_rating_verification_required', 'no' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
update_option( 'woocommerce_cart_redirect_after_add', 'no' );
update_option( 'woocommerce_enable_ajax_add_to_cart', 'yes' );
update_option( 'woocommerce_calc_taxes', 'no' );
update_option( 'comment_registration', 1 );
update_option( 'users_can_register', 1 );

/* -------------------------------------------------------------------------
 * 2. Shipping: one zone for Iran with free + flat rate so checkout completes
 * ---------------------------------------------------------------------- */
if ( class_exists( 'WC_Shipping_Zones' ) ) {
	$zones = WC_Shipping_Zones::get_zones();
	$iran  = null;

	foreach ( $zones as $zone ) {
		if ( 'ایران' === $zone['zone_name'] ) {
			$iran = $zone;
			break;
		}
	}

	if ( ! $iran ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'ایران' );
		$zone->add_location( 'IR', 'country' );
		$zone->save();

		$instance_id = $zone->add_shipping_method( 'flat_rate' );
		$instance    = WC_Shipping_Zones::get_shipping_method( $instance_id );

		if ( $instance ) {
			$instance->instance_settings['title']      = 'ارسال پستی';
			$instance->instance_settings['cost']       = '65000';
			$instance->instance_settings['tax_status'] = 'none';
			update_option( $instance->get_instance_option_key(), $instance->instance_settings );
		}

		$free_id = $zone->add_shipping_method( 'free_shipping' );
		$free    = WC_Shipping_Zones::get_shipping_method( $free_id );

		if ( $free ) {
			$free->instance_settings['title']      = 'ارسال رایگان';
			$free->instance_settings['requires']   = 'min_amount';
			$free->instance_settings['min_amount'] = '3000000';
			update_option( $free->get_instance_option_key(), $free->instance_settings );
		}

		$moon_log( 'shipping zone created' );
	}
}

/* -------------------------------------------------------------------------
 * 3. Payment: Cash on delivery enabled so the sandbox checkout completes
 * ---------------------------------------------------------------------- */
$gateways = get_option( 'woocommerce_cod_settings', array() );
$gateways['enabled']            = 'yes';
$gateways['title']              = 'پرداخت در محل';
$gateways['description']        = 'مبلغ سفارش را هنگام تحویل پرداخت می‌کنید.';
$gateways['instructions']       = 'پرداخت در محل هنگام تحویل کالا.';
$gateways['enable_for_methods'] = array();
update_option( 'woocommerce_cod_settings', $gateways );

/* -------------------------------------------------------------------------
 * 4. Persian locale fallback (RTL) when the language pack is unavailable
 * ---------------------------------------------------------------------- */
$lang_dir = WP_LANG_DIR;
if ( ! is_dir( $lang_dir ) ) {
	wp_mkdir_p( $lang_dir );
}

if ( ! file_exists( $lang_dir . '/fa_IR.mo' ) ) {
	$header = "Project-Id-Version: MOON\n"
		. "Language: fa_IR\n"
		. "MIME-Version: 1.0\n"
		. "Content-Type: text/plain; charset=UTF-8\n"
		. "Content-Transfer-Encoding: 8bit\n"
		. "Text Direction: rtl\n"
		. "Plural-Forms: nplurals=2; plural=(n > 1);\n";

	$ids     = array( '' );
	$strings = array( $header );
	$count   = count( $ids );
	$origin  = 28;
	$trans   = $origin + ( $count * 8 );
	$offset  = $trans + ( $count * 8 );

	$table_origin = '';
	$table_trans  = '';
	$data         = '';

	foreach ( $ids as $index => $id ) {
		$table_origin .= pack( 'VV', strlen( $id ), $offset + strlen( $data ) );
		$data         .= $id . "\0";
	}
	foreach ( $strings as $index => $string ) {
		$table_trans .= pack( 'VV', strlen( $string ), $offset + strlen( $data ) );
		$data        .= $string . "\0";
	}

	$mo = pack( 'V', 0x950412de ) . pack( 'V', 0 ) . pack( 'V', $count )
		. pack( 'V', $origin ) . pack( 'V', $trans ) . pack( 'V', 0 ) . pack( 'V', 0 )
		. $table_origin . $table_trans . $data;

	file_put_contents( $lang_dir . '/fa_IR.mo', $mo );
	$moon_log( 'wrote minimal fa_IR.mo for RTL' );
}

/* -------------------------------------------------------------------------
 * 5. Front page and WooCommerce pages
 * ---------------------------------------------------------------------- */
if ( function_exists( 'moon_run_auto_setup' ) ) {
	delete_option( 'moon_setup_version' );
	moon_run_auto_setup();
}

if ( ! get_option( 'permalink_structure' ) ) {
	update_option( 'permalink_structure', '/%postname%/' );
}

$home = get_page_by_path( 'home' );
if ( $home ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $home->ID );
}

/* -------------------------------------------------------------------------
 * 6. The six store categories, with the exact requested names
 * ---------------------------------------------------------------------- */
if ( taxonomy_exists( 'product_cat' ) ) {
	$moon_descriptions = function_exists( 'moon_default_product_category_descriptions' ) ? moon_default_product_category_descriptions() : array();
	$moon_categories   = array(
		'women'       => 'پوشاک زنانه',
		'men'         => 'پوشاک مردانه',
		'kids'        => 'پوشاک بچگانه و نوجوان',
		'scarves'     => 'شال و روسری',
		'socks'       => 'جوراب',
		'accessories' => 'اکسسوری و لوازم جانبی',
	);

	foreach ( $moon_categories as $moon_slug => $moon_name ) {
		$moon_term = get_term_by( 'slug', $moon_slug, 'product_cat' );

		if ( ! $moon_term ) {
			$moon_created = wp_insert_term( $moon_name, 'product_cat', array( 'slug' => $moon_slug ) );
			if ( is_wp_error( $moon_created ) ) {
				continue;
			}
			$moon_term = get_term( (int) $moon_created['term_id'], 'product_cat' );
		}

		wp_update_term( (int) $moon_term->term_id, 'product_cat', array(
			'name'        => $moon_name,
			'slug'        => $moon_slug,
			'parent'      => 0,
			'description' => isset( $moon_descriptions[ $moon_slug ] ) ? $moon_descriptions[ $moon_slug ] : '',
		) );
	}

	$moon_log( 'categories ready' );
}

/* -------------------------------------------------------------------------
 * 7. Catalogue: 24 products, four per category (theme demo importer)
 * ---------------------------------------------------------------------- */
if ( class_exists( 'Moon_Demo' ) && method_exists( 'Moon_Demo', 'import_catalogue' ) ) {
	$result = Moon_Demo::import_catalogue();
	$moon_log( 'catalogue: ' . wp_json_encode( $result ) );
}

/* -------------------------------------------------------------------------
 * 8. Remember which host produced the stored absolute URLs
 * ---------------------------------------------------------------------- */
if ( defined( 'WP_SITE_URL' ) || getenv( 'WP_SITE_URL' ) ) {
	update_option( 'moon_seed_base', getenv( 'WP_SITE_URL' ) );
}

$moon_log( 'done' );
