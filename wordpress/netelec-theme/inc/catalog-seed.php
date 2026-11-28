<?php
/**
 * Catalog seeder.
 *
 * Run with WP-CLI:
 *   wp eval-file wp-content/themes/netelec/inc/catalog-seed.php
 *
 * It is idempotent: existing categories, brands, attributes and products are
 * reused by slug/SKU, so it can be re-run safely after editing the catalog
 * data files.
 *
 * @package Netelec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/catalog.php';
require_once __DIR__ . '/brands.php';

/* -------------------------------------------------------------------------
 * Image rendering (studio-style product renders, one per product).
 * ---------------------------------------------------------------------- */

/**
 * Allocate a colour from a hex string.
 *
 * @param resource $im  Image.
 * @param string   $hex Hex colour.
 * @return int
 */
function netelec_img_color( $im, $hex ) {
	static $cache = array();
	$hex = ltrim( (string) $hex, '#' );
	if ( isset( $cache[ $hex ] ) ) {
		return $cache[ $hex ];
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	$cache[ $hex ] = imagecolorallocate( $im, $r, $g, $b );
	return $cache[ $hex ];
}

/**
 * Rounded rectangle.
 *
 * @param resource $im    Image.
 * @param int      $x1    Left.
 * @param int      $y1    Top.
 * @param int      $x2    Right.
 * @param int      $y2    Bottom.
 * @param int      $r     Radius.
 * @param int      $color Colour.
 */
function netelec_img_rrect( $im, $x1, $y1, $x2, $y2, $r, $color ) {
	$r = max( 1, (int) $r );
	imagefilledrectangle( $im, $x1 + $r, $y1, $x2 - $r, $y2, $color );
	imagefilledrectangle( $im, $x1, $y1 + $r, $x2, $y2 - $r, $color );
	imagefilledellipse( $im, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $color );
	imagefilledellipse( $im, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $color );
	imagefilledellipse( $im, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $color );
	imagefilledellipse( $im, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $color );
}

/**
 * Draw a port row.
 *
 * @param resource $im    Image.
 * @param int      $x     Start x.
 * @param int      $y     Start y.
 * @param int      $count Ports.
 * @param int      $w     Port width.
 * @param int      $h     Port height.
 * @param int      $gap   Gap.
 * @param int      $color Port colour.
 * @param int      $led   LED colour.
 */
function netelec_img_ports( $im, $x, $y, $count, $w, $h, $gap, $color, $led ) {
	for ( $i = 0; $i < $count; $i++ ) {
		$px = $x + $i * ( $w + $gap );
		imagefilledrectangle( $im, $px, $y, $px + $w, $y + $h, $color );
		imagefilledrectangle( $im, $px + 2, $y + 2, $px + $w - 2, $y + $h - 3, imagecolorallocate( $im, 18, 24, 36 ) );
		imagefilledrectangle( $im, $px + $w / 3, $y + $h - 6, $px + $w - $w / 3, $y + $h - 4, $led );
	}
}

/**
 * Render a product image.
 *
 * @param string $type    Device type.
 * @param string $accent  Brand accent.
 * @param int    $variant 0 = hero, 1 = detail, 2 = alternate.
 * @param string $label   Small wordmark.
 * @param int    $ports   Port count for switches/panels.
 * @return string JPEG bytes.
 */
function netelec_img_render( $type, $accent, $variant, $label, $ports = 8 ) {
	$size = 900;
	$im   = imagecreatetruecolor( $size, $size );

	// Background: studio gradient.
	$top    = $variant ? array( 233, 239, 247 ) : array( 251, 252, 254 );
	$bottom = $variant ? array( 216, 226, 238 ) : array( 238, 242, 248 );
	for ( $y = 0; $y < $size; $y++ ) {
		$t = $y / $size;
		imageline(
			$im,
			0,
			$y,
			$size,
			$y,
			imagecolorallocate(
				$im,
				(int) ( $top[0] + ( $bottom[0] - $top[0] ) * $t ),
				(int) ( $top[1] + ( $bottom[1] - $top[1] ) * $t ),
				(int) ( $top[2] + ( $bottom[2] - $top[2] ) * $t )
			)
		);
	}

	$body    = netelec_img_color( $im, '#2B3648' );
	$body2   = netelec_img_color( $im, '#3C4A5E' );
	$light   = netelec_img_color( $im, '#DCE4EE' );
	$white   = netelec_img_color( $im, '#FFFFFF' );
	$dark    = netelec_img_color( $im, '#121A28' );
	$accentc = netelec_img_color( $im, $accent );
	$green   = netelec_img_color( $im, '#22C55E' );
	$gold    = netelec_img_color( $im, '#D4AF37' );
	$shadow  = netelec_img_color( $im, '#CBD5E1' );
	$muted   = netelec_img_color( $im, '#94A3B8' );

	$s  = 1 === $variant ? 1.6 : 1.0;
	$cx = 450 - ( 1 === $variant ? 110 : 0 );
	$cy = 440 + ( 1 === $variant ? 60 : 0 );

	// Soft ground shadow.
	imagefilledellipse( $im, 450, 742, 560, 70, $shadow );
	imagefilledellipse( $im, 450, 738, 460, 44, netelec_img_color( $im, '#BFCBDB' ) );

	switch ( $type ) {
		case 'router':
			$w = 520 * $s;
			$h = 190 * $s;
			nelelec_ant( $im, $cx - 180 * $s, $cy - $h / 2 - 6, 12 * $s, 130 * $s, $body );
			nelelec_ant( $im, $cx - 60 * $s, $cy - $h / 2 - 6, 12 * $s, 130 * $s, $body );
			nelelec_ant( $im, $cx + 60 * $s, $cy - $h / 2 - 6, 12 * $s, 130 * $s, $body );
			nelelec_ant( $im, $cx + 180 * $s, $cy - $h / 2 - 6, 12 * $s, 130 * $s, $body );
			nelelec_box( $im, $cx, $cy, $w, $h, $body, $body2, $accentc, $white );
			imagefilledrectangle( $im, $cx - $w / 2 + 24 * $s, $cy - $h / 2 + 28 * $s, $cx - $w / 2 + 150 * $s, $cy - $h / 2 + 44 * $s, $accentc );
			for ( $i = 0; $i < 5; $i++ ) {
				imagefilledellipse( $im, $cx - $w / 2 + 30 * $s + $i * 26 * $s, $cy + $h / 2 - 26 * $s, 12 * $s, 12 * $s, $green );
			}
			break;

		case 'modem':
			$w = 470 * $s;
			$h = 165 * $s;
			nelelec_box( $im, $cx, $cy, $w, $h, $body, $body2, $accentc, $white );
			nelelec_ant( $im, $cx - 150 * $s, $cy - $h / 2 - 6, 12 * $s, 120 * $s, $body );
			nelelec_ant( $im, $cx + 150 * $s, $cy - $h / 2 - 6, 12 * $s, 120 * $s, $body );
			for ( $i = 0; $i < 4; $i++ ) {
				imagefilledrectangle( $im, $cx - 120 * $s + $i * 42 * $s, $cy + $h / 2 - 34 * $s, $cx - 96 * $s + $i * 42 * $s, $cy + $h / 2 - 14 * $s, $dark );
			}
			break;

		case 'switch':
			$w = 700 * $s;
			$h = 175 * $s;
			nelelec_box( $im, $cx, $cy, $w, $h, $body, $body2, $accentc, $white );
			$count = min( 24, max( 5, (int) $ports ) );
			$cols  = $count > 12 ? 12 : $count;
			$rows  = $count > 12 ? 2 : 1;
			$pw    = 26 * $s;
			$gap   = 9 * $s;
			$row_w = $cols * ( $pw + $gap );
			for ( $row = 0; $row < $rows; $row++ ) {
				netelec_img_ports(
					$im,
					$cx - $row_w / 2 + 6 * $s,
					$cy - 32 * $s + $row * 42 * $s,
					$cols,
					$pw,
					30 * $s,
					$gap,
					$light,
					$green
				);
			}
			imagefilledrectangle( $im, $cx + $w / 2 - 90 * $s, $cy - 44 * $s, $cx + $w / 2 - 30 * $s, $cy - 20 * $s, $accentc );
			for ( $i = 0; $i < 4; $i++ ) {
				imagefilledellipse( $im, $cx - $w / 2 + 34 * $s, $cy - 34 * $s + $i * 20 * $s, 10 * $s, 10 * $s, $i < 3 ? $green : $muted );
			}
			break;

		case 'ap':
			imagefilledellipse( $im, $cx, $cy, 400 * $s, 400 * $s, $white );
			imagefilledellipse( $im, $cx, $cy, 380 * $s, 380 * $s, $light );
			imagefilledellipse( $im, $cx, $cy, 300 * $s, 300 * $s, $white );
			imagefilledellipse( $im, $cx, $cy, 150 * $s, 150 * $s, $accentc );
			imagefilledellipse( $im, $cx, $cy, 90 * $s, 90 * $s, $white );
			for ( $i = 0; $i < 4; $i++ ) {
				$ang = deg2rad( 45 + $i * 90 );
				imagefilledellipse( $im, $cx + cos( $ang ) * 120 * $s, $cy + sin( $ang ) * 120 * $s, 16 * $s, 16 * $s, $green );
			}
			break;

		case 'cable':
			$r = 240 * $s;
			imagefilledellipse( $im, $cx, $cy, $r * 2, $r * 2, $light );
			imagefilledellipse( $im, $cx, $cy, $r * 1.55, $r * 1.55, netelec_img_color( $im, '#F7F9FC' ) );
			imagesetthickness( $im, (int) ( 16 * $s ) );
			for ( $i = 0; $i < 5; $i++ ) {
				$rr = $r * 0.86 - $i * 22 * $s;
				imagearc( $im, $cx, $cy, $rr, $rr, 0, 360, $body2 );
			}
			imagesetthickness( $im, 1 );
			imagefilledellipse( $im, $cx, $cy, $r * 0.62, $r * 0.62, $white );
			imagefilledellipse( $im, $cx, $cy, $r * 0.34, $r * 0.34, $accentc );
			break;

		case 'patchcord':
			imagesetthickness( $im, (int) ( 22 * $s ) );
			imagearc( $im, $cx, $cy - 40 * $s, 300 * $s, 300 * $s, 20, 340, $body2 );
			imagesetthickness( $im, 1 );
			nelelec_rj( $im, $cx - 170 * $s, $cy + 90 * $s, 90 * $s, $white, $gold );
			nelelec_rj( $im, $cx + 80 * $s, $cy + 90 * $s, 90 * $s, $white, $gold );
			break;

		case 'panel':
			$w = 720 * $s;
			$h = 150 * $s;
			nelelec_box( $im, $cx, $cy, $w, $h, $body, $body2, $accentc, $white );
			netelec_img_ports( $im, $cx - 300 * $s, $cy - 40 * $s, 12, 34 * $s, 32 * $s, 16 * $s, $light, $green );
			netelec_img_ports( $im, $cx - 300 * $s, $cy + 4 * $s, 12, 34 * $s, 32 * $s, 16 * $s, $light, $green );
			break;

		case 'keystone':
			netelec_img_rrect( $im, $cx - 100 * $s, $cy - 110 * $s, $cx + 100 * $s, $cy + 110 * $s, 16 * $s, $white );
			netelec_img_rrect( $im, $cx - 86 * $s, $cy - 96 * $s, $cx + 86 * $s, $cy + 96 * $s, 12 * $s, $accentc );
			netelec_img_rrect( $im, $cx - 52 * $s, $cy - 60 * $s, $cx + 52 * $s, $cy + 60 * $s, 8 * $s, $dark );
			for ( $i = 0; $i < 4; $i++ ) {
				imagefilledrectangle( $im, $cx - 40 * $s, $cy - 46 * $s + $i * 22 * $s, $cx + 40 * $s, $cy - 40 * $s + $i * 22 * $s, $gold );
			}
			break;

		case 'connector':
			for ( $row = 0; $row < 3; $row++ ) {
				for ( $col = 0; $col < 3; $col++ ) {
					nelelec_rj( $im, $cx - 190 * $s + $col * 130 * $s, $cy - 150 * $s + $row * 100 * $s, 95 * $s, $white, $gold );
				}
			}
			break;

		case 'rack':
			$w = 330 * $s;
			$h = 560 * $s;
			netelec_img_rrect( $im, $cx - $w / 2, $cy - $h / 2, $cx + $w / 2, $cy + $h / 2, 14 * $s, $body );
			netelec_img_rrect( $im, $cx - $w / 2 + 18 * $s, $cy - $h / 2 + 18 * $s, $cx + $w / 2 - 18 * $s, $cy + $h / 2 - 18 * $s, 10 * $s, netelec_img_color( $im, '#1B2536' ) );
			for ( $i = 0; $i < 9; $i++ ) {
				imagefilledrectangle( $im, $cx - $w / 2 + 34 * $s, $cy - $h / 2 + 36 * $s + $i * 56 * $s, $cx + $w / 2 - 34 * $s, $cy - $h / 2 + 78 * $s + $i * 56 * $s, netelec_img_color( $im, '#2F3D52' ) );
			}
			imagefilledrectangle( $im, $cx + $w / 2 - 46 * $s, $cy - 20 * $s, $cx + $w / 2 - 30 * $s, $cy + 40 * $s, $light );
			break;

		case 'shelf':
			imagefilledpolygon( $im, array( $cx - 280 * $s, $cy + 40 * $s, $cx + 280 * $s, $cy + 40 * $s, $cx + 200 * $s, $cy + 110 * $s, $cx - 200 * $s, $cy + 110 * $s ), $body );
			imagefilledpolygon( $im, array( $cx - 280 * $s, $cy + 40 * $s, $cx + 280 * $s, $cy + 40 * $s, $cx + 280 * $s, $cy + 60 * $s, $cx - 280 * $s, $cy + 60 * $s ), $body2 );
			for ( $i = 0; $i < 6; $i++ ) {
				imagefilledrectangle( $im, $cx - 220 * $s + $i * 90 * $s, $cy + 70 * $s, $cx - 160 * $s + $i * 90 * $s, $cy + 78 * $s, $muted );
			}
			break;

		case 'pdu':
			nelelec_box( $im, $cx, $cy, 720 * $s, 110 * $s, $body, $body2, $accentc, $white );
			for ( $i = 0; $i < 8; $i++ ) {
				$px = $cx - 300 * $s + $i * 78 * $s;
				imagefilledrectangle( $im, $px, $cy - 24 * $s, $px + 52 * $s, $cy + 24 * $s, $dark );
				imagefilledellipse( $im, $px + 18 * $s, $cy, 8 * $s, 8 * $s, $dark );
				imagefilledellipse( $im, $px + 36 * $s, $cy, 8 * $s, 8 * $s, $dark );
			}
			break;

		case 'sfp':
			netelec_img_rrect( $im, $cx - 170 * $s, $cy - 70 * $s, $cx + 150 * $s, $cy + 70 * $s, 10 * $s, $light );
			netelec_img_rrect( $im, $cx - 150 * $s, $cy - 54 * $s, $cx + 130 * $s, $cy + 54 * $s, 6 * $s, $body );
			imagefilledrectangle( $im, $cx + 60 * $s, $cy - 30 * $s, $cx + 112 * $s, $cy + 30 * $s, $dark );
			imagefilledrectangle( $im, $cx + 76 * $s, $cy - 20 * $s, $cx + 96 * $s, $cy + 20 * $s, $gold );
			imagefilledrectangle( $im, $cx - 170 * $s, $cy - 30 * $s, $cx - 130 * $s, $cy + 30 * $s, $gold );
			break;

		case 'fiber':
			imagesetthickness( $im, (int) ( 16 * $s ) );
			imagearc( $im, $cx, $cy - 60 * $s, 340 * $s, 340 * $s, 200, 340, $body2 );
			imagesetthickness( $im, 1 );
			nelelec_lc( $im, $cx - 150 * $s, $cy + 80 * $s, $white, $accentc );
			nelelec_lc( $im, $cx + 60 * $s, $cy + 80 * $s, $white, $accentc );
			break;

		case 'splitter':
			nelelec_box( $im, $cx, $cy, 300 * $s, 180 * $s, $body, $body2, $accentc, $white );
			imagesetthickness( $im, 4 );
			for ( $i = 0; $i < 8; $i++ ) {
				imageline( $im, $cx + 150 * $s, $cy, $cx + 300 * $s, $cy - 120 * $s + $i * 34 * $s, $accentc );
			}
			imagesetthickness( $im, 1 );
			break;

		case 'splicer':
			nelelec_box( $im, $cx, $cy, 470 * $s, 320 * $s, $body, $body2, $accentc, $white );
			netelec_img_rrect( $im, $cx - 170 * $s, $cy - 110 * $s, $cx + 170 * $s, $cy + 10 * $s, 8 * $s, $dark );
			netelec_img_rrect( $im, $cx - 150 * $s, $cy - 92 * $s, $cx + 150 * $s, $cy - 8 * $s, 6 * $s, netelec_img_color( $im, '#1D4ED8' ) );
			for ( $i = 0; $i < 4; $i++ ) {
				imagefilledellipse( $im, $cx - 120 * $s + $i * 60 * $s, $cy + 60 * $s, 26 * $s, 26 * $s, $light );
			}
			break;

		case 'tester':
			netelec_img_rrect( $im, $cx - 130 * $s, $cy - 190 * $s, $cx + 130 * $s, $cy + 190 * $s, 26 * $s, $body );
			netelec_img_rrect( $im, $cx - 96 * $s, $cy - 150 * $s, $cx + 96 * $s, $cy - 20 * $s, 8 * $s, netelec_img_color( $im, '#9BE7C4' ) );
			for ( $row = 0; $row < 3; $row++ ) {
				for ( $col = 0; $col < 3; $col++ ) {
					imagefilledellipse( $im, $cx - 70 * $s + $col * 70 * $s, $cy + 30 * $s + $row * 50 * $s, 34 * $s, 34 * $s, $light );
				}
			}
			break;

		case 'camera-bullet':
			netelec_img_rrect( $im, $cx - 250 * $s, $cy - 70 * $s, $cx + 170 * $s, $cy + 70 * $s, 60 * $s, $white );
			netelec_img_rrect( $im, $cx - 250 * $s, $cy - 70 * $s, $cx - 60 * $s, $cy + 70 * $s, 60 * $s, $light );
			imagefilledellipse( $im, $cx + 120 * $s, $cy, 130 * $s, 130 * $s, $body );
			imagefilledellipse( $im, $cx + 120 * $s, $cy, 90 * $s, 90 * $s, $dark );
			imagefilledellipse( $im, $cx + 120 * $s, $cy, 46 * $s, 46 * $s, $accentc );
			imagefilledrectangle( $im, $cx - 40 * $s, $cy + 70 * $s, $cx + 40 * $s, $cy + 130 * $s, $body2 );
			imagefilledrectangle( $im, $cx - 90 * $s, $cy + 120 * $s, $cx + 90 * $s, $cy + 140 * $s, $body );
			break;

		case 'camera-dome':
			imagefilledellipse( $im, $cx, $cy + 40 * $s, 420 * $s, 180 * $s, $white );
			imagefilledarc( $im, $cx, $cy + 40 * $s, 360 * $s, 330 * $s, 180, 360, $light, IMG_ARC_PIE );
			imagefilledellipse( $im, $cx, $cy + 40 * $s, 300 * $s, 130 * $s, netelec_img_color( $im, '#EEF3F9' ) );
			imagefilledellipse( $im, $cx, $cy + 10 * $s, 120 * $s, 90 * $s, $body );
			imagefilledellipse( $im, $cx, $cy + 10 * $s, 80 * $s, 60 * $s, $dark );
			imagefilledellipse( $im, $cx, $cy + 10 * $s, 34 * $s, 34 * $s, $accentc );
			imagefilledrectangle( $im, $cx - 210 * $s, $cy + 120 * $s, $cx + 210 * $s, $cy + 142 * $s, $white );
			break;

		case 'nvr':
		case 'dvr':
			nelelec_box( $im, $cx, $cy, 620 * $s, 170 * $s, $body, $body2, $accentc, $white );
			netelec_img_rrect( $im, $cx - 270 * $s, $cy - 56 * $s, $cx + 60 * $s, $cy + 56 * $s, 8 * $s, $dark );
			for ( $i = 0; $i < 4; $i++ ) {
				imagefilledellipse( $im, $cx - 230 * $s + $i * 34 * $s, $cy + 30 * $s, 12 * $s, 12 * $s, $i < 2 ? $green : $muted );
			}
			imagefilledrectangle( $im, $cx + 100 * $s, $cy - 50 * $s, $cx + 280 * $s, $cy - 10 * $s, netelec_img_color( $im, '#1F2937' ) );
			imagefilledrectangle( $im, $cx + 100 * $s, $cy + 10 * $s, $cx + 280 * $s, $cy + 50 * $s, netelec_img_color( $im, '#1F2937' ) );
			break;

		case 'firewall':
			nelelec_box( $im, $cx, $cy, 540 * $s, 180 * $s, $body, $body2, $accentc, $white );
			imagefilledpolygon( $im, array( $cx - 120 * $s, $cy - 50 * $s, $cx - 40 * $s, $cy - 70 * $s, $cx + 40 * $s, $cy - 50 * $s, $cx + 40 * $s, $cy + 20 * $s, $cx - 40 * $s, $cy + 60 * $s, $cx - 120 * $s, $cy + 20 * $s ), $accentc );
			netelec_img_ports( $im, $cx + 70 * $s, $cy - 30 * $s, 6, 26 * $s, 26 * $s, 12 * $s, $light, $green );
			break;

		case 'tool':
			imagefilledpolygon( $im, array( $cx - 210 * $s, $cy + 120 * $s, $cx - 160 * $s, $cy + 150 * $s, $cx + 60 * $s, $cy - 90 * $s, $cx + 30 * $s, $cy - 130 * $s ), $body );
			imagefilledpolygon( $im, array( $cx - 180 * $s, $cy + 90 * $s, $cx - 130 * $s, $cy + 120 * $s, $cx + 80 * $s, $cy - 120 * $s, $cx + 50 * $s, $cy - 160 * $s ), $body2 );
			imagefilledellipse( $im, $cx + 70 * $s, $cy - 130 * $s, 70 * $s, 70 * $s, $accentc );
			break;

		case 'usb':
			netelec_img_rrect( $im, $cx - 160 * $s, $cy - 60 * $s, $cx + 100 * $s, $cy + 60 * $s, 18 * $s, $body );
			netelec_img_rrect( $im, $cx - 110 * $s, $cy - 40 * $s, $cx + 70 * $s, $cy + 40 * $s, 10 * $s, $accentc );
			imagefilledrectangle( $im, $cx + 100 * $s, $cy - 34 * $s, $cx + 190 * $s, $cy + 34 * $s, $light );
			imagefilledrectangle( $im, $cx + 130 * $s, $cy - 18 * $s, $cx + 180 * $s, $cy + 18 * $s, $dark );
			break;

		case 'dongle':
			netelec_img_rrect( $im, $cx - 120 * $s, $cy - 60 * $s, $cx + 60 * $s, $cy + 60 * $s, 16 * $s, $body );
			netelec_img_rrect( $im, $cx - 90 * $s, $cy - 40 * $s, $cx + 30 * $s, $cy + 40 * $s, 8 * $s, $accentc );
			imagefilledrectangle( $im, $cx + 60 * $s, $cy - 30 * $s, $cx + 140 * $s, $cy + 30 * $s, $light );
			imagefilledrectangle( $im, $cx + 150 * $s, $cy - 6 * $s, $cx + 260 * $s, $cy + 6 * $s, $body2 );
			imagefilledellipse( $im, $cx + 270 * $s, $cy, 26 * $s, 26 * $s, $body2 );
			break;

		case 'hub':
			nelelec_box( $im, $cx, $cy, 500 * $s, 110 * $s, $body, $body2, $accentc, $white );
			netelec_img_ports( $im, $cx - 180 * $s, $cy - 22 * $s, 4, 46 * $s, 44 * $s, 24 * $s, $light, $green );
			imagefilledrectangle( $im, $cx + 160 * $s, $cy - 14 * $s, $cx + 220 * $s, $cy + 14 * $s, $accentc );
			break;

		case 'guide':
		default:
			imagefilledellipse( $im, $cx + 120, $cy - 40, 420, 420, $accentc );
			imagefilledellipse( $im, $cx + 120, $cy - 40, 300, 300, netelec_img_color( $im, '#FFFFFF' ) );
			imagesetthickness( $im, 14 );
			imagearc( $im, $cx + 120, $cy - 40, 220, 220, 210, 340, $accentc );
			imagesetthickness( $im, 1 );
			netelec_img_rrect( $im, 180, 620, 720, 660, 12, $body );
			netelec_img_rrect( $im, 180, 690, 560, 720, 10, $body2 );
			break;
	}

	// Brand wordmark.
	if ( $label ) {
		$font = 5;
		$tw   = imagefontwidth( $font ) * strlen( $label );
		imagestring( $im, $font, (int) ( ( $size - $tw ) / 2 ), 840, $label, $muted );
	}

	ob_start();
	imagejpeg( $im, null, 90 );
	$data = ob_get_clean();
	imagedestroy( $im );

	return $data;
}

/**
 * Antenna.
 *
 * @param resource $im    Image.
 * @param int      $x     X.
 * @param int      $y     Top y.
 * @param int      $w     Width.
 * @param int      $h     Height.
 * @param int      $color Colour.
 */
function nelelec_ant( $im, $x, $y, $w, $h, $color ) {
	netelec_img_rrect( $im, (int) ( $x - $w / 2 ), (int) $y, (int) ( $x + $w / 2 ), (int) ( $y + $h ), (int) ( $w / 2 ), $color );
}

/**
 * Device body with a subtle highlight and accent strip.
 *
 * @param resource $im      Image.
 * @param int      $cx      Centre x.
 * @param int      $cy      Centre y.
 * @param int      $w       Width.
 * @param int      $h       Height.
 * @param int      $body    Body colour.
 * @param int      $body2   Highlight colour.
 * @param int      $accent  Accent colour.
 * @param int      $white   White.
 */
function nelelec_box( $im, $cx, $cy, $w, $h, $body, $body2, $accent, $white ) {
	netelec_img_rrect( $im, (int) ( $cx - $w / 2 ), (int) ( $cy - $h / 2 ), (int) ( $cx + $w / 2 ), (int) ( $cy + $h / 2 ), (int) ( 16 * ( $w / 520 ) ), $body );
	netelec_img_rrect( $im, (int) ( $cx - $w / 2 + 6 ), (int) ( $cy - $h / 2 + 6 ), (int) ( $cx + $w / 2 - 6 ), (int) ( $cy - $h / 2 + 16 ), 4, $body2 );
	imagefilledrectangle( $im, (int) ( $cx - $w / 2 + 18 ), (int) ( $cy + $h / 2 - 12 ), (int) ( $cx + $w / 2 - 18 ), (int) ( $cy + $h / 2 - 6 ), $accent );
}

/**
 * RJ45 connector.
 *
 * @param resource $im    Image.
 * @param int      $x     X.
 * @param int      $y     Y.
 * @param int      $size  Size.
 * @param int      $body  Body colour.
 * @param int      $gold  Pin colour.
 */
function nelelec_rj( $im, $x, $y, $size, $body, $gold ) {
	netelec_img_rrect( $im, (int) $x, (int) $y, (int) ( $x + $size * 1.3 ), (int) ( $y + $size ), (int) ( $size * 0.14 ), $body );
	imagefilledrectangle( $im, (int) ( $x + $size * 0.16 ), (int) ( $y + $size * 0.18 ), (int) ( $x + $size * 1.14 ), (int) ( $y + $size * 0.52 ), netelec_img_color( $im, '#E2E8F0' ) );
	for ( $i = 0; $i < 8; $i++ ) {
		imagefilledrectangle( $im, (int) ( $x + $size * 0.2 + $i * $size * 0.11 ), (int) ( $y + $size * 0.22 ), (int) ( $x + $size * 0.24 + $i * $size * 0.11 ), (int) ( $y + $size * 0.48 ), $gold );
	}
}

/**
 * LC fibre connector.
 *
 * @param resource $im     Image.
 * @param int      $x      X.
 * @param int      $y      Y.
 * @param int      $body   Body colour.
 * @param int      $accent Accent.
 */
function nelelec_lc( $im, $x, $y, $body, $accent ) {
	netelec_img_rrect( $im, (int) $x, (int) $y, (int) ( $x + 110 ), (int) ( $y + 80 ), 10, $body );
	netelec_img_rrect( $im, (int) ( $x + 12 ), (int) ( $y + 12 ), (int) ( $x + 60 ), (int) ( $y + 68 ), 6, $accent );
	netelec_img_rrect( $im, (int) ( $x + 62 ), (int) ( $y + 12 ), (int) ( $x + 98 ), (int) ( $y + 68 ), 6, $accent );
	imagefilledrectangle( $im, (int) ( $x + 110 ), (int) ( $y + 30 ), (int) ( $x + 170 ), (int) ( $y + 50 ), netelec_img_color( $im, '#334155' ) );
}

/**
 * Save rendered bytes as a media attachment.
 *
 * @param string $data  JPEG bytes.
 * @param string $title Attachment title.
 * @param string $slug  File slug.
 * @return int
 */
function netelec_seed_attachment( $data, $title, $slug ) {
	$upload = wp_upload_bits( $slug . '-' . wp_generate_password( 5, false ) . '.jpg', null, $data );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );

	return $id;
}

