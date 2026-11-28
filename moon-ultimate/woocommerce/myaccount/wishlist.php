<?php
/**
 * Wishlist endpoint content (My Account → علاقه‌مندی‌ها).
 *
 * @package Moon_Theme
 *
 * @var array $args Template arguments: ids.
 */

defined( 'ABSPATH' ) || exit;

$moon_ids      = isset( $args['ids'] ) ? (array) $args['ids'] : array();
$moon_products = array();

foreach ( $moon_ids as $moon_id ) {
	$moon_product = wc_get_product( $moon_id );

	if ( $moon_product && $moon_product->is_visible() ) {
		$moon_products[] = $moon_product;
	}
}

$moon_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="moon-wishpage" aria-labelledby="moon-wishpage-title">
	<header class="moon-wishpage__head">
		<h2 id="moon-wishpage-title" class="moon-account__heading"><?php esc_html_e( 'علاقه‌مندی‌ها', 'moon-theme' ); ?></h2>
		<p class="moon-wishpage__lead">
			<?php
			printf(
				/* translators: %s: number of saved products. */
				esc_html( _n( '%s محصول ذخیره شده است.', '%s محصول ذخیره شده است.', count( $moon_products ), 'moon-theme' ) ),
				esc_html( number_format_i18n( count( $moon_products ) ) )
			);
			?>
		</p>
	</header>

	<?php if ( $moon_products ) : ?>
		<ul class="products moon-wishpage__grid">
			<?php foreach ( $moon_products as $moon_item ) : ?>
				<li <?php wc_product_class( '', $moon_item ); ?>>
					<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $moon_item ) ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<div class="moon-empty">
			<?php moon_the_icon( 'heart', 28 ); ?>
			<p><?php esc_html_e( 'هنوز محصولی را نشان نکرده‌اید. با زدن آیکون قلب روی هر محصول، آن را اینجا ذخیره کنید.', 'moon-theme' ); ?></p>
			<a class="moon-btn moon-btn--dark" href="<?php echo esc_url( $moon_shop_url ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'moon-theme' ); ?></a>
		</div>
	<?php endif; ?>
</section>
