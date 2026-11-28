<?php
/**
 * Archive (categories, tags, authors, dates).
 *
 * @package Moon_Theme
 */


defined( 'ABSPATH' ) || exit;

get_header();

moon_page_header();
?>
<div class="<?php echo esc_attr( moon_posts_class() ); ?>">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/card' );
		endwhile;
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/none' ); ?>
	<?php endif; ?>
</div>

<?php moon_pagination(); ?>
<?php get_footer(); ?>
