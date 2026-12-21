<?php
/**
 * Page component: Single Match.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main match-detail-page" tabindex="-1">
	<?php while ( have_posts() ) : ?>
		<?php
		the_post();
		$post_id       = get_the_ID();
		$match_date    = get_post_meta( $post_id, '_fc_cravo_match_date', true );
		$date_timestamp = $match_date ? strtotime( $match_date ) : false;
		$kickoff       = get_post_meta( $post_id, '_fc_cravo_kickoff', true );
		$opponent      = get_post_meta( $post_id, '_fc_cravo_opponent', true );
		$venue         = get_post_meta( $post_id, '_fc_cravo_venue', true );
		$competition   = get_post_meta( $post_id, '_fc_cravo_competition', true );
		$status        = get_post_meta( $post_id, '_fc_cravo_match_status', true );
		$home_score    = get_post_meta( $post_id, '_fc_cravo_score_home', true );
		$away_score    = get_post_meta( $post_id, '_fc_cravo_score_away', true );
		$location      = get_post_meta( $post_id, '_fc_cravo_location', true );
		$status_labels = array(
			'scheduled' => '予定',
			'finished'  => '試合終了',
			'postponed' => '延期',
			'cancelled' => '中止',
		);
		$status_label  = isset( $status_labels[ $status ] ) ? $status_labels[ $status ] : '試合情報';
		$status_class  = sanitize_html_class( $status );
		$location      = 'away' === $location ? 'away' : 'home';
		$season_terms  = get_the_terms( $post_id, 'match_season' );
		$season        = is_array( $season_terms ) && ! empty( $season_terms )
			? $season_terms[0]->name
			: get_post_meta( $post_id, '_fc_cravo_season', true );
		$has_report    = '' !== trim( (string) get_post_field( 'post_content', $post_id ) );
		?>
		<article <?php post_class( 'match-detail' ); ?>>
			<header class="match-detail-hero">
				<div class="container">
					<nav class="page-hero-breadcrumb" aria-label="パンくずリスト">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( home_url( '/matches/' ) ); ?>">試合情報</a>
						<span aria-hidden="true">/</span>
						<span aria-current="page"><?php the_title(); ?></span>
					</nav>
					<div class="match-detail-heading">
						<div class="match-detail-heading__meta">
							<p class="fc-eyebrow">MATCH DETAILS</p>
							<span class="match-detail-status is-<?php echo esc_attr( $status_class ); ?>"><?php echo esc_html( $status_label ); ?></span>
						</div>
						<h1><?php the_title(); ?></h1>
						<?php if ( $competition || $season ) : ?>
							<p class="match-detail-heading__sub">
								<?php if ( $competition ) : ?><span><?php echo esc_html( $competition ); ?></span><?php endif; ?>
								<?php if ( $competition && $season ) : ?><span aria-hidden="true">/</span><?php endif; ?>
								<?php if ( $season ) : ?><span><?php echo esc_html( $season ); ?></span><?php endif; ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</header>

			<section class="match-detail-content" aria-label="試合概要">
				<div class="container">
					<div class="match-detail-scoreboard">
						<div class="match-detail-team">
							<span class="match-detail-team__side"><?php echo 'home' === $location ? 'HOME' : 'AWAY'; ?></span>
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" width="76" height="92" alt="" loading="lazy">
							<strong><?php echo esc_html( fc_cravo_club_label() ); ?></strong>
						</div>
						<div class="match-detail-score">
							<?php if ( $date_timestamp ) : ?>
								<time class="match-detail-score__date" datetime="<?php echo esc_attr( $match_date ); ?>"><?php echo esc_html( wp_date( 'Y年n月j日（D）', $date_timestamp ) ); ?></time>
							<?php else : ?>
								<span class="match-detail-score__date">日程未定</span>
							<?php endif; ?>
							<strong>
								<?php if ( 'finished' === $status ) : ?>
									<?php echo esc_html( $home_score ); ?><span>-</span><?php echo esc_html( $away_score ); ?>
								<?php elseif ( 'scheduled' === $status || '' === $status ) : ?>
									VS
								<?php else : ?>
									—
								<?php endif; ?>
							</strong>
							<?php if ( $kickoff ) : ?>
								<span class="match-detail-score__kickoff">KICK OFF <time><?php echo esc_html( $kickoff ); ?></time></span>
							<?php endif; ?>
						</div>
						<div class="match-detail-team match-detail-team--opponent">
							<span class="match-detail-team__side"><?php echo 'home' === $location ? 'AWAY' : 'HOME'; ?></span>
							<div class="match-detail-opponent-mark" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( $opponent ?: 'VS', 1, '' ) ); ?></div>
							<strong><?php echo esc_html( $opponent ?: '対戦相手未定' ); ?></strong>
						</div>
					</div>

					<dl class="match-detail-facts">
						<?php if ( $season ) : ?>
							<div><dt>シーズン</dt><dd><?php echo esc_html( $season ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $competition ) : ?>
							<div><dt>大会</dt><dd><?php echo esc_html( $competition ); ?></dd></div>
						<?php endif; ?>
						<?php if ( $venue ) : ?>
							<div><dt>会場</dt><dd><?php echo esc_html( $venue ); ?></dd></div>
						<?php endif; ?>
					</dl>

					<?php if ( has_post_thumbnail() || $has_report ) : ?>
						<section class="match-detail-report" aria-labelledby="match-report-title">
							<header class="match-detail-section-heading">
								<p class="fc-eyebrow">MATCH REPORT</p>
								<h2 id="match-report-title">試合レポート</h2>
							</header>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="match-detail-report__image"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></div>
							<?php endif; ?>
							<?php if ( $has_report ) : ?>
								<div class="match-detail-report__body"><?php the_content(); ?></div>
							<?php endif; ?>
						</section>
					<?php endif; ?>

					<div class="match-detail-footer">
						<a class="match-detail-back" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>">
							<span aria-hidden="true">←</span> 試合一覧へ戻る
						</a>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>