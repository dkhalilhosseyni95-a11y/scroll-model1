<?php
/**
 * My Account helpers.
 *
 * Presentation helpers used by woocommerce/myaccount/*. Nothing here changes
 * authentication, nonces or WooCommerce's form handlers.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon name for a My Account endpoint.
 *
 * @param string $endpoint Endpoint slug.
 * @return string Icon file name (without extension).
 */
function moon_account_endpoint_icon( $endpoint ) {
	$map = array(
		'dashboard'       => 'home',
		'orders'          => 'shopping-bag',
		'downloads'       => 'download',
		'edit-address'    => 'map-pin',
		'edit-account'    => 'user',
		'customer-logout' => 'log-out',
	);

	$icon = isset( $map[ $endpoint ] ) ? $map[ $endpoint ] : 'chevron-left';

	/**
	 * Filter the icon used for an account menu item (e.g. plugin endpoints).
	 *
	 * @param string $icon     Icon name.
	 * @param string $endpoint Endpoint slug.
	 */
	return (string) apply_filters( 'moon_account_endpoint_icon', $icon, $endpoint );
}

/**
 * Print one order as a card (used on the dashboard and the orders list).
 *
 * @param WC_Order $order Order object.
 */
function moon_account_order_card( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	$status  = $order->get_status();
	$items   = array_slice( array_values( $order->get_items() ), 0, 3 );
	$more    = max( 0, count( $order->get_items() ) - 3 );
	$actions = function_exists( 'wc_get_account_orders_actions' ) ? wc_get_account_orders_actions( $order ) : array();
	$date    = $order->get_date_created();
	?>
	<article class="moon-order">
		<header class="moon-order__head">
			<div>
				<h4 class="moon-order__number">
					<?php
					/* translators: %s: order number. */
					echo esc_html( sprintf( __( 'سفارش %s', 'moon-theme' ), $order->get_order_number() ) );
					?>
				</h4>
				<?php if ( $date ) : ?>
					<time class="moon-order__date" datetime="<?php echo esc_attr( $date->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $date ) ); ?></time>
				<?php endif; ?>
			</div>
			<span class="moon-status moon-status--<?php echo esc_attr( sanitize_html_class( $status ) ); ?>"><?php echo esc_html( wc_get_order_status_name( $status ) ); ?></span>
		</header>

		<?php if ( $items ) : ?>
			<ul class="moon-order__items" aria-label="<?php esc_attr_e( 'کالاهای سفارش', 'moon-theme' ); ?>">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$product = $item instanceof WC_Order_Item_Product ? $item->get_product() : false;
					?>
					<li title="<?php echo esc_attr( $item->get_name() ); ?>">
						<?php if ( $product ) : ?>
							<?php echo wp_kses_post( $product->get_image( 'thumbnail', array( 'loading' => 'lazy', 'alt' => $item->get_name() ) ) ); ?>
						<?php else : ?>
							<span class="moon-order__noimg" aria-hidden="true"></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
				<?php if ( $more > 0 ) : ?>
					<li class="moon-order__more">+<?php echo esc_html( number_format_i18n( $more ) ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<footer class="moon-order__foot">
			<div class="moon-order__total">
				<span><?php esc_html_e( 'مبلغ کل', 'moon-theme' ); ?></span>
				<strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
			</div>
			<div class="moon-order__actions">
				<a class="moon-btn moon-btn--dark" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php esc_html_e( 'مشاهده سفارش', 'moon-theme' ); ?></a>
				<?php foreach ( $actions as $key => $action ) : ?>
					<?php
					if ( 'view' === $key || empty( $action['url'] ) ) {
						continue;
					}
					?>
					<a class="moon-btn moon-btn--outline <?php echo esc_attr( sanitize_html_class( $key ) ); ?>" href="<?php echo esc_url( $action['url'] ); ?>"><?php echo esc_html( $action['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</footer>
	</article>
	<?php
}


/** Remove the downloads endpoint from customer navigation (this store does not sell downloads). */
function moon_account_hide_downloads( $items ) {
	unset( $items['downloads'] );
	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'moon_account_hide_downloads', 99 );
