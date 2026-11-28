<?php
/**
 * Safe sample catalogue importer.
 *
 * @package Moon_Core
 */

defined( 'ABSPATH' ) || exit;
$moon_product_counts = wp_count_posts( 'product' );
$moon_published_products = $moon_product_counts && isset( $moon_product_counts->publish ) ? (int) $moon_product_counts->publish : 0;
$moon_sample_timestamp = (int) get_option( 'moon_sample_products_imported', 0 );
$moon_wc_ready = class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
?>
<div class="wrap moon-admin moon-sample-products" dir="rtl">
    <h1 class="moon-admin__title"><span class="moon-admin__mark">MOON</span> افزودن ۲۴ محصول نمونه</h1>
    <?php Moon_Admin::notices(); ?>
    <div class="moon-sample-products__intro">
        <h2>کاتالوگ آماده فروشگاه</h2>
        <p>۲۴ محصول پوشاک با عنوان، توضیحات، قیمت نمونه، دسته‌بندی، کد کالا، موجودی، رنگ، جنس پارچه، فرم لباس، فصل پیشنهادی، راهنمای نگهداری و سایزبندی وارد می‌شود. محصولات دارای سایز، متغیر هستند و گزینه‌های S تا XL دارند.</p>
        <div class="moon-sample-products__stats">
            <div><strong><?php echo esc_html( number_format_i18n( $moon_published_products ) ); ?></strong><span>محصول منتشرشده فعلی</span></div>
            <div><strong>۲۴</strong><span>محصول نمونه آماده</span></div>
            <div><strong><?php echo $moon_sample_timestamp ? esc_html( wp_date( 'Y/m/d H:i', $moon_sample_timestamp ) ) : '—'; ?></strong><span>آخرین اجرای این ابزار</span></div>
        </div>
    </div>
    <div class="moon-sample-products__notice"><strong>مهم:</strong> این ابزار فقط محصولات نمونه را اضافه می‌کند. محصولات موجود، سفارش‌ها، کاربران، نوشته‌ها و تنظیمات فروشگاه حذف یا جایگزین نمی‌شوند. اگر شناسهٔ یک محصول از قبل وجود داشته باشد، آن مورد رد می‌شود.</div>
    <div class="moon-sample-products__notice moon-sample-products__notice--warning"><strong>قبل از فروش واقعی:</strong> قیمت‌ها، ترکیب پارچه، موجودی و مشخصات این کاتالوگ نمونه هستند؛ لطفاً اطلاعات واقعی کالاها و تصاویر اختصاصی را جایگزین کنید. تصاویر فعلی از فایل‌های تصویری همراه قالب استفاده می‌کنند.</div>
    <?php if ( ! $moon_wc_ready ) : ?>
        <div class="notice notice-error inline"><p>برای افزودن محصولات، ابتدا افزونه ووکامرس را نصب و فعال کنید.</p></div>
    <?php endif; ?>
    <div class="moon-sample-products__actions">
        <button type="button" class="button button-primary button-hero" id="moon-sample-products-start" <?php disabled( ! $moon_wc_ready ); ?>>افزودن محصولات نمونه</button>
        <a class="button button-hero" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>">مدیریت محصولات</a>
    </div>
    <div id="moon-sample-products-progress" class="moon-sample-products__progress" hidden aria-live="polite">
        <div class="moon-sample-products__bar"><span id="moon-sample-products-bar"></span></div>
        <p id="moon-sample-products-status">آماده‌سازی…</p>
        <div class="moon-sample-products__counts"><span>افزوده‌شده: <strong id="moon-sample-products-created">۰</strong></span><span>تکراری و ردشده: <strong id="moon-sample-products-skipped">۰</strong></span><span>خطا: <strong id="moon-sample-products-failed">۰</strong></span></div>
    </div>
    <p class="moon-sample-products__footnote">قیمت‌ها با واحد عددی تومان در محصول ثبت می‌شوند و نمایش واحد پول از تنظیمات فعلی ووکامرس پیروی می‌کند.</p>
</div>
