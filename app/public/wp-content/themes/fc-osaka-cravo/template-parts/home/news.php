<?php
/**
 * Home page component: News.
 *
 * @package FC_Osaka_CRAVO
 */

$news = $args['news'];
?>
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
