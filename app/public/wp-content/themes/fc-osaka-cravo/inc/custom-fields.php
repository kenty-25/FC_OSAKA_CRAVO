<?php
/**
 * Dedicated admin forms for managed content types.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_render_admin_fields( $post ) {
	$field_renderers = array(
		'news'    => 'fc_cravo_news_fields',
		'player'  => 'fc_cravo_player_fields',
		'staff'   => 'fc_cravo_staff_fields',
		'match'   => 'fc_cravo_match_fields',
		'sponsor' => 'fc_cravo_sponsor_fields',
		'ranking' => 'fc_cravo_ranking_fields',
		'event'   => 'fc_cravo_event_fields',
		'school'  => 'fc_cravo_school_fields',
		'lesson'  => 'fc_cravo_lesson_fields',
		'gallery' => 'fc_cravo_gallery_fields',
	);
	if ( ! isset( $field_renderers[ $post->post_type ] ) ) {
		return;
	}

	echo '<div class="fc-cravo-custom-fields fc-cravo-custom-fields--' . esc_attr( $post->post_type ) . '">';
	call_user_func( $field_renderers[ $post->post_type ], $post );
	echo '</div>';
}
add_action( 'edit_form_after_title', 'fc_cravo_render_admin_fields' );

function fc_cravo_disable_managed_block_editor( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, fc_cravo_managed_post_types(), true ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'fc_cravo_disable_managed_block_editor', 10, 2 );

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

function fc_cravo_sponsor_logo_metabox( $post ) {
	echo '<p>パートナー一覧に表示する企業ロゴ画像を設定します。推奨サイズは横長の800×400px程度、透過PNG形式です。縦長・正方形の画像も登録でき、表示時にトリミングされません。</p>';
	post_thumbnail_meta_box( $post );
}

function fc_cravo_move_sponsor_logo_metabox() {
	remove_meta_box( 'postimagediv', 'sponsor', 'side' );
	add_meta_box( 'postimagediv', '企業ロゴ画像', 'fc_cravo_sponsor_logo_metabox', 'sponsor', 'normal', 'high' );
}
add_action( 'add_meta_boxes_sponsor', 'fc_cravo_move_sponsor_logo_metabox', 20 );

function fc_cravo_player_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		return;
	}
	?>
	<style>
		body.fc-cravo-managed-editor #titlediv,
		body.fc-cravo-managed-editor #postdivrich {
			display: none !important;
		}
		.fc-cravo-custom-fields {
			max-width: 1100px;
			margin: 0 0 24px;
			padding: 24px;
			border: 1px solid #dcdcde;
			background: #fff;
		}
		.fc-cravo-custom-fields > p {
			margin-top: 0;
		}
		.fc-cravo-custom-fields h4 {
			margin-top: 24px;
		}
		.fc-cravo-custom-fields .fc-cravo-match-section {
			margin-top: 24px;
			padding-top: 8px;
			border-top: 1px solid #dcdcde;
		}
		.fc-cravo-custom-fields .fc-cravo-match-section h4 {
			margin: 8px 0 12px;
		}
		.fc-cravo-custom-fields .fc-cravo-match-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 0 16px;
		}
		.fc-cravo-custom-fields .fc-cravo-match-grid p {
			margin: 0 0 16px;
		}
		.fc-cravo-custom-fields .fc-cravo-match-title {
			max-width: 720px;
		}
		@media screen and (max-width: 782px) {
			.fc-cravo-custom-fields .fc-cravo-match-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>
	<?php
}
add_action( 'admin_head', 'fc_cravo_player_admin_styles' );

function fc_cravo_managed_admin_scripts() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, fc_cravo_managed_post_types(), true ) || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		return;
	}
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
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

			var matchCopyButton = document.querySelector('.fc-cravo-match-copy');
			if (matchCopyButton) {
				matchCopyButton.addEventListener('click', function () {
					[
						['fc_cravo_season', matchCopyButton.dataset.season],
						['fc_cravo_competition', matchCopyButton.dataset.competition],
						['fc_cravo_venue', matchCopyButton.dataset.venue]
					].forEach(function (field) {
						var input = document.getElementById(field[0]);
						if (input && !input.value) {
							input.value = field[1] || '';
						}
					});
				});
			}

			var postTitle = document.getElementById('title');
			var managedTitle = document.getElementById('fc_cravo_player_name') || document.getElementById('fc_cravo_entry_title');
			var syncPostTitle = function () {
				if (postTitle && managedTitle) {
					postTitle.value = managedTitle.value;
					postTitle.dispatchEvent(new Event('input', { bubbles: true }));
					postTitle.dispatchEvent(new Event('change', { bubbles: true }));
				}
			};
			if (managedTitle && postTitle) {
				managedTitle.addEventListener('input', syncPostTitle);
				managedTitle.addEventListener('change', syncPostTitle);
				syncPostTitle();
			}

			var matchTitle = document.getElementById('fc_cravo_entry_title');
			var matchDate = document.getElementById('fc_cravo_match_date');
			var matchOpponent = document.getElementById('fc_cravo_opponent');
			if (matchTitle && matchDate && matchOpponent) {
				var generatedMatchTitle = '';
				var updateMatchTitle = function () {
					if (matchTitle.value && matchTitle.value !== generatedMatchTitle) {
						return;
					}
					if (!matchDate.value || !matchOpponent.value.trim()) {
						matchTitle.value = '';
						generatedMatchTitle = '';
						syncPostTitle();
						return;
					}
					generatedMatchTitle = matchDate.value.replace(/-/g, '.') + ' vs ' + matchOpponent.value.trim();
					matchTitle.value = generatedMatchTitle;
					syncPostTitle();
				};
				matchDate.addEventListener('input', updateMatchTitle);
				matchDate.addEventListener('change', updateMatchTitle);
				matchOpponent.addEventListener('input', updateMatchTitle);
				matchTitle.addEventListener('input', function () {
					if (matchTitle.value !== generatedMatchTitle) {
						generatedMatchTitle = '';
					}
				});
			}
		});
	</script>
	<?php
}
add_action( 'admin_footer', 'fc_cravo_managed_admin_scripts' );

function fc_cravo_field_row( $label, $name, $value, $type = 'text' ) {
	$required = in_array( $name, array( 'fc_cravo_entry_title', 'fc_cravo_player_name' ), true ) ? ' required' : '';
	printf(
		'<p><label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"%5$s></p>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value ),
		$required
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

function fc_cravo_select_row( $label, $name, $value, $options, $required = false ) {
	echo '<p><label for="' . esc_attr( $name ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
	echo '<select class="widefat" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '"' . ( $required ? ' required' : '' ) . '>';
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
	echo '<div class="fc-cravo-match-title">';
	fc_cravo_entry_title_field( $post, '試合名・対戦カード' );
	echo '<p class="description">試合日と対戦相手を入力すると、試合名を自動で作成します。必要に応じて後から編集できます。</p></div>';

	if ( 'auto-draft' === $post->post_status ) {
		$previous_match = get_posts(
			array(
				'post_type'      => 'match',
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'exclude'        => array( $post->ID ),
			)
		);
		if ( ! empty( $previous_match ) ) {
			$previous_match_id = $previous_match[0]->ID;
			$previous_season   = get_term_by( 'name', get_post_meta( $previous_match_id, '_fc_cravo_season', true ), 'match_season' );
			printf(
				'<p><button type="button" class="button fc-cravo-match-copy" data-season="%1$s" data-competition="%2$s" data-venue="%3$s">直近の試合から未入力欄にシーズン・大会名・会場を入力</button></p>',
				esc_attr( $previous_season ? $previous_season->term_id : '' ),
				esc_attr( get_post_meta( $previous_match_id, '_fc_cravo_competition', true ) ),
				esc_attr( get_post_meta( $previous_match_id, '_fc_cravo_venue', true ) )
			);
		}
	}

	echo '<div class="fc-cravo-match-section"><h4>日程</h4><div class="fc-cravo-match-grid">';
	$season_terms = get_terms(
		array(
			'taxonomy'   => 'match_season',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'DESC',
		)
	);
	$season_options = array( '' => 'シーズンを選択' );
	if ( ! is_wp_error( $season_terms ) ) {
		foreach ( $season_terms as $season_term ) {
			$season_options[ $season_term->term_id ] = $season_term->name;
		}
	}

	$current_season_id = 0;
	$assigned_seasons  = wp_get_object_terms( $post->ID, 'match_season', array( 'fields' => 'ids' ) );
	if ( ! is_wp_error( $assigned_seasons ) && ! empty( $assigned_seasons ) ) {
		$current_season_id = absint( $assigned_seasons[0] );
	} else {
		$current_season_name = get_post_meta( $post->ID, '_fc_cravo_season', true );
		$current_season      = $current_season_name ? get_term_by( 'name', $current_season_name, 'match_season' ) : false;
		if ( $current_season ) {
			$current_season_id = (int) $current_season->term_id;
		}
	}
	fc_cravo_select_row( 'シーズン', 'fc_cravo_season', $current_season_id, $season_options, true );
	if ( is_wp_error( $season_terms ) ) {
		echo '<p class="description">シーズン一覧を取得できませんでした。時間をおいて再度お試しください。</p>';
	} elseif ( empty( $season_terms ) ) {
		echo '<p class="description">試合を登録する前に、<a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=match_season&post_type=match' ) ) . '">シーズンを登録</a>してください。</p>';
	} else {
		echo '<p class="description"><a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=match_season&post_type=match' ) ) . '">シーズンの追加・編集はこちら</a></p>';
	}
	fc_cravo_field_row( '試合日', 'fc_cravo_match_date', get_post_meta( $post->ID, '_fc_cravo_match_date', true ), 'date' );
	fc_cravo_field_row( 'キックオフ時間', 'fc_cravo_kickoff', get_post_meta( $post->ID, '_fc_cravo_kickoff', true ), 'time' );
	echo '</div></div><div class="fc-cravo-match-section"><h4>対戦情報</h4><div class="fc-cravo-match-grid">';
	fc_cravo_field_row( '対戦相手', 'fc_cravo_opponent', get_post_meta( $post->ID, '_fc_cravo_opponent', true ) );
	fc_cravo_select_row( 'HOME / AWAY', 'fc_cravo_location', get_post_meta( $post->ID, '_fc_cravo_location', true ), array( 'home' => 'HOME', 'away' => 'AWAY' ) );
	fc_cravo_field_row( '会場', 'fc_cravo_venue', get_post_meta( $post->ID, '_fc_cravo_venue', true ) );
	fc_cravo_field_row( '大会名', 'fc_cravo_competition', get_post_meta( $post->ID, '_fc_cravo_competition', true ) );
	echo '</div></div><div class="fc-cravo-match-section"><h4>試合結果</h4><p class="description">試合前は状態を「予定」のままにし、終了後に得点・失点を入力してください。</p><div class="fc-cravo-match-grid">';
	fc_cravo_select_row(
		'試合状態',
		'fc_cravo_match_status',
		get_post_meta( $post->ID, '_fc_cravo_match_status', true ),
		array(
			'scheduled' => '予定',
			'finished'  => '終了',
			'postponed' => '延期',
			'cancelled' => '中止',
		)
	);
	fc_cravo_field_row( '得点', 'fc_cravo_score_home', get_post_meta( $post->ID, '_fc_cravo_score_home', true ), 'number' );
	fc_cravo_field_row( '失点', 'fc_cravo_score_away', get_post_meta( $post->ID, '_fc_cravo_score_away', true ), 'number' );
	echo '</div></div>';
	fc_cravo_editor_row( '試合レポート', 'fc_cravo_post_content', get_post_field( 'post_content', $post->ID ), 'fc-cravo-match-content' );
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
		if ( 'match' === $post_type && 'season' === $field && isset( $_POST[ $key ] ) ) {
			$season_term_id = absint( wp_unslash( $_POST[ $key ] ) );
			if ( ! $season_term_id ) {
				continue;
			}

			$season_term = get_term( $season_term_id, 'match_season' );
			if ( ! $season_term || is_wp_error( $season_term ) ) {
				error_log( sprintf( 'Invalid match season selected for post %d.', $post_id ) );
				continue;
			}

			$result = wp_set_object_terms( $post_id, array( $season_term_id ), 'match_season', false );
			if ( is_wp_error( $result ) ) {
				error_log( sprintf( 'Unable to save match season for post %d: %s', $post_id, $result->get_error_message() ) );
				continue;
			}
			update_post_meta( $post_id, '_fc_cravo_season', $season_term->name );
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
