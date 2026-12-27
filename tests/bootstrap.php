<?php
/**
 * Small stand-ins for the WordPress functions the theme uses. This is not WordPress.
 *
 * @package Tangnest\Theme
 */

error_reporting( E_ALL );
set_error_handler(
	function ( $no, $message, $file, $line ) {
		if ( error_reporting() & $no ) {
			throw new ErrorException( $message, 0, $no, $file, $line );
		}
		return false;
	}
);

define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'TN_THEME', dirname( __DIR__ ) );

class Stop extends Exception {}

class WP_Error {
	public $code;
	public $message;
	public function __construct( $code = '', $message = '' ) {
		$this->code    = $code;
		$this->message = $message;
	}
	public function get_error_message() {
		return $this->message;
	}
}

/** Everything the stand-ins read or write. */
final class T {
	public static $hooks      = array();
	public static $transients = array();
	public static $ttl        = array();
	public static $http       = array();
	public static $response   = null;
	public static $org_ok     = true;
	public static $can        = true;
	public static $nonce_ok   = true;
	public static $user       = 0;
	public static $menus      = array();
	public static $mods       = array();
	public static $logo       = false;
	public static $posts      = 0;
	public static $flags      = array();
	public static $status     = array();
	public static $styles     = array();
	public static $folder     = 'tangnest-theme';
	public static $screen     = 'themes';
	private static $failed    = 0;
	private static $count     = 0;

	public static function check( $name, $ok ) {
		++self::$count;
		self::$failed += $ok ? 0 : 1;
		echo ( $ok ? 'ok    ' : 'FAIL  ' ) . $name . "\n";
	}

	public static function done() {
		echo self::$count . ' checks, ' . self::$failed . " failed\n";
		exit( self::$failed ? 1 : 0 );
	}
}

/* Hooks */
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
	T::$hooks[ $hook ][ $priority ][] = array( $callback, $args );
	ksort( T::$hooks[ $hook ] );
	return true;
}
function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	return add_filter( $hook, $callback, $priority, $args );
}
function apply_filters( $hook, $value, ...$more ) {
	foreach ( isset( T::$hooks[ $hook ] ) ? T::$hooks[ $hook ] : array() as $list ) {
		foreach ( $list as $entry ) {
			$value = call_user_func_array( $entry[0], array_slice( array_merge( array( $value ), $more ), 0, $entry[1] ) );
		}
	}
	return $value;
}
function do_action( $hook, ...$args ) {
	apply_filters( $hook, ...( $args ? $args : array( null ) ) );
}

/* Text and addresses */
function __( $text, $domain = '' ) {
	return $text;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES );
}
function esc_attr( $text ) {
	return esc_html( $text );
}
function esc_html__( $text, $domain = '' ) {
	return esc_html( $text );
}
function esc_attr__( $text, $domain = '' ) {
	return esc_html( $text );
}
function esc_html_e( $text, $domain = '' ) {
	echo esc_html( $text );
}
function esc_attr_e( $text, $domain = '' ) {
	echo esc_html( $text );
}
function esc_url_raw( $url, $protocols = null ) {
	$url = preg_replace( '|[^a-z0-9-~+_.?#=!&;,/:%@$\|*\'()\[\]\\x80-\\xff]|i', '', trim( $url ) );
	return preg_match( '#^([a-z][a-z0-9+.-]*):#i', $url, $m ) && ! in_array( strtolower( $m[1] ), array( 'http', 'https', 'mailto', 'tel' ), true ) ? '' : $url;
}
function esc_url( $url ) {
	return str_replace( array( '&', "'" ), array( '&#038;', '&#039;' ), esc_url_raw( $url ) );
}
function wp_parse_url( $url ) {
	return parse_url( $url );
}
function sanitize_key( $key ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
}
function wp_unslash( $value ) {
	return $value;
}
function wpautop( $text ) {
	return '<p>' . $text . '</p>';
}
function trailingslashit( $path ) {
	return untrailingslashit( $path ) . '/';
}
function untrailingslashit( $path ) {
	return rtrim( $path, '/\\' );
}
function home_url( $path = '' ) {
	return 'https://site.example' . $path;
}
function admin_url( $path = '' ) {
	return 'https://site.example/wp-admin/' . $path;
}
function self_admin_url( $path = '' ) {
	return admin_url( $path );
}
function wp_login_url( $redirect = '' ) {
	return 'https://site.example/wp-login.php' . ( $redirect ? '?redirect_to=' . rawurlencode( $redirect ) : '' );
}
function add_query_arg( $key, $value, $url ) {
	return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $key . '=' . $value;
}

/* Options, transients, HTTP */
function get_option( $name ) {
	return 'time_format' === $name ? 'H:i' : 'Y-m-d';
}
function wp_date( $format, $time = null ) {
	return gmdate( $format, null === $time ? time() : $time );
}
function get_site_transient( $key ) {
	return array_key_exists( $key, T::$transients ) ? T::$transients[ $key ] : false;
}
function set_site_transient( $key, $value, $ttl = 0 ) {
	T::$transients[ $key ] = apply_filters( 'pre_set_site_transient_' . $key, $value, $key );
	T::$ttl[ $key ]        = $ttl;
	return true;
}
function delete_site_transient( $key ) {
	unset( T::$transients[ $key ], T::$ttl[ $key ] );
	return true;
}
function wp_remote_get( $url, $args = array() ) {
	T::$http[] = array( $url, $args );
	return T::$response;
}
function is_wp_error( $value ) {
	return $value instanceof WP_Error;
}
function wp_remote_retrieve_response_code( $response ) {
	return $response['response']['code'];
}
function wp_remote_retrieve_body( $response ) {
	return $response['body'];
}
function wp_update_themes() {
	if ( T::$org_ok ) {
		$value          = new stdClass();
		$value->checked = array( T::$folder => TNT_VERSION, 'other' => '1.0' );
		set_site_transient( 'update_themes', $value );
	}
}

