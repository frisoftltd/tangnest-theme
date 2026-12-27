<?php
/**
 * The list of posts, and the fallback for every page without its own template.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="tn-main tn-main--list">
	<h1 class="tn-title"><?php echo esc_html( is_home() && ! is_front_page() ? single_post_title( '', false ) : get_bloginfo( 'name' ) ); ?></h1>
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
