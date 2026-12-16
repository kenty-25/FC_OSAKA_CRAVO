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
	add_meta_box( 'fc-cravo-news-fields', __( 'ニュース専用入力', 'fc-osaka-cravo' ), 'fc_cravo_news_fields', 'news', 'normal', 'high' );
	add_meta_box( 'fc-cravo-player-fields', __( '選手専用入力', 'fc-osaka-cravo' ), 'fc_cravo_player_fields', 'player', 'normal', 'high' );
	add_meta_box( 'fc-cravo-staff-fields', __( 'スタッフ情報', 'fc-osaka-cravo' ), 'fc_cravo_staff_fields', 'staff', 'normal', 'high' );
	add_meta_box( 'fc-cravo-match-fields', __( '試合情報', 'fc-osaka-cravo' ), 'fc_cravo_match_fields', 'match', 'normal', 'high' );
	add_meta_box( 'fc-cravo-sponsor-fields', __( 'スポンサー情報', 'fc-osaka-cravo' ), 'fc_cravo_sponsor_fields', 'sponsor', 'normal', 'high' );
	add_meta_box( 'fc-cravo-ranking-fields', __( '順位情報', 'fc-osaka-cravo' ), 'fc_cravo_ranking_fields', 'ranking', 'normal', 'high' );
	add_meta_box( 'fc-cravo-event-fields', __( 'イベント情報', 'fc-osaka-cravo' ), 'fc_cravo_event_fields', 'event', 'normal', 'high' );
	add_meta_box( 'fc-cravo-school-fields', __( 'スクール・レッスン情報', 'fc-osaka-cravo' ), 'fc_cravo_school_fields', 'school', 'normal', 'high' );
	add_meta_box( 'fc-cravo-lesson-fields', __( 'レッスン・活動専用入力', 'fc-osaka-cravo' ), 'fc_cravo_lesson_fields', 'lesson', 'normal', 'high' );
	add_meta_box( 'fc-cravo-gallery-fields', __( 'ギャラリー情報', 'fc-osaka-cravo' ), 'fc_cravo_gallery_fields', 'gallery', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_cravo_add_meta_boxes' );

function fc_cravo_player_admin_assets() {
	$screen = get_current_screen();
	if ( $screen && in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) && in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'fc_cravo_player_admin_assets' );

function fc_cravo_player_admin_body_class( $classes ) {
	$screen = get_current_screen();
	if ( $screen && in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) && in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		$classes .= ' fc-cravo-managed-editor';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'fc_cravo_player_admin_body_class' );

function fc_cravo_managed_post_types() {
	return array( 'news', 'player', 'staff', 'match', 'sponsor', 'event', 'gallery', 'school', 'lesson', 'ranking' );
}

function fc_cravo_player_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		return;
	}
	?>
	<style>
		body.fc-cravo-managed-editor .edit-post-visual-editor iframe[name="editor-canvas"] {
			display: none !important;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'fc_cravo_player_admin_styles' );

function fc_cravo_expand_player_meta_boxes() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		return;
	}
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var attempts = 0;
			var expandMetaBoxes = window.setInterval(function () {
				var toggle = Array.prototype.find.call(
					document.querySelectorAll('button[aria-expanded]'),
					function (button) {
						return 'メタボックス' === button.textContent.trim();
					}
				);
				if (toggle) {
					if ('false' === toggle.getAttribute('aria-expanded')) {
						toggle.click();
					}
					window.clearInterval(expandMetaBoxes);
				}
				if ( attempts++ > 30 ) {
					window.clearInterval(expandMetaBoxes);
				}
			}, 100);

			var photoButton = document.querySelector('.fc-cravo-player-photo-select');
			var photoRemove = document.querySelector('.fc-cravo-player-photo-remove');
			var photoInput = document.querySelector('#fc_cravo_profile_photo');
			var photoPreview = document.querySelector('.fc-cravo-player-photo-preview');
			var mediaFrame;
			if (photoButton && photoInput && photoPreview && window.wp && wp.media) {
				photoButton.addEventListener('click', function (event) {
					event.preventDefault();
					if (!mediaFrame) {
						mediaFrame = wp.media({
							title: 'プロフィール写真を選択',
							button: { text: 'プロフィール写真に設定' },
							library: { type: 'image' },
							multiple: false
						});
						mediaFrame.on('select', function () {
							var attachment = mediaFrame.state().get('selection').first().toJSON();
							photoInput.value = attachment.id;
							photoPreview.innerHTML = attachment.sizes && attachment.sizes.medium
								? '<img src="' + attachment.sizes.medium.url + '" alt="">'
								: '<img src="' + attachment.url + '" alt="">';
							photoRemove.hidden = false;
						});
					}
					mediaFrame.open();
				});
				photoRemove.addEventListener('click', function (event) {
					event.preventDefault();
					photoInput.value = '';
					photoPreview.innerHTML = '';
					photoRemove.hidden = true;
				});
			}
		});
	</script>
	<?php
}
add_action( 'admin_footer', 'fc_cravo_expand_player_meta_boxes' );

