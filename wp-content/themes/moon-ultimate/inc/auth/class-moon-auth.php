<?php
/**
 * Phone (OTP) login and automatic registration.
 *
 * The visitor enters a mobile number, receives a one-time code and is signed in;
 * a number that has no account gets one created after the code is verified.
 *
 * Security:
 *  - codes are six random digits generated with `random_int` and stored hashed;
 *  - a code expires (panel setting), allows a limited number of attempts and is
 *    deleted after use, so it cannot be replayed;
 *  - sending is limited per number (cooldown + hourly cap) and per IP;
 *  - the response never reveals whether a number already has an account;
 *  - administrator accounts cannot be entered with a code (password only).
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Phone authentication.
 */
class Moon_Auth {

	/**
	 * User meta holding the verification timestamp.
	 */
	const META_VERIFIED = 'moon_phone_verified';

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'wp_ajax_moon_otp_send', array( __CLASS__, 'ajax_send' ) );
		add_action( 'wp_ajax_nopriv_moon_otp_send', array( __CLASS__, 'ajax_send' ) );

		add_action( 'wp_ajax_moon_otp_verify', array( __CLASS__, 'ajax_verify' ) );
		add_action( 'wp_ajax_nopriv_moon_otp_verify', array( __CLASS__, 'ajax_verify' ) );

		// Keep the legacy registration endpoint closed: accounts are created by
		// verifying a code, never by posting a form without one.
		add_action( 'wp_ajax_nopriv_moon_phone_register', array( __CLASS__, 'ajax_register_closed' ) );
		add_action( 'wp_ajax_moon_phone_register', array( __CLASS__, 'ajax_register_closed' ) );

		add_filter( 'woocommerce_login_redirect', array( __CLASS__, 'login_redirect' ), 10, 2 );
	}

	/**
	 * Whether the phone login can be used right now.
	 *
	 * @return bool
	 */
	public static function enabled() {
		if ( ! class_exists( 'Moon_SMS' ) || ! Moon_SMS::is_configured() ) {
			return false;
		}

		return class_exists( 'Moon_Settings' ) ? (bool) Moon_Settings::get( 'otp_login', '1' ) : true;
	}

	/**
	 * Digits from the panel.
	 *
	 * @param string $key     Setting.
	 * @param int    $default Fallback.
	 * @return int
	 */
	private static function setting( $key, $default ) {
		$value = (int) Moon_SMS::get( $key, $default );

		return $value > 0 ? $value : $default;
	}

	/**
	 * Normalise a number to `09xxxxxxxxx` (Persian and Arabic digits allowed).
	 *
	 * @param string $raw Raw input.
	 * @return string Empty when invalid.
	 */
	public static function normalize_phone( $raw ) {
		$raw = strtr(
			(string) $raw,
			array(
				'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
				'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
				'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
				'٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
				'+' => '', ' ' => '', '-' => '', '(' => '', ')' => '',
			)
		);

		$digits = preg_replace( '/\D+/', '', $raw );

		if ( 0 === strpos( $digits, '0098' ) ) {
			$digits = substr( $digits, 4 );
		} elseif ( 0 === strpos( $digits, '98' ) && strlen( $digits ) > 10 ) {
			$digits = substr( $digits, 2 );
		}

		$digits = ltrim( $digits, '0' );

		if ( 10 !== strlen( $digits ) || '9' !== substr( $digits, 0, 1 ) ) {
			return '';
		}

		return '0' . $digits;
	}

	/**
	 * Transient key for a phone (no plain number in the option name).
	 *
	 * @param string $phone Phone.
	 * @return string
	 */
	private static function key( $phone ) {
		return 'moon_otp_' . md5( 'moon|' . $phone . '|' . wp_salt( 'auth' ) );
	}

	/**
	 * Client IP (proxy aware enough for rate limiting).
	 *
	 * @return string
	 */
	private static function ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';

		return $ip ? $ip : '0.0.0.0';
	}

	/**
	 * Count a request in a sliding hourly window.
	 *
	 * @param string $bucket Bucket name.
	 * @param int    $limit  Maximum.
	 * @return bool True when the request may proceed.
	 */
	private static function bump( $bucket, $limit ) {
		$key   = 'moon_rl_' . md5( $bucket . '|' . self::ip() );
		$count = (int) get_transient( $key );

		if ( $count >= $limit ) {
			return false;
		}

		set_transient( $key, $count + 1, HOUR_IN_SECONDS );

		return true;
	}

	/**
	 * Find the user that owns a number.
	 *
	 * @param string $phone Normalised phone.
	 * @return WP_User|null
	 */
	public static function find_user( $phone ) {
		$phone = self::normalize_phone( $phone );

		if ( ! $phone ) {
			return null;
		}

		$users = get_users( array(
			'meta_key'   => 'billing_phone', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => $phone, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'number'     => 1,
			'fields'     => 'all',
		) );

		if ( $users ) {
			return $users[0];
		}

		// Accounts created before the phone was stored as billing_phone used the
		// number as the login; accept that too.
		foreach ( array( $phone, $phone . '-1', $phone . '-2' ) as $login ) {
			$user = get_user_by( 'login', $login );

			if ( $user && $phone === (string) get_user_meta( $user->ID, 'billing_phone', true ) ) {
				return $user;
			}
		}

		return null;
	}

	/**
	 * Create a customer for a verified number.
	 *
	 * @param string $phone Normalised phone.
	 * @return WP_User|WP_Error
	 */
	private static function create_user( $phone ) {
		$username = $phone;
		$suffix   = 1;

		while ( username_exists( $username ) ) {
			$username = $phone . '-' . $suffix;
			$suffix++;
		}

		$email = $phone . '@phone.local';

		if ( email_exists( $email ) ) {
			$email = $phone . '-' . wp_generate_password( 6, false, false ) . '@phone.local';
		}

		$user_id = wp_insert_user( array(
			'user_login'   => $username,
			'user_email'   => $email,
			'user_pass'    => wp_generate_password( 32, true, true ),
			'display_name' => $phone,
			'role'         => 'customer',
		) );

		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		update_user_meta( $user_id, 'billing_phone', $phone );
		update_user_meta( $user_id, self::META_VERIFIED, time() );

		/**
		 * A customer was created by verifying a phone number.
		 *
		 * @param int    $user_id User id.
		 * @param string $phone   Phone.
		 */
		do_action( 'moon_phone_registered', $user_id, $phone );

		return get_user_by( 'id', $user_id );
	}

	/**
	 * Sign a user in.
	 *
	 * @param WP_User $user User.
	 */
	private static function login( $user ) {
		wp_clear_auth_cookie();
		wp_set_current_user( $user->ID );
		wp_set_auth_cookie( $user->ID, true, is_ssl() );

		/** This action is documented in wp-includes/user.php */
		do_action( 'wp_login', $user->user_login, $user );
	}

	/**
	 * Where to go after a successful login.
	 *
	 * @param string $requested Requested URL.
	 * @return string
	 */
	public static function redirect_url( $requested = '' ) {
		$fallback = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );

		if ( $requested ) {
			$requested = wp_validate_redirect( esc_url_raw( $requested ), '' );

			if ( $requested ) {
				return $requested;
			}
		}

		return $fallback ? $fallback : home_url( '/' );
	}

	/**
	 * Keep the WooCommerce redirect working after a code login.
	 *
	 * @param string  $redirect Redirect.
	 * @param WP_User $user     User.
	 * @return string
	 */
	public static function login_redirect( $redirect, $user ) {
		return $redirect ? $redirect : self::redirect_url();
	}

	/**
	 * AJAX: send a code.
	 */
	public static function ajax_send() {
		check_ajax_referer( 'moon_login', 'nonce' );

		if ( ! self::enabled() ) {
			wp_send_json_error( array( 'message' => __( 'ورود پیامکی هنوز فعال نشده است. با رمز عبور وارد شوید.', 'moon-theme' ) ), 503 );
		}

		$phone = self::normalize_phone( isset( $_POST['phone'] ) ? wp_unslash( $_POST['phone'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- normalised above.

		if ( ! $phone ) {
			wp_send_json_error( array( 'message' => __( 'شماره موبایل معتبر نیست. نمونه: ۰۹۱۲۳۴۵۶۷۸۹', 'moon-theme' ) ) );
		}

		$cooldown = self::setting( 'cooldown', 60 );
		$ttl      = self::setting( 'ttl', 120 );
		$key      = self::key( $phone );

		$locked = (int) get_transient( $key . '_lock' );

		if ( $locked > time() ) {
			wp_send_json_error( array(
				'message'  => sprintf(
					/* translators: %d: seconds. */
					__( 'کد قبلی ارسال شده است. %d ثانیه دیگر دوباره تلاش کنید.', 'moon-theme' ),
					max( 1, $locked - time() )
				),
				'cooldown' => max( 1, $locked - time() ),
			) );
		}

		// Per-number hourly cap and per-IP cap.
		$phone_count = (int) get_transient( $key . '_hour' );

		if ( $phone_count >= self::setting( 'hourly_limit', 5 ) ) {
			wp_send_json_error( array( 'message' => __( 'تعداد درخواست کد برای این شماره زیاد است. یک ساعت دیگر تلاش کنید.', 'moon-theme' ) ), 429 );
		}

		if ( ! self::bump( 'otp_send', self::setting( 'ip_hourly_limit', 20 ) ) ) {
			wp_send_json_error( array( 'message' => __( 'تعداد درخواست‌ها از این دستگاه زیاد است. کمی بعد تلاش کنید.', 'moon-theme' ) ), 429 );
		}

		$code = (string) random_int( 100000, 999999 );

		set_transient( $key, array(
			'hash'    => wp_hash_password( $code ),
			'phone'   => $phone,
			'created' => time(),
			'tries'   => 0,
		), $ttl );

		set_transient( $key . '_lock', time() + $cooldown, $cooldown );
		set_transient( $key . '_hour', $phone_count + 1, HOUR_IN_SECONDS );

		$sent = Moon_SMS::send( $phone, $code );

		if ( empty( $sent['ok'] ) ) {
			delete_transient( $key );
			delete_transient( $key . '_lock' );

			wp_send_json_error( array(
				'message' => __( 'ارسال پیامک انجام نشد. چند دقیقه دیگر تلاش کنید یا با پشتیبانی تماس بگیرید.', 'moon-theme' ),
			) );
		}

		wp_send_json_success( array(
			'message'  => __( 'کد تأیید ارسال شد.', 'moon-theme' ),
			'cooldown' => $cooldown,
			'expires'  => $ttl,
		) );
	}

	/**
	 * AJAX: verify a code and sign in / register.
	 */
	public static function ajax_verify() {
		check_ajax_referer( 'moon_login', 'nonce' );

		if ( ! self::enabled() ) {
			wp_send_json_error( array( 'message' => __( 'ورود پیامکی هنوز فعال نشده است.', 'moon-theme' ) ), 503 );
		}

		if ( ! self::bump( 'otp_verify', 60 ) ) {
			wp_send_json_error( array( 'message' => __( 'تعداد تلاش‌ها زیاد است. کمی بعد دوباره تلاش کنید.', 'moon-theme' ) ), 429 );
		}

		$phone = self::normalize_phone( isset( $_POST['phone'] ) ? wp_unslash( $_POST['phone'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$code  = strtr( (string) wp_unslash( isset( $_POST['code'] ) ? $_POST['code'] : '' ), array( '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9' ) );
		$code  = preg_replace( '/\D+/', '', $code );

		if ( ! $phone || strlen( (string) $code ) < 4 ) {
			wp_send_json_error( array( 'message' => __( 'شماره موبایل و کد تأیید را کامل وارد کنید.', 'moon-theme' ) ) );
		}

		$key   = self::key( $phone );
		$entry = get_transient( $key );
		$max   = self::setting( 'max_attempts', 5 );

		if ( ! is_array( $entry ) || empty( $entry['hash'] ) ) {
			wp_send_json_error( array( 'message' => __( 'کد منقضی شده است. دوباره درخواست کنید.', 'moon-theme' ) ) );
		}

		if ( (int) $entry['tries'] >= $max ) {
			delete_transient( $key );
			wp_send_json_error( array( 'message' => __( 'تعداد تلاش‌های مجاز تمام شد. کد جدید بگیرید.', 'moon-theme' ) ) );
		}

		if ( ! wp_check_password( $code, $entry['hash'] ) ) {
			$entry['tries'] = (int) $entry['tries'] + 1;
			// Do not extend a code's lifetime on a failed guess. Otherwise a client
			// could keep a captured code alive indefinitely by retrying it.
			$remaining = max( 1, self::setting( 'ttl', 120 ) - ( time() - (int) $entry['created'] ) );
			set_transient( $key, $entry, $remaining );

			wp_send_json_error( array(
				'message' => sprintf(
					/* translators: %d: remaining attempts. */
					__( 'کد وارد شده درست نیست. %d تلاش باقی مانده است.', 'moon-theme' ),
					max( 0, $max - (int) $entry['tries'] )
				),
			) );
		}

		// Single use: the code is gone before anything else can fail.
		delete_transient( $key );
		delete_transient( $key . '_lock' );

		$user = self::find_user( $phone );

		if ( ! $user ) {
			$user = self::create_user( $phone );

			if ( is_wp_error( $user ) ) {
				wp_send_json_error( array( 'message' => __( 'ساخت حساب انجام نشد. با پشتیبانی تماس بگیرید.', 'moon-theme' ) ) );
			}
		} else {
			update_user_meta( $user->ID, self::META_VERIFIED, time() );

			if ( '' === (string) get_user_meta( $user->ID, 'billing_phone', true ) ) {
				update_user_meta( $user->ID, 'billing_phone', $phone );
			}
		}

		// Administrators keep password-only entry so an SMS cannot take over a
		// privileged account.
		if ( user_can( $user, 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'این حساب مدیریتی است؛ با نام کاربری و رمز عبور وارد شوید.', 'moon-theme' ) ) );
		}

		self::login( $user );

		/**
		 * A customer signed in with a phone code.
		 *
		 * @param WP_User $user  User.
		 * @param string  $phone Phone.
		 */
		do_action( 'moon_phone_login', $user, $phone );

		wp_send_json_success( array(
			'message'  => __( 'خوش آمدید! در حال انتقال به حساب کاربری…', 'moon-theme' ),
			'redirect' => self::redirect_url( isset( $_POST['redirect'] ) ? wp_unslash( $_POST['redirect'] ) : '' ),
		) );
	}

	/**
	 * The old form-based registration endpoint is intentionally closed.
	 */
	public static function ajax_register_closed() {
		check_ajax_referer( 'moon_login', 'nonce' );

		wp_send_json_error( array(
			'message' => __( 'ثبت‌نام با تأیید کد پیامکی انجام می‌شود؛ شماره خود را وارد کنید و کد را تأیید کنید.', 'moon-theme' ),
		) );
	}

	/**
	 * Verification timestamp of a user.
	 *
	 * @param int $user_id User id.
	 * @return int
	 */
	public static function verified_at( $user_id ) {
		return (int) get_user_meta( (int) $user_id, self::META_VERIFIED, true );
	}
}
