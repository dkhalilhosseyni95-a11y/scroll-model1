<?php
/**
 * Document footer.
 *
 * @package Moon_Theme
 */

?>
</main><!-- #main -->

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<?php get_template_part( 'template-parts/footer/promises' ); ?>
<?php if ( moon_opt( 'footer_newsletter', '1' ) ) : ?>
<?php get_template_part( 'template-parts/footer/newsletter' ); ?>
<?php endif; ?>
<?php get_template_part( 'template-parts/footer/site-footer' ); ?>
<?php endif; ?>
<?php
// Homepage SEO content belongs after the visual footer, as a compact,
// crawlable disclosure with real internal links rather than another main
// content section.
if ( is_front_page() ) {
	get_template_part( 'template-parts/homepage/seo-intro' );
}
?>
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
