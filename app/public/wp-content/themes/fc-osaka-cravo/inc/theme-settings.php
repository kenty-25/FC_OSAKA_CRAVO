<?php
/**
 * Theme settings.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_add_theme_settings_page() {
	add_theme_page(
		__( 'CRAVO設定', 'fc-osaka-cravo' ),
		__( 'CRAVO設定', 'fc-osaka-cravo' ),
		'manage_options',
		'fc-cravo-settings',
		'fc_cravo_render_theme_settings'
	);
}
add_action( 'admin_menu', 'fc_cravo_add_theme_settings_page' );

function fc_cravo_add_management_dashboard() {
	add_menu_page(
		__( 'FC大阪CRAVO', 'fc-osaka-cravo' ),
		__( 'FC大阪CRAVO', 'fc-osaka-cravo' ),
		'edit_posts',
		'fc-cravo-dashboard',
		'fc_cravo_render_management_dashboard',
		'dashicons-awards',
		3
	);
}
add_action( 'admin_menu', 'fc_cravo_add_management_dashboard' );

function fc_cravo_sanitize_instagram_access_token( $value ) {
	return fc_cravo_sanitize_instagram_token_option( $value, 'fc_cravo_instagram_access_token', 'fc_cravo_instagram_token_refreshed_at' );
}

function fc_cravo_sanitize_school_instagram_access_token( $value ) {
	return fc_cravo_sanitize_instagram_token_option( $value, 'fc_cravo_instagram_school_access_token', 'fc_cravo_instagram_school_token_refreshed_at' );
}

function fc_cravo_sanitize_instagram_token_option( $value, $token_option, $refreshed_option ) {
	$value = sanitize_text_field( trim( (string) $value ) );
	if ( '' === $value ) {
		return (string) get_option( $token_option, '' );
	}

	update_option( $refreshed_option, time(), false );
	return $value;
}

function fc_cravo_render_management_dashboard() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'この管理画面を表示する権限がありません。', 'fc-osaka-cravo' ) );
	}
	$types = array(
		'news'    => 'ニュース',
		'match'   => '試合',
		'player'  => '選手',
		'staff'   => 'スタッフ',
		'sponsor' => 'スポンサー',
		'event'   => 'イベント',
		'gallery' => 'ギャラリー',
		'school'  => 'スクール',
		'lesson'  => 'レッスン',
		'ranking' => '順位表',
	);
	?>
	<div class="wrap">
		<h1>FC大阪CRAVO 管理ダッシュボード</h1>
		<p>公式サイトに表示する主要コンテンツを登録・更新できます。</p>
		<div style="display:grid;grid-template-columns:repeat(5,minmax(130px,1fr));gap:12px;margin:20px 0;">
			<?php foreach ( $types as $post_type => $label ) : ?>
				<?php $count = wp_count_posts( $post_type ); $published = isset( $count->publish ) ? (int) $count->publish : 0; ?>
				<div style="padding:16px;border:1px solid #dcdcde;background:#fff;">
					<strong style="display:block;font-size:13px;"><?php echo esc_html( $label ); ?></strong>
					<span style="display:block;font-size:28px;font-weight:800;"><?php echo esc_html( $published ); ?></span>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $post_type ) ); ?>">一覧を見る</a>
					<span aria-hidden="true"> / </span>
					<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . $post_type ) ); ?>">新規登録</a>
				</div>
			<?php endforeach; ?>
		</div>
		<h2>主要設定</h2>
		<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=fc-cravo-settings' ) ); ?>">テーマ設定を開く</a> <a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">メニューを編集する</a></p>
	</div>
	<?php
}

function fc_cravo_sponsorship_sections() {
	return array(
		'concept' => array(
			'label' => 'コンセプト',
			'samples' => array(
				array( '地域とともに、挑戦を未来へ。', '選手の挑戦と、子どもたちがサッカーに親しむ機会を、地域の皆さまとともに育みます。' ),
			),
		),
		'values' => array(
			'label' => 'チームバリュー',
			'samples' => array(
				array( '挑戦を支える', '選手が目標に向かって取り組める環境を、ともにつくります。' ),
				array( '地域とつながる', 'クラブの活動を通じて、地域の皆さまとのつながりを大切にします。' ),
				array( '未来を育む', '女子サッカーに親しむ次世代へ、挑戦する楽しさを届けます。' ),
			),
		),
		'benefits' => array(
			'label' => 'パートナーシップの価値',
			'samples' => array(
				array( 'クラブとともに発信', '企業・団体の皆さまの想いを伝える方法を一緒に考えます。' ),
				array( '地域との接点', '地域との交流につながる取り組みについてご相談いただけます。' ),
				array( '次世代への応援', '女子サッカーに親しむ子どもたちの未来をともに支えます。' ),
			),
		),
		'activation' => array(
			'label' => '企業課題に応じた活用',
			'samples' => array(
				array( '企業の想いを伝える', '地域やスポーツへの想いを伝える取り組みを検討します。' ),
				array( '地域との交流を深める', '地域との関係づくりに向けた活動の可能性を一緒に考えます。' ),
			),
		),
		'plans' => array(
			'label' => 'パートナーシッププラン',
			'samples' => array(
				array( 'プラン例 A', '支援内容・費用は検討中です。' ),
				array( 'プラン例 B', '支援内容・費用は検討中です。' ),
			),
		),
		'scenes' => array(
			'label' => 'パートナー活用シーン',
			'samples' => array(
				array( 'クラブの活動を応援', '選手の挑戦を支える取り組みを検討します。' ),
				array( '地域活動との連携', '地域の皆さまとの交流に向けた活動を検討します。' ),
			),
		),
		'flow' => array(
			'label' => 'お問い合わせ後の流れ',
			'samples' => array(
				array( 'お問い合わせ', 'フォームからご希望やご質問をお聞かせください。' ),
				array( 'ヒアリング', '目的やご予算、ご希望を伺います。' ),
				array( 'ご提案', 'ご相談内容に合わせて支援の形をご案内します。' ),
				array( 'パートナー開始', '合意した内容でクラブと一緒に活動をスタートします。' ),
			),
		),
		'faq' => array(
			'label' => 'よくある質問',
			'samples' => array(
				array( '具体的な内容が決まっていなくても相談できますか？', 'はい。ご希望やご質問をお気軽にお知らせください。' ),
				array( '協賛の内容や費用はどのように決まりますか？', 'ご希望を伺い、支援の内容についてご相談します。' ),
			),
		),
	);
}

function fc_cravo_sponsorship_entries( $key, $section ) {
	$value = trim( (string) get_option( 'fc_cravo_sponsorship_' . $key, '' ) );
	if ( '' === $value ) {
		return array( 'items' => $section['samples'], 'sample' => true );
	}

	$items = array();
	foreach ( preg_split( '/\R/u', $value ) as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '｜', $line, 2 ) );
		if ( 2 !== count( $parts ) || '' === $parts[0] || '' === $parts[1] ) {
			error_log( 'Invalid sponsorship section data: ' . $key );
			return array( 'items' => array(), 'sample' => false );
		}
		$items[] = $parts;
	}
	return array( 'items' => $items, 'sample' => false );
}

function fc_cravo_sanitize_sponsorship_section( $value, $option ) {
	$value = sanitize_textarea_field( $value );
	foreach ( preg_split( '/\R/u', $value ) as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '｜', $line, 2 ) );
		if ( 2 !== count( $parts ) || '' === $parts[0] || '' === $parts[1] ) {
			add_settings_error( $option, 'invalid_sponsorship_entry', 'スポンサー募集ページの入力形式を確認してください。各行は「見出し｜説明」の形式で入力します。', 'error' );
			return get_option( $option, '' );
		}
	}
	return $value;
}

function fc_cravo_register_settings() {
	$options = array(
		'fc_cravo_primary_color',
		'fc_cravo_accent_color',
		'fc_cravo_secondary_color',
		'fc_cravo_catchcopy',
		'fc_cravo_catchcopy_en',
		'fc_cravo_hero_image',
		'fc_cravo_shop_url',
		'fc_cravo_instagram_url',
		'fc_cravo_instagram_school_url',
		'fc_cravo_x_url',
		'fc_cravo_youtube_url',
		'fc_cravo_tiktok_url',
		'fc_cravo_ga4_id',
		'fc_cravo_academy_url',
		'fc_cravo_club_name',
		'fc_cravo_club_name_en',
		'fc_cravo_foundation',
		'fc_cravo_hometown',
		'fc_cravo_activity_area',
		'fc_cravo_contact_email',
		'fc_cravo_phone',
		'fc_cravo_address',
		'fc_cravo_mission',
		'fc_cravo_vision',
		'fc_cravo_partner_hero_label',
		'fc_cravo_partner_hero_kicker',
		'fc_cravo_partner_hero_title',
		'fc_cravo_partner_hero_lead',
	);
	foreach ( $options as $option ) {
		$textarea_options = array( 'fc_cravo_partner_hero_title', 'fc_cravo_partner_hero_lead' );
		register_setting( 'fc_cravo_settings', $option, array( 'sanitize_callback' => in_array( $option, $textarea_options, true ) ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
	}
	register_setting( 'fc_cravo_settings', 'fc_cravo_instagram_access_token', array( 'sanitize_callback' => 'fc_cravo_sanitize_instagram_access_token' ) );
	register_setting( 'fc_cravo_settings', 'fc_cravo_instagram_school_access_token', array( 'sanitize_callback' => 'fc_cravo_sanitize_school_instagram_access_token' ) );
	for ( $index = 1; $index <= 4; $index++ ) {
		register_setting( 'fc_cravo_settings', 'fc_cravo_partner_theme_' . $index . '_title', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'fc_cravo_settings', 'fc_cravo_partner_theme_' . $index . '_text', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	}
	foreach ( fc_cravo_sponsorship_sections() as $key => $section ) {
		$option = 'fc_cravo_sponsorship_' . $key;
		register_setting( 'fc_cravo_settings', $option, array(
			'sanitize_callback' => function ( $value ) use ( $option ) {
				return fc_cravo_sanitize_sponsorship_section( $value, $option );
			},
		) );
	}
}
add_action( 'admin_init', 'fc_cravo_register_settings' );

function fc_cravo_render_theme_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'この設定を変更する権限がありません。', 'fc-osaka-cravo' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'FC大阪CRAVOテーマ設定', 'fc-osaka-cravo' ); ?></h1>
		<p><?php esc_html_e( 'ロゴ・カラー・コピー・外部リンクは正式情報確定後に変更できます。未設定の項目はサイトに仮表示されません。', 'fc-osaka-cravo' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'fc_cravo_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="fc_cravo_primary_color">メインカラー</label></th><td><input type="text" id="fc_cravo_primary_color" name="fc_cravo_primary_color" value="<?php echo esc_attr( get_option( 'fc_cravo_primary_color', '#111827' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_accent_color">アクセントカラー</label></th><td><input type="text" id="fc_cravo_accent_color" name="fc_cravo_accent_color" value="<?php echo esc_attr( get_option( 'fc_cravo_accent_color', '#ED028B' ) ); ?>" class="regular-text"><p class="description">エンブレムを基準にしたクラブのピンクです。</p></td></tr>
				<tr><th><label for="fc_cravo_secondary_color">サブカラー（水色）</label></th><td><input type="text" id="fc_cravo_secondary_color" name="fc_cravo_secondary_color" value="<?php echo esc_attr( get_option( 'fc_cravo_secondary_color', '#6DC9F2' ) ); ?>" class="regular-text"><p class="description">エンブレムを基準にしたクラブの水色です。</p></td></tr>
				<tr><th><label for="fc_cravo_catchcopy_en">英字キャッチコピー</label></th><td><input type="text" id="fc_cravo_catchcopy_en" name="fc_cravo_catchcopy_en" value="<?php echo esc_attr( fc_cravo_get_catchcopy_en() ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_catchcopy">日本語キャッチコピー</label></th><td><input type="text" id="fc_cravo_catchcopy" name="fc_cravo_catchcopy" value="<?php echo esc_attr( fc_cravo_get_catchcopy() ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_shop_url">グッズショップURL</label></th><td><input type="url" id="fc_cravo_shop_url" name="fc_cravo_shop_url" value="<?php echo esc_attr( get_option( 'fc_cravo_shop_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_instagram_url">Instagram URL</label></th><td><input type="url" id="fc_cravo_instagram_url" name="fc_cravo_instagram_url" value="<?php echo esc_attr( get_option( 'fc_cravo_instagram_url' ) ?: 'https://www.instagram.com/fcosaka_cravo/' ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_instagram_access_token">FC大阪CRAVO Instagram APIアクセストークン</label></th><td><input type="password" id="fc_cravo_instagram_access_token" name="fc_cravo_instagram_access_token" value="" class="regular-text" autocomplete="new-password"><p class="description">MetaアプリでFC大阪CRAVOアカウントから発行した長期アクセストークンを入力してください。既存トークンは表示されません。空欄で保存すると現在の設定を保持します。設定状態: <?php echo '' !== trim( (string) get_option( 'fc_cravo_instagram_access_token', '' ) ) ? '設定済み' : '未設定'; ?></p><p class="description">「instagram_business_basic」権限が必要です。トークンは約30日ごとに自動更新します。<a href="https://developers.facebook.com/documentation/instagram-platform/instagram-api-with-instagram-login/get-started/" target="_blank" rel="noopener noreferrer">Meta公式の設定手順（新しいタブで開きます）</a></p></td></tr>
				<tr><th><label for="fc_cravo_instagram_school_url">スクールInstagram URL</label></th><td><input type="url" id="fc_cravo_instagram_school_url" name="fc_cravo_instagram_school_url" value="<?php echo esc_attr( get_option( 'fc_cravo_instagram_school_url' ) ?: 'https://www.instagram.com/osakapioneu15/' ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_instagram_school_access_token">スクール Instagram APIアクセストークン</label></th><td><input type="password" id="fc_cravo_instagram_school_access_token" name="fc_cravo_instagram_school_access_token" value="" class="regular-text" autocomplete="new-password"><p class="description">スクールアカウント（osakapioneu15）から発行した長期アクセストークンを入力してください。既存トークンは表示されません。空欄で保存すると現在の設定を保持します。設定状態: <?php echo '' !== trim( (string) get_option( 'fc_cravo_instagram_school_access_token', '' ) ) ? '設定済み' : '未設定'; ?></p><p class="description">「instagram_business_basic」権限が必要です。トークンは約30日ごとに自動更新します。</p></td></tr>
				<tr><th><label for="fc_cravo_x_url">X URL</label></th><td><input type="url" id="fc_cravo_x_url" name="fc_cravo_x_url" value="<?php echo esc_attr( get_option( 'fc_cravo_x_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_youtube_url">YouTube URL</label></th><td><input type="url" id="fc_cravo_youtube_url" name="fc_cravo_youtube_url" value="<?php echo esc_attr( get_option( 'fc_cravo_youtube_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_tiktok_url">TikTok URL</label></th><td><input type="url" id="fc_cravo_tiktok_url" name="fc_cravo_tiktok_url" value="<?php echo esc_attr( get_option( 'fc_cravo_tiktok_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_ga4_id">GA4測定ID</label></th><td><input type="text" id="fc_cravo_ga4_id" name="fc_cravo_ga4_id" value="<?php echo esc_attr( get_option( 'fc_cravo_ga4_id' ) ); ?>" class="regular-text" placeholder="G-XXXXXXXXXX"></td></tr>
				<tr><th><label for="fc_cravo_academy_url">アカデミー公式URL</label></th><td><input type="url" id="fc_cravo_academy_url" name="fc_cravo_academy_url" value="<?php echo esc_attr( get_option( 'fc_cravo_academy_url' ) ); ?>" class="regular-text" placeholder="<?php echo esc_attr( home_url( '/school/' ) ); ?>"><p class="description">未設定の場合はスクールページへ案内します。</p></td></tr>
				<tr><th><label for="fc_cravo_club_name">クラブ名</label></th><td><input type="text" id="fc_cravo_club_name" name="fc_cravo_club_name" value="<?php echo esc_attr( get_option( 'fc_cravo_club_name', 'FC大阪CRAVO' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_club_name_en">クラブ名（英語）</label></th><td><input type="text" id="fc_cravo_club_name_en" name="fc_cravo_club_name_en" value="<?php echo esc_attr( get_option( 'fc_cravo_club_name_en', 'FC Osaka CRAVO' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_foundation">クラブ創設年</label></th><td><input type="text" id="fc_cravo_foundation" name="fc_cravo_foundation" value="<?php echo esc_attr( get_option( 'fc_cravo_foundation', '2013年' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_hometown">拠点・活動地域</label></th><td><input type="text" id="fc_cravo_hometown" name="fc_cravo_hometown" value="<?php echo esc_attr( get_option( 'fc_cravo_hometown', '大阪府守口市・門真市' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_activity_area">活動エリア補足</label></th><td><input type="text" id="fc_cravo_activity_area" name="fc_cravo_activity_area" value="<?php echo esc_attr( get_option( 'fc_cravo_activity_area', '大阪府' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_contact_email">クラブメールアドレス</label></th><td><input type="email" id="fc_cravo_contact_email" name="fc_cravo_contact_email" value="<?php echo esc_attr( get_option( 'fc_cravo_contact_email', 'info@fcosaka-cravo.jp' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_phone">電話番号</label></th><td><input type="text" id="fc_cravo_phone" name="fc_cravo_phone" value="<?php echo esc_attr( get_option( 'fc_cravo_phone' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_address">所在地</label></th><td><input type="text" id="fc_cravo_address" name="fc_cravo_address" value="<?php echo esc_attr( get_option( 'fc_cravo_address' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_mission">MISSION</label></th><td><input type="text" id="fc_cravo_mission" name="fc_cravo_mission" value="<?php echo esc_attr( get_option( 'fc_cravo_mission', 'サッカーを通じて地域に愛されるクラブを目指す' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_vision">VISION</label></th><td><input type="text" id="fc_cravo_vision" name="fc_cravo_vision" value="<?php echo esc_attr( get_option( 'fc_cravo_vision', '大阪から、なでしこリーグへ。' ) ); ?>" class="regular-text"></td></tr>
				<tr><th colspan="2"><h2>パートナーページ</h2><p class="description">スポンサー投稿・協賛ランクとは別に、ページの紹介文と共創テーマを編集できます。</p></th></tr>
				<tr><th><label for="fc_cravo_partner_hero_label">ページ上部ラベル</label></th><td><input type="text" id="fc_cravo_partner_hero_label" name="fc_cravo_partner_hero_label" value="<?php echo esc_attr( get_option( 'fc_cravo_partner_hero_label', 'OUR PARTNERS' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_partner_hero_kicker">ページ上部英字</label></th><td><input type="text" id="fc_cravo_partner_hero_kicker" name="fc_cravo_partner_hero_kicker" value="<?php echo esc_attr( get_option( 'fc_cravo_partner_hero_kicker', 'FC OSAKA CRAVO / PARTNERSHIP' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_partner_hero_title">ページ上部タイトル</label></th><td><textarea id="fc_cravo_partner_hero_title" name="fc_cravo_partner_hero_title" rows="2" class="large-text"><?php echo esc_textarea( get_option( 'fc_cravo_partner_hero_title', "ともに歩む\nパートナー。" ) ); ?></textarea><p class="description">改行するとタイトルも改行されます。</p></td></tr>
				<tr><th><label for="fc_cravo_partner_hero_lead">ページ上部説明文</label></th><td><textarea id="fc_cravo_partner_hero_lead" name="fc_cravo_partner_hero_lead" rows="3" class="large-text"><?php echo esc_textarea( get_option( 'fc_cravo_partner_hero_lead', 'FC大阪CRAVOは、選手が挑戦できる環境と、地域の子どもたちがサッカーに出会える場所をつくっています。その歩みをともに支えてくださる皆さまに、心より感謝申し上げます。' ) ); ?></textarea></td></tr>
				<?php foreach ( array( 1 => '競技環境の充実', 2 => '地域とのつながり', 3 => '女子サッカーの発展', 4 => '企業との共創' ) as $theme_index => $default_theme ) : ?>
					<tr><th><label for="fc_cravo_partner_theme_<?php echo esc_attr( $theme_index ); ?>_title">共創テーマ <?php echo esc_html( $theme_index ); ?> 見出し</label></th><td><input type="text" id="fc_cravo_partner_theme_<?php echo esc_attr( $theme_index ); ?>_title" name="fc_cravo_partner_theme_<?php echo esc_attr( $theme_index ); ?>_title" value="<?php echo esc_attr( get_option( 'fc_cravo_partner_theme_' . $theme_index . '_title', $default_theme ) ); ?>" class="regular-text"><br><input type="text" name="fc_cravo_partner_theme_<?php echo esc_attr( $theme_index ); ?>_text" value="<?php echo esc_attr( get_option( 'fc_cravo_partner_theme_' . $theme_index . '_text', '' ) ); ?>" placeholder="説明文" class="regular-text"></td></tr>
				<?php endforeach; ?>
				<tr><th colspan="2"><h2>スポンサー募集ページ</h2><p class="description">各行に「見出し｜説明」を入力してください。質問は「質問｜回答」です。空欄の項目はサンプルを表示します。正式内容を登録すると、その項目のサンプルに代わって表示されます。</p></th></tr>
				<?php foreach ( fc_cravo_sponsorship_sections() as $key => $section ) : ?>
					<?php $option = 'fc_cravo_sponsorship_' . $key; ?>
					<tr><th><label for="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $section['label'] ); ?></label></th><td><textarea id="<?php echo esc_attr( $option ); ?>" name="<?php echo esc_attr( $option ); ?>" rows="4" class="large-text"><?php echo esc_textarea( get_option( $option, '' ) ); ?></textarea><p class="description">1行につき1項目。例：<?php echo esc_html( implode( '｜', $section['samples'][0] ) ); ?></p></td></tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
