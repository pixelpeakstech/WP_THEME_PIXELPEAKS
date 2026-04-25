<?php
/**
 * Script and style loading.
 *
 * @package PixelPeaks_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns Google Fonts URL (placeholder).
 *
 * @return string
 */
function pixelpeaks_get_google_fonts_url() {
	$fonts_url = '';

	/**
	 * Filter the Google Fonts URL.
	 *
	 * @param string $fonts_url Google Fonts URL.
	 */
	return esc_url_raw( apply_filters( 'pixelpeaks_google_fonts_url', $fonts_url ) );
}

/**
 * Enqueues theme assets.
 *
 * @return void
 */
function pixelpeaks_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'pixelpeaks-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	wp_enqueue_style(
		'pixelpeaks-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'pixelpeaks-style' ),
		$theme_version
	);

	$google_fonts_url = pixelpeaks_get_google_fonts_url();

	if ( ! empty( $google_fonts_url ) ) {
		wp_enqueue_style(
			'pixelpeaks-google-fonts',
			$google_fonts_url,
			array(),
			null
		);
	}

	wp_enqueue_script(
		'pixelpeaks-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$theme_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pixelpeaks_enqueue_assets' );
