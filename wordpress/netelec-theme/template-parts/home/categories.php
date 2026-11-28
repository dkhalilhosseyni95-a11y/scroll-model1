<?php
/** Home category cards: automatic live WooCommerce category tree. @package Netelec */
if ( ! taxonomy_exists( 'product_cat' ) || ! function_exists( 'netelec_mega_menu_tree' ) ) { return; }
$netelec_categories = netelec_mega_menu_tree();
if ( ! $netelec_categories ) { return; }
?>
<section class="section section--categories">
    <div class="container">
        <?php netelec_section_head( 'خرید بر اساس دسته‌بندی', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>
        <ul class="category-grid category-grid--six">
            <?php foreach ( $netelec_categories as $netelec_item ) : $netelec_term = $netelec_item['term']; ?>
                <li class="category-card">
                    <a class="category-card__link" href="<?php echo esc_url( get_term_link( $netelec_term ) ); ?>">
                        <span class="category-card__media">
                            <?php $netelec_cat_thumb = (int) get_term_meta( $netelec_term->term_id, 'thumbnail_id', true ); ?>
                            <?php if ( $netelec_cat_thumb ) : ?>
                                <?php echo wp_get_attachment_image( $netelec_cat_thumb, 'woocommerce_thumbnail', false, array( 'alt' => $netelec_term->name, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php else : ?>
                                <?php netelec_icon( netelec_category_icon( $netelec_term->slug ) ); ?>
                            <?php endif; ?>
                        </span>
                        <span class="category-card__body"><strong><?php echo esc_html( $netelec_term->name ); ?></strong></span>
                        <span class="category-card__arrow"><?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?></span>
                    </a>
                    <?php if ( $netelec_term->description ) : ?>
                        <p class="category-card__description"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $netelec_term->description ), 18, '…' ) ); ?></p>
                    <?php endif; ?>
                    <div class="category-card__children">
                        <?php foreach ( $netelec_item['children'] as $netelec_child ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $netelec_child ) ); ?>"><?php echo esc_html( $netelec_child->name ); ?></a>
                        <?php endforeach; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
