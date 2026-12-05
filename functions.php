<?php
/**
 * MOON ULTIMATE theme bootstrap.
 *
 * Merged from MOON 2.2.0 (base) and MOON 2.1.2 (builders, design tokens,
 * compare, shop extras, dashboard statistics, full settings schema).
 *
 * Shop- and customer-critical code (payment gateway, phone login, checkout
 * account guard and wishlist sync) lives in the MOON Companion plugin so it
 * survives a theme switch. The theme keeps working without it and simply hides
 * those features.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/** Use the theme's transparent favicon set instead of a legacy opaque site icon. */
function moon_transparent_favicon() {
	$base = MOON_THEME_URI . '/assets/brand/';
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . 'moon-favicon-transparent-32.png' ) . '">';
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $base . 'moon-favicon-transparent-192.png' ) . '">';
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $base . 'moon-favicon-transparent-180.png' ) . '">';
}
add_action( 'init', function() { remove_action( 'wp_head', 'wp_site_icon', 99 ); }, 100 );
add_action( 'wp_head', 'moon_transparent_favicon', 1 );

if ( ! defined( 'MOON_THEME_VERSION' ) ) {
	define( 'MOON_THEME_VERSION', '4.4.0' );
}
if ( ! defined( 'MOON_THEME_DIR' ) ) {
	define( 'MOON_THEME_DIR', get_template_directory() );
}
if ( ! defined( 'MOON_THEME_URI' ) ) {
	define( 'MOON_THEME_URI', get_template_directory_uri() );
}
if ( ! defined( 'MOON_THEME_CORE_DIR' ) ) {
	define( 'MOON_THEME_CORE_DIR', MOON_THEME_DIR . '/inc/core/' );
}
if ( ! defined( 'MOON_THEME_CORE_URL' ) ) {
	define( 'MOON_THEME_CORE_URL', MOON_THEME_URI . '/inc/core/' );
}

require_once MOON_THEME_DIR . '/inc/helpers.php';
require_once MOON_THEME_DIR . '/inc/brand.php';
require_once MOON_THEME_DIR . '/inc/setup.php';
require_once MOON_THEME_DIR . '/inc/enqueue.php';
require_once MOON_THEME_DIR . '/inc/template-functions.php';
require_once MOON_THEME_DIR . '/inc/blog.php';
require_once MOON_THEME_DIR . '/inc/customizer.php';
require_once MOON_THEME_DIR . '/inc/newsletter.php';
require_once MOON_THEME_DIR . '/inc/navigation.php';
require_once MOON_THEME_DIR . '/inc/megamenu.php';
require_once MOON_THEME_DIR . '/inc/legal-pages.php';
require_once MOON_THEME_DIR . '/inc/integrations/woocommerce.php';
require_once MOON_THEME_DIR . '/inc/account.php';
require_once MOON_THEME_DIR . '/inc/auto-setup.php';
require_once MOON_THEME_DIR . '/inc/fashion-catalog-migration.php';
require_once MOON_THEME_DIR . '/inc/cart-ajax.php';
require_once MOON_THEME_DIR . '/inc/ajax-nonce.php';
require_once MOON_THEME_DIR . '/inc/reviews.php';
require_once MOON_THEME_DIR . '/inc/checkout.php';
require_once MOON_THEME_DIR . '/inc/contact.php';
require_once MOON_THEME_DIR . '/inc/live-search.php';
require_once MOON_THEME_DIR . '/inc/seo.php';
require_once MOON_THEME_DIR . '/inc/security.php';
require_once MOON_THEME_DIR . '/inc/performance.php';
require_once MOON_THEME_DIR . '/inc/i18n-fa.php';

/*
 * Phone login (OTP) and the SMS gateway layer live in the theme so the panel can
 * own the provider connection. Payment gateway and checkout guards stay in the
 * MOON Companion plugin.
 */
require_once MOON_THEME_DIR . '/inc/auth/class-moon-sms.php';
require_once MOON_THEME_DIR . '/inc/auth/class-moon-auth.php';
require_once MOON_THEME_DIR . '/inc/auth/class-moon-sms-admin.php';

Moon_Auth::init();
Moon_SMS_Admin::init();

/*
 * Panel, builders, shop layer and compare modules.
 *
 * If the legacy "moon-core" plugin is still active it already provides the
 * same classes; loading them twice would be a fatal error, so the theme backs
 * off and asks the owner to deactivate the old plugin.
 */
if ( defined( 'MOON_CORE_VERSION' ) || class_exists( 'Moon_Core', false ) || function_exists( 'moon_core' ) || function_exists( 'moon_core_boot' ) ) {
	define( 'MOON_LEGACY_PLUGIN_ACTIVE', true );

	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-error"><p><strong>MOON:</strong> ' . esc_html__( 'افزونه قدیمی «MOON Core» هنوز فعال است. آن را غیرفعال و حذف کنید؛ تمام قابلیت‌ها اکنون داخل خود قالب هستند.', 'moon-theme' ) . '</p></div>';
	} );
} else {
	require_once MOON_THEME_CORE_DIR . 'helpers.php';
	require_once MOON_THEME_CORE_DIR . 'class-moon-core.php';

	/**
	 * Boot the core modules early enough for the `init` hooks they register.
	 */
	function moon_theme_boot_core() {
		return Moon_Core::instance();
	}
	add_action( 'after_setup_theme', 'moon_theme_boot_core', 5 );
}

/**
 * Theme activation: register post types, seed the homepage builder, make sure
 * the compare page exists and flush rewrites.
 */
