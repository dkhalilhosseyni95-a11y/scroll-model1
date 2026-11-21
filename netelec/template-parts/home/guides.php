<?php
/**
 * Homepage: buying guides.
 *
 * @package Netelec
 */

$netelec_count = max( 1, (int) netelec_opt( 'guides_count' ) );
$netelec_term  = get_category_by_slug( 'buying-guides' );

$netelec_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => $netelec_count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( $netelec_term ) {
	$netelec_args['cat'] = $netelec_term->term_id;
}

$netelec_query = new WP_Query( $netelec_args );

if ( ! $netelec_query->have_posts() ) {
	return;
}

$netelec_archive = $netelec_term ? get_category_link( $netelec_term ) : netelec_blog_url();
?>
<section class="section section--guides">
	<div class="container">
		<?php netelec_section_head( netelec_opt( 'guides_title' ), $netelec_archive ); ?>
		<ul class="guide-grid">
			<?php
			while ( $netelec_query->have_posts() ) :
				$netelec_query->the_post();
				?>
				<li class="guide-card">
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'netelec-blog', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); ?>
						<?php endif; ?>
						<span class="guide-card__body">
							<strong><?php the_title(); ?></strong>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
						</span>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	</div>
</section>
<?php
wp_reset_postdata();
