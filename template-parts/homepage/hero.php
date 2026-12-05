<?php
/**
 * MOON editorial hero.
 *
 * One background layer per slide with `object-fit` from the panel, so the image
 * always covers the section exactly — no parallax, no scroll transform and no
 * zoom animation that made the photo drift while the page scrolled.
 *
 * The desktop image, the mobile image, the height (desktop and mobile), the
 * focus point, the fit mode, the overlay colour/strength, the text colour and
 * the alignment are all panel settings.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_hero_mode = (string) moon_opt( 'hero_mode', 'outfits' );
$moon_hero_mode = in_array( $moon_hero_mode, array( 'outfits', 'slider', 'banner' ), true ) ? $moon_hero_mode : 'outfits';

/*
 * The interactive outfit hero keeps its own template so the banner and slider
 * markup below stays exactly as it was.
 */
if ( 'outfits' === $moon_hero_mode ) {
	get_template_part( 'template-parts/homepage/hero-outfits' );
	return;
}

$moon_hero_slides = array(
	array(
		'image'        => (int) moon_opt( 'hero_image_id' ),
		'mobile_image' => (int) moon_opt( 'hero_mobile_image_id' ),
		'file'         => 'hero.jpg',
		'eyebrow'      => moon_opt( 'hero_eyebrow' ),
		'title'        => trim( moon_opt( 'hero_title_1' ) . ' ' . moon_opt( 'hero_title_2' ) ),
		'desc'         => moon_opt( 'hero_desc' ),
		'btn'          => moon_opt( 'hero_btn1_text' ),
		'url'          => moon_link( moon_opt( 'hero_btn1_url' ), moon_product_cat_url( 'women' ) ),
		'btn2'         => moon_opt( 'hero_btn2_text' ),
		'url2'         => moon_link( moon_opt( 'hero_btn2_url' ), moon_product_cat_url( 'men' ) ),
	),
	array(
		'image'        => (int) moon_opt( 'hero_slide2_image_id' ),
		'mobile_image' => (int) moon_opt( 'hero_slide2_mobile_image_id' ),
		'file'         => 'campaign.jpg',
		'eyebrow'      => moon_opt( 'hero_slide2_eyebrow' ) ? moon_opt( 'hero_slide2_eyebrow' ) : 'MOON / The Edit',
		'title'        => moon_opt( 'hero_slide2_title' ) ? moon_opt( 'hero_slide2_title' ) : 'جزئیاتی برای ماندن',
		'desc'         => moon_opt( 'hero_slide2_desc' ) ? moon_opt( 'hero_slide2_desc' ) : 'انتخاب‌هایی دقیق برای استایلی فراتر از فصل‌ها.',
		'btn'          => moon_opt( 'hero_slide2_btn_text' ) ? moon_opt( 'hero_slide2_btn_text' ) : 'کشف کالکشن',
		'url'          => moon_link( moon_opt( 'hero_slide2_btn_url' ), moon_shop_url() ),
		'btn2'         => moon_opt( 'hero_slide2_btn2_text' ),
		'url2'         => moon_link( moon_opt( 'hero_slide2_btn2_url' ), moon_product_cat_url( 'men' ) ),
	),
	array(
		'image'        => (int) moon_opt( 'hero_slide3_image_id' ),
		'mobile_image' => (int) moon_opt( 'hero_slide3_mobile_image_id' ),
		'file'         => 'atelier.jpg',
		'eyebrow'      => moon_opt( 'hero_slide3_eyebrow' ) ? moon_opt( 'hero_slide3_eyebrow' ) : 'MOON / Essentials',
		'title'        => moon_opt( 'hero_slide3_title' ) ? moon_opt( 'hero_slide3_title' ) : 'سادگی، امضای شماست',
		'desc'         => moon_opt( 'hero_slide3_desc' ) ? moon_opt( 'hero_slide3_desc' ) : 'فرم‌های ماندگار و پارچه‌هایی باکیفیت برای هر روز.',
		'btn'          => moon_opt( 'hero_slide3_btn_text' ) ? moon_opt( 'hero_slide3_btn_text' ) : 'مشاهده محصولات',
		'url'          => moon_link( moon_opt( 'hero_slide3_btn_url' ), moon_shop_url() ),
		'btn2'         => moon_opt( 'hero_slide3_btn2_text' ),
		'url2'         => moon_link( moon_opt( 'hero_slide3_btn2_url' ), moon_product_cat_url( 'men' ) ),
	),
);

if ( 'banner' === $moon_hero_mode ) {
	$moon_hero_slides = array_slice( $moon_hero_slides, 0, 1 );
}

$moon_mobile_layout = in_array( moon_opt( 'hero_mobile_layout', 'image-top' ), array( 'cover', 'contain', 'image-top' ), true ) ? moon_opt( 'hero_mobile_layout', 'image-top' ) : 'image-top';

