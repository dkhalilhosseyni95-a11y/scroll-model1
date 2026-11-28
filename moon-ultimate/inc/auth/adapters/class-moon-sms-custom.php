<?php
/**
 * Custom HTTP adapter.
 *
 * The administrator supplies the endpoint, method, headers and body, with the
 * placeholders {phone}, {code}, {message}, {api_key}, {api_token}, {sender} and
 * {pattern}. This is how a shop connects a gateway that has no built-in adapter.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Custom endpoint.
 */
class Moon_SMS_Adapter_Custom extends Moon_SMS_Adapter {

	/**
	 * Id.
	 *
	 * @return string
	 */
	public function id() {
		return 'custom';
	}

	/**
	 * Label.
	 *
	 * @return string
	 */
	public function label() {
		return 'سرویس اختصاصی';
	}

	/**
	 * Configured?
	 *
	 * @return bool
	 */
	public function is_configured() {
		return '' !== trim( $this->opt( 'custom_url' ) );
	}

	/**
	 * Replace the documented placeholders.
	 *
	 * @param string $template Template.
	 * @param string $phone    Phone.
	 * @param string $code     Code.
	 * @param string $message  Message.
	 * @return string
	 */
	private function fill( $template, $phone, $code, $message ) {
		return str_replace(
			array( '{phone}', '{code}', '{message}', '{api_key}', '{api_token}', '{sender}', '{pattern}' ),
			array(
				rawurlencode( $phone ),
				rawurlencode( $code ),
				rawurlencode( $message ),
				rawurlencode( $this->api_key ),
				rawurlencode( $this->api_token ),
				rawurlencode( $this->opt( 'sender' ) ),
				rawurlencode( $this->opt( 'pattern_id' ) ),
			),
			(string) $template
		);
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
		$url     = $this->fill( $this->opt( 'custom_url' ), $phone, $code, $message );
		$method  = 'GET' === strtoupper( $this->opt( 'custom_method', 'POST' ) ) ? 'GET' : 'POST';
		$headers = array();
		$body    = '';

		foreach ( preg_split( '/\r\n|\r|\n/', (string) $this->opt( 'custom_headers' ) ) as $line ) {
			if ( false === strpos( $line, ':' ) ) {
				continue;
			}

			list( $name, $value ) = explode( ':', $line, 2 );
			$headers[ trim( $name ) ] = trim( $this->fill( $value, $phone, $code, $message ) );
		}

		$template = (string) $this->opt( 'custom_body' );

		if ( '' !== trim( $template ) ) {
			$body = $this->fill( $template, $phone, $code, $message );
		} elseif ( 'POST' === $method ) {
			$body = wp_json_encode( array( 'to' => $phone, 'message' => $message ) );
			$headers['Content-Type'] = 'application/json';
		}

		$response = $this->request( $method, $url, array(
			'headers' => $headers,
			'body'    => $body,
		) );

		$ok = $response['ok'];

		// Optional marker that must appear in the response body.
		$marker = trim( $this->opt( 'custom_success' ) );

		if ( $ok && '' !== $marker && false === strpos( $response['body'], $marker ) ) {
			$ok = false;
		}

		return array(
			'ok'    => $ok,
			'error' => $ok ? '' : ( $this->provider_message( $response['body'] ) ? $this->provider_message( $response['body'] ) : $response['error'] ),
		);
	}

	/**
	 * No harmless read endpoint exists for a custom API.
	 *
	 * @return string
	 */
	protected function ping_url() {
		return '';
	}
}
