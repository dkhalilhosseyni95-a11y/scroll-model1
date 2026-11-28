<?php
/**
 * Product specifications: storage, rendering and helpers.
 *
 * Specs are stored as a list of [group, label, value] rows in the
 * `_netelec_specs` meta key, so only relevant rows are shown per product.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Specs for a product.
 *
 * @param int $product_id Product id.
 * @return array
 */
function netelec_product_specs( $product_id ) {
	$specs = get_post_meta( $product_id, '_netelec_specs', true );
	if ( ! is_array( $specs ) ) {
		return array();
	}

	$clean = array();
	foreach ( $specs as $row ) {
		if ( ! is_array( $row ) || count( $row ) < 3 ) {
			continue;
		}
		$row = array_values( $row );
		if ( '' === trim( (string) $row[1] ) || '' === trim( (string) $row[2] ) ) {
			continue;
		}
		$clean[] = array(
			'group' => (string) $row[0],
			'label' => (string) $row[1],
			'value' => (string) $row[2],
		);
	}

	return $clean;
}

/**
 * Group specs by their section.
 *
 * @param int $product_id Product id.
 * @return array
 */
function netelec_grouped_specs( $product_id ) {
	$grouped = array();
	foreach ( netelec_product_specs( $product_id ) as $row ) {
		$group = $row['group'] ? $row['group'] : 'مشخصات فنی';
		if ( ! isset( $grouped[ $group ] ) ) {
			$grouped[ $group ] = array();
		}
		$grouped[ $group ][] = $row;
	}
	return $grouped;
}

/**
 * Parent category slug of a product (falls back to the first category).
 *
 * @param int $product_id Product id.
 * @return string
 */
function netelec_product_parent_category( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	foreach ( $terms as $term ) {
		if ( 0 === (int) $term->parent ) {
			return $term->slug;
		}
		$parent = get_term( $term->parent, 'product_cat' );
		if ( $parent && ! is_wp_error( $parent ) ) {
			return $parent->slug;
		}
	}

	return $terms[0]->slug;
}

/**
 * Model number of a product.
 *
 * @param int $product_id Product id.
 * @return string
 */
function netelec_product_model( $product_id ) {
	return (string) get_post_meta( $product_id, '_netelec_model', true );
}

/**
 * Warranty text of a product.
 *
 * @param int $product_id Product id.
 * @return string
 */
function netelec_product_warranty( $product_id ) {
	return (string) get_post_meta( $product_id, '_netelec_warranty', true );
}

/**
 * Brand name of a product.
 *
 * @param int $product_id Product id.
 * @return string
 */
function netelec_product_brand_name( $product_id ) {
	$brands = get_the_terms( $product_id, 'product_brand' );
	if ( $brands && ! is_wp_error( $brands ) ) {
		return $brands[0]->name;
	}
	return 'متفرقه';
}

/**
 * Model / brand / SKU line above the product title.
 */
function netelec_single_model_line() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$model    = netelec_product_model( $product->get_id() );
	$warranty = netelec_product_warranty( $product->get_id() );

	echo '<div class="pdp-model">';
	echo '<span>برند: <strong>' . esc_html( netelec_product_brand_name( $product->get_id() ) ) . '</strong></span>';
	if ( $model ) {
		echo '<span>مدل: <strong dir="ltr">' . esc_html( $model ) . '</strong></span>';
	}
	if ( $product->get_sku() ) {
		echo '<span>کد کالا: <strong dir="ltr">' . esc_html( $product->get_sku() ) . '</strong></span>';
	}
	echo '</div>';

	if ( $warranty ) {
		echo '<p class="pdp-warranty">' . netelec_icon( 'shield', 'nc-icon--sm' ) . esc_html( $warranty ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'woocommerce_single_product_summary', 'netelec_single_model_line', 5 );

/**
 * Structured specification table on the product page.
 */
function netelec_render_product_specs() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$grouped = netelec_grouped_specs( $product->get_id() );

	if ( ! $grouped ) {
		return;
	}

	$total = 0;
	foreach ( $grouped as $rows ) {
		$total += count( $rows );
	}
	?>
	<section class="pdp-specs" id="pdp-specs">
		<div class="pdp-specs__head">
			<h2>مشخصات فنی</h2>
			<span><?php echo esc_html( number_format_i18n( $total ) ); ?> مشخصه</span>
		</div>
		<table>
			<tbody>
				<?php foreach ( $grouped as $group => $rows ) : ?>
					<tr class="pdp-specs__group"><th colspan="2"><?php echo esc_html( $group ); ?></th></tr>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
							<td><?php echo esc_html( $row['value'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endforeach; ?>
			</tbody>
		</table>
	</section>
	<?php
}
add_action( 'woocommerce_after_single_product_summary', 'netelec_render_product_specs', 5 );


/** Link the official manufacturer source when the exact model has one. */
function netelec_render_product_reference() {
    global $product;
    if ( ! $product instanceof WC_Product ) { return; }
    $source = get_post_meta( $product->get_id(), '_netelec_source_url', true );
    $generic_note = get_post_meta( $product->get_id(), '_netelec_generic_note', true );
    if ( $source ) {
        echo '<p class="pdp-source-link"><a href="' . esc_url( $source ) . '" target="_blank" rel="noopener noreferrer">مشاهده مشخصات فنی در وب‌سایت سازنده</a></p>';
    } elseif ( $generic_note ) {
        echo '<p class="pdp-generic-note">' . esc_html( $generic_note ) . '</p>';
    }
}
add_action( 'woocommerce_after_single_product_summary', 'netelec_render_product_reference', 6 );
