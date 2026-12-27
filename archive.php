<?php
/**
 * Categories, tags, dates and other archives.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="tn-main tn-main--list">
	<?php
	the_archive_title( '<h1 class="tn-title">', '</h1>' );
	the_archive_description( '<div class="tn-meta">', '</div>' );
	?>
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
