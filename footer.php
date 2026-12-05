<?php
/**
 * Document footer.
 *
 * @package Moon_Theme
 */

?>
</main><!-- #main -->

<?php
// Elementor's location renderer outputs markup; evaluate it exactly once.
$moon_has_elementor_footer = function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' );
if ( ! $moon_has_elementor_footer ) :
	get_template_part( 'template-parts/footer/promises' );
	if ( moon_opt( 'footer_newsletter', '1' ) ) :
		get_template_part( 'template-parts/footer/newsletter' );
	endif;
	get_template_part( 'template-parts/footer/site-footer' );
endif;
?>
<?php // Homepage SEO content belongs after the complete site footer, and nowhere else. ?>
<?php get_template_part( 'template-parts/footer/seo-box' ); ?>
<?php
/*
 * Quick view and the size guide dialog are only printed where their stylesheet
 * is loaded; on other screens they would fall out of the page flow and show up
 * under the footer.
 */
if ( wp_style_is( 'moon-shop', 'enqueued' ) ) {
	get_template_part( 'template-parts/footer/quick-view' );
}
?>
<?php get_template_part( 'template-parts/header/bottom-nav' ); ?>

<?php wp_footer(); ?>
</body>
</html>
