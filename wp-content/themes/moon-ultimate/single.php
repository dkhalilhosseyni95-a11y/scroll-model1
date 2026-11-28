<?php
/**
 * Editorial single-post template with reading tools and responsive sidebar.
 *
 * @package Moon_Theme
 */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$moon_post_id = get_the_ID();
	$moon_content = apply_filters( 'the_content', get_the_content() );
	$moon_toc = array();
	$moon_heading_counts = array();
	$moon_content = preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		function ( $matches ) use ( &$moon_toc, &$moon_heading_counts ) {
			$level = (int) $matches[1];
			$label = trim( wp_strip_all_tags( $matches[3] ) );
			$slug  = sanitize_title( $label );
			if ( '' === $slug ) {
				$slug = 'section';
			}
			$moon_heading_counts[ $slug ] = isset( $moon_heading_counts[ $slug ] ) ? $moon_heading_counts[ $slug ] + 1 : 1;
			$id = 1 === $moon_heading_counts[ $slug ] ? $slug : $slug . '-' . $moon_heading_counts[ $slug ];
			$moon_toc[] = array( 'id' => $id, 'title' => $label, 'level' => $level );
			$attrs = preg_replace( '/\s+id=(["\']).*?\1/i', '', $matches[2] );
			return '<h' . $level . $attrs . ' id="' . esc_attr( $id ) . '">' . $matches[3] . '</h' . $level . '>';
		},
		$moon_content
	);
	$moon_categories = get_the_category();
	$moon_tags = get_the_tags();
	$moon_related_ids = wp_get_post_categories( $moon_post_id );
	$moon_related = new WP_Query( array(
		'post_type' => 'post',
		'posts_per_page' => 3,
		'post__not_in' => array( $moon_post_id ),
		'category__in' => $moon_related_ids,
		'ignore_sticky_posts' => true,
		'no_found_rows' => true,
	) );
	?>
	<div class="moon-reading-progress" aria-hidden="true"><span data-moon-reading-progress></span></div>
	<article <?php post_class( 'moon-single moon-single--editorial' ); ?> data-moon-reading>
		<header class="moon-entry-header moon-entry-header--editorial">
			<div class="moon-entry-header__inner">
				<?php moon_breadcrumb(); ?>
				<?php if ( ! empty( $moon_categories ) ) : ?>
					<a class="moon-entry-category" href="<?php echo esc_url( get_category_link( $moon_categories[0]->term_id ) ); ?>"><?php echo esc_html( $moon_categories[0]->name ); ?></a>
				<?php endif; ?>
				<h1 class="moon-entry-header__title"><?php the_title(); ?></h1>
				<p class="moon-entry-header__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<div class="moon-entry-header__meta">
					<span><?php echo get_avatar( get_the_author_meta( 'ID' ), 36, '', '', array( 'class' => 'moon-entry-author__avatar' ) ); ?></span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span><?php echo esc_html( sprintf( __( '%s دقیقه مطالعه', 'moon-theme' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( $moon_content ) ) / 200 ) ) ) ); ?></span>
				</div>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="moon-entry-hero moon-entry-hero--editorial"><?php the_post_thumbnail( 'moon-wide', array( 'loading' => 'eager' ) ); ?></figure>
		<?php endif; ?>
		<div class="moon-single-layout">
			<aside class="moon-single-sidebar moon-single-sidebar--start">
				<?php if ( ! empty( $moon_toc ) && moon_blog_show( 'blog_toc' ) ) : ?>
					<nav class="moon-post-toc" aria-label="<?php esc_attr_e( 'فهرست مطالب', 'moon-theme' ); ?>">
						<h2><?php esc_html_e( 'در این مقاله', 'moon-theme' ); ?></h2>
						<ol>
							<?php foreach ( $moon_toc as $item ) : ?>
								<li class="moon-post-toc__level-<?php echo esc_attr( (string) $item['level'] ); ?>"><a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
				<div class="moon-post-share">
					<strong><?php esc_html_e( 'اشتراک‌گذاری', 'moon-theme' ); ?></strong>
					<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://t.me/share/url?url=' . rawurlencode( get_permalink() ) ); ?>">Telegram</a>
					<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( get_the_title() . ' ' . get_permalink() ) ); ?>">WhatsApp</a>
					<button type="button" data-moon-copy-link="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'کپی لینک', 'moon-theme' ); ?></button>
				</div>
			</aside>
			<div class="moon-single-main">
				<div class="moon-content moon-content--article"><?php echo $moon_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered post content. ?></div>
				<?php
				wp_link_pages( array(
					'before' => '<nav class="moon-pagination">',
					'after'  => '</nav>',
				) );
				?>
				<?php if ( $moon_tags ) : ?>
					<div class="moon-post-tags"><span><?php esc_html_e( 'برچسب‌ها:', 'moon-theme' ); ?></span><?php foreach ( $moon_tags as $tag ) : ?><a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a><?php endforeach; ?></div>
				<?php endif; ?>
				<nav class="moon-post-adjacent" aria-label="<?php esc_attr_e( 'مقالات قبلی و بعدی', 'moon-theme' ); ?>">
					<div><?php previous_post_link( '%link', '<span>' . esc_html__( 'مقاله قبلی', 'moon-theme' ) . '</span><strong>%title</strong>' ); ?></div>
					<div><?php next_post_link( '%link', '<span>' . esc_html__( 'مقاله بعدی', 'moon-theme' ) . '</span><strong>%title</strong>' ); ?></div>
				</nav>
				<?php if ( moon_blog_show( 'blog_related' ) && $moon_related->have_posts() ) : ?>
					<section class="moon-related-posts">
						<h2><?php esc_html_e( 'شاید این‌ها را هم دوست داشته باشید', 'moon-theme' ); ?></h2>
						<div class="moon-related-posts__grid">
							<?php while ( $moon_related->have_posts() ) : $moon_related->the_post(); ?>
								<a class="moon-related-post" href="<?php the_permalink(); ?>">
									<?php if ( has_post_thumbnail() ) : ?><span class="moon-related-post__image"><?php the_post_thumbnail( 'moon-card', array( 'loading' => 'lazy' ) ); ?></span><?php endif; ?>
									<strong><?php the_title(); ?></strong>
									<small><?php echo esc_html( get_the_date() ); ?></small>
								</a>
							<?php endwhile; ?>
						</div>
					</section>
				<?php endif; wp_reset_postdata(); ?>
			</div>
			<aside class="moon-single-sidebar moon-single-sidebar--end">
				<?php if ( moon_blog_show( 'blog_author_box' ) ) : ?>
				<div class="moon-author-card">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 64 ); ?>
					<strong><?php echo esc_html( get_the_author() ); ?></strong>
					<p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
				</div>
				<?php endif; ?>
			</aside>
		</div>
	</article>
	<?php
	moon_comments();
endwhile;
get_footer();
