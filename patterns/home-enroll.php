<?php
/**
 * Title: Tangnest: How to enroll
 * Slug: tangnest-theme/home-enroll
 * Categories: tangnest
 * Description: Three steps and the Enroll button. The address comes from Appearance > Customize > Header button.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Patterns;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section "} -->
<section class="wp-block-group alignfull tn-section "><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:paragraph {"className":"tn-eyebrow"} -->
<p class="tn-eyebrow">Getting started</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">How to enroll</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"tn-grid tn-grid--three"} -->
<div class="wp-block-group tn-grid tn-grid--three"><!-- wp:group {"className":"tn-step"} -->
<div class="wp-block-group tn-step"><!-- wp:paragraph {"className":"tn-number"} -->
<p class="tn-number">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Choose a program</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pick the setting and schedule that suit your child.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tn-step"} -->
<div class="wp-block-group tn-step"><!-- wp:paragraph {"className":"tn-number"} -->
<p class="tn-number">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Register</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Enter your details, then add your children.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tn-step"} -->
<div class="wp-block-group tn-step"><!-- wp:paragraph {"className":"tn-number"} -->
<p class="tn-number">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pay the invoice</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Check the total for your family and pay through IremboPay.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php echo Patterns::button( 'Enroll Now', '', 'tn-button tn-button--main tn-enroll' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
