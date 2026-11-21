<?php
/**
 * Catalog data loader and category/spec metadata.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NETELEC_DIR . '/inc/catalog/categories.php';
require_once NETELEC_DIR . '/inc/catalog/brands.php';
require_once NETELEC_DIR . '/inc/catalog/products-a.php';
require_once NETELEC_DIR . '/inc/catalog/products-b.php';
require_once NETELEC_DIR . '/inc/catalog/products-c.php';
require_once NETELEC_DIR . '/inc/catalog/guides.php';

/**
 * All catalog products.
 *
 * @return array
 */
function netelec_catalog_products() {
	return array_merge( netelec_catalog_products_a(), netelec_catalog_products_b(), netelec_catalog_products_c() );
}

/**
 * One product by SKU.
 *
 * @param string $sku SKU.
 * @return array|null
 */
function netelec_catalog_product( $sku ) {
	foreach ( netelec_catalog_products() as $product ) {
		if ( $product['sku'] === $sku ) {
			return $product;
		}
	}
	return null;
}

/**
 * Flat map of subcategory slug => parent slug.
 *
 * @return array
 */
function netelec_catalog_parent_map() {
	$map = array();
	foreach ( netelec_catalog_categories() as $parent ) {
		foreach ( $parent['children'] as $slug => $name ) {
			$map[ $slug ] = $parent['slug'];
		}
	}
	return $map;
}

/**
 * Parent category slug for a subcategory slug.
 *
 * @param string $slug Subcategory slug.
 * @return string
 */
function netelec_catalog_parent_of( $slug ) {
	$map = netelec_catalog_parent_map();
	return isset( $map[ $slug ] ) ? $map[ $slug ] : $slug;
}

/**
 * Parent category row by slug.
 *
 * @param string $slug Slug.
 * @return array|null
 */
function netelec_catalog_category( $slug ) {
	foreach ( netelec_catalog_categories() as $parent ) {
		if ( $parent['slug'] === $slug ) {
			return $parent;
		}
	}
	return null;
}

/**
 * Icon key for a category or subcategory.
 *
 * @param string $slug Term slug.
 * @return string
 */
function netelec_category_icon( $slug ) {
	$parent = netelec_catalog_category( $slug );
	if ( $parent ) {
		return $parent['icon'];
	}

	$parent = netelec_catalog_category( netelec_catalog_parent_of( $slug ) );
	if ( $parent ) {
		return $parent['icon'];
	}

	$icons = array(
		'router'           => 'router',
		'adsl-modem'       => 'router',
		'vdsl-modem'       => 'router',
		'fiber-modem'      => 'fiber',
		'4g-modem'         => 'wifi',
		'5g-modem'         => 'wifi',
		'access-point'     => 'wifi',
		'poe-switch'       => 'switch',
		'patch-cord'       => 'cable',
		'patch-panel'      => 'rack',
		'sfp-module'       => 'fiber',
		'sfp-plus-module'  => 'fiber',
		'qsfp-module'      => 'fiber',
		'nvr'              => 'camera',
		'dvr'              => 'camera',
		'firewall'         => 'shield',
		'cable-tester'     => 'toolbox',
		'wifi-dongle'      => 'wifi',
		'usb-network-card' => 'usb',
	);
	return isset( $icons[ $slug ] ) ? $icons[ $slug ] : 'package';
}

/**
 * Specification fields used by the admin product editor, per parent category.
 *
 * Keys are stable identifiers; labels are shown to the store manager.
 *
 * @return array
 */
