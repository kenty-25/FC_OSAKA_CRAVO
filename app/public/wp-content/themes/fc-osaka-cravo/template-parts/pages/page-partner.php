<?php
/**
 * Page component: Partner.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
$rank_labels = fc_cravo_sponsor_rank_labels();
$partner_ranks = get_terms( array( 'taxonomy' => 'sponsor_rank', 'hide_empty' => false ) );
if ( is_wp_error( $partner_ranks ) ) {
	error_log( 'Unable to load sponsor ranks: ' . $partner_ranks->get_error_message() );
	$partner_ranks = array();
}
$rank_order = array_flip( array_map( 'absint', (array) get_option( 'fc_cravo_sponsor_rank_order', array() ) ) );
usort(
	$partner_ranks,
	static function ( $left, $right ) use ( $rank_order ) {
		return ( $rank_order[ $left->term_id ] ?? PHP_INT_MAX ) <=> ( $rank_order[ $right->term_id ] ?? PHP_INT_MAX );
	}
);
$partner_hero_label = get_option( 'fc_cravo_partner_hero_label', 'OUR PARTNERS' );
$partner_hero_kicker = get_option( 'fc_cravo_partner_hero_kicker', 'FC OSAKA CRAVO / PARTNERSHIP' );
$partner_hero_title = get_option( 'fc_cravo_partner_hero_title', "ともに歩む\nパートナー。" );
$partner_hero_lead = get_option( 'fc_cravo_partner_hero_lead', 'FC大阪CRAVOは、選手が挑戦できる環境と、地域の子どもたちがサッカーに出会える場所をつくっています。その歩みをともに支えてくださる皆さまに、心より感謝申し上げます。' );
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="partner-hero">
		<div class="container partner-hero-content"><p><?php echo esc_html( $partner_hero_label ); ?></p><?php fc_cravo_page_breadcrumb( 'パートナー' ); ?><h1><?php echo nl2br( esc_html( $partner_hero_title ) ); ?></h1></div>
	</section>
	<section class="partner-list section">
		<div class="container">
			<div class="partner-page-intro"><p class="partner-intro-kicker"><?php echo esc_html( $partner_hero_kicker ); ?></p><p><?php echo esc_html( $partner_hero_lead ); ?></p></div>
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'WITH CRAVO', 'title' => 'CRAVOと歩む皆さま' ) ); ?>
			<?php foreach ( $partner_ranks as $rank ) : ?>
				<?php $rank_query = new WP_Query( array( 'post_type' => 'sponsor', 'posts_per_page' => 30, 'post_status' => 'publish', 'tax_query' => array( array( 'taxonomy' => 'sponsor_rank', 'field' => 'term_id', 'terms' => $rank->term_id ) ), 'meta_key' => '_fc_cravo_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) ); ?>
				<section class="partner-rank-section">
					<h3><span><?php echo esc_html( $rank_labels[ $rank->name ] ?? 'PARTNER' ); ?></span><?php echo esc_html( $rank->name ); ?></h3>
					<?php if ( $rank_query->have_posts() ) : ?>
						<div class="partner-directory-grid partner-directory-grid-large">
							<?php while ( $rank_query->have_posts() ) : $rank_query->the_post(); ?>
								<?php $url = get_post_meta( get_the_ID(), '_fc_cravo_url', true ); ?>
								<article>
									<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . '（新しいタブで開きます）' ); ?>"><?php endif; ?>
									<div class="partner-logo-image"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); else : ?><span>PARTNER</span><?php endif; ?></div>
									<strong class="partner-logo-name"><?php the_title(); ?></strong>
									<?php if ( $url ) : ?></a><?php endif; ?>
								</article>
							<?php endwhile; ?>
						</div>
					<?php else : ?>
						<p class="partner-empty">掲載企業を準備中です。</p>
					<?php endif; ?>
					<?php wp_reset_postdata(); ?>
				</section>
			<?php endforeach; ?>
			<?php $unranked_query = new WP_Query( array( 'post_type' => 'sponsor', 'posts_per_page' => 30, 'post_status' => 'publish', 'tax_query' => array( array( 'taxonomy' => 'sponsor_rank', 'operator' => 'NOT EXISTS' ) ), 'meta_key' => '_fc_cravo_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) ); ?>
			<?php if ( $unranked_query->have_posts() ) : ?>
				<section class="partner-rank-section">
					<h3><span>PARTNER</span>その他のパートナー</h3>
					<div class="partner-directory-grid partner-directory-grid-large">
						<?php while ( $unranked_query->have_posts() ) : $unranked_query->the_post(); ?>
							<?php $url = get_post_meta( get_the_ID(), '_fc_cravo_url', true ); ?>
							<article>
								<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . '（新しいタブで開きます）' ); ?>"><?php endif; ?>
								<div class="partner-logo-image"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); else : ?><span>PARTNER</span><?php endif; ?></div>
								<strong class="partner-logo-name"><?php the_title(); ?></strong>
								<?php if ( $url ) : ?></a><?php endif; ?>
							</article>
						<?php endwhile; ?>
					</div>
					<?php wp_reset_postdata(); ?>
				</section>
			<?php endif; ?>
		</div>
	</section>
	<section class="partner-values section">
		<div class="container">
			<div class="partner-values-visual">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/partner-vision.png' ) ); ?>" alt="未来へ進む女子サッカー選手" loading="lazy">
				<div class="partner-values-overlay"><p>WITH PARTNERS</p><h2>ともに、<br>未来をつくる。</h2><span>パートナーの皆さまと育てる、女子サッカーのこれから。</span></div>
			</div>
			<div class="partner-values-content">
				<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'OUR PURPOSE', 'title' => '共創する4つのテーマ' ) ); ?>
				<div class="partner-menu-grid">
					<?php foreach ( array( 1, 2, 3, 4 ) as $theme_index ) : ?>
						<?php $theme_title = get_option( 'fc_cravo_partner_theme_' . $theme_index . '_title', array( 1 => '競技環境の充実', 2 => '地域とのつながり', 3 => '女子サッカーの発展', 4 => '企業との共創' )[ $theme_index ] ); ?>
						<?php $theme_text = get_option( 'fc_cravo_partner_theme_' . $theme_index . '_text', array( 1 => '選手が挑戦できる環境づくり', 2 => '地域活動・交流機会の創出', 3 => '次世代につながる普及・育成', 4 => '目的に合わせた取り組みの実現' )[ $theme_index ] ); ?>
						<article><span class="partner-menu-index"><?php echo esc_html( sprintf( '%02d', $theme_index ) ); ?></span><strong><?php echo esc_html( $theme_title ); ?></strong><small><?php echo esc_html( $theme_text ); ?></small></article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	$partner_news = new WP_Query( array(
		'post_type'      => 'news',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
		'tax_query'      => array(
			array(
				'taxonomy' => 'news_category',
				'field'    => 'slug',
				'terms'    => array( 'sponsor', 'partner', 'partnership', 'supporter' ),
			),
		),
	) );
	?>
	<section class="partner-news section">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'PARTNER NEWS', 'title' => 'パートナーに関するお知らせ', 'link_url' => home_url( '/news/' ), 'link_text' => 'ニュース一覧 →' ) ); ?>
			<div class="partner-news-grid">
				<?php if ( $partner_news->have_posts() ) : ?>
					<?php while ( $partner_news->have_posts() ) : $partner_news->the_post(); ?>
						<article><a href="<?php the_permalink(); ?>"><div class="partner-news-media"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); else : ?><span>PARTNER NEWS</span><?php endif; ?></div><div class="partner-news-copy"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><h3><?php the_title(); ?></h3><span>記事を読む →</span></div></a></article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<?php foreach ( array( 'パートナーの皆さまへのお知らせ', '地域とともに取り組む活動レポート', 'CRAVOを支えるパートナー募集について' ) as $index => $dummy_news ) : ?>
						<article><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><div class="partner-news-media"><span>PARTNER NEWS</span></div><div class="partner-news-copy"><time>2026.0<?php echo esc_html( $index + 4 ); ?>.15</time><h3><?php echo esc_html( $dummy_news ); ?></h3><span>記事を読む →</span></div></a></article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="partner-contact section">
		<div class="container partner-contact-inner">
			<div><p>RECRUITMENT</p><h2>スポンサー募集について</h2><span>協賛メニューやご支援方法はこちらをご覧ください。</span></div>
			<a class="button button-light" href="<?php echo esc_url( home_url( '/recruitment/' ) ); ?>">募集ページを見る</a>
		</div>
	</section>
</main>