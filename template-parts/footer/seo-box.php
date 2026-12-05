<?php
/** Single homepage SEO text box, rendered once below the footer. */
defined( 'ABSPATH' ) || exit;
if ( ! is_front_page() || ! class_exists( 'Moon_Settings' ) || ! Moon_Settings::get( 'home_seo_enabled', '1' ) ) { return; }
$title       = trim( (string) Moon_Settings::get( 'home_seo_title', '' ) );
$intro       = trim( (string) Moon_Settings::get( 'home_seo_intro', '' ) );
$guide       = trim( (string) Moon_Settings::get( 'home_seo_guide', '' ) );
$collections = trim( (string) Moon_Settings::get( 'home_seo_collections', '' ) );

// Keep the existing editable settings, but provide useful MOON copy on a fresh install.
$title = $title ? $title : 'راهنمای خرید پوشاک از فروشگاه مون';
$intro = $intro ? $intro : 'فروشگاه پوشاک مون مجموعه‌ای از پوشاک زنانه، پوشاک مردانه، لباس کودک و نوجوان، شال و روسری، جوراب و اکسسوری را گردآوری می‌کند تا بتوانید برای استایل روزمره و موقعیت‌های مختلف، انتخابی هماهنگ داشته باشید. در انتخاب هر محصول به جنس پارچه، دوخت، راحتی، رنگ و تناسب آن با فصل و سلیقه خود توجه کنید.';
$guide = $guide ? $guide : 'برای انتخاب سایز مناسب، جدول اندازه‌گیری و توضیحات هر محصول را بررسی کنید. بهتر است اندازه‌های بدن یا لباس مناسب خود را با اطلاعات درج‌شده مقایسه کنید؛ زیرا قالب و اندازه لباس‌ها ممکن است بین مدل‌ها متفاوت باشد. همچنین تصاویر محصول، توضیحات جنس و راهنمای نگهداری را پیش از ثبت سفارش بخوانید.';
$collections = $collections ? $collections : 'در بخش پوشاک زنانه و مردانه می‌توانید مدل‌های متنوع لباس را بررسی کنید؛ برای کودکان و نوجوانان، راحتی و آزادی حرکت اهمیت ویژه‌ای دارد. شال و روسری، جوراب و اکسسوری نیز برای تکمیل استایل و هماهنگ‌کردن رنگ‌ها در دسترس هستند. موجودی، رنگ‌بندی و سایزبندی هر کالا را در صفحه همان محصول مشاهده کنید.';
$parts = array_filter( array( $intro, $guide, $collections ) );

// Build internal links from the actual WooCommerce product categories.
// Missing categories are omitted rather than linking to guessed URLs.
$category_links = array();
if ( taxonomy_exists( 'product_cat' ) && function_exists( 'moon_shop_categories' ) ) {
    foreach ( moon_shop_categories() as $slug => $label ) {
        $term = get_term_by( 'slug', $slug, 'product_cat' );
        if ( $term && ! is_wp_error( $term ) ) {
            $term_url = get_term_link( $term, 'product_cat' );
            if ( ! is_wp_error( $term_url ) ) {
                $category_links[] = array(
                    'label' => $term->name ? $term->name : $label,
                    'url'   => $term_url,
                );
            }
        }
    }
}
?>
<section class="moon-home-seo" aria-label="توضیحات فروشگاه">
  <div class="moon-home-seo__inner">
    <span class="moon-eyebrow">MOON / GUIDE</span>
    <h2><?php echo esc_html( $title ? $title : 'راهنمای فروشگاه مون' ); ?></h2>
    <details class="moon-home-seo__details">
      <summary><span class="moon-home-seo__summary-title">آشنایی با فروشگاه و راهنمای انتخاب</span><span class="moon-home-seo__summary-action">نمایش توضیحات <span class="moon-home-seo__toggle" aria-hidden="true">+</span></span></summary>
      <div class="moon-home-seo__content-wrap"><div class="moon-home-seo__content">
        <?php foreach ( $parts as $part ) : ?><div><?php echo wp_kses_post( wpautop( esc_html( $part ) ) ); ?></div><?php endforeach; ?>
        <?php if ( ! empty( $category_links ) ) : ?>
          <nav class="moon-home-seo__links" aria-label="دسته‌بندی‌های فروشگاه مون">
            <strong>مشاهده دسته‌بندی‌های فروشگاه:</strong>
            <?php foreach ( $category_links as $category_link ) : ?>
              <a href="<?php echo esc_url( $category_link['url'] ); ?>"><?php echo esc_html( $category_link['label'] ); ?></a>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
      </div></div>
    </details>
  </div>
</section>
