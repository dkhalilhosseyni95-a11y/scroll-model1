<?php
/**
 * Blog presentation settings.
 *
 * Archive grid/list layout, column count, excerpt length, related posts,
 * author box and table of contents — all read from MOON → وبلاگ و مجله.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a blog setting.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function moon_blog_opt( $key, $default = null ) {
	if ( class_exists( 'Moon_Settings' ) ) {
		return Moon_Settings::get( $key, $default );
	}

	return moon_opt( $key, $default );
}

/**
 * Classes for the post list wrapper.
 *
 * @return string
 */
function moon_posts_class() {
	$layout  = 'list' === moon_blog_opt( 'blog_layout', 'grid' ) ? 'list' : 'grid';
	$columns = max( 2, min( 4, (int) moon_blog_opt( 'blog_columns', 3 ) ) );

	return 'moon-posts moon-posts--' . $layout . ' moon-posts--cols-' . $columns;
}

/**
 * Excerpt length from the panel.
 *
 * @param int $length Default length.
 * @return int
 */
function moon_blog_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}

	return max( 10, min( 80, (int) moon_blog_opt( 'blog_excerpt_length', 28 ) ) );
}
add_filter( 'excerpt_length', 'moon_blog_excerpt_length', 20 );

/**
 * Whether a blog display element is enabled.
 *
 * @param string $key Option key.
 * @return bool
 */
function moon_blog_show( $key ) {
	return (bool) moon_blog_opt( $key, 1 );
}
