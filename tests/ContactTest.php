<?php
require __DIR__ . '/bootstrap.php';
require TN_THEME . '/functions.php';

use Tangnest\Theme\Blocks;
use Tangnest\Theme\Contact;
use Tangnest\Theme\Customizer;
use Tangnest\Theme\Setup;

function footer() {
	ob_start();
	get_template_part( 'template-parts/footer/footer' );
	return ob_get_clean();
}

/* Customizer */
class CustomizerStandIn {
	public $settings = array();
	public $controls = array();
	public function add_section( $id, $args ) {}
	public function add_setting( $id, $args ) {
		$this->settings[ $id ] = $args;
	}
	public function add_control( $id, $args ) {
		$this->controls[ $id ] = $args;
	}
}
$c = new CustomizerStandIn();
Customizer::fields( $c );
$want = array(
	'tnt_phone'     => '+250 788 443 645',
	'tnt_whatsapp'  => '+250 796 138 585',
	'tnt_email'     => '',
	'tnt_place'     => 'Kigali, Rwanda',
	'tnt_facebook'  => 'https://www.facebook.com/tangneststemeducation/',
	'tnt_instagram' => 'https://www.instagram.com/tangnestrw/',
	'tnt_x'         => 'https://x.com/tangnest',
	'tnt_linkedin'  => 'https://www.linkedin.com/company/tangnest/',
	'tnt_youtube'   => '',
);
$got = array();
foreach ( $want as $id => $value ) {
	$got[ $id ] = isset( $c->settings[ $id ]['default'] ) ? $c->settings[ $id ]['default'] : null;
}
T::check( 'Customizer: nine fields with the right defaults', $want === $got );
$ok = true;
foreach ( $c->settings as $id => $setting ) {
	$ok = $ok && in_array( $setting['sanitize_callback'], array( 'esc_url_raw', 'sanitize_email', 'sanitize_text_field' ), true ) && isset( $c->controls[ $id ] );
}
T::check( 'Customizer: every field is cleaned when saved and has a control', $ok );
T::check( 'Customizer: social pages are cleaned as addresses, email as email', 'esc_url_raw' === $c->settings['tnt_x']['sanitize_callback'] && 'sanitize_email' === $c->settings['tnt_email']['sanitize_callback'] );

/* Footer */
$html = footer();
T::check( 'footer: defaults shown', strpos( $html, 'href="tel:+250788443645"' ) && strpos( $html, 'href="https://wa.me/250796138585"' ) && strpos( $html, 'Kigali, Rwanda' ) && 4 === substr_count( $html, 'tn-hidden-text' ) );
T::check( 'footer: empty email and YouTube print nothing', false === strpos( $html, 'mailto:' ) && false === strpos( $html, 'YouTube' ) );
T::check( 'footer: icons are SVG, hidden from screen readers, with a text name', 4 === substr_count( $html, '<svg' ) && 4 === substr_count( $html, 'aria-hidden="true"' ) && strpos( $html, '<span class="tn-hidden-text">Facebook</span>' ) );
T::$mods = array( 'tnt_email' => 'info@site.example', 'tnt_youtube' => 'https://youtube.com/@x', 'tnt_place' => '<b>Kigali</b>', 'tnt_facebook' => 'javascript:alert(1)' );
$html    = footer();
T::check( 'footer: filled email and YouTube shown', strpos( $html, 'mailto:info@site.example' ) && strpos( $html, '>YouTube<' ) );
T::check( 'footer: values escaped', false === strpos( $html, '<b>' ) && false === strpos( $html, 'javascript:' ) );
foreach ( array_keys( Contact::DEFAULTS ) as $field ) {
	T::$mods[ 'tnt_' . $field ] = '';
}
$html = footer();
T::check( 'footer: all fields empty, no contact, no social, no empty links', false === strpos( $html, 'tn-footer__contact' ) && false === strpos( $html, 'tn-social' ) && false === strpos( $html, 'href=""' ) && false === strpos( $html, 'wa.me' ) );
T::$mods = array();

