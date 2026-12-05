<?php
/**
 * Theme helpers and default content.
 *
 * The theme keeps a complete set of defaults so the site renders correctly even
 * when the MOON Core companion plugin is not active.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every stored setting and its default value.
 *
 * @return array
 */
function moon_option_defaults() {
	$defaults = array(
		// Brand.
		'brand_name'           => '',
		'brand_tagline'        => '',
		'logo_id'              => 0,
		'accent'               => '',
		'font_display'         => 'serif',
		'type_scale'           => '100',

		// Mobile behaviour.
		'hero_mobile_min_height' => 640,
		'mobile_hide_scrollstory' => 0,

		// Header.
		'header_search'        => 1,
		'header_account'       => 1,
		'header_wishlist'      => 1,
		'header_theme_toggle'  => 1,
		'header_sticky'        => 1,
		'header_menu'          => 0,

		// Footer.
		'footer_about'         => 'پوشاک لوکس زنانه و مردانه؛ ساخته‌شده برای زمان.',
		'footer_instagram'     => '',
		'footer_telegram'      => '',
		'contact_phone'        => '',
		'contact_email'        => '',
		'contact_whatsapp'     => '',
		'contact_hours'        => '',
		'contact_address'      => '',
		'footer_copyright'     => '© ۲۰۲۶ MOON — تمامی حقوق محفوظ است.',
		'footer_cities'        => '',
		'footer_col1'          => "زنانه|#\nمردانه|#\nکالکشن جدید|#\nاکسسوری|#",
		'footer_col2'          => "راهنمای سایز|#\nارسال و بازگشت|#\nپیگیری سفارش|#\nسوالات متداول|#",
		'footer_col3'          => "داستان ما|#\nتماس با ما|#\nقوانین و مقررات|#\nحریم خصوصی|#",

		// Newsletter.
		'news_eyebrow'         => 'The Moon Letter',
		'news_title'           => 'اولین نفری باشید که کالکشن بعدی را می‌بیند.',
		'news_note'            => 'ممنون! به زودی خبرتان می‌کنیم.',

		// Homepage journal.
		'home_blog_enabled'    => 1,
		'home_blog_title'      => 'از مجله مون',
		'home_blog_count'      => 3,

		// Hero.
		'hero_mode'            => 'outfits',
		'hero_eyebrow'         => 'MOON / New Collection',
		'hero_title_1'         => 'استایل متفاوت،',
		'hero_title_2'         => 'انتخابی فراتر از زمان',
		'hero_desc'            => 'لباس‌هایی برای کسانی که به جزئیات اهمیت می‌دهند.',
		'hero_btn1_text'       => 'مشاهده کالکشن زنانه',
		'hero_btn1_url'        => '',
		'hero_btn2_text'       => 'مشاهده کالکشن مردانه',
		'hero_btn2_url'        => '',
		'hero_image_id'        => 0,
		'hero_mobile_image_id' => 0,
		'hero_slide2_mobile_image_id' => 0,
		'hero_slide3_mobile_image_id' => 0,
		'hero_image_fit'       => 'cover',
		'hero_mobile_layout'   => 'image-top',
		'hero_mobile_fit'      => 'cover',
		'hero_mobile_position' => 'center',
		'hero_mobile_height'   => 460,
		'hero_height_desktop'  => 0,
		'hero_overlay_color'   => '#000000',
		'hero_overlay_opacity' => 35,
		'hero_text_color'      => '',
		'hero_align'           => 'start',
		'hero_animation'       => 1,
		'cats_mobile_image_fit'=> 'cover',
		'campaign_mobile_image_fit' => 'cover',
		'story_mobile_image_fit' => 'contain',
		'product_card_image_fit' => 'cover',
		'product_gallery_image_fit' => 'contain',
		'journal_image_fit' => 'cover',
		'content_image_fit' => 'natural',
		'hero_image_position'  => 'center',
		'cats_image_position'  => 'center',
		'campaign_image_position' => 'center',
		'story_image_position' => 'center',
		'image_fit'            => 'cover',
		'layout_card_style'    => 'flat',

		// Categories.
		'cat1_en'              => 'WOMEN',
		'cat1_label'           => 'کالکشن زنانه',
		'cat1_note'            => 'ابریشم، کتان، سکوت',
		'cat1_url'             => '',
		'cat1_image_id'        => 0,
		'cat2_en'              => 'MEN',
		'cat2_label'           => 'کالکشن مردانه',
		'cat2_note'            => 'پشم، چرم، تیرگی',
		'cat2_url'             => '',
		'cat2_image_id'        => 0,

		// Rack.
		'rack_eyebrow'         => 'The Rack — 01',
		'rack_title'           => 'یک لباس را از رگال بردارید',
		'rack_desc'            => 'روی هر لباس کلیک کنید تا از رگال جدا شود و جزئیاتش را از نزدیک ببینید.',
		'rack_note'            => 'قیمت نمایشی است',
		'rack_image_fit'       => 'contain',

		// Studio.
		'studio_eyebrow'       => 'Fitting Room — 02',
		'studio_title'         => 'استودیو استایل؛ لباس را عوض کنید، نه مدل را',
		'studio_cta'           => 'مشاهده این استایل',
		'studio_image_fit'     => 'contain',
		'cats_image_fit'       => 'cover',

		// Products.
		'products_eyebrow'     => 'Latest — 03',
		'products_title'       => 'تازه‌ترین‌های کالکشن',
		'products_note'        => '',
		'products_source'      => 'recent',
		'products_limit'       => 8,

		// Campaign.
		'campaign_eyebrow'     => 'Campaign — Desert Light',
		'campaign_title'       => 'Golden Hour',
		'campaign_text'        => 'کالکشن «نور صحرا»؛ ترکیبی از رنگ‌های خاکی، برش‌های آزاد و سکوت غروب.',
		'campaign_btn_text'    => 'کشف کمپین',
		'campaign_btn_url'     => '',
		'campaign_image_id'    => 0,
		'campaign_mobile_image_id' => 0,
		'campaign_image_fit'   => 'cover',

		// Brand story.
		'story_eyebrow'        => 'Our Story',
		'story_title'          => 'ماه همیشه همان است؛',
		'story_title_2'        => 'فقط نورش تغییر می‌کند.',
		'story_text'           => 'MOON از دل یک آتلیه کوچک متولد شد؛ جایی که هر لباس با دست برش می‌خورد و هر درز معنایی داشت. امروز همان دقت را در کالکشن‌هایی می‌بینید که برای زمان ساخته شده‌اند، نه برای فصل.',
		'story_image_id'       => 0,
		'story_mobile_image_id' => 0,
		'story_image_fit'      => 'cover',
		'story_year'           => '2014',
		'story_year_note'      => 'آغاز در یک آتلیه کوچک',

		// Scroll story.
		'scene1_eyebrow'       => 'Chapter I — Craft',
		'scene1_text'          => 'همه‌چیز از یک برش آغاز می‌شود',
		'scene1_image_id'      => 0,
		'scene2_eyebrow'       => 'Chapter II — Form',
		'scene2_text'          => 'فرم، سکوتی است که دیده می‌شود',
		'scene2_image_id'      => 0,
		'scene3_eyebrow'       => 'Chapter III — Night',
		'scene3_text'          => 'برای شب‌هایی که به یاد می‌مانند',
		'scene3_image_id'      => 0,

		// Testimonials.
		'quote1_text'          => 'کیفیت پارچه و دوخت پالتو واقعاً فراتر از انتظارم بود. هر بار که می‌پوشمش حس خاصی دارد.',
		'quote1_name'          => 'سارا م.',
		'quote1_city'          => 'تهران',
		'quote2_text'          => 'بسته‌بندی، ارسال و حتی کارت دست‌نویس داخل جعبه؛ همه‌چیز حس یک برند لوکس واقعی را داشت.',
		'quote2_name'          => 'امیر ر.',
		'quote2_city'          => 'اصفهان',
		'quote3_text'          => 'استودیو استایل سایت کمکم کرد قبل از خرید، ست کامل را تصور کنم. انتخاب برایم راحت شد.',
		'quote3_name'          => 'نیلوفر ک.',
		'quote3_city'          => 'شیراز',
	);

	// Four service benefits below the brand story.
	$benefits = array(
		1 => array( 'کیفیت ممتاز', 'پارچه‌های منتخب و دوخت دقیق', 'gem' ),
		2 => array( 'پرداخت امن', 'درگاه‌های معتبر و رمزنگاری‌شده', 'shield-check' ),
		3 => array( 'ارسال سریع', 'تحویل در تهران طی ۲۴ ساعت', 'truck' ),
		4 => array( 'پشتیبانی', 'همراه شما، هر روز هفته', 'headphones' ),
	);

	foreach ( $benefits as $index => $benefit ) {
		$defaults[ 'benefit' . $index . '_title' ] = $benefit[0];
		$defaults[ 'benefit' . $index . '_desc' ]  = $benefit[1];
		$defaults[ 'benefit' . $index . '_icon' ]  = $benefit[2];
	}

	return apply_filters( 'moon_option_defaults', $defaults );
}

