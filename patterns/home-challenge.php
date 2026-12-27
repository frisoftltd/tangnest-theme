<?php
/**
 * Title: Tangnest: Robot challenge
 * Slug: tangnest-theme/home-challenge
 * Categories: tangnest
 * Description: A small game. The button with the class tn-challenge__goal is the right distance. Each line of the list belongs to the button in the same place.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tn-section tn-section--navy"} -->
<section class="wp-block-group alignfull tn-section tn-section--navy"><!-- wp:group {"className":"tn-wrap"} -->
<div class="wp-block-group tn-wrap"><!-- wp:paragraph {"className":"tn-eyebrow"} -->
<p class="tn-eyebrow">Robot challenge</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What happens when the robot goes too far?</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"tn-challenge"} -->
<div class="wp-block-group tn-challenge"><!-- wp:group {"className":"tn-challenge__text"} -->
<div class="wp-block-group tn-challenge__text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Try a challenge with your child</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The flag is 600 mm away. Choose how far the robot should drive.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"tn-challenge__buttons"} -->
<div class="wp-block-buttons tn-challenge__buttons"><!-- wp:button {"tagName":"button","className":"tn-button tn-button--main"} -->
<div class="wp-block-button tn-button tn-button--main"><button type="button" class="wp-block-button__link wp-element-button">400 mm</button></div>
<!-- /wp:button -->
<!-- wp:button {"tagName":"button","className":"tn-button tn-button--main tn-challenge__goal"} -->
<div class="wp-block-button tn-button tn-button--main tn-challenge__goal"><button type="button" class="wp-block-button__link wp-element-button">600 mm</button></div>
<!-- /wp:button -->
<!-- wp:button {"tagName":"button","className":"tn-button tn-button--main"} -->
<div class="wp-block-button tn-button tn-button--main"><button type="button" class="wp-block-button__link wp-element-button">800 mm</button></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tn-challenge__result"} -->
<div class="wp-block-group tn-challenge__result"><!-- wp:paragraph {"className":"tn-challenge__message"} -->
<p class="tn-challenge__message">Start at 0 mm. Aim for the flag.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"tn-challenge__answers"} -->
<ul class="wp-block-list tn-challenge__answers"><!-- wp:list-item -->
<li>400 mm: 200 mm short. What distance would you try next?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>600 mm: You reached the flag! How did you know where to stop?</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>800 mm: 200 mm too far. What would you change?</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
