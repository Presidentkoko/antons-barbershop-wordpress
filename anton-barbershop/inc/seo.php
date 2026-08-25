<?php
/** Minimal metadata and local-business structured data. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function anton_meta_description() {
	if ( is_singular() && has_excerpt() ) {
		return wp_strip_all_tags( get_the_excerpt() );
	}
	if ( is_front_page() ) {
		return anton_mod( 'anton_hero_text', __( 'Anton Barbershop in Maasin City. Walk-ins welcome and appointments available through Messenger.', 'anton-barbershop' ) );
	}
	return get_bloginfo( 'description' );
}

function anton_output_metadata() {
	$description = trim( anton_meta_description() );
	if ( $description ) {
		printf( "\n<meta name=\"description\" content=\"%s\">", esc_attr( wp_trim_words( $description, 28, '' ) ) );
	}

	printf( "\n<meta property=\"og:site_name\" content=\"%s\">", esc_attr( get_bloginfo( 'name' ) ) );
	printf( "\n<meta property=\"og:title\" content=\"%s\">", esc_attr( wp_get_document_title() ) );
	printf( "\n<meta property=\"og:description\" content=\"%s\">", esc_attr( wp_trim_words( $description, 28, '' ) ) );
	$canonical_url = is_singular() ? get_permalink() : home_url( '/' );
	printf( "\n<meta property=\"og:url\" content=\"%s\">", esc_url( $canonical_url ) );
	printf( "\n<meta property=\"og:type\" content=\"%s\">", is_singular() ? 'article' : 'website' );

	$image = get_the_post_thumbnail_url( get_queried_object_id(), 'large' ) ?: ANTON_THEME_URI . '/assets/images/shop-cover.jpg';
	printf( "\n<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
}
add_action( 'wp_head', 'anton_output_metadata', 2 );

function anton_output_schema() {
	if ( ! is_front_page() && ! is_page( 'contact' ) ) {
		return;
	}

	$same_as = array_filter(
		array(
			anton_mod( 'anton_facebook', 'https://www.facebook.com/profile.php?id=61558726857451' ),
			anton_mod( 'anton_tiktok', 'https://www.tiktok.com/@fmg87' ),
		)
	);
	$schema = array(
		'@context'  => 'https://schema.org',
		'@type'     => 'LocalBusiness',
		'name'      => get_bloginfo( 'name' ) ?: 'Anton Barbershop',
		'url'       => home_url( '/' ),
		'image'     => ANTON_THEME_URI . '/assets/images/shop-cover.jpg',
		'telephone' => anton_mod( 'anton_phone', '0976 175 4212' ),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Bantug St. Tunga-Tunga (Pob)',
			'addressLocality' => 'Maasin City',
			'postalCode'      => '6600',
			'addressCountry'  => 'PH',
		),
		'sameAs'    => array_values( $same_as ),
	);
	printf( '<script type="application/ld+json">%s</script>', wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
}
add_action( 'wp_head', 'anton_output_schema', 30 );
