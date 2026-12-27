<?php
/**
 * Site footer and page closing. Tutor LMS also calls this file through get_footer().
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'template-parts/footer/footer' );
wp_footer();
?>
</body>
</html>
