<?php
/**
 * Shop / product category archive — mirrors web/src/pages/Shop.tsx.
 *
 * @package Netelec
 */

defined( 'ABSPATH' ) || exit;

get_header();

$netelec_is_tax   = is_product_taxonomy();
$netelec_term     = $netelec_is_tax ? get_queried_object() : null;
$netelec_title    = $netelec_is_tax && $netelec_term ? $netelec_term->name : 'فروشگاه تجهیزات شبکه';
$netelec_desc     = $netelec_is_tax ? term_description() : '';
$netelec_thumb    = $netelec_is_tax && $netelec_term ? (int) get_term_meta( $netelec_term->term_id, 'thumbnail_id', true ) : 0;
$netelec_children = array();
$netelec_tree     = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();
$netelec_total    = (int) wc_get_loop_prop( 'total' );

// The storefront markup does not run WooCommerce's loop hooks, so initialise the
// loop props the ordering form and the result count read from.
if ( ! $netelec_total ) {
	$netelec_total = (int) $GLOBALS['wp_query']->found_posts;
	wc_setup_loop(
		array(
			'total'        => $netelec_total,
			'per_page'     => (int) get_option( 'posts_per_page' ),
			'current_page' => max( 1, (int) get_query_var( 'paged' ) ),
		)
	);
}

if ( $netelec_is_tax && $netelec_term ) {
	$netelec_children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $netelec_term->term_id,
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $netelec_children ) ) {
		$netelec_children = array();
	}
}
?>
<div class="page">
	<div class="container">
		<nav class="breadcrumbs" aria-label="مسیر صفحه">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
			<span>
				<?php netelec_icon( 'chevron', 'nc-icon--sm breadcrumbs__sep' ); ?>
				<?php if ( $netelec_is_tax ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">فروشگاه</a>
				<?php else : ?>
					<span aria-current="page">فروشگاه</span>
				<?php endif; ?>
			</span>
			<?php if ( $netelec_is_tax && $netelec_term ) : ?>
				<?php if ( $netelec_term->parent ) : ?>
					<?php $netelec_parent = get_term( $netelec_term->parent, 'product_cat' ); ?>
					<?php if ( $netelec_parent && ! is_wp_error( $netelec_parent ) ) : ?>
						<span>
							<?php netelec_icon( 'chevron', 'nc-icon--sm breadcrumbs__sep' ); ?>
							<a href="<?php echo esc_url( get_term_link( $netelec_parent ) ); ?>"><?php echo esc_html( $netelec_parent->name ); ?></a>
						</span>
					<?php endif; ?>
				<?php endif; ?>
				<span>
					<?php netelec_icon( 'chevron', 'nc-icon--sm breadcrumbs__sep' ); ?>
					<span aria-current="page"><?php echo esc_html( $netelec_term->name ); ?></span>
				</span>
			<?php endif; ?>
		</nav>

		<?php if ( $netelec_is_tax && $netelec_term ) : ?>
			<header class="cat-head">
				<div class="cat-head__media">
					<?php if ( $netelec_thumb ) : ?>
						<?php echo wp_get_attachment_image( $netelec_thumb, 'woocommerce_thumbnail', false, array( 'alt' => $netelec_term->name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<?php netelec_icon( netelec_category_icon( $netelec_term->slug ) ); ?>
					<?php endif; ?>
				</div>
				<div>
					<h1><?php echo esc_html( $netelec_title ); ?></h1>
					<?php if ( $netelec_desc ) : ?>
						<?php echo wp_kses_post( $netelec_desc ); ?>
					<?php endif; ?>
					<?php if ( $netelec_children ) : ?>
						<div class="cat-head__subs">
							<?php foreach ( $netelec_children as $netelec_child ) : ?>
								<a class="chip" href="<?php echo esc_url( get_term_link( $netelec_child ) ); ?>">
									<?php echo esc_html( $netelec_child->name ); ?>
									<span class="mono"><?php echo esc_html( number_format_i18n( $netelec_child->count ) ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</header>
		<?php else : ?>
			<div class="page-hero">
				<span class="eyebrow">کاتالوگ</span>
				<h1><?php echo esc_html( $netelec_title ); ?></h1>
				<p>
					همه محصولات با قیمت و موجودی به‌روز از ووکامرس نمایش داده می‌شوند. با فیلتر برند،
					مشخصات فنی و موجودی، مدل مناسب پروژه خود را پیدا کنید.
				</p>
			</div>

			<?php if ( $netelec_tree ) : ?>
				<nav class="main-cats" aria-label="دسته‌بندی‌های اصلی فروشگاه">
					<?php foreach ( array_slice( $netelec_tree, 0, 6 ) as $netelec_row ) : ?>
						<?php
						$netelec_cat_term = $netelec_row['term'];
						$netelec_cat_thumb = (int) get_term_meta( $netelec_cat_term->term_id, 'thumbnail_id', true );
						?>
						<a class="main-cat" href="<?php echo esc_url( get_term_link( $netelec_cat_term ) ); ?>">
							<span class="main-cat__media">
								<?php if ( $netelec_cat_thumb ) : ?>
									<?php echo wp_get_attachment_image( $netelec_cat_thumb, 'woocommerce_thumbnail', false, array( 'alt' => $netelec_cat_term->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php else : ?>
									<?php netelec_icon( netelec_category_icon( $netelec_cat_term->slug ) ); ?>
								<?php endif; ?>
							</span>
							<span class="main-cat__name"><?php echo esc_html( $netelec_cat_term->name ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>

		<div class="shop">
			<?php if ( netelec_opt( 'show_sidebar_filters' ) ) : ?>
				<aside class="shop__aside" id="shop-filters" aria-label="فیلتر محصولات">
					<?php get_template_part( 'template-parts/shop/filters' ); ?>
				</aside>
			<?php endif; ?>

			<div class="shop__main">
				<div class="shop__toolbar">
					<?php if ( netelec_opt( 'show_sidebar_filters' ) ) : ?>
						<button class="btn btn--ghost btn--sm shop__mobile-filters shop-filter-toggle" type="button" aria-controls="shop-filters" aria-expanded="false">
							<?php netelec_icon( 'filter', 'nc-icon--sm' ); ?>
							فیلترها
						</button>
					<?php endif; ?>

					<span class="shop__count">
						<strong><?php echo esc_html( number_format_i18n( $netelec_total ) ); ?></strong> کالا
					</span>

					<label class="shop__sort">
						مرتب‌سازی:
						<?php woocommerce_catalog_ordering(); ?>
					</label>
				</div>

				<?php if ( woocommerce_product_loop() ) : ?>
					<div class="grid grid--products">
						<?php
						while ( have_posts() ) {
							the_post();
							global $product;
							netelec_render_product_card( $product );
						}
						?>
					</div>

					<div class="shop__pagination">
						<?php woocommerce_pagination(); ?>
					</div>
				<?php else : ?>
					<div class="shop-empty">
						<?php netelec_icon( 'package' ); ?>
						<h2>محصولی یافت نشد</h2>
						<p>فیلترها را تغییر دهید یا همه محصولات را ببینید.</p>
						<a class="btn btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">همه محصولات</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>
