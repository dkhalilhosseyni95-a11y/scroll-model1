<?php
/**
 * Featured products rail.
 *
 * @package Netelec
 */

$netelec_products = netelec_products(
	array(
		'featured' => true,
		'limit'    => 6,
	)
);

if ( ! $netelec_products ) {
	return;
}

$netelec_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="section section--flat">
	<div class="container">
		<?php netelec_section_head( 'پیشنهاد ویژه نت‌الک', $netelec_shop, 'مدل‌هایی که بیشترین تناسب را با نیاز پروژه‌های شبکه دارند', 'انتخاب کارشناسان', 'همه محصولات' ); ?>
		<?php netelec_render_product_grid( $netelec_products ); ?>
	</div>
</section>