/* -------------------------------------------------------------------------
 * Store setup.
 * ---------------------------------------------------------------------- */

/**
 * Create the category tree.
 *
 * @return array slug => term_id.
 */
function netelec_seed_categories() {
	$ids = array();

	foreach ( netelec_catalog_categories() as $parent ) {
		$term = term_exists( $parent['slug'], 'product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term(
				$parent['name'],
				'product_cat',
				array(
					'slug'        => $parent['slug'],
					'description' => $parent['description'],
				)
			);
		}

		if ( is_wp_error( $term ) ) {
			continue;
		}

		$ids[ $parent['slug'] ] = (int) $term['term_id'];

		foreach ( $parent['children'] as $slug => $name ) {
			$child = term_exists( $slug, 'product_cat' );
			if ( ! $child ) {
				$child = wp_insert_term(
					$name,
					'product_cat',
					array(
						'slug'        => $slug,
						'parent'      => $ids[ $parent['slug'] ],
						'description' => isset( $parent['child_descriptions'][ $slug ] ) ? $parent['child_descriptions'][ $slug ] : '',
					)
				);
			}

			if ( ! is_wp_error( $child ) ) {
				$ids[ $slug ] = (int) $child['term_id'];
			}
		}
	}

	return $ids;
}

/**
 * Create brands.
 *
 * @return array slug => term_id.
 */
