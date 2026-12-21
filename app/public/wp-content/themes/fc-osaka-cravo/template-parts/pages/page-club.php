<?php
/**
 * Page component: Club.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
$club_name = get_option( 'fc_cravo_club_name', 'FC大阪CRAVO' );
$club_name_en = get_option( 'fc_cravo_club_name_en', 'FC Osaka CRAVO' );
$foundation = get_option( 'fc_cravo_foundation', '2013年' );
$hometown = get_option( 'fc_cravo_hometown', '大阪府守口市・門真市' );
$activity_area = get_option( 'fc_cravo_activity_area', '大阪府' );
$email = get_option( 'fc_cravo_contact_email', 'info@fcosaka-cravo.jp' );
$phone = get_option( 'fc_cravo_phone' );
$address = get_option( 'fc_cravo_address' );
$mission = get_option( 'fc_cravo_mission', 'サッカーを通じて地域に愛されるクラブを目指す' );
$vision = get_option( 'fc_cravo_vision', '大阪から、なでしこリーグへ。' );
$catchcopy = fc_cravo_get_catchcopy();
$catchcopy_en = fc_cravo_get_catchcopy_en();
$primary_color = sanitize_hex_color( get_option( 'fc_cravo_primary_color', '#111827' ) ) ?: '#111827';
$accent_color = sanitize_hex_color( get_option( 'fc_cravo_accent_color', '#ED028B' ) ) ?: '#ED028B';
$secondary_color = sanitize_hex_color( get_option( 'fc_cravo_secondary_color', '#6DC9F2' ) ) ?: '#6DC9F2';
$social_links = array(
	'Instagram' => get_option( 'fc_cravo_instagram_url' ) ?: 'https://www.instagram.com/fcosaka_cravo/',
	'X'         => get_option( 'fc_cravo_x_url' ),
	'YouTube'   => get_option( 'fc_cravo_youtube_url' ),
	'TikTok'    => get_option( 'fc_cravo_tiktok_url' ),
);
$hometown_parts = array_filter( array_map( 'trim', explode( '・', $hometown ) ) );
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="club-hero">
		<div class="club-hero-image" aria-hidden="true"></div>
		<div class="club-hero-overlay"></div>
		<div class="container club-hero-inner">
			<div>
				<p>CLUB PROFILE</p>
				<?php fc_cravo_page_breadcrumb( 'クラブについて' ); ?>
				<h1>クラブについて</h1>
			</div>
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" width="150" height="183">
		</div>
	</section>

	<section class="club-profile">
		<div class="container club-profile-grid">
			<div class="club-profile-logo">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="<?php echo esc_attr( $club_name ); ?>" loading="lazy">
			</div>
			<div class="club-profile-copy">
				<p class="eyebrow">CLUB PROFILE</p>
				<h2><?php echo esc_html( $club_name ); ?></h2>
				<p class="club-profile-en"><?php echo esc_html( $club_name_en ); ?></p>
				<p><?php echo esc_html( $club_name ); ?>は、<?php echo esc_html( $foundation ); ?>に大阪府守口市で誕生した女子サッカークラブです。競技力と人間力を育成し、地域に愛されるクラブを目指しています。</p>
			</div>
		</div>
	</section>

	<section class="club-coach" aria-labelledby="club-coach-title">
		<div class="container club-coach-layout">
			<div class="club-coach-photo">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/coach-sho-nishihara.jpg' ) ); ?>" alt="FC大阪CRAVO監督 西原翔" width="1000" height="666" loading="lazy" decoding="async">
			</div>
			<div class="club-coach-copy">
				<p class="eyebrow">HEAD COACH</p>
				<h2 id="club-coach-title">監督紹介</h2>
				<h3 class="club-coach-name">西原 翔</h3>
				<p class="club-coach-role">Sho Nishihara / Head Coach</p>
				<dl class="club-coach-credentials">
					<div><dt>ライセンス</dt><dd>JFA公認B級ライセンス</dd></div>
					<div><dt>指導歴</dt><dd>女子社会人・育成年代で7年以上の指導経験</dd></div>
				</dl>
				<p class="club-coach-message">一人ひとりの特徴を見極め、技術・戦術・メンタルの三側面から成長を後押しします。勝利を目指す厳しさと、サッカーを楽しむ姿勢の両立がCRAVOのスタイルです。</p>
			</div>
		</div>
	</section>

	<section class="club-identity">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'LOGO MARK', 'title' => 'ロゴマーク' ) ); ?>
			<div class="club-logo-showcase">
				<div>
					<p class="club-subheading">TEAM EMBLEM</p>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="<?php echo esc_attr( $club_name ); ?> エンブレム" width="180" height="220" loading="lazy">
				</div>
				<div class="club-wordmark">
					<p class="club-subheading">TEAM LOGO</p>
					<strong><?php echo esc_html( $club_name ); ?></strong>
					<span><?php echo esc_html( $club_name_en ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<section class="club-slogan">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'TEAM SLOGAN', 'title' => 'チームスローガン' ) ); ?>
			<div class="club-slogan-display">
				<div class="club-slogan-title">
					<span class="club-slogan-index">FC OSAKA CRAVO <b>/</b> OUR SLOGAN</span>
					<p><?php echo esc_html( $catchcopy_en ); ?></p>
					<span class="club-slogan-rule" aria-hidden="true"></span>
				</div>
				<div class="club-slogan-copy">
					<h3><?php echo esc_html( $catchcopy ); ?></h3>
					<div class="club-slogan-purpose"><span>OUR PURPOSE</span><strong><?php echo esc_html( $mission ); ?></strong></div>
				</div>
			</div>
		</div>
	</section>

	<section class="club-colors">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'CLUB COLORS', 'title' => 'クラブカラー' ) ); ?>
			<div class="club-color-swatches">
				<div><span style="background: <?php echo esc_attr( $accent_color ); ?>"></span><strong>ACCENT</strong><small>情熱と挑戦</small></div>
				<div><span style="background: #ffffff"></span><strong>WHITE</strong><small>誠実さと清潔感</small></div>
				<div><span style="background: <?php echo esc_attr( $secondary_color ); ?>"></span><strong>LIGHT BLUE</strong><small>爽やかさと可能性</small></div>
				<div><span style="background: <?php echo esc_attr( $primary_color ); ?>"></span><strong>PRIMARY</strong><small>信頼と強さ</small></div>
			</div>
		</div>
	</section>

	<section class="club-philosophy">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'PHILOSOPHY', 'title' => 'クラブフィロソフィー' ) ); ?>
			<img
				class="philosophy-pyramid"
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/philosophy-infographic.png' ) ); ?>"
				alt="MISSION、VISION、VALUE、CULTUREを示すクラブフィロソフィーのピラミッド"
				width="1302"
				height="1208"
				loading="lazy"
			>
			<div class="philosophy-details">
				<article class="philosophy-detail">
					<header><span>MISSION</span><h3>私たちの「使命・存在意義」</h3></header>
					<p>女子サッカーを通じて、喜怒哀楽にあふれる豊かな体験を提供し続けます。</p>
				</article>
				<article class="philosophy-detail">
					<header><span>VISION</span><h3>私たちの「将来像」</h3></header>
					<p>人々や社会に夢と活力をもたらし、地域に愛されるクラブになります。</p>
				</article>
				<article class="philosophy-detail philosophy-value-detail">
					<header><span>VALUE</span><h3>私たちの「行動・判断基準」</h3></header>
					<div class="philosophy-standards">
						<div><b>01</b><strong>CHALLENGING</strong><p>常に今より良くなることを目指し、挑戦し続けます。</p></div>
						<div><b>02</b><strong>TEAM PLAY</strong><p>大きな目標に向けてチームの力を合わせます。</p></div>
						<div><b>03</b><strong>FAIR ACTION</strong><p>正々堂々とした姿勢で行動します。</p></div>
					</div>
				</article>
				<article class="philosophy-detail philosophy-culture-detail">
					<header><span>CULTURE</span><h3>私たちの「クラブ文化」</h3></header>
					<div class="philosophy-standards philosophy-culture-grid">
						<div><b>01</b><strong>BRAVE</strong><p>変化やリスクを恐れず勇敢に挑戦します。</p></div>
						<div><b>02</b><strong>AMBITIOUS</strong><p>成長を追い求め、向上心を持ち続けます。</p></div>
						<div><b>03</b><strong>RESPECT</strong><p>仲間や地域、相手への思いやりと助け合いを大切にします。</p></div>
						<div><b>04</b><strong>OPEN-MINDED</strong><p>相手を受け入れ、違いを力に変えて挑戦します。</p></div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="club-values">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'VALUES', 'title' => 'クラブが大切にすること' ) ); ?>
			<div class="value-grid">
				<article><span>01</span><h3>競技力の追求</h3><p>関西リーグでの上位進出、なでしこリーグ参入を目指して日々の練習に取り組みます。</p></article>
				<article><span>02</span><h3>人間力の育成</h3><p>挨拶、時間管理、仲間への配慮など、ピッチ外の姿勢を大切にします。</p></article>
				<article><span>03</span><h3>地域への貢献</h3><p>サッカー教室、清掃活動、地域交流を通じて地域社会とともに活動します。</p></article>
			</div>
		</div>
	</section>

	<section class="club-history">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'HISTORY', 'title' => 'クラブの歩み' ) ); ?>
			<p class="history-lead">クラブの歩みを、地域とのつながりとともにご紹介します。<br>これまでの経験を力に変え、次の挑戦へ進んでいきます。</p>
			<div class="history-timeline" aria-label="FC大阪CRAVOの歩み">
				<article>
					<time>2013</time><span aria-hidden="true"></span>
					<div><h3>FC大阪の女子チームとして創設</h3><p>関西女子サッカーリーグ3部でスタート。</p></div>
				</article>
				<article>
					<time>2014</time><span aria-hidden="true"></span>
					<div><h3>関西女子サッカーリーグ2部へ</h3></div>
				</article>
				<article>
					<time>2019</time><span aria-hidden="true"></span>
					<div><h3>関西女子サッカーリーグ2部 2位</h3></div>
				</article>
				<article>
					<time>2020</time><span aria-hidden="true"></span>
					<div><h3>関西女子サッカーリーグ1部へ昇格</h3><p>初年度で2位（5勝0敗4分）。</p></div>
				</article>
				<article>
					<time>2021</time><span aria-hidden="true"></span>
					<div><h3>関西女子サッカーリーグ1部 2位</h3><p>2年連続で2位を記録。</p></div>
				</article>
				<article>
					<time>2023</time><span aria-hidden="true"></span>
					<div><h3>西原翔が監督に就任</h3><p>クラブ創設10周年。</p></div>
				</article>
				<article>
					<time>2024</time><span aria-hidden="true"></span>
					<div><h3>クラブの独立運営を開始</h3></div>
				</article>
				<article>
					<time>2025</time><span aria-hidden="true"></span>
					<div><h3>八尾市に女子サッカースクールを開校</h3><p>4月、リノアス八尾に開校。OSAKAPIONE U-15と育成連携。</p></div>
				</article>
				<article>
					<time>2026</time><span aria-hidden="true"></span>
					<div><h3>八尾市長を表敬訪問</h3><p>八尾をホームタウンとする連携を推進中。</p></div>
				</article>
			</div>
		</div>
	</section>

	<section class="club-community">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'HOME TOWN', 'title' => '拠点・活動エリア' ) ); ?>
			<div class="community-layout">
				<div class="hometown-panel">
					<p class="club-subheading">OUR HOMETOWN</p>
					<h3><?php echo esc_html( $hometown ); ?></h3>
					<ul>
						<?php foreach ( $hometown_parts as $hometown_part ) : ?>
							<li><?php echo esc_html( $hometown_part ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="hometown-meta"><span>ACTIVITY AREA</span><strong><?php echo esc_html( $activity_area ); ?></strong></div>
				</div>
				<div class="community-facilities">
					<article>
						<span class="facility-index">01</span>
						<div><small>HOME STADIUM</small><h3>ホームスタジアム</h3><p>公式情報を準備中です。</p></div>
					</article>
					<article>
						<span class="facility-index">02</span>
						<div><small>TRAINING BASE</small><h3>練習拠点</h3><p>活動拠点の情報を準備中です。</p></div>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="club-social">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'OFFICIAL SNS', 'title' => '公式SNS' ) ); ?>
			<p class="club-info-lead">試合・練習・地域活動など、クラブの日々の情報を発信しています。</p>
			<div class="club-social-links">
				<?php foreach ( $social_links as $label => $url ) : ?>
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label . 'の公式アカウントを見る（新しいタブで開きます）' ); ?>"><span><?php echo esc_html( $label ); ?></span><strong>公式アカウントを見る</strong><b aria-hidden="true">↗</b></a>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php if ( ! array_filter( $social_links ) ) : ?>
					<p class="club-empty-note">公式SNSは準備中です。</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="club-info">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'CLUB INFORMATION', 'title' => 'クラブ概要' ) ); ?>
			<p class="club-info-lead">FC大阪CRAVOの活動を支える基本情報をご案内します。スポンサー・パートナーをご検討の企業様もご覧ください。</p>
			<div class="club-information-grid" aria-label="FC大阪CRAVOのクラブ概要">
				<article><span>クラブ名</span><strong><?php echo esc_html( $club_name ); ?></strong></article>
				<article><span>クラブ名（英語）</span><strong><?php echo esc_html( $club_name_en ); ?></strong></article>
				<article><span>創設</span><strong><?php echo esc_html( $foundation ); ?></strong></article>
				<article><span>拠点・活動地域</span><strong><?php echo esc_html( $hometown ); ?></strong></article>
				<article><span>ホームスタジアム</span><strong>準備中</strong></article>
				<article><span>練習拠点</span><strong>準備中</strong></article>
				<article><span>所在地</span><strong><?php echo esc_html( $address ?: '準備中' ); ?></strong></article>
				<article><span>メール</span><strong><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></strong></article>
				<article><span>電話</span><strong><?php echo esc_html( $phone ?: '準備中' ); ?></strong></article>
			</div>
		</div>
	</section>
</main>