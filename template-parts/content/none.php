<?php
/**
 * Nothing found.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tn-none">
	<p><?php esc_html_e( 'Nothing was found here. Try a search.', 'tangnest-theme' ); ?></p>
	<?php get_search_form(); ?>
</div>
