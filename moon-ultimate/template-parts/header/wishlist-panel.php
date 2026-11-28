<?php
/**
 * Wishlist panel (saved locally in the visitor's browser).
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

?>
<div class="moon-wishlist" id="moon-wishlist" data-moon-panel="wishlist" aria-hidden="true" aria-label="<?php esc_attr_e( 'علاقه‌مندی‌ها', 'moon-theme' ); ?>">
	<div class="moon-wishlist__head">
		<p class="moon-eyebrow"><span dir="ltr">Wishlist</span></p>
		<button type="button" class="moon-iconbtn" data-moon-close aria-label="<?php esc_attr_e( 'بستن', 'moon-theme' ); ?>">
			<?php moon_the_icon( 'x', 18 ); ?>
		</button>
	</div>

	<ul class="moon-wishlist__list" data-moon-wishlist-list>
		<li class="moon-wishlist__empty"><?php esc_html_e( 'هنوز محصولی را نشان نکرده‌اید.', 'moon-theme' ); ?></li>
	</ul>

	<p class="moon-wishlist__empty" style="margin-top:1.5rem;font-size:.75rem;">
		<?php esc_html_e( 'این فهرست در همین مرورگر ذخیره می‌شود.', 'moon-theme' ); ?>
	</p>

	<?php if ( is_user_logged_in() ) : ?>
		<p class="moon-wishlist__all">
			<a class="moon-btn moon-btn--outline" href="<?php echo esc_url( moon_wishlist_page_url() ); ?>"><?php esc_html_e( 'مشاهده صفحه علاقه‌مندی‌ها', 'moon-theme' ); ?></a>
		</p>
	<?php endif; ?>
</div>
