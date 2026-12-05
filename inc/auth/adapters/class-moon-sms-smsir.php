<?php
/**
 * SMS.ir adapter (v1 API).
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * SMS.ir.
 */
class Moon_SMS_Adapter_Smsir extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'smsir';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'SMS.ir';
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
		$headers = array( 'x-api-key' => $this->api_key );
		$pattern = trim( $this->opt( 'pattern_id' ) );

		if ( '' !== $pattern ) {
			$response = $this->post_json( 'https://api.sms.ir/v1/send/verify', array(
				'mobile'     => $phone,
				'templateId' => (int) $pattern,
				'parameters' => array(
					array( 'name' => 'CODE', 'value' => (string) $code ),
				),
			), $headers );
		} else {
			$response = $this->post_json( 'https://api.sms.ir/v1/send/bulk', array(
				'lineNumber'  => $this->opt( 'sender' ),
				'messageText' => $message,
				'mobiles'     => array( $phone ),
			), $headers );
		}

		$ok = $response['ok'];

		if ( $ok ) {
			$data = json_decode( $response['body'], true );

			if ( is_array( $data ) && isset( $data['status'] ) && 1 !== (int) $data['status'] ) {
				$ok = false;
			}
		}

		return array(
			'ok'    => $ok,
			'error' => $ok ? '' : ( $this->provider_message( $response['body'] ) ? $this->provider_message( $response['body'] ) : $response['error'] ),
		);
	}

	/**
	 * Credit endpoint (also validates the key).
	 *
	 * @return string
	 */
	protected function ping_url() {
		return 'https://api.sms.ir/v1/credit';
	}

	/**
	 * Verify credentials.
	 *
	 * @return array{ok:bool,error:string}
	 */
	public function test_connection() {
		if ( ! $this->is_configured() ) {
			return array( 'ok' => false, 'error' => __( 'کلید API وارد نشده است.', 'moon-theme' ) );
		}

		$response = $this->request( 'GET', $this->ping_url(), array(
			'headers' => array( 'x-api-key' => $this->api_key, 'Accept' => 'application/json' ),
		) );

		$data = json_decode( $response['body'], true );

		if ( $response['ok'] && is_array( $data ) && isset( $data['status'] ) && 1 === (int) $data['status'] ) {
			return array( 'ok' => true, 'error' => '' );
		}

		$message = $this->provider_message( $response['body'] );

		return array(
			'ok'    => false,
			'error' => $message ? $message : __( 'کلید API پذیرفته نشد.', 'moon-theme' ),
		);
	}
}
