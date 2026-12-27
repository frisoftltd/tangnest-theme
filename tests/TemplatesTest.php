<?php
require __DIR__ . '/bootstrap.php';
require TN_THEME . '/functions.php';

function show( $template, $posts = 1 ) {
	T::$posts = $posts;
	ob_start();
	try {
		require TN_THEME . '/' . $template . '.php';
	} finally {
		$html = ob_get_clean();
	}
	return $html;
}

do_action( 'after_setup_theme' );
do_action( 'init' );
do_action( 'wp_enqueue_scripts' );
T::check( 'plugins off: theme loads, tutor.css not loaded', ! isset( T::$styles['tn-tutor'] ) && isset( T::$styles['tn-header'] ) );
$ok = true;
foreach ( T::$styles as $asset ) {
	$ok = $ok && TNT_VERSION === $asset[1] && is_file( TN_THEME . str_replace( TNT_URI, '', $asset[0] ) );
}
T::check( 'every style and script exists and has the version', $ok );

foreach ( array( 'index', 'page', 'single', 'archive', 'search', '404' ) as $template ) {
	foreach ( array( 2, 0 ) as $posts ) {
		$html = show( $template, $posts );
		T::check(
			"$template with $posts posts: one header, main and footer",
			1 === substr_count( $html, '<header class="site-header">' ) && 1 === substr_count( $html, '<main' ) && 1 === substr_count( $html, '</main>' ) && 1 === substr_count( $html, '<footer' ) && strpos( $html, '</html>' )
		);
	}
}
T::check( 'search words escaped', false === strpos( show( 'search' ), '<b>robot' ) );

$html = show( 'page' );
T::check( 'skip link target exists', strpos( $html, 'href="#tn-content"' ) && strpos( $html, 'id="tn-content"' ) );
T::check( 'no logo: site name', strpos( $html, 'tn-brand__name' ) && false === strpos( $html, 'custom-logo' ) );
T::check( 'no menus: no nav element', false === strpos( $html, '<nav' ) );
T::check( 'signed out: Login; no Enroll without an address', strpos( $html, '>Login<' ) && false === strpos( $html, 'Enroll' ) );
T::check( 'copyright with the current year', strpos( $html, '&copy; ' . gmdate( 'Y' ) . ' Tangnest STEM Academy' ) );

T::$user = 5;
$html    = show( 'page' );
T::check( 'signed in, Tutor off, no menu: no Menu button and no empty panel', false === strpos( $html, 'tn-menu-toggle' ) && false === strpos( $html, 'My dashboard' ) );

T::$menus = array( 'tn-main' => '' );
T::check( 'empty menu: nothing shown', false === strpos( show( 'page' ), '<nav' ) );

T::$menus = array( 'tn-main' => '<li><a href="#">A</a></li>', 'tn-footer' => '<li><a href="#">B</a></li>' );
T::$mods  = array( 'tnt_enroll_url' => 'https://site.example/enroll/' );
T::$logo  = 'logo.png';
$html     = show( 'page' );
T::check( 'menus, logo and Enroll shown', 2 === substr_count( $html, '<nav' ) && 2 === substr_count( $html, 'custom-logo-link' ) && strpos( $html, '>Enroll Now<' ) );
T::check( 'Menu button has aria-expanded and controls the panel', strpos( $html, 'aria-expanded="false" aria-controls="tn-panel"' ) && strpos( $html, 'id="tn-panel"' ) );

$html = show( 'page-templates/full-width' );
T::check( 'full width template: name, one main, no title', strpos( file_get_contents( TN_THEME . '/page-templates/full-width.php' ), 'Template Name: Tangnest: full width, no title' ) && 1 === substr_count( $html, '<main' ) && false === strpos( $html, '<h1' ) && strpos( $html, 'Some content.' ) );
T::check( 'no tutor/ folder', ! is_dir( TN_THEME . '/tutor' ) );
T::done();
