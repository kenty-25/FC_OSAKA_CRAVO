<?php
get_header();

$accent = get_option( 'fc_cravo_accent_color', '#E30098' );
$primary = get_option( 'fc_cravo_primary_color', '#111827' );
$hero_image = get_option( 'fc_cravo_hero_image' ) ?: get_theme_file_uri( 'assets/images/top-hero.jpg' );
$catchcopy_en = fc_cravo_get_catchcopy_en();
$catchcopy = fc_cravo_get_catchcopy();
$next_match = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'ASC',
	'meta_query'     => array(
		array(
			'key'     => '_fc_cravo_match_date',
			'value'   => wp_date( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		),
	),
) );
$latest_result = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'DESC',
	'meta_query'     => array(
		array( 'key' => '_fc_cravo_match_status', 'value' => 'finished', 'compare' => '=' ),
	),
) );
$news = new WP_Query( array(
	'post_type'      => 'news',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
) );
$news_categories = get_terms( array(
	'taxonomy'   => 'news_category',
	'hide_empty' => true,
	'orderby'    => 'name',
	'order'      => 'ASC',
) );
?>
<style>
:root {
	--primary: <?php echo esc_attr( $primary ); ?>;
	--accent: <?php echo esc_attr( $accent ); ?>;
}
</style>
<main id="main" class="site-main" tabindex="-1">
	<section class="hero" style="--hero-image:url('<?php echo esc_url( $hero_image ); ?>')">
		<div class="hero-overlay"></div>
		<div class="container hero-inner">
			<div class="hero-copy">
				<div class="hero-brand-lockup">
					<img class="hero-brand-mark" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" width="90" height="110">
					<span class="hero-brand-rule" aria-hidden="true"></span>
					<p class="hero-kicker">FC OSAKA CRAVO</p>
				</div>
				<p class="hero-en">
					<?php if ( 'Challenge for the Future' === $catchcopy_en ) : ?>
						<span>Challenge</span><span>for the Future</span>
					<?php else : ?>
						<span class="hero-en-custom"><?php echo esc_html( $catchcopy_en ); ?></span>
					<?php endif; ?>
				</p>
				<h1><?php echo esc_html( $catchcopy ); ?></h1>
			</div>
		</div>
	</section>

	<section class="match-strip" aria-label="試合情報">
		<div class="container match-showcase">
			<div class="match-left">
				<article class="match-card match-card-next">
					<p class="match-label">NEXT MATCH</p>
					<?php if ( $next_match->have_posts() ) : while ( $next_match->have_posts() ) : $next_match->the_post(); ?>
						<div class="match-meta">
							<time><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_match_date', true ) ); ?> <?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_kickoff', true ) ); ?></time>
							<span><?php echo esc_html( strtoupper( (string) get_post_meta( get_the_ID(), '_fc_cravo_location', true ) ) ); ?></span>
						</div>
						<h2><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_opponent', true ) ?: '対戦相手未設定' ); ?></h2>
						<p><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_venue', true ) ?: '会場未設定' ); ?></p>
						<a class="text-link" href="<?php the_permalink(); ?>">試合詳細へ</a>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<div class="match-meta"><time>日程未定</time></div>
						<h2>次回試合は未定です</h2>
						<p>試合情報が登録されるまでお待ちください。</p>
					<?php endif; ?>
				</article>
				<article class="match-card match-card-result">
					<p class="match-label">LATEST RESULT</p>
					<?php if ( $latest_result->have_posts() ) : while ( $latest_result->have_posts() ) : $latest_result->the_post(); ?>
						<h2 class="score"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_score_home', true ) ); ?> <span>-</span> <?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_score_away', true ) ); ?></h2>
						<p><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_opponent', true ) ?: '対戦相手未設定' ); ?></p>
						<a class="text-link" href="<?php the_permalink(); ?>">試合レポートへ</a>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<h2 class="score-placeholder">結果は未登録です</h2>
						<p>試合終了後に結果を更新します。</p>
					<?php endif; ?>
				</article>
			</div>
			<div class="match-media">
				<a class="match-media-main" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-cravo.jpg' ) ); ?>" alt="" loading="lazy">
					<span class="match-media-label">MATCH HIGHLIGHT</span>
					<span class="match-media-play" aria-hidden="true"></span>
					<span class="match-media-title">試合映像は準備中です</span>
				</a>
				<div class="match-media-sub">
					<a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><span>フォトギャラリー</span><strong>PHOTO</strong></a>
					<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>"><span>イベント情報</span><strong>EVENT</strong></a>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="news-layout">
				<aside class="ranking-panel" aria-label="順位表">
					<div class="ranking-header">
						<h3>RANKING</h3>
						<span>順位表</span>
					</div>
					<div class="ranking-table">
						<p class="ranking-status">順位情報は準備中です</p>
						<div class="ranking-placeholder" aria-hidden="true">
							<span>順位</span><strong>チーム</strong><b>勝点</b>
							<span>--</span><strong>登録待ち</strong><b>--</b>
							<span>--</span><strong>登録待ち</strong><b>--</b>
							<span>--</span><strong>登録待ち</strong><b>--</b>
						</div>
					</div>
				</aside>
				<div class="news-content">
					<header class="news-band-header">
						<h2>NEWS</h2>
						<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">すべて見る</a>
					</header>
					<nav class="news-category-nav" aria-label="ニュースカテゴリー">
						<a class="is-active" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">すべて</a>
						<?php if ( ! is_wp_error( $news_categories ) ) : ?>
							<?php foreach ( $news_categories as $news_category ) : ?>
								<a href="<?php echo esc_url( add_query_arg( 'news_filter', $news_category->slug, home_url( '/news/' ) ) ); ?>"><?php echo esc_html( $news_category->name ); ?></a>
							<?php endforeach; ?>
						<?php endif; ?>
					</nav>
					<?php if ( $news->have_posts() ) : ?>
						<div class="card-grid news-grid">
							<?php while ( $news->have_posts() ) : $news->the_post(); ?>
								<article class="card">
									<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
									<div class="card-body">
										<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
										<?php fc_cravo_render_news_category_links( get_the_ID() ); ?>
										<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									</div>
								</article>
							<?php endwhile; wp_reset_postdata(); ?>
						</div>
					<?php else : ?>
						<div class="card-grid news-grid news-grid-empty" aria-label="ニュース準備中">
							<article class="card news-placeholder">
								<div class="news-placeholder-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" loading="lazy"></div>
								<div class="card-body"><time>準備中</time><h3>最新ニュースを掲載します</h3><p>試合情報やクラブのお知らせを順次更新します。</p></div>
							</article>
							<article class="card news-placeholder">
								<div class="news-placeholder-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" loading="lazy"></div>
								<div class="card-body"><time>準備中</time><h3>試合情報を掲載します</h3><p>試合日程・結果を登録するとここに表示されます。</p></div>
							</article>
							<article class="card news-placeholder">
								<div class="news-placeholder-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" loading="lazy"></div>
								<div class="card-body"><time>準備中</time><h3>クラブニュースを掲載します</h3><p>チーム・スクール・地域活動の最新情報を掲載します。</p></div>
							</article>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="official-partners" aria-labelledby="official-partners-title">
		<div class="container">
			<h2 id="official-partners-title">OFFICIAL PARTNER</h2>
			<?php
			$partners = new WP_Query( array(
				'post_type'      => 'sponsor',
				'posts_per_page' => 6,
				'post_status'    => 'publish',
				'meta_key'       => '_fc_cravo_order',
				'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
			) );
			?>
			<div class="partner-logo-grid">
				<?php if ( $partners->have_posts() ) : ?>
					<?php while ( $partners->have_posts() ) : $partners->the_post(); ?>
						<?php
						$url = get_post_meta( get_the_ID(), '_fc_cravo_url', true );
						$logo = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
						?>
						<article class="partner-logo">
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . '（新しいタブで開きます）' ); ?>">
							<?php endif; ?>
							<?php if ( $logo ) : ?>
								<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
							<?php else : ?>
								<span><?php echo esc_html( get_the_title() ); ?></span>
							<?php endif; ?>
							<?php if ( $url ) : ?>
								</a>
							<?php endif; ?>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<?php for ( $i = 0; $i < 6; $i++ ) : ?>
						<article class="partner-logo partner-logo-placeholder"><span>スポンサー準備中</span></article>
					<?php endfor; ?>
				<?php endif; ?>
			</div>
			<a class="partner-more" href="<?php echo esc_url( home_url( '/partner/' ) ); ?>">もっと見る</a>
		</div>
	</section>

	<section class="instagram-section" aria-labelledby="instagram-title">
		<div class="container">
			<h2 id="instagram-title">INSTAGRAM</h2>
			<?php
			$instagram_posts        = fc_cravo_get_instagram_media( 'fc_cravo_instagram_access_token', 'fcosaka_cravo', 'FC大阪CRAVO' );
			$instagram_school_posts = fc_cravo_get_instagram_media( 'fc_cravo_instagram_school_access_token', 'osakapioneu15', 'スクール' );
			?>
			<div class="instagram-account-grid">
				<div class="instagram-account">
					<h3>FC大阪CRAVO</h3>
					<div class="instagram-grid">
						<?php if ( is_wp_error( $instagram_posts ) ) : ?>
							<?php if ( current_user_can( 'manage_options' ) ) : ?>
								<p class="instagram-feed-notice" role="status"><?php echo esc_html( $instagram_posts->get_error_message() ); ?></p>
							<?php endif; ?>
						<?php elseif ( ! empty( $instagram_posts ) ) : ?>
							<?php foreach ( $instagram_posts as $instagram_post ) : ?>
								<article class="instagram-post">
									<a href="<?php echo esc_url( $instagram_post['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $instagram_post['alt'] . '（新しいタブで開きます）' ); ?>">
										<img src="<?php echo esc_url( $instagram_post['image_url'] ); ?>" alt="<?php echo esc_attr( $instagram_post['alt'] ); ?>" loading="lazy" decoding="async">
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<p class="instagram-feed-empty">Instagramの投稿はありません。</p>
						<?php endif; ?>
					</div>
					<?php $instagram_left_url = trim( (string) get_option( 'fc_cravo_instagram_url', 'https://www.instagram.com/fcosaka_cravo/' ) ) ?: 'https://www.instagram.com/fcosaka_cravo/'; ?>
					<a class="instagram-account-follow" href="<?php echo esc_url( $instagram_left_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="FC大阪CRAVOのInstagramを新しいタブで開きます">Instagramでフォロー</a>
				</div>
				<div class="instagram-account">
					<h3>スクール</h3>
					<div class="instagram-grid">
						<?php if ( is_wp_error( $instagram_school_posts ) ) : ?>
							<?php if ( current_user_can( 'manage_options' ) ) : ?>
								<p class="instagram-feed-notice" role="status"><?php echo esc_html( $instagram_school_posts->get_error_message() ); ?></p>
							<?php endif; ?>
						<?php elseif ( ! empty( $instagram_school_posts ) ) : ?>
							<?php foreach ( $instagram_school_posts as $instagram_post ) : ?>
								<article class="instagram-post">
									<a href="<?php echo esc_url( $instagram_post['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $instagram_post['alt'] . '（新しいタブで開きます）' ); ?>">
										<img src="<?php echo esc_url( $instagram_post['image_url'] ); ?>" alt="<?php echo esc_attr( $instagram_post['alt'] ); ?>" loading="lazy" decoding="async">
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<p class="instagram-feed-empty">Instagramの投稿はありません。</p>
						<?php endif; ?>
					</div>
					<?php $instagram_right_url = trim( (string) get_option( 'fc_cravo_instagram_school_url', 'https://www.instagram.com/osakapioneu15/' ) ) ?: 'https://www.instagram.com/osakapioneu15/'; ?>
					<a class="instagram-account-follow" href="<?php echo esc_url( $instagram_right_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="スクールのInstagramを新しいタブで開きます">Instagramでフォロー</a>
				</div>
			</div>
			<div class="instagram-actions">
				<a class="instagram-more" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">ギャラリーを見る</a>
			</div>
		</div>
	</section>

	<section class="academy-banner" aria-labelledby="academy-title">
		<div class="container academy-banner-inner">
			<div class="academy-banner-copy">
				<p>ACADEMY</p>
				<h2 id="academy-title">アカデミー</h2>
				<p>FC大阪CRAVOアカデミーは、サッカーを始める年代からしっかり基礎を身につけられる環境づくりを大切にしています。活動内容・コース・見学や体験のお申込みは、アカデミーの案内をご覧ください。</p>
			</div>
			<a class="academy-button" href="<?php echo esc_url( get_option( 'fc_cravo_academy_url', home_url( '/school/' ) ) ); ?>"<?php if ( get_option( 'fc_cravo_academy_url' ) ) : ?> target="_blank" rel="noopener noreferrer" aria-label="アカデミー公式サイトを見る（新しいタブで開きます）"<?php endif; ?>>アカデミー公式サイトを見る <span aria-hidden="true">↗</span></a>
		</div>
	</section>

	<section class="quick-links">
		<div class="container quick-link-grid">
			<a href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><small>MATCH</small><strong>試合日程・結果</strong></a>
			<a href="<?php echo esc_url( home_url( '/players/' ) ); ?>"><small>TEAM</small><strong>選手・スタッフ</strong></a>
			<a href="<?php echo esc_url( home_url( '/school/' ) ); ?>"><small>SCHOOL</small><strong>スクール・レッスン</strong></a>
			<a href="<?php echo esc_url( home_url( '/partner/' ) ); ?>"><small>PARTNER</small><strong>スポンサー募集</strong></a>
		</div>
	</section>

	<section class="section vision-section">
		<div class="container vision-grid">
			<div class="vision-image">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/club-about.jpg' ) ); ?>" alt="" loading="lazy">
			</div>
			<div class="vision-copy"><p class="eyebrow">CLUB VISION</p><h2>大阪から、<br>サッカーの未来をつくる。</h2><p>クラブ理念・ビジョン・活動方針は正式原稿確定後に掲載します。</p><a class="button button-primary" href="<?php echo esc_url( home_url( '/club/' ) ); ?>">クラブについて</a></div>
		</div>
	</section>

	<section class="recruit-cta">
		<div class="container recruit-inner">
			<p>PLAYER RECRUITMENT</p>
			<h2>挑戦は、ここから。</h2>
			<a class="button button-light" href="<?php echo esc_url( home_url( '/player/' ) ); ?>">入団希望者へ</a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
