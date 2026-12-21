<?php
/**
 * Page component: Matches.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
$selected_season = isset( $_GET['season'] ) ? sanitize_text_field( wp_unslash( $_GET['season'] ) ) : '';

$season_query = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_season',
	'orderby'        => 'meta_value',
	'order'          => 'DESC',
) );
$seasons = array();
if ( $season_query->have_posts() ) {
	while ( $season_query->have_posts() ) {
		$season_query->the_post();
		$season = get_post_meta( get_the_ID(), '_fc_cravo_season', true );
		if ( $season ) {
			$seasons[ $season ] = $season;
		}
	}
	wp_reset_postdata();
}
if ( '' === $selected_season && $seasons ) {
	$selected_season = reset( $seasons );
}

$match_args = array(
	'post_type'      => 'match',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'DESC',
);
if ( $selected_season ) {
	$match_args['meta_query'] = array(
		array(
			'key'     => '_fc_cravo_season',
			'value'   => $selected_season,
			'compare' => '=',
		),
	);
}
$matches = new WP_Query( $match_args );
?>
<main id="main" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/components/page-hero', null, array( 'eyebrow' => 'MATCH', 'title' => '試合情報' ) ); ?>
	<section class="section">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'SCHEDULE & RESULT', 'title' => '試合一覧' ) ); ?>
			<nav class="season-tabs" aria-label="シーズン一覧">
				<?php if ( $seasons ) : ?>
					<?php foreach ( $seasons as $season ) : ?>
						<a class="<?php echo $selected_season === $season ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'season', $season, get_permalink() ) ); ?>"<?php if ( $selected_season === $season ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $season ); ?></a>
					<?php endforeach; ?>
				<?php else : ?>
					<span class="season-empty">シーズン未登録</span>
				<?php endif; ?>
			</nav>
			<?php if ( $matches->have_posts() ) : ?>
				<div class="season-match-list">
					<?php while ( $matches->have_posts() ) : $matches->the_post(); ?>
						<?php
						$date = get_post_meta( get_the_ID(), '_fc_cravo_match_date', true );
						$kickoff = get_post_meta( get_the_ID(), '_fc_cravo_kickoff', true );
						$opponent = get_post_meta( get_the_ID(), '_fc_cravo_opponent', true );
						$venue = get_post_meta( get_the_ID(), '_fc_cravo_venue', true );
						$competition = get_post_meta( get_the_ID(), '_fc_cravo_competition', true );
						$status = get_post_meta( get_the_ID(), '_fc_cravo_match_status', true );
						$home_score = get_post_meta( get_the_ID(), '_fc_cravo_score_home', true );
						$away_score = get_post_meta( get_the_ID(), '_fc_cravo_score_away', true );
						$status_labels = array( 'scheduled' => '予定', 'finished' => '終了', 'postponed' => '延期', 'cancelled' => '中止' );
						?>
						<article class="season-match-card">
							<div class="season-match-date">
								<span><?php echo esc_html( $date ? wp_date( 'n/j', strtotime( $date ) ) : '日程未定' ); ?></span>
								<time><?php echo esc_html( $kickoff ); ?></time>
							</div>
							<div class="season-match-main">
								<p><?php echo esc_html( $competition ?: '大会名未設定' ); ?></p>
								<h2><?php echo esc_html( $opponent ?: '対戦相手未設定' ); ?></h2>
								<small><?php echo esc_html( $venue ?: '会場未設定' ); ?></small>
							</div>
							<div class="season-match-score">
								<span class="status-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $status_labels[ $status ] ?? '状態未設定' ); ?></span>
								<?php if ( 'finished' === $status ) : ?>
									<strong><?php echo esc_html( $home_score ); ?> - <?php echo esc_html( $away_score ); ?></strong>
								<?php endif; ?>
							</div>
							<a class="season-match-detail" href="<?php the_permalink(); ?>">詳細を見る</a>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p class="empty-state-inline">試合情報は準備中です。</p>
			<?php endif; ?>
		</div>
	</section>
</main>