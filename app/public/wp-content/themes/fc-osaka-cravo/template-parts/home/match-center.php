<?php
/**
 * Home page component: Match Center.
 *
 * @package FC_Osaka_CRAVO
 */

$next_match    = $args['next_match'];
$latest_result = $args['latest_result'];
$ranking       = $args['ranking'];
?>
	<section class="fc-section fc-matchcenter" id="match-center" aria-labelledby="match-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">MATCH CENTER</p>
				<h2 id="match-title" class="fc-heading__title">試合情報</h2>
				<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span>試合日程・結果</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
			</header>
			<div class="fc-matchcenter__grid" data-reveal>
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
			</div>
			<section class="fc-ranking" aria-labelledby="ranking-title" data-reveal>
				<header class="fc-ranking__header">
					<div>
						<p class="fc-ranking__eyebrow">LEAGUE STANDINGS</p>
						<h3 id="ranking-title" class="fc-ranking__title">順位表</h3>
					</div>
					<p class="fc-ranking__caption">登録チームの最新成績</p>
				</header>
				<?php if ( $ranking->have_posts() ) : ?>
					<p class="fc-ranking__scroll-hint">左右にスクロールして全項目を確認できます。</p>
					<div class="fc-ranking__table-wrap">
						<table>
							<thead>
								<tr>
									<th scope="col" class="fc-ranking__rank">順位</th>
									<th scope="col">チーム</th>
									<th scope="col" class="fc-ranking__number">試合</th>
									<th scope="col" class="fc-ranking__number">勝点</th>
									<th scope="col" class="fc-ranking__number">得失点差</th>
								</tr>
							</thead>
							<tbody>
								<?php while ( $ranking->have_posts() ) : $ranking->the_post(); ?>
									<?php
									$ranking_team = get_the_title();
									$is_cravo_team = false !== stripos( $ranking_team, 'CRAVO' );
									?>
									<tr class="fc-ranking__row<?php echo $is_cravo_team ? ' fc-ranking__row--self' : ''; ?>">
										<td class="fc-ranking__rank"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_rank', true ) ); ?></td>
										<th scope="row">
											<span class="fc-ranking__team">
												<?php if ( $is_cravo_team ) : ?>
													<img class="fc-ranking__crest" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" width="26" height="30" loading="lazy" decoding="async">
												<?php endif; ?>
												<span><?php echo esc_html( $ranking_team ); ?></span>
											</span>
										</th>
										<td class="fc-ranking__number"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_games', true ) ); ?></td>
										<td class="fc-ranking__number"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_points', true ) ); ?></td>
										<td class="fc-ranking__number"><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_goal_diff', true ) ); ?></td>
									</tr>
								<?php endwhile; wp_reset_postdata(); ?>
							</tbody>
						</table>
					</div>
				<?php else : ?>
					<p class="fc-ranking__empty">順位表は現在準備中です。</p>
					<p class="fc-ranking__note">順位表データが登録されると、ここに表示されます。</p>
				<?php endif; ?>
			</section>
		</div>
	</section>
