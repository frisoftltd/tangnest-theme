<?php
/**
 * Main menu and header buttons. On phones they open with the Menu button.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

ob_start();
get_template_part( 'template-parts/header/actions' );
$tn_actions = trim( ob_get_clean() );
$tn_menu    = \Tangnest\Theme\Setup::menu( \Tangnest\Theme\Setup::MENU_MAIN, 2 );

if ( '' === $tn_menu && '' === $tn_actions ) {
	return;
}
?>
<button type="button" class="tn-menu-toggle" aria-expanded="false" aria-controls="tn-panel">
	<span class="tn-menu-toggle__icon" aria-hidden="true"></span>
	<?php esc_html_e( 'Menu', 'tangnest-theme' ); ?>
</button>
<div class="tn-panel" id="tn-panel">
	<?php if ( '' !== $tn_menu ) : ?>
		<nav class="tn-nav" aria-label="<?php esc_attr_e( 'Main menu', 'tangnest-theme' ); ?>">
			<?php echo $tn_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- from wp_nav_menu(). ?>
		</nav>
	<?php endif; ?>
	<?php echo $tn_actions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in actions.php. ?>
</div>
