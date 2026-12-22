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
			'hierarchical' => true,
			'show_admin_column' => true,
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

function fc_cravo_register_default_sponsor_ranks() {
	$default_rank_ids = array();

	foreach ( array_keys( fc_cravo_sponsor_rank_labels() ) as $rank ) {
		$term = term_exists( $rank, 'sponsor_rank' );
		if ( ! $term ) {
			$term = wp_insert_term( $rank, 'sponsor_rank' );
		}
		if ( is_wp_error( $term ) ) {
			error_log( sprintf( 'Unable to register sponsor rank "%s": %s', $rank, $term->get_error_message() ) );
			continue;
		}

		$default_rank_ids[] = absint( is_array( $term ) ? $term['term_id'] : $term );
	}

	$all_rank_ids = get_terms(
		array(
			'taxonomy'   => 'sponsor_rank',
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	if ( is_wp_error( $all_rank_ids ) ) {
		error_log( 'Unable to load sponsor ranks for ordering: ' . $all_rank_ids->get_error_message() );
		$all_rank_ids = $default_rank_ids;
	}
	$all_rank_ids = array_map( 'absint', $all_rank_ids );

	$saved_order = array_values(
		array_unique(
			array_intersect(
				array_filter( array_map( 'absint', (array) get_option( 'fc_cravo_sponsor_rank_order', array() ) ) ),
				$all_rank_ids
			)
		)
	);
	foreach ( array_merge( $default_rank_ids, $all_rank_ids ) as $rank_id ) {
		if ( ! in_array( $rank_id, $saved_order, true ) ) {
			$saved_order[] = $rank_id;
		}
	}
	if ( $saved_order !== get_option( 'fc_cravo_sponsor_rank_order', array() ) ) {
		update_option( 'fc_cravo_sponsor_rank_order', $saved_order, false );
	}
}
add_action( 'init', 'fc_cravo_register_default_sponsor_ranks', 7 );

function fc_cravo_sponsor_rank_labels() {
	return array(
		'オフィシャルパートナー'   => 'OFFICIAL PARTNER',
		'ゴールドスポンサー'      => 'GOLD SPONSOR',
		'シルバースポンサー'      => 'SILVER SPONSOR',
		'ブロンズスポンサー'      => 'BRONZE SPONSOR',
		'サプライヤーパートナー' => 'SUPPLIER PARTNER',
		'協賛パートナー'          => 'SUPPORT PARTNER',
	);
}

function fc_cravo_order_sponsor_rank_terms( $args, $taxonomies ) {
	if ( ! in_array( 'sponsor_rank', (array) $taxonomies, true ) || ! empty( $args['include'] ) ) {
		return $args;
	}

	$rank_ids = array_filter( array_map( 'absint', (array) get_option( 'fc_cravo_sponsor_rank_order', array() ) ) );
	if ( empty( $rank_ids ) ) {
		return $args;
	}

	$args['include'] = $rank_ids;
	$args['orderby'] = 'include';

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( is_admin() && $screen && 'edit-sponsor_rank' === $screen->id ) {
		$args['number'] = 0;
		unset( $args['page'] );
	}

	return $args;
}

function fc_cravo_enable_sponsor_rank_ordering() {
	add_filter( 'get_terms_args', 'fc_cravo_order_sponsor_rank_terms', 10, 2 );
}
add_action( 'admin_init', 'fc_cravo_enable_sponsor_rank_ordering', 20 );

function fc_cravo_sponsor_rank_admin_columns( $columns ) {
	$ordered_columns = array();
	foreach ( $columns as $key => $label ) {
		$ordered_columns[ $key ] = $label;
		if ( 'cb' === $key ) {
			$ordered_columns['sponsor_rank_order'] = 'サイト表示順';
		}
	}
	return $ordered_columns;
}
add_filter( 'manage_edit-sponsor_rank_columns', 'fc_cravo_sponsor_rank_admin_columns' );

function fc_cravo_sponsor_rank_sortable_columns( $columns ) {
	unset( $columns['name'] );
	return $columns;
}
add_filter( 'manage_edit-sponsor_rank_sortable_columns', 'fc_cravo_sponsor_rank_sortable_columns' );

function fc_cravo_sponsor_rank_admin_column( $content, $column_name, $term_id ) {
	if ( 'sponsor_rank_order' !== $column_name ) {
		return $content;
	}

	$rank_order = array_values( array_map( 'absint', (array) get_option( 'fc_cravo_sponsor_rank_order', array() ) ) );
	$position   = array_search( (int) $term_id, $rank_order, true );
	$position   = false === $position ? '' : (string) ( $position + 1 );

	return sprintf(
		'<span class="fc-cravo-rank-order-actions"><button type="button" class="button-link fc-cravo-rank-move-up" aria-label="%1$s" title="%1$s"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button><button type="button" class="button-link fc-cravo-rank-move-down" aria-label="%2$s" title="%2$s"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button><button type="button" class="button-link fc-cravo-rank-order-handle" aria-label="%3$s" title="%3$s"><span class="dashicons dashicons-menu" aria-hidden="true"></span></button><span class="fc-cravo-rank-position">%4$s</span></span>',
		esc_attr__( '1つ上へ移動', 'fc-osaka-cravo' ),
		esc_attr__( '1つ下へ移動', 'fc-osaka-cravo' ),
		esc_attr__( 'ドラッグしてサイト表示順を変更', 'fc-osaka-cravo' ),
		esc_html( $position )
	);
}
add_filter( 'manage_sponsor_rank_custom_column', 'fc_cravo_sponsor_rank_admin_column', 10, 3 );

function fc_cravo_sponsor_rank_order_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-sponsor_rank' !== $screen->id ) {
		return;
	}

	echo '<div class="notice notice-info"><p>' . esc_html__( '行をドラッグするか上下ボタンで並べ替えできます。変更は自動保存され、一覧の上にあるランクほど公開ページの上に表示されます。', 'fc-osaka-cravo' ) . '</p></div>';
}
add_action( 'admin_notices', 'fc_cravo_sponsor_rank_order_notice' );

