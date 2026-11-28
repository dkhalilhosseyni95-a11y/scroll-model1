<?php
/**
 * Plugin Name: NETELEC Preview URLs
 * Description: Sandbox only. Rewrites generated URLs to root-relative paths so the site works behind the preview proxy, which replaces the Host header. Never shipped with the theme.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strip the scheme and host from an absolute URL.
 *
 * @param mixed $url URL.
 * @return mixed Root-relative URL, or the input untouched.
 */
function netelec_preview_relative_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}

	$relative = preg_replace( '#^(https?:)?//[^/?\#]+#i', '', $url );

	if ( ! is_string( $relative ) ) {
		return $url;
	}

	return '' === $relative ? '/' : $relative;
}

// Core URL builders.
foreach ( array( 'home_url', 'site_url', 'admin_url', 'includes_url', 'content_url', 'plugins_url', 'theme_root_uri', 'rest_url', 'wp_get_attachment_url' ) as $netelec_preview_filter ) {
	add_filter( $netelec_preview_filter, 'netelec_preview_relative_url', 99 );
}

// WP_Styles/WP_Scripts capture their base URLs before this file loads, so
// rewrite the printed asset URLs as well.
add_filter( 'style_loader_src', 'netelec_preview_relative_url', 99 );
add_filter( 'script_loader_src', 'netelec_preview_relative_url', 99 );

// Those two objects also keep an absolute snapshot of the content/base URLs
// they prefix relative sources with; make that snapshot relative too.
add_action(
	'wp_enqueue_scripts',
	function () {
		$styles               = wp_styles();
		$styles->base_url     = '';
		$styles->content_url  = '/wp-content';
		$scripts              = wp_scripts();
		$scripts->base_url    = '';
		$scripts->content_url = '/wp-content';
	},
	1
);

add_filter(
	'wp_calculate_image_srcset',
	function ( $sources ) {
		if ( is_array( $sources ) ) {
			foreach ( $sources as $size => $source ) {
				if ( isset( $source['url'] ) ) {
					$sources[ $size ]['url'] = netelec_preview_relative_url( $source['url'] );
				}
			}
		}
		return $sources;
	},
	99
);

// The stored site URL is http://localhost:3000; skip the canonical redirect it
// would otherwise force on the proxied origin.
add_action(
	'template_redirect',
	function () {
		remove_action( 'template_redirect', 'redirect_canonical' );
	},
	1
);
