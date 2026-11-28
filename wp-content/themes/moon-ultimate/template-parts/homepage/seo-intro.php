<?php
/**
 * Crawlable, expandable homepage editorial SEO content.
 *
 * @package Moon_Theme
 */
defined( 'ABSPATH' ) || exit;

if ( ! (bool) moon_opt( 'home_seo_enabled', 1 ) ) {
	return;
}
$store_name = moon_brand_text();
$seo_title = moon_opt( 'home_seo_title', sprintf( __( 'دنیای پوشاک و استایل در %s', 'moon-theme' ), $store_name ) );
$seo_intro = moon_opt( 'home_seo_intro', sprintf( __( '%s فضایی برای کشف پوشاک و انتخاب‌هایی هماهنگ با سبک شخصی شماست. در فروشگاه مون می‌توانید محصولات موجود را بررسی کنید، دسته‌بندی‌ها را کنار هم ببینید و با مطالعه اطلاعات هر کالا، انتخابی متناسب با نیاز و سلیقه خود داشته باشید.', 'moon-theme' ), $store_name ) );
$seo_guide = moon_opt( 'home_seo_guide', 'پیش از ثبت سفارش، توضیحات محصول، تصاویر، اندازه‌ها و ویژگی‌های درج‌شده را با دقت بررسی کنید. اگر درباره انتخاب سایز، وضعیت سفارش یا خدمات فروشگاه پرسشی دارید، از راه‌های ارتباطی درج‌شده در سایت کمک بگیرید. اطلاعات هر محصول و شرایط خدمات، مبنای تصمیم‌گیری شما خواهد بود.' );
$seo_collections = moon_opt( 'home_seo_collections', 'دسته‌بندی‌های فروشگاه به شما کمک می‌کنند محصولات مرتبط را راحت‌تر پیدا کنید. موجودی، قیمت و مشخصات کالاها بر اساس اطلاعات واقعی ثبت‌شده در سایت نمایش داده می‌شود و با به‌روزرسانی فروشگاه تغییر می‌کند.' );
$links = array(
	array( 'title' => 'فروشگاه', 'url' => moon_shop_url() ),
);
$terms = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => true,
	'number'     => 5,
	'orderby'    => 'count',
	'order'      => 'DESC',
) );
if ( ! is_wp_error( $terms ) && $terms ) {
	foreach ( $terms as $term ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			$links[] = array( 'title' => $term->name, 'url' => $url );
		}
	}
}
$shop_url = moon_shop_url();
if ( $shop_url ) {
	$links[] = array( 'title' => 'محصولات جدید', 'url' => add_query_arg( 'orderby', 'date', $shop_url ) );
}
$posts_page = (int) get_option( 'page_for_posts' );
if ( $posts_page ) {
	$links[] = array( 'title' => 'مقالات', 'url' => get_permalink( $posts_page ) );
} else {
	$first_category = get_categories( array( 'hide_empty' => true, 'number' => 1 ) );
	if ( $first_category ) {
		$links[] = array( 'title' => 'مقالات', 'url' => get_category_link( $first_category[0]->term_id ) );
	}
}
foreach ( array( 'about' => 'درباره ما', 'contact' => 'تماس با ما', 'shipping' => 'راهنمای ارسال', 'faq' => 'پرسش‌های متداول' ) as $slug => $label ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		$links[] = array( 'title' => $label, 'url' => get_permalink( $page ) );
	}
}
?>
<section class="moon-home-seo" aria-labelledby="moon-home-seo-title">
	<div class="moon-home-seo__inner">
		<details class="moon-home-seo__details">
			<summary aria-controls="moon-home-seo-content" aria-expanded="false">
				<span class="moon-home-seo__summary-title"><?php esc_html_e( 'بیشتر درباره فروشگاه مون', 'moon-theme' ); ?></span>
				<span class="moon-home-seo__summary-action"><span data-moon-seo-label><?php esc_html_e( 'نمایش بیشتر', 'moon-theme' ); ?></span><span class="moon-home-seo__toggle" aria-hidden="true">＋</span></span>
			</summary>
			<div id="moon-home-seo-content" class="moon-home-seo__content-wrap">
				<span class="moon-eyebrow">THE MOON EDIT</span>
				<h2 id="moon-home-seo-title"><?php echo esc_html( $seo_title ); ?></h2>
				<div class="moon-home-seo__content">
					<p><?php echo esc_html( $seo_intro ); ?></p>
					<h3><?php esc_html_e( 'راهنمای انتخاب و خرید آگاهانه', 'moon-theme' ); ?></h3>
					<p><?php echo esc_html( $seo_guide ); ?></p>
					<h3><?php esc_html_e( 'کالکشن‌ها و تازه‌های مون', 'moon-theme' ); ?></h3>
					<p><?php echo esc_html( $seo_collections ); ?></p>
					<nav class="moon-home-seo__links" aria-label="<?php esc_attr_e( 'پیوندهای مفید فروشگاه', 'moon-theme' ); ?>">
						<strong><?php esc_html_e( 'دسترسی سریع', 'moon-theme' ); ?></strong>
						<?php foreach ( $links as $link ) : ?>
							<a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['title'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
			</div>
		</details>
	</div>
</section>
