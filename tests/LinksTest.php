<?php
require __DIR__ . '/bootstrap.php';
require TN_THEME . '/functions.php';

use Tangnest\Theme\Links;

T::check( 'no Tutor: WordPress login', 'https://site.example/wp-login.php' === Links::login_url() );
T::check( 'no Tutor: no dashboard address', '' === Links::dashboard_url( 5 ) );
T::check( 'no Enroll address: empty', '' === Links::enroll_url() );
T::check( 'Enroll label default and custom', 'Enroll Now' === Links::enroll_label() && ( T::$mods['tnt_enroll_label'] = 'Join' ) && 'Join' === Links::enroll_label() );

final class FakeTutor {
	public $page  = 10;
	public $login = true;
	public $crash = false;
	public function dashboard_page_id() {
		if ( $this->crash ) {
			throw new Error( 'broken' );
		}
		return $this->page;
	}
	public function tutor_dashboard_url( $sub = '' ) {
		return $this->page ? 'https://site.example/dashboard/' : 'https://site.example/current-page/';
	}
	public function get_option( $key, $default = false, $type = true, $from = false ) {
		return $this->login;
	}
}
$tutor = new FakeTutor();
eval( 'function tutor_utils() { return $GLOBALS["tutor"]; }' );
T::$status[10] = 'publish';
$dash          = 'https://site.example/dashboard/';

T::check( 'Tutor: dashboard address', $dash === Links::dashboard_url( 5 ) );
T::check( 'Tutor login on: Login goes to the dashboard page', $dash === Links::login_url() );
$tutor->login = false;
T::check( 'Tutor login off: WordPress login, then the dashboard', 'https://site.example/wp-login.php?redirect_to=' . rawurlencode( $dash ) === Links::login_url() );
$tutor->page = 0;
T::check( 'Tutor without a dashboard page: not the current page', '' === Links::dashboard_url( 5 ) );
$tutor->page   = 10;
T::$status[10] = 'draft';
T::check( 'dashboard page not published: hidden', '' === Links::dashboard_url( 5 ) );
T::$status[10] = 'publish';
$tutor->crash  = true;
T::check( 'error inside Tutor: hidden, no crash', '' === Links::dashboard_url( 5 ) && 'https://site.example/wp-login.php' === Links::login_url() );
$tutor->crash = false;

$give = null;
$seen = null;
add_filter(
	'tangnest_theme_dashboard_url',
	function ( $url, $user ) use ( &$give, &$seen ) {
		$seen = $user;
		return $give;
	},
	10,
	2
);
$give = 'https://site.example/parents/?a=1&b=2';
T::check( 'filter: valid address used, user id passed', $give === Links::dashboard_url( 5 ) && 5 === $seen );
foreach ( array( 'javascript:alert(1)', '/parents/', 'not an address', 'https://', 'ftp://site.example/', null, 12, array() ) as $give ) {
	T::check( 'filter: ' . json_encode( $give ) . ' ignored', $dash === Links::dashboard_url( 5 ) );
}
$give = '';
T::check( 'filter: empty hides the button', '' === Links::dashboard_url( 5 ) );
add_filter(
	'tangnest_theme_dashboard_label',
	function ( $label, $user ) {
		return 5 === $user ? '<b>Parents</b>' : '';
	},
	10,
	2
);
T::check( 'label filter with user id; empty label ignored', '<b>Parents</b>' === Links::dashboard_label( 5 ) && 'My dashboard' === Links::dashboard_label( 6 ) );

$give    = 'https://site.example/parents/?a=1&b=2';
T::$user = 5;
ob_start();
get_template_part( 'template-parts/header/actions' );
$html = ob_get_clean();
T::check( 'button output is escaped', strpos( $html, '&lt;b&gt;Parents' ) && strpos( $html, 'a=1&#038;b=2' ) && false === strpos( $html, '<b>' ) );
T::done();
