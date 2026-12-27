<?php
/**
 * Title: Tangnest: Questions
 * Slug: tangnest-theme/home-questions
 * Categories: tangnest
 * Description: Questions of parents, with answers that open.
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
<p class="tn-eyebrow">Parent questions</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Before you enroll</h2>
<!-- /wp:heading -->

<!-- wp:details {"className":"tn-question"} -->
<details class="wp-block-details tn-question"><summary>What age are the programs for?</summary><!-- wp:paragraph -->
<p>Children aged 8 to 12.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"tn-question"} -->
<details class="wp-block-details tn-question"><summary>Which program is right for my child?</summary><!-- wp:paragraph -->
<p>Robotics &amp; Coding Lab: your child builds and codes real robots in person, 3 hours every weekend at the Tangnest Lab in Kigali.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Computer Science &amp; Virtual Robotics: your child programs virtual robots in VEXcode VR in online sessions, plus holiday labs in December and April.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"tn-question"} -->
<details class="wp-block-details tn-question"><summary>Can we try before we enroll?</summary><!-- wp:paragraph -->
<p>Yes. The first Robotics &amp; Coding Lab session is free. <a href="<?php echo esc_url( Patterns::whatsapp( true ) ); ?>">Ask for it on WhatsApp</a> and we confirm the time.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"tn-question"} -->
<details class="wp-block-details tn-question"><summary>What do we need for online learning?</summary><!-- wp:paragraph -->
<p>A laptop and stable internet.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"className":"tn-question"} -->
<details class="wp-block-details tn-question"><summary>How do I pay?</summary><!-- wp:paragraph -->
<p>You register, receive one invoice for the family, and pay it through IremboPay.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
