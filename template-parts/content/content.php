<?php
/**
 * A full page or post.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'tn-article' ); ?>>
	<?php if ( ! is_front_page() ) : ?>
		<header class="tn-article__head">
			<?php the_title( '<h1 class="tn-title">', '</h1>' ); ?>
			<?php if ( is_singular( 'post' ) ) : ?>
				<p class="tn-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
			<?php endif; ?>
		</header>
	<?php endif; ?>
	<div class="tn-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="tn-page-links" aria-label="' . esc_attr__( 'Pages of this article', 'tangnest-theme' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
