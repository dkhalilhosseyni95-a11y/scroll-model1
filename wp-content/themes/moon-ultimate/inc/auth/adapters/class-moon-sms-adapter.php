<?php
/**
 * Base class for SMS provider adapters.
 *
 * An adapter receives the decrypted settings and turns a code into one HTTP
 * request. It must return `array( 'ok' => bool, 'error' => string )` and must
 * never put a credential into the error message.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adapter contract and shared HTTP helpers.
 */
abstract class Moon_SMS_Adapter {

	/**
	 * Settings (credentials decrypted).
	 *
	 * @var array
	 */
	protected $settings = array();

	/**
	 * Decrypted API key.
	 *
	 * @var string
	 */
	protected $api_key = '';

	/**
	 * Decrypted API token.
	 *
	 * @var string
	 */
	protected $api_token = '';

	/**
	 * Constructor.
	 *
	 * @param array $settings Settings.
	 */
	public function __construct( $settings ) {
		$this->settings  = is_array( $settings ) ? $settings : array();
		$this->api_key   = Moon_SMS::decrypt( isset( $settings['api_key'] ) ? $settings['api_key'] : '' );
		$this->api_token = Moon_SMS::decrypt( isset( $settings['api_token'] ) ? $settings['api_token'] : '' );
	}

	/**
	 * Provider id.
	 *
	 * @return string
	 */
	abstract public function id();

	/**
	 * Provider label.
	 *
	 * @return string
	 */
	abstract public function label();

	/**
	 * Whether the stored configuration can send a message.
	 *
	 * @return bool
	 */
	abstract public function is_configured();

	/**
	 * Send one message.
	 *
	 * @param string $phone   Phone.
	 * @param string $code    Code.
	 * @param string $message Message.
	 * @return array{ok:bool,error:string}
	 */
	abstract public function send( $phone, $code, $message );

	/**
	 * Check the endpoint and credentials without sending an SMS.
	 *
	 * The default implementation requests the API host and reports what came
	 * back; providers with a real account endpoint override it.
	 *
	 * @return array{ok:bool,error:string}
	 */
	public function test_connection() {
		if ( ! $this->is_configured() ) {
			return array( 'ok' => false, 'error' => __( 'اطلاعات سرویس کامل نیست.', 'moon-theme' ) );
		}

		$url = $this->ping_url();

		if ( ! $url ) {
			return array(
				'ok'    => false,
				'skip'  => true,
				'error' => __( 'این سرویس‌دهنده تست اتصال خودکار ندارد؛ با «ارسال پیامک آزمایشی» وضعیت واقعی را بررسی کنید.', 'moon-theme' ),
			);
		}

		$response = $this->request( 'GET', $url );

		if ( $response['code'] >= 500 || 0 === $response['code'] ) {
			return array( 'ok' => false, 'error' => $response['error'] );
		}

		return array( 'ok' => true, 'error' => '' );
	}

	/**
	 * URL used to check that the provider answers. Empty when the provider has
	 * no harmless read endpoint.
	 *
	 * @return string
	 */
	protected function ping_url() {
		return '';
	}

	/**
	 * Setting value.
	 *
	 * @param string $key     Key.
	 * @param string $default Fallback.
	 * @return string
	 */
	protected function opt( $key, $default = '' ) {
		return isset( $this->settings[ $key ] ) && '' !== $this->settings[ $key ] ? (string) $this->settings[ $key ] : $default;
	}

	/**
	 * POST JSON and normalise the result.
	 *
	 * @param string $url     Endpoint.
	 * @param array  $body    Body.
	 * @param array  $headers Extra headers.
	 * @return array{ok:bool,error:string,body:string,code:int}
	 */
	protected function post_json( $url, $body, $headers = array() ) {
		return $this->request( 'POST', $url, array(
			'headers' => array_merge( array( 'Content-Type' => 'application/json', 'Accept' => 'application/json' ), $headers ),
			'body'    => wp_json_encode( $body ),
			'timeout' => 15,
		) );
	}

	/**
	 * Send an HTTP request.
	 *
	 * @param string $method Method.
	 * @param string $url    URL.
	 * @param array  $args   Request args.
	 * @return array{ok:bool,error:string,body:string,code:int}
	 */
	protected function request( $method, $url, $args = array() ) {
		$args['method']  = $method;
		$args['timeout'] = isset( $args['timeout'] ) ? $args['timeout'] : 15;

		$response = 'GET' === $method ? wp_remote_get( $url, $args ) : wp_remote_post( $url, $args );

		if ( is_wp_error( $response ) ) {
			return array(
				'ok'    => false,
				'error' => $this->clean( $response->get_error_message() ),
				'body'  => '',
				'code'  => 0,
			);
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );

		return array(
			'ok'    => $code >= 200 && $code < 300,
			'error' => $code >= 200 && $code < 300 ? '' : sprintf( /* translators: %d: HTTP status. */ __( 'سرویس با کد HTTP %d پاسخ داد.', 'moon-theme' ), $code ),
			'body'  => $body,
			'code'  => $code,
		);
	}

	/**
	 * Remove credentials from a message before it is stored or shown.
	 *
	 * @param string $message Message.
	 * @return string
	 */
	protected function clean( $message ) {
		$message = (string) $message;

		foreach ( array( $this->api_key, $this->api_token ) as $secret ) {
			if ( '' !== $secret && strlen( $secret ) > 3 ) {
				$message = str_replace( $secret, '••••', $message );
			}
		}

		return sanitize_text_field( $message );
	}

	/**
	 * First readable provider message from a JSON body.
	 *
	 * @param string $body Body.
	 * @return string
	 */
	protected function provider_message( $body ) {
		$data = json_decode( (string) $body, true );

		if ( ! is_array( $data ) ) {
			return '';
		}

		foreach ( array( 'message', 'Message', 'error', 'Error', 'msg', 'statusText', 'description' ) as $key ) {
			if ( ! empty( $data[ $key ] ) && is_string( $data[ $key ] ) ) {
				return $this->clean( $data[ $key ] );
			}
		}

		return '';
	}
}
