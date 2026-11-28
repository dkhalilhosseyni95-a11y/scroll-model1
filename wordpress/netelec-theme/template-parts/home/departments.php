<?php
/**
 * Department tiles — mirrors the departments section of web/src/pages/Home.tsx.
 *
 * @package Netelec
 */

$netelec_tree = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();

if ( ! $netelec_tree ) {
	return;
}

$netelec_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="section section--departments">
	<div class="container">
		<?php netelec_section_head( 'خرید بر اساس دسته‌بندی', $netelec_shop, 'شش دپارتمان تخصصی، از تجهیزات اکتیو تا ابزار نصب و تست', 'دپارتمان‌ها', 'مشاهده همه' ); ?>

		<div class="cat-tiles">
			<?php foreach ( array_slice( $netelec_tree, 0, 6 ) as $netelec_row ) : ?>
				<?php
				$netelec_term  = $netelec_row['term'];
				$netelec_thumb = (int) get_term_meta( $netelec_term->term_id, 'thumbnail_id', true );
				?>
				<a class="cat-tile" href="<?php echo esc_url( get_term_link( $netelec_term ) ); ?>">
					<span class="cat-tile__media">
						<?php if ( $netelec_thumb ) : ?>
							<?php echo wp_get_attachment_image( $netelec_thumb, 'woocommerce_thumbnail', false, array( 'alt' => $netelec_term->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<?php netelec_icon( netelec_category_icon( $netelec_term->slug ) ); ?>
						<?php endif; ?>
					</span>
					<span class="cat-tile__name"><?php echo esc_html( $netelec_term->name ); ?></span>
					<span class="cat-tile__count"><?php echo esc_html( number_format_i18n( $netelec_term->count ) ); ?> کالا</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