/**
 * Read a theme option.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback used when the stored value is empty.
 * @return mixed
 */
function moon_opt( $key, $default = null ) {
	static $options = null;

	if ( null === $options ) {
		$stored  = get_option( 'moon_options', array() );
		$options = wp_parse_args( is_array( $stored ) ? $stored : array(), moon_option_defaults() );
	}

	$value = isset( $options[ $key ] ) ? $options[ $key ] : '';

	if ( null !== $default && ( '' === $value || null === $value ) ) {
		return $default;
	}

	return $value;
}

/**
 * Rows of a repeatable setting (a list the panel can add to and remove from).
 *
 * Rows are stored as an array of key => value maps; a JSON string is accepted
 * too so an imported snapshot keeps working.
 *
 * @param string $key      Option key.
 * @param array  $fallback Rows used when nothing is stored.
 * @return array
 */
function moon_rows( $key, $fallback = array() ) {
	$raw = class_exists( 'Moon_Settings' ) ? Moon_Settings::get( $key ) : moon_opt( $key );

	if ( is_string( $raw ) && '' !== $raw ) {
		$decoded = json_decode( $raw, true );
		$raw     = is_array( $decoded ) ? $decoded : array();
	}

	if ( is_array( $raw ) && ! empty( $raw ) ) {
		return array_values( array_filter( $raw, 'is_array' ) );
	}

	return $fallback;
}

