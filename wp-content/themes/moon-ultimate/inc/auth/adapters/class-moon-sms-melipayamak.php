<?php
/**
 * Melipayamak adapter.
 *
 * Shared-service pattern when a body id is set, simple send otherwise.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Melipayamak.
 */
class Moon_SMS_Adapter_Melipayamak extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'melipayamak';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'ملی پیامک';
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
		$base    = 'https://console.melipayamak.com/api/send/';
		$pattern = trim( $this->opt( 'pattern_id' ) );

		if ( '' !== $pattern ) {
			$response = $this->post_json( $base . 'shared/' . rawurlencode( $this->api_key ), array(
				'bodyId' => (int) $pattern,
				'to'     => $phone,
				'args'   => array( (string) $code ),
			) );
		} else {
			$response = $this->post_json( $base . 'simple/' . rawurlencode( $this->api_key ), array(
				'from' => $this->opt( 'sender' ),
				'to'   => $phone,
				'text' => $message,
			) );
		}

		return array(
			'ok'    => $response['ok'],
			'error' => $response['ok'] ? '' : ( $this->provider_message( $response['body'] ) ? $this->provider_message( $response['body'] ) : $response['error'] ),
		);
	}

	/**
	 * Reachability check (the provider has no public read endpoint).
	 *
	 * @return string
	 */
	protected function ping_url() {
		return 'https://console.melipayamak.com/';
	}
}
