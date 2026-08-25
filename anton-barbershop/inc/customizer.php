<?php
/** Theme Customizer settings for major site content and business details. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function anton_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'anton_homepage',
		array(
			'title'       => __( 'Anton: Homepage', 'anton-barbershop' ),
			'description' => __( 'Edit the primary homepage message and hero image.', 'anton-barbershop' ),
			'priority'    => 30,
		)
	);

	$home_fields = array(
		'anton_hero_eyebrow' => array( __( 'Hero eyebrow', 'anton-barbershop' ), __( 'Maasin City · Walk-ins welcome', 'anton-barbershop' ), 'sanitize_text_field', 'text' ),
		'anton_hero_title'   => array( __( 'Hero title', 'anton-barbershop' ), __( 'Clean cuts. Sharp confidence.', 'anton-barbershop' ), 'sanitize_text_field', 'text' ),
		'anton_hero_text'    => array( __( 'Hero description', 'anton-barbershop' ), __( 'Fresh haircuts at a local barbershop built around simple booking and easy walk-ins.', 'anton-barbershop' ), 'sanitize_textarea_field', 'textarea' ),
		'anton_about_title'  => array( __( 'About section title', 'anton-barbershop' ), __( 'A neighborhood chair with a sharper point of view.', 'anton-barbershop' ), 'sanitize_text_field', 'text' ),
		'anton_about_text'   => array( __( 'About section text', 'anton-barbershop' ), __( 'Anton Barbershop serves Maasin City from Bantug Street, Tunga-Tunga. Message the page to reserve a time, or walk in for a haircut.', 'anton-barbershop' ), 'sanitize_textarea_field', 'textarea' ),
	);

	foreach ( $home_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[1], 'sanitize_callback' => $field[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'anton_homepage', 'type' => $field[3] ) );
	}

	$wp_customize->add_setting( 'anton_hero_image', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'anton_hero_image',
			array(
				'label'     => __( 'Hero image', 'anton-barbershop' ),
				'section'   => 'anton_homepage',
				'mime_type' => 'image',
			)
		)
	);

	$wp_customize->add_section(
		'anton_business',
		array(
			'title'       => __( 'Anton: Business details', 'anton-barbershop' ),
			'description' => __( 'Used across the header, footer, contact page, and structured metadata.', 'anton-barbershop' ),
			'priority'    => 31,
		)
	);

	$business_fields = array(
		'anton_phone'     => array( __( 'Phone', 'anton-barbershop' ), '0976 175 4212', 'sanitize_text_field', 'text' ),
		'anton_email'     => array( __( 'Contact email', 'anton-barbershop' ), get_option( 'admin_email' ), 'sanitize_email', 'email' ),
		'anton_address'   => array( __( 'Address', 'anton-barbershop' ), 'Bantug St. Tunga-Tunga (Pob), Maasin City, Southern Leyte 6600', 'sanitize_text_field', 'text' ),
		'anton_hours'     => array( __( 'Hours label', 'anton-barbershop' ), __( 'Always open', 'anton-barbershop' ), 'sanitize_text_field', 'text' ),
		'anton_price'     => array( __( 'Walk-in haircut price', 'anton-barbershop' ), '₱150', 'sanitize_text_field', 'text' ),
		'anton_facebook'  => array( __( 'Facebook URL', 'anton-barbershop' ), 'https://www.facebook.com/profile.php?id=61558726857451', 'esc_url_raw', 'url' ),
		'anton_messenger' => array( __( 'Messenger URL', 'anton-barbershop' ), 'https://m.me/61558726857451', 'esc_url_raw', 'url' ),
		'anton_tiktok'    => array( __( 'TikTok URL', 'anton-barbershop' ), 'https://www.tiktok.com/@fmg87', 'esc_url_raw', 'url' ),
	);

	foreach ( $business_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[1], 'sanitize_callback' => $field[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'anton_business', 'type' => $field[3] ) );
	}
}
add_action( 'customize_register', 'anton_customize_register' );
