<?php
/**
 * Theme bootstrap: visual layer only; domain data belongs to plugins.
 *
 * @package Tus_Mingolsheim
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
add_action(
    'after_setup_theme',
    function () {
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'editor-styles' );
        add_editor_style( 'style.css' );
    }
);
add_action(
    'wp_enqueue_scripts',
    function () {
        wp_enqueue_style( 'tus-mingolsheim-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    }
);