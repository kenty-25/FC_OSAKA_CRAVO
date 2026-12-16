<?php
/**
 * Front page.
 *
 * @package FC_Osaka_CRAVO
 */

get_header();

$hero_image   = fc_cravo_hero_image_url();
$catchcopy_en = fc_cravo_get_catchcopy_en();
$catchcopy    = fc_cravo_get_catchcopy();
$hero_lines   = 'Challenge for the Future' === $catchcopy_en ? array( 'Challenge', 'for the Future' ) : array( $catchcopy_en );

$next_match = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'ASC',
	'no_found_rows'  => true,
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
	'no_found_rows'  => true,
	'meta_query'     => array(
		array( 'key' => '_fc_cravo_match_status', 'value' => 'finished', 'compare' => '=' ),
	),
) );
$news = new WP_Query( array(
	'post_type'      => 'news',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
) );
$ranking = new WP_Query( array(
	'post_type'      => 'ranking',
	'posts_per_page' => 5,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_rank',
	'orderby'        => 'meta_value_num',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$foundation = get_option( 'fc_cravo_foundation', '2013年' );
$hometown   = get_option( 'fc_cravo_hometown', '大阪府守口市・門真市' );
$mission    = get_option( 'fc_cravo_mission', 'サッカーを通じて地域に愛されるクラブを目指す' );

$academy_url      = get_option( 'fc_cravo_academy_url' );
$academy_external = (bool) $academy_url;
$academy_url      = $academy_url ?: home_url( '/school/' );

$instagram_accounts = array(
	array(
		'name'     => 'FC大阪CRAVO',
		'handle'   => '@fcosaka_cravo',
		'posts'    => fc_cravo_get_instagram_media( 'fc_cravo_instagram_access_token', 'fcosaka_cravo', 'FC大阪CRAVO' ),
		'url'      => trim( (string) get_option( 'fc_cravo_instagram_url', '' ) ) ?: 'https://www.instagram.com/fcosaka_cravo/',
	),
	array(
		'name'     => 'スクール',
		'handle'   => '@osakapioneu15',
		'posts'    => fc_cravo_get_instagram_media( 'fc_cravo_instagram_school_access_token', 'osakapioneu15', 'スクール' ),
		'url'      => trim( (string) get_option( 'fc_cravo_instagram_school_url', '' ) ) ?: 'https://www.instagram.com/osakapioneu15/',
	),
);

$ticker = array( 'CHALLENGE FOR THE FUTURE', 'FC OSAKA CRAVO', 'OSAKA — MORIGUCHI / KADOMA', 'WOMEN\'S FOOTBALL' );
?>
<main id="main" class="fc-main fc-home" tabindex="-1">
	<section class="fc-hero" aria-labelledby="hero-title">
		<div class="fc-hero__media">
			<img src="<?php echo esc_url( $hero_image ); ?>" alt="" width="1600" height="1200" fetchpriority="high" decoding="async">
		</div>
		<div class="fc-container fc-hero__inner">
			<div class="fc-hero__top">
				<p class="fc-hero__kicker"><span>FC OSAKA CRAVO</span><span>OSAKA, JAPAN</span></p>
				<h1 id="hero-title" class="fc-hero__title" aria-label="<?php echo esc_attr( $catchcopy_en . ' — ' . $catchcopy ); ?>">
					<?php foreach ( $hero_lines as $line ) : ?><span aria-hidden="true"><?php echo esc_html( $line ); ?></span><?php endforeach; ?>
				</h1>
			</div>
			<div class="fc-hero__bottom">
				<p class="fc-hero__lead"><?php echo esc_html( $catchcopy ); ?></p>
				<div class="fc-hero__actions">
					<a class="fc-btn fc-btn--primary fc-btn--lg" href="<?php echo esc_url( home_url( '/player/' ) ); ?>"><span>入団希望者へ</span></a>
					<a class="fc-btn fc-btn--light fc-btn--lg" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span>試合日程・結果</span></a>
				</div>
			</div>
			<a class="fc-hero__scroll" href="#match-center"><span>SCROLL</span></a>
		</div>
		<div class="fc-ticker" aria-hidden="true">
			<div class="fc-ticker__track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<ul>
						<?php foreach ( $ticker as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
						<?php foreach ( $ticker as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
					</ul>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<section class="fc-section fc-matchcenter" id="match-center" aria-labelledby="match-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">MATCH CENTER</p>
				<h2 id="match-title" class="fc-heading__title">試合情報</h2>
				<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span>試合日程・結果</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
			</header>
			<div class="fc-matchcenter__grid<?php echo $ranking->have_posts() ? ' has-ranking' : ''; ?>" data-reveal>
				<article class="fc-match fc-match--next">
					<p class="fc-match__label">NEXT MATCH</p>
					<?php if ( $next_match->have_posts() ) : while ( $next_match->have_posts() ) : $next_match->the_post(); ?>
						<?php
						$match_date = get_post_meta( get_the_ID(), '_fc_cravo_match_date', true );
						$match_ts   = $match_date ? strtotime( $match_date ) : false;
						$kickoff    = get_post_meta( get_the_ID(), '_fc_cravo_kickoff', true );
						$location   = strtoupper( (string) get_post_meta( get_the_ID(), '_fc_cravo_location', true ) );
						?>
						<div class="fc-match__date">
							<?php if ( $match_ts ) : ?>
								<time datetime="<?php echo esc_attr( $match_date ); ?>"><strong><?php echo esc_html( wp_date( 'n.j', $match_ts ) ); ?></strong><span><?php echo esc_html( wp_date( 'D', $match_ts ) ); ?></span></time>
							<?php endif; ?>
							<?php if ( $kickoff ) : ?><span class="fc-match__kickoff">KICK OFF <b><?php echo esc_html( $kickoff ); ?></b></span><?php endif; ?>
						</div>
						<h3 class="fc-match__team"><span>VS</span> <?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_opponent', true ) ?: '対戦相手未設定' ); ?></h3>
						<p class="fc-match__venue"><?php if ( $location ) : ?><b><?php echo esc_html( $location ); ?></b><?php endif; ?><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_venue', true ) ?: '会場未設定' ); ?></p>
						<a class="fc-btn fc-btn--primary" href="<?php the_permalink(); ?>"><span>試合詳細へ</span></a>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<p class="fc-match__tba" aria-hidden="true">TBA</p>
						<p class="fc-match__empty">次回試合は未定です</p>
						<p class="fc-match__note">試合日程が決まり次第、こちらでお知らせします。</p>
					<?php endif; ?>
				</article>
				<article class="fc-match fc-match--result">
					<p class="fc-match__label">LATEST RESULT</p>
					<?php if ( $latest_result->have_posts() ) : while ( $latest_result->have_posts() ) : $latest_result->the_post(); ?>
						<p class="fc-match__score"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_score_home', true ) ); ?><i>-</i><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_score_away', true ) ); ?></p>
						<h3 class="fc-match__team"><span>VS</span> <?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_opponent', true ) ?: '対戦相手未設定' ); ?></h3>
						<a class="fc-btn fc-btn--outline" href="<?php the_permalink(); ?>"><span>試合レポートへ</span></a>
					<?php endwhile; wp_reset_postdata(); else : ?>
						<p class="fc-match__tba" aria-hidden="true">VS</p>
						<p class="fc-match__empty">結果は未登録です</p>
						<p class="fc-match__note">試合終了後にスコアを更新します。</p>
					<?php endif; ?>
				</article>
				<?php if ( $ranking->have_posts() ) : ?>
					<aside class="fc-ranking" aria-labelledby="ranking-title">
						<h3 id="ranking-title" class="fc-match__label">RANKING</h3>
						<table>
							<thead><tr><th scope="col">順位</th><th scope="col">チーム</th><th scope="col">勝点</th></tr></thead>
							<tbody>
								<?php while ( $ranking->have_posts() ) : $ranking->the_post(); ?>
									<tr><td><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_rank', true ) ); ?></td><th scope="row"><?php the_title(); ?></th><td><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_points', true ) ); ?></td></tr>
								<?php endwhile; wp_reset_postdata(); ?>
							</tbody>
						</table>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="fc-section fc-news" aria-labelledby="news-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">LATEST NEWS</p>
				<h2 id="news-title" class="fc-heading__title">ニュース</h2>
				<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><span>ニュース一覧</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
			</header>
			<?php if ( $news->have_posts() ) : ?>
				<div class="fc-news__grid" data-reveal>
					<?php while ( $news->have_posts() ) : $news->the_post(); ?>
						<article class="fc-news-card">
							<a class="fc-news-card__link" href="<?php the_permalink(); ?>">
								<div class="fc-news-card__media">
									<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); else : ?><img class="is-emblem" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" loading="lazy" width="80" height="97"><?php endif; ?>
								</div>
								<div class="fc-news-card__body">
									<p class="fc-news-card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time></p>
									<h3><?php the_title(); ?></h3>
								</div>
							</a>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="fc-empty" data-reveal>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" width="64" height="78" loading="lazy">
					<p class="fc-empty__title">ニュースは準備中です</p>
					<p>試合・クラブ・スクール・地域活動の最新情報を、順次お届けします。</p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="fc-section fc-explore" aria-labelledby="explore-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">EXPLORE</p>
				<h2 id="explore-title" class="fc-heading__title">CRAVOをもっと知る</h2>
			</header>
			<ul class="fc-explore__grid" data-reveal>
				<li><a href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span class="fc-explore__no">01</span><span class="fc-explore__en">MATCH</span><strong>試合日程・結果</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/players/' ) ); ?>"><span class="fc-explore__no">02</span><span class="fc-explore__en">TEAM</span><strong>選手・スタッフ</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/school/' ) ); ?>"><span class="fc-explore__no">03</span><span class="fc-explore__en">ACADEMY</span><strong>スクール・レッスン</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/recruitment/' ) ); ?>"><span class="fc-explore__no">04</span><span class="fc-explore__en">PARTNER</span><strong>スポンサー募集</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
			</ul>
		</div>
	</section>

	<section class="fc-section fc-vision" aria-labelledby="vision-title">
		<div class="fc-container fc-vision__grid">
			<div class="fc-vision__media" data-reveal>
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/club-about.jpg' ) ); ?>" alt="試合前に円陣を組むFC大阪CRAVOの選手たち" width="1200" height="800" loading="lazy" decoding="async">
			</div>
			<div class="fc-vision__copy" data-reveal>
				<p class="fc-eyebrow">CLUB VISION</p>
				<h2 id="vision-title" class="fc-vision__title">大阪から、<br>サッカーの未来を<br>つくる。</h2>
				<p><?php echo esc_html( $mission ); ?></p>
				<dl class="fc-vision__facts">
					<div><dt>設立</dt><dd><?php echo esc_html( $foundation ); ?></dd></div>
					<div><dt>ホームタウン</dt><dd><?php echo esc_html( $hometown ); ?></dd></div>
				</dl>
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/club/' ) ); ?>"><span>クラブについて</span></a>
			</div>
		</div>
	</section>

	<section class="fc-section fc-academy" aria-labelledby="academy-title">
		<div class="fc-container fc-academy__inner" data-reveal>
			<div>
				<p class="fc-eyebrow">ACADEMY</p>
				<h2 id="academy-title" class="fc-heading__title">アカデミー</h2>
				<p>サッカーを始める年代からしっかり基礎を身につけられる環境づくりを大切にしています。活動内容・コース・見学や体験のお申込みは、アカデミーの案内をご覧ください。</p>
			</div>
			<a class="fc-btn fc-btn--primary fc-btn--lg" href="<?php echo esc_url( $academy_url ); ?>"<?php if ( $academy_external ) : ?> target="_blank" rel="noopener noreferrer" aria-label="アカデミー公式サイトを見る（新しいタブで開きます）"<?php endif; ?>><span>アカデミーを見る</span></a>
		</div>
	</section>

	<section class="fc-section fc-instagram" aria-labelledby="instagram-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">FOLLOW US</p>
				<h2 id="instagram-title" class="fc-heading__title">Instagram</h2>
				<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><span>ギャラリーを見る</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
			</header>
			<div class="fc-instagram__accounts" data-reveal>
				<?php foreach ( $instagram_accounts as $account ) : ?>
					<div class="fc-instagram__account">
						<div class="fc-instagram__head">
							<h3><?php echo esc_html( $account['name'] ); ?> <small><?php echo esc_html( $account['handle'] ); ?></small></h3>
							<a class="fc-btn fc-btn--outline fc-btn--sm" href="<?php echo esc_url( $account['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $account['name'] . 'のInstagramをフォロー（新しいタブで開きます）' ); ?>"><span>フォロー</span></a>
						</div>
						<?php if ( is_wp_error( $account['posts'] ) ) : ?>
							<?php if ( current_user_can( 'manage_options' ) ) : ?><p class="fc-instagram__notice" role="status"><?php echo esc_html( $account['posts']->get_error_message() ); ?></p><?php endif; ?>
							<p class="fc-instagram__empty">最新の投稿はInstagramでご覧ください。</p>
						<?php elseif ( ! empty( $account['posts'] ) ) : ?>
							<ul class="fc-instagram__grid">
								<?php foreach ( $account['posts'] as $instagram_post ) : ?>
									<li><a href="<?php echo esc_url( $instagram_post['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $instagram_post['alt'] . '（新しいタブで開きます）' ); ?>"><img src="<?php echo esc_url( $instagram_post['image_url'] ); ?>" alt="<?php echo esc_attr( $instagram_post['alt'] ); ?>" loading="lazy" decoding="async"></a></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p class="fc-instagram__empty">最新の投稿はInstagramでご覧ください。</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/partners' ); ?>
</main>
<?php get_footer(); ?>
