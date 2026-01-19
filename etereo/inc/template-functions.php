<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package etereo
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function etereo_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'etereo_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function etereo_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'etereo_pingback_header' );

// add font 

function enqueue_figtree_font() {
    wp_enqueue_style(
        'figtree-font',
        'https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'enqueue_figtree_font' );

function allow_webp_upload($mime_types){
    $mime_types['webp'] = 'image/webp';
    return $mime_types;
}
add_filter('upload_mimes', 'allow_webp_upload');

// enqueue dist files
function etereo_enqueue_assets() {
    wp_enqueue_style(
        'etereo-app-styles',                         
        get_theme_file_uri('/dist/css/app.min.css'),
        array(),
        '1.0.0'
    );

    wp_enqueue_script(
        'etereo-app-script',
        get_theme_file_uri('/dist/js/app.min.js'),
        array('jquery'),
        '1.0.0',                                     
        true                                          
    );
}

add_action('wp_enqueue_scripts', 'etereo_enqueue_assets');
