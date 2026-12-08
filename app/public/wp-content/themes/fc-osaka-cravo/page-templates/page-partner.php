<?php
/**
 * Template Name: PARTNER
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main">
	<section class="dedicated-hero">
		<div class="container"><p>PARTNER</p><h1>スポンサー・企業の皆様へ</h1></div>
	</section>
	<section class="section">
		<div class="container">
			<div class="dedicated-intro">
				<h2>地域とともに歩むクラブを、一緒に育ててください。</h2>
				<p>ユニフォーム、公式サイト、SNS、地域イベントなど、ご予算や目的に合わせた協賛プランをご提案します。</p>
			</div>
			<div class="entry-links">
				<article class="card-link"><strong>ユニフォームスポンサー</strong><small>公式戦・練習で企業ロゴを掲出</small></article>
				<article class="card-link"><strong>公式サイト掲載</strong><small>企業ロゴとWebリンクを掲載</small></article>
				<article class="card-link"><strong>SNS紹介</strong><small>クラブ公式SNSで活動を紹介</small></article>
				<article class="card-link"><strong>地域イベント協賛</strong><small>サッカー教室・交流イベントへ参加</small></article>
			</div>
		</div>
	</section>
	<section class="section">
		<div class="container">
			<header class="section-heading"><p>INQUIRY</p><h2>スポンサーお問い合わせ</h2></header>
			<?php echo do_shortcode( '[fc_cravo_partner_form]' ); ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
