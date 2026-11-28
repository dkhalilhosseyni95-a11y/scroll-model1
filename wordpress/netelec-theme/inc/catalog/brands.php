<?php
/**
 * Brand directory used by the mega menu and the catalog seeder.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brands sold in the store.
 *
 * @return array
 */
function netelec_catalog_brands() {
	return array(
		'mikrotik'  => array(
			'name'        => 'MikroTik',
			'accent'      => '#1E6F5C',
			'description' => 'ساخت لتونی؛ روتر، سوئیچ و تجهیزات بی‌سیم با سیستم‌عامل RouterOS.',
		),
		'tp-link'   => array(
			'name'        => 'TP-Link',
			'accent'      => '#0FA3A3',
			'description' => 'یکی از پرفروش‌ترین برندهای تجهیزات شبکه خانگی و اداری.',
		),
		'cisco'     => array(
			'name'        => 'Cisco',
			'accent'      => '#1BA0D7',
			'description' => 'سوئیچ و تجهیزات شبکه سازمانی با پشتیبانی و پایداری بالا.',
		),
		'ubiquiti'  => array(
			'name'        => 'Ubiquiti',
			'accent'      => '#0559C9',
			'description' => 'اکسس پوینت و تجهیزات UniFi برای شبکه‌های بی‌سیم حرفه‌ای.',
		),
		'd-link'    => array(
			'name'        => 'D-Link',
			'accent'      => '#0075C9',
			'description' => 'مودم، سوئیچ و تجهیزات شبکه خانگی و کوچک.',
		),
		'tenda'     => array(
			'name'        => 'Tenda',
			'accent'      => '#E4002B',
			'description' => 'روتر و تجهیزات بی‌سیم مقرون‌به‌صرفه برای مصارف خانگی.',
		),
		'asus'      => array(
			'name'        => 'ASUS',
			'accent'      => '#1A1A1A',
			'description' => 'روترهای بی‌سیم با تمرکز بر پهنای باند، پایداری و امکانات نرم‌افزاری.',
		),
		'huawei'    => array(
			'name'        => 'Huawei',
			'accent'      => '#C8102E',
			'description' => 'مودم‌های فیبر نوری، 4G و 5G و تجهیزات دسترسی.',
		),
		'ruijie'    => array(
			'name'        => 'Ruijie',
			'accent'      => '#0057B8',
			'description' => 'تجهیزات شبکه سازمانی و سوئیچ‌های مقرون‌به‌صرفه.',
		),
		'hpe'       => array(
			'name'        => 'HPE',
			'accent'      => '#01A982',
			'description' => 'سوئیچ و زیرساخت شبکه سازمانی Aruba و HPE.',
		),
		'dell'      => array(
			'name'        => 'Dell',
			'accent'      => '#007DB8',
			'description' => 'سرور و ذخیره‌سازی سازمانی.',
		),
		'hikvision' => array(
			'name'        => 'Hikvision',
			'accent'      => '#C7000B',
			'description' => 'دوربین مداربسته، NVR و DVR.',
		),
		'dahua'     => array(
			'name'        => 'Dahua',
			'accent'      => '#003C7D',
			'description' => 'دوربین و دستگاه‌های ضبط تصویر تحت شبکه.',
		),
		'grandstream' => array(
			'name'        => 'Grandstream',
			'accent'      => '#7A1FA2',
			'description' => 'اکسس پوینت، VoIP و تجهیزات کنترل دسترسی.',
		),
		'fortinet'  => array(
			'name'        => 'Fortinet',
			'accent'      => '#DA291C',
			'description' => 'فایروال و تجهیزات امنیت شبکه سازمانی.',
		),
		'synology'  => array(
			'name'        => 'Synology',
			'accent'      => '#2C6E9E',
			'description' => 'ذخیره‌سازی شبکه (NAS) و راهکارهای پشتیبان‌گیری.',
		),
		'zyxel'     => array(
			'name'        => 'Zyxel',
			'accent'      => '#00539B',
			'description' => 'مودم، فایروال و تجهیزات شبکه.',
		),
	);
}
