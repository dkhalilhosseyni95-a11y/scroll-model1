<?php
/**
 * Plugin Name: NETELEC Shop Importer
 * Plugin URI: https://netelec.example/
 * Description: Imports the six-department NETELEC WooCommerce catalog, twelve subcategories, product attributes, product illustrations, homepage settings and SEO navigation.
 * Version: 1.3.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: NETELEC
 * Text Domain: netelec-shop-importer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class NETELEC_Shop_Importer {
    const VERSION = '1.3.0';
    const ACTION  = 'netelec_run_shop_import';

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'admin_menu' ) );
        add_action( 'admin_post_' . self::ACTION, array( $this, 'handle_import' ) );
        add_filter( 'woocommerce_get_price_html', array( $this, 'quote_price_html' ), 20, 2 );
        add_filter( 'woocommerce_get_stock_html', array( $this, 'quote_stock_html' ), 20, 2 );
        add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'quote_loop_button' ), 20, 3 );
    }

    public function admin_menu() {
        add_management_page(
            'ایمپورت فروشگاه نت‌الک',
            'ایمپورت نت‌الک',
            'manage_woocommerce',
            'netelec-shop-importer',
            array( $this, 'render_page' )
        );
    }

    public function render_page() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            return;
        }
        $report = get_transient( 'netelec_shop_import_report_' . get_current_user_id() );
        if ( $report ) {
            delete_transient( 'netelec_shop_import_report_' . get_current_user_id() );
        }
        ?>
        <div class="wrap" dir="rtl">
            <h1>راه‌اندازی فروشگاه NETELEC</h1>
            <p>این ابزار کل فروشگاه را با یک کلیک آماده می‌کند: ۶ دسته اصلی، ۱۲ زیردسته و ۲۴ محصول منتخب را با توضیحات، ویژگی‌های فنی و تصاویر بهینه‌شده در ووکامرس و کتابخانه رسانه ثبت می‌کند، صفحات سایت (درباره ما، تماس، مقایسه، علاقه‌مندی‌ها، قوانین، حریم خصوصی، وبلاگ) و منوهای سربرگ و فوتر را می‌سازد، مقاله‌های راهنمای خرید را منتشر می‌کند و تنظیمات فروشگاه (واحد پول، کشور، مالیات، ارسال، پرداخت و بخش‌های صفحه اصلی) را کامل می‌کند.</p>
            <div class="notice notice-info inline">
                <p><strong>مهم:</strong> هیچ محصول، دسته‌بندی یا رسانه‌ای حذف نمی‌شود. نمونه‌های قدیمی قالب فقط در صورت تطبیق شناسه، مدل و تصویر نمونه به پیش‌نویس منتقل می‌شوند؛ محصولات دستی شما دست‌نخورده می‌مانند. برای کالاهای واردشده قیمت و موجودی ساختگی ثبت نمی‌شود و دکمه «استعلام قیمت و موجودی» نمایش داده می‌شود.</p>
                <p>تصاویر ارسالی شما بهینه‌سازی شده‌اند و برای موارد کمبود، تصاویر کاتالوگی مکمل ساخته شده است. این فایل‌ها عکس رسمیِ تضمین‌شدهٔ سازنده نیستند؛ برای نمایش دقیق برند، در صورت نیاز تصاویر رسمی و مجاز هر مدل را جایگزین کنید. مدت گارانتی نیز تا زمان تأیید فروشنده به‌صورت «اعلام توسط فروشنده» درج می‌شود.</p>
            </div>
            <div class="notice notice-warning inline">
                <p>پیش از اجرا از سایت و پایگاه داده نسخه پشتیبان بگیرید. نظرات ساختگی ایجاد نمی‌شود و بخش نظرات فقط دیدگاه‌های واقعی و تأییدشده ووکامرس را نمایش می‌دهد.</p>
            </div>
            <?php if ( is_array( $report ) ) : ?>
                <div class="notice notice-success inline">
                    <p><strong>گزارش آخرین اجرا</strong></p>
                    <p>دسته‌های اصلی: <?php echo esc_html( $report['parents'] ); ?> | زیردسته‌ها: <?php echo esc_html( $report['children'] ); ?> | محصولات جدید: <?php echo esc_html( $report['created'] ); ?> | محصولات به‌روزرسانی‌شده: <?php echo esc_html( $report['updated'] ); ?> | نمونه‌های قدیمی بایگانی‌شده: <?php echo esc_html( isset( $report['legacy_archived'] ) ? $report['legacy_archived'] : 0 ); ?> | موارد موجود و دست‌نخورده: <?php echo esc_html( $report['skipped'] ); ?> | تصاویر جایگزین‌شده: <?php echo esc_html( $report['images'] ); ?></p>
                    <p>صفحات آماده‌شده: <?php echo esc_html( isset( $report['pages'] ) ? $report['pages'] : 0 ); ?> | مقاله‌های منتشرشده: <?php echo esc_html( isset( $report['posts'] ) ? $report['posts'] : 0 ); ?> | موارد پاک‌شده در جایگزینی کامل: <?php echo esc_html( isset( $report['purged'] ) ? $report['purged'] : 0 ); ?></p>
                </div>
            <?php endif; ?>
            <h2>محتوایی که وارد می‌شود</h2>
            <ul style="list-style:disc;padding-right:24px;">
                <li>تجهیزات اکتیو شبکه: روتر و مودم، سوئیچ و اکسس‌پوینت</li>
                <li>تجهیزات پسیو شبکه: کابل و اتصالات شبکه، رک و متعلقات</li>
                <li>تجهیزات فیبر نوری: ماژول و مبدل، کابل و اتصالات فیبر</li>
                <li>دوربین مداربسته: دوربین تحت شبکه، دستگاه ضبط NVR و DVR</li>
                <li>امنیت و مدیریت شبکه: فایروال سخت‌افزاری، روتر و گیت‌وی امن</li>
                <li>ابزار نصب و تست شبکه: تستر و عیب‌یابی، ابزار نصب</li>
                <li>۲۴ تصویر محصول با قاب و اندازه یکسان، ۶ تصویر دسته اصلی و ۱۲ تصویر زیردسته؛ تصاویر به‌صورت WebP و با پس‌زمینه شفاف در رسانه وردپرس ذخیره می‌شوند.</li>
                <li>۲۴ قلم کالا با توضیحات اختصاصی، مشخصات فنی، شناسه کالا و تصویر محصول (۱۳ مدل برنددار با مرجع سازنده و ۱۱ قلم کالای عمومی با شناسه داخلی نت‌الک)</li>
                <li>مگامنوی خودکار بر پایه دسته‌های زنده ووکامرس، نوار ۶ دسته بالای فروشگاه، کارت‌های دسته‌بندی صفحه اصلی، باکس سئوی بازشونده زیر فوتر و نشان‌های فوتر</li>
            </ul>
            <?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
                <div class="notice notice-error"><p>برای اجرای ایمپورتر، ابتدا افزونه WooCommerce را نصب و فعال کنید.</p></div>
            <?php elseif ( ! defined( 'NETELEC_DIR' ) || ! function_exists( 'netelec_catalog_products' ) ) : ?>
                <div class="notice notice-error"><p>قالب NETELEC نسخه ۲.۳.۱ یا جدیدتر را فعال کنید. این ایمپورتر به داده‌های کاتالوگ همان قالب متصل است.</p></div>
            <?php else : ?>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( self::ACTION, '_netelec_import_nonce' ); ?>
                    <input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
                    <p>
                        <label>
                            <input type="checkbox" name="netelec_replace" value="1">
                            جایگزینی کامل: محصولات، تصاویر و دسته‌های همین ابزار یک‌بار پاک و از نو ساخته شوند (محصولات دستی شما دست‌نخورده می‌مانند).
                        </label>
                    </p>
                    <?php submit_button( 'شروع ایمپورت و تکمیل فروشگاه', 'primary large', 'submit', false ); ?>
                </form>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Import or reuse one bundled WebP media asset.
     *
     * @param string $relative_file File path relative to plugin assets/.
     * @param string $title         Attachment title and alt text.
     * @param string $asset_key     Stable idempotency key.
     * @return int Attachment ID, or zero on failure.
     */
    private function import_media_asset( $relative_file, $title, $asset_key ) {
        $existing = get_posts( array(
            'post_type'      => 'attachment',
            'post_status'    => 'inherit',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_key'       => '_netelec_shop_asset_key',
            'meta_value'     => $asset_key,
        ) );
        if ( $existing ) {
            $attachment_id = (int) $existing[0];
            update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
            return $attachment_id;
        }

        $source = trailingslashit( plugin_dir_path( __FILE__ ) ) . 'assets/' . ltrim( $relative_file, '/' );
        if ( ! is_readable( $source ) ) {
            return 0;
        }

        $contents = file_get_contents( $source );
        if ( false === $contents ) {
            return 0;
        }
        $upload = wp_upload_bits( basename( $source ), null, $contents );
        if ( ! empty( $upload['error'] ) ) {
            return 0;
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attachment_id = wp_insert_attachment(
            array(
                'post_mime_type' => 'image/webp',
                'post_title'     => sanitize_text_field( $title ),
                'post_status'    => 'inherit',
            ),
            $upload['file']
        );
        if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
            return 0;
        }

        $metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
        if ( is_array( $metadata ) ) {
            wp_update_attachment_metadata( $attachment_id, $metadata );
        }
        update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $title ) );
        update_post_meta( $attachment_id, '_netelec_shop_asset_key', sanitize_text_field( $asset_key ) );
        return (int) $attachment_id;
    }

    /** Apply the parent and child category image assets to WooCommerce terms. */
    private function apply_category_images( $category_map, &$report ) {
        $assets = array(
            'network-equipment'       => 'network-equipment.webp',
            'passive-network'         => 'passive-network.webp',
            'fiber'                   => 'fiber.webp',
            'cctv'                    => 'cctv.webp',
            'network-security'        => 'network-security.webp',
            'tools'                   => 'tools.webp',
            'routers-modems'          => 'routers-modems.webp',
            'switches-access-points'  => 'switches-access-points.webp',
            'cables-connectors'       => 'cables-connectors.webp',
            'racks-accessories'       => 'racks-accessories.webp',
            'fiber-modules'           => 'fiber-modules.webp',
            'fiber-cables-connectors' => 'fiber-cables-connectors.webp',
            'ip-cameras'              => 'ip-cameras.webp',
            'recording-systems'       => 'recording-systems.webp',
            'firewalls'               => 'firewalls.webp',
            'secure-gateways'         => 'secure-gateways.webp',
            'network-testing'         => 'network-testing.webp',
            'installation-tools'      => 'installation-tools.webp',
        );

        foreach ( $assets as $slug => $filename ) {
            if ( empty( $category_map[ $slug ] ) ) {
                continue;
            }
            $term_id = (int) $category_map[ $slug ];
            $term = get_term( $term_id, 'product_cat' );
            $term_title = ( $term && ! is_wp_error( $term ) ) ? 'دسته‌بندی ' . $term->name : 'دسته‌بندی ' . $slug;
            $attachment_id = $this->import_media_asset( 'categories/' . $filename, $term_title, 'category:' . $slug );
            if ( $attachment_id ) {
                update_term_meta( $term_id, 'thumbnail_id', $attachment_id );
                $report['images']++;
            }
        }
    }

    public function handle_import() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'دسترسی غیرمجاز است.' );
        }
        check_admin_referer( self::ACTION, '_netelec_import_nonce' );

        if ( ! class_exists( 'WooCommerce' ) || ! defined( 'NETELEC_DIR' ) || ! function_exists( 'netelec_catalog_products' ) ) {
            wp_die( 'ووکامرس و قالب NETELEC باید فعال باشند.' );
        }

        @set_time_limit( 300 );
        $replace = ! empty( $_POST['netelec_replace'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked above.
        $result = $this->run_import( $replace );
        if ( is_wp_error( $result ) ) {
            wp_die( esc_html( $result->get_error_message() ) );
        }

        set_transient( 'netelec_shop_import_report_' . get_current_user_id(), $result, 5 * MINUTE_IN_SECONDS );
        wp_safe_redirect( add_query_arg( 'page', 'netelec-shop-importer', admin_url( 'tools.php' ) ) );
        exit;
    }

    /**
     * Import the catalog and complete the whole store.
     *
     * @param bool $replace Delete everything this importer created before rebuilding it.
     * @return array|WP_Error Report.
     */
    private function run_import( $replace = false ) {
        $seed_file = trailingslashit( NETELEC_DIR ) . 'inc/catalog-seed.php';
        if ( ! function_exists( 'netelec_seed_attachment' ) && file_exists( $seed_file ) ) {
            require_once $seed_file;
        }
        if ( ! function_exists( 'netelec_seed_categories' ) || ! function_exists( 'netelec_img_render' ) ) {
            return new WP_Error( 'netelec_seed_missing', 'توابع ایمپورت یا ساخت تصویر در قالب پیدا نشدند.' );
        }

        $products = netelec_catalog_products();
        if ( 24 !== count( $products ) ) {
            return new WP_Error( 'netelec_catalog_count', 'تعداد محصولات کاتالوگ قالب باید ۲۴ مورد باشد؛ فایل قالب با نسخه ایمپورتر هم‌خوانی ندارد.' );
        }
        foreach ( $products as $asset_product ) {
            $asset_path = trailingslashit( plugin_dir_path( __FILE__ ) ) . 'assets/products/' . strtolower( sanitize_file_name( $asset_product['sku'] ) ) . '.webp';
            if ( ! is_readable( $asset_path ) ) {
                return new WP_Error( 'netelec_asset_missing', 'تصویر محصول ' . $asset_product['sku'] . ' در بسته افزونه پیدا نشد.' );
            }
        }
        $required_category_images = array(
            'network-equipment','passive-network','fiber','cctv','network-security','tools',
            'routers-modems','switches-access-points','cables-connectors','racks-accessories',
            'fiber-modules','fiber-cables-connectors','ip-cameras','recording-systems',
            'firewalls','secure-gateways','network-testing','installation-tools',
        );
        foreach ( $required_category_images as $category_image ) {
            $asset_path = trailingslashit( plugin_dir_path( __FILE__ ) ) . 'assets/categories/' . $category_image . '.webp';
            if ( ! is_readable( $asset_path ) ) {
                return new WP_Error( 'netelec_category_asset_missing', 'تصویر دسته‌بندی ' . $category_image . ' در بسته افزونه پیدا نشد.' );
            }
        }

        // Full replace: remove what an earlier run created before rebuilding it.
        $purged = $replace ? $this->purge_imported_content() : 0;

        $term_ids = netelec_seed_categories();
        $category_map = array();
        foreach ( netelec_catalog_categories() as $category ) {
            $parent = get_term_by( 'slug', $category['slug'], 'product_cat' );
            if ( ! $parent || is_wp_error( $parent ) ) {
                continue;
            }
            wp_update_term( $parent->term_id, 'product_cat', array( 'name' => $category['name'], 'description' => $category['description'] ) );
            $category_map[ $category['slug'] ] = (int) $parent->term_id;
            foreach ( $category['children'] as $child_slug => $child_name ) {
                $child = get_term_by( 'slug', $child_slug, 'product_cat' );
                if ( $child && ! is_wp_error( $child ) ) {
                    $child_description = isset( $category['child_descriptions'][ $child_slug ] ) ? $category['child_descriptions'][ $child_slug ] : '';
                    wp_update_term( $child->term_id, 'product_cat', array( 'name' => $child_name, 'parent' => $parent->term_id, 'description' => $child_description ) );
                    $category_map[ $child_slug ] = (int) $child->term_id;
                }
            }
        }

        if ( function_exists( 'netelec_seed_attributes' ) ) {
            netelec_seed_attributes();
        }
        if ( function_exists( 'netelec_seed_brands' ) ) {
            netelec_seed_brands();
        }

        $report = array(
            'parents'  => count( netelec_catalog_categories() ),
            'children' => 0,
            'created'  => 0,
            'updated'  => 0,
            'skipped'  => 0,
            'images'   => 0,
            'legacy_archived' => 0,
            'purged'   => $purged,
        );
        foreach ( netelec_catalog_categories() as $row ) {
            $report['children'] += count( $row['children'] );
        }

        $this->apply_category_images( $category_map, $report );

        $product_map = array();
        $product_data_map = array();
        $index = 0;

        foreach ( $products as $data ) {
            $index++;
            $child_slug = $data['cat'];
            $parent_slug = netelec_catalog_parent_of( $child_slug );
            if ( empty( $category_map[ $child_slug ] ) || empty( $category_map[ $parent_slug ] ) ) {
                continue;
            }

            $existing_id = wc_get_product_id_by_sku( $data['sku'] );
            $product = $existing_id ? wc_get_product( $existing_id ) : new WC_Product_Simple();
            if ( ! $product ) {
                $report['skipped']++;
                continue;
            }

            $is_update = (bool) $existing_id;
            $existing_image_id = $is_update ? $product->get_image_id() : 0;
            $existing_seed_image = $existing_image_id && get_the_title( $existing_image_id ) === $data['name'];
            $known_theme_product = $is_update && ( get_post_meta( $existing_id, '_netelec_model', true ) === $data['model'] || $existing_seed_image );
            if ( $is_update && ! $known_theme_product ) {
                // Same SKU but not created by the NETELEC catalog: leave it untouched.
                $report['skipped']++;
                $product_map[ $data['sku'] ] = $existing_id;
                $product_data_map[ $data['sku'] ] = $data;
                continue;
            }

            if ( ! $is_update ) {
                $product->set_status( 'publish' );
                $product->set_name( $data['name'] );
                $product->set_slug( $data['slug'] );
                $product->set_sku( $data['sku'] );
                $product->set_catalog_visibility( 'visible' );
                $product->set_manage_stock( false );
                $product->set_stock_status( 'instock' );
                $product->set_regular_price( '' );
                $product->set_sale_price( '' );
                $product->set_price( '' );
                $product->set_reviews_allowed( true );
                $product->set_menu_order( $index );
            } else {
                // If this is the earlier theme demo record and its generated image
                // and sample price still match the source exactly, remove that
                // sample value so it is not mistaken for a live store price.
                $image_id = $product->get_image_id();
                $is_seed_image = $image_id && get_the_title( $image_id ) === $data['name'];
                $regular_matches = (float) $product->get_regular_price() === (float) ( isset( $data['price'] ) ? $data['price'] : 0 );
                $sale_matches = (float) $product->get_sale_price() === (float) ( isset( $data['sale'] ) ? $data['sale'] : 0 );
                if ( $is_seed_image && $regular_matches && $sale_matches ) {
                    $product->set_regular_price( '' );
                    $product->set_sale_price( '' );
                    $product->set_price( '' );
                    $product->set_manage_stock( false );
                    update_post_meta( $existing_id, '_netelec_quote_price', 1 );
                }
                $product->set_name( $data['name'] );
                $product->set_short_description( $data['short'] );
                $product->set_description( $data['desc'] );
                $product->set_category_ids( array( $category_map[ $parent_slug ], $category_map[ $child_slug ] ) );
            }

            $product->set_short_description( $data['short'] );
            $product->set_description( $data['desc'] );
            $product->set_category_ids( array( $category_map[ $parent_slug ], $category_map[ $child_slug ] ) );

            if ( function_exists( 'netelec_seed_product_attributes' ) ) {
                $product->set_attributes( netelec_seed_product_attributes( $data ) );
            }

            $asset_file = 'products/' . strtolower( sanitize_file_name( $data['sku'] ) ) . '.webp';
            $asset_id = $this->import_media_asset( $asset_file, $data['name'], 'product:' . $data['sku'] );
            if ( $asset_id ) {
                // Always replace the earlier generated/demo image for this managed SKU.
                $product->set_image_id( $asset_id );
                $product->set_gallery_image_ids( array() );
                $report['images']++;
            }

            $product_id = $product->save();
            if ( ! $product_id ) {
                $report['skipped']++;
                continue;
            }

            update_post_meta( $product_id, '_netelec_specs', isset( $data['specs'] ) ? $data['specs'] : array() );
            update_post_meta( $product_id, '_netelec_model', $data['model'] );
            update_post_meta( $product_id, '_netelec_warranty', $data['warranty'] );
            update_post_meta( $product_id, '_netelec_source_url', ! empty( $data['source_url'] ) ? esc_url_raw( $data['source_url'] ) : '' );
            update_post_meta( $product_id, '_netelec_generic_note', ! empty( $data['generic_note'] ) ? sanitize_text_field( $data['generic_note'] ) : '' );
            update_post_meta( $product_id, '_netelec_importer_managed', self::VERSION );
            if ( '' === $product->get_regular_price() ) {
                update_post_meta( $product_id, '_netelec_quote_price', 1 );
            }

            if ( ! empty( $data['brand'] ) && taxonomy_exists( 'product_brand' ) ) {
                $brand_slug = sanitize_title( $data['brand'] );
                $brand_term = get_term_by( 'slug', $brand_slug, 'product_brand' );
                if ( $brand_term && ! is_wp_error( $brand_term ) ) {
                    wp_set_object_terms( $product_id, array( (int) $brand_term->term_id ), 'product_brand', false );
                }
            }
            if ( ! empty( $data['tags'] ) ) {
                wp_set_object_terms( $product_id, $data['tags'], 'product_tag', false );
            }

            // Parent and child category thumbnails were assigned from the curated image map.

            $product_map[ $data['sku'] ] = $product_id;
            $product_data_map[ $data['sku'] ] = $data;
            if ( $is_update ) {
                $report['updated']++;
            } else {
                $report['created']++;
            }
        }

        // Link complementary products within each subcategory.
        foreach ( $product_data_map as $sku => $data ) {
            if ( empty( $product_map[ $sku ] ) ) { continue; }
            $same_category = array();
            foreach ( $product_data_map as $other_sku => $other_data ) {
                if ( $other_sku !== $sku && $other_data['cat'] === $data['cat'] && ! empty( $product_map[ $other_sku ] ) ) {
                    $same_category[] = (int) $product_map[ $other_sku ];
                }
            }
            if ( $same_category ) {
                $linked_product = wc_get_product( $product_map[ $sku ] );
                if ( $linked_product && ! get_post_meta( $linked_product->get_id(), '_netelec_keep_manual_related', true ) ) {
                    $linked_product->set_upsell_ids( array_slice( $same_category, 0, 2 ) );
                    $linked_product->set_cross_sell_ids( array_slice( $same_category, 0, 2 ) );
                    $linked_product->save();
                }
            }
        }

        $selected_skus = array();
        foreach ( $products as $selected_product ) { $selected_skus[] = $selected_product['sku']; }
        $report['legacy_archived'] = $this->archive_unused_seed_products( $selected_skus );

        $this->setup_site( $report );
        $this->ensure_contact_page();
        $this->update_store_settings();
        flush_rewrite_rules();
        return $report;
    }



    /**
     * Move only identifiable legacy theme demo products outside the public catalog.
     * Existing product records and media are preserved; user-created products are untouched.
     *
     * @param string[] $selected_skus Current curated SKU list.
     * @return int Number of archived demo products.
     */
    private function archive_unused_seed_products( $selected_skus ) {
        if ( ! function_exists( 'netelec_catalog_products_a' ) || ! function_exists( 'netelec_catalog_products_b' ) || ! function_exists( 'netelec_catalog_products_c' ) ) {
            return 0;
        }

        $selected = array_fill_keys( $selected_skus, true );
        $legacy_products = array_merge( netelec_catalog_products_a(), netelec_catalog_products_b(), netelec_catalog_products_c() );
        $archived = 0;

        foreach ( $legacy_products as $legacy ) {
            if ( empty( $legacy['sku'] ) || isset( $selected[ $legacy['sku'] ] ) ) {
                continue;
            }
            $product_id = wc_get_product_id_by_sku( $legacy['sku'] );
            if ( ! $product_id || get_post_meta( $product_id, '_netelec_model', true ) !== $legacy['model'] ) {
                continue;
            }
            $product = wc_get_product( $product_id );
            if ( ! $product ) {
                continue;
            }
            $image_id = $product->get_image_id();
            $is_theme_seed = $image_id && get_the_title( $image_id ) === $legacy['name'];
            if ( ! $is_theme_seed || 'draft' === $product->get_status() ) {
                continue;
            }

            $product->set_status( 'draft' );
            $product->save();
            update_post_meta( $product_id, '_netelec_archived_by_shop_importer', self::VERSION );
            $archived++;
        }

        return $archived;
    }

    /** Create the theme contact page only when it does not already exist. */
    private function ensure_contact_page() {
        $page = get_page_by_path( 'contact' );
        if ( $page ) {
            if ( ! get_post_meta( $page->ID, '_wp_page_template', true ) ) {
                update_post_meta( $page->ID, '_wp_page_template', 'page-templates/template-contact.php' );
            }
            return (int) $page->ID;
        }

        $page_id = wp_insert_post( array(
            'post_title'   => 'تماس با ما',
            'post_name'    => 'contact',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ) );
        if ( ! is_wp_error( $page_id ) && $page_id ) {
            update_post_meta( $page_id, '_wp_page_template', 'page-templates/template-contact.php' );
            return (int) $page_id;
        }
        return 0;
    }

    private function update_store_settings() {
        // Homepage presentation values are merged; unrelated theme settings remain intact.
        $settings = (array) get_option( 'netelec_settings', array() );
        $settings['home_order'] = 'hero,benefits,categories,routers,switches,passive,fiber,tools,sale,new_arrivals,brands,promo,guides';
        $settings['home_enabled'] = array( 'hero', 'benefits', 'categories', 'routers', 'switches', 'passive', 'fiber', 'tools', 'sale', 'new_arrivals', 'brands', 'promo', 'guides' );
        $settings['categories_count'] = 6;
        $settings['show_stock'] = 0;
        $settings['show_rating'] = 1;
        $settings['show_card_category'] = 1;
        $settings['promo_badge'] = 'ویژه خرید شبکه‌ای';
        $settings['promo_title'] = 'برای انتخاب تجهیزات مناسب، از کارشناسان کمک بگیرید';
        $settings['promo_text'] = 'مشخصات فنی را مقایسه کنید و پیش از ثبت سفارش، قیمت و موجودی را استعلام بگیرید.';
        $settings['promo_btn_text'] = 'مشاوره و استعلام';
        $settings['promo_btn_url'] = '/contact/';
        $settings['sale_title'] = 'پیشنهادهای تخفیف‌دار';
        $settings['footer_badges'] = "گارانتی مطابق شرایط هر محصول\nمشاوره تخصصی خرید\nاستعلام موجودی پیش از سفارش\nپشتیبانی و پیگیری سفارش";
        $settings['benefit_1_title'] = 'گارانتی کالا';
        $settings['benefit_1_desc'] = 'مطابق شرایط درج‌شده برای هر محصول';
        $settings['benefit_2_title'] = 'مشاوره تخصصی';
        $settings['benefit_2_desc'] = 'راهنمای انتخاب تجهیزات متناسب با پروژه';
        $settings['benefit_3_title'] = 'استعلام موجودی';
        $settings['benefit_3_desc'] = 'پیش از نهایی‌کردن سفارش';
        $settings['benefit_4_title'] = 'پشتیبانی سفارش';
        $settings['benefit_4_desc'] = 'پیگیری از راه‌های ارتباطی سایت';
        update_option( 'netelec_settings', $settings );

        update_option( 'woocommerce_enable_reviews', 'yes' );
        update_option( 'woocommerce_enable_review_rating', 'yes' );
        update_option( 'woocommerce_review_rating_required', 'no' );
        update_option( 'blogdescription', 'فروشگاه تخصصی تجهیزات اکتیو و پسیو شبکه، فیبر نوری و ابزار تست و نصب' );
    }

    /**
     * Complete the store around the catalog: pages, menus, articles, settings
     * and the Persian language pack.
     *
     * @param array $report Report (pages/posts counters are added).
     */
    private function setup_site( &$report ) {
        $report['pages'] = 0;
        $report['posts'] = 0;

        $this->ensure_store_pages();

        if ( function_exists( 'netelec_create_pages' ) ) {
            $pages = netelec_create_pages();
            $report['pages'] = is_array( $pages ) ? count( $pages ) : 0;
        }

        $report['pages'] += $this->ensure_front_page();

        $report['posts'] = $this->publish_articles();

        $this->configure_store();
        $this->ensure_language_pack();
    }

    /**
     * Use a static front page so the designed homepage renders on `/` and the
     * blog page runs the real posts loop instead of showing an empty page.
     *
     * @return int 1 when a front page was created, 0 otherwise.
     */
    private function ensure_front_page() {
        $created = 0;
        $home    = get_page_by_path( 'home' );

        if ( $home ) {
            $home_id = (int) $home->ID;
        } else {
            $home_id = wp_insert_post(
                array(
                    'post_title'  => 'خانه',
                    'post_name'   => 'home',
                    'post_status' => 'publish',
                    'post_type'   => 'page',
                )
            );
            if ( is_wp_error( $home_id ) || ! $home_id ) {
                return 0;
            }
            $created = 1;
        }

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_id );

        $blog = get_page_by_path( 'blog' );
        if ( $blog ) {
            update_option( 'page_for_posts', (int) $blog->ID );
        }

        return $created;
    }

    /**
     * Delete the products, variations and images this importer created earlier.
     * Products the owner created by hand carry no importer marker and are kept.
     *
     * @return int Number of deleted records.
     */
    private function purge_imported_content() {
        $purged = 0;

        $products = get_posts(
            array(
                'post_type'      => array( 'product', 'product_variation' ),
                'post_status'    => 'any',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'meta_key'       => '_netelec_importer_managed',
            )
        );
        foreach ( $products as $product_id ) {
            if ( wp_delete_post( (int) $product_id, true ) ) {
                $purged++;
            }
        }

        $media = get_posts(
            array(
                'post_type'      => 'attachment',
                'post_status'    => 'inherit',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'meta_key'       => '_netelec_shop_asset_key',
            )
        );
        foreach ( $media as $attachment_id ) {
            if ( wp_delete_attachment( (int) $attachment_id, true ) ) {
                $purged++;
            }
        }

        return $purged;
    }

    /** Make sure WooCommerce has its shop, cart, checkout and account pages. */
    private function ensure_store_pages() {
        if ( ! function_exists( 'wc_get_page_id' ) ) {
            return;
        }

        $missing = false;
        foreach ( array( 'shop', 'cart', 'checkout', 'myaccount' ) as $page ) {
            if ( wc_get_page_id( $page ) <= 0 ) {
                $missing = true;
            }
        }

        if ( $missing && class_exists( 'WC_Install' ) ) {
            WC_Install::create_pages();
        }
    }

    /**
     * Publish the theme's buying guides and the starter articles.
     *
     * @return int Number of created posts.
     */
    private function publish_articles() {
        $created = 0;

        if ( function_exists( 'netelec_seed_demo_posts' ) ) {
            $created += (int) netelec_seed_demo_posts();
        }

        if ( ! function_exists( 'netelec_catalog_guides' ) ) {
            return $created;
        }

        $category = term_exists( 'راهنمای خرید', 'category' );
        if ( ! $category ) {
            $category = wp_insert_term( 'راهنمای خرید', 'category' );
        }
        $category_id = ( ! is_wp_error( $category ) && isset( $category['term_id'] ) ) ? (int) $category['term_id'] : 0;

        foreach ( netelec_catalog_guides() as $guide ) {
            if ( get_page_by_path( $guide['slug'], OBJECT, 'post' ) ) {
                continue;
            }

            $post_id = wp_insert_post(
                array(
                    'post_title'    => $guide['title'],
                    'post_name'     => $guide['slug'],
                    'post_excerpt'  => $guide['excerpt'],
                    'post_content'  => $guide['content'],
                    'post_status'   => 'publish',
                    'post_type'     => 'post',
                    'post_category' => $category_id ? array( $category_id ) : array(),
                )
            );

            if ( ! is_wp_error( $post_id ) && $post_id ) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * Store settings a working checkout needs. Existing owner choices win:
     * only empty or untouched defaults are filled in.
     */
    private function configure_store() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return;
        }

        $currency = (string) get_option( 'woocommerce_currency' );
        if ( '' === $currency || 'USD' === $currency ) {
            update_option( 'woocommerce_currency', 'IRR' );
        }
        if ( 'IRR' === get_option( 'woocommerce_currency' ) ) {
            update_option( 'woocommerce_price_num_decimals', 0 );
        }

        $country = (string) get_option( 'woocommerce_default_country' );
        if ( '' === $country || 0 === strpos( $country, 'US' ) ) {
            update_option( 'woocommerce_default_country', 'IR:YAZ' );
        }
        if ( '' === (string) get_option( 'woocommerce_store_city' ) ) {
            update_option( 'woocommerce_store_city', 'یزد' );
        }
        if ( '' === (string) get_option( 'woocommerce_store_address' ) ) {
            update_option( 'woocommerce_store_address', 'یزد' );
        }

        update_option( 'woocommerce_enable_reviews', 'yes' );
        update_option( 'woocommerce_enable_review_rating', 'yes' );
        update_option( 'woocommerce_enable_guest_checkout', 'yes' );
        update_option( 'woocommerce_calc_taxes', 'no' );
        update_option( 'woocommerce_registration_generate_password', 'no' );
        update_option( 'woocommerce_ship_to_countries', 'specific' );
        update_option( 'woocommerce_specific_ship_to_countries', array( 'IR' ) );

        $this->ensure_payment_method();
        $this->ensure_shipping_zone();
    }

    /**
     * Enable bank transfer when the store has no working payment method yet, so
     * checkout completes without third-party credentials.
     */
    private function ensure_payment_method() {
        $gateway_options = array(
            'woocommerce_bacs_settings',
            'woocommerce_cheque_settings',
            'woocommerce_cod_settings',
            'woocommerce_paypal_settings',
        );

        foreach ( $gateway_options as $option ) {
            $settings = (array) get_option( $option, array() );
            if ( isset( $settings['enabled'] ) && 'yes' === $settings['enabled'] ) {
                return;
            }
        }

        update_option(
            'woocommerce_bacs_settings',
            array(
                'enabled'      => 'yes',
                'title'        => 'پرداخت با انتقال بانکی',
                'description'  => 'پس از ثبت سفارش، اطلاعات پرداخت برای شما ارسال می‌شود.',
                'instructions' => 'پس از ثبت سفارش، شماره سفارش خود را برای هماهنگی پرداخت با پشتیبانی در میان بگذارید.',
            )
        );
    }

    /** One shipping zone for Iran with a flat rate the owner can edit. */
    private function ensure_shipping_zone() {
        if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
            return;
        }

        $zone_id = 0;
        foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
            if ( 'ایران' === $zone['zone_name'] ) {
                $zone_id = (int) $zone['zone_id'];
                break;
            }
        }

        if ( ! $zone_id ) {
            $zone = new WC_Shipping_Zone();
            $zone->set_zone_name( 'ایران' );
            $zone->add_location( 'IR', 'country' );
            $zone->save();
            $zone_id = (int) $zone->get_id();
        }

        $zone    = new WC_Shipping_Zone( $zone_id );
        $methods = $zone->get_shipping_methods();

        if ( empty( $methods ) ) {
            $zone->add_shipping_method( 'flat_rate' );
            $methods = $zone->get_shipping_methods();
        }

        foreach ( $methods as $method ) {
            $option_key = $method->get_instance_option_key();
            $settings   = (array) get_option( $option_key, array() );
            if ( empty( $settings['title'] ) ) {
                $settings['title'] = 'ارسال به سراسر ایران';
            }
            if ( ! isset( $settings['cost'] ) || '' === $settings['cost'] ) {
                $settings['cost'] = '0';
            }
            update_option( $option_key, $settings );
        }
    }

    /**
     * Best effort: install the Persian language pack so WooCommerce screens
     * (account, cart, checkout) are translated instead of falling back to
     * English on a site that has no translation files yet.
     */
    private function ensure_language_pack() {
        if ( 'fa_IR' !== get_option( 'WPLANG' ) ) {
            update_option( 'WPLANG', 'fa_IR' );
        }

        if ( ! current_user_can( 'install_languages' ) ) {
            return;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/misc.php';
        require_once ABSPATH . 'wp-admin/includes/translation-install.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

        if ( function_exists( 'wp_get_available_translations' ) && function_exists( 'wp_download_language_pack' ) ) {
            $available = wp_get_available_translations();
            if ( is_array( $available ) && isset( $available['fa_IR'] ) ) {
                wp_download_language_pack( 'fa_IR' );
            }
        }

        if ( class_exists( 'Language_Pack_Upgrader' ) && class_exists( 'Automatic_Upgrader_Skin' ) ) {
            wp_version_check();
            if ( function_exists( 'wp_update_plugins' ) ) {
                wp_update_plugins();
            }
            if ( function_exists( 'wp_update_themes' ) ) {
                wp_update_themes();
            }
            $upgrader = new Language_Pack_Upgrader( new Automatic_Upgrader_Skin() );
            $upgrader->bulk_upgrade();
        }
    }

    public function quote_price_html( $price_html, $product ) {
        if ( $product instanceof WC_Product && get_post_meta( $product->get_id(), '_netelec_quote_price', true ) && '' === $product->get_price() ) {
            return '<span class="netelec-quote-price">استعلام قیمت</span>';
        }
        return $price_html;
    }

    public function quote_stock_html( $stock_html, $product ) {
        if ( $product instanceof WC_Product && get_post_meta( $product->get_id(), '_netelec_quote_price', true ) ) {
            return '<p class="stock available-on-request">وضعیت موجودی با استعلام اعلام می‌شود.</p>';
        }
        return $stock_html;
    }

    public function quote_loop_button( $html, $product, $args ) {
        if ( $product instanceof WC_Product && get_post_meta( $product->get_id(), '_netelec_quote_price', true ) && '' === $product->get_price() ) {
            $url = add_query_arg( 'product', $product->get_id(), home_url( '/contact/' ) );
            return '<a href="' . esc_url( $url ) . '" class="button product_type_simple pc-quote-link">استعلام قیمت و موجودی</a>';
        }
        return $html;
    }
}

new NETELEC_Shop_Importer();
