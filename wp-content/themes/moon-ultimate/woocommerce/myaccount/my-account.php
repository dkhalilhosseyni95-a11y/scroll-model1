<?php
/**
 * My Account wrapper.
 *
 * Overrides woocommerce/myaccount/my-account.php. Notices are printed by
 * WooCommerce itself through the `woocommerce_account_content` action.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;
?>
<?php $moon_notice = class_exists( 'Moon_Settings' ) ? trim( (string) Moon_Settings::get( 'account_notice', '' ) ) : ''; ?>
<?php if ( $moon_notice ) : ?>
	<p class="moon-account__notice"><?php echo esc_html( $moon_notice ); ?></p>
<?php endif; ?>
<div class="moon-account" data-moon-account>
	<?php do_action( 'woocommerce_account_navigation' ); ?>

	<div class="woocommerce-MyAccount-content moon-account__content">
		<?php do_action( 'woocommerce_account_content' ); ?>
	</div>
</div>
