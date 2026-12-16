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
			'labels'            => array(
				'name'          => __( 'ニュースカテゴリー', 'fc-osaka-cravo' ),
				'singular_name' => __( 'ニュースカテゴリー', 'fc-osaka-cravo' ),
				'menu_name'     => __( 'カテゴリー設定', 'fc-osaka-cravo' ),
				'all_items'     => __( 'カテゴリー一覧', 'fc-osaka-cravo' ),
				'edit_item'     => __( 'カテゴリーを編集', 'fc-osaka-cravo' ),
				'add_new_item'  => __( 'カテゴリーを追加', 'fc-osaka-cravo' ),
				'new_item_name' => __( 'カテゴリー名', 'fc-osaka-cravo' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => false,
			'show_admin_column' => true,
			'meta_box_cb'       => false,
			'rewrite'           => array( 'slug' => 'news/category', 'with_front' => false ),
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
