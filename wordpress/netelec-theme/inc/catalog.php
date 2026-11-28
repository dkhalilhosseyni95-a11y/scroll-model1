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
    // Exactly 24 products: 6 departments × 2 subcategories × 2 products.
    // Branded products use manufacturer model numbers; generic stock items are
    // explicitly identified as standard/non-branded catalogue specifications.
    $selection = array(
        'MT-HAP-AX2'       => 'routers-modems',
        'TP-AX55'          => 'routers-modems',
        'TP-SG2210P'       => 'switches-access-points',
        'TP-EAP610'        => 'switches-access-points',
        'NC-CAT6-305'      => 'cables-connectors',
        'NC-PANEL-24'      => 'cables-connectors',
        'NC-RACK-42U'      => 'racks-accessories',
        'NC-RACK-9U'       => 'racks-accessories',
        'NC-SFP-1G'        => 'fiber-modules',
        'TP-MC220L'        => 'fiber-modules',
        'NC-FIBER-LC3'     => 'fiber-cables-connectors',
        'NC-PIGTAIL-SC'    => 'fiber-cables-connectors',
        'HK-1043G2-I'      => 'ip-cameras',
        'DH-HFW2431T'      => 'ip-cameras',
        'HK-NVR-7608'      => 'recording-systems',
        'HK-DVR-7208'      => 'recording-systems',
        'FT-FG40F'         => 'firewalls',
        'FT-FG60F'         => 'firewalls',
        'TP-ER605'         => 'secure-gateways',
        'MT-RB4011'        => 'secure-gateways',
        'NC-TESTER'        => 'network-testing',
        'NC-OPM'           => 'network-testing',
        'NC-TOOL-CRIMP'    => 'installation-tools',
        'NC-TOOL-PUNCH'    => 'installation-tools',
    );

    $all = array_merge( netelec_catalog_products_a(), netelec_catalog_products_b(), netelec_catalog_products_c() );
    $by_sku = array();
    foreach ( $all as $product ) {
        if ( ! isset( $selection[ $product['sku'] ] ) ) {
            continue;
        }
        $product['cat'] = $selection[ $product['sku'] ];
        $product['warranty'] = 'مدت و شرایط گارانتی طبق برچسب و فاکتور فروشنده';

        // Manufacturer references: only model-specific official pages/datasheets.
        $sources = array(
            'MT-HAP-AX2'  => 'https://mikrotik.com/product/hap_ax2',
            'TP-AX55'     => 'https://www.tp-link.com/us/home-networking/wifi-router/archer-ax55/',
            'TP-SG2210P'  => 'https://static.tp-link.com/upload/product-overview/2026/202606/20260602/SG2210P_V5.30_datasheet.pdf',
            'TP-EAP610'   => 'https://www.tp-link.com/us/business-networking/ceiling-mount-access-point/eap610/v2/',
            'TP-MC220L'   => 'https://www.tp-link.com/us/business-networking/accessory/mc220l/v1/',
            'HK-1043G2-I' => 'https://assets.hikvision.com/prd/normal/all/doc/m000062013/DS-2CD1043G2-IUF_Datasheet_20260410.pdf',
            'DH-HFW2431T' => 'https://www.dahuasecurity.com/asset/upload/uploads/soft/20210414/DH-IPC-HFW2431T-AS-S2_datasheet_20201204.pdf',
            'HK-DOME-2143'=> 'https://assets.hikvision.com/prd/normal/all/doc/sm000058940/DS-2CD2143G2-I_Datasheet_20251021.pdf',
            'HK-NVR-7608' => 'https://assets.hikvision.com/prd/public/all/doc/m000043527/Datasheet-of-DS-7608NI-K1_8P-NVRD_V4.71.200_20221031.pdf',
            'HK-DVR-7208' => 'https://us-legacy.hikvision.com/sites/default/files/data_sheet/thd_ds-72xxhqhi-kx_series_091020na.pdf',
            'FT-FG40F'    => 'https://www.fortinet.com/content/dam/fortinet/assets/data-sheets/fortigate-fortiwifi-40f-series.pdf',
            'FT-FG60F'    => 'https://www.fortinet.com/content/dam/fortinet/assets/data-sheets/fortigate-fortiwifi-60f-series.pdf',
            'TP-ER605'    => 'https://static.tp-link.com/upload/product-overview/2026/202611/20261106/ER605%28UN%292.30_Datasheet.pdf',
            'MT-RB4011'   => 'https://mikrotik.com/product/rb4011igs_rm',
        );
        if ( isset( $sources[ $product['sku'] ] ) ) {
            $product['source_url'] = $sources[ $product['sku'] ];
        } else {
            $product['source_url'] = '';
            $product['generic_note'] = 'کالای عمومی بدون برند؛ مشخصات درج‌شده نمایه فنی این رده کالا است و باید با سری و مشخصات تأمین‌کننده نهایی تطبیق داده شود.';
        }

        // Attribute corrections and richer shop filters for the selected range.
        $attribute_overrides = array(
            'FT-FG40F' => array( 'pa_port-count' => array( '۵' ), 'pa_port-speed' => array( '1Gbps' ), 'pa_form-factor' => array( 'Desktop' ) ),
            'TP-AX55' => array( 'pa_port-count' => array( '۵' ) ),
            'HK-1043G2-I' => array( 'pa_poe' => array( 'دارد' ), 'pa_form-factor' => array( 'Bullet' ), 'pa_camera-resolution' => array( '4MP' ) ),
            'DH-HFW2431T' => array( 'pa_poe' => array( 'دارد' ), 'pa_form-factor' => array( 'Bullet' ), 'pa_camera-resolution' => array( '4MP' ) ),
            'HK-DOME-2143' => array( 'pa_poe' => array( 'دارد' ), 'pa_form-factor' => array( 'Dome' ), 'pa_camera-resolution' => array( '4MP' ) ),
            'HK-NVR-7608' => array( 'pa_form-factor' => array( 'Desktop' ), 'pa_recording-channels' => array( '۸ کانال' ) ),
            'HK-DVR-7208' => array( 'pa_form-factor' => array( 'Desktop' ), 'pa_recording-channels' => array( '۸ کانال' ) ),
            'NC-TESTER' => array( 'pa_tool-type' => array( 'تستر کابل' ) ),
            'NC-OPM' => array( 'pa_tool-type' => array( 'توان‌سنج نوری' ) ),
            'NC-TOOL-CRIMP' => array( 'pa_tool-type' => array( 'آچار سوکت‌زن' ) ),
            'NC-TOOL-PUNCH' => array( 'pa_tool-type' => array( 'ابزار پانچ' ) ),
        );
        if ( isset( $attribute_overrides[ $product['sku'] ] ) ) {
            $product['attrs'] = array_merge( isset( $product['attrs'] ) ? $product['attrs'] : array(), $attribute_overrides[ $product['sku'] ] );
        }

        $by_sku[ $product['sku'] ] = $product;
    }

    $ordered = array();
    foreach ( $selection as $sku => $category ) {
        if ( isset( $by_sku[ $sku ] ) ) {
            $ordered[] = $by_sku[ $sku ];
        }
    }
    return $ordered;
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
        'routers-modems' => 'router',
        'switches-wireless' => 'switch',
        'switches-access-points' => 'switch',
        'cables-connectors' => 'cable',
        'racks-accessories' => 'rack',
        'fiber-modules' => 'fiber',
        'fiber-cables-connectors' => 'fiber',
        'network-testing' => 'toolbox',
        'installation-tools' => 'toolbox',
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
                'ports'          => 'تعداد پورت سوئیچ',
                'poe'            => 'پشتیبانی PoE',
                'poe_budget'     => 'بودجه توان PoE',
                'layer'          => 'لایه سوئیچ',
                'management'     => 'قابلیت مدیریت',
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
                'height_u'    => 'ارتفاع رک (U)',
                'dimensions' => 'ابعاد رک',
                'mounting'    => 'نوع نصب رک',
                'material'    => 'جنس بدنه',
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
        'network-equipment' => array( 'pa_port-count', 'pa_port-speed', 'pa_wifi-standard', 'pa_poe', 'pa_management' ),
        'passive-network'   => array( 'pa_cable-category', 'pa_form-factor', 'pa_rack-size' ),
        'fiber'             => array( 'pa_fiber-connector', 'pa_fiber-mode', 'pa_port-speed' ),
        'cctv'              => array( 'pa_camera-resolution', 'pa_recording-channels', 'pa_poe', 'pa_form-factor' ),
        'network-security'  => array( 'pa_port-count', 'pa_port-speed', 'pa_poe', 'pa_form-factor' ),
        'tools'             => array( 'pa_tool-type', 'pa_form-factor' ),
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
