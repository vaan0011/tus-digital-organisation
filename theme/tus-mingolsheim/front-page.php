<?php
/**
 * Visual parity bridge for WordPress Playground / staging ONLY.
 *
 * The approved homepage prototype is rendered without simplification.
 * It remains a static design prototype; simulated data, forms and editor
 * controls are NOT connected to WordPress. Never deploy to production.
 *
 * WordPress template priority chooses front-page.php over front-page.html.
 *
 * @package Tus_Mingolsheim
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$prototype = get_theme_file_path( 'prototype/index.html' );
if ( is_readable( $prototype ) ) {
    // Approved, repository-controlled static HTML. No untrusted user input.
    readfile( $prototype ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_readfile
    return;
}
wp_die( esc_html__( 'Der freigegebene Designprototyp ist nicht vorhanden.', 'tus-mingolsheim' ) );
