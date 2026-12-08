<?php
/**
 * Wabi sabi Theme Customizer
 *
 * @package Wabi_sabi
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function wabi_sabi_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'wabi_sabi_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'wabi_sabi_customize_partial_blogdescription',
			)
		);
	}

	// Contact details shown on the "O artystce" page's #kontakt block.
	$wp_customize->add_section(
		'wabi_sabi_contact',
		array(
			'title'    => __( 'Kontakt', 'wabi-sabi' ),
			'priority' => 160,
		)
	);
	$wp_customize->add_setting(
		'wabi_sabi_contact_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'wabi_sabi_contact_email',
		array(
			'section' => 'wabi_sabi_contact',
			'label'   => __( 'E-mail', 'wabi-sabi' ),
			'type'    => 'email',
		)
	);
	$wp_customize->add_setting(
		'wabi_sabi_contact_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'wabi_sabi_contact_phone',
		array(
			'section' => 'wabi_sabi_contact',
			'label'   => __( 'Telefon', 'wabi-sabi' ),
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'wabi_sabi_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function wabi_sabi_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function wabi_sabi_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function wabi_sabi_customize_preview_js() {
	wp_enqueue_script( 'wabi-sabi-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), WABI_SABI_VERSION, true );
}
add_action( 'customize_preview_init', 'wabi_sabi_customize_preview_js' );
