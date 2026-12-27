<?php
/**
 * Pattern category. WordPress registers the files in patterns/ by itself.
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
}
