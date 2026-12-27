<?php
/**
 * One item in a list.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'tn-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'tn-card', array( 'class' => 'tn-card__image', 'alt' => '' ) ); ?>
	<?php endif; ?>
	<div class="tn-card__body">
		<?php the_title( '<h2 class="tn-card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<div class="tn-card__text"><?php the_excerpt(); ?></div>
	</div>
</article>