/**
 * Latin label for a category card, derived from the real term slug.
 *
 * @param string $slug Term slug.
 * @return string
 */
function moon_latin_label( $slug ) {
	return strtoupper( str_replace( array( '-', '_' ), ' ', (string) $slug ) );
}

/**
 * Image URL for a product category: the term thumbnail first, then the first
 * published product image, then the WooCommerce placeholder.
 *
 * @param int    $term_id Category term ID.
 * @param string $size    Image size.
 * @return string
 */
function moon_category_image_url( $term_id, $size = 'moon-card' ) {
	$term_id = (int) $term_id;

	if ( $term_id ) {
		$thumb = (int) get_term_meta( $term_id, 'thumbnail_id', true );

		if ( $thumb ) {
			$url = wp_get_attachment_image_url( $thumb, $size );

			if ( $url ) {
				return $url;
			}
		}

		$products = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $term_id,
				),
			),
		) );

		if ( $products ) {
			$image_id = (int) get_post_thumbnail_id( (int) $products[0] );

			if ( $image_id ) {
				$url = wp_get_attachment_image_url( $image_id, $size );

				if ( $url ) {
					return $url;
				}
			}
		}
	}

	return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( $size ) : '';
}

/**
 * Homepage collection cards built from the real WooCommerce category tree.
 *
 * @param int $limit Maximum number of top-level categories.
 * @return array
 */
function moon_woo_category_cards( $limit = 6 ) {
	if ( ! moon_is_woo() || ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
		'number'     => max( 1, (int) $limit ),
	) );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	$cards = array();

	foreach ( $terms as $term ) {
		$url = get_term_link( $term );

		if ( is_wp_error( $url ) ) {
			continue;
		}

		$note = wp_trim_words( wp_strip_all_tags( $term->description ), 8, '…' );

		// Seeded descriptions often repeat the category name; keep the note clean.
		if ( $note && 0 === strpos( $note, $term->name ) ) {
			$note = trim( ltrim( substr( $note, strlen( $term->name ) ), " \t\n\r\0\x0B—–-:" ) );
		}

		$cards[] = array(
			'term_id' => (int) $term->term_id,
			'label'   => $term->name,
			'en'      => moon_latin_label( $term->slug ),
			'note'    => $note,
			'count'   => (int) $term->count,
			'url'     => $url,
			'image'   => 0,
			'file'    => '',
		);
	}

	return $cards;
}

/**
 * Curated Persian descriptions for the six default clothing collections.
 *
 * @return array
 */
function moon_default_product_category_descriptions() {
	return array(
		'women'       => 'مجموعه‌ای از پوشاک زنانه با تمرکز بر برش‌های خوش‌فرم، پارچه‌های باکیفیت و انتخاب‌های کاربردی برای استایل روزمره و موقعیت‌های خاص.',
		'men'         => 'پوشاک مردانه با طراحی متعادل، جزئیات دقیق و آیتم‌هایی برای ساخت استایلی مرتب، راحت و ماندگار در تمام فصل‌ها.',
		'kids'        => 'پوشاک بچگانه و نوجوان با پارچه‌های نرم، دوخت مقاوم و برش‌های راحت؛ مناسب بازی، مدرسه و استفاده روزمره.',
		'scarves'     => 'شال و روسری با بافت‌های متنوع، رنگ‌های خنثی و طرح‌های ماندگار برای تکمیل استایل در تمام فصل‌ها.',
		'socks'       => 'جوراب‌های روزمره، ورزشی و بچگانه با نخ پنبه و کش نرم؛ انتخاب‌هایی ساده برای استفاده هر روز.',
		'accessories' => 'اکسسوری‌های منتخب برای کامل‌کردن ظاهر؛ جزئیات کاربردی و ظریفی که به استایل شخصیت و تمایز می‌بخشد.',
	);
}



