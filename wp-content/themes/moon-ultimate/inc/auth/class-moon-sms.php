<?php
/**
 * SMS gateway layer.
 *
 * The provider credentials live in one option (`moon_sms`), never in code.
 * API keys are encrypted at rest with a key derived from the site's salts, are
 * masked when shown again, and are never written to a log or an API response.
 *
 * A provider is an adapter class; adding a new gateway means adding a class and
 * registering it through the `moon_sms_adapters` filter.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * SMS settings, encryption and dispatch.
 */
class Moon_SMS {

	/**
	 * Option name.
	 */
	const OPTION = 'moon_sms';

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'          => 0,
			'provider'         => '',
			'api_key'          => '',
			'api_token'        => '',
			'sender'           => '',
			'pattern_id'       => '',
			'otp_template'     => 'کد ورود شما به {site}: {code}',
			'ttl'              => 120,
			'cooldown'         => 60,
			'hourly_limit'     => 5,
			'ip_hourly_limit'  => 20,
			'max_attempts'     => 5,
			'custom_url'       => '',
			'custom_method'    => 'POST',
			'custom_headers'   => '',
			'custom_body'      => '',
			'custom_success'   => '',
			'last_test'        => 0,
			'last_test_state'  => '',
			'last_test_note'   => '',
			'last_error'       => '',
			'last_error_time'  => 0,
		);
	}

	/**
	 * Stored settings merged over defaults.
	 *
	 * @return array
	 */
	public static function settings() {
		$stored = get_option( self::OPTION, array() );

		return wp_parse_args( is_array( $stored ) ? $stored : array(), self::defaults() );
	}

	/**
	 * One setting.
	 *
	 * @param string $key     Key.
	 * @param mixed  $default Fallback.
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$settings = self::settings();
		$value    = isset( $settings[ $key ] ) ? $settings[ $key ] : '';

		if ( null !== $default && ( '' === $value || null === $value ) ) {
			return $default;
		}

		return $value;
	}

	/**
	 * Provider catalogue shown in the panel.
	 *
	 * @return array
	 */
	public static function providers() {
		$providers = array(
			'kavenegar'  => array(
				'label'  => 'کاوه‌نگار (Kavenegar)',
				'key'    => true,
				'fields' => 'api_key, sender, pattern_id',
				'note'   => 'برای ارسال با الگو، شناسه الگو را وارد کنید؛ در غیر این صورت پیامک متنی با شماره فرستنده ارسال می‌شود.',
			),
			'melipayamak' => array(
				'label'  => 'ملی پیامک (Melipayamak)',
				'key'    => true,
				'fields' => 'api_key, sender, pattern_id',
				'note'   => 'شناسه الگو همان bodyId سرویس اشتراکی است. بدون شناسه، ارسال ساده با شماره فرستنده انجام می‌شود.',
			),
			'smsir'      => array(
				'label'  => 'SMS.ir',
				'key'    => true,
				'fields' => 'api_key, sender, pattern_id',
				'note'   => 'ارسال با الگو (Verify) نیازمند شناسه الگو است؛ متغیر کد با نام CODE ارسال می‌شود.',
			),
			'farazsms'   => array(
				'label'  => 'فراز اس‌ام‌اس (FarazSMS)',
				'key'    => true,
				'fields' => 'api_key, sender',
				'note'   => 'پیامک متنی از طریق API v1 فراز اس‌ام‌اس ارسال می‌شود.',
			),
			'ghasedak'   => array(
				'label'  => 'قاصدک (Ghasedak)',
				'key'    => true,
				'fields' => 'api_key, sender',
				'note'   => 'شماره خط (linenumber) را در فیلد شماره فرستنده وارد کنید.',
			),
			'custom'     => array(
				'label'  => 'سرویس اختصاصی (HTTP)',
				'key'    => false,
				'fields' => 'custom_url, custom_method, custom_headers, custom_body, custom_success',
				'note'   => 'آدرس، هدرها و بدنه درخواست را خودتان تعیین می‌کنید. جای‌نگهدارها: {phone}، {code}، {message}، {api_key}، {api_token}، {sender}، {pattern}.',
			),
			'log'        => array(
				'label'  => 'حالت توسعه (بدون ارسال واقعی)',
				'key'    => false,
				'fields' => '',
				'note'   => 'فقط برای محیط توسعه: پیامک ارسال نمی‌شود و آخرین پیام‌ها در همین صفحه (فقط برای مدیر) نمایش داده می‌شوند. در محیط production غیرفعال است.',
			),
		);

		/**
		 * Register a custom SMS adapter.
		 *
		 * @param array $providers Provider definitions.
		 */
		return apply_filters( 'moon_sms_providers', $providers );
	}

	/**
	 * Adapter instances.
	 *
	 * @return array id => Moon_SMS_Adapter
	 */
	public static function adapters() {
		static $adapters = null;

		if ( null !== $adapters ) {
			return $adapters;
		}

		$adapters = array();

		require_once MOON_THEME_DIR . '/inc/auth/adapters/class-moon-sms-adapter.php';

		foreach ( array( 'kavenegar', 'melipayamak', 'smsir', 'farazsms', 'ghasedak', 'custom', 'log' ) as $id ) {
			$class = 'Moon_SMS_Adapter_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $id ) ) );
			$file  = MOON_THEME_DIR . '/inc/auth/adapters/class-moon-sms-' . $id . '.php';

			if ( file_exists( $file ) ) {
				require_once $file;
			}

			if ( class_exists( $class ) ) {
				$adapters[ $id ] = new $class( self::settings() );
			}
		}

		/**
		 * Filter the instantiated adapters.
		 *
		 * @param array $adapters Adapters keyed by provider id.
		 */
		return apply_filters( 'moon_sms_adapters', $adapters );
	}

	/**
	 * Active adapter.
	 *
	 * @return Moon_SMS_Adapter|null
	 */
	public static function adapter() {
		$adapters = self::adapters();
		$provider = (string) self::get( 'provider', '' );

		return isset( $adapters[ $provider ] ) ? $adapters[ $provider ] : null;
	}

	/**
	 * Whether the gateway is ready to send.
	 *
	 * @return bool
	 */
	public static function is_configured() {
		if ( ! self::get( 'enabled' ) ) {
			return false;
		}

		$adapter = self::adapter();

		return $adapter ? $adapter->is_configured() : false;
	}

	/**
	 * Human status for the panel.
	 *
	 * @return array label, state
	 */
	public static function status() {
		if ( ! self::get( 'provider' ) ) {
			return array(
				'state' => 'unconfigured',
				'label' => __( 'تنظیم نشده', 'moon-theme' ),
			);
		}

		if ( ! self::get( 'enabled' ) ) {
			return array(
				'state' => 'off',
				'label' => __( 'غیرفعال', 'moon-theme' ),
			);
		}

		if ( ! self::is_configured() ) {
			return array(
				'state' => 'incomplete',
				'label' => __( 'ناقص — اطلاعات سرویس کامل نیست', 'moon-theme' ),
			);
		}

		$tested = (int) self::get( 'last_test', 0 );
		$state  = (string) self::get( 'last_test_state', '' );

		if ( ! $tested ) {
			return array(
				'state' => 'ready',
				'label' => __( 'تنظیم شده — هنوز تست نشده', 'moon-theme' ),
			);
		}

		if ( 'ok' === $state ) {
			return array(
				'state' => 'ok',
				/* translators: %s: date. */
				'label' => sprintf( __( 'متصل — آخرین تست موفق: %s', 'moon-theme' ), date_i18n( 'Y/m/d H:i', $tested ) ),
			);
		}

		if ( 'note' === $state ) {
			return array(
				'state' => 'note',
				/* translators: %s: date. */
				'label' => sprintf( __( 'تنظیم شده — وضعیت ارسال با پیامک آزمایشی مشخص می‌شود (%s)', 'moon-theme' ), date_i18n( 'Y/m/d H:i', $tested ) ),
			);
		}

		return array(
			'state' => 'failed',
			/* translators: %s: date. */
			'label' => sprintf( __( 'آخرین تست ناموفق بود (%s)', 'moon-theme' ), date_i18n( 'Y/m/d H:i', $tested ) ),
		);
	}

	/* ----------------------------------------------------------------------
	 * Secrets
	 * -------------------------------------------------------------------- */

	/**
	 * Encryption key derived from the site salts.
	 *
	 * @return string
	 */
	private static function crypt_key() {
		return hash( 'sha256', wp_salt( 'auth' ) . '|moon-sms|' . wp_salt( 'secure_auth' ), true );
	}

	/**
	 * Encrypt a secret for storage.
	 *
	 * @param string $plain Plain value.
	 * @return string
	 */
	public static function encrypt( $plain ) {
		$plain = (string) $plain;

		if ( '' === $plain ) {
			return '';
		}

		if ( ! function_exists( 'openssl_encrypt' ) ) {
			// No OpenSSL: store a marked value so the panel can still show it was
			// saved, and report the limitation instead of pretending it is safe.
			return 'plain:' . base64_encode( $plain ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		}

		// GCM authenticates ciphertext as well as encrypting it. Older `enc:` CBC
		// values remain readable in decrypt() so existing configurations survive.
		$iv  = random_bytes( 12 );
		$tag = '';
		$cipher = openssl_encrypt( $plain, 'aes-256-gcm', self::crypt_key(), OPENSSL_RAW_DATA, $iv, $tag );

		if ( false === $cipher || '' === $tag ) {
			return '';
		}

		return 'gcm:' . base64_encode( $iv . $tag . $cipher ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
	}

	/**
	 * Decrypt a stored secret.
	 *
	 * @param string $stored Stored value.
	 * @return string
	 */
	public static function decrypt( $stored ) {
		$stored = (string) $stored;

		if ( '' === $stored ) {
			return '';
		}

		if ( 0 === strpos( $stored, 'plain:' ) ) {
			return (string) base64_decode( substr( $stored, 6 ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
		}

		if ( 0 === strpos( $stored, 'gcm:' ) && function_exists( 'openssl_decrypt' ) ) {
			$raw = base64_decode( substr( $stored, 4 ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
			if ( false === $raw || strlen( $raw ) < 29 ) {
				return '';
			}

			$iv     = substr( $raw, 0, 12 );
			$tag    = substr( $raw, 12, 16 );
			$cipher = substr( $raw, 28 );
			$plain  = openssl_decrypt( $cipher, 'aes-256-gcm', self::crypt_key(), OPENSSL_RAW_DATA, $iv, $tag );

			return false === $plain ? '' : $plain;
		}

		if ( 0 !== strpos( $stored, 'enc:' ) || ! function_exists( 'openssl_decrypt' ) ) {
			return '';
		}

		$raw = base64_decode( substr( $stored, 4 ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode

		if ( false === $raw || strlen( $raw ) < 32 ) {
			return '';
		}

		$iv     = substr( $raw, 0, 16 );
		$cipher = substr( $raw, 16 );
		$plain  = openssl_decrypt( $cipher, 'aes-256-cbc', self::crypt_key(), OPENSSL_RAW_DATA, $iv );

		return false === $plain ? '' : $plain;
	}

	/**
	 * Mask a secret for display. Never returns the full value.
	 *
	 * @param string $secret Secret.
	 * @return string
	 */
	public static function mask( $secret ) {
		$secret = (string) $secret;

		if ( '' === $secret ) {
			return '';
		}

		$tail = strlen( $secret ) > 4 ? substr( $secret, -4 ) : '';

		return '••••••••' . $tail;
	}

	/**
	 * Whether a stored key exists.
	 *
	 * @param string $field Field name.
	 * @return bool
	 */
	public static function has_secret( $field ) {
		return '' !== self::decrypt( (string) self::get( $field, '' ) );
	}

	/* ----------------------------------------------------------------------
	 * Save
	 * -------------------------------------------------------------------- */

	/**
	 * Save settings submitted by the panel.
	 *
	 * A blank secret field keeps the stored key; the explicit "delete" action
	 * clears it. Everything else is validated against the provider catalogue.
	 *
	 * @param array $input Raw POST data (unsanitised).
	 * @return array Notice key.
	 */
	public static function save( $input ) {
		$current  = self::settings();
		$defaults = self::defaults();
		$providers = self::providers();

		$provider = isset( $input['provider'] ) ? sanitize_key( $input['provider'] ) : '';
		$provider = isset( $providers[ $provider ] ) ? $provider : '';

		$next = $current;

		$next['enabled']  = empty( $input['enabled'] ) ? 0 : 1;
		$next['provider'] = $provider;
		$next['sender']   = isset( $input['sender'] ) ? sanitize_text_field( $input['sender'] ) : '';
		$next['pattern_id'] = isset( $input['pattern_id'] ) ? sanitize_text_field( $input['pattern_id'] ) : '';
		$next['otp_template'] = isset( $input['otp_template'] ) ? sanitize_textarea_field( $input['otp_template'] ) : $defaults['otp_template'];

		$next['ttl']             = max( 60, min( 900, (int) ( isset( $input['ttl'] ) ? $input['ttl'] : $defaults['ttl'] ) ) );
		$next['cooldown']        = max( 30, min( 300, (int) ( isset( $input['cooldown'] ) ? $input['cooldown'] : $defaults['cooldown'] ) ) );
		$next['hourly_limit']    = max( 1, min( 20, (int) ( isset( $input['hourly_limit'] ) ? $input['hourly_limit'] : $defaults['hourly_limit'] ) ) );
		$next['ip_hourly_limit'] = max( 1, min( 200, (int) ( isset( $input['ip_hourly_limit'] ) ? $input['ip_hourly_limit'] : $defaults['ip_hourly_limit'] ) ) );
		$next['max_attempts']    = max( 3, min( 10, (int) ( isset( $input['max_attempts'] ) ? $input['max_attempts'] : $defaults['max_attempts'] ) ) );

		$next['custom_url']     = isset( $input['custom_url'] ) ? esc_url_raw( trim( $input['custom_url'] ) ) : '';
		$next['custom_method']  = ( isset( $input['custom_method'] ) && 'GET' === strtoupper( $input['custom_method'] ) ) ? 'GET' : 'POST';
		$next['custom_headers'] = isset( $input['custom_headers'] ) ? sanitize_textarea_field( $input['custom_headers'] ) : '';
		$next['custom_body']    = isset( $input['custom_body'] ) ? sanitize_textarea_field( $input['custom_body'] ) : '';
		$next['custom_success'] = isset( $input['custom_success'] ) ? sanitize_text_field( $input['custom_success'] ) : '';

		foreach ( array( 'api_key', 'api_token' ) as $field ) {
			$submitted = isset( $input[ $field ] ) ? trim( (string) $input[ $field ] ) : '';

			if ( '' !== $submitted ) {
				$next[ $field ] = self::encrypt( $submitted );
				continue;
			}

			// Empty means "keep the stored key" unless the form asked to delete it.
			if ( ! empty( $input[ 'delete_' . $field ] ) ) {
				$next[ $field ] = '';
			}
		}

		// A new provider or endpoint invalidates the previous test result.
		if ( $provider !== $current['provider'] || $next['api_key'] !== $current['api_key'] ) {
			$next['last_test']       = 0;
			$next['last_test_state'] = '';
			$next['last_test_note']  = '';
		}

		update_option( self::OPTION, $next, false );

		return array( 'saved' );
	}

	/* ----------------------------------------------------------------------
	 * Sending
	 * -------------------------------------------------------------------- */

	/**
	 * Message text for a code.
	 *
	 * @param string $code Code.
	 * @return string
	 */
	public static function message_for( $code ) {
		$template = (string) self::get( 'otp_template', self::defaults()['otp_template'] );

		return str_replace(
			array( '{code}', '{site}' ),
			array( $code, wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
			$template
		);
	}

	/**
	 * Send a code through the active provider.
	 *
	 * @param string $phone Normalised phone (09xxxxxxxxx).
	 * @param string $code  Code.
	 * @return array{ok:bool,error:string}
	 */
	public static function send( $phone, $code ) {
		$adapter = self::adapter();

		if ( ! $adapter ) {
			return array( 'ok' => false, 'error' => __( 'سرویس پیامکی انتخاب نشده است.', 'moon-theme' ) );
		}

		if ( ! $adapter->is_configured() ) {
			return array( 'ok' => false, 'error' => __( 'اطلاعات سرویس پیامکی کامل نیست.', 'moon-theme' ) );
		}

		$message = self::message_for( $code );
		$result  = $adapter->send( $phone, $code, $message );

		if ( empty( $result['ok'] ) ) {
			self::record_error( (string) ( isset( $result['error'] ) ? $result['error'] : '' ) );
		}

		return $result;
	}

	/**
	 * Send a test message.
	 *
	 * @param string $phone Phone.
	 * @return array{ok:bool,error:string}
	 */
	public static function send_test( $phone ) {
		$adapter = self::adapter();

		if ( ! $adapter ) {
			return array( 'ok' => false, 'error' => __( 'سرویس پیامکی انتخاب نشده است.', 'moon-theme' ) );
		}

		if ( ! $adapter->is_configured() ) {
			return array( 'ok' => false, 'error' => __( 'اطلاعات سرویس پیامکی کامل نیست.', 'moon-theme' ) );
		}

		$result = $adapter->send(
			$phone,
			'123456',
			sprintf(
				/* translators: %s: site name. */
				__( 'پیامک آزمایشی %s — تنظیمات سرویس پیامکی درست است.', 'moon-theme' ),
				wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES )
			)
		);

		self::record_test( $result, __( 'ارسال پیامک آزمایشی', 'moon-theme' ) );

		return $result;
	}

	/**
	 * Check that the provider answers with the stored credentials.
	 *
	 * @return array{ok:bool,error:string}
	 */
	public static function test_connection() {
		$adapter = self::adapter();

		if ( ! $adapter ) {
			return array( 'ok' => false, 'error' => __( 'سرویس پیامکی انتخاب نشده است.', 'moon-theme' ) );
		}

		$result = $adapter->test_connection();
		self::record_test( $result, __( 'تست اتصال', 'moon-theme' ) );

		return $result;
	}

	/**
	 * Store the last test result (never the key).
	 *
	 * @param array  $result Result.
	 * @param string $what   What was tested.
	 */
	private static function record_test( $result, $what ) {
		$settings = self::settings();

		$settings['last_test']       = time();
		$settings['last_test_state'] = ! empty( $result['skip'] ) ? 'note' : ( ! empty( $result['ok'] ) ? 'ok' : 'failed' );
		$settings['last_test_note']  = ! empty( $result['ok'] )
			? sprintf( /* translators: %s: action. */ __( '%s موفق بود.', 'moon-theme' ), $what )
			: ( isset( $result['error'] ) ? $result['error'] : '' );

		if ( empty( $result['ok'] ) ) {
			$settings['last_error']      = $settings['last_test_note'];
			$settings['last_error_time'] = time();
		}

		update_option( self::OPTION, $settings, false );
	}

	/**
	 * Record a provider error (masked, no credentials).
	 *
	 * @param string $message Error.
	 */
	public static function record_error( $message ) {
		$settings = self::settings();

		$settings['last_error']      = sanitize_text_field( mb_substr( $message, 0, 300 ) );
		$settings['last_error_time'] = time();

		update_option( self::OPTION, $settings, false );
	}
}
