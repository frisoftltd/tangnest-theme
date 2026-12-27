<?php
/**
 * Page not found.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="tn-main tn-main--list">
	<h1 class="tn-title"><?php esc_html_e( 'Page not found', 'tangnest-theme' ); ?></h1>
	<?php get_template_part( 'template-parts/content/none' ); ?>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'tangnest-theme' ); ?></a></p>
</main>
<?php
get_footer();
