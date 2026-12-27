<?php
/**
 * Site footer: logo, footer menu, copyright.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tn_menu = \Tangnest\Theme\Setup::menu( \Tangnest\Theme\Setup::MENU_FOOTER, 1 );
?>
<footer class="site-footer">
	<div class="tn-footer">
		<?php get_template_part( 'template-parts/header/branding' ); ?>
		<?php if ( '' !== $tn_menu ) : ?>
			<nav class="tn-footer__nav" aria-label="<?php esc_attr_e( 'Footer menu', 'tangnest-theme' ); ?>">
				<?php echo $tn_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- from wp_nav_menu(). ?>
			</nav>
		<?php endif; ?>
		<p class="tn-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	</div>
</footer>
