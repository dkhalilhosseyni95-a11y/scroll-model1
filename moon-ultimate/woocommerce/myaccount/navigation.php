<?php
/**
 * My Account navigation with customer card and icons.
 *
 * Every item comes from wc_get_account_menu_items(), so endpoints added by
 * plugins keep working. Wishlist and comparison shortcuts are appended only
 * when those features exist.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_user = wp_get_current_user();
$moon_name = $moon_user->display_name ? $moon_user->display_name : $moon_user->user_login;

do_action( 'woocommerce_before_account_navigation' );
?>
<nav class="woocommerce-MyAccount-navigation moon-account__nav" aria-label="<?php esc_attr_e( 'منوی حساب کاربری', 'moon-theme' ); ?>">
	<div class="moon-account__me">
		<span class="moon-account__avatar" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $moon_name, 0, 1 ) : substr( $moon_name, 0, 1 ) ); ?></span>
		<span class="moon-account__me-text">
			<strong><?php echo esc_html( $moon_name ); ?></strong>
			<small dir="ltr"><?php echo esc_html( get_user_meta( $moon_user->ID, 'billing_phone', true ) ? get_user_meta( $moon_user->ID, 'billing_phone', true ) : $moon_user->user_email ); ?></small>
		</span>
	</div>

	<ul class="moon-account__menu">
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<li class="<?php echo esc_attr( wc_get_account_menu_item_classes( $endpoint ) ); ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"<?php echo wc_is_current_account_menu_item( $endpoint ) ? ' aria-current="page"' : ''; ?>>
					<?php moon_the_icon( moon_account_endpoint_icon( $endpoint ), 18 ); ?>
					<span><?php echo esc_html( $label ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<ul class="moon-account__menu moon-account__menu--extra">
			<li class="moon-account__item">
				<a class="moon-account__link" href="<?php echo esc_url( function_exists( 'moon_wishlist_page_url' ) ? moon_wishlist_page_url() : wc_get_account_endpoint_url( 'dashboard' ) ); ?>">
					<?php moon_the_icon( 'heart', 18 ); ?>
					<span><?php esc_html_e( 'علاقه‌مندی‌ها', 'moon-theme' ); ?></span>
				</a>
			</li>
			<?php if ( class_exists( 'Moon_Compare' ) ) : ?>
				<li class="moon-account__item">
					<a class="moon-account__link" href="<?php echo esc_url( Moon_Compare::page_url() ); ?>">
						<?php moon_the_icon( 'compare', 18 ); ?>
						<span><?php esc_html_e( 'مقایسه محصولات', 'moon-theme' ); ?></span>
					</a>
				</li>
			<?php endif; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
