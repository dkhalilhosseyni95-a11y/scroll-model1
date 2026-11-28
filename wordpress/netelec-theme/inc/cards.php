<?php
/**
 * Product card + product grid, shared by the homepage rails, the shop archive
 * and every other loop. Markup mirrors web/src/components/ProductCard.tsx.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is this a price/stock inquiry product (no verified retail price)?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function netelec_is_quote_product( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return false;
	}

	return (bool) get_post_meta( $product->get_id(), '_netelec_quote_price', true ) && '' === $product->get_price();
}

/**
 * Up to two technical values for the card chip row.
 *
 * @param WC_Product $product Product.
 * @return string[]
 */
function netelec_product_card_specs( $product ) {
	$specs = array();

	foreach ( $product->get_attributes() as $attribute ) {
		if ( count( $specs ) >= 2 ) {
			break;
		}

		if ( ! $attribute->get_visible() ) {
			continue;
		}

		if ( $attribute->is_taxonomy() ) {
			$terms = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
			$value = $terms ? implode( '، ', array_slice( $terms, 0, 2 ) ) : '';
		} else {
			$value = implode( '، ', (array) $attribute->get_options() );
		}

		$value = trim( wp_strip_all_tags( (string) $value ) );
		if ( '' === $value ) {
			continue;
		}

		$label = wc_attribute_label( $attribute->get_name(), $product );
		$specs[] = $label ? $label . ': ' . $value : $value;
	}

	return $specs;
}

/**
 * Render one product card.
 *
 * @param WC_Product $product Product.
 */
function netelec_render_product_card( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
		return;
	}

	$id        = $product->get_id();
	$permalink = get_permalink( $id );
	$quote     = netelec_is_quote_product( $product );
	$out       = ! $product->is_in_stock();
	$discount  = netelec_discount_percent( $product );
	$brand     = netelec_product_brand_name( $id );
	$brand     = 'متفرقه' === $brand ? '' : $brand;
	$specs     = netelec_product_card_specs( $product );
	$in_wish   = netelec_opt( 'wishlist_enabled' ) && in_array( $id, netelec_wishlist_ids(), true );
	$in_comp   = netelec_opt( 'compare_enabled' ) && in_array( $id, netelec_compare_ids(), true );
	?>
	<article class="pcard">
		<a class="pcard__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php
			if ( $product->get_image_id() ) {
				echo wp_get_attachment_image(
					$product->get_image_id(),
					'woocommerce_thumbnail',
					false,
					array(
						'alt'     => $product->get_name(),
						'loading' => 'lazy',
					)
				);
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
			<div class="pcard__badges">
				<?php if ( $discount ) : ?>
					<span class="badge badge--sale"><?php echo esc_html( number_format_i18n( $discount ) ); ?>٪ تخفیف</span>
				<?php endif; ?>
				<?php if ( $out ) : ?>
					<span class="badge badge--out">ناموجود</span>
				<?php elseif ( $quote ) : ?>
					<span class="badge badge--quote">استعلامی</span>
				<?php endif; ?>
			</div>
		</a>

		<div class="pcard__tools">
			<?php if ( netelec_opt( 'wishlist_enabled' ) ) : ?>
				<button type="button" class="pcard__tool<?php echo $in_wish ? ' is-active' : ''; ?>" data-wishlist-toggle="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $in_wish ? 'true' : 'false'; ?>" aria-label="<?php echo $in_wish ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها'; ?>">
					<?php netelec_icon( 'heart' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( netelec_opt( 'compare_enabled' ) ) : ?>
				<button type="button" class="pcard__tool<?php echo $in_comp ? ' is-active' : ''; ?>" data-compare-toggle="<?php echo esc_attr( $id ); ?>" aria-pressed="<?php echo $in_comp ? 'true' : 'false'; ?>" aria-label="<?php echo $in_comp ? 'حذف از مقایسه' : 'افزودن به مقایسه'; ?>">
					<?php netelec_icon( 'compare' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( netelec_opt( 'quick_view' ) ) : ?>
				<button type="button" class="pcard__tool" data-quick-view="<?php echo esc_attr( $id ); ?>" aria-label="مشاهده سریع">
					<?php netelec_icon( 'eye' ); ?>
				</button>
			<?php endif; ?>
		</div>

		<div class="pcard__body">
			<div class="pcard__brand">
				<?php if ( $brand ) : ?>
					<span><?php echo esc_html( $brand ); ?></span>
				<?php endif; ?>
				<?php if ( $product->get_sku() ) : ?>
					<span class="mono" dir="ltr"><?php echo esc_html( $product->get_sku() ); ?></span>
				<?php endif; ?>
			</div>

			<a class="pcard__title" href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>

			<?php if ( $specs ) : ?>
				<div class="pcard__specs">
					<?php foreach ( $specs as $spec ) : ?>
						<span class="chip"><?php echo esc_html( $spec ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="pcard__foot">
				<?php if ( $quote ) : ?>
					<span class="price__quote">استعلام قیمت</span>
					<a class="pcard__add" href="<?php echo esc_url( $permalink ); ?>#quote" aria-label="استعلام قیمت">
						<?php netelec_icon( 'arrow-left' ); ?>
					</a>
				<?php else : ?>
					<div class="price">
						<?php if ( $discount && (float) $product->get_regular_price() ) : ?>
							<span class="price__old"><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></span>
						<?php endif; ?>
						<span class="price__now"><?php echo wp_kses_post( $product->get_price_html() ? $product->get_price() ? wc_price( $product->get_price() ) : $product->get_price_html() : '' ); ?></span>
					</div>
					<a
						class="pcard__add<?php echo ( $out || ! $product->is_purchasable() ) ? ' is-disabled' : ' ajax_add_to_cart add_to_cart_button'; ?>"
						href="<?php echo esc_url( $out || ! $product->is_purchasable() ? $permalink : '?add-to-cart=' . $id ); ?>"
						data-product_id="<?php echo esc_attr( $id ); ?>"
						data-quantity="1"
						data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
						rel="nofollow"
						aria-label="افزودن به سبد خرید"
					>
						<?php netelec_icon( 'cart' ); ?>
						<span>افزودن به سبد</span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Render a grid of product cards.
 *
 * @param WC_Product[] $products Products.
 */
function netelec_render_product_grid( $products ) {
	if ( ! $products ) {
		return;
	}

	echo '<div class="grid grid--products">';
	foreach ( $products as $product ) {
		netelec_render_product_card( $product );
	}
	echo '</div>';
}

/**
 * Query products for a homepage rail.
 *
 * @param array $args wc_get_products arguments.
 * @return WC_Product[]
 */
function netelec_products( $args = array() ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$args = wp_parse_args(
		$args,
		array(
			'status'  => 'publish',
			'limit'   => 6,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);

	return wc_get_products( $args );
}
