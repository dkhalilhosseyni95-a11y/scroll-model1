<?php
/**
 * Home hero — mirrors web/src/components/home/Hero.tsx.
 *
 * @package Netelec
 */

$netelec_tree = function_exists( 'netelec_mega_menu_tree' ) ? netelec_mega_menu_tree() : array();

$netelec_bg_id    = (int) netelec_opt( 'hero_bg_id' );
$netelec_bg_url   = $netelec_bg_id ? wp_get_attachment_image_url( $netelec_bg_id, 'full' ) : '';
$netelec_overlay  = max( 0, min( 95, (int) netelec_opt( 'hero_bg_overlay' ) ) ) / 100;
$netelec_position = in_array( netelec_opt( 'hero_bg_position' ), array( 'center', 'top', 'bottom', 'left', 'right' ), true ) ? netelec_opt( 'hero_bg_position' ) : 'center';
$netelec_style    = '';

if ( $netelec_bg_url ) {
	$netelec_style = sprintf(
		'background-image:linear-gradient(100deg, rgba(6,17,33,%1$s) 0%%, rgba(6,17,33,%2$s) 52%%, rgba(6,17,33,%3$s) 100%%), url("%4$s");background-position:%5$s;',
		esc_attr( round( $netelec_overlay, 3 ) ),
		esc_attr( round( $netelec_overlay * 0.86, 3 ) ),
		esc_attr( round( $netelec_overlay * 0.6, 3 ) ),
	 esc_url( $netelec_bg_url ),
		esc_attr( $netelec_position )
	);
}

$netelec_orb_id = (int) netelec_opt( 'hero_image_id' );
if ( ! $netelec_orb_id && function_exists( 'wc_get_products' ) ) {
	$netelec_featured = wc_get_products(
		array(
			'limit'    => 1,
			'featured' => true,
			'status'   => 'publish',
		)
	);
	$netelec_orb_id = $netelec_featured ? $netelec_featured[0]->get_image_id() : 0;
}
?>
<section class="hero">
	<div class="container">
		<div class="hero__panel<?php echo $netelec_bg_url ? ' hero__panel--image' : ''; ?>"<?php echo $netelec_style ? ' style="' . esc_attr( $netelec_style ) . '"' : ''; ?>>
			<div class="hero__content">
				<?php if ( netelec_opt( 'hero_badge' ) ) : ?>
					<span class="hero__eyebrow">
						<?php netelec_icon( 'zap', 'nc-icon--sm' ); ?>
						<?php echo esc_html( netelec_opt( 'hero_badge' ) ); ?>
					</span>
				<?php endif; ?>

				<h1 class="hero__title"><?php echo wp_kses( (string) netelec_opt( 'hero_title' ), array( 'br' => array(), 'em' => array() ) ); ?></h1>

				<p class="hero__lead"><?php echo esc_html( netelec_opt( 'hero_desc' ) ); ?></p>

				<div class="hero__actions">
					<?php if ( netelec_opt( 'hero_btn_text' ) ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( netelec_opt( 'hero_btn_url' ) ); ?>">
							<?php echo esc_html( netelec_opt( 'hero_btn_text' ) ); ?>
							<?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( netelec_opt( 'hero_btn2_text' ) ) : ?>
						<a class="btn btn--light" href="<?php echo esc_url( netelec_opt( 'hero_btn2_url' ) ); ?>">
							<?php echo esc_html( netelec_opt( 'hero_btn2_text' ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="hero__visual" aria-hidden="true">
				<?php if ( $netelec_orb_id ) : ?>
					<div class="hero__orb">
						<?php echo wp_get_attachment_image( $netelec_orb_id, 'large', false, array( 'alt' => '', 'loading' => 'eager' ) ); ?>
					</div>
				<?php endif; ?>
				<span class="hero__chip hero__chip--a">
					<?php netelec_icon( 'shield', 'nc-icon--sm' ); ?>
					ضمانت اصالت کالا
				</span>
				<span class="hero__chip hero__chip--b">
					<?php netelec_icon( 'headset', 'nc-icon--sm' ); ?>
					مشاوره فنی رایگان
				</span>
			</div>
		</div>

		<?php if ( $netelec_tree ) : ?>
			<div class="trust-strip">
				<?php foreach ( array_slice( $netelec_tree, 0, 6 ) as $netelec_row ) : ?>
					<a class="trust-strip__item" href="<?php echo esc_url( get_term_link( $netelec_row['term'] ) ); ?>">
						<span class="trust-strip__icon"><?php netelec_icon( 'arrow-left', 'nc-icon--sm' ); ?></span>
						<span>
							<strong><?php echo esc_html( $netelec_row['term']->name ); ?></strong>
							<span>مشاهده محصولات</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
