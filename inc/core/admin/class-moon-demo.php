<?php
/**
 * One-click demo import.
 *
 * The panel button replaces the shop with the shipped MOON demo: categories,
 * products (with images, sizes and variations), journal posts, pages, menus,
 * homepage sections and the store options. It runs in small AJAX steps so a
 * slow host never hits the PHP time limit, and it is idempotent — importing
 * twice leaves the same catalogue behind, not duplicates.
 *
 * @package Moon_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Demo catalogue and the importer that writes it.
 */
class Moon_Demo {

	/**
	 * Option that tracks the running import.
	 */
	const STATE = 'moon_demo_progress';

	/**
	 * Products written per AJAX request.
	 */
	const BATCH = 2;

	/**
	 * Hook registration.
	 */
	public static function init() {
		add_action( 'wp_ajax_moon_demo_import', array( __CLASS__, 'handle' ) );
		add_action( 'wp_ajax_moon_sample_products_import', array( __CLASS__, 'handle_sample_products' ) );
	}

    /**
     * Add the 24 bundled sample products without replacing any existing store content.
     */
    public static function handle_sample_products() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'دسترسی کافی ندارید.', 'moon-theme' ) ), 403 );
        }
        check_ajax_referer( 'moon_sample_products', 'nonce' );
        wp_send_json_error( array( 'message' => __( 'واردکننده قدیمی محصولات نمونه غیرفعال شده است؛ زیرا قیمت، جنس، موجودی و سایزبندی آن تأییدشده نبود. از کاتالوگ جدید MOON استفاده کنید.', 'moon-theme' ) ), 410 );
        if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
            wp_send_json_error( array( 'message' => __( 'برای افزودن محصولات نمونه، ووکامرس باید فعال باشد.', 'moon-theme' ) ), 400 );
        }

        self::ensure_attributes();
        self::ensure_categories( true );
        $items = self::catalogue();
        $total = count( $items );
        $index = isset( $_POST['index'] ) ? absint( wp_unslash( $_POST['index'] ) ) : 0;
        $index = min( $index, $total );
        $batch = 3;
        $created = 0;
        $skipped = 0;
        $failed = 0;

        for ( $i = $index; $i < min( $index + $batch, $total ); $i++ ) {
            try {
                $result = self::create_product( $items[ $i ] );
            } catch ( Exception $exception ) {
                $result = 'failed';
            } catch ( Error $error ) {
                $result = 'failed';
            }
            if ( 'created' === $result ) {
                $created++;
            } elseif ( 'exists' === $result ) {
                $skipped++;
            } else {
                $failed++;
            }
        }

        $next = min( $index + $batch, $total );
        $complete = $next >= $total;
        if ( $complete ) {
            update_option( 'moon_sample_products_imported', time(), false );
        }

        wp_send_json_success( array(
            'index' => $next,
            'total' => $total,
            'created' => $created,
            'skipped' => $skipped,
            'failed' => $failed,
            'complete' => $complete,
            'message' => sprintf( __( '%1$s از %2$s محصول بررسی شد.', 'moon-theme' ), number_format_i18n( $next ), number_format_i18n( $total ) ),
        ) );
    }

	/* ----------------------------------------------------------------------
	 * Demo content
	 * -------------------------------------------------------------------- */

	/**
	 * Products of the demo catalogue.
	 *
	 * Every name matches the photo it ships with, so a card never shows a
	 * different garment than its title promises.
	 *
	 * @return array
	 */
	public static function catalogue() {
		return array(
			/* ---------------- پوشاک زنانه ---------------- */
			array(
				'title' => 'بلوز زنانه بژ', 'slug' => 'moon-women-blouse-beige',
				'cats' => array( 'women', 'tops' ), 'type' => 'variable', 'price' => 1290000, 'sale' => 0,
				'image' => 'p-women-blouse-beige.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L' ),
				'color' => 'بژ', 'color_slug' => 'beige', 'color_hex' => '#D7C6A7',
				'fabric' => 'کرپ نخی', 'fit' => 'نیمه‌آزاد', 'season' => 'بهار و پاییز',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.20',
				'short' => 'بلوز بژ با یقه گرد و آستین بلند.',
				'desc' => 'بلوز زنانه بژ با پارچه کرپ نخی، یقه گرد و آستین بلند. برش نیمه‌آزاد آن با شلوار پارچه‌ای و دامن ست می‌شود.',
			),
			array(
				'title' => 'پالتو پشمی زنانه', 'slug' => 'moon-women-wool-coat',
				'cats' => array( 'women', 'outerwear' ), 'type' => 'variable', 'price' => 4850000, 'sale' => 0,
				'image' => 'p-women-coat-black.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
				'featured' => true, 'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#1C1C1C',
				'fabric' => 'پارچه پشمی', 'fit' => 'راسته', 'season' => 'پاییز و زمستان',
				'care' => 'خشک‌شویی', 'weight' => '1.10',
				'short' => 'پالتو پشمی مشکی با یقه برگردان و کمربند.',
				'desc' => 'پالتو پشمی زنانه با برش راسته، یقه برگردان و کمربند پارچه‌ای. برای روزهای سرد و استایل رسمی طراحی شده است.',
			),
			array(
				'title' => 'شومیز کرِم زنانه', 'slug' => 'moon-women-cream-shirt',
				'cats' => array( 'women', 'tops' ), 'type' => 'variable', 'price' => 1590000, 'sale' => 0,
				'image' => 'p-women-shirt-cream.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
				'color' => 'کرم', 'color_slug' => 'cream', 'color_hex' => '#EFE7D8',
				'fabric' => 'پارچه نخی', 'fit' => 'نیمه‌آزاد', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.26',
				'short' => 'شومیز کرِم با یقه برگردان و دکمه‌های مخفی.',
				'desc' => 'شومیز کرِم زنانه با یقه برگردان، دکمه‌های مخفی و برش نیمه‌آزاد. انتخابی ساده برای استایل اداری و روزمره.',
			),
			array(
				'title' => 'شومیز سبز زنانه', 'slug' => 'moon-women-green-shirt',
				'cats' => array( 'women', 'tops' ), 'type' => 'variable', 'price' => 1490000, 'sale' => 1290000,
				'image' => 'p-women-shirt-green.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L' ),
				'color' => 'سبز', 'color_slug' => 'green', 'color_hex' => '#5F7F5A',
				'fabric' => 'پنبه نخی', 'fit' => 'راسته', 'season' => 'بهار و تابستان',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.24',
				'short' => 'شومیز سبز با یقه کلاسیک و آستین بلند.',
				'desc' => 'شومیز زنانه سبز با پارچه نخی، یقه کلاسیک و آستین بلند. رنگ آرام آن با شلوار روشن و جین تیره ست می‌شود.',
			),

			/* ---------------- پوشاک مردانه ---------------- */
			array(
				'title' => 'پیراهن آبی مردانه', 'slug' => 'moon-men-blue-shirt',
				'cats' => array( 'men', 'men-shirts' ), 'type' => 'variable', 'price' => 2150000, 'sale' => 1890000,
				'image' => 'p-men-shirt-blue.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
				'color' => 'آبی', 'color_slug' => 'blue', 'color_hex' => '#4C74A8',
				'fabric' => 'پنبه آکسفورد', 'fit' => 'راسته کلاسیک', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.34',
				'short' => 'پیراهن آبی با یقه دکمه‌دار و جیب سینه.',
				'desc' => 'پیراهن مردانه آبی با پارچه نخی آکسفورد، یقه دکمه‌دار، جیب سینه و برش راسته. مناسب محیط کار و استایل نیمه‌رسمی.',
			),
			array(
				'title' => 'پولوشرت سرمه‌ای مردانه', 'slug' => 'moon-men-polo',
				'cats' => array( 'men', 'men-tshirts' ), 'type' => 'variable', 'price' => 1850000, 'sale' => 0,
				'image' => 'p-men-polo-navy.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
				'color' => 'سرمه‌ای', 'color_slug' => 'navy', 'color_hex' => '#24304A',
				'fabric' => 'پنبه پیکه', 'fit' => 'راسته', 'season' => 'بهار و تابستان',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.28',
				'short' => 'پولوشرت سرمه‌ای با یقه کشباف و دو دکمه.',
				'desc' => 'پولوشرت مردانه سرمه‌ای با پارچه پیکه، یقه کشباف و دو دکمه. استایلی مرتب اما راحت برای روزمره.',
			),
			array(
				'title' => 'تی‌شرت سفید مردانه', 'slug' => 'moon-men-white-tshirt',
				'cats' => array( 'men', 'men-tshirts' ), 'type' => 'variable', 'price' => 980000, 'sale' => 0,
				'image' => 'p-men-tshirt-white.jpg', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
				'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9',
				'fabric' => 'پنبه نخی', 'fit' => 'نیمه‌آزاد', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.22',
				'short' => 'تی‌شرت سفید با یقه گرد و آستین کوتاه.',
				'desc' => 'تی‌شرت مردانه سفید با پارچه نخی، یقه گرد و آستین کوتاه. پایه‌ای برای هر استایل روزمره و لایه‌سازی.',
			),
			array(
				'title' => 'شلوار جین آبی مردانه', 'slug' => 'moon-men-blue-jeans',
				'cats' => array( 'men', 'men-jeans' ), 'type' => 'variable', 'price' => 2690000, 'sale' => 0,
				'image' => 'p-men-jeans-blue.jpg', 'gallery' => array(), 'sizes' => array( '30', '32', '34', '36' ),
				'color' => 'آبی جین', 'color_slug' => 'denim', 'color_hex' => '#4A6C93',
				'fabric' => 'جین', 'fit' => 'راسته', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد و پشت‌ورو', 'weight' => '0.62',
				'short' => 'جین آبی راسته با پنج جیب.',
				'desc' => 'شلوار جین مردانه آبی با برش راسته، پنج جیب و دوخت مقاوم. رنگ آبی متوسط آن با تی‌شرت و پیراهن ست می‌شود.',
			),

			/* ---------------- پوشاک بچگانه و نوجوان ---------------- */
			array(
				'title' => 'ست پوشاک بچگانه', 'slug' => 'moon-kids-set',
				'cats' => array( 'kids', 'boys-clothing' ), 'type' => 'variable', 'price' => 1290000, 'sale' => 1090000,
				'image' => 'p-kids-set-blue.jpg', 'gallery' => array(), 'sizes' => array( '2', '4', '6', '8' ),
				'featured' => true, 'color' => 'آبی', 'color_slug' => 'blue', 'color_hex' => '#4C74A8',
				'fabric' => 'پنبه نخی', 'fit' => 'راحت', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.30',
				'short' => 'ست دو تکه آبی و سفید برای کودکان.',
				'desc' => 'ست پوشاک بچگانه شامل تی‌شرت و شلوار با پارچه نخی و دوخت مقاوم. مناسب استفاده روزمره و بازی.',
			),
			array(
				'title' => 'بلوز دخترانه صورتی', 'slug' => 'moon-kids-girl-blouse',
				'cats' => array( 'kids', 'girls-clothing' ), 'type' => 'variable', 'price' => 890000, 'sale' => 0,
				'image' => 'p-kids-girl-blouse-pink.jpg', 'gallery' => array(), 'sizes' => array( '4', '6', '8' ),
				'color' => 'صورتی', 'color_slug' => 'pink', 'color_hex' => '#E8A0B4',
				'fabric' => 'پنبه نخی', 'fit' => 'راحت', 'season' => 'بهار و تابستان',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.16',
				'short' => 'بلوز دخترانه صورتی با آستین کوتاه.',
				'desc' => 'بلوز دخترانه صورتی با پارچه نخی سبک، آستین کوتاه و یقه گرد. مناسب استفاده روزمره و مهمانی.',
			),
			array(
				'title' => 'پیراهن دخترانه صورتی', 'slug' => 'moon-kids-girl-dress',
				'cats' => array( 'kids', 'girls-clothing' ), 'type' => 'variable', 'price' => 1150000, 'sale' => 990000,
				'image' => 'p-kids-girl-dress-pink.jpg', 'gallery' => array(), 'sizes' => array( '4', '6', '8' ),
				'color' => 'صورتی', 'color_slug' => 'pink', 'color_hex' => '#E8A0B4',
				'fabric' => 'پنبه نخی', 'fit' => 'آزاد', 'season' => 'بهار و تابستان',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.20',
				'short' => 'پیراهن دخترانه صورتی با برش آزاد.',
				'desc' => 'پیراهن دخترانه صورتی با برش آزاد، آستین کوتاه و پارچه نخی سبک. مناسب مهمانی و استفاده روزمره.',
			),
			array(
				'title' => 'پیراهن پسرانه آستین‌بلند', 'slug' => 'moon-kids-boy-shirt',
				'cats' => array( 'kids', 'boys-clothing' ), 'type' => 'variable', 'price' => 950000, 'sale' => 0,
				'image' => 'p-kids-boy-shirt-green.jpg', 'gallery' => array(), 'sizes' => array( '4', '6', '8' ),
				'color' => 'سبز', 'color_slug' => 'green', 'color_hex' => '#5F7F5A',
				'fabric' => 'پنبه نخی', 'fit' => 'راحت', 'season' => 'پاییز و بهار',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.18',
				'short' => 'پیراهن پسرانه سبز با آستین بلند.',
				'desc' => 'پیراهن پسرانه سبز با پارچه نخی، آستین بلند و یقه گرد. مناسب استفاده روزمره و مدرسه.',
			),

			/* ---------------- شال و روسری ---------------- */
			array(
				'title' => 'شال کلاسیک زرشکی', 'slug' => 'moon-scarf-crimson',
				'cats' => array( 'scarves', 'shawls' ), 'type' => 'simple', 'price' => 920000, 'sale' => 0,
				'image' => 'p-scarf-crimson.jpg', 'gallery' => array(),
				'color' => 'زرشکی', 'color_slug' => 'burgundy', 'color_hex' => '#7A1F2B',
				'fabric' => 'پارچه نخی', 'fit' => 'فری‌سایز', 'season' => 'پاییز و زمستان',
				'care' => 'شست‌وشوی دستی با آب سرد', 'weight' => '0.15',
				'short' => 'شال زرشکی با بافت نرم و لبه دوخت‌شده.',
				'desc' => 'شال کلاسیک زرشکی با بافت نرم، رنگ عمیق و لبه دوخت‌شده. مناسب استایل روزمره و رسمی.',
			),
			array(
				'title' => 'شال طرح‌دار رنگی', 'slug' => 'moon-scarf-printed',
				'cats' => array( 'scarves', 'printed-scarves' ), 'type' => 'simple', 'price' => 780000, 'sale' => 690000,
				'image' => 'p-scarf-printed.jpg', 'gallery' => array(),
				'color' => 'چندرنگ', 'color_slug' => 'multicolor', 'color_hex' => '#C9A227',
				'fabric' => 'پارچه نخی', 'fit' => 'فری‌سایز', 'season' => 'بهار و پاییز',
				'care' => 'شست‌وشوی دستی با آب سرد', 'weight' => '0.14',
				'short' => 'شال طرح‌دار با نقش رنگی و لبه ریشه‌دار.',
				'desc' => 'شال طرح‌دار با نقش رنگی، پارچه سبک و لبه ریشه‌دار. نقطه رنگی استایل‌های خنثی.',
			),
			array(
				'title' => 'شال نخی کرم', 'slug' => 'moon-scarf-cream',
				'cats' => array( 'scarves', 'cotton-scarves' ), 'type' => 'simple', 'price' => 690000, 'sale' => 0,
				'image' => 'p-scarf-cream.jpg', 'gallery' => array(),
				'color' => 'کرم', 'color_slug' => 'cream', 'color_hex' => '#EFE7D8',
				'fabric' => 'نخ پنبه', 'fit' => 'فری‌سایز', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی دستی با آب سرد', 'weight' => '0.12',
				'short' => 'شال نخی کرم با بافت سبک و لبه ریشه‌دار.',
				'desc' => 'شال نخی کرم با بافت سبک، لبه‌های ریشه‌دار و رنگ خنثی. مناسب استفاده روزمره در تمام فصل‌ها.',
			),
			array(
				'title' => 'شال پلیسه خاکستری', 'slug' => 'moon-scarf-pleated',
				'cats' => array( 'scarves', 'square-scarves' ), 'type' => 'simple', 'price' => 920000, 'sale' => 0,
				'image' => 'p-scarf-pleated-grey.jpg', 'gallery' => array(),
				'color' => 'خاکستری', 'color_slug' => 'grey', 'color_hex' => '#929292',
				'fabric' => 'پارچه پلیسه', 'fit' => 'فری‌سایز', 'season' => 'بهار و پاییز',
				'care' => 'شست‌وشوی دستی؛ بدون اتوی مستقیم', 'weight' => '0.15',
				'short' => 'شال پلیسه خاکستری با ریزش نرم.',
				'desc' => 'شال پلیسه خاکستری با ریزش نرم و ظاهر رسمی. مناسب مهمانی و استایل رسمی.',
			),

			/* ---------------- جوراب ---------------- */
			array(
				'title' => 'جوراب مچی سفید', 'slug' => 'moon-socks-white',
				'cats' => array( 'socks', 'ankle-socks' ), 'type' => 'simple', 'price' => 120000, 'sale' => 0,
				'image' => 'p-socks-white.jpg', 'gallery' => array(),
				'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9',
				'fabric' => 'نخ پنبه', 'fit' => 'فری‌سایز', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.05',
				'short' => 'جوراب مچی سفید با کش نرم.',
				'desc' => 'جوراب مچی سفید با نخ پنبه و کش نرم. مناسب استفاده روزمره و کفش‌های اسپرت.',
			),
			array(
				'title' => 'جوراب ورزشی مشکی', 'slug' => 'moon-socks-sport',
				'cats' => array( 'socks', 'sport-socks' ), 'type' => 'simple', 'price' => 150000, 'sale' => 129000,
				'image' => 'p-socks-sport-black.jpg', 'gallery' => array(),
				'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#1C1C1C',
				'fabric' => 'نخ پنبه و الاستان', 'fit' => 'فری‌سایز', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.06',
				'short' => 'جوراب ورزشی مشکی با کفی تقویت‌شده.',
				'desc' => 'جوراب ورزشی مشکی با کفی تقویت‌شده و کشسان. مناسب فعالیت روزانه و ورزش.',
			),
			array(
				'title' => 'جوراب روزمره خاکستری', 'slug' => 'moon-socks-grey',
				'cats' => array( 'socks', 'everyday-socks' ), 'type' => 'simple', 'price' => 135000, 'sale' => 0,
				'image' => 'p-socks-grey.jpg', 'gallery' => array(),
				'color' => 'خاکستری', 'color_slug' => 'grey', 'color_hex' => '#929292',
				'fabric' => 'نخ پنبه', 'fit' => 'فری‌سایز', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.05',
				'short' => 'جوراب خاکستری با بافت نرم و کش راحت.',
				'desc' => 'جوراب روزمره خاکستری با بافت نرم، کش راحت و دوخت بدون درز آزاردهنده.',
			),
			array(
				'title' => 'جوراب بچگانه رنگی', 'slug' => 'moon-socks-kids',
				'cats' => array( 'socks', 'kids-socks' ), 'type' => 'simple', 'price' => 95000, 'sale' => 0,
				'image' => 'p-socks-kids-colorful.jpg', 'gallery' => array(),
				'color' => 'چندرنگ', 'color_slug' => 'multicolor', 'color_hex' => '#C9A227',
				'fabric' => 'نخ پنبه', 'fit' => 'فری‌سایز', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی ماشینی با آب سرد', 'weight' => '0.04',
				'short' => 'جوراب بچگانه رنگی با نخ پنبه و کش نرم.',
				'desc' => 'جوراب بچگانه رنگی با نخ پنبه و کش نرم. مناسب استفاده روزمره کودکان.',
			),

			/* ---------------- اکسسوری و لوازم جانبی ---------------- */
			array(
				'title' => 'کیف دوشی مشکی', 'slug' => 'moon-bag-shoulder',
				'cats' => array( 'accessories', 'bags' ), 'type' => 'simple', 'price' => 1450000, 'sale' => 0,
				'image' => 'p-bag-black.jpg', 'gallery' => array(),
				'featured' => true, 'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#1C1C1C',
				'fabric' => 'چرم مصنوعی', 'fit' => 'متوسط', 'season' => 'چهار فصل',
				'care' => 'تمیزکردن با دستمال نرم', 'weight' => '0.45',
				'short' => 'کیف دوشی مشکی با بند قابل تنظیم.',
				'desc' => 'کیف دوشی مشکی با بند قابل تنظیم، جیب داخلی و زیپ فلزی. مناسب استفاده روزمره.',
			),
			array(
				'title' => 'کیف پول قهوه‌ای', 'slug' => 'moon-wallet-brown',
				'cats' => array( 'accessories', 'wallets' ), 'type' => 'simple', 'price' => 690000, 'sale' => 590000,
				'image' => 'p-wallet-brown.jpg', 'gallery' => array(),
				'color' => 'قهوه‌ای', 'color_slug' => 'brown', 'color_hex' => '#6B4A32',
				'fabric' => 'چرم مصنوعی', 'fit' => 'جیبی', 'season' => 'چهار فصل',
				'care' => 'تمیزکردن با دستمال نرم', 'weight' => '0.12',
				'short' => 'کیف پول جیبی با جیب کارت و اسکناس.',
				'desc' => 'کیف پول جیبی قهوه‌ای با جیب کارت، بخش اسکناس و بسته‌شدن با دکمه.',
			),
			array(
				'title' => 'کیف پارچه‌ای کرم', 'slug' => 'moon-bag-fabric',
				'cats' => array( 'accessories', 'fabric-bags' ), 'type' => 'simple', 'price' => 480000, 'sale' => 0,
				'image' => 'p-bag-fabric-cream.jpg', 'gallery' => array(),
				'color' => 'کرم', 'color_slug' => 'cream', 'color_hex' => '#EFE7D8',
				'fabric' => 'پارچه کتان', 'fit' => 'بزرگ', 'season' => 'چهار فصل',
				'care' => 'شست‌وشوی دستی با آب سرد', 'weight' => '0.25',
				'short' => 'کیف پارچه‌ای کرم با دسته بلند و فضای جادار.',
				'desc' => 'کیف پارچه‌ای کرم با دسته بلند، فضای جادار و پارچه کتان مقاوم. مناسب خرید روزمره.',
			),
			array(
				'title' => 'کمربند چرم مشکی', 'slug' => 'moon-belt',
				'cats' => array( 'accessories', 'belts' ), 'type' => 'simple', 'price' => 590000, 'sale' => 0,
				'image' => 'p-belt-black.jpg', 'gallery' => array(),
				'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#1C1C1C',
				'fabric' => 'چرم مصنوعی', 'fit' => 'قابل تنظیم', 'season' => 'چهار فصل',
				'care' => 'تمیزکردن با دستمال نرم', 'weight' => '0.18',
				'short' => 'کمربند مشکی با سگک فلزی.',
				'desc' => 'کمربند چرم مشکی با سگک فلزی و طول قابل تنظیم. مناسب استایل روزمره و رسمی.',
			),
		);
	}

	/**
	 * Journal posts of the demo.
	 *
	 * @return array
	 */
	public static function journal() {
		return array(
			array(
				'title'   => 'راهنمای انتخاب پالتو برای زمستان',
				'slug'    => 'winter-coat-guide',
				'image'   => 'hero.jpg',
				'excerpt' => 'چطور پالتویی انتخاب کنیم که سال‌ها بماند: پارچه، برش و رنگ.',
			),
			array(
				'title'   => 'پارچه‌شناسی: پشم و کرپ',
				'slug'    => 'merino-wool',
				'image'   => 'atelier.jpg',
				'excerpt' => 'چرا پشم گرم است، خارش ندارد و دوام بالایی دارد.',
			),
			array(
				'title'   => 'ست کردن رنگ‌های خنثی',
				'slug'    => 'neutral-colors',
				'image'   => 'campaign.jpg',
				'excerpt' => 'سه فرمول ساده برای ست کردن رنگ‌های خاکی، کرم و مشکی.',
			),
		);
	}

	/**
	 * Categories the demo needs, slug => [name, image, parent].
	 *
	 * @return array
	 */
	public static function categories() {
		return array(
			'women'       => array( 'پوشاک زنانه', 'cat-women.jpg', '' ),
			'men'         => array( 'پوشاک مردانه', 'cat-men.jpg', '' ),
			'kids'        => array( 'پوشاک بچگانه و نوجوان', 'cat-kids.jpg', '' ),
			'scarves'     => array( 'شال و روسری', 'cat-scarves.jpg', '' ),
			'socks'       => array( 'جوراب', 'cat-socks.jpg', '' ),
			'accessories' => array( 'اکسسوری و لوازم جانبی', 'cat-accessories.jpg', '' ),
		);
	}

	/**
	 * Homepage collection cards, each linking to a category with products.
	 *
	 * @return array
	 */
	public static function cards() {
		$items = array(
			array( 'slug' => 'women', 'en' => 'WOMEN', 'label' => 'پوشاک زنانه', 'note' => 'ابریشم، کتان، سکوت', 'file' => 'cat-women.jpg' ),
			array( 'slug' => 'men', 'en' => 'MEN', 'label' => 'پوشاک مردانه', 'note' => 'پشم، چرم، تیرگی', 'file' => 'cat-men.jpg' ),
			array( 'slug' => 'kids', 'en' => 'KIDS', 'label' => 'پوشاک بچگانه و نوجوان', 'note' => 'راحت و مقاوم', 'file' => 'cat-kids.jpg' ),
			array( 'slug' => 'scarves', 'en' => 'SCARVES', 'label' => 'شال و روسری', 'note' => 'بافت نرم و رنگ خنثی', 'file' => 'cat-scarves.jpg' ),
			array( 'slug' => 'socks', 'en' => 'SOCKS', 'label' => 'جوراب', 'note' => 'سادگیِ هر روز', 'file' => 'cat-socks.jpg' ),
			array( 'slug' => 'accessories', 'en' => 'ACCESSORIES', 'label' => 'اکسسوری و لوازم جانبی', 'note' => 'جزئیات تعیین‌کننده', 'file' => 'cat-accessories.jpg' ),
		);

		$cards = array();

		foreach ( $items as $item ) {
			$cards[] = array(
				'en'           => $item['en'],
				'label'        => $item['label'],
				'note'         => $item['note'],
				'url'          => function_exists( 'moon_product_cat_url' ) ? wp_make_link_relative( moon_product_cat_url( $item['slug'] ) ) : '',
				'image'        => self::image( $item['file'], $item['label'] ),
				'mobile_image' => 0,
				'file'         => $item['file'],
			);
		}

		return $cards;
	}

	/**
	 * Create the whole demo catalogue (categories, attributes, 24 products).
	 *
	 * Used by the admin importer and by the environment seed script. Safe to run
	 * repeatedly: existing products are skipped, never duplicated.
	 *
	 * @return array Counts of created / skipped / failed products.
	 */
	public static function import_catalogue() {
		self::ensure_attributes();
		self::ensure_categories( true );

		$created = 0;
		$skipped = 0;
		$failed  = 0;

		foreach ( self::catalogue() as $item ) {
			try {
				$result = self::create_product( $item );
			} catch ( Exception $exception ) {
				$result = 'failed';
			} catch ( Error $error ) {
				$result = 'failed';
			}

			if ( 'created' === $result ) {
				$created++;
			} elseif ( 'exists' === $result ) {
				$skipped++;
			} else {
				$failed++;
			}
		}

		if ( class_exists( 'Moon_Settings' ) ) {
			$stored = get_option( 'moon_options', array() );
			$stored = is_array( $stored ) ? $stored : array();
			$stored['cats_items']     = self::cards();
			$stored['products_limit'] = 8;
			update_option( 'moon_options', $stored );
		}

		update_option( 'moon_sample_products_imported', time(), false );

		return array( 'created' => $created, 'skipped' => $skipped, 'failed' => $failed, 'total' => count( self::catalogue() ) );
	}

	/* ----------------------------------------------------------------------
	 * AJAX driver
	 * -------------------------------------------------------------------- */

	/**
	 * Run one import step.
	 */
	public static function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'دسترسی کافی ندارید.', 'moon-theme' ) ), 403 );
		}

		check_ajax_referer( 'moon_demo_import', 'nonce' );

		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			wp_send_json_error( array( 'message' => __( 'برای نصب دمو، ووکامرس باید فعال باشد.', 'moon-theme' ) ) );
		}

		$step    = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : 'prepare';
		$replace = ! empty( $_POST['replace'] );
		$reset   = ! empty( $_POST['reset_design'] );

		switch ( $step ) {
			case 'prepare':
				self::step_prepare( $replace, $reset );
				break;

			case 'products':
				self::step_products();
				break;

			case 'posts':
				self::step_posts();
				break;

			case 'finish':
				self::step_finish();
				break;

			default:
				wp_send_json_error( array( 'message' => __( 'مرحله ناشناخته است.', 'moon-theme' ) ) );
		}
	}

	/**
	 * Wipe the old content and prepare the store.
	 *
	 * @param bool $replace Delete the existing catalogue first.
	 * @param bool $reset   Restore the demo look as well.
	 */
	private static function step_prepare( $replace, $reset ) {
		if ( $replace ) {
			self::wipe();
		}

		self::store_options();
		self::ensure_pages();
		self::ensure_attributes();
		self::ensure_categories();

		if ( $reset ) {
			self::reset_design();
		}

		$total = count( self::catalogue() );

		update_option( self::STATE, array( 'index' => 0, 'total' => $total ), false );

		wp_send_json_success( array(
			'next'    => 'products',
			'done'    => 0,
			'total'   => $total,
			'message' => __( 'دسته‌بندی‌ها، برگه‌ها و تنظیمات فروشگاه آماده شد.', 'moon-theme' ),
		) );
	}

	/**
	 * Import the next batch of products.
	 */
	private static function step_products() {
		$state = get_option( self::STATE, array() );
		$index = isset( $state['index'] ) ? (int) $state['index'] : 0;
		$items = self::catalogue();
		$total = count( $items );
		$done  = 0;

		while ( $done < self::BATCH && $index < $total ) {
			self::create_product( $items[ $index ] );
			$index++;
			$done++;
		}

		update_option( self::STATE, array( 'index' => $index, 'total' => $total ), false );

		$finished = $index >= $total;

		wp_send_json_success( array(
			'next'    => $finished ? 'posts' : 'products',
			'done'    => $index,
			'total'   => $total,
			'message' => sprintf(
				/* translators: 1: imported, 2: total */
				__( 'محصولات: %1$s از %2$s', 'moon-theme' ),
				number_format_i18n( $index ),
				number_format_i18n( $total )
			),
		) );
	}

	/**
	 * Import the journal posts.
	 */
	private static function step_posts() {
		$created = 0;

		foreach ( self::journal() as $data ) {
			if ( get_page_by_path( $data['slug'], OBJECT, 'post' ) ) {
				continue;
			}

			$post_id = wp_insert_post( array(
				'post_title'   => $data['title'],
				'post_name'    => $data['slug'],
				'post_excerpt' => $data['excerpt'],
				'post_content' => '<p>' . $data['excerpt'] . '</p><p>این مقاله نمونه‌ای برای بررسی چیدمان مجله است. متن واقعی را از پیشخوان وردپرس جایگزین کنید.</p>',
				'post_status'  => 'publish',
				'post_type'    => 'post',
			) );

			$image_id = self::image( $data['image'], $data['title'] );

			if ( $post_id && ! is_wp_error( $post_id ) && $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}

			$created++;
		}

		wp_send_json_success( array(
			'next'    => 'finish',
			'done'    => count( self::catalogue() ),
			'total'   => count( self::catalogue() ),
			'message' => sprintf(
				/* translators: %s: number of posts */
				__( '%s مقاله در مجله منتشر شد.', 'moon-theme' ),
				number_format_i18n( $created )
			),
		) );
	}

	/**
	 * Menus, front page and the closing bookkeeping.
	 */
	private static function step_finish() {
		self::ensure_menu();

		$home = get_page_by_path( 'home' );

		if ( $home ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $home->ID );
		}

		flush_rewrite_rules();
		delete_option( self::STATE );
		update_option( 'moon_demo_imported', time(), false );

		$products = wp_count_posts( 'product' );
		$posts    = wp_count_posts( 'post' );

		wp_send_json_success( array(
			'next'     => '',
			'finished' => true,
			'done'     => 1,
			'total'    => 1,
			'counts'   => array(
				'products' => (int) $products->publish,
				'posts'    => (int) $posts->publish,
			),
			'message'  => __( 'سایت کامل بارگذاری شد. صفحه اصلی و فروشگاه آماده است.', 'moon-theme' ),
		) );
	}

	/* ----------------------------------------------------------------------
	 * Writers
	 * -------------------------------------------------------------------- */

	/**
	 * Delete the catalogue and posts so the demo replaces them cleanly.
	 */
	private static function wipe() {
		foreach ( array( 'product', 'product_variation', 'post', 'moon_rack', 'moon_outfit' ) as $type ) {
			$ids = get_posts( array(
				'post_type'      => $type,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			) );

			foreach ( $ids as $id ) {
				wp_delete_post( (int) $id, true );
			}
		}

		delete_option( self::STATE );
	}

	/**
	 * Store options the storefront expects (currency, country, checkout).
	 */
	private static function store_options() {
		update_option( 'woocommerce_currency', 'IRT' );
		update_option( 'woocommerce_currency_pos', 'right_space' );
		update_option( 'woocommerce_price_num_decimals', 0 );
		update_option( 'woocommerce_default_country', 'IR' );
		update_option( 'woocommerce_allowed_countries', 'specific' );
		update_option( 'woocommerce_specific_allowed_countries', array( 'IR' ) );
		update_option( 'woocommerce_ship_to_countries', '' );
		update_option( 'woocommerce_enable_guest_checkout', 'yes' );
		update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
		update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
		update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
		update_option( 'woocommerce_calc_taxes', 'no' );
		update_option( 'woocommerce_coming_soon', 'no' );
		update_option( 'woocommerce_enable_reviews', 'yes' );

		// A local gateway so the checkout works before a payment contract exists.
		$gateways            = (array) get_option( 'woocommerce_bacs_settings', array() );
		$gateways['enabled'] = 'yes';
		$gateways['title']   = 'پرداخت آزمایشی (انتقال بانکی)';
		update_option( 'woocommerce_bacs_settings', $gateways );

		update_option( 'blogdescription', 'MOON ULTIMATE — فروشگاه پوشاک لوکس' );
	}

	/**
	 * Create the global product attributes used for sizes.
	 */
    private static function ensure_attributes() {
        if ( ! function_exists( 'wc_create_attribute' ) ) {
            return;
        }

        $existing = array();
        foreach ( (array) wc_get_attribute_taxonomies() as $attribute ) {
            $existing[ $attribute->attribute_name ] = (int) $attribute->attribute_id;
        }

        foreach ( array( 'size' => 'سایز', 'color' => 'رنگ' ) as $slug => $label ) {
            if ( empty( $existing[ $slug ] ) ) {
                $created = wc_create_attribute( array(
                    'name' => $label,
                    'slug' => $slug,
                    'type' => 'select',
                    'order_by' => 'menu_order',
                    'has_archives' => false,
                ) );
                if ( ! is_wp_error( $created ) ) {
                    $existing[ $slug ] = (int) $created;
                }
            }
        }

        delete_transient( 'wc_attribute_taxonomies' );

        foreach ( array( 'pa_size' => 'سایز', 'pa_color' => 'رنگ' ) as $taxonomy => $label ) {
            if ( ! taxonomy_exists( $taxonomy ) ) {
                register_taxonomy( $taxonomy, array( 'product' ), array(
                    'hierarchical' => false,
                    'label' => $label,
                    'public' => false,
                    'show_ui' => false,
                    'query_var' => false,
                    'rewrite' => false,
                ) );
            }
        }

        foreach ( array( 'S', 'M', 'L', 'XL' ) as $size ) {
            if ( taxonomy_exists( 'pa_size' ) && ! term_exists( $size, 'pa_size' ) ) {
                wp_insert_term( $size, 'pa_size', array( 'slug' => strtolower( $size ) ) );
            }
        }

        $colors = array(
            'black' => 'مشکی', 'white' => 'سفید', 'beige' => 'بژ', 'grey' => 'خاکستری',
            'camel' => 'شتری', 'cream' => 'کرم', 'blue' => 'آبی روشن', 'denim' => 'آبی جین',
            'navy' => 'سرمه‌ای', 'olive' => 'زیتونی', 'ivory' => 'آیوری',
            'green' => 'سبز', 'pink' => 'صورتی', 'burgundy' => 'زرشکی',
            'brown' => 'قهوه‌ای', 'multicolor' => 'چندرنگ',
        );
        foreach ( $colors as $slug => $name ) {
            if ( taxonomy_exists( 'pa_color' ) && ! term_exists( $slug, 'pa_color' ) ) {
                wp_insert_term( $name, 'pa_color', array( 'slug' => $slug ) );
            }
        }
    }

	/**
	 * Create the demo categories (top level) and their thumbnails.
	 */
	private static function ensure_categories( $safe = false ) {
		foreach ( self::categories() as $slug => $data ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );

			$is_new = false;
			if ( ! $term ) {
				$created = wp_insert_term( $data[0], 'product_cat', array( 'slug' => $slug ) );

				if ( is_wp_error( $created ) ) {
					continue;
				}

				$term_id = (int) $created['term_id'];
				$is_new  = true;
			} else {
				$term_id = (int) $term->term_id;
			}

			if ( $data[2] && ( ! $safe || $is_new ) ) {
				$parent = get_term_by( 'slug', $data[2], 'product_cat' );

				if ( $parent ) {
					wp_update_term( $term_id, 'product_cat', array( 'parent' => (int) $parent->term_id ) );
				}
			}

			$image = self::image( $data[1], $data[0] );

			if ( $image && ( ! $safe || ! get_term_meta( $term_id, 'thumbnail_id', true ) ) ) {
				update_term_meta( $term_id, 'thumbnail_id', $image );
			}
		}
	}

	/**
	 * Rebuild the theme's base pages, front page and menus.
	 */
	private static function ensure_pages() {
		if ( function_exists( 'moon_run_auto_setup' ) ) {
			delete_option( 'moon_setup_version' );
			moon_run_auto_setup();
		}

		if ( ! get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}

		update_option( 'blogdescription', 'MOON ULTIMATE — فروشگاه پوشاک لوکس' );

		$home = get_page_by_path( 'home' );

		if ( $home ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $home->ID );
		}

		// Journal index: a page that lists the posts with the theme's blog layout.
		$journal = get_page_by_path( 'journal' );

		if ( ! $journal ) {
			$journal_id = wp_insert_post( array(
				'post_title'   => 'مجله',
				'post_name'    => 'journal',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			) );

			$journal = $journal_id && ! is_wp_error( $journal_id ) ? get_post( $journal_id ) : null;
		}

		if ( $journal ) {
			update_option( 'page_for_posts', (int) $journal->ID );
		}

		self::ensure_menu();
	}

	/**
	 * Add the demo collection links to the primary menu.
	 */
	private static function ensure_menu() {
		$menu = wp_get_nav_menu_object( 'منوی اصلی' );

		if ( $menu && ! is_wp_error( $menu ) ) {
			$existing = wp_get_nav_menu_items( $menu->term_id );
			$titles   = wp_list_pluck( (array) $existing, 'title' );

			$collections = array(
				'زنانه'           => 'women',
				'مردانه'          => 'men',
				'بچگانه و نوجوان' => 'kids',
				'شال و روسری'     => 'scarves',
				'جوراب'           => 'socks',
				'اکسسوری'         => 'accessories',
			);

			foreach ( $collections as $title => $slug ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );

				if ( ! $term || in_array( $title, $titles, true ) ) {
					continue;
				}

				wp_update_nav_menu_item( $menu->term_id, 0, array(
					'menu-item-title'     => $title,
					'menu-item-object'    => 'product_cat',
					'menu-item-object-id' => (int) $term->term_id,
					'menu-item-type'      => 'taxonomy',
					'menu-item-status'    => 'publish',
				) );
			}

			$journal = get_page_by_path( 'journal' );

			if ( $journal && ! in_array( 'مجله', $titles, true ) ) {
				wp_update_nav_menu_item( $menu->term_id, 0, array(
					'menu-item-title'     => 'مجله',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $journal->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
		}
	}

	/**
	 * One product with images and variants.
	 *
	 * @param array $data Product definition.
	 */
    private static function create_product( $data ) {
        if ( empty( $data['slug'] ) || empty( $data['title'] ) || ! class_exists( 'WC_Product_Simple' ) ) {
            return 'failed';
        }

        $existing_product = get_posts( array(
            'name' => sanitize_title( $data['slug'] ),
            'post_type' => 'product',
            'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
            'posts_per_page' => 1,
            'fields' => 'ids',
            'no_found_rows' => true,
            'suppress_filters' => true,
        ) );
        if ( $existing_product ) {
            return 'exists';
        }

        $sizes = isset( $data['sizes'] ) ? (array) $data['sizes'] : array();
        $product = ( 'variable' === $data['type'] && $sizes ) ? new WC_Product_Variable() : new WC_Product_Simple();
        $product->set_name( $data['title'] );
        $product->set_slug( $data['slug'] );
        $product->set_status( 'publish' );
        $product->set_catalog_visibility( 'visible' );
        $product->set_description( wp_kses_post( $data['desc'] ) );
        $product->set_short_description( sanitize_text_field( $data['short'] ) );
        $product->set_regular_price( (string) absint( $data['price'] ) );
        $product->set_manage_stock( true );
        $product->set_stock_quantity( 25 );
        $product->set_stock_status( 'instock' );
        $product->set_featured( ! empty( $data['featured'] ) );

        if ( ! empty( $data['sale'] ) && absint( $data['sale'] ) < absint( $data['price'] ) ) {
            $product->set_sale_price( (string) absint( $data['sale'] ) );
        }

        $sku_base = 'MOON-' . strtoupper( substr( md5( $data['slug'] ), 0, 8 ) );
        $sku = $sku_base;
        $suffix = 1;
        while ( function_exists( 'wc_get_product_id_by_sku' ) && wc_get_product_id_by_sku( $sku ) ) {
            $sku = $sku_base . '-' . $suffix;
            $suffix++;
        }
        $product->set_sku( $sku );

        if ( method_exists( $product, 'set_weight' ) && ! empty( $data['weight'] ) ) {
            $product->set_weight( (string) $data['weight'] );
        }

        $category_ids = array();
        foreach ( (array) $data['cats'] as $slug ) {
            $term = get_term_by( 'slug', $slug, 'product_cat' );
            if ( $term && ! is_wp_error( $term ) ) {
                $category_ids[] = (int) $term->term_id;
            }
        }
        $product->set_category_ids( array_values( array_unique( $category_ids ) ) );

        $image_id = self::image( $data['image'], $data['title'] );
        if ( $image_id ) {
            $product->set_image_id( $image_id );
        }
        $gallery_ids = array();
        foreach ( (array) $data['gallery'] as $file ) {
            $gallery_id = self::image( $file, $data['title'] );
            if ( $gallery_id ) {
                $gallery_ids[] = $gallery_id;
            }
        }
        if ( $gallery_ids ) {
            $product->set_gallery_image_ids( array_values( array_unique( $gallery_ids ) ) );
        }

        $attribute_ids = array();
        foreach ( (array) wc_get_attribute_taxonomies() as $attribute_taxonomy ) {
            $attribute_ids[ $attribute_taxonomy->attribute_name ] = (int) $attribute_taxonomy->attribute_id;
        }
        $attributes = array();

        if ( $sizes && ! empty( $attribute_ids['size'] ) && taxonomy_exists( 'pa_size' ) ) {
            $size_ids = array();
            foreach ( $sizes as $size ) {
                $term = get_term_by( 'name', $size, 'pa_size' );
                if ( ! $term ) {
                    $created = wp_insert_term( $size, 'pa_size', array( 'slug' => strtolower( $size ) ) );
                    $term = is_wp_error( $created ) ? null : get_term( (int) $created['term_id'], 'pa_size' );
                }
                if ( $term && ! is_wp_error( $term ) ) {
                    $size_ids[] = (int) $term->term_id;
                }
            }
            if ( $size_ids ) {
                $size_attribute = new WC_Product_Attribute();
                $size_attribute->set_id( $attribute_ids['size'] );
                $size_attribute->set_name( 'pa_size' );
                $size_attribute->set_options( $size_ids );
                $size_attribute->set_position( 0 );
                $size_attribute->set_visible( true );
                $size_attribute->set_variation( true );
                $attributes[] = $size_attribute;
            }
        }

        if ( ! empty( $data['color_slug'] ) && ! empty( $attribute_ids['color'] ) && taxonomy_exists( 'pa_color' ) ) {
            $color_term = get_term_by( 'slug', sanitize_title( $data['color_slug'] ), 'pa_color' );
            if ( $color_term && ! is_wp_error( $color_term ) ) {
                $color_attribute = new WC_Product_Attribute();
                $color_attribute->set_id( $attribute_ids['color'] );
                $color_attribute->set_name( 'pa_color' );
                $color_attribute->set_options( array( (int) $color_term->term_id ) );
                $color_attribute->set_position( count( $attributes ) );
                $color_attribute->set_visible( true );
                $color_attribute->set_variation( false );
                $attributes[] = $color_attribute;
            }
        }

        $specs = array(
            'جنس پارچه' => isset( $data['fabric'] ) ? $data['fabric'] : 'پارچه ترکیبی',
            'فرم لباس' => isset( $data['fit'] ) ? $data['fit'] : 'کلاسیک',
            'فصل پیشنهادی' => isset( $data['season'] ) ? $data['season'] : 'چهار فصل',
            'راهنمای نگهداری' => isset( $data['care'] ) ? $data['care'] : 'شست‌وشوی ملایم طبق برچسب لباس',
            'سایزبندی' => $sizes ? implode( '، ', $sizes ) : 'فری‌سایز',
        );
        foreach ( $specs as $label => $value ) {
            $attribute = new WC_Product_Attribute();
            $attribute->set_name( $label );
            $attribute->set_options( array( $value ) );
            $attribute->set_position( count( $attributes ) );
            $attribute->set_visible( true );
            $attribute->set_variation( false );
            $attributes[] = $attribute;
        }
        if ( $attributes ) {
            $product->set_attributes( $attributes );
        }

        $product_id = $product->save();
        if ( ! $product_id || is_wp_error( $product_id ) ) {
            return 'failed';
        }

        if ( ! empty( $data['color_slug'] ) && taxonomy_exists( 'pa_color' ) ) {
            wp_set_object_terms( $product_id, sanitize_title( $data['color_slug'] ), 'pa_color', false );
            update_post_meta( $product_id, '_moon_colorways', array( array(
                'name' => isset( $data['color'] ) ? $data['color'] : '',
                'hex' => isset( $data['color_hex'] ) ? $data['color_hex'] : '#999999',
                'image' => 0,
            ) ) );
        }
        update_post_meta( $product_id, '_moon_sample_product', 'yes' );
        update_post_meta( $product_id, '_moon_sample_specs', $specs );

        if ( 'variable' === $data['type'] && $sizes && taxonomy_exists( 'pa_size' ) ) {
            foreach ( $sizes as $size ) {
                $term = get_term_by( 'name', $size, 'pa_size' );
                if ( ! $term || is_wp_error( $term ) ) {
                    continue;
                }
                $variation = new WC_Product_Variation();
                $variation->set_parent_id( $product_id );
                $variation->set_attributes( array( 'pa_size' => $term->slug ) );
                $variation->set_regular_price( (string) absint( $data['price'] ) );
                $variation->set_sale_price( ! empty( $data['sale'] ) && absint( $data['sale'] ) < absint( $data['price'] ) ? (string) absint( $data['sale'] ) : '' );
                $variation->set_manage_stock( true );
                $variation->set_stock_quantity( 10 );
                $variation->set_stock_status( 'instock' );
                $variation->save();
            }
            WC_Product_Variable::sync( $product_id );
        }
        return 'created';
    }

	/**
	 * Restore the shipped demo look (settings + homepage sections).
	 */
	private static function reset_design() {
		if ( class_exists( 'Moon_Settings' ) ) {
			Moon_Settings::reset( 'homepage' );
		}

		delete_option( 'moon_sections' );
		delete_option( 'moon_sections_draft' );

		$stored = get_option( 'moon_options', array() );
		$stored = is_array( $stored ) ? $stored : array();

		$stored['cats_items']     = self::cards();
		$stored['products_limit'] = 8;

		update_option( 'moon_options', $stored );
	}

	/**
	 * Attachment id for a bundled theme photo (sideloaded once, then reused).
	 *
	 * @param string $file  File name in assets/images.
	 * @param string $title Media title.
	 * @return int
	 */
	private static function image( $file, $title ) {
		$path = get_template_directory() . '/assets/images/' . $file;

		if ( ! file_exists( $path ) ) {
			return 0;
		}

		$existing = get_posts( array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_moon_demo_file',
			'meta_value'     => $file,
		) );

		if ( $existing ) {
			return (int) $existing[0];
		}

		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// Sideload moves the file it is given, and the theme directory is mounted
		// read-only, so work on a copy in the temp directory.
		$copy = wp_tempnam( $file );
		copy( $path, $copy );

		$id = media_handle_sideload(
			array( 'name' => $file, 'tmp_name' => $copy ),
			0,
			$title
		);

		if ( is_wp_error( $id ) ) {
			return 0;
		}

		update_post_meta( $id, '_moon_demo_file', $file );

		return (int) $id;
	}
}