if ( 'image-top' === $moon_mobile_layout && empty( $moon_hero_slides[0]['mobile_image'] ) ) {
	$moon_mobile_layout = 'cover';
}

$moon_mobile_height = max( 260, min( 760, absint( moon_opt( 'hero_mobile_height', 460 ) ) ) );
$moon_desktop_height = max( 0, min( 1400, absint( moon_opt( 'hero_height_desktop', 0 ) ) ) );
$moon_align = in_array( moon_opt( 'hero_align', 'start' ), array( 'start', 'center', 'end' ), true ) ? moon_opt( 'hero_align', 'start' ) : 'start';
$moon_animation = (bool) moon_opt( 'hero_animation', 1 );

/* Overlay colour to an rgb triplet so the CSS can vary only the opacity. */
$moon_overlay_hex = sanitize_hex_color( (string) moon_opt( 'hero_overlay_color', '#000000' ) );
$moon_overlay_hex = $moon_overlay_hex ? $moon_overlay_hex : '#000000';
$moon_overlay_rgb = array(
	hexdec( substr( $moon_overlay_hex, 1, 2 ) ),
	hexdec( substr( $moon_overlay_hex, 3, 2 ) ),
	hexdec( substr( $moon_overlay_hex, 5, 2 ) ),
);
$moon_overlay_opacity = max( 0, min( 90, absint( moon_opt( 'hero_overlay_opacity', 35 ) ) ) ) / 100;
$moon_text_color = sanitize_hex_color( (string) moon_opt( 'hero_text_color', '' ) );

$moon_style = sprintf(
	'--moon-hero-fit:%1$s;--moon-hero-position:%2$s;--moon-hero-mobile-fit:%3$s;--moon-hero-mobile-position:%4$s;--moon-hero-mobile-height:%5$dpx;--moon-hero-height:%6$s;--moon-hero-overlay-rgb:%7$s;--moon-hero-overlay-alpha:%8$s;',
	moon_fit( 'hero_image_fit', 'cover' ),
	moon_pos( 'hero_image_position', 'center' ),
	moon_fit( 'hero_mobile_fit', 'cover' ),
	moon_pos( 'hero_mobile_position', 'center' ),
	$moon_mobile_height,
	$moon_desktop_height ? $moon_desktop_height . 'px' : '100svh',
	implode( ' ', $moon_overlay_rgb ),
	(string) $moon_overlay_opacity
);

if ( $moon_text_color ) {
	$moon_style .= '--moon-hero-text:' . $moon_text_color . ';';
}
?>
<section
	id="top"
	class="moon-hero moon-hero--<?php echo esc_attr( $moon_hero_mode ); ?> moon-hero--mobile-<?php echo esc_attr( $moon_mobile_layout ); ?> moon-hero--align-<?php echo esc_attr( $moon_align ); ?><?php echo $moon_animation ? '' : ' moon-hero--no-anim'; ?>"
	style="<?php echo esc_attr( $moon_style ); ?>"
	aria-label="<?php esc_attr_e( 'بنر اصلی فروشگاه', 'moon-theme' ); ?>"
	data-moon-hero
	<?php echo 'slider' === $moon_hero_mode ? ' data-moon-hero-slider aria-roledescription="carousel"' : ''; ?>
