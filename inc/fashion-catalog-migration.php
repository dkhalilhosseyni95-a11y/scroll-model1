<?php
/**
 * One-time MOON fashion catalogue migration.
 * Creates the six approved parent categories and 24 product-type children,
 * reassigns matching products, adds factual colour/design attributes, and
 * removes obsolete product categories without deleting products or orders.
 */
defined( 'ABSPATH' ) || exit;

function moon_catalog_definition() {
    return array(
        'women' => array(
            'name' => 'پوشاک زنانه',
            'description' => 'مجموعه پوشاک زنانه شامل شومیز، مانتو، شلوار جین و پیراهن؛ برای مشاهده هر مدل، رنگ و ویژگی‌های ثبت‌شده همان محصول را بررسی کنید.',
            'image' => 'cat-women.jpg',
            'products' => array(
                'women-blouse' => array('name'=>'شومیز زنانه','color'=>'کرم','features'=>'آستین بلند، یقه کلاسیک، دکمه‌دار','image'=>'p-women-blouse-beige.jpg','aliases'=>array('moon-women-blouse-beige','moon-women-blouse','women-blouse')),
                'women-coat' => array('name'=>'مانتو زنانه','color'=>'مشکی','features'=>'طراحی ساده و شیک، جلو باز','image'=>'p-women-coat-black.jpg','aliases'=>array('moon-women-wool-coat','moon-women-coat','women-coat')),
                'women-jeans' => array('name'=>'شلوار جین زنانه','color'=>'آبی','features'=>'مدل راسته، طراحی مدرن','image'=>'','aliases'=>array('moon-women-jeans','women-jeans')),
                'women-dress' => array('name'=>'پیراهن زنانه','color'=>'سبز','features'=>'آستین بلند، طراحی مجلسی','image'=>'p-women-shirt-green.jpg','aliases'=>array('moon-women-green-shirt','moon-women-dress','women-dress','women-green-dress')),
            ),
        ),
        'men' => array(
            'name' => 'پوشاک مردانه',
            'description' => 'مجموعه پوشاک مردانه شامل تیشرت، پولوشرت، پیراهن و شلوار جین؛ مشخصات هر مدل بر اساس اطلاعات ثبت‌شده همان محصول ارائه می‌شود.',
            'image' => 'cat-men.jpg',
            'products' => array(
                'men-tshirt' => array('name'=>'تیشرت مردانه','color'=>'سفید','features'=>'یقه گرد، آستین کوتاه','image'=>'p-men-tshirt-white.jpg','aliases'=>array('moon-men-white-tshirt','moon-men-tshirt-white','men-tshirt-white','men-tshirt')),
                'men-polo' => array('name'=>'پولوشرت مردانه','color'=>'سرمه‌ای','features'=>'یقه دکمه‌دار، آستین کوتاه','image'=>'p-men-polo-navy.jpg','aliases'=>array('moon-men-polo-navy','men-polo')),
                'men-shirt' => array('name'=>'پیراهن مردانه','color'=>'آبی روشن','features'=>'آستین بلند، یقه کلاسیک','image'=>'p-men-shirt-blue.jpg','aliases'=>array('moon-men-blue-shirt','men-shirt-blue','men-shirt')),
                'men-jeans' => array('name'=>'شلوار جین مردانه','color'=>'آبی تیره','features'=>'مدل راسته','image'=>'p-men-jeans-blue.jpg','aliases'=>array('moon-men-blue-jeans','moon-men-jeans-blue','men-jeans')),
            ),
        ),
        'kids' => array(
            'name' => 'پوشاک بچگانه و نوجوان',
            'description' => 'مجموعه پوشاک بچگانه و نوجوان شامل ست، بلوز دخترانه، بلوز پسرانه و پیراهن دخترانه؛ برای انتخاب، توضیحات و تصاویر هر محصول را ببینید.',
            'image' => 'cat-kids.jpg',
            'products' => array(
                'kids-set' => array('name'=>'ست بچگانه','color'=>'آبی و سفید','features'=>'بلوز و شلوار هماهنگ','image'=>'p-kids-set-blue.jpg','aliases'=>array('moon-kids-set','kids-set')),
                'kids-girl-blouse' => array('name'=>'بلوز دخترانه','color'=>'صورتی','features'=>'آستین بلند، طرح ساده','image'=>'p-kids-girl-blouse-pink.jpg','aliases'=>array('moon-kids-girl-blouse','moon-kids-girl-blouse-pink','kids-girl-blouse')),
                'kids-boy-blouse' => array('name'=>'بلوز پسرانه','color'=>'سبز','features'=>'آستین بلند، طراحی اسپرت','image'=>'p-kids-boy-shirt-green.jpg','aliases'=>array('moon-kids-boy-shirt','moon-kids-boy-shirt-green','kids-boy-blouse','kids-boy-shirt')),
                'kids-girl-dress' => array('name'=>'پیراهن دخترانه','color'=>'صورتی روشن','features'=>'طراحی فانتزی و ظریف','image'=>'p-kids-girl-dress-pink.jpg','aliases'=>array('moon-kids-girl-dress-pink','kids-girl-dress')),
            ),
        ),
        'scarves' => array(
            'name' => 'شال و روسری',
            'description' => 'مجموعه شال و روسری شامل مدل‌های نخی، طرح‌دار، قواره ۱۴۰ و پلیسه؛ رنگ و طرح هر محصول در مشخصات آن درج شده است.',
            'image' => 'cat-scarves.jpg',
            'products' => array(
                'cotton-scarf' => array('name'=>'شال نخی','color'=>'کرم','features'=>'ساده و مینیمال','image'=>'p-scarf-cream.jpg','aliases'=>array('moon-scarf-cream','cotton-scarf')),
                'printed-scarf' => array('name'=>'شال طرح‌دار','color'=>'چندرنگ','features'=>'طرح هندسی ظریف','image'=>'p-scarf-printed.jpg','aliases'=>array('moon-scarf-printed','printed-scarf')),
                'square-140-scarf' => array('name'=>'روسری قواره ۱۴۰','color'=>'زرشکی','features'=>'طرح کلاسیک','image'=>'p-scarf-crimson.jpg','aliases'=>array('moon-scarf-crimson','square-140-scarf','scarf-140')),
                'pleated-scarf' => array('name'=>'روسری پلیسه','color'=>'طوسی','features'=>'پارچه پلیسه، ساده','image'=>'p-scarf-pleated-grey.jpg','aliases'=>array('moon-scarf-pleated','moon-scarf-pleated-grey','pleated-scarf')),
            ),
        ),
        'socks' => array(
            'name' => 'جوراب',
            'description' => 'مجموعه جوراب شامل مدل‌های ساق کوتاه، اسپرت، روزمره و بچگانه؛ رنگ و نوع طراحی در مشخصات هر محصول درج می‌شود.',
            'image' => 'cat-socks.jpg',
            'products' => array(
                'ankle-socks' => array('name'=>'جوراب ساق کوتاه','color'=>'سفید','features'=>'ساده و روزمره','image'=>'p-socks-white.jpg','aliases'=>array('moon-socks-white','ankle-socks','socks-white')),
                'sport-socks' => array('name'=>'جوراب اسپرت','color'=>'مشکی','features'=>'طراحی ورزشی','image'=>'p-socks-sport-black.jpg','aliases'=>array('moon-socks-sport','sport-socks')),
                'everyday-socks' => array('name'=>'جوراب روزمره','color'=>'طوسی','features'=>'ساده و کلاسیک','image'=>'p-socks-grey.jpg','aliases'=>array('moon-socks-grey','everyday-socks')),
                'kids-socks' => array('name'=>'جوراب بچگانه','color'=>'رنگارنگ','features'=>'طرح شاد کودکانه','image'=>'p-socks-kids-colorful.jpg','aliases'=>array('moon-socks-kids','moon-socks-kids-colorful','kids-socks')),
            ),
        ),
        'accessories' => array(
            'name' => 'اکسسوری و لوازم جانبی',
            'description' => 'مجموعه اکسسوری و لوازم جانبی شامل کیف دوشی، کیف پول، کیف پارچه‌ای و کمربند؛ جزئیات هر مدل در صفحه محصول قابل مشاهده است.',
            'image' => 'cat-accessories.jpg',
            'products' => array(
                'shoulder-bag' => array('name'=>'کیف دوشی','color'=>'مشکی','features'=>'طراحی مینیمال','image'=>'p-bag-black.jpg','aliases'=>array('moon-bag-shoulder','moon-bag-black','shoulder-bag')),
                'wallet' => array('name'=>'کیف پول','color'=>'قهوه‌ای','features'=>'طراحی کلاسیک','image'=>'p-wallet-brown.jpg','aliases'=>array('moon-wallet-brown','wallet-brown','wallet')),
                'fabric-bag' => array('name'=>'کیف پارچه‌ای','color'=>'کرم','features'=>'طراحی ساده و کاربردی','image'=>'p-bag-fabric-cream.jpg','aliases'=>array('moon-bag-fabric-cream','fabric-bag')),
                'belt' => array('name'=>'کمربند','color'=>'مشکی','features'=>'طراحی کلاسیک با سگک فلزی','image'=>'p-belt-black.jpg','aliases'=>array('moon-belt','moon-belt-black','belt-black','belt')),
            ),
        ),
    );
}

