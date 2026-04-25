<?php
/**
 * Theme setup registrations.
 *
 * @package PixelPeaks_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme navigation menus.
 *
 * @return void
 */
function pixelpeaks_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'pixelpeaks-base' ),
		)
	);
}
add_action( 'after_setup_theme', 'pixelpeaks_register_menus' );
