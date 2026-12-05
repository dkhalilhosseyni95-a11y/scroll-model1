<?php
/**
 * My Account > Orders.
 *
 * Keeps WooCommerce's order query, pagination and per-order actions (pay,
 * cancel, ...) intact; only the presentation is replaced.
 *
 * @package Moon_Theme
 *
 * @var bool   $has_orders      Whether the customer has orders.
 * @var object $customer_orders Paginated order query result.
 * @var int    $current_page    Current page number.
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );
?>
<section class="moon-dash" aria-labelledby="moon-orders-title">
	<h2 id="moon-orders-title" class="moon-account__heading"><?php esc_html_e( 'سفارش‌های من', 'moon-theme' ); ?></h2>

	<?php if ( $has_orders ) : ?>
		<div class="moon-orders">
			<?php
			foreach ( $customer_orders->orders as $moon_customer_order ) {
				$moon_order = wc_get_order( $moon_customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				if ( $moon_order ) {
					moon_account_order_card( $moon_order );
				}
			}
			?>
		</div>

		<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>

		<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
			<nav class="moon-account__pager" aria-label="<?php esc_attr_e( 'صفحه‌بندی سفارش‌ها', 'moon-theme' ); ?>">
				<?php if ( 1 !== $current_page ) : ?>
					<a class="moon-btn moon-btn--outline" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php esc_html_e( 'صفحه قبل', 'moon-theme' ); ?></a>
				<?php endif; ?>
				<span class="moon-account__pager-info">
					<?php echo esc_html( sprintf( '%s / %s', number_format_i18n( $current_page ), number_format_i18n( (int) $customer_orders->max_num_pages ) ) ); ?>
				</span>
				<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
					<a class="moon-btn moon-btn--outline" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><?php esc_html_e( 'صفحه بعد', 'moon-theme' ); ?></a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<div class="moon-empty">
			<?php moon_the_icon( 'shopping-bag', 28 ); ?>
			<p><?php esc_html_e( 'هنوز سفارشی ثبت نشده است.', 'moon-theme' ); ?></p>
			<a class="moon-btn moon-btn--dark" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'moon-theme' ); ?></a>
		</div>
	<?php endif; ?>
</section>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
