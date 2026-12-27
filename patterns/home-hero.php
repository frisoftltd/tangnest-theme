<?php
/**
 * Title: Tangnest: Hero
 * Slug: tangnest-theme/home-hero
 * Categories: tangnest
 * Description: Large heading, two buttons and the picture of the two children.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Patterns;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section tn-hero tn-section--navy"} -->
<section class="wp-block-group alignfull tn-section tn-hero tn-section--navy"><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:group {"className":"tn-hero__text"} -->
<div class="wp-block-group tn-hero__text"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">We teach children <em>how to think</em> with technology.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Robotics, coding and computer science are our tools. Thinking is our goal.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php echo Patterns::button( 'Book a free session', Patterns::whatsapp( true ), 'tn-button tn-button--gold' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo Patterns::button( 'See our programs', '#programs', 'tn-button tn-button--outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tn-hero__picture"} -->
<figure class="wp-block-image size-full tn-hero__picture"><img src="<?php echo esc_url( TNT_URI . '/assets/images/hero-1536.webp' ); ?>" alt="Two children with a laptop look at a glowing model of a robot rover, with the green hills of Kigali behind them"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
