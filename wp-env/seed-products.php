<?php
/**
 * Runs one batch of the theme's own sample-product importer from WP-CLI, so the
 * dev catalogue is created by the same code the admin button uses.
 *
 * Usage: wp eval-file /moon-env/seed-products.php <start-index>
 *
 * @package Moon_Env
 */

$start = isset( $args[0] ) ? (int) $args[0] : 0;

wp_set_current_user( 1 );

$_POST['nonce'] = wp_create_nonce( 'moon_sample_products' );
$_POST['index'] = $start;
$_REQUEST       = $_POST;

Moon_Demo::handle_sample_products();
