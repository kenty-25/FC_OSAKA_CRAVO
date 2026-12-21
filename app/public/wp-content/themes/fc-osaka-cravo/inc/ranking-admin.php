<?php
/**
 * Bulk ranking table editor.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_add_ranking_bulk_page() {
	add_submenu_page(
		'edit.php?post_type=ranking',
		__( '順位表を一括入力', 'fc-osaka-cravo' ),
		__( '一括入力', 'fc-osaka-cravo' ),
		'edit_posts',
		'fc-cravo-ranking-bulk',
		'fc_cravo_render_ranking_bulk_page'
	);
}
add_action( 'admin_menu', 'fc_cravo_add_ranking_bulk_page' );

function fc_cravo_ranking_bulk_scalar( $row, $key ) {
	if ( ! isset( $row[ $key ] ) || ! is_scalar( $row[ $key ] ) ) {
		return '';
	}

	return sanitize_text_field( (string) $row[ $key ] );
}

function fc_cravo_validate_ranking_bulk_rows( $submitted_rows ) {
	$errors       = array();
	$display_rows = array();
	$valid_rows   = array();
	$seen_ids     = array();
	$seen_names   = array();

	if ( count( $submitted_rows ) > 100 ) {
		return array(
			'errors'       => array( '一度に入力できるのは100チームまでです。' ),
			'display_rows' => array(),
			'valid_rows'   => array(),
		);
	}

	foreach ( $submitted_rows as $index => $submitted_row ) {
		$row_number = is_numeric( $index ) ? (int) $index + 1 : count( $display_rows ) + 1;
		if ( ! is_array( $submitted_row ) ) {
			$errors[] = sprintf( '%d行目の入力内容を確認してください。', $row_number );
			continue;
		}

		$row = array(
			'id'        => isset( $submitted_row['id'] ) && is_scalar( $submitted_row['id'] ) ? absint( $submitted_row['id'] ) : 0,
			'team'      => fc_cravo_ranking_bulk_scalar( $submitted_row, 'team' ),
			'rank'      => fc_cravo_ranking_bulk_scalar( $submitted_row, 'rank' ),
			'points'    => fc_cravo_ranking_bulk_scalar( $submitted_row, 'points' ),
			'games'     => fc_cravo_ranking_bulk_scalar( $submitted_row, 'games' ),
			'goal_diff' => fc_cravo_ranking_bulk_scalar( $submitted_row, 'goal_diff' ),
			'delete'    => isset( $submitted_row['delete'] ) && is_scalar( $submitted_row['delete'] ) && '1' === (string) $submitted_row['delete'],
			'status'    => sanitize_key( fc_cravo_ranking_bulk_scalar( $submitted_row, 'status' ) ),
		);
		$display_index = count( $display_rows );
		$display_rows[] = $row;

		$has_values = '' !== $row['team'] || '' !== $row['rank'] || '' !== $row['points'] || '' !== $row['games'] || '' !== $row['goal_diff'];
		if ( ! $row['id'] && ! $has_values ) {
			continue;
		}
		if ( $row['delete'] && ! $row['id'] ) {
			continue;
		}

		if ( $row['id'] ) {
			if ( isset( $seen_ids[ $row['id'] ] ) ) {
				$errors[] = sprintf( '%d行目の順位表が重複しています。画面を再読み込みして再度お試しください。', $row_number );
				continue;
			}
			$seen_ids[ $row['id'] ] = true;
			$existing_post          = get_post( $row['id'] );
			if ( ! $existing_post || 'ranking' !== $existing_post->post_type || ! current_user_can( 'edit_post', $row['id'] ) ) {
				$errors[] = sprintf( '%d行目の順位表を編集する権限がありません。', $row_number );
				continue;
			}
		}

		if ( $row['delete'] ) {
			$valid_rows[] = array_merge( $row, array( 'display_index' => $display_index, 'row_number' => $row_number ) );
			continue;
		}

		if ( '' === $row['team'] ) {
			$errors[] = sprintf( '%d行目：チーム名を入力するか、登録済みの行は削除にチェックしてください。', $row_number );
			continue;
		}

		$numeric_values = array(
			'rank'      => array( 'label' => '順位', 'minimum' => 1, 'pattern' => '/^\d+$/D' ),
			'points'    => array( 'label' => '勝点', 'minimum' => 0, 'pattern' => '/^\d+$/D' ),
			'games'     => array( 'label' => '試合数', 'minimum' => 0, 'pattern' => '/^\d+$/D' ),
			'goal_diff' => array( 'label' => '得失点差', 'minimum' => null, 'pattern' => '/^-?\d+$/D' ),
		);
		$numeric_row = array();
		foreach ( $numeric_values as $field => $rule ) {
			$value = $row[ $field ];
			$is_negative = 0 === strpos( $value, '-' );
			$digits      = ltrim( $is_negative ? substr( $value, 1 ) : $value, '0' );
			$normalized  = ( $is_negative && '' !== $digits ? '-' : '' ) . ( '' === $digits ? '0' : $digits );
			$integer     = preg_match( $rule['pattern'], $value ) ? filter_var( $normalized, FILTER_VALIDATE_INT ) : false;
			if ( false === $integer ) {
				$errors[] = sprintf( '%d行目：「%s」は整数で入力してください。', $row_number, $rule['label'] );
				continue;
			}

			$value = (int) $integer;
			if ( null !== $rule['minimum'] && $value < $rule['minimum'] ) {
				$errors[] = sprintf( '%d行目：「%s」は%d以上で入力してください。', $row_number, $rule['label'], $rule['minimum'] );
				continue;
			}
			$numeric_row[ $field ] = $value;
		}
		if ( 4 !== count( $numeric_row ) ) {
			continue;
		}

		$normalized_name = strtolower( $row['team'] );
		if ( isset( $seen_names[ $normalized_name ] ) ) {
			$errors[] = sprintf( '%d行目：「%s」は入力済みです。チーム名が重複しないよう確認してください。', $row_number, $row['team'] );
			continue;
		}
		$seen_names[ $normalized_name ] = true;
		$valid_rows[]                   = array_merge(
			$row,
			$numeric_row,
			array(
				'display_index' => $display_index,
				'row_number'    => $row_number,
			)
		);
	}

	if ( empty( $valid_rows ) && empty( $errors ) ) {
		$errors[] = 'チーム情報を1行以上入力してください。';
	}

	return array(
		'errors'       => $errors,
		'display_rows' => $display_rows,
		'valid_rows'   => $valid_rows,
	);
}

function fc_cravo_save_ranking_bulk_rows( $rows ) {
	$counts = array(
		'created' => 0,
		'updated' => 0,
		'trashed' => 0,
	);
	$errors   = array();
	$outcomes = array();

	foreach ( $rows as $row ) {
		if ( $row['delete'] ) {
			$result = wp_trash_post( $row['id'] );
			if ( ! $result ) {
				$errors[] = sprintf( '%d行目をゴミ箱へ移動できませんでした。', $row['row_number'] );
				error_log( sprintf( 'Unable to trash ranking post %d from bulk editor.', $row['id'] ) );
				continue;
			}
			++$counts['trashed'];
			$outcomes[ $row['display_index'] ] = array( 'trashed' => true );
			continue;
		}

		$post_data = array(
			'post_title' => $row['team'],
		);
		if ( $row['id'] ) {
			$post_data['ID'] = $row['id'];
			$post_id         = wp_update_post( $post_data, true );
		} else {
			$post_data['post_type']   = 'ranking';
			$post_data['post_status'] = current_user_can( 'publish_posts' ) ? 'publish' : 'draft';
			$post_id                  = wp_insert_post( $post_data, true );
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			$error_message = is_wp_error( $post_id ) ? $post_id->get_error_message() : 'Unknown error';
			$errors[]      = sprintf( '%d行目を保存できませんでした。', $row['row_number'] );
			error_log( sprintf( 'Unable to save ranking row %d: %s', $row['row_number'], $error_message ) );
			continue;
		}

		update_post_meta( $post_id, '_fc_cravo_rank', $row['rank'] );
		update_post_meta( $post_id, '_fc_cravo_points', $row['points'] );
		update_post_meta( $post_id, '_fc_cravo_games', $row['games'] );
		update_post_meta( $post_id, '_fc_cravo_goal_diff', $row['goal_diff'] );
		$outcomes[ $row['display_index'] ] = array(
			'id'     => $post_id,
			'status' => get_post_status( $post_id ),
		);

		if ( $row['id'] ) {
			++$counts['updated'];
		} else {
			++$counts['created'];
		}
	}

	return array(
		'counts'   => $counts,
		'errors'   => $errors,
		'outcomes' => $outcomes,
	);
}

function fc_cravo_redirect_ranking_bulk_with_errors( $state ) {
	$token = strtolower( wp_generate_password( 20, false, false ) );
	set_transient(
		'fc_cravo_ranking_bulk_notice_' . get_current_user_id() . '_' . $token,
		$state,
		5 * MINUTE_IN_SECONDS
	);
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'   => 'fc-cravo-ranking-bulk',
				'notice' => $token,
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}

function fc_cravo_handle_ranking_bulk_submission() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'この操作を行う権限がありません。', 'fc-osaka-cravo' ) );
	}
	$nonce = isset( $_POST['fc_cravo_ranking_bulk_nonce'] ) && is_string( $_POST['fc_cravo_ranking_bulk_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['fc_cravo_ranking_bulk_nonce'] ) )
		: '';
	if ( ! wp_verify_nonce( $nonce, 'fc_cravo_save_ranking_bulk' ) ) {
		wp_die( esc_html__( 'セキュリティ確認に失敗しました。ページを再読み込みして、もう一度お試しください。', 'fc-osaka-cravo' ) );
	}

	$submitted_rows = isset( $_POST['ranking_rows'] ) && is_array( $_POST['ranking_rows'] ) ? wp_unslash( $_POST['ranking_rows'] ) : array();
	$validation     = fc_cravo_validate_ranking_bulk_rows( $submitted_rows );
	if ( $validation['errors'] ) {
		fc_cravo_redirect_ranking_bulk_with_errors(
			array(
				'errors'           => $validation['errors'],
				'display_rows'     => $validation['display_rows'],
				'validation_failed' => true,
				'save_failed'      => false,
			)
		);
	}

	$save_result  = fc_cravo_save_ranking_bulk_rows( $validation['valid_rows'] );
	$display_rows = $validation['display_rows'];
	foreach ( $save_result['outcomes'] as $display_index => $outcome ) {
		if ( ! isset( $display_rows[ $display_index ] ) ) {
			continue;
		}
		if ( ! empty( $outcome['trashed'] ) ) {
			$display_rows[ $display_index ] = array(
				'id'        => 0,
				'team'      => '',
				'rank'      => '',
				'points'    => '',
				'games'     => '',
				'goal_diff' => '',
				'delete'    => false,
				'status'    => '',
			);
			continue;
		}
		$display_rows[ $display_index ]['id']     = $outcome['id'];
		$display_rows[ $display_index ]['status'] = $outcome['status'];
	}

	if ( $save_result['errors'] ) {
		fc_cravo_redirect_ranking_bulk_with_errors(
			array(
				'errors'        => $save_result['errors'],
				'display_rows'  => $display_rows,
				'counts'        => $save_result['counts'],
				'validation_failed' => false,
				'save_failed'   => true,
			)
		);
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'fc-cravo-ranking-bulk',
				'saved'   => 1,
				'created' => $save_result['counts']['created'],
				'updated' => $save_result['counts']['updated'],
				'trashed' => $save_result['counts']['trashed'],
			),
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_post_fc_cravo_save_ranking_bulk', 'fc_cravo_handle_ranking_bulk_submission' );

function fc_cravo_render_ranking_bulk_row( $index, $row = array(), $is_blank = false ) {
	$row = wp_parse_args(
		$row,
		array(
			'id'        => 0,
			'team'      => '',
			'rank'      => '',
			'points'    => '',
			'games'     => '',
			'goal_diff' => '',
			'delete'    => false,
			'status'    => '',
		)
	);
	$row_id = absint( $row['id'] );
	$status_object = $row['status'] ? get_post_status_object( $row['status'] ) : false;
	$status_label  = 'publish' === $row['status'] ? '公開中' : ( $status_object ? $status_object->label : '下書き' );
	?>
	<tr class="<?php echo $is_blank ? 'fc-ranking-bulk-row--blank' : ''; ?>" data-ranking-row>
		<td class="fc-ranking-bulk__rank">
			<label class="screen-reader-text" for="ranking-row-<?php echo esc_attr( $index ); ?>-rank">順位</label>
			<input id="ranking-row-<?php echo esc_attr( $index ); ?>-rank" type="number" min="1" step="1" inputmode="numeric" name="ranking_rows[<?php echo esc_attr( $index ); ?>][rank]" value="<?php echo esc_attr( $row['rank'] ); ?>" data-ranking-stat>
		</td>
		<td class="fc-ranking-bulk__team">
			<label class="screen-reader-text" for="ranking-row-<?php echo esc_attr( $index ); ?>-team">チーム名</label>
			<input id="ranking-row-<?php echo esc_attr( $index ); ?>-team" type="text" name="ranking_rows[<?php echo esc_attr( $index ); ?>][team]" value="<?php echo esc_attr( $row['team'] ); ?>" placeholder="チーム名" data-ranking-team data-ranking-existing="<?php echo $row_id ? '1' : '0'; ?>"<?php echo $row_id ? ' required' : ''; ?>>
		</td>
		<td>
			<label class="screen-reader-text" for="ranking-row-<?php echo esc_attr( $index ); ?>-points">勝点</label>
			<input id="ranking-row-<?php echo esc_attr( $index ); ?>-points" type="number" min="0" step="1" inputmode="numeric" name="ranking_rows[<?php echo esc_attr( $index ); ?>][points]" value="<?php echo esc_attr( $row['points'] ); ?>" data-ranking-stat>
		</td>
		<td>
			<label class="screen-reader-text" for="ranking-row-<?php echo esc_attr( $index ); ?>-games">試合数</label>
			<input id="ranking-row-<?php echo esc_attr( $index ); ?>-games" type="number" min="0" step="1" inputmode="numeric" name="ranking_rows[<?php echo esc_attr( $index ); ?>][games]" value="<?php echo esc_attr( $row['games'] ); ?>" data-ranking-stat>
		</td>
		<td>
			<label class="screen-reader-text" for="ranking-row-<?php echo esc_attr( $index ); ?>-goal-diff">得失点差</label>
			<input id="ranking-row-<?php echo esc_attr( $index ); ?>-goal-diff" type="number" step="1" inputmode="numeric" name="ranking_rows[<?php echo esc_attr( $index ); ?>][goal_diff]" value="<?php echo esc_attr( $row['goal_diff'] ); ?>" data-ranking-stat>
		</td>
		<td class="fc-ranking-bulk__action">
			<?php if ( $row_id ) : ?>
				<input type="hidden" name="ranking_rows[<?php echo esc_attr( $index ); ?>][id]" value="<?php echo esc_attr( $row_id ); ?>">
				<input type="hidden" name="ranking_rows[<?php echo esc_attr( $index ); ?>][status]" value="<?php echo esc_attr( $row['status'] ); ?>">
				<span class="fc-ranking-bulk__status"><?php echo esc_html( $status_label ); ?></span>
				<label class="fc-ranking-bulk__delete"><input class="fc-cravo-ranking-delete" type="checkbox" name="ranking_rows[<?php echo esc_attr( $index ); ?>][delete]" value="1"<?php checked( ! empty( $row['delete'] ) ); ?>> ゴミ箱へ</label>
			<?php else : ?>
				<input type="hidden" name="ranking_rows[<?php echo esc_attr( $index ); ?>][id]" value="">
				<span class="fc-ranking-bulk__status"><?php echo current_user_can( 'publish_posts' ) ? '新規・公開' : '新規・下書き'; ?></span>
				<button type="button" class="button-link-delete fc-ranking-bulk__remove">空行を削除</button>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

function fc_cravo_render_ranking_bulk_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'この管理画面を表示する権限がありません。', 'fc-osaka-cravo' ) );
	}

	$errors       = array();
	$display_rows = array();
	$counts       = array();
	$validation_failed = false;
	$save_failed       = false;
	if ( isset( $_GET['saved'] ) && is_scalar( $_GET['saved'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['saved'] ) ) ) {
		$counts = array(
			'created' => isset( $_GET['created'] ) && is_scalar( $_GET['created'] ) ? absint( $_GET['created'] ) : 0,
			'updated' => isset( $_GET['updated'] ) && is_scalar( $_GET['updated'] ) ? absint( $_GET['updated'] ) : 0,
			'trashed' => isset( $_GET['trashed'] ) && is_scalar( $_GET['trashed'] ) ? absint( $_GET['trashed'] ) : 0,
		);
	}
	if ( isset( $_GET['notice'] ) && is_scalar( $_GET['notice'] ) ) {
		$notice_token = sanitize_key( wp_unslash( $_GET['notice'] ) );
		$notice_key   = 'fc_cravo_ranking_bulk_notice_' . get_current_user_id() . '_' . $notice_token;
		$notice_state = get_transient( $notice_key );
		if ( is_array( $notice_state ) ) {
			delete_transient( $notice_key );
			$errors           = isset( $notice_state['errors'] ) ? $notice_state['errors'] : array();
			$display_rows     = isset( $notice_state['display_rows'] ) ? $notice_state['display_rows'] : array();
			$counts           = isset( $notice_state['counts'] ) ? $notice_state['counts'] : array();
			$validation_failed = ! empty( $notice_state['validation_failed'] );
			$save_failed       = ! empty( $notice_state['save_failed'] );
		}
	}

	if ( empty( $display_rows ) ) {
		$ranking_posts = get_posts(
			array(
				'post_type'      => 'ranking',
				'post_status'    => array( 'publish', 'future', 'draft', 'pending', 'private' ),
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'ASC',
			)
		);
		foreach ( $ranking_posts as $ranking_post ) {
			$display_rows[] = array(
				'id'        => $ranking_post->ID,
				'team'      => get_the_title( $ranking_post ),
				'rank'      => get_post_meta( $ranking_post->ID, '_fc_cravo_rank', true ),
				'points'    => get_post_meta( $ranking_post->ID, '_fc_cravo_points', true ),
				'games'     => get_post_meta( $ranking_post->ID, '_fc_cravo_games', true ),
				'goal_diff' => get_post_meta( $ranking_post->ID, '_fc_cravo_goal_diff', true ),
				'delete'    => false,
				'status'    => $ranking_post->post_status,
			);
		}
		usort(
			$display_rows,
			static function ( $a, $b ) {
				$rank_compare = (int) $a['rank'] <=> (int) $b['rank'];
				return 0 !== $rank_compare ? $rank_compare : strcasecmp( $a['team'], $b['team'] );
			}
		);
	}

	$registered_count = count(
		array_filter(
			$display_rows,
			static function ( $row ) {
				return ! empty( $row['id'] );
			}
		)
	);
	$blank_rows = max( 3, 12 - count( $display_rows ) );
	?>
	<div class="wrap fc-cravo-ranking-bulk">
		<h1>順位表を一括入力</h1>
		<p class="fc-cravo-ranking-bulk__intro">チーム名と成績を1つの表でまとめて登録・更新できます。順位、勝点、試合数、得失点差を入力してください。得失点差にはマイナス値も入力できます。</p>
		<p class="fc-cravo-ranking-bulk__help">登録済みチームの公開状態は維持されます。新しい行は公開権限がある場合は公開、ない場合は下書きで登録されます。登録済みの行を外す場合は「ゴミ箱へ」にチェックしてください。</p>

		<?php if ( ! empty( $counts ) ) : ?>
			<div class="notice <?php echo $save_failed ? 'notice-warning' : 'notice-success'; ?> is-dismissible"><p>
				<?php echo $save_failed ? '処理結果：' : '順位表を保存しました。'; ?>新規 <?php echo esc_html( $counts['created'] ); ?>件・更新 <?php echo esc_html( $counts['updated'] ); ?>件・ゴミ箱へ移動 <?php echo esc_html( $counts['trashed'] ); ?>件。
			</p></div>
		<?php endif; ?>
		<?php if ( $errors ) : ?>
			<div class="notice notice-error"><p><?php echo $validation_failed ? '入力内容を確認してください。今回の入力内容は保存されていません。' : '一部の保存に失敗しました。処理済みの行は画面に反映しています。'; ?></p><ul>
				<?php foreach ( $errors as $error ) : ?>
					<li><?php echo esc_html( $error ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="fc-cravo-ranking-bulk-form">
			<?php wp_nonce_field( 'fc_cravo_save_ranking_bulk', 'fc_cravo_ranking_bulk_nonce' ); ?>
			<input type="hidden" name="action" value="fc_cravo_save_ranking_bulk">
			<div class="fc-cravo-ranking-bulk__toolbar">
				<p><?php echo esc_html( $registered_count ); ?>チーム登録済み</p>
				<button type="button" class="button" id="fc-cravo-ranking-add-row">＋ 行を追加</button>
			</div>
			<p class="fc-cravo-ranking-bulk__scroll-hint">画面幅が狭い場合は、表を左右にスクロールして残りの項目を入力できます。</p>
			<div class="fc-cravo-ranking-bulk__table-wrap">
				<table class="widefat striped fc-cravo-ranking-bulk__table">
					<thead>
						<tr>
							<th scope="col">順位</th>
							<th scope="col">チーム名</th>
							<th scope="col">勝点</th>
							<th scope="col">試合数</th>
							<th scope="col">得失点差</th>
							<th scope="col">状態・操作</th>
						</tr>
					</thead>
					<tbody id="fc-cravo-ranking-rows">
						<?php foreach ( $display_rows as $index => $row ) : ?>
							<?php fc_cravo_render_ranking_bulk_row( $index, $row ); ?>
						<?php endforeach; ?>
						<?php for ( $index = count( $display_rows ); $index < count( $display_rows ) + $blank_rows; ++$index ) : ?>
							<?php fc_cravo_render_ranking_bulk_row( $index, array(), true ); ?>
						<?php endfor; ?>
					</tbody>
				</table>
			</div>
			<template id="fc-cravo-ranking-row-template">
				<?php fc_cravo_render_ranking_bulk_row( '__INDEX__', array(), true ); ?>
			</template>
			<p class="submit"><button type="submit" class="button button-primary button-hero" name="fc_cravo_ranking_bulk_submit" value="1">順位表をまとめて保存</button></p>
		</form>
	</div>
	<style>
		.fc-cravo-ranking-bulk { max-width: 1440px; }
		.fc-cravo-ranking-bulk__intro { max-width: 900px; font-size: 15px; }
		.fc-cravo-ranking-bulk__help { padding: 12px 16px; border-left: 4px solid #6DC9F2; background: #EAF8FD; }
		.fc-cravo-ranking-bulk__toolbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 22px 0 10px; }
		.fc-cravo-ranking-bulk__toolbar p { margin: 0; color: #50575e; font-weight: 600; }
		.fc-cravo-ranking-bulk__scroll-hint { margin: 4px 0 8px; color: #646970; font-size: 12px; }
		.fc-cravo-ranking-bulk__table-wrap { overflow-x: auto; border: 1px solid #c3c4c7; background: #fff; }
		.fc-cravo-ranking-bulk__table { min-width: 940px; border: 0; border-collapse: collapse; }
		.fc-cravo-ranking-bulk__table th { padding: 12px 10px; background: #f6f7f7; }
		.fc-cravo-ranking-bulk__table td { padding: 9px 10px; vertical-align: middle; }
		.fc-cravo-ranking-bulk__table th:first-child,
		.fc-cravo-ranking-bulk__table td:first-child { width: 82px; text-align: center; }
		.fc-cravo-ranking-bulk__table th:nth-child(2) { min-width: 260px; }
		.fc-cravo-ranking-bulk__table th:nth-child(n+3):nth-child(-n+5) { width: 130px; }
		.fc-cravo-ranking-bulk__table input[type="number"],
		.fc-cravo-ranking-bulk__table input[type="text"] { width: 100%; min-height: 38px; }
		.fc-cravo-ranking-bulk__table input[type="number"] { text-align: right; }
		.fc-cravo-ranking-bulk__team input { text-align: left !important; }
		.fc-cravo-ranking-bulk__action { min-width: 140px; }
		.fc-cravo-ranking-bulk__status { display: block; margin-bottom: 5px; color: #50575e; font-size: 12px; }
		.fc-cravo-ranking-bulk__delete { display: inline-flex; align-items: center; gap: 5px; color: #b32d2e; font-size: 12px; }
		.fc-cravo-ranking-bulk__delete input { margin: 0; }
		.fc-cravo-ranking-bulk__remove { font-size: 12px; }
		.fc-cravo-ranking-bulk__table tr.is-marked-for-delete { opacity: .48; }
		.fc-cravo-ranking-bulk__table tr.is-marked-for-delete input:not([type="checkbox"]) { text-decoration: line-through; }
		#fc-cravo-ranking-bulk-form .submit { margin-top: 20px; }
		@media screen and (max-width: 782px) {
			.fc-cravo-ranking-bulk__toolbar { align-items: flex-start; }
			.fc-cravo-ranking-bulk__help { line-height: 1.7; }
		}
	</style>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var form = document.getElementById('fc-cravo-ranking-bulk-form');
			var rows = document.getElementById('fc-cravo-ranking-rows');
			var template = document.getElementById('fc-cravo-ranking-row-template');
			var addButton = document.getElementById('fc-cravo-ranking-add-row');
			var nextIndex = rows ? rows.querySelectorAll('[data-ranking-row]').length : 0;

			if (!form || !rows || !template || !addButton) {
				return;
			}

			var updateRowRequirements = function (row) {
				var team = row.querySelector('[data-ranking-team]');
				var hasTeam = team && team.value.trim() !== '';
				var deleteCheckbox = row.querySelector('.fc-cravo-ranking-delete');
				var isMarkedForDelete = deleteCheckbox && deleteCheckbox.checked;
				if (team) {
					team.required = '1' === team.dataset.rankingExisting && !isMarkedForDelete;
				}
				row.querySelectorAll('[data-ranking-stat]').forEach(function (input) {
					input.required = Boolean(hasTeam && !isMarkedForDelete);
				});
			};

			rows.addEventListener('input', function (event) {
				if (event.target.matches('[data-ranking-team]')) {
					updateRowRequirements(event.target.closest('[data-ranking-row]'));
				}
			});
			rows.addEventListener('change', function (event) {
				if (event.target.matches('.fc-cravo-ranking-delete')) {
					event.target.closest('[data-ranking-row]').classList.toggle('is-marked-for-delete', event.target.checked);
					updateRowRequirements(event.target.closest('[data-ranking-row]'));
				}
			});
			rows.addEventListener('click', function (event) {
				var removeButton = event.target.closest('.fc-cravo-ranking-bulk__remove');
				if (removeButton) {
					removeButton.closest('[data-ranking-row]').remove();
				}
			});

			addButton.addEventListener('click', function () {
				var fragment = template.content.cloneNode(true);
				fragment.querySelectorAll('[id], [for], [name]').forEach(function (element) {
					['id', 'for', 'name'].forEach(function (attribute) {
						var value = element.getAttribute(attribute);
						if (value) {
							element.setAttribute(attribute, value.replace(/__INDEX__/g, String(nextIndex)));
						}
					});
				});
				var row = fragment.querySelector('[data-ranking-row]');
				rows.appendChild(fragment);
				nextIndex += 1;
				var teamInput = row.querySelector('[data-ranking-team]');
				if (teamInput) {
					teamInput.focus();
				}
			});

			form.addEventListener('submit', function (event) {
				var hasDeletion = rows.querySelector('.fc-cravo-ranking-delete:checked');
				if (hasDeletion && !window.confirm('チェックしたチームをゴミ箱へ移動します。よろしいですか？')) {
					event.preventDefault();
				}
			});

			rows.querySelectorAll('[data-ranking-row]').forEach(function (row) {
				updateRowRequirements(row);
				var deleteCheckbox = row.querySelector('.fc-cravo-ranking-bulk__delete');
				if (deleteCheckbox && deleteCheckbox.checked) {
					row.classList.add('is-marked-for-delete');
				}
			});
		});
	</script>
	<?php
}
