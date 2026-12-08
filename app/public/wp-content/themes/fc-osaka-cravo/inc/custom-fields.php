<?php
/**
 * Lightweight custom fields using WordPress meta boxes.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_add_meta_boxes() {
	add_meta_box( 'fc-cravo-player-fields', __( '選手情報', 'fc-osaka-cravo' ), 'fc_cravo_player_fields', 'player', 'normal', 'high' );
	add_meta_box( 'fc-cravo-staff-fields', __( 'スタッフ情報', 'fc-osaka-cravo' ), 'fc_cravo_staff_fields', 'staff', 'normal', 'high' );
	add_meta_box( 'fc-cravo-match-fields', __( '試合情報', 'fc-osaka-cravo' ), 'fc_cravo_match_fields', 'match', 'normal', 'high' );
	add_meta_box( 'fc-cravo-sponsor-fields', __( 'スポンサー情報', 'fc-osaka-cravo' ), 'fc_cravo_sponsor_fields', 'sponsor', 'normal', 'high' );
	add_meta_box( 'fc-cravo-ranking-fields', __( '順位情報', 'fc-osaka-cravo' ), 'fc_cravo_ranking_fields', 'ranking', 'normal', 'high' );
	add_meta_box( 'fc-cravo-event-fields', __( 'イベント情報', 'fc-osaka-cravo' ), 'fc_cravo_event_fields', 'event', 'normal', 'high' );
	add_meta_box( 'fc-cravo-school-fields', __( 'スクール・レッスン情報', 'fc-osaka-cravo' ), 'fc_cravo_school_fields', 'school', 'normal', 'high' );
	add_meta_box( 'fc-cravo-gallery-fields', __( 'ギャラリー情報', 'fc-osaka-cravo' ), 'fc_cravo_gallery_fields', 'gallery', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_cravo_add_meta_boxes' );

function fc_cravo_field_row( $label, $name, $value, $type = 'text' ) {
	printf(
		'<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"></p>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value )
	);
}

function fc_cravo_player_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_player', 'fc_cravo_player_nonce' );
	fc_cravo_field_row( '英語表記', 'fc_cravo_english_name', get_post_meta( $post->ID, '_fc_cravo_english_name', true ) );
	fc_cravo_field_row( '背番号', 'fc_cravo_number', get_post_meta( $post->ID, '_fc_cravo_number', true ), 'number' );
	fc_cravo_field_row( '経歴', 'fc_cravo_career', get_post_meta( $post->ID, '_fc_cravo_career', true ) );
	fc_cravo_field_row( '出身地', 'fc_cravo_birthplace', get_post_meta( $post->ID, '_fc_cravo_birthplace', true ) );
	fc_cravo_field_row( '身長（cm）', 'fc_cravo_height', get_post_meta( $post->ID, '_fc_cravo_height', true ), 'number' );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_staff_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_staff', 'fc_cravo_staff_nonce' );
	fc_cravo_field_row( '役職', 'fc_cravo_role', get_post_meta( $post->ID, '_fc_cravo_role', true ) );
	fc_cravo_field_row( '経歴', 'fc_cravo_career', get_post_meta( $post->ID, '_fc_cravo_career', true ) );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_match_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_match', 'fc_cravo_match_nonce' );
	fc_cravo_field_row( 'シーズン（例：2026-2027）', 'fc_cravo_season', get_post_meta( $post->ID, '_fc_cravo_season', true ) );
	fc_cravo_field_row( '試合日', 'fc_cravo_match_date', get_post_meta( $post->ID, '_fc_cravo_match_date', true ), 'date' );
	fc_cravo_field_row( 'キックオフ時間', 'fc_cravo_kickoff', get_post_meta( $post->ID, '_fc_cravo_kickoff', true ), 'time' );
	fc_cravo_field_row( '対戦相手', 'fc_cravo_opponent', get_post_meta( $post->ID, '_fc_cravo_opponent', true ) );
	fc_cravo_field_row( '会場', 'fc_cravo_venue', get_post_meta( $post->ID, '_fc_cravo_venue', true ) );
	fc_cravo_field_row( '大会名', 'fc_cravo_competition', get_post_meta( $post->ID, '_fc_cravo_competition', true ) );
	fc_cravo_field_row( '得点', 'fc_cravo_score_home', get_post_meta( $post->ID, '_fc_cravo_score_home', true ), 'number' );
	fc_cravo_field_row( '失点', 'fc_cravo_score_away', get_post_meta( $post->ID, '_fc_cravo_score_away', true ), 'number' );

	$location = get_post_meta( $post->ID, '_fc_cravo_location', true );
	echo '<p><label><strong>HOME / AWAY</strong></label><br>';
	echo '<select name="fc_cravo_location" class="widefat"><option value="home"' . selected( $location, 'home', false ) . '>HOME</option><option value="away"' . selected( $location, 'away', false ) . '>AWAY</option></select></p>';

	$status = get_post_meta( $post->ID, '_fc_cravo_match_status', true );
	echo '<p><label><strong>試合状態</strong></label><br><select name="fc_cravo_match_status" class="widefat">';
	foreach ( array( 'scheduled' => '予定', 'finished' => '終了', 'postponed' => '延期', 'cancelled' => '中止' ) as $value => $label ) {
		echo '<option value="' . esc_attr( $value ) . '"' . selected( $status, $value, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
}

function fc_cravo_sponsor_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_sponsor', 'fc_cravo_sponsor_nonce' );
	fc_cravo_field_row( '企業URL', 'fc_cravo_url', get_post_meta( $post->ID, '_fc_cravo_url', true ), 'url' );
	fc_cravo_field_row( '掲載開始日', 'fc_cravo_start_date', get_post_meta( $post->ID, '_fc_cravo_start_date', true ), 'date' );
	fc_cravo_field_row( '掲載終了日', 'fc_cravo_end_date', get_post_meta( $post->ID, '_fc_cravo_end_date', true ), 'date' );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_ranking_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_ranking', 'fc_cravo_ranking_nonce' );
	fc_cravo_field_row( '順位', 'fc_cravo_rank', get_post_meta( $post->ID, '_fc_cravo_rank', true ), 'number' );
	fc_cravo_field_row( '勝点', 'fc_cravo_points', get_post_meta( $post->ID, '_fc_cravo_points', true ), 'number' );
	fc_cravo_field_row( '試合数', 'fc_cravo_games', get_post_meta( $post->ID, '_fc_cravo_games', true ), 'number' );
	fc_cravo_field_row( '得失点差', 'fc_cravo_goal_diff', get_post_meta( $post->ID, '_fc_cravo_goal_diff', true ), 'number' );
}

function fc_cravo_event_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_event', 'fc_cravo_event_nonce' );
	fc_cravo_field_row( '開催日', 'fc_cravo_event_date', get_post_meta( $post->ID, '_fc_cravo_event_date', true ), 'date' );
	fc_cravo_field_row( '開催場所', 'fc_cravo_event_venue', get_post_meta( $post->ID, '_fc_cravo_event_venue', true ) );
}

function fc_cravo_school_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_school', 'fc_cravo_school_nonce' );
	fc_cravo_field_row( '対象年齢', 'fc_cravo_age_range', get_post_meta( $post->ID, '_fc_cravo_age_range', true ) );
	fc_cravo_field_row( '開催曜日', 'fc_cravo_weekday', get_post_meta( $post->ID, '_fc_cravo_weekday', true ) );
	fc_cravo_field_row( '会場', 'fc_cravo_venue', get_post_meta( $post->ID, '_fc_cravo_venue', true ) );
	fc_cravo_field_row( '料金', 'fc_cravo_fee', get_post_meta( $post->ID, '_fc_cravo_fee', true ) );
}

function fc_cravo_gallery_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_gallery', 'fc_cravo_gallery_nonce' );
	fc_cravo_field_row( 'SNS・元URL', 'fc_cravo_source_url', get_post_meta( $post->ID, '_fc_cravo_source_url', true ), 'url' );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$groups = array(
		'player'  => array( 'fc_cravo_player_nonce', 'fc_cravo_save_player', array( 'english_name', 'number', 'career', 'birthplace', 'height', 'order' ) ),
		'staff'   => array( 'fc_cravo_staff_nonce', 'fc_cravo_save_staff', array( 'role', 'career', 'order' ) ),
		'match'   => array( 'fc_cravo_match_nonce', 'fc_cravo_save_match', array( 'season', 'match_date', 'kickoff', 'opponent', 'venue', 'competition', 'score_home', 'score_away', 'location', 'match_status' ) ),
		'sponsor' => array( 'fc_cravo_sponsor_nonce', 'fc_cravo_save_sponsor', array( 'url', 'start_date', 'end_date', 'order' ) ),
		'ranking' => array( 'fc_cravo_ranking_nonce', 'fc_cravo_save_ranking', array( 'rank', 'points', 'games', 'goal_diff' ) ),
		'event'   => array( 'fc_cravo_event_nonce', 'fc_cravo_save_event', array( 'event_date', 'event_venue' ) ),
		'school'  => array( 'fc_cravo_school_nonce', 'fc_cravo_save_school', array( 'age_range', 'weekday', 'venue', 'fee' ) ),
		'gallery' => array( 'fc_cravo_gallery_nonce', 'fc_cravo_save_gallery', array( 'source_url', 'order' ) ),
	);

	$post_type = get_post_type( $post_id );
	if ( ! isset( $groups[ $post_type ] ) ) {
		return;
	}
	list( $nonce_name, $nonce_action, $fields ) = $groups[ $post_type ];
	if ( empty( $_POST[ $nonce_name ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_name ] ) ), $nonce_action ) ) {
		return;
	}

	foreach ( $fields as $field ) {
		$key = 'fc_cravo_' . $field;
		if ( isset( $_POST[ $key ] ) ) {
			$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			update_post_meta( $post_id, '_' . $key, $value );
		}
	}
}
add_action( 'save_post', 'fc_cravo_save_meta' );
