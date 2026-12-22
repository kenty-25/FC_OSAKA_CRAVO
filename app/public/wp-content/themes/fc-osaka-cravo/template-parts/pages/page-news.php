<?php

/**
 * Page component: News.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
$queried_object = get_queried_object();
$post_type      = ($queried_object instanceof WP_Post && 'events' === $queried_object->post_name) || is_post_type_archive('event') ? 'event' : 'news';
$dummy_preview  = isset($_GET['preview']) && 'cravo-news' === sanitize_key(wp_unslash($_GET['preview']));
$paged = max(1, (int) get_query_var('paged'));
$selected_category = 'news' === $post_type && isset($_GET['news_filter']) && is_string($_GET['news_filter']) ? sanitize_title(wp_unslash($_GET['news_filter'])) : '';
$news_categories = 'news' === $post_type ? get_terms(array(
	'taxonomy'   => 'news_category',
	'hide_empty' => true,
	'orderby'    => 'name',
	'order'      => 'ASC',
)) : array();
$query_args = array(
	'post_type'      => $post_type,
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
);
if ('news' === $post_type && '' !== $selected_category) {
	$query_args['tax_query'] = array(
		array(
			'taxonomy' => 'news_category',
			'field'    => 'slug',
			'terms'    => $selected_category,
		),
	);
}
$items = new WP_Query($query_args);
$news_archive_url = home_url('/news/');
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="news-hero">
		<div class="container">
			<p><?php echo 'event' === $post_type ? 'EVENT' : 'NEWS'; ?></p>
			<?php fc_cravo_page_breadcrumb('event' === $post_type ? 'イベント' : 'ニュース'); ?><h1>
				<?php echo 'event' === $post_type ? 'イベント' : 'ニュース'; ?></h1><span>FC大阪CRAVOの最新情報をお届けします。</span>
		</div>
	</section>
	<section class="news-page">
		<div class="container">
			<nav class="news-filter" aria-label="ニュースカテゴリー">
				<a class="<?php echo '' === $selected_category ? 'is-active' : ''; ?>"
					href="<?php echo esc_url($news_archive_url); ?>" <?php if ('' === $selected_category) : ?>
					aria-current="page" <?php endif; ?>>すべて</a>
				<?php if (! is_wp_error($news_categories)) : ?>
					<?php foreach ($news_categories as $news_category) : ?>
						<a class="<?php echo $selected_category === $news_category->slug ? 'is-active' : ''; ?>"
							href="<?php echo esc_url(add_query_arg('news_filter', $news_category->slug, $news_archive_url)); ?>"
							<?php if ($selected_category === $news_category->slug) : ?> aria-current="page"
							<?php endif; ?>><?php echo esc_html($news_category->name); ?></a>
					<?php endforeach; ?>
				<?php endif; ?>
			</nav>
			<?php if ($items->have_posts()) : ?>
				<?php $posts = $items->posts;
				$featured = array_shift($posts); ?>
				<section class="news-featured">
					<header class="news-section-heading">
						<p>LATEST NEWS</p>
						<h2>最新のお知らせ</h2>
					</header>
					<article class="news-featured-card">
						<a class="news-featured-media" href="<?php echo esc_url(get_permalink($featured)); ?>">
							<?php if (has_post_thumbnail($featured->ID)) : echo get_the_post_thumbnail($featured->ID, 'large', array('loading' => 'eager'));
							else : ?><span>CRAVO
									NEWS</span><?php endif; ?>
						</a>
						<div class="news-featured-copy">
							<time
								datetime="<?php echo esc_attr(get_the_date('c', $featured)); ?>"><?php echo esc_html(get_the_date('Y.m.d', $featured)); ?></time>
							<?php fc_cravo_render_news_category_links($featured->ID); ?>
							<h3><a
									href="<?php echo esc_url(get_permalink($featured)); ?>"><?php echo esc_html(get_the_title($featured)); ?></a>
							</h3>
							<p><?php echo esc_html(wp_trim_words(get_the_excerpt($featured), 42, '…')); ?></p>
							<a class="news-read-more" href="<?php echo esc_url(get_permalink($featured)); ?>">記事を読む <span
									aria-hidden="true">↗</span></a>
						</div>
					</article>
				</section>
				<section class="news-list-section">
					<header class="news-section-heading">
						<p>ALL NEWS</p>
						<h2>ニュース一覧</h2>
					</header>
					<div class="news-card-grid">
						<?php foreach ($posts as $post) : setup_postdata($post); ?>
							<article class="news-card">
								<a class="news-card-media"
									href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) : the_post_thumbnail('medium_large', array('loading' => 'lazy'));
																										else : ?><span>CRAVO</span><?php endif; ?></a>
								<div class="news-card-body">
									<div><time
											datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time><?php fc_cravo_render_news_category_links(get_the_ID()); ?>
									</div>
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								</div>
							</article>
						<?php endforeach;
						wp_reset_postdata(); ?>
					</div>
				</section>
				<?php
				echo '<nav class="news-pagination" aria-label="ニュースページ">';
				echo wp_kses_post(paginate_links(array('total' => $items->max_num_pages, 'current' => $paged, 'type' => 'list', 'prev_text' => '←', 'next_text' => '→', 'add_args' => '' !== $selected_category ? array('news_filter' => $selected_category) : false)));
				echo '</nav>';
				?>
			<?php elseif ('' !== $selected_category) : ?>
				<div class="news-empty">
					<p>このカテゴリーの記事はまだありません。</p>
					<a href="<?php echo esc_url($news_archive_url); ?>">すべてのニュースを見る</a>
				</div>
			<?php else : ?>
				<?php if ($dummy_preview) : ?>
					<article class="news-article-preview">
						<nav class="news-breadcrumb" aria-label="パンくず"><a
								href="<?php echo esc_url(home_url('/')); ?>">HOME</a><span>/</span><a
								href="<?php echo esc_url(remove_query_arg('preview')); ?>">NEWS</a><span>/</span><strong>DETAIL</strong>
						</nav>
						<header class="news-article-header">
							<div class="news-article-meta"><span class="news-label">チーム</span><time
									datetime="2026-04-01">2026.04.01</time></div>
							<h2 class="news-article-title">FC大阪CRAVOからのお知らせ</h2>
							<p class="news-article-lead">大阪から、女子サッカーの未来へ。クラブの最新情報をお届けします。</p>
						</header>
						<div class="news-article-layout">
							<div>
								<div class="news-article-preview-media">CRAVO NEWS</div>
								<div class="news-article-preview-body">
									<p>これはニュース詳細ページの表示サンプルです。</p>
									<p>管理画面から記事を登録すると、実際の記事タイトル、本文、アイキャッチ画像、カテゴリーがこのレイアウトで表示されます。</p>
									<p>選手・スタッフ・試合・地域活動など、FC大阪CRAVOの活動を通じて、応援してくださる皆さまと未来をつくっていきます。</p>
								</div>
								<div class="news-share">
									<span>SHARE</span>
									<a href="<?php echo esc_url('https://twitter.com/intent/tweet?url=' . rawurlencode(get_permalink()) . '&text=' . rawurlencode(get_the_title())); ?>"
										target="_blank" rel="noopener noreferrer" aria-label="Xでシェア（新しいタブで開きます）">X</a>
									<a href="<?php echo esc_url('https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode(get_permalink())); ?>"
										target="_blank" rel="noopener noreferrer" aria-label="Facebookでシェア（新しいタブで開きます）">f</a>
									<a href="<?php echo esc_url('https://social-plugins.line.me/lineit/share?url=' . rawurlencode(get_permalink())); ?>"
										target="_blank" rel="noopener noreferrer" aria-label="LINEでシェア（新しいタブで開きます）">LINE</a>
								</div>
							</div>
							<aside class="news-article-aside">
								<strong>NEWS MENU</strong>
								<a href="<?php echo esc_url(remove_query_arg('preview')); ?>">ニュース一覧 <span>→</span></a>
								<a href="<?php echo esc_url(home_url('/events/')); ?>">イベント情報 <span>→</span></a>
								<div class="news-article-aside-cta"><small>JOIN CRAVO</small><b>未来への挑戦を<br>応援しよう。</b><a
										href="<?php echo esc_url(home_url('/partner/')); ?>">クラブを支援する →</a></div>
							</aside>
						</div>
					</article>
				<?php else : ?>
					<section class="news-preview" aria-label="ニュース表示サンプル">
						<div class="news-preview-notice">表示サンプル（管理画面から記事を登録すると実データに切り替わります）</div>
						<section class="news-featured">
							<header class="news-section-heading">
								<p>LATEST NEWS</p>
								<h2>最新のお知らせ</h2>
							</header>
							<article class="news-featured-card">
								<div class="news-featured-media"><span>CRAVO NEWS</span></div>
								<div class="news-featured-copy">
									<div><time datetime="2026-04-01">2026.04.01</time><span class="news-label">チーム</span></div>
									<h3>FC大阪CRAVOからのお知らせ</h3>
									<p>クラブからの最新情報をここに掲載します。記事を登録すると、このエリアにアイキャッチ画像と本文の抜粋が表示されます。</p>
									<a class="news-read-more" href="<?php echo esc_url(add_query_arg('preview', 'cravo-news')); ?>">記事を読む
										<span aria-hidden="true">↗</span></a>
								</div>
							</article>
						</section>
						<section id="news-list" class="news-list-section">
							<header class="news-section-heading">
								<p>ALL NEWS</p>
								<h2>ニュース一覧</h2>
							</header>
							<div class="news-card-grid">
								<?php foreach (array('新シーズンに向けたチーム活動のお知らせ', '地域イベントへの参加について', 'スクール体験会のご案内', '試合日程決定のお知らせ', 'パートナー企業紹介', '選手・スタッフからのメッセージ') as $index => $dummy_title) : ?>
									<article class="news-card">
										<div class="news-card-media"><span>CRAVO</span></div>
										<div class="news-card-body">
											<div><time
													datetime="2026-03-<?php echo esc_attr(10 + $index); ?>">2026.03.<?php echo esc_html(10 + $index); ?></time><span
													class="news-label">お知らせ</span></div>
											<h3><?php echo esc_html($dummy_title); ?></h3>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</section>
					</section>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>
</main>
