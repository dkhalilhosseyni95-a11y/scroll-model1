<?php
/**
 * My Account > Addresses.
 *
 * Address data comes from wc_get_account_formatted_address(); the edit links
 * go to the native `edit-address` endpoint whose form WooCommerce validates.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$moon_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'آدرس صورتحساب', 'moon-theme' ),
			'shipping' => __( 'آدرس ارسال', 'moon-theme' ),
		),
		$moon_customer_id
	);
} else {
	$moon_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'آدرس صورتحساب', 'moon-theme' ),
		),
		$moon_customer_id
	);
}
?>
<section class="moon-dash">
	<h2 class="moon-account__heading"><?php esc_html_e( 'آدرس‌های من', 'moon-theme' ); ?></h2>
	<p class="moon-dash__lead">
		<?php echo esc_html( apply_filters( 'woocommerce_my_account_my_address_description', __( 'آدرس‌های زیر به‌صورت پیش‌فرض در صفحه پرداخت استفاده می‌شوند.', 'moon-theme' ) ) ); ?>
	</p>

	<div class="moon-addresses">
		<?php foreach ( $moon_addresses as $moon_name => $moon_title ) : ?>
			<?php $moon_address = wc_get_account_formatted_address( $moon_name ); ?>
			<article class="moon-address">
				<header class="moon-address__head">
					<h3><?php echo esc_html( $moon_title ); ?></h3>
					<a class="moon-linkbtn" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $moon_name ) ); ?>">
						<?php echo $moon_address ? esc_html__( 'ویرایش', 'moon-theme' ) : esc_html__( 'افزودن', 'moon-theme' ); ?>
					</a>
				</header>
				<address>
					<?php echo $moon_address ? wp_kses_post( $moon_address ) : esc_html__( 'هنوز آدرسی ثبت نشده است.', 'moon-theme' ); ?>
					<?php do_action( 'woocommerce_my_account_after_my_address', $moon_name ); ?>
				</address>
			</article>
		<?php endforeach; ?>
	</div>
</section>
