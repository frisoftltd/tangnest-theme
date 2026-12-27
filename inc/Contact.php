<?php
/**
 * Contact details and social pages, set in Appearance > Customize > Tangnest.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Contact {

	const DEFAULTS = array(
		'phone'     => '+250 788 443 645',
		'whatsapp'  => '+250 796 138 585',
		'email'     => '',
		'place'     => 'Kigali, Rwanda',
		'facebook'  => 'https://www.facebook.com/tangneststemeducation/',
		'instagram' => 'https://www.instagram.com/tangnestrw/',
		'x'         => 'https://x.com/tangnest',
		'linkedin'  => 'https://www.linkedin.com/company/tangnest/',
		'youtube'   => '',
	);

	const SOCIAL = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
	);

	/**
	 * Saved value, or the default when the field was never saved. A field saved empty stays empty.
	 *
	 * @param string $field Key of DEFAULTS.
	 * @return string
	 */
	public static function get( $field ) {
		return trim( (string) get_theme_mod( 'tnt_' . $field, self::DEFAULTS[ $field ] ) );
	}

	/**
	 * tel: address, or ''.
	 *
	 * @return string
	 */
	public static function phone_url() {
		$number = preg_replace( '/[^0-9+]/', '', self::get( 'phone' ) );
		return '' === $number ? '' : 'tel:' . $number;
	}

	/**
	 * WhatsApp address, or ''.
	 *
	 * @param string $message Optional first message.
	 * @return string
	 */
	public static function whatsapp_url( $message = '' ) {
		$number = preg_replace( '/[^0-9]/', '', self::get( 'whatsapp' ) );
		if ( '' === $number ) {
			return '';
		}
		return 'https://wa.me/' . $number . ( '' === $message ? '' : '?text=' . rawurlencode( $message ) );
	}
}
