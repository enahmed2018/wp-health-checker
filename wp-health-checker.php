<?php
/**
 * Plugin Name: WP Health Checker Starter
 * Description: Read-only configuration checks for WordPress administrators.
 * Version: 0.1.0
 * License: GPL-2.0-or-later
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
    add_management_page( 'WP Health Checker', 'WP Health Checker', 'manage_options', 'wphc-starter', 'wphc_starter_render' );
} );

function wphc_starter_render() {
    if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'Access denied.' ) ); }
    $https = 'https' === wp_parse_url( home_url(), PHP_URL_SCHEME );
    $debug = defined( 'WP_DEBUG' ) && WP_DEBUG;
    $display = defined( 'WP_DEBUG_DISPLAY' ) && WP_DEBUG_DISPLAY;
    $editor_disabled = defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT;
    $checks = array(
        array( 'HTTPS site URL', $https, 'Review HTTPS configuration and certificates before changing the site URL.' ),
        array( 'Debug mode disabled', ! $debug, 'Disable debugging on production unless temporarily needed for troubleshooting.' ),
        array( 'Debug output not enabled', ! $debug || ! $display, 'Avoid displaying debug information to visitors on production sites.' ),
        array( 'Dashboard file editor disabled', $editor_disabled, 'Consider DISALLOW_FILE_EDIT in wp-config.php if you do not need dashboard code editing.' ),
    );
    echo '<div class="wrap"><h1>WP Health Checker</h1><p>Read-only configuration review. A passing check is not proof of security.</p><table class="widefat striped"><thead><tr><th>Check</th><th>Status</th><th>Advice</th></tr></thead><tbody>';
    foreach ( $checks as $check ) {
        echo '<tr><td>' . esc_html( $check[0] ) . '</td><td>' . esc_html( $check[1] ? 'Pass' : 'Review' ) . '</td><td>' . esc_html( $check[2] ) . '</td></tr>';
    }
    echo '</tbody></table><p>PHP version: ' . esc_html( PHP_VERSION ) . '</p></div>';
}