function fc_cravo_field_row( $label, $name, $value, $type = 'text' ) {
	printf(
		'<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"></p>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value )
	);
}

function fc_cravo_textarea_row( $label, $name, $value ) {
	printf(
		'<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="4" id="%1$s" name="%1$s">%3$s</textarea></p>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_textarea( $value )
	);
}

function fc_cravo_editor_row( $label, $name, $value, $editor_id ) {
	echo '<div class="fc-cravo-editor-field"><p><strong>' . esc_html( $label ) . '</strong></p>';
	wp_editor(
		$value,
		$editor_id,
		array(
			'textarea_name' => $name,
			'media_buttons' => true,
			'textarea_rows' => 12,
			'teeny'         => false,
			'quicktags'     => true,
		)
	);
	echo '</div>';
}

function fc_cravo_select_row( $label, $name, $value, $options ) {
	echo '<p><label for="' . esc_attr( $name ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
	echo '<select class="widefat" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '">';
	foreach ( $options as $option_value => $option_label ) {
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $option_value ),
			selected( $value, $option_value, false ),
			esc_html( $option_label )
		);
	}
	echo '</select></p>';
}

function fc_cravo_entry_title_field( $post, $label ) {
	$title = get_the_title( $post->ID );
	if ( 'auto-draft' === $post->post_status && '自動下書き' === $title ) {
		$title = '';
	}
	fc_cravo_field_row( $label, 'fc_cravo_entry_title', $title );
}

function fc_cravo_news_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_news', 'fc_cravo_news_nonce' );
	fc_cravo_entry_title_field( $post, 'ニュースタイトル' );
	$current_category_ids = wp_get_post_terms( $post->ID, 'news_category', array( 'fields' => 'ids' ) );
	$category_terms       = get_terms( array( 'taxonomy' => 'news_category', 'hide_empty' => false ) );
	echo '<fieldset><legend><strong>ニュースカテゴリー（複数選択可）</strong></legend>';
	echo '<p class="description">記事ごとの追加はできません。固定カテゴリーは「ニュース ＞ カテゴリー設定」から追加してください。</p>';
	if ( is_wp_error( $current_category_ids ) ) {
		echo '<p class="notice notice-error inline">現在のカテゴリーを読み込めませんでした。</p>';
		$current_category_ids = array();
	} else {
		$current_category_ids = array_map( 'intval', $current_category_ids );
	}
	if ( is_wp_error( $category_terms ) ) {
		echo '<p class="notice notice-error inline">カテゴリー一覧を読み込めませんでした。</p>';
	} elseif ( empty( $category_terms ) ) {
		echo '<p>カテゴリーがありません。<a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=news_category&post_type=news' ) ) . '">カテゴリーを追加</a></p>';
	} else {
		foreach ( $category_terms as $category_term ) {
			echo '<p><label><input type="checkbox" name="fc_cravo_news_categories[]" value="' . esc_attr( $category_term->term_id ) . '"' . checked( in_array( (int) $category_term->term_id, $current_category_ids, true ), true, false ) . '> ' . esc_html( $category_term->name ) . '</label></p>';
		}
	}
	echo '</fieldset>';
	fc_cravo_editor_row( '記事本文', 'fc_cravo_post_content', get_post_field( 'post_content', $post->ID ), 'fc-cravo-news-content' );
}

