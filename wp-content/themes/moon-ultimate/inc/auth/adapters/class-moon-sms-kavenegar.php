<?php
/**
 * Kavenegar adapter.
 *
 * Pattern (verify/lookup) when a template id is set, plain SMS otherwise.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Kavenegar.
 */
class Moon_SMS_Adapter_Kavenegar extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'kavenegar';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'کاوه‌نگار';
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
		$base = 'https://api.kavenegar.com/v1/' . rawurlencode( $this->api_key );
		$pattern = trim( $this->opt( 'pattern_id' ) );

		if ( '' !== $pattern ) {
			$response = $this->post_json( $base . '/verify/lookup.json', array(
				'receptor' => $phone,
				'token'    => $code,
				'template' => $pattern,
			) );
		} else {
			$response = $this->post_json( $base . '/sms/send.json', array(
				'receptor' => $phone,
				'sender'   => $this->opt( 'sender' ),
				'message'  => $message,
			) );
		}

		$status  = $this->return_status( $response['body'] );
		$ok      = $response['ok'] && ( 200 === $status || 0 === $status );
		$message_out = $ok ? '' : ( $this->provider_message( $response['body'] ) ? $this->provider_message( $response['body'] ) : $response['error'] );

		return array( 'ok' => $ok, 'error' => $message_out );
	}

	/**
	 * Account endpoint.
	 *
	 * @return string
	 */
	protected function ping_url() {
		return 'https://api.kavenegar.com/v1/' . rawurlencode( $this->api_key ) . '/account/info.json';
	}

	/**
	 * Verify credentials against the account endpoint.
	 *
	 * @return array{ok:bool,error:string}
	 */
	public function test_connection() {
		if ( ! $this->is_configured() ) {
			return array( 'ok' => false, 'error' => __( 'کلید API وارد نشده است.', 'moon-theme' ) );
		}

		$response = $this->request( 'GET', $this->ping_url() );
		$status   = $this->return_status( $response['body'] );

		if ( 200 === $status ) {
			return array( 'ok' => true, 'error' => '' );
		}

		$message = $this->provider_message( $response['body'] );

		return array(
			'ok'    => false,
			'error' => $message ? $message : __( 'کلید API پذیرفته نشد.', 'moon-theme' ),
		);
	}

	/**
	 * Kavenegar returns HTTP 200 with the real status inside `return.status`.
	 *
	 * @param string $body Body.
	 * @return int
	 */
	private function return_status( $body ) {
		$data = json_decode( (string) $body, true );

		return is_array( $data ) && isset( $data['return']['status'] ) ? (int) $data['return']['status'] : 0;
	}
}
