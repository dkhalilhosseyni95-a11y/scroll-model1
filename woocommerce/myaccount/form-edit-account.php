<?php
/**
 * My Account > Account details.
 *
 * Field names, the nonce and the `save_account_details` action are exactly
 * what WC_Form_Handler::save_account_details() expects, so validation, error
 * messages and password handling stay native to WooCommerce.
 *
 * @package Moon_Theme
 *
 * @var WP_User $user Current user.
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_edit_account_form' );
?>
<section class="moon-dash">
	<h2 class="moon-account__heading"><?php esc_html_e( 'اطلاعات حساب', 'moon-theme' ); ?></h2>

	<form class="woocommerce-EditAccountForm edit-account moon-form-card" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?>>

		<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

		<fieldset class="moon-fieldset">
			<legend><?php esc_html_e( 'مشخصات', 'moon-theme' ); ?></legend>
			<div class="moon-auth__row">
				<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first moon-field">
					<label for="account_first_name"><?php esc_html_e( 'نام', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" required aria-required="true" />
				</p>
				<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last moon-field">
					<label for="account_last_name"><?php esc_html_e( 'نام خانوادگی', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" required aria-required="true" />
				</p>
			</div>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide moon-field">
				<label for="account_display_name"><?php esc_html_e( 'نام نمایشی', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_display_name" id="account_display_name" aria-describedby="account_display_name_description" value="<?php echo esc_attr( $user->display_name ); ?>" required aria-required="true" />
				<small id="account_display_name_description" class="moon-field__hint"><?php esc_html_e( 'این نام در بخش دیدگاه‌ها و حساب کاربری شما نمایش داده می‌شود.', 'moon-theme' ); ?></small>
			</p>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide moon-field">
				<label for="account_email"><?php esc_html_e( 'ایمیل', 'moon-theme' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" dir="ltr" required aria-required="true" />
			</p>

			<?php do_action( 'woocommerce_edit_account_form_fields' ); ?>
		</fieldset>

		<fieldset class="moon-fieldset">
			<legend><?php esc_html_e( 'تغییر رمز عبور', 'moon-theme' ); ?></legend>
			<p class="moon-field__hint"><?php esc_html_e( 'اگر نمی‌خواهید رمز عبور را تغییر دهید، این بخش را خالی بگذارید.', 'moon-theme' ); ?></p>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide moon-field">
				<label for="password_current"><?php esc_html_e( 'رمز عبور فعلی', 'moon-theme' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_current" id="password_current" autocomplete="off" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide moon-field">
				<label for="password_1"><?php esc_html_e( 'رمز عبور جدید', 'moon-theme' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_1" id="password_1" autocomplete="off" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide moon-field">
				<label for="password_2"><?php esc_html_e( 'تکرار رمز عبور جدید', 'moon-theme' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_2" id="password_2" autocomplete="off" />
			</p>
		</fieldset>

		<?php do_action( 'woocommerce_edit_account_form' ); ?>

		<p class="moon-form-card__actions">
			<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
			<button type="submit" class="moon-btn moon-btn--dark woocommerce-Button button" name="save_account_details" value="<?php esc_attr_e( 'ذخیره تغییرات', 'moon-theme' ); ?>"><?php esc_html_e( 'ذخیره تغییرات', 'moon-theme' ); ?></button>
			<input type="hidden" name="action" value="save_account_details" />
		</p>

		<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
	</form>
</section>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
