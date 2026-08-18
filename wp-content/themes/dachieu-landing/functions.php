<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dachieu_landing_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Menu chinh', 'dachieu-landing' ),
	) );
}
add_action( 'after_setup_theme', 'dachieu_landing_setup' );

function dachieu_landing_assets() {
	wp_enqueue_style( 'dachieu-landing-style', get_stylesheet_uri(), array(), '1.0' );
}
add_action( 'wp_enqueue_scripts', 'dachieu_landing_assets' );
