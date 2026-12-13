<?php
/** Theme setup and assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function echo_bay_theme_setup() {
	load_theme_textdomain( 'echo-bay-construction', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 240, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'echo-bay-construction' ), 'footer' => __( 'Footer navigation', 'echo-bay-construction' ) ) );
}
add_action( 'after_setup_theme', 'echo_bay_theme_setup' );
function echo_bay_theme_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'echo-bay-construction', get_stylesheet_uri(), array(), $version );
}
add_action( 'wp_enqueue_scripts', 'echo_bay_theme_assets' );