function netelec_seed_brands() {
	$ids = array();

	foreach ( netelec_catalog_brands() as $slug => $brand ) {
		$term = term_exists( $slug, 'product_brand' );
		if ( ! $term ) {
			$term = wp_insert_term(
				$brand['name'],
				'product_brand',
				array(
					'slug'        => $slug,
					'description' => $brand['description'],
				)
			);
		}
		if ( ! is_wp_error( $term ) ) {
			$ids[ $slug ] = (int) $term['term_id'];
		}
	}

	return $ids;
}

/**
 * Create the global product attributes used by filters.
 *
 * @return array taxonomy => array of term names.
 */
function netelec_seed_attributes() {
	$attributes = array(
		'port-count'      => array( 'تعداد پورت', array( '۱', '۲', '۴', '۵', '۸', '۹', '۱۰', '۱۱', '۱۶', '۲۴', '۲۶', '۲۸' ) ),
		'port-speed'      => array( 'سرعت پورت', array( '100Mbps', '1Gbps', '2.5Gbps', '10Gbps', '40Gbps' ) ),
		'wifi-standard'   => array( 'استاندارد وای‌فای', array( 'Wi-Fi 4', 'Wi-Fi 5', 'Wi-Fi 6' ) ),
		'poe'             => array( 'پشتیبانی PoE', array( 'دارد' ) ),
		'management'      => array( 'مدیریت سوئیچ', array( 'مدیریتی', 'غیرمدیریتی' ) ),
		'fiber-connector' => array( 'نوع کانکتور فیبر', array( 'LC', 'SC', 'MPO', 'SFP' ) ),
		'fiber-mode'      => array( 'نوع فیبر', array( 'Single Mode', 'Multi Mode' ) ),
		'cable-category'  => array( 'رده کابل', array( 'Cat5e', 'Cat6', 'Cat6a' ) ),
		'rack-size'       => array( 'اندازه رک', array( '۴U', '۹U', '۱۲U', '۴۲U' ) ),
		'form-factor'     => array( 'فرم فاکتور', array( 'Desktop', 'Rackmount', 'Wall-mount', 'Ceiling', 'USB', 'PCIe', 'Bullet', 'Dome', 'Floor', 'Roll', 'Tower', 'Outdoor', 'DIN-Rail' ) ),
		'camera-resolution' => array( 'وضوح دوربین', array( '2MP', '4MP', '5MP', '8MP' ) ),
		'recording-channels' => array( 'تعداد کانال ضبط', array( '۴ کانال', '۸ کانال', '۱۶ کانال', '۳۲ کانال' ) ),
		'tool-type' => array( 'نوع ابزار تست و نصب', array( 'تستر کابل', 'توان‌سنج نوری', 'آچار سوکت‌زن', 'ابزار پانچ' ) ),
		'warranty'        => array( 'گارانتی', array( '۶ ماه', '۱۲ ماه', '۲۴ ماه', '۳۶ ماه', 'اعلام توسط فروشنده' ) ),
	);

	$result = array();

	foreach ( $attributes as $slug => $config ) {
		$taxonomy = wc_attribute_taxonomy_name( $slug );

		if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
			wc_create_attribute(
				array(
					'name'         => $config[0],
					'slug'         => $slug,
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => false,
				)
			);
		}

		if ( ! taxonomy_exists( $taxonomy ) ) {
			register_taxonomy(
				$taxonomy,
				array( 'product' ),
				array(
					'hierarchical' => false,
					'show_ui'      => false,
					'query_var'    => true,
					'rewrite'      => false,
				)
			);
		}

		foreach ( $config[1] as $order => $name ) {
			if ( ! term_exists( $name, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy );
			}
		}

		$result[ $taxonomy ] = $config[1];
	}

	delete_transient( 'wc_attribute_taxonomies' );
	if ( class_exists( 'WC_Cache_Helper' ) ) {
		WC_Cache_Helper::invalidate_cache_group( 'woocommerce-attributes' );
	}

	return $result;
}

