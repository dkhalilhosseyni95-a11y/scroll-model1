<?php
/**
 * Brand taxonomy helpers.
 *
 * WooCommerce 9.4+ ships a `product_brand` taxonomy. Older versions do not,
 * so the theme registers the same taxonomy when it is missing — brand pages,
 * filtering and the mega menu then work on every WooCommerce version.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the brand taxonomy when WooCommerce does not provide it.
 */
function netelec_register_brand_taxonomy() {
	if ( taxonomy_exists( 'product_brand' ) ) {
		return;
	}

	register_taxonomy(
		'product_brand',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'برندها',
				'singular_name' => 'برند',
				'add_new_item'  => 'افزودن برند',
				'edit_item'     => 'ویرایش برند',
				'search_items'  => 'جستجوی برند',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_in_nav_menus' => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'brand', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'netelec_register_brand_taxonomy', 5 );

/**
 * Brand accent colour from the catalog.
 *
 * @param string $slug Brand slug.
 * @return string
 */
function netelec_brand_accent( $slug ) {
	$brands = netelec_catalog_brands();
	return isset( $brands[ $slug ]['accent'] ) ? $brands[ $slug ]['accent'] : '#2563EB';
}

/**
 * Brand description from the catalog.
 *
 * @param string $slug Brand slug.
 * @return string
 */
function netelec_brand_description( $slug ) {
	$brands = netelec_catalog_brands();
	return isset( $brands[ $slug ]['description'] ) ? $brands[ $slug ]['description'] : '';
}

/**
 * URL of a brand archive.
 *
 * @param string $slug Brand slug.
 * @return string
 */
function netelec_brand_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_brand' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return add_query_arg( 'filter_product_brand', $slug, wc_get_page_permalink( 'shop' ) );
}

/**
 * Brands that currently have published products.
 *
 * @return WP_Term[]
 */
function netelec_active_brands() {
	if ( ! taxonomy_exists( 'product_brand' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_brand',
			'hide_empty' => true,
			'orderby'    => 'name',
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}
