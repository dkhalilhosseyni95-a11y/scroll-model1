<?php
/**
 * Login and registration screen.
 *
 * Password login and registration use WooCommerce's own handlers and nonces.
 * Phone (OTP) login and phone-verified registration are only offered when the
 * MOON Companion plugin (Moon_OTP) is active; without it the screen falls back
 * to the native WooCommerce forms instead of showing controls that cannot work.
 * When the Digits plugin is active its own OTP screen replaces this form.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

// Optional external login/registration plugin shortcode set in the panel.
$moon_auth_shortcode = class_exists( 'Moon_Settings' ) ? trim( (string) Moon_Settings::get( 'auth_shortcode', '' ) ) : '';
if ( $moon_auth_shortcode ) {
	echo '<div class="moon-auth moon-auth--single">' . do_shortcode( wp_kses_post( $moon_auth_shortcode ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$moon_has_otp   = class_exists( 'Moon_Auth' ) && Moon_Auth::enabled();
$moon_mode      = $moon_has_otp ? 'otp' : 'password';
$moon_register  = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$moon_digits    = '';
$moon_redirect  = isset( $_GET['redirect'] ) ? esc_url_raw( wp_unslash( $_GET['redirect'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$moon_lost      = wc_lostpassword_url();
?>

<div class="moon-auth moon-auth--split" data-moon-auth>
	<?php if ( $moon_digits ) : ?>
		<div class="moon-auth__digits">
			<?php echo $moon_digits; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Digits shortcode output. ?>
		</div>
	<?php else : ?>

	<div class="moon-auth__shell">
		<div class="moon-auth__card">
			<div class="moon-auth__tabs" role="tablist">
				<?php if ( $moon_has_otp && 'otp' === $moon_mode ) : ?>
					<button type="button" class="moon-auth__tab is-active" role="tab" data-moon-auth-tab="otp" aria-selected="true"><?php esc_html_e( 'ورود با کد پیامکی', 'moon-theme' ); ?></button>
					<button type="button" class="moon-auth__tab" role="tab" data-moon-auth-tab="login" aria-selected="false"><?php esc_html_e( 'ورود با رمز', 'moon-theme' ); ?></button>
				<?php else : ?>
					<button type="button" class="moon-auth__tab is-active" role="tab" data-moon-auth-tab="login" aria-selected="true"><?php esc_html_e( 'ورود', 'moon-theme' ); ?></button>
					<?php if ( $moon_has_otp ) : ?>
						<button type="button" class="moon-auth__tab" role="tab" data-moon-auth-tab="otp" aria-selected="false"><?php esc_html_e( 'ورود با کد پیامکی', 'moon-theme' ); ?></button>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( $moon_register ) : ?>
					<button type="button" class="moon-auth__tab" role="tab" data-moon-auth-tab="register" aria-selected="false"><?php esc_html_e( 'ثبت‌نام', 'moon-theme' ); ?></button>
				<?php endif; ?>
			</div>

			<?php if ( $moon_has_otp ) : ?>
			<?php /* ---------------- Phone login ---------------- */ ?>
			<div class="moon-auth__panel<?php echo 'otp' === $moon_mode ? ' is-active' : ''; ?>" data-moon-auth-panel="otp" role="tabpanel">
				<p class="moon-auth__eyebrow"><?php esc_html_e( 'ورود سریع', 'moon-theme' ); ?></p>
				<h2><?php esc_html_e( 'ورود با شماره موبایل', 'moon-theme' ); ?></h2>
				<p class="moon-auth__hint"><?php esc_html_e( 'شماره موبایل خود را وارد کنید؛ کد تأیید پیامک می‌شود و بدون رمز عبور وارد حساب می‌شوید.', 'moon-theme' ); ?></p>

				<form class="moon-auth__form" data-moon-otp-form novalidate>
					<label class="moon-field moon-field--inline">
						<span class="moon-field__grow">
							<span><?php esc_html_e( 'شماره موبایل', 'moon-theme' ); ?></span>
							<input type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="۰۹۱۲۳۴۵۶۷۸۹" required>
						</span>
						<button type="button" class="moon-auth__send" data-moon-otp-send><?php esc_html_e( 'ارسال کد', 'moon-theme' ); ?></button>
					</label>

					<label class="moon-field">
						<span><?php esc_html_e( 'کد تأیید', 'moon-theme' ); ?></span>
						<input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="- - - - - -">
					</label>

					<button type="submit" class="moon-btn moon-btn--dark moon-auth__submit"><?php esc_html_e( 'ورود به حساب', 'moon-theme' ); ?></button>
					<p class="moon-auth__note" data-moon-otp-note role="status" aria-live="polite"></p>
					<p class="moon-auth__alt"><button type="button" class="moon-linkbtn" data-moon-otp-change><?php esc_html_e( 'تغییر شماره موبایل', 'moon-theme' ); ?></button></p>
				</form>
			</div>
			<?php endif; ?>

			<?php /* ---------------- Password login ---------------- */ ?>
			<div class="moon-auth__panel<?php echo ( $moon_has_otp && 'otp' === $moon_mode ) ? '' : ' is-active'; ?>" data-moon-auth-panel="login" role="tabpanel">
				<p class="moon-auth__eyebrow"><?php esc_html_e( 'خوش آمدید', 'moon-theme' ); ?></p>
				<h2><?php esc_html_e( 'ورود به حساب', 'moon-theme' ); ?></h2>
				<p class="moon-auth__hint"><?php esc_html_e( 'با شماره موبایل یا ایمیل و رمز عبور وارد شوید.', 'moon-theme' ); ?></p>

				<form class="woocommerce-form woocommerce-form-login login moon-auth__form" method="post" novalidate>
					<?php do_action( 'woocommerce_login_form_start' ); ?>

					<label class="moon-field">
						<span><?php esc_html_e( 'شماره موبایل یا ایمیل', 'moon-theme' ); ?></span>
						<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required>
					</label>

					<label class="moon-field">
						<span><?php esc_html_e( 'رمز عبور', 'moon-theme' ); ?></span>
						<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required>
					</label>

					<?php do_action( 'woocommerce_login_form' ); ?>

					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>

					<?php if ( $moon_redirect ) : ?>
						<input type="hidden" name="redirect" value="<?php echo esc_attr( $moon_redirect ); ?>" />
					<?php endif; ?>

					<div class="moon-auth__row">
						<label class="woocommerce-form__label woocommerce-form__label-for-checkbox inline moon-auth__remember">
							<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever">
							<span><?php esc_html_e( 'مرا به خاطر بسپار', 'moon-theme' ); ?></span>
						</label>
						<a class="moon-auth__forgot" href="<?php echo esc_url( $moon_lost ); ?>"><?php esc_html_e( 'رمز عبور را فراموش کرده‌اید؟', 'moon-theme' ); ?></a>
					</div>

					<button type="submit" class="moon-btn moon-btn--dark moon-auth__submit" name="login" value="<?php esc_attr_e( 'ورود', 'moon-theme' ); ?>"><?php esc_html_e( 'ورود', 'moon-theme' ); ?></button>

					<?php do_action( 'woocommerce_login_form_end' ); ?>
				</form>

				<?php if ( $moon_register ) : ?>
					<p class="moon-auth__switch">
						<?php esc_html_e( 'حساب کاربری ندارید؟', 'moon-theme' ); ?>
						<button type="button" class="moon-linkbtn" data-moon-auth-tab="register"><?php esc_html_e( 'ساخت حساب جدید', 'moon-theme' ); ?></button>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( $moon_register ) : ?>
				<?php /* ---------------- Registration ---------------- */ ?>
				<?php if ( $moon_has_otp ) : ?>
				<div class="moon-auth__panel" data-moon-auth-panel="register" role="tabpanel">
					<p class="moon-auth__eyebrow"><?php esc_html_e( 'عضو جدید', 'moon-theme' ); ?></p>
					<h2><?php esc_html_e( 'ساخت حساب کاربری', 'moon-theme' ); ?></h2>
					<p class="moon-auth__hint"><?php esc_html_e( 'با تأیید کد پیامکی، اگر حساب نداشته باشید به‌صورت خودکار ساخته می‌شود؛ نام و آدرس را بعداً از پنل کاربری کامل کنید.', 'moon-theme' ); ?></p>
					<button type="button" class="moon-btn moon-btn--dark moon-auth__submit" data-moon-auth-tab="otp"><?php esc_html_e( 'ورود یا ثبت‌نام با شماره موبایل', 'moon-theme' ); ?></button>
				</div>
				<?php else : ?>
				<div class="moon-auth__panel" data-moon-auth-panel="register" role="tabpanel">
					<p class="moon-auth__eyebrow"><?php esc_html_e( 'عضو جدید', 'moon-theme' ); ?></p>
					<h2><?php esc_html_e( 'ساخت حساب کاربری', 'moon-theme' ); ?></h2>
					<p class="moon-auth__hint"><?php esc_html_e( 'سفارش‌ها، آدرس‌ها و علاقه‌مندی‌هایتان یک‌جا ذخیره می‌شود.', 'moon-theme' ); ?></p>

					<form method="post" class="woocommerce-form woocommerce-form-register register moon-auth__form" <?php do_action( 'woocommerce_register_form_tag' ); ?> novalidate>
						<?php do_action( 'woocommerce_register_form_start' ); ?>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
							<label class="moon-field">
								<span><?php esc_html_e( 'نام کاربری', 'moon-theme' ); ?></span>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>" required>
							</label>
						<?php endif; ?>

						<label class="moon-field">
							<span><?php esc_html_e( 'ایمیل', 'moon-theme' ); ?></span>
							<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" dir="ltr" value="<?php echo ( ! empty( $_POST['email'] ) && is_string( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>" required>
						</label>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
							<label class="moon-field">
								<span><?php esc_html_e( 'رمز عبور', 'moon-theme' ); ?></span>
								<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required>
								<span class="moon-field__hint"><?php esc_html_e( 'حداقل ۶ کاراکتر؛ ترکیبی از حرف و عدد امن‌تر است.', 'moon-theme' ); ?></span>
							</label>
						<?php else : ?>
							<p class="moon-auth__hint"><?php esc_html_e( 'لینک تنظیم رمز عبور به ایمیل شما ارسال می‌شود.', 'moon-theme' ); ?></p>
						<?php endif; ?>

						<?php do_action( 'woocommerce_register_form' ); ?>

						<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
						<button type="submit" class="moon-btn moon-btn--dark moon-auth__submit" name="register" value="<?php esc_attr_e( 'ثبت‌نام', 'moon-theme' ); ?>"><?php esc_html_e( 'ثبت‌نام', 'moon-theme' ); ?></button>

						<?php do_action( 'woocommerce_register_form_end' ); ?>
					</form>

					<p class="moon-auth__switch">
						<?php esc_html_e( 'قبلاً ثبت‌نام کرده‌اید؟', 'moon-theme' ); ?>
						<button type="button" class="moon-linkbtn" data-moon-auth-tab="login"><?php esc_html_e( 'ورود به حساب', 'moon-theme' ); ?></button>
					</p>
				</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<aside class="moon-auth__aside" aria-hidden="true">
			<p class="moon-auth__aside-brand">MOON</p>
			<p class="moon-auth__aside-title"><?php esc_html_e( 'حساب شما، یک‌جای همه‌چیز', 'moon-theme' ); ?></p>
			<ul class="moon-auth__aside-list">
				<li><?php moon_the_icon( 'shopping-bag', 18 ); ?><span><?php esc_html_e( 'پیگیری سفارش‌ها و سوابق خرید', 'moon-theme' ); ?></span></li>
				<li><?php moon_the_icon( 'heart', 18 ); ?><span><?php esc_html_e( 'ذخیره علاقه‌مندی‌ها روی حساب شما', 'moon-theme' ); ?></span></li>
				<li><?php moon_the_icon( 'truck', 18 ); ?><span><?php esc_html_e( 'ثبت سریع آدرس و تسویه آسان‌تر', 'moon-theme' ); ?></span></li>
			</ul>
		</aside>
	</div>

	<?php endif; ?>
</div>
