<?php
/**
 * Customer voices: approved WooCommerce product reviews only.
 *
 * Nothing is fabricated here. When the store has no approved review the section
 * is not printed at all, so the homepage never shows sample testimonials.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! moon_is_woo() ) {
	return;
}

$moon_limit = max( 3, min( 12, (int) moon_opt( 'voices_limit', 6 ) ) );

$moon_reviews = get_comments( array(
	'post_type' => 'product',
	'status'    => 'approve',
	'number'    => $moon_limit,
	'orderby'   => 'comment_date_gmt',
	'order'     => 'DESC',
) );

$moon_quotes = array();

foreach ( $moon_reviews as $moon_review ) {
	$moon_text = trim( wp_strip_all_tags( $moon_review->comment_content ) );

	if ( '' === $moon_text ) {
		continue;
	}

	$moon_rating   = (int) get_comment_meta( $moon_review->comment_ID, 'rating', true );
	$moon_verified = function_exists( 'wc_review_is_from_verified_owner' ) ? wc_review_is_from_verified_owner( $moon_review->comment_ID ) : false;
	$moon_product  = get_post( (int) $moon_review->comment_post_ID );

	$moon_quotes[] = array(
		'text'     => $moon_text,
		'name'     => get_comment_author( $moon_review ),
		'date'     => get_comment_date( '', $moon_review ),
		'rating'   => $moon_rating,
		'verified' => $moon_verified,
		'product'  => $moon_product ? $moon_product->post_title : '',
		'url'      => $moon_product ? get_permalink( $moon_product ) : '',
	);
}

if ( empty( $moon_quotes ) ) {
	return;
}
?>
<section id="voices" class="moon-testimonials" data-moon-testimonials>
	<div class="moon-testimonials__inner">
		<p class="moon-eyebrow moon-testimonials__eyebrow"><span dir="ltr">Voices</span></p>

		<div class="moon-testimonials__stage">
			<?php foreach ( $moon_quotes as $index => $quote ) : ?>
				<blockquote class="moon-testimonials__item<?php echo 0 === $index ? ' is-active' : ''; ?>" data-moon-quote="<?php echo esc_attr( (string) $index ); ?>">
					<?php if ( $quote['rating'] > 0 ) : ?>
						<span class="moon-stars" style="--rating:<?php echo esc_attr( (string) ( $quote['rating'] / 5 * 100 ) ); ?>%" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: rating out of five. */ __( 'امتیاز %s از ۵', 'moon-theme' ), moon_fa_digits( (string) $quote['rating'] ) ) ); ?>"></span>
					<?php endif; ?>
					<p class="moon-testimonials__quote">«<?php echo esc_html( $quote['text'] ); ?>»</p>
					<footer class="moon-testimonials__author">
						<span><?php echo esc_html( $quote['name'] ); ?></span>
						<?php if ( $quote['product'] && $quote['url'] ) : ?>
							<a href="<?php echo esc_url( $quote['url'] ); ?>"><?php echo esc_html( $quote['product'] ); ?></a>
						<?php endif; ?>
						<?php if ( $quote['verified'] ) : ?>
							<span class="moon-testimonials__verified"><?php esc_html_e( 'خرید تأییدشده', 'moon-theme' ); ?></span>
						<?php endif; ?>
					</footer>
				</blockquote>
			<?php endforeach; ?>
		</div>

		<div class="moon-testimonials__dots">
			<?php foreach ( $moon_quotes as $index => $quote ) : ?>
				<button type="button" class="moon-testimonials__dot<?php echo 0 === $index ? ' is-active' : ''; ?>" data-moon-quote-dot="<?php echo esc_attr( (string) $index ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'نظر %s', 'moon-theme' ), number_format_i18n( $index + 1 ) ) ); ?>"></button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
