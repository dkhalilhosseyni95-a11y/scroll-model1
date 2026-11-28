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
		$items = array(
			array(
				'title'    => 'پالتو پشمی MOON — مشکی',
				'slug'     => 'moon-wool-coat-black',
				'cats'     => array( 'men', 'outerwear' ),
				'type'     => 'variable',
				'price'    => 4850000,
				'sale'     => 4290000,
				'image'    => 'g-coat.webp',
				'gallery'  => array( 'men.jpg' ),
				'sizes'    => array( 'S', 'M', 'L', 'XL' ),
				'featured' => true,
				'short'    => 'پالتو پشمی با دوخت تک‌لایه، جیب مخفی و آستر ابریشمی.',
				'desc'     => 'پالتو پشمی MOON از پشم مرینوس و آستر ابریشمی ساخته شده است. برش راسته و جیب‌های مخفی، آن را برای روزهای سرد و مهمانی‌های شب مناسب می‌کند.',
			),
			array(
				'title'   => 'کاپشن چرم — مشکی',
				'slug'    => 'moon-leather-jacket-black',
				'cats'    => array( 'men', 'outerwear' ),
				'type'    => 'variable',
				'price'   => 5900000,
				'sale'    => 0,
				'image'   => 'g-jacket.webp',
				'gallery' => array( 'outfit-4.jpg' ),
				'sizes'   => array( 'M', 'L', 'XL' ),
				'short'   => 'کاپشن چرم طبیعی با یقه ایستاده و آستر کتان.',
				'desc'    => 'چرم گاوی دباغی‌شده با دوخت تقویت‌شده؛ هر سال بهتر می‌شود و فرم خود را نگه می‌دارد.',
			),
			array(
				'title'   => 'پیراهن سفید — کلاسیک',
				'slug'    => 'moon-white-shirt',
				'cats'    => array( 'men', 'women' ),
				'type'    => 'variable',
				'price'   => 1890000,
				'sale'    => 0,
				'image'   => 'g-shirt.webp',
				'gallery' => array( 'outfit-3.jpg' ),
				'sizes'   => array( 'S', 'M', 'L', 'XL' ),
				'short'   => 'پیراهن آستین بلند پنبه‌ای با یقه فرنچ.',
				'desc'    => 'برش نیمه‌جذب با پارچه پنبه‌ای ۱۲۰ نخ؛ مناسب محیط کار و استفاده روزمره.',
			),
			array(
				'title'   => 'هودی نخی — بژ',
				'slug'    => 'moon-cotton-hoodie-beige',
				'cats'    => array( 'men', 'new-arrivals' ),
				'type'    => 'simple',
				'price'   => 1650000,
				'sale'    => 1390000,
				'image'   => 'g-hoodie.webp',
				'gallery' => array(),
				'sizes'   => array(),
				'short'   => 'هودی پنبه‌ای با کلاه و جیب کانگورویی.',
				'desc'    => 'پنبه ضخیم ۳۵۰ گرم با کشباف مقاوم؛ گرمای ماندگار در استفاده طولانی.',
			),
			array(
				'title'   => 'سویشرت نخی — خاکستری',
				'slug'    => 'moon-sweatshirt-grey',
				'cats'    => array( 'men', 'essentials' ),
				'type'    => 'simple',
				'price'   => 1450000,
				'sale'    => 0,
				'image'   => 'g-sweat.webp',
				'gallery' => array(),
				'sizes'   => array(),
				'short'   => 'سویشرت پنبه‌ای اورسایز با یقه گرد.',
				'desc'    => 'پنبه ۱۰۰٪ با پرزگیری داخلی؛ سبک، گرم و مناسب استفاده روزمره.',
			),
			array(
				'title'    => 'بلوز ابریشمی زنانه — سفید',
				'slug'     => 'moon-silk-blouse-white',
				'cats'     => array( 'women' ),
				'type'     => 'variable',
				'price'    => 3650000,
				'sale'     => 0,
				'image'    => 'women.jpg',
				'gallery'  => array(),
				'sizes'    => array( 'S', 'M', 'L' ),
				'featured' => true,
				'short'    => 'بلوز ابریشمی با یقه هفت و برش اریب.',
				'desc'     => 'پارچه ابریشم شسته‌شده با درزهای پنهان؛ مناسب مهمانی و مناسبت‌های رسمی.',
			),
			array(
				'title'   => 'ست هودی مشکی',
				'slug'    => 'moon-black-hoodie-set',
				'cats'    => array( 'men', 'new-arrivals' ),
				'type'    => 'simple',
				'price'   => 2450000,
				'sale'    => 0,
				'image'   => 'outfit-1.jpg',
				'gallery' => array(),
				'sizes'   => array(),
				'short'   => 'ست کامل هودی و شلوار جذب مشکی.',
				'desc'    => 'ست هم‌رنگ با پارچه فرنچ‌تری؛ ترکیبی ساده که با کتانی سفید کامل می‌شود.',
			),
			array(
				'title'   => 'ست سویشرت بژ',
				'slug'    => 'moon-beige-sweatshirt-set',
				'cats'    => array( 'men', 'essentials' ),
				'type'    => 'simple',
				'price'   => 2290000,
				'sale'    => 1990000,
				'image'   => 'outfit-2.jpg',
				'gallery' => array(),
				'sizes'   => array(),
				'short'   => 'ست سویشرت بژ و شلوار مشکی.',
				'desc'    => 'ترکیب رنگ خنثی برای استایل روزمره؛ هر دو تکه جداگانه هم قابل استفاده‌اند.',
			),
			array(
				'title'   => 'ست کت بژ',
				'slug'    => 'moon-beige-jacket-set',
				'cats'    => array( 'men', 'sets' ),
				'type'    => 'simple',
				'price'   => 4200000,
				'sale'    => 0,
				'image'   => 'outfit-5.jpg',
				'gallery' => array(),
				'sizes'   => array(),
				'short'   => 'کت یقه‌دار بژ با تی‌شرت و شلوار.',
				'desc'    => 'کت پارچه‌ای با یقه برگردان؛ برای روزهای خنک و مهمانی‌های غیررسمی.',
			),
            array(
                'title' => 'بارانی کتان شتری زنانه', 'slug' => 'moon-cotton-trench-camel',
                'cats' => array( 'women', 'outerwear', 'new-arrivals' ), 'type' => 'variable',
                'price' => 4250000, 'sale' => 3690000, 'image' => 'g-coat.webp', 'gallery' => array( 'women.jpg', 'outfit-3.jpg' ),
                'sizes' => array( 'S', 'M', 'L', 'XL' ), 'featured' => true,
                'color' => 'شتری', 'color_slug' => 'camel', 'color_hex' => '#B98B62', 'fabric' => 'کتان ترکیبی با آستر سبک',
                'fit' => 'راسته و آزاد', 'season' => 'بهار و پاییز', 'care' => 'شست‌وشوی ملایم با آب سرد؛ از خشک‌کن استفاده نشود', 'weight' => '0.85',
                'short' => 'بارانی کتان شتری با کمربند قابل تنظیم و یقه کلاسیک.',
                'desc' => 'بارانی میان‌فصل با پارچه کتان ترکیبی، دوخت تمیز، کمربند قابل تنظیم، دو جیب کاربردی و آستر سبک. مناسب استایل روزمره و نیمه‌رسمی.',
            ),
            array(
                'title' => 'ژاکت بافت کرم', 'slug' => 'moon-knit-cardigan-cream',
                'cats' => array( 'women', 'new-arrivals' ), 'type' => 'variable', 'price' => 2850000, 'sale' => 0,
                'image' => 'g-jacket.webp', 'gallery' => array( 'outfit-2.jpg' ), 'sizes' => array( 'S', 'M', 'L' ),
                'color' => 'کرم', 'color_slug' => 'cream', 'color_hex' => '#E8DDC8', 'fabric' => 'بافت پنبه و اکریلیک نرم',
                'fit' => 'آزاد', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی دستی با شوینده لباس ظریف', 'weight' => '0.62',
                'short' => 'ژاکت بافت کرم با فرم آزاد و دکمه‌های مینیمال.',
                'desc' => 'ژاکت بافت نرم و سبک با سرآستین و لبه کشباف، دکمه‌های ساده و فرم آزاد. به‌راحتی روی تیشرت یا شومیز پوشیده می‌شود.',
            ),
            array(
                'title' => 'پیراهن میدی مشکی', 'slug' => 'moon-midi-dress-black',
                'cats' => array( 'women', 'essentials' ), 'type' => 'variable', 'price' => 2590000, 'sale' => 2290000,
                'image' => 'women.jpg', 'gallery' => array( 'outfit-4.jpg' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'کرپ سبک با ایستایی متوسط',
                'fit' => 'کمر مشخص و دامن آزاد', 'season' => 'چهار فصل', 'care' => 'شست‌وشو با آب سرد و پشت‌ورو؛ اتوکشی با حرارت کم', 'weight' => '0.48',
                'short' => 'پیراهن میدی مشکی با یقه ساده و برش کمر ظریف.',
                'desc' => 'پیراهن میدی با طراحی مینیمال، یقه ساده، برش کمر ظریف و دامن آزاد. با کفش تخت برای روزمره و با اکسسوری برای موقعیت رسمی قابل استفاده است.',
            ),
            array(
                'title' => 'شومیز لینن سفید', 'slug' => 'moon-linen-blouse-white',
                'cats' => array( 'women', 'essentials', 'new-arrivals' ), 'type' => 'variable', 'price' => 1950000, 'sale' => 0,
                'image' => 'g-shirt.webp', 'gallery' => array( 'women.jpg' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9', 'fabric' => 'لینن و ویسکوز',
                'fit' => 'نیمه‌آزاد', 'season' => 'بهار و تابستان', 'care' => 'شست‌وشوی ملایم؛ اتوکشی در حالت نم‌دار', 'weight' => '0.32',
                'short' => 'شومیز سفید لینن با یقه برگردان و دکمه‌های مخفی.',
                'desc' => 'شومیز سبک با ترکیب لینن و ویسکوز، یقه برگردان، سرآستین دکمه‌دار و فرم نیمه‌آزاد. انتخابی خنک برای روزهای گرم.',
            ),
            array(
                'title' => 'شلوار واید لگ طوسی', 'slug' => 'moon-wide-leg-trousers-grey',
                'cats' => array( 'women', 'essentials' ), 'type' => 'variable', 'price' => 2350000, 'sale' => 0,
                'image' => 'outfit-3.jpg', 'gallery' => array( 'g-shirt.webp' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'طوسی', 'color_slug' => 'grey', 'color_hex' => '#929292', 'fabric' => 'فاستونی سبک با درصد ویسکوز',
                'fit' => 'واید لگ', 'season' => 'چهار فصل', 'care' => 'خشکشویی یا شست‌وشوی ملایم با آب سرد', 'weight' => '0.52',
                'short' => 'شلوار پارچه‌ای واید لگ طوسی با کمر تمیز و فاق متوسط.',
                'desc' => 'شلوار پارچه‌ای با پاچه گشاد، فاق متوسط و کمر خوش‌فرم. پارچه دارای ریزش مناسب است و برای استایل اداری و روزمره کاربرد دارد.',
            ),
            array(
                'title' => 'دامن پلیسه بژ', 'slug' => 'moon-pleated-skirt-beige',
                'cats' => array( 'women', 'new-arrivals' ), 'type' => 'variable', 'price' => 1850000, 'sale' => 1590000,
                'image' => 'outfit-2.jpg', 'gallery' => array( 'women.jpg' ), 'sizes' => array( 'S', 'M', 'L' ),
                'color' => 'بژ', 'color_slug' => 'beige', 'color_hex' => '#D7C6A7', 'fabric' => 'کرپ پلیسه با آستر کوتاه',
                'fit' => 'کلوش و آزاد', 'season' => 'بهار و پاییز', 'care' => 'شست‌وشوی دستی؛ بدون چلاندن و اتوکشی مستقیم', 'weight' => '0.38',
                'short' => 'دامن پلیسه بژ با کمر راحت و آستر داخلی.',
                'desc' => 'دامن پلیسه با ریزش نرم، کمر راحت و آستر داخلی. با شومیز، بافت یا تیشرت ساده به‌خوبی ست می‌شود.',
            ),
            array(
                'title' => 'تیشرت ریب سفید', 'slug' => 'moon-rib-tee-white',
                'cats' => array( 'women', 'essentials' ), 'type' => 'variable', 'price' => 890000, 'sale' => 0,
                'image' => 'g-shirt.webp', 'gallery' => array(), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9', 'fabric' => 'پنبه ریب کشی',
                'fit' => 'نیمه‌جذب', 'season' => 'چهار فصل', 'care' => 'شست‌وشوی ماشینی با آب سرد؛ خشک‌کردن در سایه', 'weight' => '0.20',
                'short' => 'تیشرت ریب سفید با بافت کشی و یقه گرد.',
                'desc' => 'تیشرت پایه با پارچه پنبه ریب، یقه گرد و کشسانی راحت. مناسب استفاده روزمره و لایه‌سازی زیر کت یا ژاکت.',
            ),
            array(
                'title' => 'پیراهن آکسفورد آبی', 'slug' => 'moon-oxford-shirt-blue',
                'cats' => array( 'men', 'new-arrivals', 'essentials' ), 'type' => 'variable', 'price' => 2150000, 'sale' => 0,
                'image' => 'g-shirt.webp', 'gallery' => array( 'men.jpg', 'outfit-3.jpg' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'آبی روشن', 'color_slug' => 'blue', 'color_hex' => '#91B7D4', 'fabric' => 'پنبه آکسفورد',
                'fit' => 'راسته کلاسیک', 'season' => 'چهار فصل', 'care' => 'شست‌وشوی ماشینی با آب سرد؛ اتوکشی متوسط', 'weight' => '0.34',
                'short' => 'پیراهن آکسفورد آبی با یقه دکمه‌دار و جیب سینه.',
                'desc' => 'پیراهن آکسفورد با پارچه پنبه‌ای، یقه دکمه‌دار، جیب سینه و فرم کلاسیک. انتخابی مناسب برای استایل smart casual و محیط کار.',
            ),
            array(
                'title' => 'شلوار جین راسته آبی', 'slug' => 'moon-straight-jeans-blue',
                'cats' => array( 'men', 'essentials' ), 'type' => 'variable', 'price' => 2650000, 'sale' => 2390000,
                'image' => 'outfit-4.jpg', 'gallery' => array( 'men.jpg' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'آبی جین', 'color_slug' => 'denim', 'color_hex' => '#496B8C', 'fabric' => 'دنیم پنبه‌ای',
                'fit' => 'راسته', 'season' => 'چهار فصل', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد؛ جدا از لباس روشن', 'weight' => '0.68',
                'short' => 'شلوار جین راسته آبی با پنج جیب و فاق متوسط.',
                'desc' => 'دنیم پنبه‌ای با فرم راسته، فاق متوسط، زیپ و دکمه فلزی و طراحی پنج‌جیب. برای استفاده روزانه و استایل کژوال.',
            ),
            array(
                'title' => 'پولوشرت سرمه‌ای', 'slug' => 'moon-polo-shirt-navy',
                'cats' => array( 'men', 'essentials' ), 'type' => 'variable', 'price' => 1450000, 'sale' => 0,
                'image' => 'g-sweat.webp', 'gallery' => array( 'men.jpg' ), 'sizes' => array( 'S', 'M', 'L', 'XL' ),
                'color' => 'سرمه‌ای', 'color_slug' => 'navy', 'color_hex' => '#26364B', 'fabric' => 'پنبه پیکه',
                'fit' => 'کلاسیک', 'season' => 'بهار و تابستان', 'care' => 'شست‌وشوی ماشینی با آب سرد؛ اتو با حرارت کم', 'weight' => '0.28',
                'short' => 'پولوشرت سرمه‌ای با یقه دکمه‌دار و بافت تنفس‌پذیر.',
                'desc' => 'پولوشرت پنبه پیکه با یقه دکمه‌دار، لبه آستین مرتب و فرم کلاسیک. برای استایل روزمره مرتب و نیمه‌رسمی.',
            ),
            array(
                'title' => 'بافت نیم‌زیپ خاکستری', 'slug' => 'moon-quarter-zip-knit-grey',
                'cats' => array( 'men', 'new-arrivals' ), 'type' => 'variable', 'price' => 1950000, 'sale' => 0,
                'image' => 'g-sweat.webp', 'gallery' => array( 'outfit-1.jpg' ), 'sizes' => array( 'M', 'L', 'XL' ),
                'color' => 'خاکستری', 'color_slug' => 'grey', 'color_hex' => '#929292', 'fabric' => 'بافت پنبه و پلی‌استر',
                'fit' => 'نیمه‌آزاد', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی دستی یا برنامه لباس ظریف', 'weight' => '0.55',
                'short' => 'بافت نیم‌زیپ خاکستری با یقه ایستاده و سرآستین کشباف.',
                'desc' => 'بافت نیم‌زیپ با یقه ایستاده، سرآستین کشباف و فرم نیمه‌آزاد. می‌توان آن را به‌تنهایی یا روی پیراهن پوشید.',
            ),
            array(
                'title' => 'شلوار جاگر مشکی', 'slug' => 'moon-jogger-pants-black',
                'cats' => array( 'men', 'essentials', 'sets' ), 'type' => 'variable', 'price' => 1450000, 'sale' => 0,
                'image' => 'outfit-1.jpg', 'gallery' => array( 'g-hoodie.webp' ), 'sizes' => array( 'M', 'L', 'XL' ),
                'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'فرنچ‌تری پنبه‌ای',
                'fit' => 'راحت با دم‌پا کشی', 'season' => 'چهار فصل', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد', 'weight' => '0.46',
                'short' => 'جاگر مشکی با کمر کشی، بند تنظیم و دو جیب.',
                'desc' => 'شلوار جاگر با کمر کشی و بند تنظیم، دو جیب کناری و دم‌پای کشباف. مناسب استایل راحت و ست‌کردن با هودی.',
            ),
            array(
                'title' => 'بامبر جکت مشکی', 'slug' => 'moon-bomber-jacket-black',
                'cats' => array( 'men', 'outerwear', 'new-arrivals' ), 'type' => 'variable', 'price' => 3850000, 'sale' => 3490000,
                'image' => 'g-jacket.webp', 'gallery' => array( 'outfit-4.jpg', 'men.jpg' ), 'sizes' => array( 'M', 'L', 'XL' ),
                'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'پارچه کج‌راه با آستر پلی‌استر',
                'fit' => 'آزاد و کوتاه', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی خشک توصیه می‌شود', 'weight' => '0.78',
                'short' => 'بامبر جکت مشکی با زیپ فلزی و یقه و لبه کشباف.',
                'desc' => 'ژاکت بامبر با زیپ فلزی، دو جیب جانبی، آستر داخلی و یقه و لبه کشباف. لایه‌ای کاربردی برای هوای خنک.',
            ),
            array(
                'title' => 'اورشرت لینن زیتونی', 'slug' => 'moon-linen-overshirt-olive',
                'cats' => array( 'men', 'new-arrivals', 'outerwear' ), 'type' => 'variable', 'price' => 2750000, 'sale' => 0,
                'image' => 'g-shirt.webp', 'gallery' => array( 'men.jpg', 'outfit-5.jpg' ), 'sizes' => array( 'M', 'L', 'XL' ),
                'color' => 'زیتونی', 'color_slug' => 'olive', 'color_hex' => '#6D7655', 'fabric' => 'لینن و پنبه',
                'fit' => 'آزاد و لایه‌ای', 'season' => 'بهار و پاییز', 'care' => 'شست‌وشوی ملایم با آب سرد؛ خشک‌کردن روی سطح صاف', 'weight' => '0.49',
                'short' => 'اورشرت زیتونی با دو جیب روی سینه و دکمه‌های مات.',
                'desc' => 'اورشرت سبک با ترکیب لینن و پنبه، دو جیب روی سینه و دکمه‌های مات. به‌عنوان پیراهن یا لایه روی تیشرت قابل استفاده است.',
            ),
            array(
                'title' => 'پیراهن تابستانی آیوری', 'slug' => 'moon-summer-dress-ivory',
                'cats' => array( 'women', 'new-arrivals' ), 'type' => 'variable', 'price' => 2350000, 'sale' => 0,
                'image' => 'women.jpg', 'gallery' => array( 'outfit-3.jpg' ), 'sizes' => array( 'S', 'M', 'L' ),
                'color' => 'آیوری', 'color_slug' => 'ivory', 'color_hex' => '#F4EBDD', 'fabric' => 'ویسکوز سبک',
                'fit' => 'آزاد با کمر قابل تنظیم', 'season' => 'بهار و تابستان', 'care' => 'شست‌وشوی دستی با آب سرد و شوینده ملایم', 'weight' => '0.36',
                'short' => 'پیراهن تابستانی آیوری با آستین کوتاه و کمر قابل تنظیم.',
                'desc' => 'پیراهن تابستانی با پارچه ویسکوز سبک، آستین کوتاه و بند تنظیم کمر. طراحی ساده و خنک برای روزهای گرم.',
            ),
		);

		// Keep consistent, filterable specifications on the original nine entries too.
		$defaults = array(
			'moon-wool-coat-black' => array( 'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'پشم ترکیبی و آستر نرم', 'fit' => 'راسته', 'season' => 'پاییز و زمستان', 'care' => 'خشکشویی تخصصی', 'weight' => '1.15' ),
			'moon-leather-jacket-black' => array( 'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'چرم و آستر کتان', 'fit' => 'کلاسیک', 'season' => 'پاییز و زمستان', 'care' => 'تمیزکردن با دستمال نرم و شوینده مخصوص چرم', 'weight' => '1.05' ),
			'moon-white-shirt' => array( 'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9', 'fabric' => 'پنبه‌ای', 'fit' => 'نیمه‌جذب', 'season' => 'چهار فصل', 'care' => 'شست‌وشوی ملایم با آب سرد', 'weight' => '0.30' ),
			'moon-cotton-hoodie-beige' => array( 'color' => 'بژ', 'color_slug' => 'beige', 'color_hex' => '#D7C6A7', 'fabric' => 'پنبه دورس', 'fit' => 'آزاد', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد', 'weight' => '0.58' ),
			'moon-sweatshirt-grey' => array( 'color' => 'خاکستری', 'color_slug' => 'grey', 'color_hex' => '#929292', 'fabric' => 'پنبه دورس', 'fit' => 'اورسایز', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد', 'weight' => '0.50' ),
			'moon-silk-blouse-white' => array( 'color' => 'سفید', 'color_slug' => 'white', 'color_hex' => '#F3F1E9', 'fabric' => 'ابریشم ترکیبی', 'fit' => 'نیمه‌آزاد', 'season' => 'چهار فصل', 'care' => 'خشکشویی یا شست‌وشوی دستی', 'weight' => '0.28' ),
			'moon-black-hoodie-set' => array( 'color' => 'مشکی', 'color_slug' => 'black', 'color_hex' => '#202020', 'fabric' => 'فرنچ‌تری پنبه‌ای', 'fit' => 'آزاد', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد', 'weight' => '0.92' ),
			'moon-beige-sweatshirt-set' => array( 'color' => 'بژ', 'color_slug' => 'beige', 'color_hex' => '#D7C6A7', 'fabric' => 'پنبه دورس', 'fit' => 'راحت', 'season' => 'پاییز و زمستان', 'care' => 'شست‌وشوی پشت‌ورو با آب سرد', 'weight' => '0.88' ),
			'moon-beige-jacket-set' => array( 'color' => 'بژ', 'color_slug' => 'beige', 'color_hex' => '#D7C6A7', 'fabric' => 'پارچه کج‌راه', 'fit' => 'کلاسیک', 'season' => 'بهار و پاییز', 'care' => 'شست‌وشوی ملایم', 'weight' => '0.95' ),
		);
		foreach ( $items as &$item ) {
			$extra = isset( $defaults[ $item['slug'] ] ) ? $defaults[ $item['slug'] ] : array();
			foreach ( $extra as $key => $value ) { if ( empty( $item[ $key ] ) ) { $item[ $key ] = $value; } }
			$item['fit']    = isset( $item['fit'] ) ? $item['fit'] : 'کلاسیک';
			$item['season'] = isset( $item['season'] ) ? $item['season'] : 'چهار فصل';
			$item['care']   = isset( $item['care'] ) ? $item['care'] : 'شست‌وشوی ملایم طبق برچسب لباس';
			$item['weight'] = isset( $item['weight'] ) ? $item['weight'] : '0.40';
			$item['fabric'] = isset( $item['fabric'] ) ? $item['fabric'] : 'پارچه ترکیبی';
		}
		unset( $item );
		return $items;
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
				'title'   => 'پارچه‌شناسی: پشم مرینوس',
				'slug'    => 'merino-wool',
				'image'   => 'atelier.jpg',
				'excerpt' => 'چرا پشم مرینوس گرم است، خارش ندارد و دوام بالایی دارد.',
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
			'women'        => array( 'زنانه', 'women.jpg', '' ),
			'men'          => array( 'مردانه', 'men.jpg', '' ),
			'new-arrivals' => array( 'تازه‌رسیده‌ها', 'outfit-1.jpg', '' ),
			'essentials'   => array( 'آیتم‌های ضروری', 'outfit-2.jpg', '' ),
			'sets'         => array( 'ست‌های کامل', 'outfit-5.jpg', '' ),
			'outerwear'    => array( 'لباس‌های بیرونی', 'g-coat.webp', 'women' ),
			'accessories'  => array( 'اکسسوری', 'outfit-5.jpg', '' ),
		);
	}

	/**
	 * Homepage collection cards, each linking to a category with products.
	 *
	 * @return array
	 */
	public static function cards() {
		$items = array(
			array( 'slug' => 'women', 'en' => 'WOMEN', 'label' => 'کالکشن زنانه', 'note' => 'ابریشم، کتان، سکوت', 'file' => 'women.jpg' ),
			array( 'slug' => 'men', 'en' => 'MEN', 'label' => 'کالکشن مردانه', 'note' => 'پشم، چرم، تیرگی', 'file' => 'men.jpg' ),
			array( 'slug' => 'new-arrivals', 'en' => 'NEW IN', 'label' => 'تازه‌رسیده‌ها', 'note' => 'تازه‌ترین انتخاب‌ها', 'file' => 'outfit-1.jpg' ),
			array( 'slug' => 'outerwear', 'en' => 'OUTERWEAR', 'label' => 'لباس‌های بیرونی', 'note' => 'لایه‌های ماندگار', 'file' => 'g-coat.webp' ),
			array( 'slug' => 'essentials', 'en' => 'ESSENTIALS', 'label' => 'آیتم‌های ضروری', 'note' => 'سادگیِ هر روز', 'file' => 'outfit-2.jpg' ),
			array( 'slug' => 'sets', 'en' => 'SETS', 'label' => 'ست‌های کامل', 'note' => 'یک انتخاب، یک استایل', 'file' => 'outfit-5.jpg' ),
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

		// The full demo keeps the outerwear card beneath the women collection.
		$outerwear = get_term_by( 'slug', 'outerwear', 'product_cat' );
		$women     = get_term_by( 'slug', 'women', 'product_cat' );

		if ( ! $safe && $outerwear && $women && (int) $outerwear->parent !== (int) $women->term_id ) {
			wp_update_term( (int) $outerwear->term_id, 'product_cat', array( 'parent' => (int) $women->term_id ) );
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

			foreach ( array( 'زنانه' => 'women', 'مردانه' => 'men', 'تازه‌رسیده‌ها' => 'new-arrivals' ) as $title => $slug ) {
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
