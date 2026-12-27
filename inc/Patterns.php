<?php
/**
 * Pattern category, and helpers for the pattern files. WordPress registers the files in patterns/ by itself.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Patterns {

	public static function register() {
		add_action( 'init', array( __CLASS__, 'category' ), 9 );
	}

	public static function category() {
		register_block_pattern_category( 'tangnest', array( 'label' => __( 'Tangnest', 'tangnest-theme' ) ) );
	}

	/**
	 * A button block.
	 *
	 * @param string $text  Button text.
	 * @param string $url   Address. Empty: no address yet (tn-enroll gets it when the page is shown).
	 * @param string $class Block classes.
	 * @return string
	 */
	public static function button( $text, $url, $class ) {
		return '<!-- wp:button {"className":"' . $class . '"} -->' . "\n"
			. '<div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button"' . ( '' === $url ? '' : ' href="' . esc_url( $url ) . '"' ) . '>' . esc_html( $text ) . '</a></div>' . "\n"
			. "<!-- /wp:button -->\n";
	}

	/**
	 * WhatsApp address with a first message, from the number in the Customizer.
	 *
	 * @param bool $free_session Ask for the free lab session.
	 * @return string
	 */
	public static function whatsapp( $free_session = false ) {
		$message = $free_session
			? 'Hello Tangnest! I would like to book a free Robotics & Coding Lab session for my child. Which dates and times are available?'
			: 'Hello Tangnest! I have a question about your programs for children.';

		return Contact::whatsapp_url( $message );
	}
}
