<?php
/**
 * Categories section: cards built from the real WooCommerce category tree.
 *
 * Every card comes from a published, non-empty top-level `product_cat` term, so
 * a category added in WooCommerce shows up here without editing the theme.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_cats = moon_woo_category_cards( (int) moon_opt( 'cats_limit', 6 ) );

if ( empty( $moon_cats ) ) {
	return;
}
?>
<section id="categories" class="moon-cats" aria-labelledby="moon-cats-title" style="--moon-cats-fit:<?php echo esc_attr( moon_fit( 'cats_image_fit', 'cover' ) ); ?>;--moon-cats-position:<?php echo esc_attr( moon_pos( 'cats_image_position', 'center' ) ); ?>;--moon-cats-mobile-fit:<?php echo esc_attr( moon_fit( 'cats_mobile_image_fit', 'cover' ) ); ?>">
	<header class="moon-cats__header">
		<span class="moon-eyebrow">MOON COLLECTIONS</span>
		<h2 id="moon-cats-title"><?php esc_html_e( 'دسته‌بندی‌های منتخب', 'moon-theme' ); ?></h2>
		<p><?php esc_html_e( 'برای هر سلیقه، انتخابی دقیق و ماندگار', 'moon-theme' ); ?></p>
	</header>
	<?php foreach ( $moon_cats as $index => $cat ) : ?>
		<?php
		$moon_url  = $cat['url'];
		$moon_alt  = $cat['label'];
		$moon_meta = trim( $cat['label'] . ( $cat['note'] ? ' — ' . $cat['note'] : '' ) );
		$moon_src  = moon_category_image_url( $cat['term_id'], 'moon-card' );
		?>
		<div class="moon-cats__item moon-reveal" style="transition-delay: <?php echo esc_attr( $index * 0.15 ); ?>s;">
			<a class="moon-cats__card" href="<?php echo esc_url( $moon_url ); ?>">
				<?php if ( $moon_src ) : ?>
					<img
						class="moon-cats__image"
						src="<?php echo esc_url( $moon_src ); ?>"
						alt="<?php echo esc_attr( $moon_alt ); ?>"
						width="900"
						height="900"
						loading="lazy"
						decoding="async"
					>
				<?php else : ?>
					<span class="moon-cats__image moon-cats__image--empty" aria-hidden="true"></span>
				<?php endif; ?>
				<span class="moon-cats__shade" aria-hidden="true"></span>
				<span class="moon-cats__foot">
					<span>
						<span class="moon-cats__word" dir="ltr"><?php echo esc_html( $cat['en'] ); ?></span>
						<span class="moon-cats__meta"><?php echo esc_html( $moon_meta ); ?></span>
						<?php if ( $cat['count'] ) : ?>
							<span class="moon-cats__count"><?php echo esc_html( sprintf( /* translators: %s: product count. */ __( '%s محصول', 'moon-theme' ), moon_fa_digits( number_format_i18n( $cat['count'] ) ) ) ); ?></span>
						<?php endif; ?>
					</span>
					<span class="moon-cats__arrow" aria-hidden="true"><?php moon_the_icon( 'arrow-up-left', 18 ); ?></span>
				</span>
			</a>
		</div>
	<?php endforeach; ?>
</section>