function fc_cravo_player_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_player', 'fc_cravo_player_nonce' );
	echo '<p class="description">選手名・プロフィール写真を以下の専用項目から登録できます。</p>';
	echo '<h4>基本情報</h4>';
	$player_name = get_the_title( $post->ID );
	if ( 'auto-draft' === $post->post_status && '自動下書き' === $player_name ) {
		$player_name = '';
	}
	fc_cravo_field_row( '選手名', 'fc_cravo_player_name', $player_name );
	$profile_photo_id = absint( get_post_meta( $post->ID, '_fc_cravo_profile_photo', true ) );
	echo '<p><strong>プロフィール写真</strong></p>';
	echo '<div class="fc-cravo-player-photo-preview">';
	if ( $profile_photo_id ) {
		echo wp_get_attachment_image( $profile_photo_id, 'medium' );
	}
	echo '</div>';
	echo '<input type="hidden" id="fc_cravo_profile_photo" name="fc_cravo_profile_photo" value="' . esc_attr( $profile_photo_id ) . '">';
	echo '<p><button type="button" class="button fc-cravo-player-photo-select">画像を選択</button> <button type="button" class="button fc-cravo-player-photo-remove"' . ( $profile_photo_id ? '' : ' hidden' ) . '>画像を削除</button></p>';
	fc_cravo_field_row( '英語表記', 'fc_cravo_english_name', get_post_meta( $post->ID, '_fc_cravo_english_name', true ) );
	fc_cravo_field_row( 'フリガナ', 'fc_cravo_kana_name', get_post_meta( $post->ID, '_fc_cravo_kana_name', true ) );
	fc_cravo_field_row( '背番号', 'fc_cravo_number', get_post_meta( $post->ID, '_fc_cravo_number', true ), 'number' );
	fc_cravo_select_row(
		'ポジション',
		'fc_cravo_position',
		get_post_meta( $post->ID, '_fc_cravo_position', true ),
		array(
			''     => '選択してください',
			'GK'   => 'GK',
			'DF'   => 'DF',
			'MF'   => 'MF',
			'FW'   => 'FW',
			'LOAN' => 'LOAN',
		)
	);
	fc_cravo_field_row( '生年月日', 'fc_cravo_birth_date', get_post_meta( $post->ID, '_fc_cravo_birth_date', true ), 'date' );
	fc_cravo_field_row( '出身地', 'fc_cravo_birthplace', get_post_meta( $post->ID, '_fc_cravo_birthplace', true ) );
	fc_cravo_field_row( '身長（cm）', 'fc_cravo_height', get_post_meta( $post->ID, '_fc_cravo_height', true ), 'number' );
	fc_cravo_field_row( '体重（kg）', 'fc_cravo_weight', get_post_meta( $post->ID, '_fc_cravo_weight', true ), 'number' );
	fc_cravo_select_row(
		'利き足',
		'fc_cravo_dominant_foot',
		get_post_meta( $post->ID, '_fc_cravo_dominant_foot', true ),
		array(
			''     => '選択してください',
			'右足' => '右足',
			'左足' => '左足',
			'両足' => '両足',
		)
	);
	echo '<h4>プロフィール</h4>';
	fc_cravo_textarea_row( '経歴', 'fc_cravo_career', get_post_meta( $post->ID, '_fc_cravo_career', true ) );
	fc_cravo_textarea_row( 'プロフィール（選手紹介・プレースタイル）', 'fc_cravo_profile', get_post_meta( $post->ID, '_fc_cravo_profile', true ) );
	fc_cravo_textarea_row( '選手の歩み・インタビュー', 'fc_cravo_history', get_post_meta( $post->ID, '_fc_cravo_history', true ) );
	fc_cravo_textarea_row( '代表歴・受賞歴', 'fc_cravo_honors', get_post_meta( $post->ID, '_fc_cravo_honors', true ) );
	fc_cravo_textarea_row( 'パーソナル項目（1行1項目：質問｜回答）', 'fc_cravo_personality', get_post_meta( $post->ID, '_fc_cravo_personality', true ) );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_staff_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_staff', 'fc_cravo_staff_nonce' );
	fc_cravo_entry_title_field( $post, 'スタッフ名' );
	fc_cravo_field_row( '役職', 'fc_cravo_role', get_post_meta( $post->ID, '_fc_cravo_role', true ) );
	fc_cravo_field_row( '経歴', 'fc_cravo_career', get_post_meta( $post->ID, '_fc_cravo_career', true ) );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_match_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_match', 'fc_cravo_match_nonce' );
	fc_cravo_entry_title_field( $post, '試合名・対戦カード' );
	fc_cravo_field_row( 'シーズン（例：2026-2027）', 'fc_cravo_season', get_post_meta( $post->ID, '_fc_cravo_season', true ) );
	fc_cravo_field_row( '試合日', 'fc_cravo_match_date', get_post_meta( $post->ID, '_fc_cravo_match_date', true ), 'date' );
	fc_cravo_field_row( 'キックオフ時間', 'fc_cravo_kickoff', get_post_meta( $post->ID, '_fc_cravo_kickoff', true ), 'time' );
	fc_cravo_field_row( '対戦相手', 'fc_cravo_opponent', get_post_meta( $post->ID, '_fc_cravo_opponent', true ) );
	fc_cravo_field_row( '会場', 'fc_cravo_venue', get_post_meta( $post->ID, '_fc_cravo_venue', true ) );
	fc_cravo_field_row( '大会名', 'fc_cravo_competition', get_post_meta( $post->ID, '_fc_cravo_competition', true ) );
	fc_cravo_field_row( '得点', 'fc_cravo_score_home', get_post_meta( $post->ID, '_fc_cravo_score_home', true ), 'number' );
	fc_cravo_field_row( '失点', 'fc_cravo_score_away', get_post_meta( $post->ID, '_fc_cravo_score_away', true ), 'number' );
	fc_cravo_editor_row( '試合レポート', 'fc_cravo_post_content', get_post_field( 'post_content', $post->ID ), 'fc-cravo-match-content' );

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
	fc_cravo_entry_title_field( $post, '企業名' );
	fc_cravo_field_row( '企業URL', 'fc_cravo_url', get_post_meta( $post->ID, '_fc_cravo_url', true ), 'url' );
	fc_cravo_field_row( '掲載開始日', 'fc_cravo_start_date', get_post_meta( $post->ID, '_fc_cravo_start_date', true ), 'date' );
	fc_cravo_field_row( '掲載終了日', 'fc_cravo_end_date', get_post_meta( $post->ID, '_fc_cravo_end_date', true ), 'date' );
	fc_cravo_field_row( '表示順', 'fc_cravo_order', get_post_meta( $post->ID, '_fc_cravo_order', true ), 'number' );
}

