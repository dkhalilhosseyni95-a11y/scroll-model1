<?php
/**
 * Category carousel above the product toolbar.
 *
 * - Shop page: the store's real top-level categories.
 * - Category archive: that category's subcategories; for a leaf category its
 *   siblings, so the shopper can keep browsing sideways.
 * - Nothing to show: nothing is printed, so no empty gap is left behind.
 *
 * Every card links to the real WooCommerce archive (get_term_link).
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! moon_is_woo() || ! taxonomy_exists( 'product_cat' ) ) {
	return;
}

if ( class_exists( 'Moon_Settings' ) && ! Moon_Settings::get( 'category_strip', '1' ) ) {
	return;
}

$moon_show_images = ! class_exists( 'Moon_Settings' ) || Moon_Settings::get( 'category_strip_images', '1' );
$moon_current     = is_product_category() ? get_queried_object() : null;
$moon_parent      = $moon_current instanceof WP_Term ? (int) $moon_current->term_id : 0;
$moon_exclude     = array_filter( array( (int) get_option( 'default_product_cat' ) ) );

$moon_args = array(
	'taxonomy'   => 'product_cat',
	'parent'     => $moon_parent,
	'hide_empty' => true,
	'exclude'    => $moon_exclude,
	'orderby'    => 'menu_order',
	'order'      => 'ASC',
	'number'     => 24,
);

$moon_terms = get_terms( $moon_args );

// Leaf category: offer its siblings instead.
if ( ( is_wp_error( $moon_terms ) || ! $moon_terms ) && $moon_current instanceof WP_Term && $moon_current->parent ) {
	$moon_args['parent'] = (int) $moon_current->parent;
	$moon_terms          = get_terms( $moon_args );
}

if ( is_wp_error( $moon_terms ) || ! $moon_terms ) {
	return;
}

$moon_label = $moon_current instanceof WP_Term && $moon_parent ? __( 'زیردسته‌ها', 'moon-theme' ) : __( 'دسته‌بندی محصولات', 'moon-theme' );
?>
<nav class="moon-catcar" aria-label="<?php echo esc_attr( $moon_label ); ?>" data-moon-catcar>
	<button type="button" class="moon-catcar__arrow moon-catcar__arrow--prev" data-moon-catcar-prev aria-label="<?php esc_attr_e( 'قبلی', 'moon-theme' ); ?>" hidden>
		<?php moon_the_icon( 'chevron-right', 18 ); ?>
	</button>

	<ul class="moon-catcar__track" data-moon-catcar-track>
		<?php
		foreach ( $moon_terms as $moon_term ) :
			$moon_link = get_term_link( $moon_term );

			if ( is_wp_error( $moon_link ) ) {
				continue;
			}

			$moon_thumb  = (int) get_term_meta( $moon_term->term_id, 'thumbnail_id', true );
			$moon_active = $moon_current instanceof WP_Term && (int) $moon_current->term_id === (int) $moon_term->term_id;
			?>
			<li class="moon-catcar__item">
				<a class="moon-catcar__card<?php echo $moon_active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $moon_link ); ?>"<?php echo $moon_active ? ' aria-current="page"' : ''; ?>>
					<?php if ( $moon_show_images ) : ?>
						<span class="moon-catcar__media">
							<?php if ( $moon_thumb ) : ?>
								<?php echo wp_get_attachment_image( $moon_thumb, 'moon-card', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $moon_term->name ) ); ?>
							<?php else : ?>
								<span class="moon-catcar__initial" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $moon_term->name, 0, 1 ) : substr( $moon_term->name, 0, 1 ) ); ?></span>
							<?php endif; ?>
						</span>
					<?php endif; ?>
					<span class="moon-catcar__name"><?php echo esc_html( $moon_term->name ); ?></span>
					<span class="moon-catcar__count">
						<?php
						echo esc_html( sprintf(
							/* translators: %s: number of products. */
							__( '%s محصول', 'moon-theme' ),
							moon_fa_digits( number_format_i18n( (int) $moon_term->count ) )
						) );
						?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<button type="button" class="moon-catcar__arrow moon-catcar__arrow--next" data-moon-catcar-next aria-label="<?php esc_attr_e( 'بعدی', 'moon-theme' ); ?>" hidden>
		<?php moon_the_icon( 'chevron-left', 18 ); ?>
	</button>
</nav>
