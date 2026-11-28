<?php
/**
 * My Account > View order.
 *
 * The order tables themselves (products, totals, billing and shipping) are
 * produced by the standard `woocommerce_view_order` hooks so gateways and
 * extensions that add content there keep working.
 *
 * @package Moon_Theme
 *
 * @var int $order_id Order ID.
 */

defined( 'ABSPATH' ) || exit;

$moon_order = wc_get_order( $order_id );

if ( ! $moon_order ) {
	return;
}

$moon_notes = $moon_order->get_customer_order_notes();
?>
<section class="moon-vieworder">
	<a class="moon-linkbtn moon-vieworder__back" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">
		<?php esc_html_e( 'بازگشت به سفارش‌ها', 'moon-theme' ); ?>
	</a>

	<header class="moon-vieworder__head">
		<div>
			<h2 class="moon-account__heading">
				<?php
				/* translators: %s: order number. */
				echo esc_html( sprintf( __( 'سفارش شماره %s', 'moon-theme' ), $moon_order->get_order_number() ) );
				?>
			</h2>
			<p class="moon-vieworder__meta">
				<?php echo esc_html( wc_format_datetime( $moon_order->get_date_created() ) ); ?>
			</p>
		</div>
		<span class="moon-status moon-status--<?php echo esc_attr( sanitize_html_class( $moon_order->get_status() ) ); ?>"><?php echo esc_html( wc_get_order_status_name( $moon_order->get_status() ) ); ?></span>
	</header>

	<?php if ( $moon_notes ) : ?>
		<div class="moon-vieworder__notes">
			<h3><?php esc_html_e( 'یادداشت‌های سفارش', 'moon-theme' ); ?></h3>
			<ol class="commentlist notes">
				<?php foreach ( $moon_notes as $moon_note ) : ?>
					<li class="comment note">
						<div class="comment_container">
							<div class="comment-text">
								<p class="meta"><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $moon_note->comment_date ) ) ); ?></p>
								<div class="description"><?php echo wp_kses_post( wpautop( wptexturize( $moon_note->comment_content ) ) ); ?></div>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_view_order', $order_id ); ?>
</section>
