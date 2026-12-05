<?php
/**
 * Ghasedak adapter.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ghasedak.
 */
class Moon_SMS_Adapter_Ghasedak extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'ghasedak';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'قاصدک';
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
			'https://api.ghasedak.me/v2/sms/send/simple',
			array(
				'receptor'   => $phone,
				'message'    => $message,
				'linenumber' => $this->opt( 'sender' ),
			),
			array( 'apikey' => $this->api_key )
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
		return 'https://api.ghasedak.me/';
	}
}
