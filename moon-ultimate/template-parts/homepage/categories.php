<?php
/**
 * Categories section: collection cards managed in the MOON panel.
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

$moon_cats = moon_rows( 'cats_items', moon_default_category_cards() );

if ( empty( $moon_cats ) ) {
	return;
}
?>
<section id="categories" class="moon-cats">
	<?php foreach ( $moon_cats as $index => $cat ) : ?>
		<?php
		$moon_url = moon_link( isset( $cat['url'] ) ? $cat['url'] : '', moon_shop_url() );
		$moon_alt = isset( $cat['label'] ) ? $cat['label'] : '';
		$moon_meta = trim( ( isset( $cat['label'] ) ? $cat['label'] : '' ) . ' — ' . ( isset( $cat['note'] ) ? $cat['note'] : '' ), ' —' );
		?>
		<div class="moon-cats__item moon-reveal" style="transition-delay: <?php echo esc_attr( $index * 0.15 ); ?>s;">
			<a class="moon-cats__card" href="<?php echo esc_url( $moon_url ); ?>">
				<?php
				moon_image_from_id(
					isset( $cat['image'] ) ? $cat['image'] : 0,
					isset( $cat['file'] ) ? $cat['file'] : 'women.jpg',
					'moon-card',
					array(
						'alt'    => $moon_alt,
						'width'  => 896,
						'height' => 1200,
					)
				);
				?>
				<span class="moon-cats__shade" aria-hidden="true"></span>
				<span class="moon-cats__issue">
					<span class="moon-eyebrow" dir="ltr"><?php echo esc_html( 'Issue 0' . ( $index + 1 ) ); ?></span>
					<span class="moon-eyebrow" dir="ltr">AW26</span>
				</span>
				<span class="moon-cats__foot">
					<span>
						<span class="moon-cats__word" dir="ltr"><?php echo esc_html( isset( $cat['en'] ) ? $cat['en'] : '' ); ?></span>
						<span class="moon-cats__meta"><?php echo esc_html( $moon_meta ); ?></span>
					</span>
					<span class="moon-cats__arrow" aria-hidden="true"><?php moon_the_icon( 'arrow-up-left', 18 ); ?></span>
				</span>
			</a>
		</div>
	<?php endforeach; ?>
</section>