/**
 * Warranty term for a product's warranty string.
 *
 * @param string $warranty Warranty text.
 * @return string
 */
function netelec_seed_warranty_term( $warranty ) {
	foreach ( array( '۳۶', '۲۴', '۱۲', '۶' ) as $months ) {
		if ( false !== mb_strpos( $warranty, $months ) ) {
			return $months . ' ماه';
		}
	}
	return 'اعلام توسط فروشنده';
}

/**
 * Build the product attributes array.
 *
 * @param array $data Product data.
 * @return WC_Product_Attribute[]
 */
function netelec_seed_product_attributes( $data ) {
	$attributes = isset( $data['attrs'] ) ? $data['attrs'] : array();
	$attributes['pa_warranty'] = array( netelec_seed_warranty_term( $data['warranty'] ) );

	// PoE is a yes/no filter; the exact standard stays in the spec table.
	if ( isset( $attributes['pa_poe'] ) && $attributes['pa_poe'] ) {
		$attributes['pa_poe'] = array( 'دارد' );
	}

	$objects = array();

	foreach ( $attributes as $taxonomy => $values ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$term_ids = array();
		foreach ( $values as $value ) {
			$term = get_term_by( 'name', $value, $taxonomy );
			if ( $term ) {
				$term_ids[] = $term->term_id;
			}
		}
		if ( ! $term_ids ) {
			continue;
		}

		$attribute = new WC_Product_Attribute();
		$attribute->set_id( wc_attribute_taxonomy_id_by_name( str_replace( 'pa_', '', $taxonomy ) ) );
		$attribute->set_name( $taxonomy );
		$attribute->set_options( $term_ids );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$objects[] = $attribute;
	}

	return $objects;
}

