<?php
/**
 * Title: Call to action
 * Slug: tangnest-theme/call-to-action
 * Categories: tangnest
 * Description: A navy box with a heading, a short text and a button.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","backgroundColor":"navy","textColor":"white","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-white-color has-navy-background-color has-text-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","textColor":"white"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color"><?php esc_html_e( 'Write a heading here', 'tangnest-theme' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'Write one or two short sentences here.', 'tangnest-theme' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"turquoise","textColor":"navy"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-turquoise-background-color has-text-color has-background wp-element-button"><?php esc_html_e( 'Button text', 'tangnest-theme' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
