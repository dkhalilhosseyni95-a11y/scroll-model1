<?php
/**
 * Development adapter.
 *
 * Sends nothing. Stores the last few messages (phone masked, code visible) in an
 * option that only administrators can read, so the login flow can be tested on a
 * local/staging install before a real gateway is connected. It refuses to work
 * on a production environment.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Development log adapter.
 */
class Moon_SMS_Adapter_Log extends Moon_SMS_Adapter {

	/**
	 * Option holding the recent messages.
	 */
	const LOG_OPTION = 'moon_sms_dev_log';

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'log';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'حالت توسعه';
	}

	/**
	 * Configured? Only outside production.
	 *
	 * @return bool
	 */
	public function is_configured() {
		return 'production' !== wp_get_environment_type();
	}

	/**
	 * "Send" into the local log.
	 *
	 * @param string $phone   Phone.
	 * @param string $code    Code.
	 * @param string $message Message.
	 * @return array{ok:bool,error:string}
	 */
	public function send( $phone, $code, $message ) {
		if ( ! $this->is_configured() ) {
			return array(
				'ok'    => false,
				'error' => __( 'حالت توسعه در محیط production مجاز نیست.', 'moon-theme' ),
			);
		}

		$log   = self::recent();
		$entry = array(
			'time'    => time(),
			'phone'   => strlen( $phone ) > 4 ? substr( $phone, 0, 4 ) . '•••' . substr( $phone, -2 ) : '•••',
			'code'    => (string) $code,
			'message' => (string) $message,
		);

		array_unshift( $log, $entry );
		update_option( self::LOG_OPTION, array_slice( $log, 0, 10 ), false );

		return array( 'ok' => true, 'error' => '' );
	}

	/**
	 * Recent development messages.
	 *
	 * @return array
	 */
	public static function recent() {
		$log = get_option( self::LOG_OPTION, array() );

		return is_array( $log ) ? $log : array();
	}

	/**
	 * No network endpoint.
	 *
	 * @return string
	 */
	protected function ping_url() {
		return '';
	}
}
