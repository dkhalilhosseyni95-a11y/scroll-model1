<?php
/**
 * MOON → ورود پیامکی: provider connection, OTP rules and test tools.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_sms          = Moon_SMS::settings();
$moon_sms_status   = Moon_SMS::status();
$moon_sms_providers = Moon_SMS::providers();
$moon_sms_current  = isset( $moon_sms_providers[ $moon_sms['provider'] ] ) ? $moon_sms['provider'] : '';
$moon_sms_detail   = isset( $_GET['moon_sms_notice'] ) ? sanitize_key( wp_unslash( $_GET['moon_sms_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$moon_sms_messages = array(
	'saved'       => __( 'تنظیمات ورود پیامکی ذخیره شد.', 'moon-theme' ),
	'test-ok'     => __( 'اتصال سرویس پیامکی تأیید شد.', 'moon-theme' ),
	'test-skip'   => __( 'اطلاعات ذخیره شد؛ این سرویس تست اتصال خودکار ندارد. یک پیامک آزمایشی بفرستید.', 'moon-theme' ),
	'test-fail'   => __( 'تست اتصال ناموفق بود.', 'moon-theme' ),
	'sms-ok'      => __( 'پیامک آزمایشی ارسال شد.', 'moon-theme' ),
	'sms-fail'    => __( 'ارسال پیامک آزمایشی انجام نشد.', 'moon-theme' ),
	'log-cleared' => __( 'گزارش توسعه پاک شد.', 'moon-theme' ),
);
$moon_sms_detail_text = Moon_SMS_Admin::detail();
?>
<div class="wrap moon-admin" dir="rtl">
	<h1 class="moon-admin__title">
		<span class="moon-admin__mark">MOON</span>
		<?php esc_html_e( 'ورود پیامکی و سرویس پیامک', 'moon-theme' ); ?>
	</h1>

	<?php if ( $moon_sms_detail ) : ?>
		<div class="notice <?php echo in_array( $moon_sms_detail, array( 'test-ok', 'sms-ok', 'saved', 'log-cleared', 'test-skip' ), true ) ? 'notice-success' : 'notice-error'; ?> is-dismissible">
			<p>
				<?php echo esc_html( isset( $moon_sms_messages[ $moon_sms_detail ] ) ? $moon_sms_messages[ $moon_sms_detail ] : '' ); ?>
				<?php if ( $moon_sms_detail_text ) : ?>
					<br><span dir="auto"><?php echo esc_html( $moon_sms_detail_text ); ?></span>
				<?php endif; ?>
			</p>
		</div>
	<?php endif; ?>

	<div class="moon-sms-status moon-sms-status--<?php echo esc_attr( $moon_sms_status['state'] ); ?>">
		<span class="moon-sms-status__dot" aria-hidden="true"></span>
		<div>
			<strong><?php esc_html_e( 'وضعیت اتصال:', 'moon-theme' ); ?></strong>
			<?php echo esc_html( $moon_sms_status['label'] ); ?>
			<?php if ( $moon_sms['last_test_note'] && 'ok' === $moon_sms['last_test_state'] ) : ?>
				<br><small><?php echo esc_html( $moon_sms['last_test_note'] ); ?></small>
			<?php endif; ?>
			<?php if ( $moon_sms['last_error'] ) : ?>
				<br><small class="moon-sms-status__error"><?php echo esc_html( $moon_sms['last_error'] ); ?></small>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( ! Moon_SMS::is_configured() ) : ?>
		<p class="moon-panel-desc"><?php esc_html_e( 'تا زمانی که سرویس پیامکی تنظیم و تأیید نشود، ورود با کد پیامکی در سایت نمایش داده نمی‌شود و کاربران با رمز عبور وارد می‌شوند. هیچ کلید یا اتصال ساختگی ایجاد نمی‌شود.', 'moon-theme' ); ?></p>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="moon-sms-form">
		<input type="hidden" name="action" value="moon_sms">
		<input type="hidden" name="moon_sms_action" value="save">
		<?php wp_nonce_field( 'moon_sms' ); ?>

		<section class="moon-box">
			<h2><?php esc_html_e( 'وضعیت و سرویس‌دهنده', 'moon-theme' ); ?></h2>

			<div class="moon-fields">
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_enabled"><?php esc_html_e( 'فعال‌سازی ورود پیامکی', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<label class="moon-toggle">
							<input type="checkbox" id="moon_sms_enabled" name="moon_sms[enabled]" value="1" <?php checked( ! empty( $moon_sms['enabled'] ) ); ?>>
							<span><?php esc_html_e( 'فعال', 'moon-theme' ); ?></span>
						</label>
						<p class="moon-field__desc"><?php esc_html_e( 'با غیرفعال کردن، فرم ورود پیامکی از صفحه حساب حذف و ورود با رمز عبور نمایش داده می‌شود.', 'moon-theme' ); ?></p>
					</div>
				</div>

				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_provider"><?php esc_html_e( 'سرویس‌دهنده پیامک', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<select id="moon_sms_provider" name="moon_sms[provider]">
							<option value=""><?php esc_html_e( '— انتخاب کنید —', 'moon-theme' ); ?></option>
							<?php foreach ( $moon_sms_providers as $moon_sms_id => $moon_sms_provider ) : ?>
								<option value="<?php echo esc_attr( $moon_sms_id ); ?>" <?php selected( $moon_sms_current, $moon_sms_id ); ?>><?php echo esc_html( $moon_sms_provider['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="moon-field__desc"><?php esc_html_e( 'برای اتصال سرویس دیگر، یک آداپتور با فیلتر moon_sms_providers اضافه کنید یا گزینه «سرویس اختصاصی» را انتخاب کنید.', 'moon-theme' ); ?></p>
					</div>
				</div>

				<?php if ( $moon_sms_current ) : ?>
					<p class="moon-field__desc moon-sms-provider-note"><?php echo esc_html( $moon_sms_providers[ $moon_sms_current ]['note'] ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="moon-box">
			<h2><?php esc_html_e( 'کلیدها و شناسه‌ها', 'moon-theme' ); ?></h2>

			<div class="moon-fields">
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_api_key"><?php esc_html_e( 'API Key', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="password" id="moon_sms_api_key" name="moon_sms[api_key]" value="" class="regular-text moon-ltr" dir="ltr" autocomplete="new-password" placeholder="<?php echo esc_attr( Moon_SMS::has_secret( 'api_key' ) ? Moon_SMS::mask( Moon_SMS::decrypt( $moon_sms['api_key'] ) ) : __( 'وارد نشده', 'moon-theme' ) ); ?>">
						<p class="moon-field__desc">
							<?php esc_html_e( 'کلید ذخیره‌شده هرگز نمایش داده نمی‌شود. برای جایگزینی، مقدار جدید را وارد کنید؛ خالی گذاشتن فیلد، کلید فعلی را نگه می‌دارد.', 'moon-theme' ); ?>
						</p>
						<?php if ( Moon_SMS::has_secret( 'api_key' ) ) : ?>
							<label class="moon-checkbox"><input type="checkbox" name="moon_sms[delete_api_key]" value="1"> <span><?php esc_html_e( 'حذف کلید ذخیره‌شده', 'moon-theme' ); ?></span></label>
						<?php endif; ?>
					</div>
				</div>

				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_api_token"><?php esc_html_e( 'API Token (در صورت نیاز)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="password" id="moon_sms_api_token" name="moon_sms[api_token]" value="" class="regular-text moon-ltr" dir="ltr" autocomplete="new-password" placeholder="<?php echo esc_attr( Moon_SMS::has_secret( 'api_token' ) ? Moon_SMS::mask( Moon_SMS::decrypt( $moon_sms['api_token'] ) ) : __( 'وارد نشده', 'moon-theme' ) ); ?>">
						<?php if ( Moon_SMS::has_secret( 'api_token' ) ) : ?>
							<label class="moon-checkbox"><input type="checkbox" name="moon_sms[delete_api_token]" value="1"> <span><?php esc_html_e( 'حذف توکن ذخیره‌شده', 'moon-theme' ); ?></span></label>
						<?php endif; ?>
					</div>
				</div>

				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_sender"><?php esc_html_e( 'شماره فرستنده / خط', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="text" id="moon_sms_sender" name="moon_sms[sender]" value="<?php echo esc_attr( $moon_sms['sender'] ); ?>" class="regular-text moon-ltr" dir="ltr">
					</div>
				</div>

				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_pattern"><?php esc_html_e( 'شناسه الگو (Pattern / bodyId / templateId)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="text" id="moon_sms_pattern" name="moon_sms[pattern_id]" value="<?php echo esc_attr( $moon_sms['pattern_id'] ); ?>" class="regular-text moon-ltr" dir="ltr">
						<p class="moon-field__desc"><?php esc_html_e( 'اگر سرویس شما ارسال با الگو دارد، شناسه الگو را وارد کنید تا کد با قالب تأییدشده ارسال شود.', 'moon-theme' ); ?></p>
					</div>
				</div>

				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_template"><?php esc_html_e( 'متن پیامک کد', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<textarea id="moon_sms_template" name="moon_sms[otp_template]" rows="3" class="large-text"><?php echo esc_textarea( $moon_sms['otp_template'] ); ?></textarea>
						<p class="moon-field__desc"><?php esc_html_e( 'جای‌نگهدارها: {code} برای کد و {site} برای نام سایت.', 'moon-theme' ); ?></p>
					</div>
				</div>
			</div>
		</section>

		<section class="moon-box">
			<h2><?php esc_html_e( 'قواعد امنیتی کد یکبارمصرف', 'moon-theme' ); ?></h2>
			<div class="moon-fields">
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_ttl"><?php esc_html_e( 'مدت اعتبار کد (ثانیه)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="number" id="moon_sms_ttl" name="moon_sms[ttl]" value="<?php echo esc_attr( (string) $moon_sms['ttl'] ); ?>" min="60" max="900" class="small-text">
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_cooldown"><?php esc_html_e( 'فاصله ارسال مجدد (ثانیه)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="number" id="moon_sms_cooldown" name="moon_sms[cooldown]" value="<?php echo esc_attr( (string) $moon_sms['cooldown'] ); ?>" min="30" max="300" class="small-text">
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_hourly"><?php esc_html_e( 'حداکثر ارسال برای هر شماره در ساعت', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="number" id="moon_sms_hourly" name="moon_sms[hourly_limit]" value="<?php echo esc_attr( (string) $moon_sms['hourly_limit'] ); ?>" min="1" max="20" class="small-text">
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_ip"><?php esc_html_e( 'حداکثر درخواست از هر IP در ساعت', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="number" id="moon_sms_ip" name="moon_sms[ip_hourly_limit]" value="<?php echo esc_attr( (string) $moon_sms['ip_hourly_limit'] ); ?>" min="1" max="200" class="small-text">
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_attempts"><?php esc_html_e( 'تعداد تلاش مجاز برای هر کد', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="number" id="moon_sms_attempts" name="moon_sms[max_attempts]" value="<?php echo esc_attr( (string) $moon_sms['max_attempts'] ); ?>" min="3" max="10" class="small-text">
					</div>
				</div>
			</div>
		</section>

		<section class="moon-box">
			<h2><?php esc_html_e( 'سرویس اختصاصی (HTTP)', 'moon-theme' ); ?></h2>
			<p class="moon-field__desc"><?php esc_html_e( 'فقط زمانی لازم است که «سرویس اختصاصی» را انتخاب کرده باشید. جای‌نگهدارها در آدرس، هدرها و بدنه جایگزین می‌شوند.', 'moon-theme' ); ?></p>
			<div class="moon-fields">
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_custom_url"><?php esc_html_e( 'آدرس درخواست', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="url" id="moon_sms_custom_url" name="moon_sms[custom_url]" value="<?php echo esc_attr( $moon_sms['custom_url'] ); ?>" class="large-text moon-ltr" dir="ltr" placeholder="https://api.example.com/send?to={phone}&text={message}">
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_custom_method"><?php esc_html_e( 'متد', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<select id="moon_sms_custom_method" name="moon_sms[custom_method]">
							<option value="POST" <?php selected( $moon_sms['custom_method'], 'POST' ); ?>>POST</option>
							<option value="GET" <?php selected( $moon_sms['custom_method'], 'GET' ); ?>>GET</option>
						</select>
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_custom_headers"><?php esc_html_e( 'هدرها (هر خط: Name: Value)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<textarea id="moon_sms_custom_headers" name="moon_sms[custom_headers]" rows="3" class="large-text moon-ltr" dir="ltr" placeholder="Authorization: Bearer {api_key}"><?php echo esc_textarea( $moon_sms['custom_headers'] ); ?></textarea>
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_custom_body"><?php esc_html_e( 'بدنه درخواست', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<textarea id="moon_sms_custom_body" name="moon_sms[custom_body]" rows="3" class="large-text moon-ltr" dir="ltr" placeholder='{"to":"{phone}","text":"{message}"}'><?php echo esc_textarea( $moon_sms['custom_body'] ); ?></textarea>
					</div>
				</div>
				<div class="moon-field">
					<label class="moon-field__label" for="moon_sms_custom_success"><?php esc_html_e( 'متن موفقیت در پاسخ (اختیاری)', 'moon-theme' ); ?></label>
					<div class="moon-field__control">
						<input type="text" id="moon_sms_custom_success" name="moon_sms[custom_success]" value="<?php echo esc_attr( $moon_sms['custom_success'] ); ?>" class="regular-text moon-ltr" dir="ltr">
						<p class="moon-field__desc"><?php esc_html_e( 'اگر پاسخ سرویس باید شامل این عبارت باشد تا ارسال موفق شمرده شود.', 'moon-theme' ); ?></p>
					</div>
				</div>
			</div>
		</section>

		<p class="moon-admin__save">
			<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'ذخیره تنظیمات پیامک', 'moon-theme' ); ?></button>
		</p>
	</form>

	<section class="moon-box">
		<h2><?php esc_html_e( 'تست سرویس', 'moon-theme' ); ?></h2>
		<p><?php esc_html_e( 'ابتدا تنظیمات را ذخیره کنید، سپس اتصال را بررسی کنید. تست اتصال هیچ پیامکی ارسال نمی‌کند.', 'moon-theme' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="moon-sms-test">
			<input type="hidden" name="action" value="moon_sms">
			<input type="hidden" name="moon_sms_action" value="test">
			<?php wp_nonce_field( 'moon_sms' ); ?>
			<button type="submit" class="button"><?php esc_html_e( 'تست اتصال', 'moon-theme' ); ?></button>
		</form>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="moon-sms-test">
			<input type="hidden" name="action" value="moon_sms">
			<input type="hidden" name="moon_sms_action" value="test_sms">
			<?php wp_nonce_field( 'moon_sms' ); ?>
			<label class="screen-reader-text" for="moon_sms_test_phone"><?php esc_html_e( 'شماره موبایل آزمایشی', 'moon-theme' ); ?></label>
			<input type="tel" id="moon_sms_test_phone" name="test_phone" placeholder="09123456789" class="moon-ltr" dir="ltr" required>
			<button type="submit" class="button"><?php esc_html_e( 'ارسال پیامک آزمایشی', 'moon-theme' ); ?></button>
		</form>
	</section>

	<?php
	$moon_sms_log = class_exists( 'Moon_SMS_Adapter_Log' ) ? Moon_SMS_Adapter_Log::recent() : array();
	?>
	<?php if ( $moon_sms_log ) : ?>
		<section class="moon-box">
			<h2><?php esc_html_e( 'گزارش حالت توسعه', 'moon-theme' ); ?></h2>
			<p class="moon-field__desc"><?php esc_html_e( 'این پیام‌ها فقط در محیط توسعه ذخیره شده‌اند و ارسال نشده‌اند. در محیط production این آداپتور کار نمی‌کند.', 'moon-theme' ); ?></p>
			<table class="widefat striped moon-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'زمان', 'moon-theme' ); ?></th>
						<th><?php esc_html_e( 'شماره', 'moon-theme' ); ?></th>
						<th><?php esc_html_e( 'کد', 'moon-theme' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $moon_sms_log as $moon_sms_entry ) : ?>
						<tr>
							<td><?php echo esc_html( date_i18n( 'Y/m/d H:i:s', (int) $moon_sms_entry['time'] ) ); ?></td>
							<td dir="ltr"><?php echo esc_html( $moon_sms_entry['phone'] ); ?></td>
							<td dir="ltr"><code><?php echo esc_html( $moon_sms_entry['code'] ); ?></code></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="moon_sms">
				<input type="hidden" name="moon_sms_action" value="clear_log">
				<?php wp_nonce_field( 'moon_sms' ); ?>
				<button type="submit" class="button button-link-delete"><?php esc_html_e( 'پاک کردن گزارش', 'moon-theme' ); ?></button>
			</form>
		</section>
	<?php endif; ?>
</div>
