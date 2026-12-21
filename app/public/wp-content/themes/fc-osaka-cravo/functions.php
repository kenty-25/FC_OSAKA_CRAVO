<?php
/**
 * Theme bootstrap.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_CRAVO_VERSION', '0.1.0' );

function fc_cravo_get_catchcopy_en() {
	$catchcopy_en = trim( (string) get_option( 'fc_cravo_catchcopy_en', 'Challenge for the Future' ) );
	if ( '' === $catchcopy_en || 'CHALLENGE THE FUTURE' === strtoupper( rtrim( $catchcopy_en, ". \t\n\r\0\x0B" ) ) ) {
		return 'Challenge for the Future';
	}

	return $catchcopy_en;
}

function fc_cravo_get_catchcopy() {
	$catchcopy = trim( (string) get_option( 'fc_cravo_catchcopy', '大阪から、なでしこリーグへ。' ) );
	if ( '' === $catchcopy || '大阪から、女子サッカーの未来へ。' === $catchcopy ) {
		return '大阪から、なでしこリーグへ。';
	}

	return $catchcopy;
}

function fc_cravo_page_breadcrumb( $label ) {
	printf(
		'<nav class="page-hero-breadcrumb" aria-label="%1$s"><a href="%2$s">%3$s</a><span aria-hidden="true"> / </span><span aria-current="page">%4$s</span></nav>',
		esc_attr__( 'パンくず', 'fc-osaka-cravo' ),
		esc_url( home_url( '/' ) ),
		esc_html__( 'トップ', 'fc-osaka-cravo' ),
		esc_html( $label )
	);
}

function fc_cravo_render_news_category_links( $post_id ) {
	$categories = get_the_terms( $post_id, 'news_category' );
	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return;
	}

	foreach ( $categories as $category ) {
		$url = add_query_arg( 'news_filter', $category->slug, home_url( '/news/' ) );
		printf(
			'<a class="news-label news-category-link" href="%1$s">%2$s</a>',
			esc_url( $url ),
			esc_html( $category->name )
		);
	}
}

require_once get_theme_file_path( 'inc/setup.php' );
require_once get_theme_file_path( 'inc/enqueue.php' );
require_once get_theme_file_path( 'inc/custom-post-types.php' );
require_once get_theme_file_path( 'inc/taxonomies.php' );
require_once get_theme_file_path( 'inc/custom-fields.php' );
require_once get_theme_file_path( 'inc/ranking-admin.php' );
require_once get_theme_file_path( 'inc/theme-settings.php' );
require_once get_theme_file_path( 'inc/instagram.php' );
require_once get_theme_file_path( 'inc/security.php' );
require_once get_theme_file_path( 'inc/seo.php' );
require_once get_theme_file_path( 'inc/page-router.php' );
require_once get_theme_file_path( 'inc/forms.php' );