/**
 * Shipped scroll-story scenes.
 *
 * @return array
 */
function moon_default_scenes() {
	$files  = array( 'atelier.jpg', 'men.jpg', 'hero.jpg' );
	$scenes = array();

	for ( $i = 1; $i <= 3; $i++ ) {
		$scenes[] = array(
			'eyebrow' => moon_opt( 'scene' . $i . '_eyebrow' ),
			'text'    => moon_opt( 'scene' . $i . '_text' ),
			'image'   => (int) moon_opt( 'scene' . $i . '_image_id' ),
			'file'    => $files[ $i - 1 ],
		);
	}

	return $scenes;
}

/**
 * Shipped service benefits below the brand story.
 *
 * @return array
 */
function moon_default_benefits() {
	$benefits = array();

	for ( $i = 1; $i <= 4; $i++ ) {
		$benefits[] = array(
			'icon'  => moon_opt( 'benefit' . $i . '_icon' ),
			'title' => moon_opt( 'benefit' . $i . '_title' ),
			'desc'  => moon_opt( 'benefit' . $i . '_desc' ),
		);
	}

	return $benefits;
}

/**
 * Legal pages shown in the footer bar, as relative links.
 *
 * @return array
 */
function moon_default_legal_links() {
	$links = array();

	foreach ( array( 'privacy' => 'حریم خصوصی', 'terms' => 'قوانین و مقررات', 'shipping' => 'ارسال و بازگشت' ) as $slug => $label ) {
		$page = get_page_by_path( $slug );

		$links[] = array(
			'label' => $label,
			'url'   => $page ? wp_make_link_relative( (string) get_permalink( $page ) ) : '',
		);
	}

	return $links;
}

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function moon_is_woo() {
	return class_exists( 'WooCommerce' );
}

/**
 * Shop archive URL (falls back to the front page).
 *
 * @return string
 */
function moon_shop_url() {
	if ( moon_is_woo() ) {
		$url = get_permalink( wc_get_page_id( 'shop' ) );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/' );
}

/**
 * Product category archive URL.
 *
 * @param string $slug Category slug.
 * @return string
 */
function moon_product_cat_url( $slug ) {
	if ( moon_is_woo() ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$url = get_term_link( $term );
			if ( ! is_wp_error( $url ) ) {
				return $url;
			}
		}
	}

	return moon_shop_url();
}

/**
 * Cart URL.
 *
 * @return string
 */
function moon_cart_url() {
	if ( moon_is_woo() && function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}

	return home_url( '/' );
}

/**
 * My account URL.
 *
 * @return string
 */
function moon_account_url() {
	if ( moon_is_woo() ) {
		$page = get_permalink( wc_get_page_id( 'myaccount' ) );
		if ( $page ) {
			return $page;
		}
	}

	return wp_login_url();
}

/**
 * Cart item count.
 *
 * @return int
 */
function moon_cart_count() {
	if ( moon_is_woo() && function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}

	return 0;
}

/**
 * Turn a stored link into a usable URL, falling back when empty.
 *
 * @param string $url      Stored URL.
 * @param string $fallback Fallback URL or anchor.
 * @return string
 */
function moon_link( $url, $fallback = '' ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return $fallback;
	}

	if ( '#' === $url[0] ) {
		return $url;
	}

	return $url;
}

/**
 * Inline an icon from the theme's Lucide icon set.
 *
 * @param string $name  Icon file name.
 * @param int    $size  Size in pixels.
 * @param string $class Extra CSS classes.
 * @return string
 */
