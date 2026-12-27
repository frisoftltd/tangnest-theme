<?php
/**
 * Title: Tangnest: Programs
 * Slug: tangnest-theme/home-programs
 * Categories: tangnest
 * Description: Program cards. To add a program, duplicate a card and change it.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Patterns;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section tn-section--mist"} -->
<section id="programs" class="wp-block-group alignfull tn-section tn-section--mist"><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:paragraph {"className":"tn-eyebrow"} -->
<p class="tn-eyebrow">September 2026 to June 2027</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Choose your child’s learning adventure</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"tn-grid tn-grid--programs"} -->
<div class="wp-block-group tn-grid tn-grid--programs"><!-- wp:group {"tagName":"article","className":"tn-card-program"} -->
<article class="wp-block-group tn-card-program"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tn-card-program__picture"} -->
<figure class="wp-block-image size-full tn-card-program__picture"><img src="<?php echo esc_url( TNT_URI . '/assets/images/robotics-lab-608.webp' ); ?>" alt="A yellow, green and blue robot on four wheels, built from parts, on a wooden table"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"tn-mode"} -->
<p class="tn-mode">Physical robotics, in person</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/courses/robotics-coding-lab/' ) ); ?>">Robotics &amp; Coding Lab</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Build. Code. Solve.</strong> Children build and code real robots.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>3 hours every weekend at the Tangnest Lab, Kigali.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tn-price"} -->
<p class="tn-price"><strong>75,000 Rwf</strong> / month</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php echo Patterns::button( 'View program', home_url( '/courses/robotics-coding-lab/' ), 'tn-button tn-button--main' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo Patterns::button( 'Book a free session', Patterns::whatsapp( true ), 'tn-button tn-button--outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:buttons --></article>
<!-- /wp:group -->

<!-- wp:group {"tagName":"article","className":"tn-card-program"} -->
<article class="wp-block-group tn-card-program"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tn-card-program__picture"} -->
<figure class="wp-block-image size-full tn-card-program__picture"><img src="<?php echo esc_url( TNT_URI . '/assets/images/virtual-robotics-608.webp' ); ?>" alt="A small white robot on a glowing road that leads to a castle"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"tn-mode"} -->
<p class="tn-mode">Online robotics</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/courses/computer-science-virtual-robotics/' ) ); ?>">Computer Science &amp; Virtual Robotics</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Think like a programmer.</strong> Children program virtual robots in VEXcode VR.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Online sessions, plus holiday labs in December and April.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tn-price"} -->
<p class="tn-price"><strong>47,500 Rwf</strong> / month</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php echo Patterns::button( 'View program', home_url( '/courses/computer-science-virtual-robotics/' ), 'tn-button tn-button--main' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:buttons --></article>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"tn-note"} -->
<p class="tn-note">Both programs run from September 2026 to June 2027 and end with a STEM Showcase.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
