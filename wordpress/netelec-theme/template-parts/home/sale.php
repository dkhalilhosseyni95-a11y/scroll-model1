<?php
/**
 * On-sale products.
 *
 * @package Netelec
 */

if ( ! function_exists( 'netelec_render_products_section' ) || ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
	return;
}

$netelec_on_sale = wc_get_product_ids_on_sale();
if ( ! $netelec_on_sale ) {
    ?>
    <section class="section section--sale-fallback">
        <div class="container">
            <?php netelec_section_head( 'پیشنهادهای ویژه و قیمت روز', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '' ); ?>
            <div class="netelec-sale-callout">
                <span class="netelec-sale-callout__eyebrow">ویژه خریدهای شبکه‌ای</span>
                <div class="netelec-sale-callout__copy">
                    <h3>برای انتخاب تجهیزات و دریافت قیمت به‌روز، با ما در ارتباط باشید.</h3>
                    <p>قیمت و موجودی محصولات پس از استعلام اعلام می‌شود. شرایط سفارش‌های پروژه‌ای و تعداد بالا نیز با کارشناسان فروش بررسی خواهد شد.</p>
                </div>
                <a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'netelec_quote_contact_url' ) ? netelec_quote_contact_url() : home_url( '/contact/' ) ); ?>">استعلام و مشاوره خرید</a>
            </div>
        </div>
    </section>
    <?php
    return;
}

netelec_render_products_section(
	netelec_opt( 'sale_title' ),
	array(
		'posts_per_page' => (int) netelec_opt( 'sale_count' ),
		'post__in'       => $netelec_on_sale,
		'orderby'        => 'date',
	),
	function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : ''
);
