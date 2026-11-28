<?php
/**
 * Reset password form.
 *
 * `reset_key` and `reset_login` come from WooCommerce and are verified
 * server-side together with the `reset_password` nonce.
 *
 * @package Moon_Theme
 *
 * @var array $args Template arguments (key, login).
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_reset_password_form' );
?>
<div class="moon-auth moon-auth--single">
	<div class="moon-auth__panel is-active">
		<h2><?php esc_html_e( 'تعیین رمز عبور جدید', 'moon-theme' ); ?></h2>
		<p class="moon-auth__hint"><?php echo esc_html( apply_filters( 'woocommerce_reset_password_message', __( 'رمز عبور جدید خود را وارد کنید.', 'moon-theme' ) ) ); ?></p>

		<form method="post" class="woocommerce-ResetPassword lost_reset_password moon-auth__form" novalidate>
			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first moon-field">
				<label for="password_1"><?php esc_html_e( 'رمز عبور جدید', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password_1" id="password_1" autocomplete="new-password" required aria-required="true" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last moon-field">
				<label for="password_2"><?php esc_html_e( 'تکرار رمز عبور', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password_2" id="password_2" autocomplete="new-password" required aria-required="true" />
			</p>

			<input type="hidden" name="reset_key" value="<?php echo esc_attr( $args['key'] ); ?>" />
			<input type="hidden" name="reset_login" value="<?php echo esc_attr( $args['login'] ); ?>" />

			<?php do_action( 'woocommerce_resetpassword_form' ); ?>

			<p class="woocommerce-form-row form-row">
				<input type="hidden" name="wc_reset_password" value="true" />
				<button type="submit" class="moon-btn moon-btn--dark moon-auth__submit woocommerce-Button button" value="<?php esc_attr_e( 'ذخیره رمز عبور', 'moon-theme' ); ?>"><?php esc_html_e( 'ذخیره رمز عبور', 'moon-theme' ); ?></button>
			</p>

			<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>
		</form>
	</div>
</div>
<?php do_action( 'woocommerce_after_reset_password_form' ); ?>
