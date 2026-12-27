<?php
/**
 * Customizer: text and address of the header button.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Customizer {

	const ENROLL_LABEL = 'tnt_enroll_label';
	const ENROLL_URL   = 'tnt_enroll_url';

	public static function register() {
		add_action( 'customize_register', array( __CLASS__, 'fields' ) );
	}

	/**
	 * @param \WP_Customize_Manager $customizer Customizer.
	 */
	public static function fields( $customizer ) {
		$customizer->add_section(
			'tnt_header',
			array(
				'title'    => __( 'Header button', 'tangnest-theme' ),
				'priority' => 30,
			)
		);

		$customizer->add_setting( self::ENROLL_LABEL, array( 'sanitize_callback' => 'sanitize_text_field' ) );
		$customizer->add_control(
			self::ENROLL_LABEL,
			array(
				'section'     => 'tnt_header',
				'type'        => 'text',
				'label'       => __( 'Button text', 'tangnest-theme' ),
				'description' => __( 'Empty: Enroll Now.', 'tangnest-theme' ),
			)
		);

		$customizer->add_setting( self::ENROLL_URL, array( 'sanitize_callback' => 'esc_url_raw' ) );
		$customizer->add_control(
			self::ENROLL_URL,
			array(
				'section'     => 'tnt_header',
				'type'        => 'url',
				'label'       => __( 'Button address', 'tangnest-theme' ),
				'description' => __( 'The button is shown only when an address is set.', 'tangnest-theme' ),
			)
		);
	}
}
