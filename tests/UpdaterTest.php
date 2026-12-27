<?php
require __DIR__ . '/bootstrap.php';
require TN_THEME . '/functions.php';

use Tangnest\Theme\Admin\ThemePage;
use Tangnest\Theme\Update\GitHubUpdater as U;

const BASE = 'https://github.com/frisoftltd/tangnest-theme/releases/download/';

function answer( $tag, $name = 'tangnest-theme.zip', $url = null ) {
	$assets = null === $name ? array() : array( array( 'name' => $name, 'browser_download_url' => null === $url ? BASE . $tag . '/' . $name : $url ) );
	return array(
		'response' => array( 'code' => 200 ),
		'body'     => json_encode( array( 'tag_name' => $tag, 'body' => '<script>bad()</script> Notes', 'assets' => $assets, 'zipball_url' => 'https://api.github.com/source.zip' ) ),
	);
}
function status( $code ) {
	return array( 'response' => array( 'code' => $code ), 'body' => '{}' );
}
function fresh( $response ) {
	T::$transients = array();
	T::$ttl        = array();
	T::$http       = array();
	T::$response   = $response;
	return new U( TNT_GITHUB_REPO, '0.1.0' );
}
function checked( $version = '0.1.0' ) {
	return (object) array( 'checked' => array( 'tangnest-theme' => $version ) );
}

/* Offers */
$t = fresh( answer( 'v0.2.0' ) )->inject_update( checked() );
$e = isset( $t->response['tangnest-theme'] ) ? $t->response['tangnest-theme'] : null;
T::check( 'newer version: offered as an array with the right keys', is_array( $e ) && array( 'theme', 'new_version', 'url', 'package', 'requires', 'requires_php' ) === array_keys( $e ) );
T::check( 'newer version: 0.2.0, own zip, not in no_update', '0.2.0' === $e['new_version'] && BASE . 'v0.2.0/tangnest-theme.zip' === $e['package'] && ! $t->no_update );
T::check( 'newer version: details open on our own page', 0 === strpos( $e['url'], 'https://site.example/wp-admin/themes.php?page=tangnest-theme' ) );
T::check( 'request: address, 15 seconds, User-Agent without the site address', 'https://api.github.com/repos/frisoftltd/tangnest-theme/releases/latest' === T::$http[0][0] && 15 === T::$http[0][1]['timeout'] && 'TangnestTheme/0.1.0' === T::$http[0][1]['user-agent'] && false === strpos( json_encode( T::$http ), 'site.example' ) );
T::check( 'good answer cached 6 hours', 21600 === T::$ttl[ U::CACHE_KEY ] );
( new U( TNT_GITHUB_REPO, '0.1.0' ) )->get_release();
T::check( 'cached answer: GitHub not asked again', 1 === count( T::$http ) );

foreach ( array( 'same version' => 'v0.1.0', 'older version' => 'v0.0.9' ) as $name => $tag ) {
	$t = fresh( answer( $tag ) )->inject_update( checked() );
	T::check( $name . ': no offer, entry in no_update', ! $t->response && '0.1.0' === $t->no_update['tangnest-theme']['new_version'] && '' === $t->no_update['tangnest-theme']['package'] );
}
$t = fresh( answer( 'v0.10.0' ) )->inject_update( checked( '0.9.0' ) );
T::check( '0.10.0 is newer than 0.9.0', isset( $t->response['tangnest-theme'] ) );
$t = fresh( answer( 'v0.2.0' ) )->inject_update( checked( '0.2.0' ) );
T::check( 'just updated while old code still runs: not offered again', ! $t->response && isset( $t->no_update['tangnest-theme'] ) );

/* Problems */
$cases = array(
	'no zip'                => answer( 'v0.2.0', null ),
	'wrong zip name'        => answer( 'v0.2.0', 'other.zip' ),
	'zip from another repo' => answer( 'v0.2.0', 'tangnest-theme.zip', 'https://github.com/someone/else/releases/download/v0.2.0/tangnest-theme.zip' ),
	'GitHub 404'            => status( 404 ),
	'GitHub 403'            => status( 403 ),
	'GitHub unreachable'    => new WP_Error( 'http', 'Could not resolve host' ),
	'not JSON'              => array( 'response' => array( 'code' => 200 ), 'body' => '<html>' ),
	'JSON without a tag'    => array( 'response' => array( 'code' => 200 ), 'body' => '{"x":1}' ),
	'tag is not a version'  => answer( 'latest' ),
);
foreach ( $cases as $name => $response ) {
	$t     = fresh( $response )->inject_update( checked() );
	$paused = 900 === T::$ttl[ U::ERROR_KEY ] && ! isset( T::$transients[ U::CACHE_KEY ] );
	( new U( TNT_GITHUB_REPO, '0.1.0' ) )->inject_update( checked() );
	T::check( $name . ': no offer, not cached, 15 minute pause', ! $t->response && isset( $t->no_update['tangnest-theme'] ) && $paused && 1 === count( T::$http ) );
}
$u = fresh( null );
T::check( 'unfinished check is left alone', false === $u->inject_update( false ) && ! isset( $u->inject_update( new stdClass() )->response ) && ! T::$http );
$t = fresh( answer( 'v0.2.0' ) )->inject_update( (object) array( 'checked' => array( 'other' => '1' ) ) );
T::check( 'check without this theme: no entry', ! isset( $t->response ) );

