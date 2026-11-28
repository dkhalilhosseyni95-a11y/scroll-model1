<?php
/**
 * Plugin Name: MOON Environment
 * Description: Development-only helper for the local Docker stack. Resolves the site URL so the app works behind the sandbox preview proxy, which serves the site over HTTPS on a public host but forwards an internal Host header to PHP. Not part of the theme package.
 *
 * @package Moon_Env
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'WP_HOME' ) ) {
	return;
}

/*
 * The preview proxy appends its own query arguments to iframe navigations.
 * WordPress treats them as unregistered query vars and bounces the request to
 * the canonical URL, which the proxy decorates again — an endless redirect.
 * Strip them before WordPress builds the request URL.
 */
$moon_env_args = array( '_preview_token', 'base44_data_env', 'analytics-enable', 'hide_badge' );

foreach ( $moon_env_args as $moon_env_arg ) {
	if ( isset( $_GET[ $moon_env_arg ] ) ) {
		unset( $_GET[ $moon_env_arg ] );
	}

	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$_SERVER['REQUEST_URI'] = remove_query_arg( $moon_env_arg, $_SERVER['REQUEST_URI'] );
	}
}

$moon_env_host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( trim( (string) $_SERVER['HTTP_HOST'] ) ) : '';

if ( '' === $moon_env_host ) {
	return;
}

// Requests arriving on localhost stay plain HTTP so local curl/wp-cli checks
// work without redirects; everything else is the HTTPS preview proxy.
$moon_env_local = (bool) preg_match( '/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/', $moon_env_host );

if ( $moon_env_local ) {
	define( 'WP_HOME', 'http://' . $moon_env_host );
	define( 'WP_SITEURL', 'http://' . $moon_env_host );
	return;
}

// The proxy forwards its own internal host name, so the browser-visible origin
// comes from the environment instead of the request.
$moon_env_public = getenv( 'MOON_SITE_URL' );
$moon_env_public = is_string( $moon_env_public ) ? trim( $moon_env_public ) : '';

if ( '' === $moon_env_public ) {
	$moon_env_public = 'https://' . $moon_env_host;
}

$_SERVER['HTTPS']       = 'on';
$_SERVER['SERVER_PORT'] = 443;

/*
 * WordPress compares the requested URL with the canonical one, and both are
 * built from the Host header. With the proxy's internal host that comparison
 * never matches and the front page redirects to itself forever, so the request
 * is presented to WordPress as the public origin it is actually served from.
 */
$moon_env_public_host = wp_parse_url( $moon_env_public, PHP_URL_HOST );

if ( $moon_env_public_host ) {
	$moon_env_public_port = wp_parse_url( $moon_env_public, PHP_URL_PORT );
	$moon_env_host_header = $moon_env_public_port ? $moon_env_public_host . ':' . $moon_env_public_port : $moon_env_public_host;

	$_SERVER['HTTP_HOST']   = $moon_env_host_header;
	$_SERVER['SERVER_NAME'] = $moon_env_public_host;
}

define( 'WP_HOME', $moon_env_public );
define( 'WP_SITEURL', $moon_env_public );
