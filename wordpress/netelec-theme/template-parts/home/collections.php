<?php
/**
 * Department collections — the three "مجموعه محصولات" rails on the homepage.
 *
 * @package Netelec
 */

$netelec_tree = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();

if ( ! $netelec_tree ) {
	return;
}

foreach ( array_slice( $netelec_tree, 0, 3 ) as $netelec_row ) :
	$netelec_term     = $netelec_row['term'];
	$netelec_products = netelec_products(
		array(
			'category' => array( $netelec_term->slug ),
			'limit'    => 6,
			'orderby'  => 'menu_order',
			'order'    => 'ASC',
		)
	);

	if ( ! $netelec_products ) {
		continue;
	}

	$netelec_children = array();
	foreach ( $netelec_row['children'] as $netelec_child ) {
		$netelec_children[] = $netelec_child->name;
	}
	?>
	<section class="section section--flat">
		<div class="container">
			<?php
			netelec_section_head(
				$netelec_term->name,
				get_term_link( $netelec_term ),
				implode( ' · ', array_slice( $netelec_children, 0, 4 ) ),
				'مجموعه محصولات',
				'مشاهده مجموعه'
			);
			?>
			<?php netelec_render_product_grid( $netelec_products ); ?>
		</div>
	</section>
	<?php
endforeach;
