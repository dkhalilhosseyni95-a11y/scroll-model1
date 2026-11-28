<?php
/**
 * Independent service promises strip.
 *
 * @package Moon_Theme
 */
defined( 'ABSPATH' ) || exit;

$items = array(
	array(
		'icon'  => 'shield-check',
		'title' => moon_opt( 'promise_auth_title', 'ضمانت اصالت و سلامت کالا' ),
		'desc'  => moon_opt( 'promise_auth_desc', 'خرید مطمئن با پشتیبانی پاسخ‌گو' ),
	),
	array(
		'icon'  => 'truck',
		'title' => moon_opt( 'promise_shipping_title', 'ارسال سریع و مطمئن' ),
		'desc'  => moon_opt( 'promise_shipping_desc', 'بسته‌بندی امن و پیگیری سفارش' ),
	),
	array(
		'icon'  => 'store',
		'title' => moon_opt( 'promise_variety_title', 'تنوع محصولات' ),
		'desc'  => moon_opt( 'promise_variety_desc', 'مدل‌ها و انتخاب‌های متنوع' ),
	),
	array(
		'icon'  => 'headphones',
		'title' => moon_opt( 'promise_support_title', 'پشتیبانی مشتریان' ),
		'desc'  => moon_opt( 'promise_support_desc', 'پاسخ‌گویی در مسیر خرید' ),
	),
);
?>
<section class="moon-promises" aria-label="<?php esc_attr_e( 'مزایای خرید از مون', 'moon-theme' ); ?>">
	<div class="moon-promises__inner">
		<?php foreach ( $items as $item ) : ?>
			<div class="moon-promises__item">
				<span class="moon-promises__icon"><?php moon_the_icon( $item['icon'], 23 ); ?></span>
				<span class="moon-promises__copy">
					<strong><?php echo esc_html( $item['title'] ); ?></strong>
					<small><?php echo esc_html( $item['desc'] ); ?></small>
				</span>
			</div>
		<?php endforeach; ?>
	</div>
</section>
