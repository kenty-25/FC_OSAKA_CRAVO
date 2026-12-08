<?php
/**
 * Template Name: PLAYER
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main">
	<section class="dedicated-hero">
		<div class="container"><p>PLAYER RECRUITMENT</p><h1>入団希望者へ</h1></div>
	</section>
	<section class="section">
		<div class="container">
			<div class="dedicated-intro">
				<h2>大阪から、なでしこリーグを目指す仲間を募集しています。</h2>
				<p>体験参加は無料です。仕事や学業と両立しながらプレーできる活動モデルを用意しています。</p>
			</div>
			<div class="entry-links">
				<article class="card-link"><strong>デイグループ</strong><small>昼の練習に参加するグループ</small></article>
				<article class="card-link"><strong>ナイトグループ</strong><small>仕事や学業と両立しながら夜の練習に参加</small></article>
				<article class="card-link"><strong>大学進学</strong><small>大学進学とクラブでのプレーを両立</small></article>
				<article class="card-link"><strong>スクールアルバイト</strong><small>提携スクールでの指導サポートにも参加可能</small></article>
			</div>
		</div>
	</section>
	<section class="section">
		<div class="container">
			<header class="section-heading"><p>ENTRY</p><h2>入団応募・体験申し込み</h2></header>
			<?php echo do_shortcode( '[fc_cravo_player_form]' ); ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
