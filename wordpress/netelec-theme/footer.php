<?php
/**
 * Site footer — storefront design system.
 *
 * @package Netelec
 */

$netelec_brand   = netelec_opt( 'brand_name' );
$netelec_logo_id = (int) netelec_opt( 'logo_id' );
$netelec_phone   = netelec_opt( 'footer_phone' ) ? netelec_opt( 'footer_phone' ) : netelec_opt( 'phone' );
$netelec_mail    = netelec_opt( 'footer_email' );
$netelec_tree    = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();
$netelec_socials = array_filter(
	array(
		'instagram' => netelec_opt( 'social_instagram' ),
		'telegram'  => netelec_opt( 'social_telegram' ),
		'whatsapp'  => netelec_opt( 'social_whatsapp' ),
		'linkedin'  => netelec_opt( 'social_linkedin' ),
	)
);
$netelec_guide_links = array(
	'shopping-guide' => 'راهنمای انتخاب تجهیزات',
	'shipping'       => 'شیوه‌های ارسال',
	'returns'        => 'شرایط بازگشت کالا',
	'warranty'       => 'گارانتی و خدمات پس از فروش',
	'faq'            => 'پرسش‌های متداول',
);
$netelec_quick_links = array(
	'about'   => 'درباره ما',
	'privacy' => 'حریم خصوصی',
	'terms'   => 'قوانین و مقررات',
);
$netelec_account = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$netelec_shop    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
</main>

