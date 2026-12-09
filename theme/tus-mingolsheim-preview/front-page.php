<?php
/**
 * Full visual source preserved. Preview bridge for WordPress Playground.
 * Demo-only prototype; no actual membership/payment/team data saved.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$source = get_theme_file_path( 'prototype/index.html' );
if ( ! is_readable( $source ) ) {
    wp_die( esc_html__( 'TuS-Designquelle fehlt.', 'tus-mingolsheim' ) );
}
$markup = file_get_contents( $source ); // Repository-controlled, approved HTML.
if ( ! is_string( $markup ) ) {
    wp_die( esc_html__( 'TuS-Designquelle konnte nicht gelesen werden.', 'tus-mingolsheim' ) );
}
// Route legacy in-club links to the Playground installation, preserving anchor links.
$markup = str_replace( 'https://www.tus-mingolsheim.de/', home_url( '/' ), $markup );
// Keep the approved HTML/CSS/JS identical while allowing WordPress front-end hooks.
ob_start();
wp_head();
$wp_head = ob_get_clean();
ob_start();
wp_body_open();
$wp_body_open = ob_get_clean();
ob_start();
wp_footer();
$wp_footer = ob_get_clean();
$markup = str_replace( '</head>', $wp_head . '</head>', $markup );
$markup = preg_replace( '/<body([^>]*)>/', '<body$1>' . $wp_body_open, $markup, 1 );
$markup = str_replace( '</body>', $wp_footer . '</body>', $markup );
echo $markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
