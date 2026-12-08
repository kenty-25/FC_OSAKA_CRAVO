<?php
/**
 * Styles and scripts.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_enqueue_assets() {
	wp_enqueue_style(
		'fc-cravo-main',
		get_theme_file_uri( 'assets/css/main.css' ),
		array(),
		FC_CRAVO_VERSION
	);

	wp_enqueue_script(
		'fc-cravo-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		FC_CRAVO_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fc_cravo_enqueue_assets' );
