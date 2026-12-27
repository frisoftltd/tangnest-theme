<?php
/**
 * Theme supports, menus, logo and image sizes.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Setup {

	const MENU_MAIN   = 'tn-main';
	const MENU_FOOTER = 'tn-footer';

	public static function register() {
		add_action( 'after_setup_theme', array( __CLASS__, 'setup' ) );
		add_filter( 'nav_menu_css_class', array( __CLASS__, 'menu_classes' ), 10, 2 );
		add_filter( 'nav_menu_link_attributes', array( __CLASS__, 'menu_attributes' ), 10, 2 );
	}

	public static function setup() {
		load_theme_textdomain( 'tangnest-theme', TNT_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 96,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/sections.css' ) );

		register_nav_menus(
			array(
				self::MENU_MAIN   => __( 'Main menu', 'tangnest-theme' ),
				self::MENU_FOOTER => __( 'Footer menu', 'tangnest-theme' ),
			)
		);

		add_image_size( 'tn-card', 720, 480, true );

		if ( ! isset( $GLOBALS['content_width'] ) ) {
			$GLOBALS['content_width'] = 760; // Same as contentSize in theme.json.
		}
	}

	/**
	 * WordPress also marks links to a part of the open page (/#programs) as current. Only the page
	 * itself should be highlighted.
	 *
	 * @param string[] $classes Classes of the menu item.
	 * @param object   $item    Menu item.
	 * @return string[]
	 */
	public static function menu_classes( $classes, $item ) {
		return self::is_section_link( $item ) ? array_diff( $classes, array( 'current-menu-item', 'current_page_item' ) ) : $classes;
	}

	/**
	 * @param array  $attributes Attributes of the menu link.
	 * @param object $item       Menu item.
	 * @return array
	 */
	public static function menu_attributes( $attributes, $item ) {
		if ( self::is_section_link( $item ) ) {
			unset( $attributes['aria-current'] );
		}
		return $attributes;
	}

	private static function is_section_link( $item ) {
		return isset( $item->url ) && false !== strpos( $item->url, '#' );
	}

	/**
	 * Menu HTML for a location; empty string when no menu is set or it has no items.
	 *
	 * @param string $location Menu location.
	 * @param int    $depth    Levels to show.
	 * @return string
	 */
	public static function menu( $location, $depth ) {
		if ( ! has_nav_menu( $location ) ) {
			return '';
		}
		$html = wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'tn-menu',
				'depth'          => $depth,
				'fallback_cb'    => false,
				'echo'           => false,
			)
		);
		return is_string( $html ) && false !== strpos( $html, '<li' ) ? $html : '';
	}
}
