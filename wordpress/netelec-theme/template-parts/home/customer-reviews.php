<?php
/** Homepage customer reviews. Only approved, real WooCommerce product reviews are shown. @package Netelec */
if ( ! class_exists( 'WooCommerce' ) ) { return; }
$netelec_reviews = get_comments( array(
    'status' => 'approve', 'type' => 'review', 'number' => 4,
    'post_type' => 'product', 'orderby' => 'comment_date_gmt', 'order' => 'DESC',
) );
?>
<section class="section section--customer-reviews">
    <div class="container">
        <div class="section-head"><div><span class="section-head__eyebrow">تجربه خریداران</span><h2 class="section-head__title">نظرات مشتریان</h2></div></div>
        <?php if ( $netelec_reviews ) : ?>
            <div class="customer-review-grid">
                <?php foreach ( $netelec_reviews as $netelec_review ) :
                    $netelec_rating = (int) get_comment_meta( $netelec_review->comment_ID, 'rating', true );
                    $netelec_product = wc_get_product( $netelec_review->comment_post_ID );
                ?>
                    <article class="customer-review-card">
                        <div class="customer-review-card__top">
                            <strong><?php echo esc_html( get_comment_author( $netelec_review ) ); ?></strong>
                            <?php if ( $netelec_rating ) : ?><span class="customer-review-card__rating" aria-label="امتیاز <?php echo esc_attr( $netelec_rating ); ?> از ۵"><?php echo esc_html( str_repeat( '★', min( 5, $netelec_rating ) ) ); ?></span><?php endif; ?>
                        </div>
                        <p><?php echo esc_html( wp_trim_words( $netelec_review->comment_content, 28, '…' ) ); ?></p>
                        <?php if ( $netelec_product ) : ?><a href="<?php echo esc_url( get_permalink( $netelec_product->get_id() ) ); ?>">محصول: <?php echo esc_html( $netelec_product->get_name() ); ?></a><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="customer-reviews-empty"><strong>اولین تجربهٔ خریدتان را با ما به اشتراک بگذارید.</strong><p>پس از ثبت و تأیید دیدگاه خریداران، نظرات واقعی در همین بخش نمایش داده می‌شود.</p></div>
        <?php endif; ?>
    </div>
</section>
