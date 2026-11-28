<?php
/**
 * Site header — storefront design system.
 *
 * The markup mirrors the React storefront (web/src/components/layout) so the
 * WordPress theme and the SPA share one visual language. The classes used here
 * are defined in assets/css/theme-2026.css; assets/css/compat.css bridges the
 * few places where WordPress needs extra states (drawer, live search, badges).
 *
 * @package Netelec
 */

$netelec_brand      = netelec_opt( 'brand_name' );
$netelec_logo_id    = (int) netelec_opt( 'logo_id' );
$netelec_cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$netelec_account    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$netelec_shop_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$netelec_sale_url   = add_query_arg( 'on_sale', '1', $netelec_shop_url );
$netelec_tree       = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();
$netelec_departments = array_slice( $netelec_tree, 0, 6 );
$netelec_is_user    = is_user_logged_in();
$netelec_user       = $netelec_is_user ? wp_get_current_user() : null;
$netelec_wishlist   = netelec_opt( 'wishlist_enabled' ) ? (int) netelec_wishlist_count() : 0;
$netelec_compare    = netelec_opt( 'compare_enabled' ) ? (int) netelec_compare_count() : 0;
?>
<?php
// NETELEC is a Persian, right-to-left storefront. WordPress only emits
// dir="rtl" when the locale's language pack is installed, so the theme states
// the direction itself instead of rendering mirrored on a bare install.
?>
<!doctype html>
<html <?php language_attributes(); ?><?php echo is_rtl() ? '' : ' dir="rtl"'; ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">رفتن به محتوای اصلی</a>

