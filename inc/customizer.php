<?php
/**
 * Customizer settings and controls.
 *
 * @package PixelPeaks_Base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Theme customizer object.
 * @return void
 */
function pixelpeaks_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'pixelpeaks_branding_section',
		array(
			'title'    => __( 'PixelPeaks Branding', 'pixelpeaks-base' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'pixelpeaks_primary_color',
		array(
			'default'           => '#1a73e8',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'pixelpeaks_primary_color',
			array(
				'label'   => __( 'Primary color', 'pixelpeaks-base' ),
				'section' => 'pixelpeaks_branding_section',
			)
		)
	);

	$wp_customize->add_setting(
		'pixelpeaks_secondary_color',
		array(
			'default'           => '#0f172a',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'pixelpeaks_secondary_color',
			array(
				'label'   => __( 'Secondary color', 'pixelpeaks-base' ),
				'section' => 'pixelpeaks_branding_section',
			)
		)
	);

	$wp_customize->add_setting(
		'pixelpeaks_custom_logo',
		array(
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'pixelpeaks_custom_logo',
			array(
				'label'   => __( 'Client logo', 'pixelpeaks-base' ),
				'section' => 'pixelpeaks_branding_section',
			)
		)
	);

	$wp_customize->add_setting(
		'pixelpeaks_hero_title',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'pixelpeaks_hero_title',
		array(
			'label'       => __( 'Hero title', 'pixelpeaks-base' ),
			'description' => __( 'Laat leeg om automatisch de sitenaam te gebruiken.', 'pixelpeaks-base' ),
			'section'     => 'pixelpeaks_branding_section',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'pixelpeaks_customize_register' );

/**
 * Creates dynamic CSS variables from Customizer values.
 *
 * @return string
 */
function pixelpeaks_get_customizer_css_variables() {
	$primary_color   = sanitize_hex_color( get_theme_mod( 'pixelpeaks_primary_color', '#1a73e8' ) );
	$secondary_color = sanitize_hex_color( get_theme_mod( 'pixelpeaks_secondary_color', '#0f172a' ) );

	if ( empty( $primary_color ) ) {
		$primary_color = '#1a73e8';
	}

	if ( empty( $secondary_color ) ) {
		$secondary_color = '#0f172a';
	}

	return ":root{--primary-color:{$primary_color};--secondary-color:{$secondary_color};}";
}

/**
 * Adds dynamic customizer CSS to the main stylesheet handle.
 *
 * @return void
 */
function pixelpeaks_add_customizer_inline_css() {
	wp_add_inline_style( 'pixelpeaks-main', pixelpeaks_get_customizer_css_variables() );
}
add_action( 'wp_enqueue_scripts', 'pixelpeaks_add_customizer_inline_css', 20 );
