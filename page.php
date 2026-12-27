<?php
/**
 * A page.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="tn-main">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content/content' );
	}
	?>
</main>
<?php
get_footer();
