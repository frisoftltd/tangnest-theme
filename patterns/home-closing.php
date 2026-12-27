<?php
/**
 * Title: Tangnest: Last call to action
 * Slug: tangnest-theme/home-closing
 * Categories: tangnest
 * Description: Enroll and WhatsApp buttons.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Patterns;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section tn-section--navy tn-section--closing"} -->
<section class="wp-block-group alignfull tn-section tn-section--navy tn-section--closing"><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:paragraph {"className":"tn-eyebrow"} -->
<p class="tn-eyebrow">Tangnest STEM Academy</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ready to get started?</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php echo Patterns::button( 'Enroll Now', '', 'tn-button tn-button--main tn-enroll' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo Patterns::button( 'Ask on WhatsApp', Patterns::whatsapp(), 'tn-button tn-button--outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
