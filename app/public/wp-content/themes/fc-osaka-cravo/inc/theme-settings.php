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

function fc_cravo_register_settings() {
	$options = array(
		'fc_cravo_primary_color',
		'fc_cravo_accent_color',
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
	);
	foreach ( $options as $option ) {
		register_setting( 'fc_cravo_settings', $option, array( 'sanitize_callback' => 'sanitize_text_field' ) );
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
				<tr><th><label for="fc_cravo_accent_color">アクセントカラー</label></th><td><input type="text" id="fc_cravo_accent_color" name="fc_cravo_accent_color" value="<?php echo esc_attr( get_option( 'fc_cravo_accent_color', '#E30098' ) ); ?>" class="regular-text"><p class="description">Lovableサイトのブランドカラーに合わせています。</p></td></tr>
				<tr><th><label for="fc_cravo_catchcopy_en">英字キャッチコピー</label></th><td><input type="text" id="fc_cravo_catchcopy_en" name="fc_cravo_catchcopy_en" value="<?php echo esc_attr( get_option( 'fc_cravo_catchcopy_en', 'CHALLENGE THE FUTURE.' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_catchcopy">日本語キャッチコピー</label></th><td><input type="text" id="fc_cravo_catchcopy" name="fc_cravo_catchcopy" value="<?php echo esc_attr( get_option( 'fc_cravo_catchcopy', '大阪から、女子サッカーの未来へ。' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_shop_url">グッズショップURL</label></th><td><input type="url" id="fc_cravo_shop_url" name="fc_cravo_shop_url" value="<?php echo esc_attr( get_option( 'fc_cravo_shop_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_instagram_url">Instagram URL</label></th><td><input type="url" id="fc_cravo_instagram_url" name="fc_cravo_instagram_url" value="<?php echo esc_attr( get_option( 'fc_cravo_instagram_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_instagram_school_url">スクールInstagram URL</label></th><td><input type="url" id="fc_cravo_instagram_school_url" name="fc_cravo_instagram_school_url" value="<?php echo esc_attr( get_option( 'fc_cravo_instagram_school_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_x_url">X URL</label></th><td><input type="url" id="fc_cravo_x_url" name="fc_cravo_x_url" value="<?php echo esc_attr( get_option( 'fc_cravo_x_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_youtube_url">YouTube URL</label></th><td><input type="url" id="fc_cravo_youtube_url" name="fc_cravo_youtube_url" value="<?php echo esc_attr( get_option( 'fc_cravo_youtube_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_tiktok_url">TikTok URL</label></th><td><input type="url" id="fc_cravo_tiktok_url" name="fc_cravo_tiktok_url" value="<?php echo esc_attr( get_option( 'fc_cravo_tiktok_url' ) ); ?>" class="regular-text"></td></tr>
				<tr><th><label for="fc_cravo_ga4_id">GA4測定ID</label></th><td><input type="text" id="fc_cravo_ga4_id" name="fc_cravo_ga4_id" value="<?php echo esc_attr( get_option( 'fc_cravo_ga4_id' ) ); ?>" class="regular-text" placeholder="G-XXXXXXXXXX"></td></tr>
				<tr><th><label for="fc_cravo_academy_url">アカデミー公式URL</label></th><td><input type="url" id="fc_cravo_academy_url" name="fc_cravo_academy_url" value="<?php echo esc_attr( get_option( 'fc_cravo_academy_url' ) ); ?>" class="regular-text" placeholder="<?php echo esc_attr( home_url( '/school/' ) ); ?>"><p class="description">未設定の場合はスクールページへ案内します。</p></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
