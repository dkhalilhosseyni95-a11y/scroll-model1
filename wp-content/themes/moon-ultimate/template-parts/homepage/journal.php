<?php
/**
 * Latest editorial articles on the homepage.
 *
 * @package Moon_Theme
 */
defined( 'ABSPATH' ) || exit;

if ( ! (bool) moon_opt( 'home_blog_enabled', 1 ) ) {
	return;
}

$count = max( 3, min( 8, absint( moon_opt( 'home_blog_count', 3 ) ) ) );
$posts = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $posts->have_posts() ) {
	return;
}
?>
<section class="moon-journal" aria-labelledby="moon-journal-title">
	<div class="moon-journal__inner">
		<header class="moon-journal__head">
			<div>
				<span class="moon-eyebrow" dir="ltr">THE MOON JOURNAL</span>
				<h2 id="moon-journal-title"><?php echo esc_html( moon_opt( 'home_blog_title', 'از مجله مون' ) ); ?></h2>
				<p><?php esc_html_e( 'ایده‌ها، راهنماها و روایت‌هایی برای انتخاب آگاهانه‌تر', 'moon-theme' ); ?></p>
			</div>
			<?php
			$posts_page_id = (int) get_option( 'page_for_posts' );
			if ( $posts_page_id ) :
				?>
				<a class="moon-journal__all" href="<?php echo esc_url( get_permalink( $posts_page_id ) ); ?>"><?php esc_html_e( 'همه مقاله‌ها', 'moon-theme' ); ?> <span aria-hidden="true">←</span></a>
			<?php endif; ?>
		</header>
		<div class="moon-journal__grid">
			<?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
				<article <?php post_class( 'moon-journal-card' ); ?>>
					<a class="moon-journal-card__image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'moon-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php else : ?>
							<span class="moon-journal-card__no-image" aria-hidden="true"><span dir="ltr">MOON JOURNAL</span></span>
						<?php endif; ?>
					</a>
					<div class="moon-journal-card__body">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
						<a class="moon-journal-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'ادامه مطلب', 'moon-theme' ); ?> <span aria-hidden="true">←</span></a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>