function fc_cravo_enqueue_sponsor_rank_order_script( $hook_suffix ) {
	$screen = get_current_screen();
	if ( 'edit-tags.php' !== $hook_suffix || ! $screen || 'edit-sponsor_rank' !== $screen->id ) {
		return;
	}

	$script_path = get_theme_file_path( 'assets/js/admin-sponsor-rank-order.js' );
	wp_enqueue_script(
		'fc-cravo-sponsor-rank-order',
		get_theme_file_uri( 'assets/js/admin-sponsor-rank-order.js' ),
		array( 'jquery', 'jquery-ui-sortable' ),
		file_exists( $script_path ) ? filemtime( $script_path ) : FC_CRAVO_VERSION,
		true
	);
	wp_localize_script(
		'fc-cravo-sponsor-rank-order',
		'fcCravoSponsorRankOrder',
		array(
			'nonce'       => wp_create_nonce( 'fc_cravo_sponsor_rank_order' ),
			'saving'      => __( '表示順を保存しています…', 'fc-osaka-cravo' ),
			'saved'       => __( '表示順を保存しました。', 'fc-osaka-cravo' ),
			'failed'      => __( '表示順を保存できませんでした。再読み込みしてもう一度お試しください。', 'fc-osaka-cravo' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'fc_cravo_enqueue_sponsor_rank_order_script' );

function fc_cravo_save_sponsor_rank_order() {
	$taxonomy = get_taxonomy( 'sponsor_rank' );
	if ( ! $taxonomy || ! current_user_can( $taxonomy->cap->manage_terms ) ) {
		wp_send_json_error( array( 'message' => 'この操作を行う権限がありません。' ), 403 );
	}
	check_ajax_referer( 'fc_cravo_sponsor_rank_order', 'nonce' );

	if ( ! isset( $_POST['rank_ids'] ) || ! is_array( $_POST['rank_ids'] ) ) {
		wp_send_json_error( array( 'message' => 'ランクの順番を確認できませんでした。' ), 400 );
	}

	$rank_ids = array();
	foreach ( wp_unslash( $_POST['rank_ids'] ) as $raw_id ) {
		if ( ! is_scalar( $raw_id ) || ! preg_match( '/^[1-9][0-9]*$/', (string) $raw_id ) ) {
			wp_send_json_error( array( 'message' => 'ランクの順番を確認できませんでした。' ), 400 );
		}
		$rank_ids[] = absint( $raw_id );
	}
	if ( count( array_unique( $rank_ids, SORT_NUMERIC ) ) !== count( $rank_ids ) ) {
		wp_send_json_error( array( 'message' => 'ランクの順番を確認できませんでした。' ), 400 );
	}

	$valid_ids = get_terms(
		array(
			'taxonomy'   => 'sponsor_rank',
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	if ( is_wp_error( $valid_ids ) ) {
		error_log( 'Unable to load sponsor ranks for saving order: ' . $valid_ids->get_error_message() );
		wp_send_json_error( array( 'message' => 'ランク一覧を読み込めませんでした。' ), 500 );
	}

	$valid_ids = array_values( array_map( 'absint', $valid_ids ) );
	$submitted_ids = $rank_ids;
	sort( $valid_ids );
	sort( $submitted_ids );
	if ( $valid_ids !== $submitted_ids ) {
		wp_send_json_error( array( 'message' => 'ランク一覧が更新されています。画面を再読み込みしてください。' ), 409 );
	}

	update_option( 'fc_cravo_sponsor_rank_order', $rank_ids, false );
	wp_send_json_success();
}
add_action( 'wp_ajax_fc_cravo_save_sponsor_rank_order', 'fc_cravo_save_sponsor_rank_order' );
