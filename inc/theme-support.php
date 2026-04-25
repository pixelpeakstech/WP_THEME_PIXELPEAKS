<?php
/**
 * Theme supports and setup.
 *
 * @package PixelPeaks_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers core theme supports.
 *
 * @return void
 */
function pixelpeaks_theme_setup() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'pixelpeaks_theme_setup' );
