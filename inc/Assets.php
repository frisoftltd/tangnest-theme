<?php
/**
 * Styles and scripts of the public pages, versioned with TNT_VERSION.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Assets {

	public static function register() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		$css = TNT_URI . '/assets/css/';

		wp_enqueue_style( 'tn-tokens', $css . 'tokens.css', array(), TNT_VERSION );
		wp_enqueue_style( 'tn-base', $css . 'base.css', array( 'tn-tokens' ), TNT_VERSION );
		wp_enqueue_style( 'tn-header', $css . 'header.css', array( 'tn-tokens' ), TNT_VERSION );
		wp_enqueue_style( 'tn-footer', $css . 'footer.css', array( 'tn-tokens' ), TNT_VERSION );

		if ( function_exists( 'tutor_utils' ) ) {
			wp_enqueue_style( 'tn-tutor', $css . 'tutor.css', array( 'tn-tokens' ), TNT_VERSION );
		}

		// Loaded here when the page has our sections, so that they never show without their styles.
		wp_register_style( 'tn-sections', $css . 'sections.css', array( 'tn-tokens' ), TNT_VERSION );
		if ( is_singular() && false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), 'tn-section' ) ) {
			wp_enqueue_style( 'tn-sections' );
		}
		wp_register_script( 'tn-challenge', TNT_URI . '/assets/js/challenge.js', array(), TNT_VERSION, true );

		wp_enqueue_script( 'tn-navigation', TNT_URI . '/assets/js/navigation.js', array(), TNT_VERSION, true );
		wp_localize_script(
			'tn-navigation',
			'tnNavigation',
			array(
				/* translators: %s: menu item name. */
				'submenu' => __( 'Submenu: %s', 'tangnest-theme' ),
			)
		);
	}
}
