<?php
/**
 * Lost password confirmation.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

wc_print_notice( esc_html__( 'ایمیل بازیابی رمز عبور ارسال شد.', 'moon-theme' ) );
?>
<div class="moon-auth moon-auth--single">
	<div class="moon-auth__panel is-active">
		<h2><?php esc_html_e( 'ایمیل خود را بررسی کنید', 'moon-theme' ); ?></h2>
		<p class="moon-auth__hint"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_confirmation_message', __( 'لینک تنظیم رمز جدید به ایمیل شما ارسال شد. اگر ایمیل را نمی‌بینید، پوشه هرزنامه را هم نگاه کنید.', 'moon-theme' ) ) ); ?></p>
		<div class="moon-auth__alt">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'بازگشت به ورود', 'moon-theme' ); ?></a>
		</div>
	</div>
</div>
<?php do_action( 'woocommerce_after_lost_password_confirmation_message' ); ?>