/**
 * Seed the catalog.
 *
 * @return array
 */
function netelec_seed_catalog() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return array( 'error' => 'WooCommerce is not active.' );
	}

	$category_ids = netelec_seed_categories();
	$brand_ids    = netelec_seed_brands();
	netelec_seed_attributes();

	$created = 0;
	$skipped = 0;
	$map     = array();
	$index   = 0;

	foreach ( netelec_catalog_products() as $data ) {
		$index++;
		$existing_id = wc_get_product_id_by_sku( $data['sku'] );

		if ( $existing_id ) {
			$map[ $data['sku'] ] = $existing_id;
			$skipped++;

			// Keep the PoE filter complete for products seeded before the
			// attribute was normalised (no destructive re-save of other data).
			if ( ! empty( $data['attrs']['pa_poe'] ) && taxonomy_exists( 'pa_poe' ) ) {
				$poe_filter_term = get_term_by( 'name', 'دارد', 'pa_poe' );
				if ( $poe_filter_term ) {
					wp_set_object_terms( $existing_id, array( (int) $poe_filter_term->term_id ), 'pa_poe', true );
				}
			}
			continue;
		}

		$is_variable = ! empty( $data['variations'] );
		$product     = $is_variable ? new WC_Product_Variable() : new WC_Product_Simple();

		$product->set_name( $data['name'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_sku( $data['sku'] );
		$product->set_slug( $data['slug'] );
		$product->set_short_description( $data['short'] );
		$product->set_description( $data['desc'] );
		$product->set_menu_order( $index );

		if ( ! $is_variable ) {
			// Do not publish placeholder prices or inventory quantities.
			$product->set_regular_price( '' );
			$product->set_sale_price( '' );
			$product->set_price( '' );
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
		}

		$product_attributes = netelec_seed_product_attributes( $data );

		if ( $is_variable ) {
			$length_attribute = new WC_Product_Attribute();
			$length_attribute->set_id( 0 );
			$length_attribute->set_name( 'طول' );
			$length_attribute->set_options( array_keys( $data['variations'] ) );
			$length_attribute->set_visible( true );
			$length_attribute->set_variation( true );
			$product_attributes[] = $length_attribute;
		}

		$product->set_attributes( $product_attributes );

		$cat_slug = $data['cat'];
		if ( isset( $category_ids[ $cat_slug ] ) ) {
			$product->set_category_ids( array( $category_ids[ $cat_slug ] ) );
		}

		if ( ! empty( $data['featured'] ) ) {
			$product->set_featured( true );
		}

		// Stagger creation dates so "new arrivals" and the new badge are meaningful.
		$created_at = time() - ( $index * 4 * DAY_IN_SECONDS );
		$date       = new WC_DateTime( '@' . $created_at, new DateTimeZone( 'UTC' ) );
		$product->set_date_created( $date );

		$accent = ! empty( $data['brand'] ) ? netelec_brand_accent( sanitize_title( $data['brand'] ) ) : '#2563EB';
		$label  = ! empty( $data['brand'] ) ? strtoupper( $data['brand'] ) : 'NETELEC';

		$main_id = netelec_seed_attachment(
			netelec_img_render( $data['type'], $accent, 0, $label, isset( $data['ports'] ) ? $data['ports'] : 8 ),
			$data['name'],
			$data['slug']
		);
		$detail_id = netelec_seed_attachment(
			netelec_img_render( $data['type'], $accent, 1, $label, isset( $data['ports'] ) ? $data['ports'] : 8 ),
			$data['name'] . ' — نمای نزدیک',
			$data['slug'] . '-detail'
		);

		if ( $main_id ) {
			$product->set_image_id( $main_id );
		}
		if ( $detail_id ) {
			$product->set_gallery_image_ids( array( $detail_id ) );
		}

		$product_id = $product->save();

		if ( ! $product_id ) {
			continue;
		}

		$map[ $data['sku'] ] = $product_id;

		if ( ! empty( $data['brand'] ) ) {
			$brand_slug = sanitize_title( $data['brand'] );
			$brand_term = get_term_by( 'slug', $brand_slug, 'product_brand' );
			if ( $brand_term ) {
				wp_set_object_terms( $product_id, array( (int) $brand_term->term_id ), 'product_brand' );
			}
		}

		update_post_meta( $product_id, '_netelec_specs', $data['specs'] );
		update_post_meta( $product_id, '_netelec_model', $data['model'] );
		update_post_meta( $product_id, '_netelec_warranty', $data['warranty'] );
		update_post_meta( $product_id, '_netelec_source_url', ! empty( $data['source_url'] ) ? esc_url_raw( $data['source_url'] ) : '' );
		update_post_meta( $product_id, '_netelec_generic_note', ! empty( $data['generic_note'] ) ? sanitize_text_field( $data['generic_note'] ) : '' );
		update_post_meta( $product_id, '_netelec_quote_price', 1 );

		if ( ! empty( $data['tags'] ) ) {
			wp_set_object_terms( $product_id, $data['tags'], 'product_tag' );
		}

		if ( $is_variable ) {
			foreach ( $data['variations'] as $option => $price ) {
				$variation = new WC_Product_Variation();
				$variation->set_parent_id( $product_id );
				$variation->set_attributes( array( 'طول' => $option ) );
				$variation->set_regular_price( (string) $price );
				$variation->set_manage_stock( true );
				$variation->set_stock_quantity( 50 );
				$variation->set_status( 'publish' );
				$variation->save();
			}

			WC_Product_Variable::sync( $product_id );
		}

		$created++;
	}

	// Related products (upsells) after every product exists.
	foreach ( netelec_catalog_products() as $data ) {
		if ( empty( $data['related'] ) || empty( $map[ $data['sku'] ] ) ) {
			continue;
		}

		$ids = array();
		foreach ( $data['related'] as $sku ) {
			if ( isset( $map[ $sku ] ) ) {
				$ids[] = $map[ $sku ];
			}
		}

		if ( $ids ) {
			$product = wc_get_product( $map[ $data['sku'] ] );
			if ( $product ) {
				$product->set_upsell_ids( $ids );
				$product->set_cross_sell_ids( array_slice( $ids, 0, 2 ) );
				$product->save();
			}
		}
	}

	// Normalise legacy PoE terms ("PoE+", "PoE-in", …) into one filter value.
	$poe_taxonomy = 'pa_poe';
	if ( taxonomy_exists( $poe_taxonomy ) ) {
		$poe_term = get_term_by( 'name', 'دارد', $poe_taxonomy );
		if ( ! $poe_term ) {
			$created = wp_insert_term( 'دارد', $poe_taxonomy );
			$poe_term = is_wp_error( $created ) ? null : get_term( $created['term_id'], $poe_taxonomy );
		}
		if ( $poe_term ) {
			$poe_products = get_posts(
				array(
					'post_type'      => 'product',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'tax_query'      => array(
						array(
							'taxonomy' => $poe_taxonomy,
							'operator' => 'EXISTS',
						),
					),
				)
			);
			foreach ( $poe_products as $poe_product_id ) {
				wp_set_object_terms( $poe_product_id, array( (int) $poe_term->term_id ), $poe_taxonomy );
			}
		}
	}

	// Discount percentage meta (used by the "biggest discount" sort).
	foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) ) as $catalog_product ) {
		update_post_meta( $catalog_product->get_id(), '_netelec_discount_percent', netelec_discount_percent( $catalog_product ) );
	}

	// Category thumbnails from the first product in each category.
	foreach ( $category_ids as $slug => $term_id ) {
		if ( get_term_meta( $term_id, 'thumbnail_id', true ) ) {
			continue;
		}
		$products = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'tax_query'      => array(
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $term_id,
					),
				),
			)
		);
		if ( $products ) {
			$image_id = get_post_thumbnail_id( $products[0] );
			if ( $image_id ) {
				update_term_meta( $term_id, 'thumbnail_id', $image_id );
			}
		}
	}

	$guides = netelec_seed_guides();

	return array(
		'products_created' => $created,
		'products_skipped' => $skipped,
		'categories'       => count( $category_ids ),
		'brands'           => count( $brand_ids ),
		'guides'           => $guides,
	);
}