function fc_cravo_ranking_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_ranking', 'fc_cravo_ranking_nonce' );
	fc_cravo_entry_title_field( $post, '順位表名' );
	fc_cravo_field_row( '順位', 'fc_cravo_rank', get_post_meta( $post->ID, '_fc_cravo_rank', true ), 'number' );
	fc_cravo_field_row( '勝点', 'fc_cravo_points', get_post_meta( $post->ID, '_fc_cravo_points', true ), 'number' );
	fc_cravo_field_row( '試合数', 'fc_cravo_games', get_post_meta( $post->ID, '_fc_cravo_games', true ), 'number' );
	fc_cravo_field_row( '得失点差', 'fc_cravo_goal_diff', get_post_meta( $post->ID, '_fc_cravo_goal_diff', true ), 'number' );
}

function fc_cravo_event_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_event', 'fc_cravo_event_nonce' );
	fc_cravo_entry_title_field( $post, 'イベント名' );
	fc_cravo_field_row( '開催日', 'fc_cravo_event_date', get_post_meta( $post->ID, '_fc_cravo_event_date', true ), 'date' );
	fc_cravo_field_row( '開催場所', 'fc_cravo_event_venue', get_post_meta( $post->ID, '_fc_cravo_event_venue', true ) );
}

function fc_cravo_school_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_school', 'fc_cravo_school_nonce' );
	fc_cravo_entry_title_field( $post, 'スクール名' );
	fc_cravo_field_row( '対象年齢', 'fc_cravo_age_range', get_post_meta( $post->ID, '_fc_cravo_age_range', true ) );
	fc_cravo_field_row( '開催曜日', 'fc_cravo_weekday', get_post_meta( $post->ID, '_fc_cravo_weekday', true ) );
	fc_cravo_field_row( '会場', 'fc_cravo_venue', get_post_meta( $post->ID, '_fc_cravo_venue', true ) );
	fc_cravo_field_row( '料金', 'fc_cravo_fee', get_post_meta( $post->ID, '_fc_cravo_fee', true ) );
}

function fc_cravo_lesson_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_lesson', 'fc_cravo_lesson_nonce' );
	fc_cravo_entry_title_field( $post, 'レッスン・活動名' );
	fc_cravo_editor_row( '内容', 'fc_cravo_post_content', get_post_field( 'post_content', $post->ID ), 'fc-cravo-lesson-content' );
}

