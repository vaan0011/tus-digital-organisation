<?php
/** Exact approved interactive layout – preview only, intentionally not a production WP integration. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$source = get_theme_file_path( 'prototype/index.html' );
if ( is_readable( $source ) ) { readfile( $source ); return; }
wp_die( esc_html__( 'TuS-Designquelle fehlt.', 'tus-mingolsheim' ) );