/* Folder name */
class FS {
	public $files;
	public $moves = array();
	public function __construct( $files ) {
		$this->files = $files;
	}
	public function exists( $path ) {
		return isset( $this->files[ $path ] );
	}
	public function get_contents( $path ) {
		return $this->files[ $path ];
	}
	public function move( $from, $to, $overwrite = false ) {
		$this->moves[] = array( $from, $to );
		return true;
	}
}
$css  = file_get_contents( TN_THEME . '/style.css' );
$ours = array( 'theme' => 'tangnest-theme' );
$fix  = function ( $source, $files, $extra ) {
	$GLOBALS['wp_filesystem'] = new FS( $files );
	return fresh( null )->fix_source_folder( $source, '/up/x', null, $extra );
};
T::check( 'right folder name: kept', '/up/x/tangnest-theme/' === $fix( '/up/x/tangnest-theme/', array( '/up/x/tangnest-theme/style.css' => $css ), $ours ) && ! $GLOBALS['wp_filesystem']->moves );
T::check( 'wrong folder name: renamed', '/up/x/tangnest-theme/' === $fix( '/up/x/theme-0.2.0/', array( '/up/x/theme-0.2.0/style.css' => $css ), $ours ) && 1 === count( $GLOBALS['wp_filesystem']->moves ) );
T::check( 'package without style.css: refused', is_wp_error( $fix( '/up/x/a/', array(), $ours ) ) );
T::check( 'package of another theme: refused', is_wp_error( $fix( '/up/x/a/', array( '/up/x/a/style.css' => "Text Domain: other\n" ), $ours ) ) );
T::check( 'zip without a top folder: refused', is_wp_error( $fix( '/up/x/', array( '/up/x/style.css' => $css ), $ours ) ) );
foreach ( array( 'another theme' => array( 'theme' => 'other' ), 'a plugin' => array( 'plugin' => 'a/a.php' ), 'a zip upload' => array() ) as $name => $extra ) {
	T::check( $name . ' being updated: not touched', '/up/x/b/' === $fix( '/up/x/b/', array(), $extra ) && ! $GLOBALS['wp_filesystem']->moves );
}

/* After an update */
$after = function ( $options ) {
	$u = fresh( null );
	set_site_transient( U::CACHE_KEY, array( 'package' => 'x', 'version' => '1.0' ) );
	set_site_transient( U::ERROR_KEY, 'x' );
	$u->after_update( null, $options );
	return ! isset( T::$transients[ U::CACHE_KEY ] ) && ! isset( T::$transients[ U::ERROR_KEY ] );
};
$base = array( 'type' => 'theme', 'action' => 'update' );
T::check( 'after a single update: cleared', $after( $base + array( 'theme' => 'tangnest-theme' ) ) );
T::check( 'after a bulk update: cleared', $after( $base + array( 'themes' => array( 'other', 'tangnest-theme' ) ) ) );
T::check( 'after another theme or a plugin: not cleared', ! $after( $base + array( 'theme' => 'other' ) ) && ! $after( array( 'type' => 'plugin', 'action' => 'update', 'plugins' => array( 'a' ) ) ) );

$u = fresh( null );
T::check( 'zip download hides the site address, other downloads unchanged', 'TangnestTheme/0.1.0' === $u->download_user_agent( 'WordPress; https://site.example', BASE . 'v1/tangnest-theme.zip' ) && 'WP' === $u->download_user_agent( 'WP', 'https://api.wordpress.org/' ) );

/* Check for Updates button */
$click = function ( $response ) {
	$u    = fresh( $response );
	$page = new ThemePage( $u );
	// As in WordPress: only this updater listens during the test.
	T::$hooks['pre_set_site_transient_update_themes'] = array( 10 => array( array( array( $u, 'inject_update' ), 1 ) ) );
	set_site_transient( U::ERROR_KEY, 'old problem', 900 );
	try {
		$page->handle_check();
	} catch ( Stop $stop ) {
		return $stop->getMessage();
	}
	return 'nothing';
};
$ends = function ( $text, $end ) {
	return 0 === strpos( $text, 'redirect https://site.example/wp-admin/themes.php?page=tangnest-theme' ) && substr( $text, -strlen( $end ) ) === $end;
};
T::check( 'button: clears the pause, asks GitHub once, update available', $ends( $click( answer( 'v0.2.0' ) ), 'tnt_checked=update' ) && 1 === count( T::$http ) && isset( T::$transients['update_themes']->response['tangnest-theme'] ) );
T::check( 'button: already latest', $ends( $click( answer( 'v0.1.0' ) ), 'tnt_checked=none' ) );
T::check( 'button: GitHub not reachable', $ends( $click( new WP_Error( 'http', 'down' ) ), 'tnt_checked=error' ) );
T::$org_ok = false;
T::check( 'button: works when WordPress.org does not answer', $ends( $click( answer( 'v0.2.0' ) ), 'tnt_checked=update' ) && isset( T::$transients['update_themes']->response['tangnest-theme'] ) );
T::$org_ok   = true;
T::$nonce_ok = false;
T::check( 'button: bad nonce refused, nothing cleared or asked', 'bad nonce tnt_check_updates' === $click( answer( 'v0.2.0' ) ) && ! T::$http && isset( T::$transients[ U::ERROR_KEY ] ) );
T::$nonce_ok = true;
T::$can      = false;
T::check( 'button: user without permission refused, nothing asked', 'die 403' === $click( answer( 'v0.2.0' ) ) && ! T::$http );

