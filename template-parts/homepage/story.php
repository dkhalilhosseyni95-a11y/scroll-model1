<?php
/**
 * Brand story with service benefits.
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

$moon_benefits = moon_rows( 'benefits_items', moon_default_benefits() );
?>
<section id="story" class="moon-story" style="--moon-story-fit:<?php echo esc_attr( moon_fit( 'story_image_fit', 'cover' ) ); ?>;--moon-story-position:<?php echo esc_attr( moon_pos( 'story_image_position', 'center' ) ); ?>;--moon-story-mobile-fit:<?php echo esc_attr( moon_fit( 'story_mobile_image_fit', 'contain' ) ); ?>">
	<div class="moon-story__grid">
		<div class="moon-story__figure moon-reveal">
			<?php
			$moon_story_id = (int) moon_opt( 'story_image_id' );
			$moon_story_mobile = (int) moon_opt( 'story_mobile_image_id' );
			if ( $moon_story_id ) {
				if ( $moon_story_mobile && wp_get_attachment_image_url( $moon_story_mobile, 'full' ) ) {
					echo '<picture class="moon-story__picture"><source media="(max-width: 767px)" srcset="' . esc_url( wp_get_attachment_image_url( $moon_story_mobile, 'full' ) ) . '">';
				}
				echo wp_get_attachment_image( $moon_story_id, 'moon-card', false, array( 'class' => 'moon-story__img', 'alt' => __( 'آتلیه MOON', 'moon-theme' ), 'width' => 896, 'height' => 1152, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				if ( $moon_story_mobile && wp_get_attachment_image_url( $moon_story_mobile, 'full' ) ) { echo '</picture>'; }
			} else {
				moon_image( 'story_image_id', 'atelier.jpg', 'moon-card', array( 'class' => 'moon-story__img', 'alt' => __( 'آتلیه MOON', 'moon-theme' ), 'width' => 896, 'height' => 1152 ) );
			}
			?>
			<span class="moon-story__badge">
				<span class="moon-story__year" dir="ltr"><?php echo esc_html( moon_opt( 'story_year' ) ); ?></span>
				<span class="moon-story__year-note"><?php echo esc_html( moon_opt( 'story_year_note' ) ); ?></span>
			</span>
		</div>

		<div class="moon-reveal" style="transition-delay:.15s">
			<p class="moon-eyebrow moon-section-title__eyebrow"><span dir="ltr"><?php echo esc_html( moon_opt( 'story_eyebrow' ) ); ?></span></p>
			<h2 class="moon-story__title">
				<?php echo esc_html( moon_opt( 'story_title' ) ); ?><br>
				<?php echo esc_html( moon_opt( 'story_title_2' ) ); ?>
			</h2>
			<p class="moon-story__text"><?php echo esc_html( moon_opt( 'story_text' ) ); ?></p>
		</div>
	</div>

	<div class="moon-benefits">
		<?php foreach ( $moon_benefits as $index => $benefit ) : ?>
			<div class="moon-benefits__item moon-reveal" style="transition-delay:<?php echo esc_attr( $index * 0.08 ); ?>s">
				<span class="moon-benefits__icon"><?php moon_the_icon( isset( $benefit['icon'] ) ? $benefit['icon'] : 'gem', 26 ); ?></span>
				<h3 class="moon-benefits__title"><?php echo esc_html( isset( $benefit['title'] ) ? $benefit['title'] : '' ); ?></h3>
				<p class="moon-benefits__desc"><?php echo esc_html( isset( $benefit['desc'] ) ? $benefit['desc'] : '' ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
