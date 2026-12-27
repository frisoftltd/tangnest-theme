<?php
/**
 * Customizer: header button, contact details and social pages.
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
				'description' => __( 'Used by every Enroll Now button. The buttons are shown only when an address is set.', 'tangnest-theme' ),
			)
		);

		$customizer->add_section(
			'tnt_contact',
			array(
				'title'       => __( 'Tangnest', 'tangnest-theme' ),
				'description' => __( 'Shown in the footer. An empty field shows nothing.', 'tangnest-theme' ),
				'priority'    => 31,
			)
		);

		$labels = array(
			'phone'    => __( 'Phone', 'tangnest-theme' ),
			'whatsapp' => __( 'WhatsApp number, with country code', 'tangnest-theme' ),
			'email'    => __( 'Email', 'tangnest-theme' ),
			'place'    => __( 'Place', 'tangnest-theme' ),
		) + Contact::SOCIAL;

		foreach ( $labels as $field => $label ) {
			$type     = isset( Contact::SOCIAL[ $field ] ) ? 'url' : ( 'email' === $field ? 'email' : 'text' );
			$sanitize = array(
				'url'   => 'esc_url_raw',
				'email' => 'sanitize_email',
				'text'  => 'sanitize_text_field',
			);

			$customizer->add_setting(
				'tnt_' . $field,
				array(
					'default'           => Contact::DEFAULTS[ $field ],
					'sanitize_callback' => $sanitize[ $type ],
				)
			);
			$customizer->add_control(
				'tnt_' . $field,
				array(
					'section' => 'tnt_contact',
					'type'    => $type,
					'label'   => $label,
				)
			);
		}
	}
}
