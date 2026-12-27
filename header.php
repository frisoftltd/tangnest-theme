<?php
/**
 * Page opening and site header. Tutor LMS also calls this file through get_header().
 *
 * No content wrapper is opened here: templates open their own <main>.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add( 'tn-js' );</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="tn-skip-link" href="#tn-content"><?php esc_html_e( 'Skip to content', 'tangnest-theme' ); ?></a>
<header class="site-header">
	<div class="tn-bar">
		<?php
		get_template_part( 'template-parts/header/branding' );
		get_template_part( 'template-parts/header/navigation' );
		?>
	</div>
</header>
<div id="tn-content" class="tn-content-start" tabindex="-1"></div>
