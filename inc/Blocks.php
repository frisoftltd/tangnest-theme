<?php
/**
 * Small additions to blocks when a page is shown. The saved page stays plain WordPress blocks.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Blocks {

	/** Pictures of the theme: width, height, and the widths of the smaller copies. */
	const PICTURES = array(
		'hero'             => array( 1536, 1024, array( 480, 800, 1100, 1536 ) ),
		'robotics-lab'     => array( 608, 486, array( 420, 608 ) ),
		'virtual-robotics' => array( 608, 486, array( 420, 608 ) ),
	);

	public static function register() {
		add_filter( 'render_block_core/group', array( __CLASS__, 'section' ), 10, 2 );
		add_filter( 'render_block_core/button', array( __CLASS__, 'enroll_button' ), 10, 2 );
		add_filter( 'render_block_core/image', array( __CLASS__, 'picture' ) );
	}

	/**
	 * Styles for our sections, and the script only where the robot challenge is.
	 *
	 * @param string $html  Block HTML.
	 * @param array  $block Block.
	 * @return string
	 */
	public static function section( $html, $block ) {
		if ( self::has_class( $block, 'tn-section' ) ) {
			wp_enqueue_style( 'tn-sections' );
		}
		if ( self::has_class( $block, 'tn-challenge' ) ) {
			wp_enqueue_script( 'tn-challenge' );
		}
		return $html;
	}

	/**
	 * Buttons with the class tn-enroll always use the address from the Customizer.
	 * Without an address the button is not shown.
	 *
	 * @param string $html  Block HTML.
	 * @param array  $block Block.
	 * @return string
	 */
	public static function enroll_button( $html, $block ) {
		if ( ! self::has_class( $block, 'tn-enroll' ) ) {
			return $html;
		}
		$url = Links::enroll_url();
		if ( '' === $url ) {
			return '';
		}
		$html = preg_replace( '/\shref="[^"]*"/', '', $html );
		return preg_replace_callback(
			'/<a\b/',
			function () use ( $url ) {
				return '<a href="' . esc_url( $url ) . '"';
			},
			$html,
			1
		);
	}

	/**
	 * Smaller copies for phones, for the theme's own pictures. Pictures from the Media Library get
	 * theirs from WordPress. The address is made again, because the theme folder or the site
	 * address may have changed since the page was saved.
	 *
	 * @param string $html Block HTML.
	 * @return string
	 */
	public static function picture( $html ) {
		return preg_replace_callback(
			'#<img\b([^>]*?)\ssrc="[^"]*/themes/tangnest-theme[^/"]*/assets/images/([a-z-]+)-\d+\.webp"([^>]*?)\s*/?>#',
			function ( $m ) {
				if ( ! isset( self::PICTURES[ $m[2] ] ) ) {
					return $m[0];
				}
				list( $width, $height, $widths ) = self::PICTURES[ $m[2] ];

				$base   = TNT_URI . '/assets/images/' . $m[2] . '-';
				$srcset = array();
				foreach ( $widths as $w ) {
					$srcset[ $w ] = esc_url( $base . $w . '.webp' ) . ' ' . $w . 'w';
				}
				$is_hero = 'hero' === $m[2];
				$sizes   = $is_hero ? '57vw' : '(min-width: 760px) 50vw, 100vw';
				$img     = '<img' . $m[1] . ' src="' . esc_url( $base . $width . '.webp' ) . '" srcset="' . implode( ', ', $srcset ) . '" sizes="' . $sizes . '" width="' . $width . '" height="' . $height . '"'
					. ( $is_hero ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"' ) . ' decoding="async"' . $m[3] . '>';
				if ( ! $is_hero ) {
					return $img;
				}
				// Phones with a sharp screen would choose the largest file, so they get their own short list.
				return '<picture><source media="(max-width: 759.98px)" srcset="' . $srcset[480] . ', ' . $srcset[800] . '" sizes="100vw">' . $img . '</picture>';
			},
			$html
		);
	}

	/**
	 * @param array  $block Block.
	 * @param string $class Class name.
	 * @return bool
	 */
	private static function has_class( $block, $class ) {
		$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
		return in_array( $class, preg_split( '/\s+/', $classes ), true );
	}
}
