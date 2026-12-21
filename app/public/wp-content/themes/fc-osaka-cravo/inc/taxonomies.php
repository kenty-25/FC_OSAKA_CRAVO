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

	register_taxonomy(
		'match_season',
		array( 'match' ),
		array(
			'labels' => array(
				'name'          => __( 'シーズン管理', 'fc-osaka-cravo' ),
				'singular_name' => __( 'シーズン', 'fc-osaka-cravo' ),
				'menu_name'     => __( 'シーズン管理', 'fc-osaka-cravo' ),
				'all_items'     => __( 'シーズン一覧', 'fc-osaka-cravo' ),
				'edit_item'     => __( 'シーズンを編集', 'fc-osaka-cravo' ),
				'add_new_item'  => __( 'シーズンを追加', 'fc-osaka-cravo' ),
				'new_item_name' => __( 'シーズン名（例：2026-2027）', 'fc-osaka-cravo' ),
				'search_items'  => __( 'シーズンを検索', 'fc-osaka-cravo' ),
			),
			'public'            => false,
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => false,
			'meta_box_cb'       => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'fc_cravo_register_taxonomies', 6 );

function fc_cravo_migrate_match_seasons() {
	if ( get_option( 'fc_cravo_match_seasons_migrated' ) ) {
		return;
	}

	$match_ids = get_posts(
		array(
			'post_type'      => 'match',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_fc_cravo_season',
		)
	);
	foreach ( $match_ids as $match_id ) {
		$season = trim( (string) get_post_meta( $match_id, '_fc_cravo_season', true ) );
		if ( '' === $season ) {
			continue;
		}

		$term = get_term_by( 'name', $season, 'match_season' );
		if ( ! $term ) {
			$result = wp_insert_term( $season, 'match_season' );
			if ( is_wp_error( $result ) ) {
				error_log( sprintf( 'Unable to migrate match season for post %d: %s', $match_id, $result->get_error_message() ) );
				continue;
			}
			$term_id = absint( $result['term_id'] );
		} else {
			$term_id = (int) $term->term_id;
		}

		$result = wp_set_object_terms( $match_id, array( $term_id ), 'match_season', false );
		if ( is_wp_error( $result ) ) {
			error_log( sprintf( 'Unable to assign migrated match season to post %d: %s', $match_id, $result->get_error_message() ) );
		}
	}

	update_option( 'fc_cravo_match_seasons_migrated', 1, false );
}
add_action( 'admin_init', 'fc_cravo_migrate_match_seasons', 20 );

function fc_cravo_sync_match_season_meta( $term_id ) {
	$term = get_term( $term_id, 'match_season' );
	if ( ! $term || is_wp_error( $term ) ) {
		error_log( sprintf( 'Unable to sync match season metadata for term %d.', $term_id ) );
		return;
	}

	$match_ids = get_objects_in_term( $term_id, 'match_season' );
	if ( is_wp_error( $match_ids ) ) {
		error_log( sprintf( 'Unable to find matches for season term %d: %s', $term_id, $match_ids->get_error_message() ) );
		return;
	}

	foreach ( $match_ids as $match_id ) {
		update_post_meta( $match_id, '_fc_cravo_season', $term->name );
	}
}
add_action( 'edited_match_season', 'fc_cravo_sync_match_season_meta', 10, 1 );

function fc_cravo_register_default_news_categories() {
	$categories = array( '試合情報', '試合結果', 'チーム', '選手', 'スクール', '地域活動', 'イベント', 'スポンサー' );
	foreach ( $categories as $category ) {
		if ( ! term_exists( $category, 'news_category' ) ) {
			wp_insert_term( $category, 'news_category' );
		}
	}
}
add_action( 'init', 'fc_cravo_register_default_news_categories', 7 );
