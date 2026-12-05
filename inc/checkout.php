<?php
/**
 * Phone-first checkout: mobile number required, email optional, shorter form.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adjust billing fields.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function moon_checkout_fields( $fields ) {
	$phone_required = ! class_exists( 'Moon_Settings' ) || Moon_Settings::get( 'checkout_phone_required', '1' );
	$email_optional = ! class_exists( 'Moon_Settings' ) || Moon_Settings::get( 'checkout_email_optional', '1' );
	$minimal        = ! class_exists( 'Moon_Settings' ) || Moon_Settings::get( 'checkout_minimal_fields', '1' );

	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required']     = (bool) $phone_required;
		$fields['billing']['billing_phone']['priority']     = 5;
		$fields['billing']['billing_phone']['type']         = 'tel';
		$fields['billing']['billing_phone']['label']        = __( 'شماره موبایل', 'moon-theme' );
		$fields['billing']['billing_phone']['placeholder']  = '09123456789';
		$fields['billing']['billing_phone']['autocomplete'] = 'tel';
		$fields['billing']['billing_phone']['input_class']  = array( 'moon-ltr' );
		$fields['billing']['billing_phone']['custom_attributes'] = array(
			'inputmode' => 'numeric',
			'dir'       => 'ltr',
		);
	}

	if ( isset( $fields['billing']['billing_email'] ) && $email_optional ) {
		$fields['billing']['billing_email']['required'] = false;
		$fields['billing']['billing_email']['label']    = __( 'ایمیل', 'moon-theme' );
	}

	if ( $minimal ) {
		unset( $fields['billing']['billing_company'], $fields['billing']['billing_address_2'] );
	}

	if ( class_exists( 'Moon_Settings' ) && ! Moon_Settings::get( 'checkout_order_notes', '1' ) ) {
		unset( $fields['order']['order_comments'] );
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'moon_checkout_fields', 20 );

/**
 * Validate and normalise the Iranian mobile number.
 */
function moon_checkout_validate_phone() {
	$required = ! class_exists( 'Moon_Settings' ) || Moon_Settings::get( 'checkout_phone_required', '1' );

	if ( empty( $_POST['billing_phone'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		if ( $required ) {
			wc_add_notice( __( 'شماره موبایل الزامی است.', 'moon-theme' ), 'error' );
		}

		return;
	}

	$raw = sanitize_text_field( wp_unslash( $_POST['billing_phone'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$raw = strtr( $raw, array( '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9' ) );
	$num = preg_replace( '/\D+/', '', $raw );
	$num = preg_replace( '/^(0098|98)/', '0', $num );

	if ( ! preg_match( '/^09\d{9}$/', $num ) ) {
		wc_add_notice( __( 'شماره موبایل معتبر نیست. نمونه: 09123456789', 'moon-theme' ), 'error' );
		return;
	}

	$_POST['billing_phone'] = $num; // phpcs:ignore WordPress.Security.NonceVerification
}
add_action( 'woocommerce_checkout_process', 'moon_checkout_validate_phone' );

/**
 * Replace WooCommerce's email/password login box with a link to the SMS login.
 */
function moon_checkout_phone_login() {
	remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );

	add_action( 'woocommerce_before_checkout_form', function () {
		if ( is_user_logged_in() || ! function_exists( 'wc_get_page_permalink' ) ) {
			return;
		}

		$url = add_query_arg( 'redirect', rawurlencode( wc_get_checkout_url() ), wc_get_page_permalink( 'myaccount' ) );

		echo '<div class="moon-checkout-login"><span>' . esc_html__( 'قبلاً ثبت‌نام کرده‌اید؟', 'moon-theme' ) . '</span> <a href="' . esc_url( $url ) . '">' . esc_html__( 'ورود با شماره موبایل', 'moon-theme' ) . '</a></div>';
	}, 5 );
}
add_action( 'wp', 'moon_checkout_phone_login' );

/**
 * The phone field requirement follows the panel (WooCommerce 8+ has its own setting).
 *
 * @param string $value Stored value.
 * @return string
 */
add_filter( 'option_woocommerce_checkout_phone_field', function ( $value ) {
	if ( class_exists( 'Moon_Settings' ) && ! Moon_Settings::get( 'checkout_phone_required', '1' ) ) {
		return 'optional';
	}

	return 'required';
} );

/**
 * Terms page chosen in the panel drives WooCommerce's terms link.
 *
 * @param int $value Stored page id.
 * @return int
 */
add_filter( 'option_woocommerce_terms_page_id', function ( $value ) {
	if ( ! class_exists( 'Moon_Settings' ) ) {
		return $value;
	}

	$chosen = (int) Moon_Settings::get( 'checkout_terms_page_id', 0 );

	return $chosen ? $chosen : $value;
} );

/**
 * Trust note above the place-order button.
 */
function moon_checkout_trust_note() {
	$note = class_exists( 'Moon_Settings' ) ? trim( (string) Moon_Settings::get( 'checkout_trust_note', '' ) ) : '';

	if ( '' === $note ) {
		return;
	}

	echo '<p class="moon-checkout-trust">' . esc_html( $note ) . '</p>';
}
add_action( 'woocommerce_review_order_before_submit', 'moon_checkout_trust_note', 5 );
