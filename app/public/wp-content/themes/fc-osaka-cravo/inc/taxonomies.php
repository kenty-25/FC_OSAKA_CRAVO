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
			'rewrite'      => array( 'slug' => 'news/category', 'with_front' => false ),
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
