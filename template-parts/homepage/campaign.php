<?php
/**
 * Campaign banner with parallax image.
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

$moon_url = moon_link( moon_opt( 'campaign_btn_url' ), moon_shop_url() );
?>
<section id="campaign" class="moon-campaign moon-grain" data-moon-campaign style="--moon-campaign-fit:<?php echo esc_attr( moon_fit( 'campaign_image_fit', 'cover' ) ); ?>;--moon-campaign-position:<?php echo esc_attr( moon_pos( 'campaign_image_position', 'center' ) ); ?>;--moon-campaign-mobile-fit:<?php echo esc_attr( moon_fit( 'campaign_mobile_image_fit', 'cover' ) ); ?>">
	<?php
$moon_campaign_id = (int) moon_opt( 'campaign_image_id' );
$moon_campaign_mobile = (int) moon_opt( 'campaign_mobile_image_id' );
if ( $moon_campaign_id ) {
	if ( $moon_campaign_mobile && wp_get_attachment_image_url( $moon_campaign_mobile, 'full' ) ) {
		echo '<picture class="moon-campaign__picture"><source media="(max-width: 767px)" srcset="' . esc_url( wp_get_attachment_image_url( $moon_campaign_mobile, 'full' ) ) . '">';
	}
	echo wp_get_attachment_image( $moon_campaign_id, 'moon-wide', false, array( 'class' => 'moon-campaign__media', 'alt' => __( 'کمپین MOON', 'moon-theme' ), 'width' => 1920, 'height' => 1088, 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $moon_campaign_mobile && wp_get_attachment_image_url( $moon_campaign_mobile, 'full' ) ) { echo '</picture>'; }
} else {
	moon_image( 'campaign_image_id', 'campaign.jpg', 'moon-wide', array( 'class' => 'moon-campaign__media', 'alt' => __( 'کمپین MOON', 'moon-theme' ), 'width' => 1920, 'height' => 1088 ) );
}
	?>
	<div class="moon-campaign__shade"></div>

	<div class="moon-campaign__inner">
		<div class="moon-reveal">
			<p class="moon-eyebrow moon-campaign__eyebrow"><span dir="ltr"><?php echo esc_html( moon_opt( 'campaign_eyebrow' ) ); ?></span></p>
			<h2 class="moon-campaign__title" dir="ltr"><?php echo esc_html( moon_opt( 'campaign_title' ) ); ?></h2>
			<p class="moon-campaign__text"><?php echo esc_html( moon_opt( 'campaign_text' ) ); ?></p>
			<div class="moon-campaign__cta">
				<a class="moon-btn moon-btn--ghost" href="<?php echo esc_url( $moon_url ); ?>"><?php echo esc_html( moon_opt( 'campaign_btn_text' ) ); ?></a>
			</div>
		</div>
	</div>
</section>