/** Import one bundled image into Media Library once. */
function moon_catalog_import_asset( $filename ) {
    if ( ! $filename ) { return 0; }
    $existing = get_posts( array(
        'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1,
        'meta_key' => '_moon_catalog_asset', 'meta_value' => sanitize_file_name( $filename ), 'fields' => 'ids',
    ) );
    if ( $existing ) { return (int) $existing[0]; }
    $path = get_template_directory() . '/assets/images/' . basename( $filename );
    if ( ! file_exists( $path ) || ! is_readable( $path ) ) { return 0; }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $bits = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
    if ( ! empty( $bits['error'] ) || empty( $bits['file'] ) ) { return 0; }
    $type = wp_check_filetype( $bits['file'] );
    $id = wp_insert_attachment( array(
        'post_mime_type' => $type['type'], 'post_title' => sanitize_text_field( pathinfo( $filename, PATHINFO_FILENAME ) ),
        'post_status' => 'inherit',
    ), $bits['file'] );
    if ( is_wp_error( $id ) || ! $id ) { return 0; }
    $metadata = wp_generate_attachment_metadata( $id, $bits['file'] );
    if ( $metadata ) { wp_update_attachment_metadata( $id, $metadata ); }
    update_post_meta( $id, '_moon_catalog_asset', sanitize_file_name( $filename ) );
    return (int) $id;
}

