<?php
/**
 * SMS settings screen and its save/test handlers.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin controller for MOON → ورود پیامکی.
 */
class Moon_SMS_Admin {

	/**
	 * Menu slug.
	 */
	const SLUG = 'moon-sms';

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'admin_post_moon_sms', array( __CLASS__, 'handle' ) );
	}

	/**
	 * Render the screen.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'دسترسی کافی ندارید.', 'moon-theme' ), 403 );
		}

		include MOON_THEME_DIR . '/inc/auth/views/sms.php';
	}

	/**
	 * Handle save / test / test SMS / clear log.
	 */
	public static function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'دسترسی کافی ندارید.', 'moon-theme' ), 403 );
		}

		check_admin_referer( 'moon_sms' );

		$action = isset( $_POST['moon_sms_action'] ) ? sanitize_key( wp_unslash( $_POST['moon_sms_action'] ) ) : 'save';
		$notice = 'saved';

		switch ( $action ) {
			case 'save':
				$input = isset( $_POST['moon_sms'] ) && is_array( $_POST['moon_sms'] ) ? wp_unslash( $_POST['moon_sms'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised field by field.
				Moon_SMS::save( $input );
				$notice = 'saved';
				break;

			case 'test':
				$result = Moon_SMS::test_connection();
				$notice = ! empty( $result['ok'] ) ? 'test-ok' : ( ! empty( $result['skip'] ) ? 'test-skip' : 'test-fail' );
				set_transient( 'moon_sms_notice_' . get_current_user_id(), (string) ( isset( $result['error'] ) ? $result['error'] : '' ), 60 );
				break;

			case 'test_sms':
				$phone = Moon_Auth::normalize_phone( isset( $_POST['test_phone'] ) ? wp_unslash( $_POST['test_phone'] ) : '' );

				if ( ! $phone ) {
					$notice = 'test-fail';
					set_transient( 'moon_sms_notice_' . get_current_user_id(), __( 'شماره موبایل آزمایشی معتبر نیست.', 'moon-theme' ), 60 );
					break;
				}

				$result = Moon_SMS::send_test( $phone );
				$notice = ! empty( $result['ok'] ) ? 'sms-ok' : 'sms-fail';
				set_transient( 'moon_sms_notice_' . get_current_user_id(), (string) ( isset( $result['error'] ) ? $result['error'] : '' ), 60 );
				break;

			case 'clear_log':
				delete_option( 'moon_sms_dev_log' );
				$notice = 'log-cleared';
				break;
		}

		wp_safe_redirect( add_query_arg( 'moon_sms_notice', $notice, admin_url( 'admin.php?page=' . self::SLUG ) ) );
		exit;
	}

	/**
	 * Detail line for the last action.
	 *
	 * @return string
	 */
	public static function detail() {
		$key    = 'moon_sms_notice_' . get_current_user_id();
		$detail = (string) get_transient( $key );

		delete_transient( $key );

		return $detail;
	}
}