function moon_icon( $name, $size = 24, $class = '' ) {
	static $cache = array();

	$name = preg_replace( '/[^a-z0-9\-]/', '', (string) $name );

	if ( '' === $name ) {
		return '';
	}

	if ( ! isset( $cache[ $name ] ) ) {
		$file = MOON_THEME_DIR . '/assets/icons/' . $name . '.svg';

		if ( ! file_exists( $file ) ) {
			$cache[ $name ] = '';
		} else {
			$cache[ $name ] = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme asset.
		}
	}

	if ( '' === $cache[ $name ] ) {
		return '';
	}

	$svg = preg_replace( '/<!--.*?-->/s', '', $cache[ $name ] );
	$svg = preg_replace( '/<\?xml.*?\?>/s', '', $svg );
	$svg = preg_replace( '/\sclass="[^"]*"/', '', $svg );
	$svg = preg_replace( '/\swidth="[^"]*"/', '', $svg );
	$svg = preg_replace( '/\sheight="[^"]*"/', '', $svg );
	$svg = preg_replace( '/\sstroke-width="[^"]*"/', '', $svg );
	$svg = str_replace( '<svg', '<svg class="moon-icon ' . esc_attr( $class ) . '" width="' . (int) $size . '" height="' . (int) $size . '" stroke-width="1.5" aria-hidden="true" focusable="false"', $svg );

	return $svg;
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon name.
 * @param int    $size  Size.
 * @param string $class Extra classes.
 */
function moon_the_icon( $name, $size = 24, $class = '' ) {
	echo moon_icon( $name, $size, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted local SVG.
}

/**
 * Absolute URL of a bundled theme image.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function moon_asset( $file ) {
	return MOON_THEME_URI . '/assets/images/' . ltrim( $file, '/' );
}

/**
 * Render an image chosen in the settings panel, falling back to a bundled asset.
 *
 * @param string $option_key  Option holding the attachment ID.
 * @param string $fallback    Bundled file name.
 * @param string $size        Image size.
 * @param array  $attr        Extra attributes.
 * @param bool   $echo        Whether to print or return.
 * @return string
 */
function moon_image( $option_key, $fallback, $size = 'full', $attr = array(), $echo = true ) {
	$stored = get_option( 'moon_options', array() );
	$id     = isset( $stored[ $option_key ] ) ? (int) $stored[ $option_key ] : 0;

	return moon_image_from_id( $id, $fallback, $size, $attr, $echo );
}

/**
 * Render an image by attachment ID, falling back to a bundled asset.
 *
 * @param int    $id       Attachment ID.
 * @param string $fallback Bundled file name.
 * @param string $size     Image size.
 * @param array  $attr     Extra attributes.
 * @param bool   $echo     Whether to print or return.
 * @return string
 */
function moon_image_from_id( $id, $fallback, $size = 'full', $attr = array(), $echo = true ) {
	$id    = (int) $id;
	$html  = '';
	$attrs = wp_parse_args( $attr, array( 'alt' => '' ) );

	if ( $id ) {
		$html = wp_get_attachment_image( $id, $size, false, $attrs );
	}

	if ( ! $html && $fallback ) {
		$url  = moon_asset( $fallback );
		$meta = '';

		foreach ( $attrs as $key => $value ) {
			if ( 'alt' === $key ) {
				continue;
			}
			$meta .= ' ' . $key . '="' . esc_attr( $value ) . '"';
		}

		if ( ! isset( $attrs['loading'] ) ) {
			$meta .= ' loading="lazy"';
		}

		if ( ! isset( $attrs['decoding'] ) ) {
			$meta .= ' decoding="async"';
		}

		$html = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $attrs['alt'] ) . '"' . $meta . '>';
	}

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	}

	return $html;
}

/**
 * Rack garments taken from real, in-stock WooCommerce products.
 *
 * @return array
 */
function moon_default_rack_items() {
	if ( ! moon_is_woo() ) {
		return array();
	}

	$products = wc_get_products( array(
		'limit'        => 5,
		'status'       => 'publish',
		'orderby'      => 'date',
		'order'        => 'DESC',
		'stock_status' => 'instock',
	) );

	$items = array();

	foreach ( $products as $product ) {
		$items[] = array(
			'id'         => 'p' . $product->get_id(),
			'product_id' => $product->get_id(),
			'name'       => $product->get_name(),
			'en'         => strtoupper( str_replace( '-', ' ', $product->get_slug() ) ),
			'price'      => $product->get_price_html(),
			'image'      => wp_get_attachment_image_url( $product->get_image_id(), 'moon-card' ),
			'colors'     => array(),
			'link'       => get_permalink( $product->get_id() ),
		);
	}

	return $items;
}

/**
 * Bundled default outfits for the style studio.
 *
 * @return array
 */
function moon_default_outfits() {
	if ( ! moon_is_woo() ) {
		return array();
	}

	$products = wc_get_products( array(
		'limit'   => 5,
		'status'  => 'publish',
		'orderby' => 'date',
		'order'   => 'DESC',
	) );

	$items = array();

	foreach ( $products as $product ) {
		$image = wp_get_attachment_image_url( $product->get_image_id(), 'moon-card' );

		if ( ! $image ) {
			continue;
		}

		$items[] = array(
			'id'         => $product->get_id(),
			'product_id' => $product->get_id(),
			'name'       => $product->get_name(),
			'en'         => strtoupper( str_replace( '-', ' ', $product->get_slug() ) ),
			'image'      => $image,
			'colors'     => array(),
			'link'       => get_permalink( $product->get_id() ),
		);
	}

	return $items;
}

