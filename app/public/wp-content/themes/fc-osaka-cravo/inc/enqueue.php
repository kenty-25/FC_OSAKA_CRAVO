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
	$style_path    = get_theme_file_path( 'assets/css/main.css' );
	$script_path   = get_theme_file_path( 'assets/js/main.js' );
	$style_version = file_exists( $style_path ) ? filemtime( $style_path ) : FC_CRAVO_VERSION;
	$script_version = file_exists( $script_path ) ? filemtime( $script_path ) : FC_CRAVO_VERSION;

	wp_enqueue_style(
		'fc-cravo-google-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,500;0,600;0,700;0,800;0,900;1,700;1,800;1,900&family=Montserrat:wght@600;700;800;900&family=Noto+Sans+JP:wght@400;500;600;700;800;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fc-cravo-main',
		get_theme_file_uri( 'assets/css/main.css' ),
		array( 'fc-cravo-google-fonts' ),
		$style_version
	);

	$component_styles = array(
		'foundations',
		'components',
		'header',
		'home-hero',
		'home-match-center',
		'home-news',
		'home-explore',
		'home-vision',
		'home-academy',
		'home-instagram',
		'partners',
		'footer',
		'home-responsive',
		'page-hero',
		'section-heading',
		'subpage-elements',
		'match-detail',
		'player-cards',
		'forms',
		'prose',
		'empty-states',
		'surfaces',
		'subpage-responsive',
		'motion',
	);
	$style_dependency = 'fc-cravo-main';
	foreach ( $component_styles as $component_style ) {
		$style_path = get_theme_file_path( 'assets/css/components/' . $component_style . '.css' );
		$style_handle = 'fc-cravo-component-' . $component_style;
		wp_enqueue_style(
			$style_handle,
			get_theme_file_uri( 'assets/css/components/' . $component_style . '.css' ),
			array( $style_dependency ),
			file_exists( $style_path ) ? filemtime( $style_path ) : FC_CRAVO_VERSION
		);
		$style_dependency = $style_handle;
	}

	wp_enqueue_script(
		'fc-cravo-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		$script_version,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'fc_cravo_enqueue_assets' );
