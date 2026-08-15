<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function techstack_theme_setup() {

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable featured images for posts and custom post types
    add_theme_support( 'post-thumbnails' );

    // Add HTML5 support for cleaner markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
}
add_action( 'after_setup_theme', 'techstack_theme_setup' );


function techstack_enqueue_assets() {

    // Enqueue main stylesheet
    wp_enqueue_style(
        'techstack-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // We will enqueue local fonts and custom JS here later
}
add_action( 'wp_enqueue_scripts', 'techstack_enqueue_assets' );


// Register Navigation Menus
function techstack_register_menus() {

    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
}
add_action( 'after_setup_theme', 'techstack_register_menus' );


/**
 * Enable SVG Uploads in WordPress Media Library
 */
function mts_allow_svg_uploads( $mimes ) {

    $mimes['svg'] = 'image/svg+xml';

    return $mimes;
}
add_filter( 'upload_mimes', 'mts_allow_svg_uploads' );


/**
 * Fix SVG display rendering in the Media Library grid
 */
function mts_fix_svg_media_display() {

    echo '<style type="text/css">
        .attachment-266x266,
        .thumbnail img {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
}
add_action( 'admin_head', 'mts_fix_svg_media_display' );


/**
 * Register Footer Menu
 */
function mts_register_footer_menu() {

    register_nav_menus( array(
        'footer_menu' => 'Footer Menu',
    ) );
}
add_action( 'after_setup_theme', 'mts_register_footer_menu' );