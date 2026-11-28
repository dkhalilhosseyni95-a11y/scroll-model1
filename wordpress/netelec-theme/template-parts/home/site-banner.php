<?php
/**
 * Homepage featured banner linking to the shop.
 *
 * @package Netelec
 */
$netelec_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>
<section class="section section--site-banner" aria-label="بنر معرفی تجهیزات شبکه">
    <div class="container">
        <a class="site-banner" href="<?php echo esc_url( $netelec_shop_url ); ?>" aria-label="مشاهده محصولات فروشگاه NETELEC">
            <img src="<?php echo esc_url( NETELEC_URI . '/assets/images/netelec-home-banner.webp' ); ?>" width="1983" height="793" alt="تجهیزات تخصصی شبکه و الکترونیک؛ مشاهده محصولات NETELEC" loading="lazy" decoding="async">
        </a>
    </div>
</section>