/**
 * Rack items: managed records from MOON Core when available, bundled defaults otherwise.
 *
 * @return array
 */
function moon_rack_items() {
	$items = apply_filters( 'moon_rack_items', array() );

	if ( ! empty( $items ) ) {
		return $items;
	}

	return moon_default_rack_items();
}

/**
 * Outfits: managed records from MOON Core when available, bundled defaults otherwise.
 *
 * @return array
 */
function moon_outfits() {
	$items = apply_filters( 'moon_outfits', array() );

	if ( ! empty( $items ) ) {
		return $items;
	}

	return moon_default_outfits();
}



/**
 * Persian digits for prices and counters.
 *
 * @param string $value Raw value.
 * @return string
 */
function moon_fa_digits( $value ) {
	if ( ! is_string( $value ) || '' === $value ) {
		return $value;
	}

	$map = array(
		'0' => '۰',
		'1' => '۱',
		'2' => '۲',
		'3' => '۳',
		'4' => '۴',
		'5' => '۵',
		'6' => '۶',
		'7' => '۷',
		'8' => '۸',
		'9' => '۹',
	);

	/*
	 * Numeric character references (e.g. WooCommerce's currency symbols such as
	 * "&#x062A;") contain digits that must never be localised, otherwise the
	 * entity breaks and the symbol is printed as literal text.
	 */
	return preg_replace_callback(
		'/&#(?:x[0-9a-fA-F]+|[0-9]+);|[0-9]/',
		static function ( $matches ) use ( $map ) {
			$token = $matches[0];

			if ( '&' === $token[0] ) {
				return $token;
			}

			return $map[ $token ];
		},
		$value
	);
}

/**
 * Registered homepage sections, in the default order of the source design.
 *
 * @return array
 */
function moon_homepage_registry() {
	return array(
		'hero'         => array(
			'label' => 'هیرو',
			'desc'  => 'بخش تمام‌صفحه با تصویر پارالاکس و عنوان اصلی.',
		),
		'categories'   => array(
			'label' => 'دسته‌بندی‌ها',
			'desc'  => 'دو کارت کالکشن زنانه و مردانه.',
		),
		'rack'         => array(
			'label' => 'رگال تعاملی',
			'desc'  => 'لباس‌های آویزان روی رگال با پنل جزئیات.',
		),
		'studio'       => array(
			'label' => 'استودیو استایل',
			'desc'  => 'تغییر استایل مدل با تصاویر آماده.',
		),
		'products'     => array(
			'label' => 'محصولات',
			'desc'  => 'کاروسل افقی محصولات ووکامرس.',
		),
		'campaign'     => array(
			'label' => 'کمپین',
			'desc'  => 'بخش تصویری تمام‌عرض با پارالاکس.',
		),
		'story'        => array(
			'label' => 'داستان برند',
			'desc'  => 'متن برند، تصویر آتلیه و مزیت‌های خرید.',
		),
		'scrollstory'  => array(
			'label' => 'داستان اسکرولی',
			'desc'  => 'سه صحنه متحرک وابسته به اسکرول.',
		),
		'testimonials' => array(
			'label' => 'نظرات',
			'desc'  => 'اسلایدشو خودکار نظرات نمونه.',
		),
	);
}

/**
 * Ordered, enabled homepage sections.
 *
 * @return array Section id => definition.
 */
function moon_home_sections() {
	$registry = moon_homepage_registry();
	$stored   = get_option( 'moon_sections', array() );
	$result   = array();
	$has_rows = is_array( $stored ) && ! empty( $stored );

	if ( $has_rows ) {
		foreach ( $stored as $row ) {
			$id = isset( $row['id'] ) ? sanitize_key( $row['id'] ) : '';

			if ( ! isset( $registry[ $id ] ) || isset( $result[ $id ] ) ) {
				continue;
			}

			if ( empty( $row['enabled'] ) ) {
				continue;
			}

			$result[ $id ] = $registry[ $id ];
		}

		if ( empty( $result ) ) {
			return array();
		}

		return $result;
	}

	return $registry;
}

/**
 * Split footer link text ("label|url" per line) into rows.
 *
 * @param string $raw Raw option value.
 * @return array
 */