function netelec_spec_schema() {
	return array(
		'network-equipment' => array(
			'گروه'   => 'مشخصات فنی',
			'fields' => array(
				'cpu'            => 'پردازنده',
				'ram'            => 'حافظه RAM',
				'ethernet_ports' => 'تعداد پورت Ethernet',
				'port_speed'     => 'سرعت پورت',
				'wifi_standard'  => 'استاندارد وای‌فای',
				'wifi_bands'     => 'باند فرکانسی',
				'wifi_speed'     => 'حداکثر سرعت بی‌سیم',
				'antennas'       => 'تعداد و نوع آنتن',
				'wan_lan'        => 'WAN/LAN',
				'os'             => 'سیستم‌عامل',
				'power'          => 'ورودی برق',
			),
		),
		'switches'          => array(
			'گروه'   => 'مشخصات سوئیچ',
			'fields' => array(
				'ports'             => 'تعداد پورت',
				'port_speed'        => 'سرعت پورت',
				'poe'               => 'پشتیبانی PoE',
				'poe_budget'        => 'بودجه توان PoE',
				'layer'             => 'لایه (L2/L3)',
				'switching_capacity' => 'ظرفیت سوئیچینگ',
				'mac_table'         => 'جدول MAC',
				'management'        => 'قابلیت مدیریت',
				'rackmount'         => 'قابلیت رک‌مونت',
			),
		),
		'passive-network'   => array(
			'گروه'   => 'مشخصات کابل',
			'fields' => array(
				'category'    => 'رده کابل',
				'conductor'   => 'جنس هادی',
				'awg'         => 'سایز AWG',
				'shielding'   => 'نوع شیلد',
				'length'      => 'طول',
				'bandwidth'   => 'پهنای باند',
				'install'     => 'نوع نصب',
			),
		),
		'fiber'             => array(
			'گروه'   => 'مشخصات فیبر نوری',
			'fields' => array(
				'connector'     => 'نوع کانکتور',
				'mode'          => 'نوع فیبر',
				'wavelength'    => 'طول موج',
				'distance'      => 'برد انتقال',
				'data_rate'     => 'سرعت داده',
				'compatibility' => 'سازگاری',
			),
		),
		'racks'             => array(
			'گروه'   => 'مشخصات مکانیکی',
			'fields' => array(
				'height_u'   => 'ارتفاع (U)',
				'dimensions' => 'ابعاد',
				'depth'      => 'عمق',
				'mounting'   => 'نوع نصب',
				'material'   => 'جنس بدنه',
			),
		),
		'cctv'              => array(
			'گروه'   => 'مشخصات دوربین',
			'fields' => array(
				'resolution'  => 'رزولوشن',
				'lens'        => 'لنز',
				'night_vision' => 'دید در شب',
				'compression' => 'فشرده‌سازی',
				'protection'  => 'درجه حفاظت',
				'channels'    => 'تعداد کانال',
				'hdd'         => 'تعداد هارد',
				'poe'         => 'PoE',
			),
		),
		'security'          => array(
			'گروه'   => 'مشخصات امنیتی',
			'fields' => array(
				'ports'      => 'تعداد پورت',
				'throughput' => 'توان عبوری',
				'features'   => 'قابلیت‌های امنیتی',
				'management' => 'مدیریت',
				'form'       => 'فرم فاکتور',
			),
		),
		'tools'             => array(
			'گروه'   => 'مشخصات ابزار',
			'fields' => array(
				'tool_type'  => 'نوع ابزار',
				'connectors' => 'کانکتورهای پشتیبانی‌شده',
				'material'   => 'جنس',
			),
		),
		'computers'         => array(
			'گروه'   => 'مشخصات اتصال',
			'fields' => array(
				'interface'     => 'رابط',
				'port'          => 'پورت شبکه',
				'speed'         => 'سرعت',
				'compatibility' => 'سازگاری',
			),
		),
	);
}

/**
 * Attribute filters shown for each parent category.
 *
 * @return array
 */
function netelec_filter_attributes() {
	return array(
		'network-equipment' => array( 'pa_port-count', 'pa_port-speed', 'pa_wifi-standard', 'pa_poe' ),
		'switches'          => array( 'pa_port-count', 'pa_port-speed', 'pa_poe', 'pa_management' ),
		'passive-network'   => array( 'pa_cable-category', 'pa_form-factor' ),
		'fiber'             => array( 'pa_fiber-connector', 'pa_fiber-mode', 'pa_port-speed' ),
		'racks'             => array( 'pa_rack-size', 'pa_form-factor' ),
		'cctv'              => array( 'pa_poe', 'pa_form-factor' ),
		'security'          => array( 'pa_port-speed', 'pa_form-factor' ),
		'computers'         => array( 'pa_port-speed', 'pa_wifi-standard' ),
	);
}

/**
 * Sort options for the shop toolbar.
 *
 * @return array
 */
function netelec_sort_options() {
	return array(
		'menu_order' => 'پیش‌فرض',
		'date'       => 'جدیدترین',
		'popularity' => 'پرفروش‌ترین',
		'price'      => 'ارزان‌ترین',
		'price-desc' => 'گران‌ترین',
		'discount'   => 'بیشترین تخفیف',
	);
}
