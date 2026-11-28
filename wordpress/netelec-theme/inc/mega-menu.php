<?php
/**
 * Mega menu: multi-column category navigation, brand shortcuts and a
 * promotional product card. Built from the live product_cat tree so admin
 * changes appear without touching code.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parent categories with their children, from the live taxonomy.
 *
 * @return array
 */
function netelec_mega_menu_tree() {
    if ( ! taxonomy_exists( 'product_cat' ) ) {
        return array();
    }

    $parents = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'parent'     => 0,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ) );
    if ( is_wp_error( $parents ) || ! $parents ) {
        return array();
    }

    $configured_order = array();
    foreach ( netelec_catalog_categories() as $position => $category ) {
        $configured_order[ $category['slug'] ] = $position;
    }

    $tree = array();
    foreach ( $parents as $parent ) {
        if ( 'uncategorized' === $parent->slug ) {
            continue;
        }
        $children = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'parent'     => $parent->term_id,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ) );
        if ( is_wp_error( $children ) ) {
            $children = array();
        }
        // Keep the six curated departments visible even before their first sale.
        // Hide obsolete empty legacy branches; any newly-created department is
        // picked up automatically as soon as a product is assigned to it or one
        // of its child terms.
        $has_products = ( 0 < (int) $parent->count );
        foreach ( $children as $child_term ) {
            if ( 0 < (int) $child_term->count ) {
                $has_products = true;
                break;
            }
        }
        if ( ! $has_products && ! isset( $configured_order[ $parent->slug ] ) ) {
            continue;
        }
        $configured_children = array();
        foreach ( netelec_catalog_categories() as $category ) {
            if ( $category['slug'] === $parent->slug ) {
                $configured_children = array_flip( array_keys( $category['children'] ) );
                break;
            }
        }
        if ( $configured_children ) {
            usort( $children, function ( $a, $b ) use ( $configured_children ) {
                $pa = isset( $configured_children[ $a->slug ] ) ? $configured_children[ $a->slug ] : 999;
                $pb = isset( $configured_children[ $b->slug ] ) ? $configured_children[ $b->slug ] : 999;
                if ( $pa === $pb ) { return strcasecmp( $a->name, $b->name ); }
                return $pa <=> $pb;
            } );
        }
        $tree[] = array( 'term' => $parent, 'children' => $children );
    }

    usort( $tree, function ( $a, $b ) use ( $configured_order ) {
        $pa = isset( $configured_order[ $a['term']->slug ] ) ? $configured_order[ $a['term']->slug ] : 999;
        $pb = isset( $configured_order[ $b['term']->slug ] ) ? $configured_order[ $b['term']->slug ] : 999;
        if ( $pa === $pb ) { return strcasecmp( $a['term']->name, $b['term']->name ); }
        return $pa <=> $pb;
    } );

    return $tree;
}

/**
 * Chunk items into columns.
 *
 * @param array $items Items.
 * @param int   $max   Max items per column.
 * @return array
 */
function netelec_mega_columns( $items, $max = 6 ) {
	$count = count( $items );
	if ( ! $count ) {
		return array();
	}

	$columns = (int) ceil( $count / $max );
	$columns = max( 1, min( 3, $columns ) );
	$size    = (int) ceil( $count / $columns );

	return array_chunk( $items, $size );
}

/**
 * A featured product for the menu promo card.
 *
 * @param WP_Term $term Parent category.
 * @return WC_Product|null
 */
function netelec_mega_promo_product( $term ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return null;
	}

	$products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 1,
			'featured' => true,
			'category' => array( $term->slug ),
			'orderby'  => 'date',
			'order'    => 'DESC',
		)
	);

	if ( ! $products ) {
		$products = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => 1,
				'category' => array( $term->slug ),
				'orderby'  => 'popularity',
			)
		);
	}

	return $products ? $products[0] : null;
}

/**
 * Render the desktop mega menu.
 */