/** Match an existing product to a catalogue row using its real slug/title. */
function moon_catalog_match_product( $products, $row ) {
    $aliases = isset( $row['aliases'] ) ? $row['aliases'] : array();
    foreach ( $products as $product ) {
        $slug = (string) $product->get_slug();
        foreach ( $aliases as $alias ) {
            if ( $slug === $alias || false !== strpos( $slug, $alias ) ) { return $product; }
        }
    }
    return false;
}

/** Add factual local attributes without removing existing size/variation attributes. */
function moon_catalog_set_attributes( $product, $row ) {
    if ( ! class_exists( 'WC_Product_Attribute' ) ) { return; }
    $attributes = $product->get_attributes();
    if ( 'yes' === get_post_meta( $product->get_id(), '_moon_sample_product', true ) ) {
        $unverified_demo_fields = array( 'جنس پارچه', 'فرم لباس', 'فصل پیشنهادی', 'راهنمای نگهداری', 'سایزبندی' );
        $attributes = array_filter( $attributes, function( $attribute ) use ( $unverified_demo_fields ) {
            if ( ! ( $attribute instanceof WC_Product_Attribute ) ) { return true; }
            if ( ! $attribute->is_taxonomy() && in_array( $attribute->get_name(), $unverified_demo_fields, true ) ) { return false; }
            return true;
        } );
        delete_post_meta( $product->get_id(), '_moon_sample_specs' );
    }
    foreach ( array( 'رنگ', 'ویژگی طراحی' ) as $name ) {
        $attributes = array_filter( $attributes, function( $attribute ) use ( $name ) {
            return ! ( $attribute instanceof WC_Product_Attribute && $name === $attribute->get_name() );
        } );
    }
    foreach ( array( 'رنگ' => $row['color'], 'ویژگی طراحی' => $row['features'] ) as $name => $value ) {
        $attribute = new WC_Product_Attribute();
        $attribute->set_id( 0 );
        $attribute->set_name( $name );
        $attribute->set_options( array( $value ) );
        $attribute->set_position( count( $attributes ) );
        $attribute->set_visible( true );
        $attribute->set_variation( false );
        $attributes[] = $attribute;
    }
    $product->set_attributes( array_values( $attributes ) );
}

