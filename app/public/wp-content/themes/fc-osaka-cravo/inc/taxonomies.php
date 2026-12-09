<?php
/**
 * Custom taxonomies.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_register_taxonomies() {
	register_taxonomy(
		'news_category',
		array( 'news' ),
		array(
			'label'        => __( 'ニュースカテゴリー', 'fc-osaka-cravo' ),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'rewrite'      => array( 'slug' => 'news/category', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'news_tag',
		array( 'news' ),
		array(
			'label'             => __( 'ニュースタグ', 'fc-osaka-cravo' ),
			'public'            => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'news/tag', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'sponsor_rank',
		array( 'sponsor' ),
		array(
			'label'        => __( '協賛ランク', 'fc-osaka-cravo' ),
			'public'       => true,
			'hierarchical' => false,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'partners/rank', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'position',
		array( 'player' ),
		array(
			'label'        => __( 'ポジション', 'fc-osaka-cravo' ),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'fc_cravo_register_taxonomies', 6 );

function fc_cravo_register_default_news_categories() {
	$categories = array( '試合情報', '試合結果', 'チーム', '選手', 'スクール', '地域活動', 'イベント', 'スポンサー' );
	foreach ( $categories as $category ) {
		if ( ! term_exists( $category, 'news_category' ) ) {
			wp_insert_term( $category, 'news_category' );
		}
	}
}
add_action( 'init', 'fc_cravo_register_default_news_categories', 7 );