<footer class="footer">
	<div class="footer__grid-bg" aria-hidden="true"></div>
	<div class="container">
		<div class="footer__top">
			<div class="footer__brand">
				<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php if ( $netelec_logo_id ) : ?>
						<?php echo wp_get_attachment_image( $netelec_logo_id, 'full', false, array( 'class' => 'brand__logo', 'alt' => $netelec_brand ) ); ?>
					<?php else : ?>
						<span class="brand__mark" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none">
								<path d="M4 17V7l8 5 8-5v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<circle cx="12" cy="17" r="2" fill="currentColor" />
							</svg>
						</span>
						<span class="brand__text">
							<span class="brand__name"><?php echo esc_html( $netelec_brand ); ?></span>
							<span class="brand__tag">Network Infrastructure</span>
						</span>
					<?php endif; ?>
				</a>

				<p class="footer__about"><?php echo esc_html( netelec_opt( 'footer_about' ) ); ?></p>

				<div class="footer__contact">
					<?php if ( $netelec_phone ) : ?>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $netelec_phone ) ); ?>">
							<?php netelec_icon( 'phone' ); ?>
							<span dir="ltr"><?php echo esc_html( $netelec_phone ); ?></span>
						</a>
					<?php endif; ?>
					<?php if ( $netelec_mail ) : ?>
						<a href="mailto:<?php echo esc_attr( $netelec_mail ); ?>">
							<?php netelec_icon( 'mail' ); ?>
							<span dir="ltr"><?php echo esc_html( $netelec_mail ); ?></span>
						</a>
					<?php endif; ?>
					<?php if ( netelec_opt( 'footer_address' ) ) : ?>
						<span><?php netelec_icon( 'pin' ); ?><?php echo esc_html( netelec_opt( 'footer_address' ) ); ?></span>
					<?php endif; ?>
					<?php if ( netelec_opt( 'footer_hours' ) ) : ?>
						<span><?php netelec_icon( 'clock' ); ?><?php echo esc_html( netelec_opt( 'footer_hours' ) ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( $netelec_socials ) : ?>
					<div class="footer__social">
						<?php foreach ( $netelec_socials as $netelec_network => $netelec_url ) : ?>
							<a href="<?php echo esc_url( $netelec_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $netelec_network ); ?>">
								<?php netelec_icon( $netelec_network ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="footer__col">
				<h3>دپارتمان‌های فروشگاه</h3>
				<div class="footer__links">
					<?php foreach ( array_slice( $netelec_tree, 0, 6 ) as $netelec_footer_row ) : ?>
						<a href="<?php echo esc_url( get_term_link( $netelec_footer_row['term'] ) ); ?>">
							<?php echo esc_html( $netelec_footer_row['term']->name ); ?>
						</a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( $netelec_shop ); ?>">همه محصولات</a>
				</div>
			</div>

			<div class="footer__col">
				<h3>راهنمای خرید</h3>
				<div class="footer__links">
					<?php foreach ( $netelec_guide_links as $netelec_slug => $netelec_label ) : ?>
						<a href="<?php echo esc_url( netelec_page_url( $netelec_slug ) ); ?>"><?php echo esc_html( $netelec_label ); ?></a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">پیگیری سفارش</a>
				</div>
			</div>

			<div class="footer__col">
				<h3>دسترسی سریع</h3>
				<div class="footer__links">
					<?php foreach ( $netelec_quick_links as $netelec_slug => $netelec_label ) : ?>
						<a href="<?php echo esc_url( netelec_page_url( $netelec_slug ) ); ?>"><?php echo esc_html( $netelec_label ); ?></a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( netelec_blog_url() ); ?>">مقالات و راهنما</a>
					<a href="<?php echo esc_url( $netelec_account ); ?>">حساب کاربری</a>
					<a href="<?php echo esc_url( netelec_page_url( 'wishlist' ) ); ?>">علاقه‌مندی‌ها</a>
					<a href="<?php echo esc_url( netelec_page_url( 'compare' ) ); ?>">مقایسه محصولات</a>
				</div>
			</div>
		</div>

		<div class="footer__news">
			<div>
				<h3>خبرنامه فنی <?php echo esc_html( $netelec_brand ); ?></h3>
				<p>راهنماهای انتخاب تجهیزات، نکات نصب و اطلاع از محصولات جدید — بدون ایمیل تبلیغاتی انبوه.</p>
			</div>
			<form class="newsletter-form" data-newsletter>
				<label class="screen-reader-text" for="newsletter-email">ایمیل برای عضویت در خبرنامه</label>
				<input id="newsletter-email" type="email" name="email" required placeholder="ایمیل شما">
				<input type="hidden" name="name" value="خبرنامه">
				<input type="hidden" name="subject" value="عضویت در خبرنامه">
				<input type="hidden" name="message" value="درخواست عضویت در خبرنامه سایت">
				<input type="hidden" name="website" value="">
				<button class="btn btn--primary" type="submit">
					<?php netelec_icon( 'mail' ); ?>
					عضویت
				</button>
			</form>
			<p class="newsletter-form__note" data-newsletter-note hidden></p>
		</div>

		<div class="footer__bottom">
			<div class="footer__trust">
				<?php
				$netelec_badges = array_filter( array_map( 'trim', explode( "\n", (string) netelec_opt( 'footer_badges' ) ) ) );
				$netelec_badge_icons = array( 'truck', 'shield', 'toolbox', 'headset' );
				foreach ( array_slice( $netelec_badges, 0, 4 ) as $netelec_index => $netelec_badge ) :
					?>
					<span><?php netelec_icon( $netelec_badge_icons[ $netelec_index % 4 ] ); ?><?php echo esc_html( $netelec_badge ); ?></span>
				<?php endforeach; ?>
			</div>
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $netelec_brand ); ?> — <?php echo esc_html( netelec_opt( 'copyright' ) ); ?></span>
		</div>
	</div>
</footer>

<?php if ( netelec_opt( 'mobile_floating_buttons' ) ) : ?>
	<div class="floating-actions">
		<?php if ( netelec_opt( 'social_whatsapp' ) ) : ?>
			<a class="floating-btn floating-btn--whatsapp" href="<?php echo esc_url( netelec_opt( 'social_whatsapp' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="واتساپ">
				<?php netelec_icon( 'whatsapp' ); ?>
			</a>
		<?php endif; ?>
		<button class="floating-btn floating-btn--top" type="button" aria-label="بازگشت به بالا" hidden>
			<?php netelec_icon( 'arrow-up' ); ?>
		</button>
	</div>
<?php endif; ?>

<div class="nc-toast" role="status" aria-live="polite" hidden></div>

<div class="quick-view-modal" id="quick-view" hidden>
	<div class="quick-view-modal__dialog" role="dialog" aria-modal="true" aria-label="مشاهده سریع محصول">
		<button class="quick-view-modal__close" type="button" aria-label="بستن"><?php netelec_icon( 'close' ); ?></button>
		<div class="quick-view-modal__body"></div>
	</div>
</div>

<?php netelec_icon_sprite(); ?>
<?php wp_footer(); ?>
</body>
</html>