/**
 * Seed the buying guides.
 *
 * @return int
 */
function netelec_seed_guides() {
	$category_id = 0;
	$term        = term_exists( 'راهنمای خرید', 'category' );
	if ( ! $term ) {
		$term = wp_insert_term( 'راهنمای خرید', 'category', array( 'slug' => 'buying-guides' ) );
	}
	if ( ! is_wp_error( $term ) ) {
		$category_id = (int) $term['term_id'];
	}

	$count = 0;
	$index = 0;

	foreach ( netelec_catalog_guides() as $guide ) {
		$index++;
		if ( get_page_by_path( $guide['slug'], OBJECT, 'post' ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_title'    => $guide['title'],
				'post_name'     => $guide['slug'],
				'post_content'  => $guide['content'],
				'post_excerpt'  => $guide['excerpt'],
				'post_status'   => 'publish',
				'post_type'     => 'post',
				'post_author'   => 1,
				'post_category' => $category_id ? array( $category_id ) : array(),
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		$image_id = netelec_seed_attachment(
			netelec_img_render( 'guide', '#2563EB', 0, 'NETELEC' ),
			$guide['title'],
			$guide['slug']
		);
		if ( $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}

		$count++;
	}

	return $count;
}

/**
 * Configure the store: currency, checkout, shipping, coupons, pages.
 */
function netelec_seed_store_settings() {
	$currencies = function_exists( 'get_woocommerce_currencies' ) ? get_woocommerce_currencies() : array();
	update_option( 'woocommerce_currency', isset( $currencies['IRT'] ) ? 'IRT' : 'IRR' );
	update_option( 'woocommerce_price_num_decimals', '0' );
	update_option( 'woocommerce_price_thousand_sep', ',' );
	update_option( 'woocommerce_price_decimal_sep', '.' );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_default_country', 'IR:THR' );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'IR' ) );
	update_option( 'woocommerce_ship_to_countries', 'specific' );
	update_option( 'woocommerce_specific_ship_to_countries', array( 'IR' ) );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'no' );
	update_option( 'woocommerce_manage_stock', 'yes' );
	update_option( 'woocommerce_hold_stock_minutes', '30' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_cart_redirect_after_add', 'no' );
	update_option( 'woocommerce_enable_ajax_add_to_cart', 'yes' );
	update_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
	update_option( 'woocommerce_thumbnail_cropping', '1:1' );
	update_option( 'woocommerce_coming_soon', 'no' );

	// Payment: cash on delivery only until an online gateway is configured.
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'      => 'yes',
			'title'        => 'پرداخت در محل',
			'description'  => 'هزینه سفارش را هنگام تحویل کالا پرداخت کنید.',
			'instructions' => 'همکاران ما برای هماهنگی ارسال با شما تماس می‌گیرند.',
		)
	);
	update_option(
		'woocommerce_bacs_settings',
		array(
			'enabled' => 'no',
			'title'   => 'انتقال بانکی',
		)
	);
	update_option(
		'woocommerce_cheque_settings',
		array(
			'enabled' => 'no',
			'title'   => 'چک',
		)
	);

	// Shipping zone for Iran.
	$zones = class_exists( 'WC_Shipping_Zones' ) ? WC_Shipping_Zones::get_zones() : array();
	if ( empty( $zones ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'ایران' );
		$zone->add_location( 'IR', 'country' );
		$zone->save();

		$flat_id = $zone->add_shipping_method( 'flat_rate' );
		$flat    = WC_Shipping_Zones::get_shipping_method( $flat_id );
		if ( $flat ) {
			update_option(
				$flat->get_instance_option_key(),
				array_merge(
					(array) $flat->instance_settings,
					array(
						'title'      => 'ارسال با پست / تیپاکس',
						'tax_status' => 'none',
						'cost'       => '150000',
					)
				)
			);
		}

		$free_id = $zone->add_shipping_method( 'free_shipping' );
		$free    = WC_Shipping_Zones::get_shipping_method( $free_id );
		if ( $free ) {
			update_option(
				$free->get_instance_option_key(),
				array_merge(
					(array) $free->instance_settings,
					array(
						'title'      => 'ارسال رایگان (سفارش بالای ۵ میلیون تومان)',
						'requires'   => 'min_amount',
						'min_amount' => '5000000',
					)
				)
			);
		}
	}

	// Demo coupons.
	$coupons = array(
		'WELCOME10' => array( 'type' => 'percent', 'amount' => 10, 'desc' => '۱۰٪ تخفیف خرید اول' ),
		'NETELEC5'  => array( 'type' => 'fixed_cart', 'amount' => 500000, 'desc' => '۵۰۰ هزار تومان تخفیف' ),
	);
	foreach ( $coupons as $code => $coupon_data ) {
		if ( wc_get_coupon_id_by_code( $code ) ) {
			continue;
		}
		$coupon = new WC_Coupon();
		$coupon->set_code( $code );
		$coupon->set_discount_type( $coupon_data['type'] );
		$coupon->set_amount( $coupon_data['amount'] );
		$coupon->set_description( $coupon_data['desc'] );
		$coupon->set_usage_limit( 100 );
		$coupon->save();
	}

	// Persian titles for the WooCommerce pages created on activation.
	$store_pages = array(
		'shop'      => 'فروشگاه',
		'cart'      => 'سبد خرید',
		'checkout'  => 'تسویه حساب',
		'myaccount' => 'حساب کاربری',
	);
	foreach ( $store_pages as $key => $title ) {
		$page_id = (int) wc_get_page_id( $key );
		if ( $page_id > 0 ) {
			$page = get_post( $page_id );
			if ( $page && $page->post_title !== $title ) {
				wp_update_post(
					array(
						'ID'         => $page_id,
						'post_title' => $title,
					)
				);
			}
		}
	}

	// Classic cart/checkout shortcodes: the block versions bypass the theme's
	// templates and render client-side, which breaks the store's design and
	// server-rendered checkout.
	$store_shortcodes = array(
		'cart'     => '[woocommerce_cart]',
		'checkout' => '[woocommerce_checkout]',
	);
	foreach ( $store_shortcodes as $key => $shortcode ) {
		$page_id = (int) wc_get_page_id( $key );
		if ( $page_id > 0 ) {
			$page = get_post( $page_id );
			if ( $page && false !== strpos( $page->post_content, 'wp:woocommerce' ) ) {
				wp_update_post(
					array(
						'ID'           => $page_id,
						'post_content' => $shortcode,
					)
				);
			}
		}
	}

	// Pages and menus.
	netelec_create_pages();

	// Replace placeholder legal copy with usable demo text.
	$terms = get_page_by_path( 'terms' );
	if ( $terms && false !== strpos( $terms->post_content, 'جایگزین' ) ) {
		wp_update_post(
			array(
				'ID'           => $terms->ID,
				'post_content' => '<p>سفارش‌ها پس از تأیید موجودی و پرداخت، در بازه زمانی اعلام‌شده ارسال می‌شوند. کالاهای دارای گارانتی شرکتی، طبق شرایط گارانتی تأمین‌کننده خدمات دریافت می‌کنند.</p><h2>شرایط بازگشت کالا</h2><p>بازگشت کالا تا ۷ روز پس از تحویل، در صورت سالم بودن بسته‌بندی و لوازم همراه، امکان‌پذیر است. کالاهای سفارشی و نصب‌شده مشمول بازگشت نیستند.</p><h2>گارانتی</h2><p>مدت و نوع گارانتی هر محصول در صفحه همان محصول درج شده است.</p>',
			)
		);
	}
	$privacy = get_page_by_path( 'privacy' );
	if ( $privacy && false !== strpos( $privacy->post_content, 'جایگزین' ) ) {
		wp_update_post(
			array(
				'ID'           => $privacy->ID,
				'post_content' => '<p>اطلاعاتی که هنگام ثبت سفارش وارد می‌کنید (نام، شماره تماس و نشانی) فقط برای پردازش سفارش و ارسال کالا استفاده می‌شود.</p><h2>اشتراک‌گذاری اطلاعات</h2><p>اطلاعات شما در اختیار شرکت حمل و درگاه پرداخت قرار می‌گیرد و به شخص ثالث دیگری ارائه نمی‌شود.</p><h2>کوکی‌ها</h2><p>برای نگه‌داشتن سبد خرید و ورود به حساب کاربری از کوکی استفاده می‌شود.</p>',
			)
		);
	}

	// Blog posts per page.
	update_option( 'posts_per_page', 9 );

	flush_rewrite_rules();
}

/* -------------------------------------------------------------------------
 * Entry point.
 * ---------------------------------------------------------------------- */

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	$result = netelec_seed_catalog();
	netelec_seed_store_settings();

	WP_CLI::success( 'NETELEC catalog seeded: ' . wp_json_encode( $result, JSON_UNESCAPED_UNICODE ) );
}
