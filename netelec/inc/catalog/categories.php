<?php
/**
 * Catalog taxonomy: the store's category tree.
 *
 * Slugs are English for SEO-friendly URLs; labels are the storefront's
 * Persian names. `icon` refers to an icon in inc/template-tags.php.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parent categories and their subcategories.
 *
 * @return array
 */
function netelec_catalog_categories() {
	return array(
		array(
			'slug'        => 'network-equipment',
			'name'        => 'تجهیزات شبکه',
			'icon'        => 'wifi',
			'description' => 'روتر، مودم، اکسس پوینت و تجهیزات بی‌سیم برای راه‌اندازی شبکه خانگی و سازمانی.',
			'children'    => array(
				'router'              => 'روتر و مسیریاب',
				'adsl-modem'          => 'مودم ADSL',
				'vdsl-modem'          => 'مودم VDSL',
				'fiber-modem'         => 'مودم فیبر نوری',
				'4g-modem'            => 'مودم سیم‌کارتی 4G',
				'5g-modem'            => 'مودم 5G',
				'access-point'        => 'اکسس پوینت',
				'network-extender'    => 'توسعه‌دهنده شبکه',
				'wireless-equipment'  => 'تجهیزات وایرلس',
				'wireless-radio'      => 'رادیو وایرلس',
				'network-antenna'     => 'آنتن شبکه',
				'wireless-controller' => 'کنترلر وایرلس',
			),
		),
		array(
			'slug'        => 'switches',
			'name'        => 'سوئیچ شبکه',
			'icon'        => 'switch',
			'description' => 'سوئیچ مدیریتی و غیرمدیریتی، PoE و صنعتی برای هر اندازه شبکه.',
			'children'    => array(
				'unmanaged-switch'  => 'سوئیچ غیرمدیریتی',
				'managed-switch'    => 'سوئیچ مدیریتی',
				'poe-switch'        => 'سوئیچ PoE',
				'industrial-switch' => 'سوئیچ صنعتی',
				'rackmount-switch'  => 'سوئیچ رکمونت',
				'layer2-switch'     => 'سوئیچ لایه ۲',
				'layer3-switch'     => 'سوئیچ لایه ۳',
				'fiber-switch'      => 'سوئیچ فیبر نوری',
			),
		),
		array(
			'slug'        => 'passive-network',
			'name'        => 'تجهیزات پسیو شبکه',
			'icon'        => 'cable',
			'description' => 'کابل، پچ کورد، پچ پنل، کیستون و زیرساخت کابل‌کشی شبکه.',
			'children'    => array(
				'network-cable'   => 'کابل شبکه',
				'cat5e-cable'     => 'کابل Cat5e',
				'cat6-cable'      => 'کابل Cat6',
				'cat6a-cable'     => 'کابل Cat6a',
				'fiber-cable'     => 'کابل فیبر نوری',
				'patch-cord'      => 'پچ کورد',
				'patch-panel'     => 'پچ پنل',
				'keystone'        => 'کیستون',
				'network-outlet'  => 'پریز شبکه',
				'rj45-connector'  => 'سوکت RJ45',
				'cable-trunking'  => 'ترانکینگ',
				'duct'            => 'داکت',
				'network-box'     => 'باکس شبکه',
			),
		),
		array(
			'slug'        => 'active-network',
			'name'        => 'تجهیزات اکتیو شبکه',
			'icon'        => 'server',
			'description' => 'کارت شبکه، سرور، ذخیره‌سازی NAS، فایروال سخت‌افزاری و مبدل‌ها.',
			'children'    => array(
				'network-card'       => 'کارت شبکه',
				'server'             => 'سرور',
				'nas-storage'        => 'تجهیزات ذخیره‌سازی NAS',
				'hardware-firewall'  => 'فایروال سخت‌افزاری',
				'network-gateway'    => 'گیت‌وی شبکه',
				'network-converter'  => 'مبدل شبکه',
				'fiber-converter'    => 'مبدل فیبر نوری',
				'network-management' => 'تجهیزات مدیریت شبکه',
			),
		),
		array(
			'slug'        => 'racks',
			'name'        => 'رک و متعلقات',
			'icon'        => 'rack',
			'description' => 'رک ایستاده، دیواری و Outdoor همراه با سینی، فن و پاور ماژول.',
			'children'    => array(
				'floor-rack'      => 'رک ایستاده',
				'wall-rack'       => 'رک دیواری',
				'outdoor-rack'    => 'رک Outdoor',
				'rack-shelf'      => 'سینی رک',
				'rack-fan'        => 'فن رک',
				'power-module'    => 'پاور ماژول',
				'rack-accessories' => 'متعلقات رک',
				'rack-screws'     => 'پیچ و مهره رک',
			),
		),
		array(
			'slug'        => 'fiber',
			'name'        => 'تجهیزات فیبر نوری',
			'icon'        => 'fiber',
			'description' => 'ماژول SFP، پچ کورد فیبر، اسپلیتر، دستگاه فیوژن و ابزار تست فیبر.',
			'children'    => array(
				'sfp-module'      => 'ماژول SFP',
				'sfp-plus-module' => 'ماژول SFP+',
				'qsfp-module'     => 'ماژول QSFP',
				'fiber-patch-cord' => 'پچ کورد فیبر',
				'pigtail'         => 'پیگتیل',
				'fiber-adapter'   => 'آداپتور فیبر',
				'fiber-connector' => 'کانکتور فیبر',
				'splitter'        => 'اسپلیتر',
				'fusion-splicer'  => 'دستگاه فیوژن',
				'fiber-tester'    => 'تستر فیبر نوری',
			),
		),
		array(
			'slug'        => 'cctv',
			'name'        => 'دوربین و نظارت تصویری',
			'icon'        => 'camera',
			'description' => 'دوربین IP، دستگاه NVR و DVR، سوئیچ PoE دوربین و تجهیزات انتقال تصویر.',
			'children'    => array(
				'ip-camera'          => 'دوربین IP',
				'network-camera'     => 'دوربین تحت شبکه',
				'nvr'                => 'دستگاه NVR',
				'dvr'                => 'دستگاه DVR',
				'cctv-poe-switch'    => 'سوئیچ PoE دوربین',
				'cctv-cable'         => 'کابل و متعلقات دوربین',
				'video-transmission' => 'تجهیزات انتقال تصویر',
			),
		),
		array(
			'slug'        => 'security',
			'name'        => 'تجهیزات امنیت شبکه',
			'icon'        => 'shield',
			'description' => 'فایروال، روتر امنیتی، VPN، کنترل دسترسی و تجهیزات مانیتورینگ.',
			'children'    => array(
				'firewall'            => 'فایروال',
				'security-router'     => 'روترهای امنیتی',
				'vpn-equipment'       => 'تجهیزات VPN',
				'access-control'      => 'سیستم کنترل دسترسی',
				'monitoring-equipment' => 'تجهیزات مانیتورینگ',
				'utm'                 => 'تجهیزات UTM',
			),
		),
		array(
			'slug'        => 'tools',
			'name'        => 'ابزار و تست شبکه',
			'icon'        => 'toolbox',
			'description' => 'تستر کابل و فیبر، پانچ، آچار سوکت‌زن و ابزار نصب و عیب‌یابی شبکه.',
			'children'    => array(
				'cable-tester'        => 'تستر کابل شبکه',
				'fiber-tester-tool'   => 'تستر فیبر نوری',
				'punch-down-tool'     => 'پانچ شبکه',
				'crimping-tool'       => 'آچار سوکت‌زن',
				'wire-stripper'       => 'سیم لخت‌کن',
				'fusion-tool'         => 'ابزار فیوژن',
				'network-install-tool' => 'ابزار نصب شبکه',
				'troubleshooting'     => 'تجهیزات عیب‌یابی',
			),
		),
		array(
			'slug'        => 'computers',
			'name'        => 'کامپیوتر و لوازم جانبی',
			'icon'        => 'monitor',
			'description' => 'کارت شبکه USB، دانگل وای‌فای، آداپتور، هاب و لوازم جانبی کامپیوتر.',
			'children'    => array(
				'usb-network-card'    => 'کارت شبکه USB',
				'wifi-dongle'         => 'دانگل وای‌فای',
				'network-adapter'     => 'آداپتور شبکه',
				'usb-cable'           => 'کابل USB',
				'hub-adapter'         => 'هاب و مبدل',
				'computer-accessories' => 'تجهیزات جانبی کامپیوتر',
			),
		),
	);
}