function moon_footer_links( $raw ) {
	$rows = array();

	foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $line ) );

		if ( '' === $parts[0] ) {
			continue;
		}

		$url = isset( $parts[1] ) ? $parts[1] : '';

		// Placeholder links ("#") are resolved to real pages; unresolved ones are dropped
		// so the footer never contains dead links.
		if ( '' === $url || '#' === $url ) {
			$url = moon_footer_default_url( $parts[0] );
		}

		if ( '' === $url ) {
			continue;
		}

		$rows[] = array(
			'label' => $parts[0],
			'url'   => $url,
		);
	}

	return $rows;
}

/**
 * Real destination for the stock footer labels.
 *
 * @param string $label Link label.
 * @return string URL or empty string.
 */
function moon_footer_default_url( $label ) {
	$cat = static function ( $slug ) {
		$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
		$link = $term ? get_term_link( $term ) : '';

		return is_wp_error( $link ) ? '' : (string) $link;
	};
	$page = static function ( $slug ) {
		$p = get_page_by_path( $slug );

		return $p ? get_permalink( $p ) : '';
	};

	switch ( $label ) {
		case 'زنانه':
			return $cat( 'women' );
		case 'مردانه':
			return $cat( 'men' );
		case 'کودکانه':
			return $cat( 'kids' );
		case 'اکسسوری':
		case 'شال و روسری':
			return $cat( 'scarves' );
		case 'کالکشن جدید':
			return moon_is_woo() ? add_query_arg( 'orderby', 'date', moon_shop_url() ) : '';
		case 'قوانین و مقررات':
		case 'قوانین':
			return $page( 'terms' );
		case 'حریم خصوصی':
			return $page( 'privacy' );
		case 'ارسال و بازگشت':
			return $page( 'shipping' );
		case 'پیگیری سفارش':
			return moon_is_woo() ? moon_account_url() : '';
		case 'داستان ما':
		case 'آتلیه':
			return $page( 'about' );
		case 'تماس با ما':
		case 'سوالات متداول':
			return $page( 'contact' );
		case 'راهنمای سایز':
			return $page( 'shipping' );
	}

	return '';
}

/**
 * Rack items shaped for rendering and for the JavaScript panel.
 *
 * Links to real WooCommerce products (when a product ID is stored) supply the
 * price, the permalink and a working add-to-cart URL.
 *
 * @return array
 */
function moon_rack_items_view() {
	$items = moon_rack_items();
	$view  = array();

	foreach ( $items as $index => $item ) {
		$product_id = isset( $item['product_id'] ) ? (int) $item['product_id'] : 0;
		$product    = ( $product_id && moon_is_woo() ) ? wc_get_product( $product_id ) : null;

		$image = isset( $item['image'] ) ? $item['image'] : '';

		if ( ! $image && $product ) {
			$image = wp_get_attachment_image_url( $product->get_image_id(), 'moon-card' );
		}

		// A rack slot without a real garment image would show a made-up photo.
		if ( ! $image ) {
			continue;
		}

		$link    = '';
		$add_url = '';

		if ( $product ) {
			$link = get_permalink( $product->get_id() );

			if ( $product->is_type( 'simple' ) && $product->is_in_stock() ) {
				$add_url = $product->add_to_cart_url();
			}
		} elseif ( ! empty( $item['link'] ) ) {
			$link = $item['link'];
		}

		$colors = isset( $item['colors'] ) ? $item['colors'] : array();

		if ( ! is_array( $colors ) ) {
			$colors = array_filter( array_map( 'trim', explode( ',', (string) $colors ) ) );
		}

		$variation_options = array();
		$variations = array();
		if ( $product && $product->is_type( 'variable' ) ) {
			foreach ( $product->get_variation_attributes() as $attribute_name => $options ) {
				$key = wc_variation_attribute_name( $attribute_name );
				$choices = array();
				foreach ( (array) $options as $option ) {
					$term = taxonomy_exists( $attribute_name ) ? get_term_by( 'slug', $option, $attribute_name ) : false;
					$choices[] = array( 'value' => (string) $option, 'label' => $term && ! is_wp_error( $term ) ? $term->name : (string) $option );
				}
				$variation_options[] = array( 'key' => $key, 'label' => wc_attribute_label( $attribute_name, $product ), 'options' => $choices );
			}
			foreach ( $product->get_available_variations() as $variation ) {
				if ( empty( $variation['is_purchasable'] ) || empty( $variation['is_in_stock'] ) ) { continue; }
				$variations[] = array( 'id' => absint( $variation['variation_id'] ), 'attributes' => isset( $variation['attributes'] ) ? $variation['attributes'] : array() );
			}
		}

		$view[] = array(
			'id'     => isset( $item['id'] ) ? sanitize_key( (string) $item['id'] ) : 'item-' . $index,
			'addId'  => ( $product && $product->is_type( 'simple' ) && $product->is_in_stock() && $product->is_purchasable() ) ? $product->get_id() : 0,
			'productId' => $product ? $product->get_id() : 0,
			'variationOptions' => $variation_options,
			'variations' => $variations,
			'name'   => isset( $item['name'] ) ? $item['name'] : '',
			'en'     => isset( $item['en'] ) ? $item['en'] : '',
			'price'  => $product ? $product->get_price_html() : ( isset( $item['price'] ) ? $item['price'] : '' ),
			'image'  => $image,
			'link'   => $link,
			'addUrl' => $add_url,
			'note'   => $product ? '' : moon_opt( 'rack_note' ),
			'colors' => array_values( $colors ),
		);
	}

	return $view;
}

