<?php
/**
 * Secure WordPress-native form handling.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_register_submission_type() {
	register_post_type(
		'fc_submission',
		array(
			'labels' => array(
				'name' => __( 'フォーム受付', 'fc-osaka-cravo' ),
				'singular_name' => __( '受付内容', 'fc-osaka-cravo' ),
				'menu_name' => __( 'フォーム受付', 'fc-osaka-cravo' ),
			),
			'public' => false,
			'show_ui' => true,
			'show_in_menu' => 'fc-cravo-dashboard',
			'show_in_rest' => false,
			'capability_type' => 'post',
			'map_meta_cap' => true,
			'supports' => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'fc_cravo_register_submission_type' );

function fc_cravo_submission_fields( $post ) {
	$fields = get_post_meta( $post->ID, '_fc_cravo_submission_fields', true );
	if ( ! is_array( $fields ) ) {
		return;
	}
	echo '<table class="form-table">';
	foreach ( $fields as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( (string) $value ) ) . '</td></tr>';
	}
	echo '</table>';
}

function fc_cravo_add_submission_meta_box() {
	add_meta_box( 'fc-cravo-submission-fields', __( '受付内容', 'fc-osaka-cravo' ), 'fc_cravo_submission_fields', 'fc_submission', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_cravo_add_submission_meta_box' );

function fc_cravo_form_field( $name, $label, $type = 'text', $required = true, $attributes = array() ) {
	$value = isset( $_POST[ $name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $name ] ) ) : '';
	$requirement = $required
		? '<span class="field-requirement field-requirement-required">必須</span>'
		: '<span class="field-requirement">任意</span>';
	$extra_attributes = '';
	foreach ( $attributes as $attribute => $attribute_value ) {
		$extra_attributes .= ' ' . sanitize_key( $attribute ) . '="' . esc_attr( $attribute_value ) . '"';
	}
	printf(
		'<p><label for="%1$s">%2$s%6$s</label><input id="%1$s" name="%1$s" type="%3$s" value="%4$s" %5$s%7$s></p>',
		esc_attr( $name ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $value ),
		$required ? 'required' : '',
		$requirement,
		$extra_attributes // Attribute names are sanitized and values escaped above.
	);
}

function fc_cravo_textarea_field( $name, $label, $required = true ) {
	$value = isset( $_POST[ $name ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $name ] ) ) : '';
	$requirement = $required
		? '<span class="field-requirement field-requirement-required">必須</span>'
		: '<span class="field-requirement">任意</span>';
	printf(
		'<p><label for="%1$s">%2$s%5$s</label><textarea id="%1$s" name="%1$s" rows="5" %3$s>%4$s</textarea></p>',
		esc_attr( $name ),
		esc_html( $label ),
		$required ? 'required' : '',
		esc_textarea( $value ),
		$requirement
	);
}

function fc_cravo_handle_submission() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		return;
	}
	if ( empty( $_POST['fc_cravo_form_action'] ) ) {
		return;
	}

	$action = sanitize_key( wp_unslash( $_POST['fc_cravo_form_action'] ) );
	$nonce_name = 'fc_cravo_' . $action . '_nonce';
	if ( empty( $_POST[ $nonce_name ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce_name ] ) ), 'fc_cravo_' . $action ) ) {
		wp_die( esc_html__( '不正なリクエストです。ページを再読み込みして送信してください。', 'fc-osaka-cravo' ), 403 );
	}

	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'fc_cravo_status', 'received', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}

	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'fc_cravo_form_' . md5( $ip );
	if ( get_transient( $rate_key ) ) {
		wp_die( esc_html__( '送信を一時的に制限しています。しばらくしてから再度お試しください。', 'fc-osaka-cravo' ), 429 );
	}
	set_transient( $rate_key, 1, 60 );

	$fields = array();
	foreach ( $_POST as $key => $value ) {
		if ( 0 === strpos( $key, 'fc_' ) ) {
			$fields[ $key ] = is_array( $value )
				? sanitize_text_field( wp_unslash( implode( ', ', $value ) ) )
				: sanitize_textarea_field( wp_unslash( $value ) );
		}
	}

	$email = isset( $fields['fc_email'] ) ? sanitize_email( $fields['fc_email'] ) : '';
	$name = isset( $fields['fc_name'] ) ? sanitize_text_field( $fields['fc_name'] ) : '';
	if ( $email && ! is_email( $email ) ) {
		wp_die( esc_html__( 'メールアドレスを確認してください。', 'fc-osaka-cravo' ), 400 );
	}
	if ( isset( $fields['fc_age'] ) && ( ! ctype_digit( $fields['fc_age'] ) || (int) $fields['fc_age'] < 1 || (int) $fields['fc_age'] > 99 ) ) {
		wp_die( esc_html__( '年齢は1〜99の整数で入力してください。', 'fc-osaka-cravo' ), 400 );
	}
	if ( empty( $fields ) ) {
		wp_die( esc_html__( '必要事項を入力してください。', 'fc-osaka-cravo' ), 400 );
	}

	$title = '入団応募';
	if ( 'partner' === $action ) {
		$title = 'スポンサー問い合わせ';
	} elseif ( 'contact' === $action ) {
		$title = '一般問い合わせ';
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'fc_submission',
			'post_status' => 'private',
			'post_title'  => $title . ' - ' . ( $name ?: $email ?: wp_date( 'Y-m-d H:i' ) ),
			'post_content'=> '',
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_die( esc_html__( '受付を保存できませんでした。', 'fc-osaka-cravo' ), 500 );
	}
	update_post_meta( $post_id, '_fc_cravo_submission_fields', $fields );
	update_post_meta( $post_id, '_fc_cravo_submission_type', $action );

	$admin_email = get_option( 'admin_email' );
	$subject = '[FC大阪CRAVO] ' . $title;
	$body = $title . "\n\n";
	foreach ( $fields as $key => $value ) {
		$body .= $key . ': ' . $value . "\n";
	}
	wp_mail( $admin_email, $subject, $body );
	if ( $email ) {
		wp_mail( $email, '[FC大阪CRAVO] お問い合わせを受け付けました', "この度はお問い合わせありがとうございます。\n内容を確認のうえ、担当者よりご連絡します。\n\n" . $title );
	}

	wp_safe_redirect( add_query_arg( 'fc_cravo_status', 'received', wp_get_referer() ?: home_url( '/' ) ) );
	exit;
}
add_action( 'template_redirect', 'fc_cravo_handle_submission' );

function fc_cravo_player_form_shortcode() {
	ob_start();
	if ( isset( $_GET['fc_cravo_status'] ) && 'received' === sanitize_key( wp_unslash( $_GET['fc_cravo_status'] ) ) ) {
		echo '<p class="fc-cravo-form-success" role="status">送信を受け付けました。担当者よりご連絡します。</p>';
	}
	?>
	<form class="fc-cravo-form" method="post" action="">
		<?php wp_nonce_field( 'fc_cravo_player', 'fc_cravo_player_nonce' ); ?>
		<input type="hidden" name="fc_cravo_form_action" value="player">
		<p class="honeypot" aria-hidden="true"><label>Website</label><input type="text" name="website" tabindex="-1" autocomplete="off"></p>
		<div class="form-grid">
			<?php fc_cravo_form_field( 'fc_name', '氏名' ); ?>
			<?php fc_cravo_form_field( 'fc_kana', 'フリガナ' ); ?>
			<?php fc_cravo_form_field( 'fc_age', '年齢', 'number', true, array( 'min' => 1, 'max' => 99, 'step' => 1, 'inputmode' => 'numeric', 'autocomplete' => 'off' ) ); ?>
			<?php fc_cravo_form_field( 'fc_email', 'メールアドレス', 'email' ); ?>
			<?php fc_cravo_form_field( 'fc_phone', '電話番号', 'tel' ); ?>
			<?php fc_cravo_form_field( 'fc_team', '所属チーム', 'text', false ); ?>
			<?php fc_cravo_form_field( 'fc_position', 'ポジション' ); ?>
			<?php fc_cravo_form_field( 'fc_experience', 'サッカー歴' ); ?>
		</div>
		<?php fc_cravo_textarea_field( 'fc_reason', '応募理由' ); ?>
		<?php fc_cravo_form_field( 'fc_practice_date', '練習参加希望日', 'date', false ); ?>
		<?php fc_cravo_textarea_field( 'fc_note', '備考', false ); ?>
		<p><label><input type="checkbox" name="fc_privacy" value="同意" required> 個人情報取り扱いに同意します<span class="field-requirement field-requirement-required">必須</span></label></p>
		<p><label><input type="checkbox" name="fc_guardian_required" value="未成年の場合保護者同意が必要"> 未成年の場合は保護者の同意が必要です</label></p>
		<button class="button button-primary" type="submit">応募する</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fc_cravo_player_form', 'fc_cravo_player_form_shortcode' );

function fc_cravo_partner_form_shortcode() {
	ob_start();
	if ( isset( $_GET['fc_cravo_status'] ) && 'received' === sanitize_key( wp_unslash( $_GET['fc_cravo_status'] ) ) ) {
		echo '<p class="fc-cravo-form-success" role="status">送信を受け付けました。担当者よりご連絡します。</p>';
	}
	?>
	<form class="fc-cravo-form" method="post" action="">
		<?php wp_nonce_field( 'fc_cravo_partner', 'fc_cravo_partner_nonce' ); ?>
		<input type="hidden" name="fc_cravo_form_action" value="partner">
		<p class="honeypot" aria-hidden="true"><label>Website</label><input type="text" name="website" tabindex="-1" autocomplete="off"></p>
		<div class="form-grid">
			<?php fc_cravo_form_field( 'fc_company', '企業名' ); ?>
			<?php fc_cravo_form_field( 'fc_name', '担当者名' ); ?>
			<?php fc_cravo_form_field( 'fc_email', 'メールアドレス', 'email' ); ?>
			<?php fc_cravo_form_field( 'fc_phone', '電話番号', 'tel', false ); ?>
			<?php fc_cravo_form_field( 'fc_plan', '協賛希望プラン', 'text', false ); ?>
			<?php fc_cravo_form_field( 'fc_budget', '予算', 'text', false ); ?>
		</div>
		<?php fc_cravo_textarea_field( 'fc_message', '問い合わせ内容' ); ?>
		<p><label><input type="checkbox" name="fc_privacy" value="同意" required> 個人情報取り扱いに同意します<span class="field-requirement field-requirement-required">必須</span></label></p>
		<button class="button button-primary" type="submit">問い合わせる</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fc_cravo_partner_form', 'fc_cravo_partner_form_shortcode' );

function fc_cravo_contact_form_shortcode() {
	ob_start();
	if ( isset( $_GET['fc_cravo_status'] ) && 'received' === sanitize_key( wp_unslash( $_GET['fc_cravo_status'] ) ) ) {
		echo '<p class="fc-cravo-form-success" role="status">送信を受け付けました。担当者よりご連絡します。</p>';
	}
	?>
	<form class="fc-cravo-form" method="post" action="">
		<?php wp_nonce_field( 'fc_cravo_contact', 'fc_cravo_contact_nonce' ); ?>
		<input type="hidden" name="fc_cravo_form_action" value="contact">
		<p class="honeypot" aria-hidden="true"><label>Website</label><input type="text" name="website" tabindex="-1" autocomplete="off"></p>
		<div class="form-grid">
			<?php fc_cravo_form_field( 'fc_name', '氏名' ); ?>
			<?php fc_cravo_form_field( 'fc_email', 'メールアドレス', 'email' ); ?>
			<?php fc_cravo_form_field( 'fc_category', '問い合わせカテゴリー' ); ?>
		</div>
		<?php fc_cravo_textarea_field( 'fc_message', '問い合わせ内容' ); ?>
		<p><label><input type="checkbox" name="fc_privacy" value="同意" required> 個人情報取り扱いに同意します<span class="field-requirement field-requirement-required">必須</span></label></p>
		<button class="button button-primary" type="submit">送信する</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fc_cravo_contact_form', 'fc_cravo_contact_form_shortcode' );
