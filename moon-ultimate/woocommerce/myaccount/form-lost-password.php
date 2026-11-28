<?php
/**
 * Lost password form.
 *
 * Keeps the `wc_reset_password` flag and `lost_password` nonce WooCommerce
 * verifies in WC_Form_Handler::process_lost_password().
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
?>
<div class="moon-auth moon-auth--single">
	<div class="moon-auth__panel is-active">
		<h2><?php esc_html_e( 'بازیابی رمز عبور', 'moon-theme' ); ?></h2>
		<p class="moon-auth__hint"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_message', __( 'نام کاربری یا ایمیل خود را وارد کنید تا لینک تنظیم رمز جدید برایتان ارسال شود.', 'moon-theme' ) ) ); ?></p>

		<form method="post" class="woocommerce-ResetPassword lost_reset_password moon-auth__form" novalidate>
			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first moon-field">
				<label for="user_login"><?php esc_html_e( 'نام کاربری یا ایمیل', 'moon-theme' ); ?></label>
				<input class="woocommerce-Input woocommerce-Input--text input-text" type="text" name="user_login" id="user_login" autocomplete="username" dir="ltr" required aria-required="true" />
			</p>

			<?php do_action( 'woocommerce_lostpassword_form' ); ?>

			<p class="woocommerce-form-row form-row">
				<input type="hidden" name="wc_reset_password" value="true" />
				<button type="submit" class="moon-btn moon-btn--dark moon-auth__submit woocommerce-Button button" value="<?php esc_attr_e( 'ارسال لینک بازیابی', 'moon-theme' ); ?>"><?php esc_html_e( 'ارسال لینک بازیابی', 'moon-theme' ); ?></button>
			</p>

			<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>
		</form>

		<div class="moon-auth__alt">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'بازگشت به ورود', 'moon-theme' ); ?></a>
		</div>
	</div>
</div>
<?php do_action( 'woocommerce_after_lost_password_form' ); ?>
