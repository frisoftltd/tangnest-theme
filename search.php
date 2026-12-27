<?php
/**
 * Search results.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="tn-main tn-main--list">
	<h1 class="tn-title">
		<?php
		/* translators: %s: search words. */
		echo esc_html( sprintf( __( 'Search results for: %s', 'tangnest-theme' ), get_search_query( false ) ) );
		?>
	</h1>
	<?php if ( have_posts() ) : ?>
		<div class="tn-list">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content/card' );
			}
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
