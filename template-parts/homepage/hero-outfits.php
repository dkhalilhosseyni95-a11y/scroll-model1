<?php
/**
 * MOON interactive outfit hero.
 *
 * One tall editorial frame holds three stacked layers of the same model wearing
 * three outfits. All layers share the same box and the same `object-fit`, so
 * switching only crossfades opacity for ~240ms — the pose, framing and
 * background never move, which is what makes it read as "he changed clothes"
 * instead of "a different photo appeared".
 *
 * The three images come from the panel (هیرو · لباس ۱/۲/۳). Until they are
 * uploaded the theme's own bundled editorial photos are used, so the section
 * is never empty.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

$moon_outfit_fallbacks = array( 'outfit-1.jpg', 'outfit-2.jpg', 'outfit-3.jpg' );
$moon_outfits          = array();

for ( $moon_i = 1; $moon_i <= 3; $moon_i++ ) {
	$moon_id    = (int) moon_opt( 'hero_outfit_' . $moon_i . '_id' );
	$moon_label = trim( (string) moon_opt( 'hero_outfit_' . $moon_i . '_label' ) );

	if ( '' === $moon_label ) {
		$moon_number = class_exists( 'Moon_Shop' ) ? Moon_Shop::digits( (string) $moon_i ) : (string) $moon_i;

		/* translators: %s: outfit number. */
		$moon_label = sprintf( __( 'استایل %s', 'moon-theme' ), $moon_number );
	}

	$moon_outfits[] = array(
		'id'    => $moon_id,
		'label' => $moon_label,
		'file'  => $moon_outfit_fallbacks[ $moon_i - 1 ],
	);
}

$moon_eyebrow = trim( (string) moon_opt( 'hero_eyebrow' ) );
$moon_title   = trim( (string) moon_opt( 'hero_title_1' ) . ' ' . (string) moon_opt( 'hero_title_2' ) );
$moon_desc    = trim( (string) moon_opt( 'hero_desc' ) );
$moon_btn     = trim( (string) moon_opt( 'hero_btn1_text' ) );
$moon_btn_url = moon_link( moon_opt( 'hero_btn1_url' ), moon_product_cat_url( 'women' ) );
$moon_btn2    = trim( (string) moon_opt( 'hero_btn2_text' ) );
$moon_btn2_url = moon_link( moon_opt( 'hero_btn2_url' ), moon_product_cat_url( 'men' ) );
$moon_animate = (bool) moon_opt( 'hero_animation', 1 );
?>
<section
	id="top"
	class="moon-hero moon-hero--outfits<?php echo $moon_animate ? '' : ' moon-hero--no-anim'; ?>"
	aria-label="<?php esc_attr_e( 'انتخاب لباس مدل', 'moon-theme' ); ?>"
	data-moon-hero
>
	<div class="moon-hero__inner">
		<div class="moon-hero__copy">
			<?php if ( '' !== $moon_eyebrow ) : ?>
				<p class="moon-eyebrow moon-hero__eyebrow"><span dir="ltr"><?php echo esc_html( $moon_eyebrow ); ?></span></p>
			<?php endif; ?>

			<?php if ( '' !== $moon_title ) : ?>
				<h1 class="moon-hero__title"><span class="moon-hero__line"><span><?php echo esc_html( $moon_title ); ?></span></span></h1>
			<?php endif; ?>

			<?php if ( '' !== $moon_desc ) : ?>
				<p class="moon-hero__desc"><?php echo esc_html( $moon_desc ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $moon_btn || '' !== $moon_btn2 ) : ?>
				<div class="moon-hero__actions">
					<?php if ( '' !== $moon_btn ) : ?>
						<a class="moon-btn moon-btn--solid" href="<?php echo esc_url( $moon_btn_url ); ?>"><?php echo esc_html( $moon_btn ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $moon_btn2 ) : ?>
						<a class="moon-btn moon-btn--ghost" href="<?php echo esc_url( $moon_btn2_url ); ?>"><?php echo esc_html( $moon_btn2 ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="moon-hero__stage" data-moon-outfit-stage>
			<?php foreach ( $moon_outfits as $moon_index => $moon_outfit ) : ?>
				<?php
				$moon_first = 0 === $moon_index;
				$moon_alt   = sprintf(
					/* translators: %s: outfit name. */
					__( 'مدل با %s', 'moon-theme' ),
					$moon_outfit['label']
				);

				if ( $moon_outfit['id'] ) {
					echo wp_get_attachment_image(
						$moon_outfit['id'],
						'full',
						false,
						array(
							'class'         => 'moon-hero__outfit' . ( $moon_first ? ' is-active' : '' ),
							'alt'           => $moon_alt,
							'loading'       => 'eager',
							'fetchpriority' => $moon_first ? 'high' : 'low',
							'decoding'      => 'async',
							'sizes'         => '(max-width: 899px) 100vw, min(46vw, 560px)',
							'data-moon-outfit-img' => (string) $moon_index,
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup, escaped internally.
				} else {
					printf(
						'<img class="moon-hero__outfit%1$s" data-moon-outfit-img="%2$d" src="%3$s" alt="%4$s" width="768" height="1152" loading="eager" fetchpriority="%5$s" decoding="async">',
						$moon_first ? ' is-active' : '',
						(int) $moon_index,
						esc_url( get_theme_file_uri( '/assets/images/' . $moon_outfit['file'] ) ),
						esc_attr( $moon_alt ),
						$moon_first ? 'high' : 'low'
					);
				}
				?>
			<?php endforeach; ?>
		</div>

		<div class="moon-hero__rail" role="group" aria-label="<?php esc_attr_e( 'انتخاب لباس', 'moon-theme' ); ?>" data-moon-outfit-rail>
			<?php foreach ( $moon_outfits as $moon_index => $moon_outfit ) : ?>
				<?php $moon_first = 0 === $moon_index; ?>
				<button
					type="button"
					class="moon-hero__outfit-thumb<?php echo $moon_first ? ' is-active' : ''; ?>"
					data-moon-outfit="<?php echo esc_attr( (string) $moon_index ); ?>"
					data-label="<?php echo esc_attr( $moon_outfit['label'] ); ?>"
					aria-pressed="<?php echo $moon_first ? 'true' : 'false'; ?>"
					aria-label="<?php echo esc_attr( $moon_outfit['label'] ); ?>"
					draggable="true"
				>
					<?php
					if ( $moon_outfit['id'] ) {
						echo wp_get_attachment_image(
							$moon_outfit['id'],
							'moon-thumb',
							false,
							array(
								'alt'      => '',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup, escaped internally.
					} else {
						printf(
							'<img src="%1$s" alt="" width="768" height="1152" loading="lazy" decoding="async">',
							esc_url( get_theme_file_uri( '/assets/images/' . $moon_outfit['file'] ) )
						);
					}
					?>
					<span class="moon-hero__outfit-check" aria-hidden="true">
						<?php echo function_exists( 'moon_icon' ) ? moon_icon( 'check', 11 ) : '✓'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted local SVG. ?>
					</span>
				</button>
			<?php endforeach; ?>

			<p class="moon-hero__rail-hint"><?php esc_html_e( 'برای تغییر لباس، تصویر را روی مدل بکشید', 'moon-theme' ); ?></p>
		</div>
	</div>

	<p class="moon-sr-only" data-moon-outfit-status aria-live="polite"></p>
</section>
