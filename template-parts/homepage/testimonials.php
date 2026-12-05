<?php
/**
 * Customer voices: approved WooCommerce reviews, with clearly labelled demo copy
 * until genuine customer reviews are available. Demo text is never represented as verified.
 *
 * @package Moon_Theme
 */

defined( 'ABSPATH' ) || exit;

if ( ! moon_is_woo() ) {
	return;
}

$moon_limit = 3; // Show exactly three of the latest approved customer reviews.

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

$moon_demo_quotes = array(
	array( 'text' => 'طراحی لباس ظریف و خوش‌دوخت بود و از انتخابم راضی‌ام.', 'name' => 'نمونه نظر مشتری ۱', 'date' => '', 'rating' => 5, 'verified' => false, 'product' => '', 'url' => '', 'demo' => true ),
	array( 'text' => 'رنگ محصول با تصاویر هماهنگ بود و بسته‌بندی مرتب به دستم رسید.', 'name' => 'نمونه نظر مشتری ۲', 'date' => '', 'rating' => 5, 'verified' => false, 'product' => '', 'url' => '', 'demo' => true ),
	array( 'text' => 'تجربه خرید ساده‌ای داشتم؛ توضیحات محصول برای انتخاب سایز کمک‌کننده بود.', 'name' => 'نمونه نظر مشتری ۳', 'date' => '', 'rating' => 4, 'verified' => false, 'product' => '', 'url' => '', 'demo' => true ),
);

while ( count( $moon_quotes ) < $moon_limit ) {
	$moon_quotes[] = $moon_demo_quotes[ count( $moon_quotes ) ];
}
$moon_quotes = array_slice( $moon_quotes, 0, $moon_limit );
$moon_has_demo = (bool) array_filter( $moon_quotes, function( $quote ) { return ! empty( $quote['demo'] ); } );
?>
<section id="voices" class="moon-testimonials" data-moon-testimonials>
	<div class="moon-testimonials__inner">
		<p class="moon-eyebrow moon-testimonials__eyebrow"><span dir="ltr">Voices</span></p>
		<?php if ( $moon_has_demo ) : ?>
			<p class="moon-testimonials__demo-note">متن‌های نمونه برای پیش‌نمایش هستند و نظر واقعی مشتری محسوب نمی‌شوند.</p>
		<?php endif; ?>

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
						<?php if ( ! empty( $quote['verified'] ) ) : ?>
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
