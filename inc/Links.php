<?php
/**
 * Addresses and labels of the header buttons. Safe when Tutor LMS is not active.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Links {

	/**
	 * Enroll button address from the Customizer. Empty: the button is not shown.
	 *
	 * @return string
	 */
	public static function enroll_url() {
		return trim( (string) get_theme_mod( Customizer::ENROLL_URL, '' ) );
	}

	/**
	 * @return string
	 */
	public static function enroll_label() {
		$label = trim( (string) get_theme_mod( Customizer::ENROLL_LABEL, '' ) );
		return '' !== $label ? $label : __( 'Enroll Now', 'tangnest-theme' );
	}

	/**
	 * Tutor's dashboard page when Tutor's own login is on, otherwise the WordPress login.
	 *
	 * @return string
	 */
	public static function login_url() {
		$dashboard = self::tutor_dashboard_url();
		if ( '' !== $dashboard && self::tutor_login_enabled() ) {
			return $dashboard;
		}
		return wp_login_url( $dashboard );
	}

	/**
	 * "My dashboard" address for a user. Empty: the button is not shown.
	 *
	 * Filter tangnest_theme_dashboard_url( string $url, int $user_id ): return another full
	 * http(s) address, or '' to hide the button. Any other value is ignored.
	 *
	 * @param int $user_id User id.
	 * @return string
	 */
	public static function dashboard_url( $user_id ) {
		$default  = self::tutor_dashboard_url();
		$filtered = apply_filters( 'tangnest_theme_dashboard_url', $default, (int) $user_id );

		if ( '' === $filtered ) {
			return '';
		}
		return self::is_web_address( $filtered ) ? $filtered : $default;
	}

	/**
	 * Filter tangnest_theme_dashboard_label( string $label, int $user_id ): plain text.
	 *
	 * @param int $user_id User id.
	 * @return string
	 */
	public static function dashboard_label( $user_id ) {
		$default = __( 'My dashboard', 'tangnest-theme' );
		$label   = apply_filters( 'tangnest_theme_dashboard_label', $default, (int) $user_id );
		return is_string( $label ) && '' !== trim( $label ) ? trim( $label ) : $default;
	}

	/**
	 * Address of Tutor's dashboard page, or '' when there is none.
	 *
	 * Tutor returns the address of the current page when no dashboard page is set, so the page
	 * itself is checked first.
	 *
	 * @return string
	 */
	private static function tutor_dashboard_url() {
		if ( ! function_exists( 'tutor_utils' ) ) {
			return '';
		}
		try {
			$page_id = (int) tutor_utils()->dashboard_page_id();
			if ( $page_id <= 0 || 'publish' !== get_post_status( $page_id ) ) {
				return '';
			}
			$url = tutor_utils()->tutor_dashboard_url();
		} catch ( \Throwable $e ) {
			return '';
		}
		return self::is_web_address( $url ) ? $url : '';
	}

	/**
	 * @return bool
	 */
	private static function tutor_login_enabled() {
		try {
			return (bool) tutor_utils()->get_option( 'enable_tutor_native_login', null, true, true );
		} catch ( \Throwable $e ) {
			return false;
		}
	}

	/**
	 * @param mixed $url Value to check.
	 * @return bool
	 */
	private static function is_web_address( $url ) {
		if ( ! is_string( $url ) || '' === $url || esc_url_raw( $url, array( 'http', 'https' ) ) !== $url ) {
			return false;
		}
		$parts = wp_parse_url( $url );
		return ! empty( $parts['host'] ) && ! empty( $parts['scheme'] );
	}
}