/* Patterns */
$patterns = array();
foreach ( glob( TN_THEME . '/patterns/*.php' ) as $file ) {
	ob_start();
	require $file;
	$patterns[ basename( $file, '.php' ) ] = ob_get_clean();
}
$ok = true;
foreach ( $patterns as $name => $html ) {
	preg_match_all( '/<!-- (\/?)wp:([a-z-]+)/', $html, $m, PREG_SET_ORDER );
	$open = array();
	foreach ( $m as $tag ) {
		if ( '' === $tag[1] ) {
			$open[] = $tag[2];
		} elseif ( array_pop( $open ) !== $tag[2] ) {
			$ok = false;
		}
	}
	$ok = $ok && $m && ! $open;
}
T::check( 'patterns: every block is closed in the right order', $ok );
$all = implode( '', $patterns ) . implode( '', array_map( 'file_get_contents', glob( TN_THEME . '/patterns/*.php' ) ) );
T::check( 'patterns: no "7+", no Scratch, no TangNest, no programme', ! preg_match( '/7\s?\+|(?i:scratch)|TangNest|programme\b/', $all ) );
T::check( 'patterns: ages 8-12, both prices, both course addresses', strpos( $all, 'Ages 8-12' ) && strpos( $all, '75,000 Rwf' ) && strpos( $all, '47,500 Rwf' ) && strpos( $all, 'https://site.example/courses/robotics-coding-lab/' ) && strpos( $all, 'https://site.example/courses/computer-science-virtual-robotics/' ) && strpos( $all, 'https://site.example/course-list/' ) );
preg_match_all( '#https?://([^/"\'?\s]+)#', $patterns['home'], $hosts );
T::check( 'patterns: only this site and WhatsApp are linked', ! array_diff( $hosts[1], array( 'site.example', 'wa.me' ) ) );
$joined = '';
foreach ( array( 'hero', 'facts', 'programs', 'how', 'challenge', 'loop', 'skills', 'enroll', 'courses', 'questions', 'closing' ) as $part ) {
	$joined .= $patterns[ 'home-' . $part ];
}
T::check( 'Home page pattern: all sections in order, one H1', $joined === $patterns['home'] && 1 === substr_count( $joined, '<h1' ) );
$ok = true;
foreach ( glob( TN_THEME . '/patterns/home*.php' ) as $file ) {
	$ok = $ok && preg_match( '/Title: Tangnest: /', file_get_contents( $file ) ) && strpos( file_get_contents( $file ), 'Slug: tangnest-theme/' . basename( $file, '.php' ) . "\n" );
}
T::check( 'patterns: names start with "Tangnest:" and slugs match the files', $ok );

/* Blocks */
$enroll = array( 'attrs' => array( 'className' => 'tn-button tn-enroll' ) );
$button = '<div class="wp-block-button"><a class="wp-block-button__link">Enroll Now</a></div>';
T::check( 'Enroll button: hidden without an address', '' === Blocks::enroll_button( $button, $enroll ) );
T::$mods['tnt_enroll_url'] = 'https://site.example/enroll/?a=$1&b=2';
$html = Blocks::enroll_button( str_replace( '<a ', '<a href="https://old.example/" ', $button ), $enroll );
T::check( 'Enroll button: always the Customizer address, escaped', 1 === substr_count( $html, 'href=' ) && strpos( $html, 'href="https://site.example/enroll/?a=$1&#038;b=2"' ) );
T::check( 'other buttons are not changed', $button === Blocks::enroll_button( $button, array( 'attrs' => array() ) ) );

$html = Blocks::picture( '<figure><img src="https://old.example/wp-content/themes/tangnest-theme-0.1.1/assets/images/hero-1536.webp" alt="Two children"/></figure>' );
T::check( 'hero: address made again, size, alt kept, eager', strpos( $html, 'src="' . TNT_URI . '/assets/images/hero-1536.webp"' ) && false === strpos( $html, 'old.example' ) && strpos( $html, 'width="1536" height="1024"' ) && strpos( $html, 'alt="Two children"' ) && strpos( $html, 'loading="eager"' ) );
preg_match( '/<source[^>]*srcset="([^"]*)"/', $html, $m );
preg_match_all( '#/images/([a-z0-9-]+\.webp)#', $m[1], $small );
$largest = max( array_map( function ( $f ) { return filesize( TN_THEME . '/assets/images/' . $f ); }, $small[1] ) );
T::check( 'hero on a phone: at most ' . round( $largest / 1024 ) . ' KB (limit 120)', $largest <= 120 * 1024 );
$ok = true;
foreach ( Blocks::PICTURES as $name => $p ) {
	foreach ( $p[2] as $w ) {
		$size = getimagesize( TN_THEME . "/assets/images/$name-$w.webp" );
		$ok   = $ok && $w === $size[0];
	}
	$ok = $ok && $size[0] === $p[0] && $size[1] === $p[1];
}
T::check( 'every picture file exists with the right size', $ok );
$other = '<img src="https://site.example/wp-content/uploads/a.jpg" alt="">';
T::check( 'pictures from the Media Library are not changed', $other === Blocks::picture( $other ) );

T::$styles = array();
Blocks::section( '', array( 'attrs' => array( 'className' => 'tn-section' ) ) );
T::check( 'section: styles only, no robot script', array( 'tn-sections' ) === array_keys( T::$styles ) );
Blocks::section( '', array( 'attrs' => array( 'className' => 'tn-challenge' ) ) );
T::check( 'challenge: robot script loaded', isset( T::$styles['tn-challenge'] ) );

/* Current menu item */
$item = function ( $url ) {
	return (object) array( 'url' => $url );
};
T::check( 'menu: only the page itself is current, not a link to a part of it', array( 'a' ) === array_values( Setup::menu_classes( array( 'a', 'current-menu-item' ), $item( '/#programs' ) ) ) && array() === Setup::menu_attributes( array( 'aria-current' => 'page' ), $item( '/#programs' ) ) && array( 'current-menu-item' ) === Setup::menu_classes( array( 'current-menu-item' ), $item( '/' ) ) );
T::done();