<?php if ( netelec_opt( 'show_topbar' ) ) : ?>
	<div class="topbar<?php echo netelec_opt( 'mobile_hide_topbar' ) ? ' topbar--hide-mobile' : ''; ?>">
		<div class="container topbar__inner">
			<p class="topbar__note">
				<?php netelec_icon( 'truck' ); ?>
				<?php echo esc_html( netelec_opt( 'topbar_text' ) ); ?>
			</p>
			<div class="topbar__links">
				<a href="<?php echo esc_url( netelec_page_url( 'about' ) ); ?>">درباره ما</a>
				<a href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">تماس با ما</a>
				<a href="<?php echo esc_url( $netelec_account ); ?>">پیگیری سفارش</a>
				<?php if ( netelec_opt( 'phone' ) ) : ?>
					<a class="topbar__phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', netelec_opt( 'phone' ) ) ); ?>">
						<?php netelec_icon( 'phone' ); ?>
						<?php echo esc_html( netelec_opt( 'phone' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<header class="header" id="site-header">
	<div class="container header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $netelec_brand . '، صفحه اصلی' ); ?>">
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

		<?php if ( netelec_opt( 'show_search' ) ) : ?>
			<div class="searchbox" data-live-search>
				<form class="searchbox__field" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php netelec_icon( 'search' ); ?>
					<label class="screen-reader-text" for="header-search-input">جستجوی محصولات</label>
					<input
						class="searchbox__input"
						id="header-search-input"
						type="search"
						name="s"
						value="<?php echo get_search_query(); ?>"
						placeholder="جستجوی محصول، برند یا کد کالا…"
						autocomplete="off"
						aria-expanded="false"
						aria-controls="live-search-results"
					>
					<input type="hidden" name="post_type" value="product">
					<button class="searchbox__submit" type="submit">جستجو</button>
				</form>
				<div class="live-search searchbox__panel" id="live-search-results" role="listbox" aria-label="نتایج جستجو" hidden></div>
			</div>
		<?php endif; ?>

		<div class="actions">
			<?php if ( netelec_opt( 'show_account' ) ) : ?>
				<a class="actions__item" href="<?php echo esc_url( $netelec_account ); ?>">
					<?php netelec_icon( 'user' ); ?>
					<span class="actions__label">
						<span><?php echo $netelec_is_user ? 'خوش آمدید' : 'حساب کاربری'; ?></span>
						<span><?php echo $netelec_is_user ? esc_html( $netelec_user->display_name ) : 'ورود / ثبت‌نام'; ?></span>
					</span>
				</a>
			<?php endif; ?>

			<?php if ( netelec_opt( 'show_wishlist' ) && netelec_opt( 'wishlist_enabled' ) ) : ?>
				<a class="actions__icon" href="<?php echo esc_url( netelec_page_url( 'wishlist' ) ); ?>" aria-label="علاقه‌مندی‌ها">
					<?php netelec_icon( 'heart' ); ?>
					<span class="actions__count" data-wishlist-count><?php echo esc_html( number_format_i18n( $netelec_wishlist ) ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( netelec_opt( 'compare_enabled' ) ) : ?>
				<a class="actions__icon" href="<?php echo esc_url( netelec_page_url( 'compare' ) ); ?>" aria-label="مقایسه محصولات">
					<?php netelec_icon( 'compare' ); ?>
					<span class="actions__count actions__count--muted" data-compare-count><?php echo esc_html( number_format_i18n( $netelec_compare ) ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( netelec_opt( 'show_cart' ) ) : ?>
				<a class="actions__icon" href="<?php echo esc_url( $netelec_cart_url ); ?>" aria-label="سبد خرید">
					<?php netelec_icon( 'cart' ); ?>
					<span class="actions__count cart-count"><?php echo esc_html( number_format_i18n( netelec_cart_count() ) ); ?></span>
				</a>
			<?php endif; ?>

			<button class="icon-btn header__burger nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" aria-label="باز کردن منو">
				<?php netelec_icon( 'menu' ); ?>
			</button>
		</div>
	</div>

	<?php if ( netelec_opt( 'show_search' ) ) : ?>
		<div class="mobile-search-bar">
			<div class="container">
				<form class="searchbox__field" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php netelec_icon( 'search' ); ?>
					<label class="screen-reader-text" for="mobile-search-input">جستجوی محصولات</label>
					<input class="searchbox__input" id="mobile-search-input" type="search" name="s" placeholder="جستجوی محصول…" value="<?php echo get_search_query(); ?>">
					<input type="hidden" name="post_type" value="product">
				</form>
			</div>
		</div>
	<?php endif; ?>

	<nav class="nav" aria-label="منوی اصلی">
		<div class="container nav__inner">
			<button class="nav__departments" type="button" aria-expanded="false" aria-controls="mega-menu">
				<?php netelec_icon( 'grid' ); ?>
				دسته‌بندی دپارتمان‌ها
			</button>

			<ul class="nav__links">
				<li><a class="nav__link" href="<?php echo esc_url( $netelec_shop_url ); ?>">فروشگاه</a></li>
				<?php foreach ( array_slice( $netelec_departments, 0, 4 ) as $netelec_nav_row ) : ?>
					<li>
						<a class="nav__link" href="<?php echo esc_url( get_term_link( $netelec_nav_row['term'] ) ); ?>">
							<?php echo esc_html( $netelec_nav_row['term']->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
				<li><a class="nav__link nav__link--sale" href="<?php echo esc_url( $netelec_sale_url ); ?>">تخفیف‌دار</a></li>
				<li><a class="nav__link" href="<?php echo esc_url( netelec_blog_url() ); ?>">وبلاگ</a></li>
				<li><a class="nav__link" href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">تماس با ما</a></li>
			</ul>

			<div class="nav__spacer"></div>

			<a class="nav__cta" href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">
				<?php netelec_icon( 'phone' ); ?>
				مشاوره تخصصی خرید
			</a>
		</div>

		<div class="mega" id="mega-menu" hidden>
			<div class="container mega__inner">
				<?php foreach ( $netelec_departments as $netelec_mega_row ) : ?>
					<?php $netelec_mega_term = $netelec_mega_row['term']; ?>
					<div>
						<a class="mega__col-title" href="<?php echo esc_url( get_term_link( $netelec_mega_term ) ); ?>">
							<?php netelec_icon( netelec_category_icon( $netelec_mega_term->slug ), 'nc-icon--sm' ); ?>
							<?php echo esc_html( $netelec_mega_term->name ); ?>
							<?php netelec_icon( 'chevron', 'nc-icon--sm mega__col-chevron' ); ?>
						</a>
						<div class="mega__children">
							<?php if ( ! empty( $netelec_mega_row['children'] ) ) : ?>
								<?php foreach ( $netelec_mega_row['children'] as $netelec_mega_child ) : ?>
									<?php $netelec_mega_thumb = (int) get_term_meta( $netelec_mega_child->term_id, 'thumbnail_id', true ); ?>
									<a class="mega__child" href="<?php echo esc_url( get_term_link( $netelec_mega_child ) ); ?>">
										<?php if ( $netelec_mega_thumb ) : ?>
											<?php echo wp_get_attachment_image( $netelec_mega_thumb, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php endif; ?>
										<span><?php echo esc_html( $netelec_mega_child->name ); ?></span>
										<span class="mono mega__child-count"><?php echo esc_html( number_format_i18n( $netelec_mega_child->count ) ); ?></span>
									</a>
								<?php endforeach; ?>
							<?php else : ?>
								<a class="mega__child" href="<?php echo esc_url( get_term_link( $netelec_mega_term ) ); ?>">
									<span>مشاهده همه محصولات</span>
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="mega__rail">
					<h3>مشاوره فنی قبل از خرید</h3>
					<p>
						انتخاب تجهیزات شبکه به تعداد کاربران، پهنای باند و زیرساخت موجود بستگی دارد. کارشناسان
						نت‌الک در انتخاب مدل درست کنار شما هستند.
					</p>
					<div class="mega__rail-list">
						<a href="<?php echo esc_url( $netelec_shop_url ); ?>">
							<span>فهرست کامل محصولات</span>
							<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
						</a>
						<a href="<?php echo esc_url( $netelec_sale_url ); ?>">
							<span>تخفیف‌دارهای فعال</span>
							<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
						</a>
						<a href="<?php echo esc_url( netelec_blog_url() ); ?>">
							<span>راهنمای انتخاب تجهیزات</span>
							<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
						</a>
					</div>
					<a class="btn btn--light btn--sm" href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">دریافت مشاوره</a>
				</div>
			</div>
		</div>
	</nav>
</header>

<div class="mobile-drawer" id="mobile-drawer" role="dialog" aria-modal="true" aria-label="منوی سایت">
	<div class="mobile-drawer__scrim mobile-drawer__close"></div>
	<div class="mobile-drawer__panel">
		<div class="mobile-drawer__head">
			<strong>منوی <?php echo esc_html( $netelec_brand ); ?></strong>
			<button type="button" class="icon-btn mobile-drawer__close" aria-label="بستن منو">
				<?php netelec_icon( 'close' ); ?>
			</button>
		</div>
		<div class="mobile-drawer__body">
			<nav aria-label="دسته‌بندی محصولات">
				<?php foreach ( $netelec_tree as $netelec_drawer_row ) : ?>
					<?php $netelec_drawer_term = $netelec_drawer_row['term']; ?>
					<div>
						<button type="button" class="mnav__toggle" aria-expanded="false" aria-controls="mnav-<?php echo esc_attr( $netelec_drawer_term->slug ); ?>">
							<span><?php echo esc_html( $netelec_drawer_term->name ); ?></span>
							<?php netelec_icon( 'chevron', 'nc-icon--sm mnav__chevron' ); ?>
						</button>
						<div class="mnav__children" id="mnav-<?php echo esc_attr( $netelec_drawer_term->slug ); ?>" hidden>
							<a class="mnav__child" href="<?php echo esc_url( get_term_link( $netelec_drawer_term ) ); ?>">
								همه محصولات <?php echo esc_html( $netelec_drawer_term->name ); ?>
								<span class="mono"><?php echo esc_html( number_format_i18n( $netelec_drawer_term->count ) ); ?></span>
							</a>
							<?php foreach ( $netelec_drawer_row['children'] as $netelec_drawer_child ) : ?>
								<?php $netelec_drawer_thumb = (int) get_term_meta( $netelec_drawer_child->term_id, 'thumbnail_id', true ); ?>
								<a class="mnav__child" href="<?php echo esc_url( get_term_link( $netelec_drawer_child ) ); ?>">
									<?php if ( $netelec_drawer_thumb ) : ?>
										<?php echo wp_get_attachment_image( $netelec_drawer_thumb, 'woocommerce_thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php endif; ?>
									<?php echo esc_html( $netelec_drawer_child->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</nav>

			<div class="mnav__section">
				<a class="mnav__link" href="<?php echo esc_url( $netelec_shop_url ); ?>">فروشگاه</a>
				<a class="mnav__link" href="<?php echo esc_url( $netelec_sale_url ); ?>">محصولات تخفیف‌دار</a>
				<a class="mnav__link" href="<?php echo esc_url( netelec_blog_url() ); ?>">مقالات و راهنما</a>
				<a class="mnav__link" href="<?php echo esc_url( netelec_page_url( 'contact' ) ); ?>">تماس با ما</a>
			</div>

			<div class="mnav__section">
				<a class="mnav__link" href="<?php echo esc_url( netelec_page_url( 'wishlist' ) ); ?>">علاقه‌مندی‌ها</a>
				<a class="mnav__link" href="<?php echo esc_url( netelec_page_url( 'compare' ) ); ?>">مقایسه محصولات</a>
				<a class="mnav__link" href="<?php echo esc_url( $netelec_account ); ?>">
					<?php echo $netelec_is_user ? 'حساب کاربری' : 'ورود / ثبت‌نام'; ?>
				</a>
			</div>
		</div>
	</div>
</div>

<div class="nc-overlay" hidden></div>

<main id="main" class="site-main">