function moon_theme_activate() {
	if ( ! class_exists( 'Moon_Post_Types', false ) ) {
		require_once MOON_THEME_CORE_DIR . 'post-types/class-moon-post-types.php';
	}

	Moon_Post_Types::register();

	if ( ! get_option( 'moon_sections' ) && class_exists( 'Moon_Sections' ) ) {
		update_option( 'moon_sections', Moon_Sections::default_rows() );
	}

	if ( class_exists( 'Moon_Compare' ) ) {
		Moon_Compare::ensure_page();
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'moon_theme_activate' );

/** Seed descriptions for default product categories without overwriting store copy. */
function moon_seed_product_category_descriptions() {
	if ( ! taxonomy_exists( 'product_cat' ) ) { return; }
	$curated = function_exists( 'moon_default_product_category_descriptions' ) ? moon_default_product_category_descriptions() : array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	if ( is_wp_error( $terms ) ) { return; }
	foreach ( $terms as $term ) {
		if ( '' !== trim( (string) $term->description ) ) { continue; }
		$description = isset( $curated[ $term->slug ] ) ? $curated[ $term->slug ] : sprintf(
			/* translators: %s: product category name */
			__( 'در این دسته‌بندی از فروشگاه مون می‌توانید محصولات مرتبط با %s را مشاهده کنید. برای انتخاب بهتر، تصاویر، توضیحات و مشخصات هر محصول را بررسی کنید.', 'moon-theme' ),
			$term->name
		);
		wp_update_term( $term->term_id, 'product_cat', array( 'description' => $description ) );
	}
}
add_action( 'admin_init', 'moon_seed_product_category_descriptions', 30 );

/**
 * Show a notice when the companion plugin is missing, because payments and
 * phone login then do not exist.
 */
function moon_theme_companion_notice() {
	if ( class_exists( 'Moon_Companion' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p><strong>MOON:</strong> ' . esc_html__( 'برای درگاه پرداخت زیبال و ورود با کد پیامکی، افزونه «MOON Companion» را نصب و فعال کنید. بقیه قالب بدون آن هم کار می‌کند.', 'moon-theme' ) . '</p></div>';
}
add_action( 'admin_notices', 'moon_theme_companion_notice' );


/** Display a compact, factual product specification list on single product pages. */
function moon_product_key_features() {
	global $product;
	if ( ! $product instanceof WC_Product ) { return; }
	$features = array();
	foreach ( $product->get_attributes() as $attribute ) {
		$label = wc_attribute_label( $attribute->get_name() );
		if ( $attribute->is_taxonomy() ) {
			$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
			$value = implode( '، ', array_map( 'sanitize_text_field', is_array( $values ) ? $values : array() ) );
		} else {
			$value = implode( '، ', array_map( 'sanitize_text_field', $attribute->get_options() ) );
		}
		if ( $label && $value ) { $features[ sanitize_key( $label ) ] = array( $label, $value ); }
	}
	$categories = wc_get_product_category_list( $product->get_id(), '، ' );
	$stock = $product->is_in_stock() ? __( 'موجود', 'moon-theme' ) : __( 'ناموجود', 'moon-theme' );
	$standard = array(
		'stock' => array( __( 'وضعیت موجودی', 'moon-theme' ), $stock ),
		'product-type' => array( __( 'دسته‌بندی', 'moon-theme' ), wc_get_product_category_list( $product->get_id(), '، ' ) ? wp_strip_all_tags( $categories ) : __( 'محصول فروشگاهی', 'moon-theme' ) ),
		'price' => array( __( 'قیمت ثبت‌شده', 'moon-theme' ), wp_strip_all_tags( $product->get_price_html() ) ),
		'purchase' => array( __( 'وضعیت خرید', 'moon-theme' ), $product->is_purchasable() ? __( 'قابل سفارش', 'moon-theme' ) : __( 'نیازمند بررسی فروشگاه', 'moon-theme' ) ),
	);
	if ( $product->get_sku() ) { $standard['sku'] = array( __( 'شناسه محصول', 'moon-theme' ), $product->get_sku() ); }
	if ( $product->get_weight() ) { $standard['weight'] = array( __( 'وزن', 'moon-theme' ), wc_format_weight( $product->get_weight() ) ); }
	foreach ( $standard as $key => $row ) { if ( ! isset( $features[ $key ] ) ) { $features[ $key ] = $row; } }
	if ( count( $features ) < 5 ) { $features['shipping'] = array( __( 'روش ارسال', 'moon-theme' ), __( 'طبق روش‌های ارسال فعال فروشگاه', 'moon-theme' ) ); }
	if ( count( $features ) < 5 ) { $features['support'] = array( __( 'راهنمای خرید', 'moon-theme' ), __( 'جزئیات بیشتر در توضیحات محصول درج شده است', 'moon-theme' ) ); }
	if ( count( $features ) < 5 ) { $features['delivery'] = array( __( 'ارسال', 'moon-theme' ), __( 'طبق روش‌های ارسال فعال در فروشگاه', 'moon-theme' ) ); }
	$features = array_slice( $features, 0, 8 );
	if ( empty( $features ) ) { return; }
	?>
	<section class="moon-product-features" aria-labelledby="moon-product-features-title"><h2 id="moon-product-features-title"><?php esc_html_e( 'ویژگی‌های محصول', 'moon-theme' ); ?></h2><dl><?php foreach ( $features as $row ) : ?><div><dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd></div><?php endforeach; ?></dl></section>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'moon_product_key_features', 35 );
