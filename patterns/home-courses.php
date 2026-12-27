<?php
/**
 * Title: Tangnest: Link to all courses
 * Slug: tangnest-theme/home-courses
 * Categories: tangnest
 * Description: One simple link to the course list.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section tn-section--line"} -->
<section class="wp-block-group alignfull tn-section tn-section--line"><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:paragraph {"className":"tn-more"} -->
<p class="tn-more"><a href="<?php echo esc_url( home_url( '/course-list/' ) ); ?>">See all courses</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
