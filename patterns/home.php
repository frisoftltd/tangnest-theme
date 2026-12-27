<?php
/**
 * Title: Tangnest: Home page
 * Slug: tangnest-theme/home
 * Categories: tangnest
 * Description: All sections of the Home page. Use it with the template Tangnest: full width, no title.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plain blocks, not links to the other patterns: a saved page never changes by a theme update.
require __DIR__ . '/home-hero.php';
require __DIR__ . '/home-facts.php';
require __DIR__ . '/home-programs.php';
require __DIR__ . '/home-how.php';
require __DIR__ . '/home-challenge.php';
require __DIR__ . '/home-loop.php';
require __DIR__ . '/home-skills.php';
require __DIR__ . '/home-enroll.php';
require __DIR__ . '/home-courses.php';
require __DIR__ . '/home-questions.php';
require __DIR__ . '/home-closing.php';
