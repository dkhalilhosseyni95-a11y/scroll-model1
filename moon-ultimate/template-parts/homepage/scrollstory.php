<?php
/**
 * Scroll-linked brand story: scenes cross-fading inside a sticky frame.
 *
 * Scenes are managed in the MOON panel, so the story can have as many chapters
 * as the owner adds.
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

$moon_scenes = moon_rows( 'scenes_items', moon_default_scenes() );

if ( empty( $moon_scenes ) ) {
	return;
}
?>
<section id="chapters" class="moon-scrollstory" data-moon-scrollstory>
	<div class="moon-scrollstory__sticky">
		<?php foreach ( $moon_scenes as $index => $scene ) : ?>
			<div class="moon-scrollstory__scene" data-moon-scene="<?php echo esc_attr( (string) $index ); ?>">
				<?php
				moon_image_from_id(
					isset( $scene['image'] ) ? $scene['image'] : 0,
					isset( $scene['file'] ) ? $scene['file'] : 'atelier.jpg',
					'moon-wide',
					array(
						'class' => 'moon-scrollstory__img',
						'alt'   => '',
					)
				);
				?>
				<div class="moon-scrollstory__shade"></div>
				<div class="moon-scrollstory__copy" data-moon-scene-copy>
					<p class="moon-eyebrow moon-scrollstory__eyebrow"><span dir="ltr"><?php echo esc_html( isset( $scene['eyebrow'] ) ? $scene['eyebrow'] : '' ); ?></span></p>
					<p class="moon-scrollstory__text"><?php echo esc_html( isset( $scene['text'] ) ? $scene['text'] : '' ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>

		<p class="moon-scrollstory__word" data-moon-scene-title aria-hidden="true" dir="ltr">The Moon Campaign</p>

		<div class="moon-scrollstory__progress" aria-hidden="true">
			<div class="moon-scrollstory__bar" data-moon-scene-bar></div>
		</div>
	</div>
</section>
