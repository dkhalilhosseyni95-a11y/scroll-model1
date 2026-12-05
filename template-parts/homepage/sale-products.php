<?php
/**
 * Homepage sale carousel. Only WooCommerce products with active sale prices.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! moon_is_woo() ) {
    return;
}

$moon_args       = isset( $args ) && is_array( $args ) ? $args : array();
$moon_limit      = isset( $moon_args['limit'] ) ? max( 2, min( 24, absint( $moon_args['limit'] ) ) ) : (int) moon_opt( 'products_limit', 8 );
$moon_sale_items = moon_woo_carousel_products( 'sale', $moon_limit );

if ( empty( $moon_sale_items ) ) {
    return;
}

$moon_title   = ! empty( $moon_args['title'] ) ? $moon_args['title'] : __( 'تخفیف‌خورده‌ها', 'moon-theme' );
$moon_title_id = ! empty( $moon_args['id'] ) ? sanitize_html_class( $moon_args['id'] ) : 'moon-sale-products-title';
$moon_eyebrow = ! empty( $moon_args['eyebrow'] ) ? $moon_args['eyebrow'] : 'SPECIAL PRICES';
?>
<div class="moon-products moon-products--sale" aria-labelledby="<?php echo esc_attr( $moon_title_id ); ?>">
    <div class="moon-products__head">
        <div class="moon-section-title">
            <p class="moon-eyebrow" dir="ltr"><?php echo esc_html( $moon_eyebrow ); ?></p>
            <h2 id="<?php echo esc_attr( $moon_title_id ); ?>"><?php echo esc_html( $moon_title ); ?></h2>
        </div>
        <div class="moon-products__arrows" aria-label="<?php esc_attr_e( 'پیمایش محصولات تخفیف‌دار', 'moon-theme' ); ?>">
            <button type="button" class="moon-products__arrow" data-moon-carousel-prev aria-label="<?php esc_attr_e( 'محصولات قبلی', 'moon-theme' ); ?>">
                <?php moon_the_icon( 'chevron-right', 18 ); ?>
            </button>
            <button type="button" class="moon-products__arrow" data-moon-carousel-next aria-label="<?php esc_attr_e( 'محصولات بعدی', 'moon-theme' ); ?>">
                <?php moon_the_icon( 'chevron-left', 18 ); ?>
            </button>
        </div>
    </div>
    <div class="moon-products__track moon-noscroll" data-moon-carousel>
        <?php foreach ( $moon_sale_items as $moon_sale_item ) : ?>
            <div class="moon-products__item">
                <?php
                get_template_part(
                    'template-parts/product/card',
                    null,
                    array_merge(
                        $moon_sale_item,
                        array(
                            'contain' => empty( $moon_sale_item['cover'] ),
                            'add_id'  => isset( $moon_sale_item['add_id'] ) ? (int) $moon_sale_item['add_id'] : 0,
                            'desc'    => ! empty( $moon_sale_item['excerpt'] ) ? $moon_sale_item['excerpt'] : '',
                        )
                    )
                );
                ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