>
	<div class="moon-hero__slides" data-moon-hero-track>
		<?php foreach ( $moon_hero_slides as $moon_index => $moon_slide ) : ?>
			<?php
			$moon_first     = 0 === $moon_index;
			$moon_has_image = ! empty( $moon_slide['image'] ) || ! empty( $moon_slide['mobile_image'] );
			?>
			<div class="moon-hero__slide<?php echo $moon_first ? ' is-active' : ''; ?>" data-moon-hero-slide aria-hidden="<?php echo $moon_first ? 'false' : 'true'; ?>">
				<?php
				if ( $moon_has_image ) {
					$moon_mobile_src  = ! empty( $moon_slide['mobile_image'] ) ? wp_get_attachment_image_url( (int) $moon_slide['mobile_image'], 'full' ) : '';
					$moon_mobile_meta = ! empty( $moon_slide['mobile_image'] ) ? wp_get_attachment_metadata( (int) $moon_slide['mobile_image'] ) : array();
					$moon_alt         = '' !== trim( (string) $moon_slide['title'] ) ? $moon_slide['title'] : get_bloginfo( 'name' );

					if ( $moon_mobile_src ) {
						printf(
							'<picture class="moon-hero__picture"><source media="(max-width: 767px)" srcset="%1$s" width="%2$d" height="%3$d">',
							esc_url( $moon_mobile_src ),
							! empty( $moon_mobile_meta['width'] ) ? absint( $moon_mobile_meta['width'] ) : 1080,
							! empty( $moon_mobile_meta['height'] ) ? absint( $moon_mobile_meta['height'] ) : 1350
						);
					}

					if ( ! empty( $moon_slide['image'] ) ) {
						echo wp_get_attachment_image(
							(int) $moon_slide['image'],
							'moon-wide',
							false,
							array(
								'class'         => 'moon-hero__media',
								'alt'           => $moon_alt,
								'loading'       => $moon_first ? 'eager' : 'lazy',
								'fetchpriority' => $moon_first ? 'high' : 'auto',
								'decoding'      => 'async',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
					} else {
						printf(
							'<img class="moon-hero__media" src="%1$s" alt="%2$s" width="1920" height="1088" loading="%3$s" decoding="async">',
							esc_url( get_theme_file_uri( '/assets/images/' . $moon_slide['file'] ) ),
							esc_attr( $moon_alt ),
							$moon_first ? 'eager' : 'lazy'
						);
					}

					if ( $moon_mobile_src ) {
						echo '</picture>';
					}
				} else {
					printf(
						'<img class="moon-hero__media" src="%1$s" alt="%2$s" width="1920" height="1088" loading="%3$s" decoding="async">',
						esc_url( get_theme_file_uri( '/assets/images/' . $moon_slide['file'] ) ),
						esc_attr( '' !== trim( (string) $moon_slide['title'] ) ? $moon_slide['title'] : get_bloginfo( 'name' ) ),
						$moon_first ? 'eager' : 'lazy'
					);
				}
				?>
				<div class="moon-hero__shade" aria-hidden="true"></div>
				<div class="moon-hero__fade" aria-hidden="true"></div>
				<div class="moon-hero__inner">
					<div class="moon-hero__copy">
						<?php if ( '' !== trim( (string) $moon_slide['eyebrow'] ) ) : ?>
							<p class="moon-eyebrow moon-hero__eyebrow"><span dir="ltr"><?php echo esc_html( $moon_slide['eyebrow'] ); ?></span></p>
						<?php endif; ?>
						<h1 class="moon-hero__title"><span class="moon-hero__line"><span><?php echo esc_html( $moon_slide['title'] ); ?></span></span></h1>
						<?php if ( '' !== trim( (string) $moon_slide['desc'] ) ) : ?>
							<p class="moon-hero__desc"><?php echo esc_html( $moon_slide['desc'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== trim( (string) $moon_slide['btn'] ) || '' !== trim( (string) $moon_slide['btn2'] ) ) : ?>
							<div class="moon-hero__actions">
								<?php if ( '' !== trim( (string) $moon_slide['btn'] ) ) : ?>
									<a class="moon-btn moon-btn--solid" href="<?php echo esc_url( $moon_slide['url'] ); ?>"><?php echo esc_html( $moon_slide['btn'] ); ?></a>
								<?php endif; ?>
								<?php if ( '' !== trim( (string) $moon_slide['btn2'] ) ) : ?>
									<a class="moon-btn moon-btn--ghost" href="<?php echo esc_url( $moon_slide['url2'] ); ?>"><?php echo esc_html( $moon_slide['btn2'] ); ?></a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="moon-hero__word" aria-hidden="true" dir="ltr">MOON</div>
	<div class="moon-hero__scroll" aria-hidden="true">
		<span class="moon-eyebrow moon-hero__scroll-label" dir="ltr">Scroll</span>
		<span class="moon-hero__scroll-line"><span></span></span>
	</div>

	<?php if ( 'slider' === $moon_hero_mode && count( $moon_hero_slides ) > 1 ) : ?>
		<div class="moon-hero__controls" aria-label="<?php esc_attr_e( 'کنترل اسلایدر', 'moon-theme' ); ?>">
			<button type="button" class="moon-hero__arrow moon-hero__arrow--prev" data-moon-hero-prev aria-label="<?php esc_attr_e( 'اسلاید قبلی', 'moon-theme' ); ?>">‹</button>
			<div class="moon-hero__dots" role="group" aria-label="<?php esc_attr_e( 'انتخاب اسلاید', 'moon-theme' ); ?>">
				<?php foreach ( $moon_hero_slides as $moon_index => $moon_slide ) : ?>
					<button type="button" class="moon-hero__dot<?php echo 0 === $moon_index ? ' is-active' : ''; ?>" data-moon-hero-to="<?php echo esc_attr( (string) $moon_index ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number. */ __( 'رفتن به اسلاید %d', 'moon-theme' ), $moon_index + 1 ) ); ?>" aria-pressed="<?php echo 0 === $moon_index ? 'true' : 'false'; ?>"></button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="moon-hero__arrow moon-hero__arrow--next" data-moon-hero-next aria-label="<?php esc_attr_e( 'اسلاید بعدی', 'moon-theme' ); ?>">›</button>
		</div>
	<?php endif; ?>
</section>
