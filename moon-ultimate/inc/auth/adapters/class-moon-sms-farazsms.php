<?php
/**
 * FarazSMS adapter (API v1).
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * FarazSMS.
 */
class Moon_SMS_Adapter_Farazsms extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'farazsms';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'فراز اس‌ام‌اس';
	}

	/**
	 * Configured?
	 *
	 * @return bool
	 */
	public function is_configured() {
		return '' !== $this->api_key;
	}

	/**
	 * Send.
	 *
	 * @param string $phone   Phone.
	 * @param string $code    Code.
	 * @param string $message Message.
	 * @return array{ok:bool,error:string}
	 */
	public function send( $phone, $code, $message ) {
		$response = $this->post_json(
			'https://api2.farazsms.com/API/v1/send/sms',
			array(
				'message'  => $message,
				'sender'   => $this->opt( 'sender' ),
				'receptor' => $phone,
			),
			array( 'Api-Key' => $this->api_key )
		);

		return array(
			'ok'    => $response['ok'],
			'error' => $response['ok'] ? '' : ( $this->provider_message( $response['body'] ) ? $this->provider_message( $response['body'] ) : $response['error'] ),
		);
	}

	/**
	 * Reachability check.
	 *
	 * @return string
	 */
	protected function ping_url() {
		return 'https://api2.farazsms.com/';
	}
}
