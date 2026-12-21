<?php
/**
 * Page component: Player.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="dedicated-hero player-recruitment-hero">
		<div class="container">
			<p>PLAYER RECRUITMENT</p>
			<?php fc_cravo_page_breadcrumb( '入団希望者へ' ); ?>
			<h1>入団希望者へ</h1>
			<span>大阪から、なでしこリーグを目指す仲間を募集しています。</span>
		</div>
	</section>
	<div class="container">
			<div class="player-hero-actions">
				<a class="button button-primary" href="#player-entry">体験参加・応募はこちら</a>
				<a class="button button-outline" href="#player-style">参加スタイルを見る</a>
			</div>
	</div>
	<section class="section player-welcome">
		<div class="container">
			<div class="player-welcome-grid">
				<div class="player-welcome-copy">
					<p class="eyebrow">START HERE</p>
					<h2>まずは、練習への参加から。</h2>
					<p>FC大阪CRAVOでは、一緒に挑戦する仲間を募集しています。体験参加は無料です。仕事や学業と両立しながらプレーできる活動モデルも用意しています。まずは希望や気になることをお聞かせください。</p>
				</div>
				<aside class="player-welcome-note">
					<strong>体験参加は無料</strong>
					<p>参加希望日が決まっている方は、フォームに入力してお知らせください。まだ決まっていない場合もご相談いただけます。</p>
					<a href="#player-entry">体験参加を申し込む <span aria-hidden="true">→</span></a>
				</aside>
			</div>
		</div>
	</section>
	<section class="section player-style-section" id="player-style">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'WAYS TO JOIN', 'title' => '参加スタイル' ) ); ?>
			<p class="player-section-lead">生活スタイルや目標に合わせた参加方法があります。希望するスタイルを応募フォームでお知らせください。</p>
			<div class="player-path-grid">
				<article class="player-path-card">
					<span>01 / DAY</span>
					<h3>デイグループ</h3>
					<p>昼の練習に参加したい方に向けたグループです。</p>
				</article>
				<article class="player-path-card">
					<span>02 / NIGHT</span>
					<h3>ナイトグループ</h3>
					<p>仕事や学業と両立しながら、夜の練習に参加したい方へ。</p>
				</article>
				<article class="player-path-card">
					<span>03 / UNIVERSITY</span>
					<h3>大学進学と競技の両立</h3>
					<p>進学後もクラブでプレーを続けたい方はご相談ください。</p>
				</article>
				<article class="player-path-card">
					<span>04 / SCHOOL</span>
					<h3>スクールの指導サポート</h3>
					<p>提携スクールでの指導サポートに関心のある方もお問い合わせいただけます。</p>
				</article>
			</div>
		</div>
	</section>
	<section class="section player-steps-section">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'HOW TO START', 'title' => '体験参加までの流れ' ) ); ?>
			<div class="player-steps">
				<article><span>STEP 01</span><h3>フォームを送信</h3><p>基本情報やサッカー歴、希望日などを入力してください。</p></article>
				<article><span>STEP 02</span><h3>担当者からご連絡</h3><p>内容を確認し、担当者よりご連絡します。</p></article>
				<article><span>STEP 03</span><h3>練習に参加</h3><p>日程などを確認して、体験参加へ。参加費は無料です。</p></article>
			</div>
		</div>
	</section>
	<section class="section player-faq-section">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'FAQ', 'title' => 'よくある質問' ) ); ?>
			<div class="player-faq-list">
				<details>
					<summary>体験参加に費用はかかりますか？</summary>
					<p>体験参加は無料です。</p>
				</details>
				<details>
					<summary>参加希望日がまだ決まっていなくても申し込めますか？</summary>
					<p>お申し込みいただけます。希望日が決まっている場合はフォームに入力し、未定の場合は備考欄にご記入ください。</p>
				</details>
				<details>
					<summary>未成年でも応募できますか？</summary>
					<p>応募できます。未成年の方は保護者の同意が必要です。</p>
				</details>
			</div>
		</div>
	</section>
	<section class="section player-entry-section" id="player-entry">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'ENTRY', 'title' => '入団応募・体験申し込み' ) ); ?>
			<p class="player-entry-lead">氏名・年齢・ポジション・サッカー歴などをご入力ください。ご質問や参加スタイルの希望は備考欄にご記入いただけます。</p>
			<?php echo do_shortcode( '[fc_cravo_player_form]' ); ?>
		</div>
	</section>
</main>