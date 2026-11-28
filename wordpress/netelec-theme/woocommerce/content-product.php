<?php
/**
 * Product inside a WooCommerce loop — renders the shared storefront card.
 *
 * @package Netelec
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( '', $product ); ?>>
	<?php netelec_render_product_card( $product ); ?>
</li>