function netelec_render_mega_menu() {
	$tree = netelec_mega_menu_tree();

	if ( ! $tree ) {
		return;
	}

	$brands = netelec_active_brands();
	?>
	<div class="mega" id="mega-menu" hidden>
		<div class="mega__inner">
			<div class="mega__rail" role="tablist" aria-label="دسته‌بندی محصولات">
				<?php foreach ( $tree as $index => $row ) : ?>
					<?php $term = $row['term']; ?>
					<button
						type="button"
						class="mega__rail-item<?php echo 0 === $index ? ' is-active' : ''; ?>"
						role="tab"
						id="mega-tab-<?php echo esc_attr( $term->slug ); ?>"
						aria-controls="mega-panel-<?php echo esc_attr( $term->slug ); ?>"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						data-mega-tab="<?php echo esc_attr( $term->slug ); ?>"
					>
						<?php $netelec_parent_thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true ); ?>
						<?php if ( $netelec_parent_thumb ) : ?>
							<?php echo wp_get_attachment_image( $netelec_parent_thumb, 'woocommerce_thumbnail', false, array( 'class' => 'mega__rail-thumb', 'alt' => $term->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<?php netelec_icon( netelec_category_icon( $term->slug ), 'nc-icon--sm' ); ?>
						<?php endif; ?>
						<span><?php echo esc_html( $term->name ); ?></span>
						<?php netelec_icon( 'chevron', 'nc-icon--sm mega__chevron' ); ?>
					</button>
				<?php endforeach; ?>

				<?php if ( $brands ) : ?>
					<button type="button" class="mega__rail-item" role="tab" id="mega-tab-brands" aria-controls="mega-panel-brands" aria-selected="false" data-mega-tab="brands">
						<?php netelec_icon( 'award', 'nc-icon--sm' ); ?>
						<span>برندها</span>
						<?php netelec_icon( 'chevron', 'nc-icon--sm mega__chevron' ); ?>
					</button>
				<?php endif; ?>
			</div>

			<div class="mega__panels">
				<?php foreach ( $tree as $index => $row ) : ?>
					<?php
					$term     = $row['term'];
					$columns  = netelec_mega_columns( $row['children'], 6 );
					$promo    = netelec_mega_promo_product( $term );
					$children = $row['children'];
					?>
					<div
						class="mega__panel<?php echo 0 === $index ? ' is-active' : ''; ?>"
						id="mega-panel-<?php echo esc_attr( $term->slug ); ?>"
						role="tabpanel"
						aria-labelledby="mega-tab-<?php echo esc_attr( $term->slug ); ?>"
						data-mega-panel="<?php echo esc_attr( $term->slug ); ?>"
					>
						<div class="mega__body">
							<div class="mega__cols">
								<p class="mega__category-intro"><?php echo esc_html( $term->description ? wp_strip_all_tags( $term->description ) : 'برای مشاهده محصولات و زیردسته‌ها، یکی از گزینه‌ها را انتخاب کنید.' ); ?></p>
								<?php if ( $columns ) : ?>
									<?php foreach ( $columns as $column ) : ?>
										<ul class="mega__list">
											<?php foreach ( $column as $child ) : ?>
												<li>
													<a href="<?php echo esc_url( get_term_link( $child ) ); ?>">
														<?php $netelec_child_thumb = (int) get_term_meta( $child->term_id, 'thumbnail_id', true ); ?>
                                                        <?php if ( $netelec_child_thumb ) : ?>
                                                            <?php echo wp_get_attachment_image( $netelec_child_thumb, 'woocommerce_thumbnail', false, array( 'class' => 'mega__child-thumb', 'alt' => $child->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                                        <?php else : ?>
                                                            <?php netelec_icon( netelec_category_icon( $child->slug ), 'nc-icon--sm' ); ?>
                                                        <?php endif; ?>
														<span><?php echo esc_html( $child->name ); ?></span>
														<small><?php echo esc_html( number_format_i18n( $child->count ) ); ?></small>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endforeach; ?>
								<?php else : ?>
									<p class="mega__empty">به‌زودی محصولات این دسته اضافه می‌شود.</p>
								<?php endif; ?>
							</div>

							<?php if ( $promo ) : ?>
								<a class="mega__promo" href="<?php echo esc_url( $promo->get_permalink() ); ?>">
									<span class="mega__promo-tag">پیشنهاد ویژه</span>
									<span class="mega__promo-media">
										<?php echo $promo->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
									<strong class="mega__promo-title"><?php echo esc_html( $promo->get_name() ); ?></strong>
									<span class="mega__promo-price"><?php echo wp_kses_post( $promo->get_price_html() ); ?></span>
								</a>
							<?php endif; ?>
						</div>

						<div class="mega__footer">
							<a class="mega__all" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
								مشاهده همه <?php echo esc_html( $term->name ); ?>
								<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
							</a>
							<?php if ( $brands ) : ?>
								<div class="mega__brands">
									<?php foreach ( array_slice( $brands, 0, 8 ) as $brand ) : ?>
										<a href="<?php echo esc_url( get_term_link( $brand ) ); ?>"><?php echo esc_html( $brand->name ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<?php if ( $brands ) : ?>
					<div class="mega__panel" id="mega-panel-brands" role="tabpanel" aria-labelledby="mega-tab-brands" data-mega-panel="brands">
						<div class="mega__body">
							<div class="mega__brand-grid">
								<?php foreach ( $brands as $brand ) : ?>
									<?php $accent = netelec_brand_accent( $brand->slug ); ?>
									<a class="mega__brand" href="<?php echo esc_url( get_term_link( $brand ) ); ?>">
										<span class="mega__brand-mark" style="--brand-accent: <?php echo esc_attr( $accent ); ?>"><?php echo esc_html( mb_substr( $brand->name, 0, 1 ) ); ?></span>
										<span>
											<strong><?php echo esc_html( $brand->name ); ?></strong>
											<small><?php echo esc_html( number_format_i18n( $brand->count ) ); ?> محصول</small>
										</span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="mega__footer">
							<a class="mega__all" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
								مشاهده همه محصولات
								<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Mobile accordion category navigation (inside the drawer).
 */
function netelec_render_mobile_categories() {
	$tree = netelec_mega_menu_tree();

	if ( ! $tree ) {
		return;
	}
	?>
	<nav class="mobile-cats" aria-label="دسته‌بندی محصولات">
		<p class="mobile-cats__title"><?php netelec_icon( 'grid', 'nc-icon--sm' ); ?> دسته‌بندی محصولات</p>
		<?php foreach ( $tree as $row ) : ?>
			<?php $term = $row['term']; ?>
			<div class="mobile-cats__group">
				<button class="mobile-cats__toggle" type="button" aria-expanded="false" aria-controls="mobile-cat-<?php echo esc_attr( $term->slug ); ?>">
					<?php $netelec_mobile_thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true ); ?>
					<?php if ( $netelec_mobile_thumb ) : ?>
						<?php echo wp_get_attachment_image( $netelec_mobile_thumb, 'woocommerce_thumbnail', false, array( 'class' => 'mega__rail-thumb', 'alt' => $term->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<?php netelec_icon( netelec_category_icon( $term->slug ), 'nc-icon--sm' ); ?>
					<?php endif; ?>
					<span><?php echo esc_html( $term->name ); ?></span>
					<?php netelec_icon( 'chevron', 'nc-icon--sm' ); ?>
				</button>
				<ul class="mobile-cats__panel" id="mobile-cat-<?php echo esc_attr( $term->slug ); ?>" hidden>
					<li><a class="mobile-cats__all" href="<?php echo esc_url( get_term_link( $term ) ); ?>">همه <?php echo esc_html( $term->name ); ?></a></li>
					<?php foreach ( $row['children'] as $child ) : ?>
						<li>
							<a href="<?php echo esc_url( get_term_link( $child ) ); ?>">
								<?php $netelec_mobile_child_thumb = (int) get_term_meta( $child->term_id, 'thumbnail_id', true ); ?>
								<?php if ( $netelec_mobile_child_thumb ) : ?>
									<?php echo wp_get_attachment_image( $netelec_mobile_child_thumb, 'woocommerce_thumbnail', false, array( 'class' => 'mega__child-thumb', 'alt' => $child->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php endif; ?>
								<span><?php echo esc_html( $child->name ); ?></span><small><?php echo esc_html( number_format_i18n( $child->count ) ); ?></small>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</nav>
	<?php
}
