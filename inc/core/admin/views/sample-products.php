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
    <h1 class="moon-admin__title"><span class="moon-admin__mark">MOON</span> کاتالوگ محصولات</h1>
    <?php Moon_Admin::notices(); ?>
    <div class="moon-sample-products__intro">
        <h2>واردکننده قدیمی غیرفعال است</h2>
        <p>واردکننده نمونه قدیمی غیرفعال است. پس از اجرای به‌روزرسانی قالب، دسته‌بندی‌های جدید ساخته می‌شوند و محصولات ناقص بدون قیمت یا مشخصات ساختگی به‌صورت پیش‌نویس نگه داشته می‌شوند. قیمت، موجودی، جنس و سایزبندی را فقط با اطلاعات واقعی فروشگاه تکمیل کنید.</p>
        <div class="moon-sample-products__stats">
            <div><strong><?php echo esc_html( number_format_i18n( $moon_published_products ) ); ?></strong><span>محصول منتشرشده فعلی</span></div>
            <div><strong>۶</strong><span>دسته‌بندی اصلی جدید</span></div>
            <div><strong><?php echo $moon_sample_timestamp ? esc_html( wp_date( 'Y/m/d H:i', $moon_sample_timestamp ) ) : '—'; ?></strong><span>آخرین اجرای این ابزار</span></div>
        </div>
    </div>
    <div class="moon-sample-products__notice moon-sample-products__notice--warning"><strong>توجه:</strong> هیچ قیمت، جنس، موجودی یا سایزی بدون تأیید فروشگاه ساخته نمی‌شود. محصولات ناقص تا زمان تکمیل اطلاعات در پیش‌نویس می‌مانند.</div>
    
    <?php if ( ! $moon_wc_ready ) : ?>
        <div class="notice notice-error inline"><p>برای افزودن محصولات، ابتدا افزونه ووکامرس را نصب و فعال کنید.</p></div>
    <?php endif; ?>
    <div class="moon-sample-products__actions">
        
        <a class="button button-hero" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>">مدیریت محصولات</a>
    </div>
</div>
