<?php
/**
 * Theme bootstrap.
 *
 * @package Anton_Barbershop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ANTON_THEME_VERSION', '1.0.0' );
define( 'ANTON_THEME_DIR', get_template_directory() );
define( 'ANTON_THEME_URI', get_template_directory_uri() );

require_once ANTON_THEME_DIR . '/inc/content-types.php';
require_once ANTON_THEME_DIR . '/inc/customizer.php';
require_once ANTON_THEME_DIR . '/inc/contact-form.php';
require_once ANTON_THEME_DIR . '/inc/seo.php';

/** Register theme supports, menus, and image sizes. */
function anton_theme_setup() {
	load_theme_textdomain( 'anton-barbershop', ANTON_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 160, 'width' => 160, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'anton-barbershop' ),
			'footer'  => __( 'Footer navigation', 'anton-barbershop' ),
		)
	);

	add_image_size( 'anton-hero', 1920, 1200, true );
	add_image_size( 'anton-card', 900, 1100, true );
	add_image_size( 'anton-gallery', 1200, 1200, true );
}
add_action( 'after_setup_theme', 'anton_theme_setup' );

/** Enqueue the lightweight front-end assets. */
function anton_enqueue_assets() {
	wp_enqueue_style( 'anton-main', ANTON_THEME_URI . '/assets/css/main.css', array(), ANTON_THEME_VERSION );
	wp_enqueue_script( 'anton-main', ANTON_THEME_URI . '/assets/js/main.js', array(), ANTON_THEME_VERSION, true );
	wp_localize_script(
		'anton-main',
		'antonTheme',
		array(
			'reducedMotion' => false,
			'closeLabel'    => __( 'Close gallery', 'anton-barbershop' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'anton_enqueue_assets' );

/** Add async decoding and native lazy loading to content images. */
function anton_image_attributes( $attr ) {
	$attr['decoding'] = 'async';
	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'anton_image_attributes' );

/** Keep the hero image eager and high priority. */
function anton_hero_image( $setting = 'anton_hero_image' ) {
	$image_id = absint( get_theme_mod( $setting ) );
	if ( $image_id ) {
		return wp_get_attachment_image(
			$image_id,
			'anton-hero',
			false,
			array(
				'class'         => 'hero__image',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			)
		);
	}

	return sprintf(
		'<img class="hero__image" src="%1$s" width="1334" height="2000" alt="%2$s" loading="eager" fetchpriority="high" decoding="async">',
		esc_url( ANTON_THEME_URI . '/assets/images/shop-cover.jpg' ),
		esc_attr__( 'Anton Barbershop haircut collection', 'anton-barbershop' )
	);
}

/** Get a conservative theme setting with a safe default. */
function anton_mod( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/** Primary-menu fallback used on a fresh install. */
function anton_menu_fallback() {
	$items = array(
		'home'     => __( 'Home', 'anton-barbershop' ),
		'about'    => __( 'About', 'anton-barbershop' ),
		'services' => __( 'Services', 'anton-barbershop' ),
		'projects' => __( 'Projects', 'anton-barbershop' ),
		'contact'  => __( 'Contact', 'anton-barbershop' ),
	);

	echo '<ul class="menu">';
	foreach ( $items as $slug => $label ) {
		$url        = 'home' === $slug ? home_url( '/' ) : home_url( '/' . $slug . '/' );
		$is_current = ( 'home' === $slug && is_front_page() ) || ( 'home' !== $slug && is_page( $slug ) );
		printf(
			'<li%1$s><a href="%2$s"%3$s>%4$s</a></li>',
			$is_current ? ' class="current-menu-item"' : '',
			esc_url( $url ),
			$is_current ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/** Seed only the five requested pages on first activation. */
function anton_create_required_pages() {
	$pages = array(
		'home'     => __( 'Home', 'anton-barbershop' ),
		'about'    => __( 'About', 'anton-barbershop' ),
		'services' => __( 'Services', 'anton-barbershop' ),
		'projects' => __( 'Projects / Gallery', 'anton-barbershop' ),
		'contact'  => __( 'Contact', 'anton-barbershop' ),
	);

	$page_ids = array();
	foreach ( $pages as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$page_ids[ $slug ] = $page->ID;
			continue;
		}

		$page_ids[ $slug ] = wp_insert_post(
			array(
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
	}

	if ( ! is_wp_error( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', absint( $page_ids['home'] ) );
	}
}
add_action( 'after_switch_theme', 'anton_create_required_pages' );

/** Refresh permalinks once after activation for the two custom content types. */
function anton_flush_rewrite_rules() {
	anton_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'anton_flush_rewrite_rules' );

/** Body class for the page entrance transition. */
function anton_body_classes( $classes ) {
	$classes[] = 'is-loading';
	return $classes;
}
add_filter( 'body_class', 'anton_body_classes' );