/* The page */
$show = function ( $response, $status ) {
	$_GET = array( 'tnt_checked' => $status );
	ob_start();
	( new ThemePage( fresh( $response ) ) )->render();
	return ob_get_clean();
};
$html = $show( answer( 'v0.2.0' ), 'update' );
T::check( 'page without permission: no button', false === strpos( $html, '<button' ) );
T::$can = true;
$html   = $show( answer( 'v0.2.0' ), 'update' );
T::check( 'page: versions, button, nonce, one message', strpos( $html, '0.1.0' ) && strpos( $html, '0.2.0' ) && strpos( $html, '<button' ) && strpos( $html, '_wpnonce' ) && 1 === substr_count( $html, 'class="notice' ) );
T::check( 'page: release notes escaped', false === strpos( $html, '<script>' ) && strpos( $html, '&lt;script&gt;' ) );
T::check( 'page: works when GitHub is down', false !== strpos( $show( status( 500 ), 'error' ), 'HTTP 500' ) );

/* Any folder name */
foreach ( array( 'tangnest-theme', 'tangnest-theme-0.1.1' ) as $folder ) {
	T::$folder = $folder;
	$list      = (object) array( 'checked' => array( $folder => '0.1.1', 'other' => '1.0' ), 'response' => array( 'other' => array( 'package' => 'x' ) ), 'no_update' => array() );
	$t         = fresh( answer( 'v0.2.0' ) )->inject_update( $list );
	T::check( "$folder: offered under its own folder, own zip, other theme untouched", array( 'other', $folder ) === array_keys( $t->response ) && $folder === $t->response[ $folder ]['theme'] && BASE . 'v0.2.0/tangnest-theme.zip' === $t->response[ $folder ]['package'] && array( 'package' => 'x' ) === $t->response['other'] );

	$path = '/up/x/tangnest-theme/';
	T::check( "$folder: folder kept during the update", "/up/x/$folder/" === $fix( $path, array( $path . 'style.css' => $css ), array( 'theme' => $folder ) ) );
	T::check( "$folder: wrong package refused", is_wp_error( $fix( $path, array( $path . 'style.css' => "Text Domain: other\n" ), array( 'theme' => $folder ) ) ) );
	T::check( "$folder: another theme being updated is not touched", $path === $fix( $path, array(), array( 'theme' => 'other' ) ) && ! $GLOBALS['wp_filesystem']->moves );
	T::check( "$folder: cleared after its update, not after another theme", $after( $base + array( 'themes' => array( $folder ) ) ) && ! $after( $base + array( 'themes' => array( 'other' ) ) ) );
	foreach ( array( true, false ) as $ok ) {
		T::$org_ok = $ok;
		T::check( "$folder: button offers the update, WordPress.org " . ( $ok ? 'answers' : 'does not answer' ), $ends( $click( answer( 'v9.0.0' ) ), 'tnt_checked=update' ) && array( $folder ) === array_keys( T::$transients['update_themes']->response ) );
	}
	T::$org_ok = true;
}
T::$folder = 'tangnest-theme-0.1.1';
$t         = fresh( answer( 'v0.2.0' ) )->inject_update( (object) array( 'checked' => array( 'tangnest-theme' => '0.1.0' ) ) );
T::check( 'a second copy that is not active is not touched', ! isset( $t->response ) );
T::$folder = 'tangnest-theme';

/* Line on Appearance > Themes */
$line = function ( $screen, $can ) {
	T::$screen = $screen;
	T::$can    = $can;
	ob_start();
	( new ThemePage( fresh( null ) ) )->themes_screen_line();
	return ob_get_clean();
};
$html = $line( 'themes', true );
T::check( 'Themes screen: version and link to our page', strpos( $html, 'Tangnest theme 0.1.0.' ) && strpos( $html, 'themes.php?page=tangnest-theme' ) && strpos( $html, '>Check for Updates<' ) );
T::check( 'Themes screen: nothing on other screens or without permission', '' === $line( 'plugins', true ) && '' === $line( 'themes', false ) );
T::done();