function fc_cravo_gallery_fields( $post ) {
	wp_nonce_field( 'fc_cravo_save_gallery', 'fc_cravo_gallery_nonce' );
	fc_cravo_entry_title_field( $post, 'ギャラリー名' );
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
		'news'    => array( 'fc_cravo_news_nonce', 'fc_cravo_save_news', array( 'entry_title', 'news_categories', 'post_content' ) ),
		'player'  => array( 'fc_cravo_player_nonce', 'fc_cravo_save_player', array( 'profile_photo', 'player_name', 'english_name', 'kana_name', 'number', 'position', 'birth_date', 'birthplace', 'height', 'weight', 'dominant_foot', 'career', 'profile', 'history', 'honors', 'personality', 'order' ) ),
		'staff'   => array( 'fc_cravo_staff_nonce', 'fc_cravo_save_staff', array( 'entry_title', 'role', 'career', 'order' ) ),
		'match'   => array( 'fc_cravo_match_nonce', 'fc_cravo_save_match', array( 'entry_title', 'season', 'match_date', 'kickoff', 'opponent', 'venue', 'competition', 'score_home', 'score_away', 'location', 'match_status', 'post_content' ) ),
		'sponsor' => array( 'fc_cravo_sponsor_nonce', 'fc_cravo_save_sponsor', array( 'entry_title', 'url', 'start_date', 'end_date', 'order' ) ),
		'ranking' => array( 'fc_cravo_ranking_nonce', 'fc_cravo_save_ranking', array( 'entry_title', 'rank', 'points', 'games', 'goal_diff' ) ),
		'event'   => array( 'fc_cravo_event_nonce', 'fc_cravo_save_event', array( 'entry_title', 'event_date', 'event_venue' ) ),
		'school'  => array( 'fc_cravo_school_nonce', 'fc_cravo_save_school', array( 'entry_title', 'age_range', 'weekday', 'venue', 'fee' ) ),
		'lesson'  => array( 'fc_cravo_lesson_nonce', 'fc_cravo_save_lesson', array( 'entry_title', 'post_content' ) ),
		'gallery' => array( 'fc_cravo_gallery_nonce', 'fc_cravo_save_gallery', array( 'entry_title', 'source_url', 'order' ) ),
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
		if ( 'news_categories' === $field ) {
			$raw_categories = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : array();
			$category_ids   = array();
			foreach ( $raw_categories as $raw_category_id ) {
				if ( ! is_scalar( $raw_category_id ) ) {
					continue;
				}
				$category_id = absint( $raw_category_id );
				if ( $category_id && term_exists( $category_id, 'news_category' ) ) {
					$category_ids[] = $category_id;
				}
			}
			$category_ids = array_values( array_unique( $category_ids ) );
			$result       = wp_set_post_terms( $post_id, $category_ids, 'news_category', false );
			if ( is_wp_error( $result ) ) {
				error_log( sprintf( 'Unable to save news categories for post %d: %s', $post_id, $result->get_error_message() ) );
			}
			continue;
		}
		if ( isset( $_POST[ $key ] ) ) {
			$raw_value = wp_unslash( $_POST[ $key ] );
			if ( 'profile_photo' === $field ) {
				$value = absint( $raw_value );
			} elseif ( 'post_content' === $field ) {
				$value = wp_kses_post( $raw_value );
			} else {
				$value = in_array( $field, array( 'career', 'profile', 'history', 'honors', 'personality' ), true ) ? sanitize_textarea_field( $raw_value ) : sanitize_text_field( $raw_value );
			}
			update_post_meta( $post_id, '_' . $key, $value );
			if ( 'post_content' === $field ) {
				remove_action( 'save_post', 'fc_cravo_save_meta' );
				wp_update_post( array( 'ID' => $post_id, 'post_content' => $value ) );
				add_action( 'save_post', 'fc_cravo_save_meta' );
			}
		}
	}

	if ( 'player' === $post_type && isset( $_POST['fc_cravo_player_name'] ) ) {
		$player_name = sanitize_text_field( wp_unslash( $_POST['fc_cravo_player_name'] ) );
		if ( $player_name && $player_name !== get_the_title( $post_id ) ) {
			remove_action( 'save_post', 'fc_cravo_save_meta' );
			wp_update_post(
				array(
					'ID'         => $post_id,
					'post_title' => $player_name,
				)
			);
			add_action( 'save_post', 'fc_cravo_save_meta' );
		}
	} elseif ( isset( $_POST['fc_cravo_entry_title'] ) ) {
		$entry_title = sanitize_text_field( wp_unslash( $_POST['fc_cravo_entry_title'] ) );
		if ( $entry_title && $entry_title !== get_the_title( $post_id ) ) {
			remove_action( 'save_post', 'fc_cravo_save_meta' );
			wp_update_post( array( 'ID' => $post_id, 'post_title' => $entry_title ) );
			add_action( 'save_post', 'fc_cravo_save_meta' );
		}
	}
}
add_action( 'save_post', 'fc_cravo_save_meta' );