/**
 * Outfits shaped for rendering and for the studio script.
 *
 * @return array
 */
function moon_outfits_view() {
	$items = moon_outfits();
	$view  = array();

	foreach ( $items as $index => $item ) {
		$product_id = isset( $item['product_id'] ) ? (int) $item['product_id'] : 0;
		$product    = ( $product_id && moon_is_woo() ) ? wc_get_product( $product_id ) : null;

		$image = isset( $item['image'] ) ? $item['image'] : '';

		if ( ! $image && $product ) {
			$image = wp_get_attachment_image_url( $product->get_image_id(), 'moon-card' );
		}

		// No real photo means no studio card; never substitute a made-up look.
		if ( ! $image ) {
			continue;
		}

		$colors = isset( $item['colors'] ) ? $item['colors'] : array();

		if ( ! is_array( $colors ) ) {
			$colors = array_filter( array_map( 'trim', explode( ',', (string) $colors ) ) );
		}

		$link = '';

		if ( ! empty( $item['look'] ) ) {
			$link = $item['look'];
		} elseif ( $product ) {
			$link = get_permalink( $product->get_id() );
		} elseif ( ! empty( $item['link'] ) ) {
			$link = $item['link'];
		}

		$view[] = array(
			'id'       => isset( $item['id'] ) ? (int) $item['id'] : $index + 1,
			'addId'    => ( $product && $product->is_type( 'simple' ) && $product->is_in_stock() && $product->is_purchasable() ) ? $product->get_id() : 0,
			'name'     => isset( $item['name'] ) ? $item['name'] : '',
			'en'       => isset( $item['en'] ) ? $item['en'] : '',
			'image'    => $image,
			'colors'   => array_values( $colors ),
			'link'     => $link ? $link : moon_shop_url(),
			'products' => isset( $item['products'] ) ? array_map( 'intval', (array) $item['products'] ) : array(),
			'desc'     => isset( $item['desc'] ) ? $item['desc'] : '',
		);
	}

	return $view;
}

/**
 * Image fit modes offered in the panel (CSS object-fit values).
 *
 * @return array value => label
 */
function moon_fit_options() {
	return array(
		'cover'      => 'پوشش کامل کادر با برش (Cover)',
		'contain'    => 'نمایش کامل بدون برش (Contain)',
		'fill'       => 'کشیدن تا پر شدن کادر (Fill)',
		'scale-down' => 'نمایش کامل، بدون بزرگ‌نمایی (Scale-down)',
		'none'       => 'اندازه اصلی تصویر (None)',
	);
}

/**
 * Focus point choices for object-position.
 *
 * @return array value => label
 */
function moon_position_options() {
	return array(
		'center'        => 'وسط',
		'top'           => 'بالا',
		'bottom'        => 'پایین',
		'left center'   => 'چپ',
		'right center'  => 'راست',
		'left top'      => 'بالا چپ',
		'right top'     => 'بالا راست',
		'left bottom'   => 'پایین چپ',
		'right bottom'  => 'پایین راست',
		'50% 25%'       => 'وسط، کمی بالاتر (مناسب چهره)',
	);
}

/**
 * Validated object-fit value for a setting.
 *
 * @param string $key     Setting key.
 * @param string $default Fallback.
 * @return string
 */
function moon_fit( $key, $default = 'cover' ) {
	$value = (string) moon_opt( $key, $default );
	return array_key_exists( $value, moon_fit_options() ) ? $value : $default;
}

/**
 * Validated object-position value for a setting.
 *
 * @param string $key     Setting key.
 * @param string $default Fallback.
 * @return string
 */
function moon_pos( $key, $default = 'center' ) {
	$value = (string) moon_opt( $key, $default );
	return array_key_exists( $value, moon_position_options() ) ? $value : $default;
}
