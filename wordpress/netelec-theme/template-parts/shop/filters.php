<?php
/**
 * Shop sidebar filters: category, brand, price, warranty and the attributes
 * that matter for the current category.
 *
 * @package Netelec
 */

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}

$netelec_filters = netelec_current_filters();
$netelec_action  = is_product_taxonomy() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
if ( is_wp_error( $netelec_action ) ) {
	$netelec_action = wc_get_page_permalink( 'shop' );
}

$netelec_current_cat  = is_product_taxonomy() ? get_queried_object_id() : 0;
$netelec_parent_slug  = netelec_current_parent_category_slug();
$netelec_parent_term  = $netelec_parent_slug ? get_term_by( 'slug', $netelec_parent_slug, 'product_cat' ) : null;

// phpcs:disable WordPress.Security.NonceVerification.Recommended
$netelec_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : '';
// phpcs:enable
?>
<form class="shop-filters" method="get" action="<?php echo esc_url( $netelec_action ); ?>">
	<?php if ( $netelec_orderby ) : ?>
		<input type="hidden" name="orderby" value="<?php echo esc_attr( $netelec_orderby ); ?>">
	<?php endif; ?>

	<div class="filter-block">
		<h2 class="filter-block__title">دسته‌بندی‌ها</h2>
		<ul class="filter-cats">
			<li>
				<a class="<?php echo is_shop() ? 'is-active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
					همه محصولات
				</a>
			</li>
			<?php
			$netelec_cats = array();
			$netelec_configured_children = array();
			foreach ( netelec_catalog_categories() as $netelec_configured_category ) {
				$netelec_parent = get_term_by( 'slug', $netelec_configured_category['slug'], 'product_cat' );
				if ( ! $netelec_parent || is_wp_error( $netelec_parent ) ) { continue; }
				$netelec_cats[] = $netelec_parent;
				$netelec_configured_children[ $netelec_parent->slug ] = array();
				foreach ( array_keys( $netelec_configured_category['children'] ) as $netelec_child_slug ) {
					$netelec_child = get_term_by( 'slug', $netelec_child_slug, 'product_cat' );
					if ( $netelec_child && ! is_wp_error( $netelec_child ) && (int) $netelec_child->parent === (int) $netelec_parent->term_id ) {
						$netelec_configured_children[ $netelec_parent->slug ][] = $netelec_child;
					}
				}
			}
			foreach ( $netelec_cats as $netelec_cat ) :
				$netelec_is_active = (int) $netelec_current_cat === (int) $netelec_cat->term_id || $netelec_parent_slug === $netelec_cat->slug;
				?>
				<li>
					<a class="<?php echo $netelec_is_active ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $netelec_cat ) ); ?>">
						<?php echo esc_html( $netelec_cat->name ); ?>
						<span><?php echo esc_html( number_format_i18n( $netelec_cat->count ) ); ?></span>
					</a>
					<?php if ( $netelec_is_active ) : ?>
						<?php $netelec_children = isset( $netelec_configured_children[ $netelec_cat->slug ] ) ? $netelec_configured_children[ $netelec_cat->slug ] : array(); ?>
						<?php if ( $netelec_children ) : ?>
							<ul class="filter-cats__sub">
								<?php foreach ( $netelec_children as $netelec_child ) : ?>
									<li>
										<a class="<?php echo (int) $netelec_current_cat === (int) $netelec_child->term_id ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $netelec_child ) ); ?>">
											<?php echo esc_html( $netelec_child->name ); ?>
											<span><?php echo esc_html( number_format_i18n( $netelec_child->count ) ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="filter-block">
		<h2 class="filter-block__title">محدوده قیمت (تومان)</h2>
		<div class="filter-price">
			<label>
				<span>از</span>
				<input type="number" name="min_price" min="0" step="10000" placeholder="۰" value="<?php echo esc_attr( $netelec_filters['min_price'] ); ?>">
			</label>
			<label>
				<span>تا</span>
				<input type="number" name="max_price" min="0" step="10000" placeholder="بی‌نهایت" value="<?php echo esc_attr( $netelec_filters['max_price'] ); ?>">
			</label>
		</div>
	</div>

	<?php if ( taxonomy_exists( 'product_brand' ) ) : ?>
		<?php
		$netelec_brands = get_terms(
			array(
				'taxonomy'   => 'product_brand',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 20,
			)
		);
		?>
		<?php if ( ! is_wp_error( $netelec_brands ) && $netelec_brands ) : ?>
			<div class="filter-block">
				<h2 class="filter-block__title">برند</h2>
				<ul class="filter-checks">
					<?php
					// phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$netelec_raw_brand = isset( $_GET['filter_product_brand'] ) ? wp_unslash( $_GET['filter_product_brand'] ) : array();
					$netelec_selected_brands = is_array( $netelec_raw_brand ) ? array_map( 'sanitize_title', $netelec_raw_brand ) : array_map( 'sanitize_title', explode( ',', (string) $netelec_raw_brand ) );
					?>
					<?php foreach ( $netelec_brands as $netelec_brand ) : ?>
						<li>
							<label>
								<input type="checkbox" name="filter_product_brand[]" value="<?php echo esc_attr( $netelec_brand->slug ); ?>" <?php checked( in_array( $netelec_brand->slug, $netelec_selected_brands, true ) ); ?>>
								<span><?php echo esc_html( $netelec_brand->name ); ?></span>
								<small><?php echo esc_html( number_format_i18n( $netelec_brand->count ) ); ?></small>
							</label>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$netelec_attribute_filters = netelec_visible_filter_attributes();
	foreach ( $netelec_attribute_filters as $netelec_filter ) :
		list( $netelec_taxonomy, $netelec_label ) = $netelec_filter;

		$netelec_terms = get_terms(
			array(
				'taxonomy'   => $netelec_taxonomy,
				'hide_empty' => true,
				'number'     => 16,
			)
		);
		if ( is_wp_error( $netelec_terms ) || ! $netelec_terms ) {
			continue;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$netelec_raw      = isset( $_GET[ 'filter_' . $netelec_taxonomy ] ) ? wp_unslash( $_GET[ 'filter_' . $netelec_taxonomy ] ) : array();
		$netelec_selected = is_array( $netelec_raw ) ? array_map( 'sanitize_title', $netelec_raw ) : array_map( 'sanitize_title', explode( ',', (string) $netelec_raw ) );
		?>
		<div class="filter-block">
			<h2 class="filter-block__title"><?php echo esc_html( $netelec_label ); ?></h2>
			<ul class="filter-checks">
				<?php foreach ( $netelec_terms as $netelec_term ) : ?>
					<li>
						<label>
							<input type="checkbox" name="filter_<?php echo esc_attr( $netelec_taxonomy ); ?>[]" value="<?php echo esc_attr( $netelec_term->slug ); ?>" <?php checked( in_array( $netelec_term->slug, $netelec_selected, true ) ); ?>>
							<span><?php echo esc_html( $netelec_term->name ); ?></span>
							<small><?php echo esc_html( number_format_i18n( $netelec_term->count ) ); ?></small>
						</label>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	endforeach;

	// Warranty is relevant for every category.
	if ( taxonomy_exists( 'pa_warranty' ) ) :
		$netelec_warranty_terms = get_terms(
			array(
				'taxonomy'   => 'pa_warranty',
				'hide_empty' => true,
			)
		);
		if ( ! is_wp_error( $netelec_warranty_terms ) && $netelec_warranty_terms ) :
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$netelec_raw_w      = isset( $_GET['filter_pa_warranty'] ) ? wp_unslash( $_GET['filter_pa_warranty'] ) : array();
			$netelec_selected_w = is_array( $netelec_raw_w ) ? array_map( 'sanitize_title', $netelec_raw_w ) : array_map( 'sanitize_title', explode( ',', (string) $netelec_raw_w ) );
			?>
			<div class="filter-block">
				<h2 class="filter-block__title">گارانتی</h2>
				<ul class="filter-checks">
					<?php foreach ( $netelec_warranty_terms as $netelec_term ) : ?>
						<li>
							<label>
								<input type="checkbox" name="filter_pa_warranty[]" value="<?php echo esc_attr( $netelec_term->slug ); ?>" <?php checked( in_array( $netelec_term->slug, $netelec_selected_w, true ) ); ?>>
								<span><?php echo esc_html( $netelec_term->name ); ?></span>
							</label>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php
		endif;
	endif;
	?>

	<div class="filter-block">
		<h2 class="filter-block__title">سایر فیلترها</h2>
		<ul class="filter-checks">
			<li>
				<label>
					<input type="checkbox" name="in_stock" value="1" <?php checked( $netelec_filters['in_stock'] ); ?>>
					<span>فقط کالاهای موجود</span>
				</label>
			</li>
			<li>
				<label>
					<input type="checkbox" name="on_sale" value="1" <?php checked( $netelec_filters['on_sale'] ); ?>>
					<span>فقط محصولات تخفیف‌دار</span>
				</label>
			</li>
		</ul>
	</div>

	<div class="filter-actions">
		<button type="submit" class="btn btn--primary btn--sm">اعمال فیلتر</button>
		<a class="filter-reset" href="<?php echo esc_url( is_product_taxonomy() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' ) ); ?>">حذف فیلترها</a>
	</div>
</form>
