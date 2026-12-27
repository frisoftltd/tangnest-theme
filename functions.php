<?php
/**
 * Constants and loading of the inc/ files. Nothing else belongs here.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TNT_VERSION', '0.2.0' ); // Keep equal to Version in style.css.
define( 'TNT_GITHUB_REPO', 'frisoftltd/tangnest-theme' );
define( 'TNT_DIR', get_template_directory() );
define( 'TNT_URI', get_template_directory_uri() );

require_once TNT_DIR . '/inc/Setup.php';
require_once TNT_DIR . '/inc/Assets.php';
require_once TNT_DIR . '/inc/Patterns.php';
require_once TNT_DIR . '/inc/Links.php';
require_once TNT_DIR . '/inc/Contact.php';
require_once TNT_DIR . '/inc/Blocks.php';
require_once TNT_DIR . '/inc/Customizer.php';
require_once TNT_DIR . '/inc/Update/GitHubUpdater.php';
require_once TNT_DIR . '/inc/Admin/ThemePage.php';

Tangnest\Theme\Setup::register();
Tangnest\Theme\Assets::register();
Tangnest\Theme\Patterns::register();
Tangnest\Theme\Blocks::register();
Tangnest\Theme\Customizer::register();

$tnt_updater = new Tangnest\Theme\Update\GitHubUpdater( TNT_GITHUB_REPO, TNT_VERSION );
$tnt_updater->register();
( new Tangnest\Theme\Admin\ThemePage( $tnt_updater ) )->register();
unset( $tnt_updater );