/* Admin */
function current_user_can( $capability ) {
	return T::$can;
}
function wp_die( $message = '', $title = '', $args = array() ) {
	throw new Stop( 'die ' . ( isset( $args['response'] ) ? $args['response'] : '' ) );
}
function check_admin_referer( $action ) {
	if ( ! T::$nonce_ok ) {
		throw new Stop( 'bad nonce ' . $action );
	}
	return 1;
}
function wp_safe_redirect( $url ) {
	throw new Stop( 'redirect ' . $url );
}
function wp_nonce_field( $action ) {
	echo '<input type="hidden" name="_wpnonce" value="' . esc_attr( $action ) . '">';
}
function add_theme_page( ...$args ) {
	return 'appearance_page_tangnest-theme';
}

function get_current_screen() {
	return (object) array( 'id' => T::$screen );
}

/* Theme */
function get_template() {
	return T::$folder;
}
function get_template_directory() {
	return TN_THEME;
}
function get_template_directory_uri() {
	return 'https://site.example/wp-content/themes/tangnest-theme';
}
function get_theme_mod( $name, $default = false ) {
	return isset( T::$mods[ $name ] ) ? T::$mods[ $name ] : $default;
}
function add_theme_support( ...$args ) {}
function add_editor_style( ...$args ) {}
function add_image_size( ...$args ) {}
function register_nav_menus( $menus ) {}
function load_theme_textdomain( ...$args ) {}
function register_block_pattern_category( ...$args ) {}
function wp_enqueue_style( $handle, $src = '', $deps = array(), $version = false ) {
	T::$styles[ $handle ] = array( $src, $version );
}
function wp_enqueue_script( $handle, $src = '', $deps = array(), $version = false, $footer = false ) {
	T::$styles[ $handle ] = array( $src, $version );
}
function wp_register_style( ...$args ) {
	wp_enqueue_style( ...$args );
}
function wp_register_script( ...$args ) {
	wp_enqueue_script( ...$args );
}
function get_queried_object_id() {
	return 7;
}
function get_post_field( $field, $id ) {
	return '';
}
function wp_localize_script( ...$args ) {}
function has_nav_menu( $location ) {
	return isset( T::$menus[ $location ] );
}
function wp_nav_menu( $args ) {
	$items = T::$menus[ $args['theme_location'] ];
	return '' === $items ? false : '<ul class="' . $args['menu_class'] . '">' . $items . '</ul>';
}
function has_custom_logo() {
	return (bool) T::$logo;
}
function the_custom_logo() {
	echo '<a href="https://site.example/" class="custom-logo-link" rel="home"><img src="' . esc_attr( T::$logo ) . '" class="custom-logo" alt="Tangnest STEM Academy"></a>';
}
function bloginfo( $show ) {
	echo esc_html( get_bloginfo( $show ) );
}
function get_bloginfo( $show = '' ) {
	return 'charset' === $show ? 'UTF-8' : 'Tangnest STEM Academy';
}
function language_attributes() {
	echo 'lang="en-US"';
}
function body_class() {
	echo 'class="page"';
}
function wp_head() {
	do_action( 'wp_head' );
}
function wp_footer() {
	do_action( 'wp_footer' );
}
function wp_body_open() {}
function get_header() {
	require TN_THEME . '/header.php';
}
function get_footer() {
	require TN_THEME . '/footer.php';
}
function get_template_part( $slug ) {
	require TN_THEME . '/' . $slug . '.php';
}
function is_user_logged_in() {
	return T::$user > 0;
}
function get_current_user_id() {
	return T::$user;
}

/* Posts */
function get_post_status( $id ) {
	return isset( T::$status[ $id ] ) ? T::$status[ $id ] : false;
}
function have_posts() {
	return T::$posts > 0;
}
function the_post() {
	--T::$posts;
}
function is_front_page() {
	return ! empty( T::$flags['front'] );
}
function is_home() {
	return ! empty( T::$flags['home'] );
}
function is_singular( $type = '' ) {
	return ! empty( T::$flags['post'] );
}
function the_ID() {
	echo '7';
}
function post_class( $class = '' ) {
	echo 'class="' . esc_attr( $class ) . '"';
}
function the_title( $before = '', $after = '' ) {
	echo $before . 'A title' . $after;
}
function single_post_title( $prefix = '', $display = true ) {
	return 'News';
}
function get_the_date( $format = '' ) {
	return '2026-12-27';
}
function the_content() {
	echo '<p>Some content.</p>';
}
function the_excerpt() {
	echo '<p>An excerpt.</p>';
}
function wp_link_pages( $args ) {}
function has_post_thumbnail() {
	return true;
}
function the_post_thumbnail( $size, $attr ) {
	echo '<img src="https://site.example/a.jpg" class="' . esc_attr( $attr['class'] ) . '" alt="">';
}
function get_permalink() {
	return 'https://site.example/a-title/';
}
function the_posts_pagination() {}
function the_archive_title( $before, $after ) {
	echo $before . 'Archive' . $after;
}
function the_archive_description( $before, $after ) {}
function get_search_query( $escaped = true ) {
	return '<b>robot</b>';
}
function get_search_form() {
	echo '<form role="search"></form>';
}
