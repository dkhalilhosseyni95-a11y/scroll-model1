<?php
/**
 * My Account dashboard.
 *
 * All figures are read from WooCommerce for the logged-in customer; nothing
 * on this screen is placeholder data.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_user_id = get_current_user_id();
$moon_user    = wp_get_current_user();
$moon_name    = $moon_user->display_name ? $moon_user->display_name : $moon_user->user_login;

$moon_order_count = function_exists( 'wc_get_customer_order_count' ) ? (int) wc_get_customer_order_count( $moon_user_id ) : 0;
$moon_spent       = function_exists( 'wc_get_customer_total_spent' ) ? wc_get_customer_total_spent( $moon_user_id ) : 0;

$moon_recent = wc_get_orders(
	array(
		'customer' => $moon_user_id,
		'limit'    => 3,
		'orderby'  => 'date',
		'order'    => 'DESC',
	)
);

$moon_orders_url = wc_get_account_endpoint_url( 'orders' );
$moon_shortcuts  = array(
	array( 'orders', 'shopping-bag', __( 'پیگیری سفارش‌ها', 'moon-theme' ), $moon_orders_url ),
	array( 'edit-address', 'map-pin', __( 'مدیریت آدرس‌ها', 'moon-theme' ), wc_get_account_endpoint_url( 'edit-address' ) ),
	array( 'edit-account', 'user', __( 'ویرایش اطلاعات حساب', 'moon-theme' ), wc_get_account_endpoint_url( 'edit-account' ) ),
);
?>
<section class="moon-dash" aria-labelledby="moon-dash-title">
	<header class="moon-dash__hero">
		<div>
			<p class="moon-dash__eyebrow"><?php esc_html_e( 'حساب کاربری', 'moon-theme' ); ?></p>
			<h2 id="moon-dash-title" class="moon-dash__title">
				<?php
				/* translators: %s: customer display name. */
				echo esc_html( sprintf( __( 'سلام، %s', 'moon-theme' ), $moon_name ) );
				?>
			</h2>
			<p class="moon-dash__lead"><?php esc_html_e( 'از اینجا سفارش‌ها، آدرس‌ها و اطلاعات حساب خود را مدیریت کنید.', 'moon-theme' ); ?></p>
		</div>
		<a class="moon-btn moon-btn--dark moon-dash__cta" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'ادامه خرید', 'moon-theme' ); ?></a>
	</header>

	<?php
	$moon_phone    = (string) get_user_meta( $moon_user_id, 'billing_phone', true );
	$moon_verified = class_exists( 'Moon_Auth' ) ? Moon_Auth::verified_at( $moon_user_id ) : 0;
	?>
	<div class="moon-account-phone<?php echo $moon_phone ? '' : ' is-empty'; ?>">
		<span class="moon-account-phone__icon" aria-hidden="true"><?php moon_the_icon( 'phone', 18 ); ?></span>
		<div class="moon-account-phone__text">
			<span><?php esc_html_e( 'شماره موبایل', 'moon-theme' ); ?></span>
			<strong dir="ltr"><?php echo $moon_phone ? esc_html( $moon_phone ) : esc_html__( 'ثبت نشده', 'moon-theme' ); ?></strong>
		</div>
		<?php if ( $moon_phone && $moon_verified ) : ?>
			<span class="moon-account-phone__badge is-ok"><?php esc_html_e( 'تأیید شده', 'moon-theme' ); ?></span>
		<?php elseif ( $moon_phone ) : ?>
			<span class="moon-account-phone__badge"><?php esc_html_e( 'تأیید نشده', 'moon-theme' ); ?></span>
		<?php endif; ?>
		<a class="moon-linkbtn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>"><?php esc_html_e( 'ویرایش', 'moon-theme' ); ?></a>
	</div>

	<div class="moon-dash__stats">
		<a class="moon-stat" href="<?php echo esc_url( $moon_orders_url ); ?>">
			<span class="moon-stat__label"><?php esc_html_e( 'تعداد سفارش‌ها', 'moon-theme' ); ?></span>
			<strong class="moon-stat__value"><?php echo esc_html( number_format_i18n( $moon_order_count ) ); ?></strong>
		</a>
		<div class="moon-stat">
			<span class="moon-stat__label"><?php esc_html_e( 'مجموع خرید', 'moon-theme' ); ?></span>
			<strong class="moon-stat__value"><?php echo wp_kses_post( wc_price( $moon_spent ) ); ?></strong>
		</div>

	</div>

	<div class="moon-dash__block">
		<div class="moon-dash__head">
			<h3><?php esc_html_e( 'آخرین سفارش‌ها', 'moon-theme' ); ?></h3>
			<?php if ( $moon_order_count > 0 ) : ?>
				<a class="moon-linkbtn" href="<?php echo esc_url( $moon_orders_url ); ?>"><?php esc_html_e( 'همه سفارش‌ها', 'moon-theme' ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $moon_recent ) : ?>
			<div class="moon-orders">
				<?php
				foreach ( $moon_recent as $moon_order ) {
					moon_account_order_card( $moon_order );
				}
				?>
			</div>
		<?php else : ?>
			<div class="moon-empty">
				<?php moon_the_icon( 'shopping-bag', 28 ); ?>
				<p><?php esc_html_e( 'هنوز سفارشی ثبت نکرده‌اید.', 'moon-theme' ); ?></p>
				<a class="moon-btn moon-btn--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'moon-theme' ); ?></a>
			</div>
		<?php endif; ?>
	</div>

	<?php
	$moon_wishlist_ids = get_user_meta( $moon_user_id, '_moon_wishlist_product_ids', true );
	$moon_wishlist_ids = is_array( $moon_wishlist_ids ) ? array_values( array_unique( array_filter( array_map( 'absint', $moon_wishlist_ids ) ) ) ) : array();
	$moon_wishlist_products = $moon_wishlist_ids && function_exists( 'wc_get_products' ) ? wc_get_products( array( 'include' => $moon_wishlist_ids, 'limit' => 12, 'status' => 'publish' ) ) : array();
	?>
	<section class="moon-dash__block moon-account-wishlist" id="moon-account-wishlist" aria-labelledby="moon-account-wishlist-title"<?php echo $moon_wishlist_products ? '' : ' data-moon-account-wishlist-empty'; ?>>
		<div class="moon-dash__head"><h3 id="moon-account-wishlist-title"><?php esc_html_e( 'محصولات انتخاب‌شده و علاقه‌مندی‌ها', 'moon-theme' ); ?></h3></div>
		<?php if ( $moon_wishlist_products ) : ?>
			<div class="moon-account-wishlist__grid">
				<?php foreach ( $moon_wishlist_products as $moon_wish_product ) : ?>
					<?php $GLOBALS['product'] = $moon_wish_product; ?>
					<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $moon_wish_product ) ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="moon-empty"><p><?php esc_html_e( 'هنوز محصولی به علاقه‌مندی‌ها اضافه نکرده‌اید.', 'moon-theme' ); ?></p><a class="moon-btn moon-btn--dark" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'مشاهده محصولات', 'moon-theme' ); ?></a></div>
		<?php endif; ?>
	</section>

	<div class="moon-dash__shortcuts">
		<?php foreach ( $moon_shortcuts as $moon_s ) : ?>
			<a class="moon-shortcut" href="<?php echo esc_url( $moon_s[3] ); ?>">
				<?php moon_the_icon( $moon_s[1], 20 ); ?>
				<span><?php echo esc_html( $moon_s[2] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<?php
/** This action is documented in woocommerce/templates/myaccount/dashboard.php */
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
