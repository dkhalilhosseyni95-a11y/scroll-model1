<?php
/**
 * Admin: product specification editor and sales overview widget.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the specification metabox.
 */
function netelec_add_specs_metabox() {
	add_meta_box(
		'netelec_product_specs',
		'مشخصات فنی، مدل و گارانتی',
		'netelec_specs_metabox',
		'product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_product', 'netelec_add_specs_metabox' );

/**
 * Render the specification metabox.
 *
 * @param WP_Post $post Product post.
 */
function netelec_specs_metabox( $post ) {
	$product_id = $post->ID;
	$parent     = netelec_product_parent_category( $product_id );
	$schema     = netelec_spec_schema();
	$config     = isset( $schema[ $parent ] ) ? $schema[ $parent ] : null;
	$group      = $config ? $config['گروه'] : 'مشخصات فنی';
	$fields     = $config ? $config['fields'] : array();

	$existing = netelec_product_specs( $product_id );
	$by_label = array();
	foreach ( $existing as $row ) {
		$by_label[ $row['label'] ] = $row['value'];
	}

	$schema_labels = array_values( $fields );
	$extra_rows    = array();
	foreach ( $existing as $row ) {
		if ( in_array( $row['label'], $schema_labels, true ) ) {
			continue;
		}
		$extra_rows[] = $row;
	}

	wp_nonce_field( 'netelec_specs_save', 'netelec_specs_nonce' );
	?>
	<div class="netelec-specs-editor">
		<p class="description">
			فیلدهای زیر بر اساس دسته‌بندی اصلی محصول نمایش داده می‌شوند.
			<?php if ( ! $config ) : ?>
				برای فعال شدن فیلدهای تخصصی، ابتدا محصول را در یک دسته اصلی (مثلاً «سوئیچ شبکه») ذخیره کنید.
			<?php endif; ?>
		</p>

		<div class="netelec-specs-grid">
			<p>
				<label for="netelec_model"><strong>مدل محصول</strong></label>
				<input type="text" id="netelec_model" name="netelec_model" class="widefat" dir="ltr"
					value="<?php echo esc_attr( netelec_product_model( $product_id ) ); ?>">
			</p>
			<p>
				<label for="netelec_warranty"><strong>گارانتی</strong></label>
				<input type="text" id="netelec_warranty" name="netelec_warranty" class="widefat"
					placeholder="مثلاً ۲۴ ماه گارانتی شرکتی"
					value="<?php echo esc_attr( netelec_product_warranty( $product_id ) ); ?>">
			</p>
		</div>

		<?php if ( $fields ) : ?>
			<h3 style="margin:18px 0 8px"><?php echo esc_html( $group ); ?></h3>
			<div class="netelec-specs-grid">
				<?php foreach ( $fields as $key => $label ) : ?>
					<p>
						<label for="netelec_spec_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
						<input
							type="text"
							id="netelec_spec_<?php echo esc_attr( $key ); ?>"
							name="netelec_spec[<?php echo esc_attr( $key ); ?>]"
							class="widefat"
							value="<?php echo esc_attr( isset( $by_label[ $label ] ) ? $by_label[ $label ] : '' ); ?>"
						>
					</p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h3 style="margin:18px 0 8px">سایر مشخصات</h3>
		<p class="description">هر مشخصه در یک خط: <code>عنوان | مقدار</code> یا <code>گروه | عنوان | مقدار</code></p>
		<textarea name="netelec_specs_extra" rows="8" class="widefat" dir="auto"><?php
		foreach ( $extra_rows as $row ) {
			if ( $row['group'] && $row['group'] !== $group ) {
				echo esc_textarea( $row['group'] . ' | ' . $row['label'] . ' | ' . $row['value'] ) . "\n";
			} else {
				echo esc_textarea( $row['label'] . ' | ' . $row['value'] ) . "\n";
			}
		}
		?></textarea>
	</div>
	<?php
}

/**
 * Save the specification metabox.
 *
 * @param int $post_id Product id.
 */
function netelec_save_specs_metabox( $post_id ) {
	if ( ! isset( $_POST['netelec_specs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['netelec_specs_nonce'] ) ), 'netelec_specs_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$parent = netelec_product_parent_category( $post_id );
	$schema = netelec_spec_schema();
	$config = isset( $schema[ $parent ] ) ? $schema[ $parent ] : null;
	$group  = $config ? $config['گروه'] : 'مشخصات فنی';
	$fields = $config ? $config['fields'] : array();

	$specs = array();

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce verified above.
	if ( $fields && isset( $_POST['netelec_spec'] ) && is_array( $_POST['netelec_spec'] ) ) {
		$posted = wp_unslash( $_POST['netelec_spec'] );
		foreach ( $fields as $key => $label ) {
			if ( ! isset( $posted[ $key ] ) ) {
				continue;
			}
			$value = sanitize_text_field( $posted[ $key ] );
			if ( '' === trim( $value ) ) {
				continue;
			}
			$specs[] = array( $group, $label, $value );
		}
	}

	if ( isset( $_POST['netelec_specs_extra'] ) ) {
		$lines = preg_split( '/\r\n|\r|\n/', sanitize_textarea_field( wp_unslash( $_POST['netelec_specs_extra'] ) ) );
		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line ) );
			if ( 3 === count( $parts ) ) {
				$specs[] = array( $parts[0], $parts[1], $parts[2] );
			} elseif ( 2 === count( $parts ) ) {
				$specs[] = array( $group, $parts[0], $parts[1] );
			}
		}
	}

	update_post_meta( $post_id, '_netelec_specs', $specs );

	if ( isset( $_POST['netelec_model'] ) ) {
		update_post_meta( $post_id, '_netelec_model', sanitize_text_field( wp_unslash( $_POST['netelec_model'] ) ) );
	}
	if ( isset( $_POST['netelec_warranty'] ) ) {
		update_post_meta( $post_id, '_netelec_warranty', sanitize_text_field( wp_unslash( $_POST['netelec_warranty'] ) ) );
	}
	// phpcs:enable
}
add_action( 'save_post_product', 'netelec_save_specs_metabox' );

/**
 * Inline styles for the metabox grid.
 *
 * @param string $hook Admin page hook.
 */
function netelec_admin_metabox_styles( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	echo '<style>.netelec-specs-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 18px}.netelec-specs-grid label{display:block;margin-bottom:4px;font-size:12px}.netelec-specs-editor textarea{font-family:inherit;font-size:13px}@media(max-width:782px){.netelec-specs-grid{grid-template-columns:1fr}}</style>';
}
add_action( 'admin_head', 'netelec_admin_metabox_styles' );

/**
 * Sales overview dashboard widget.
 */
function netelec_register_dashboard_widget() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	wp_add_dashboard_widget(
		'netelec_sales_overview',
		'NETELEC — فروش ۳۰ روز گذشته',
		'netelec_dashboard_sales_widget'
	);
}
add_action( 'wp_dashboard_setup', 'netelec_register_dashboard_widget' );