/** Run once in wp-admin after WooCommerce has registered product_cat. */
function moon_run_fashion_catalog_migration() {
    if ( ! is_admin() || ! current_user_can( 'manage_woocommerce' ) || ! class_exists( 'WooCommerce' ) || ! taxonomy_exists( 'product_cat' ) ) { return; }
    if ( '1' === get_option( 'moon_fashion_catalog_migration_v1' ) ) { return; }

    $catalog = moon_catalog_definition();
    $keep_ids = array();
    $leaf_ids = array();
    $products = wc_get_products( array( 'status' => array( 'publish', 'private', 'draft' ), 'limit' => -1, 'return' => 'objects' ) );
    $matched_ids = array();
    $parent_order = 0;

    foreach ( $catalog as $parent_slug => $group ) {
        $parent = get_term_by( 'slug', $parent_slug, 'product_cat' );
        if ( ! $parent ) {
            $created = wp_insert_term( $group['name'], 'product_cat', array( 'slug' => $parent_slug, 'description' => $group['description'] ) );
            if ( is_wp_error( $created ) ) { continue; }
            $parent_id = (int) $created['term_id'];
        } else { $parent_id = (int) $parent->term_id; }
        wp_update_term( $parent_id, 'product_cat', array( 'name' => $group['name'], 'description' => $group['description'], 'parent' => 0 ) );
        $keep_ids[] = $parent_id;
        global $wpdb;
        $wpdb->update( $wpdb->term_taxonomy, array( 'term_order' => $parent_order++ ), array( 'term_id' => $parent_id, 'taxonomy' => 'product_cat' ), array( '%d' ), array( '%d', '%s' ) );
        $child_order = 0;
        $cat_image = moon_catalog_import_asset( $group['image'] );
        if ( $cat_image && ! get_term_meta( $parent_id, 'thumbnail_id', true ) ) { update_term_meta( $parent_id, 'thumbnail_id', $cat_image ); }

        foreach ( $group['products'] as $child_slug => $row ) {
            $child = get_term_by( 'slug', $child_slug, 'product_cat' );
            $child_desc = sprintf( 'دسته %1$s در مجموعه %2$s. رنگ ثبت‌شده: %3$s. ویژگی‌های طراحی ثبت‌شده: %4$s.', $row['name'], $group['name'], $row['color'], $row['features'] );
            if ( ! $child ) {
                $created = wp_insert_term( $row['name'], 'product_cat', array( 'slug' => $child_slug, 'parent' => $parent_id, 'description' => $child_desc ) );
                if ( is_wp_error( $created ) ) { continue; }
                $child_id = (int) $created['term_id'];
            } else { $child_id = (int) $child->term_id; }
            wp_update_term( $child_id, 'product_cat', array( 'name' => $row['name'], 'description' => $child_desc, 'parent' => $parent_id ) );
            $keep_ids[] = $child_id;
            $leaf_ids[] = $child_id;
            $wpdb->update( $wpdb->term_taxonomy, array( 'term_order' => $child_order++ ), array( 'term_id' => $child_id, 'taxonomy' => 'product_cat' ), array( '%d' ), array( '%d', '%s' ) );

            $product = moon_catalog_match_product( $products, $row );
            if ( ! $product ) {
                $candidate = get_page_by_path( 'moon-' . $child_slug, OBJECT, 'product' );
                if ( $candidate ) { $product = wc_get_product( $candidate->ID ); }
            }
            $is_new_draft = false;
            if ( ! $product ) {
                // Missing catalogue entries are created privately as drafts. No
                // price, stock, material, size, or unverified data is invented.
                $product = new WC_Product_Simple();
                $product->set_name( $row['name'] );
                $product->set_slug( 'moon-' . $child_slug );
                $product->set_status( 'draft' );
                $product->set_catalog_visibility( 'hidden' );
                $is_new_draft = true;
            }
            if ( ! ( $product instanceof WC_Product ) ) { continue; }

            $product_id = $product->get_id();
            if ( $product_id ) { $matched_ids[] = $product_id; }
            $product->set_name( $row['name'] );
            $product->set_category_ids( array( $parent_id, $child_id ) );

            $short = sprintf( '%1$s با رنگ %2$s؛ %3$s.', $row['name'], $row['color'], $row['features'] );
            $long = '<p>' . esc_html( $short ) . '</p><p>رنگ و ویژگی‌های بالا بر اساس اطلاعات ثبت‌شده این محصول است. جنس، ابعاد و سایزبندی فقط در صورت درج مشخصات تأییدشده فروشگاه قابل اعلام خواهد بود.</p>';
            $product->set_short_description( $short );
            $product->set_description( $long );
            moon_catalog_set_attributes( $product, $row );

            if ( ! $product->get_image_id() && ! empty( $row['image'] ) ) {
                $image_id = moon_catalog_import_asset( $row['image'] );
                if ( $image_id ) { $product->set_image_id( $image_id ); }
            }
            $saved_id = $product->save();
            if ( $saved_id ) {
                $matched_ids[] = (int) $saved_id;
                if ( $is_new_draft ) { update_post_meta( $saved_id, '_moon_catalog_needs_verified_price', 'yes' ); }
            }
        }
    }

    // The old demo cream shirt is not one of the 24 approved products. Keep its
    // record safely as a draft rather than deleting customer data or media.
    $old_cream_shirt = get_page_by_path( 'moon-women-cream-shirt', OBJECT, 'product' );
    if ( $old_cream_shirt && 'yes' === get_post_meta( $old_cream_shirt->ID, '_moon_sample_product', true ) ) {
        wp_update_post( array( 'ID' => $old_cream_shirt->ID, 'post_status' => 'draft' ) );
    }

    // Unmatched products are retained and assigned to WooCommerce's default category.
    $default_id = (int) get_option( 'default_product_cat' );
    foreach ( $products as $product ) {
        if ( ! in_array( $product->get_id(), $matched_ids, true ) ) {
            wp_set_object_terms( $product->get_id(), $default_id ? array( $default_id ) : array(), 'product_cat', false );
        }
    }

    // Preserve a rollback snapshot of the old category structure before cleanup.
    $all_terms_before_cleanup = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
    if ( ! is_wp_error( $all_terms_before_cleanup ) && ! get_option( 'moon_product_categories_backup_v1' ) ) {
        $category_backup = array();
        foreach ( $all_terms_before_cleanup as $old_term ) {
            $category_backup[] = array(
                'term_id' => (int) $old_term->term_id,
                'name' => $old_term->name,
                'slug' => $old_term->slug,
                'parent' => (int) $old_term->parent,
                'description' => $old_term->description,
                'thumbnail_id' => (int) get_term_meta( $old_term->term_id, 'thumbnail_id', true ),
            );
        }
        update_option( 'moon_product_categories_backup_v1', $category_backup, false );
    }

    // Remove all legacy product categories only after products have been reassigned.
    $keep_ids[] = $default_id;
    $terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
    if ( ! is_wp_error( $terms ) ) {
        usort( $terms, function( $a, $b ) { return count( get_ancestors( $b->term_id, 'product_cat' ) ) - count( get_ancestors( $a->term_id, 'product_cat' ) ); } );
        foreach ( $terms as $term ) {
            if ( ! in_array( (int) $term->term_id, $keep_ids, true ) ) {
                wp_delete_term( (int) $term->term_id, 'product_cat' );
            }
        }
    }

    update_option( 'moon_megamenu', array( 'enabled' => 1, 'label' => 'دسته‌بندی محصولات', 'items' => array() ) );
    update_option( 'moon_fashion_catalog_migration_result', array( 'categories' => count( $keep_ids ) - ( $default_id ? 1 : 0 ), 'matched_products' => count( array_unique( $matched_ids ) ) ) );
    update_option( 'moon_fashion_catalog_migration_v1', '1' );
    flush_rewrite_rules();
}
add_action( 'admin_init', 'moon_run_fashion_catalog_migration', 45 );
