<?php
/**
 * Homepage: brand directory.
 *
 * @package Netelec
 */

$netelec_brands = netelec_active_brands();

if ( ! $netelec_brands ) {
	return;
}
?>
<section class="section section--brands">
	<div class="container">
		<?php netelec_section_head( netelec_opt( 'brands_title' ), wc_get_page_permalink( 'shop' ) ); ?>
		<ul class="brand-grid">
			<?php foreach ( $netelec_brands as $netelec_brand ) : ?>
				<?php $netelec_accent = netelec_brand_accent( $netelec_brand->slug ); ?>
				<li>
					<a class="brand-card" href="<?php echo esc_url( get_term_link( $netelec_brand ) ); ?>">
						<span class="brand-card__mark" style="--brand-accent: <?php echo esc_attr( $netelec_accent ); ?>"><?php echo esc_html( mb_substr( $netelec_brand->name, 0, 1 ) ); ?></span>
						<strong><?php echo esc_html( $netelec_brand->name ); ?></strong>
						<small><?php echo esc_html( number_format_i18n( $netelec_brand->count ) ); ?> محصول</small>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