/**
 * Render the sales widget.
 */
function netelec_dashboard_sales_widget() {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		echo '<p>ووکامرس فعال نیست.</p>';
		return;
	}

	$since  = gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS );
	$orders = wc_get_orders(
		array(
			'limit'        => -1,
			'status'       => wc_get_is_paid_statuses(),
			'date_created' => '>=' . $since,
			'return'       => 'objects',
		)
	);

	$revenue = 0;
	$items   = array();

	foreach ( $orders as $order ) {
		$revenue += (float) $order->get_total();
		foreach ( $order->get_items() as $item ) {
			$product_id = $item->get_product_id();
			if ( ! isset( $items[ $product_id ] ) ) {
				$items[ $product_id ] = array(
					'name' => $item->get_name(),
					'qty'  => 0,
				);
			}
			$items[ $product_id ]['qty'] += (int) $item->get_quantity();
		}
	}

	arsort( $items );
	?>
	<div class="netelec-stats">
		<div class="netelec-stats__cards">
			<div class="netelec-stats__card">
				<span>فروش</span>
				<strong><?php echo wp_kses_post( wc_price( $revenue ) ); ?></strong>
			</div>
			<div class="netelec-stats__card">
				<span>سفارش پرداخت‌شده</span>
				<strong><?php echo esc_html( number_format_i18n( count( $orders ) ) ); ?></strong>
			</div>
			<div class="netelec-stats__card">
				<span>میانگین سفارش</span>
				<strong><?php echo wp_kses_post( wc_price( count( $orders ) ? $revenue / count( $orders ) : 0 ) ); ?></strong>
			</div>
		</div>

		<?php if ( $items ) : ?>
			<table class="widefat striped" style="margin-top:12px">
				<thead><tr><th>پرفروش‌ترین محصولات</th><th style="width:70px">تعداد</th></tr></thead>
				<tbody>
					<?php foreach ( array_slice( $items, 0, 5, true ) as $product_id => $row ) : ?>
						<tr>
							<td><a href="<?php echo esc_url( get_edit_post_link( $product_id ) ); ?>"><?php echo esc_html( $row['name'] ); ?></a></td>
							<td><?php echo esc_html( number_format_i18n( $row['qty'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p style="margin-top:12px;color:#64748b">هنوز سفارش پرداخت‌شده‌ای در ۳۰ روز گذشته ثبت نشده است.</p>
		<?php endif; ?>

		<p style="margin-top:12px">
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>">مدیریت سفارش‌ها</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>">مدیریت محصولات</a>
		</p>
	</div>
	<style>
		.netelec-stats__cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
		.netelec-stats__card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px}
		.netelec-stats__card span{display:block;font-size:11px;color:#64748b;margin-bottom:4px}
		.netelec-stats__card strong{font-size:15px}
		@media(max-width:782px){.netelec-stats__cards{grid-template-columns:1fr}}
	</style>
	<?php
}
