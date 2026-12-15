<?php
/**
 * Template Name: SPONSOR RECRUITMENT
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="partner-hero recruitment-hero">
		<div class="container"><p>RECRUITMENT</p><h1>スポンサー募集</h1><span>FC大阪CRAVOの活動を一緒に支えてくださる企業様へ</span></div>
	</section>
	<section class="section">
		<div class="container recruitment-copy">
			<header class="section-heading"><p>ABOUT SUPPORT</p><h2>ご支援を検討されている企業様へ</h2></header>
			<p>選手が安心してサッカーに取り組み、地域に活動を届けるためには、企業・団体の皆様の力が欠かせません。ご支援の目的やご希望を伺い、無理のない形で協賛プランをご提案します。</p>
		</div>
	</section>
	<section class="partner-benefits section">
		<div class="container">
			<header class="section-heading"><p>WHY SUPPORT US</p><h2>スポンサーになるメリット</h2></header>
			<p class="partner-section-lead">地域に根ざした女子サッカークラブを応援することは、未来をつくる活動への参加です。企業様の認知向上や地域とのつながりづくりにもつながります。</p>
			<div class="partner-benefit-grid">
				<article><span>01</span><h3>企業イメージの向上</h3><p>地域と女子サッカーの未来を応援する企業として、共感や信頼を育てます。</p></article>
				<article><span>02</span><h3>ロゴ・社名の掲出</h3><p>公式サイト、ユニフォーム、活動ツールなどに企業様の名前を届けます。</p></article>
				<article><span>03</span><h3>地域との接点</h3><p>サッカー教室や地域交流など、地域の方々とつながる機会をつくります。</p></article>
				<article><span>04</span><h3>公式メディアで発信</h3><p>SNSやニュースを通して、企業様の活動や想いを紹介します。</p></article>
			</div>
		</div>
	</section>
	<section class="partner-plans section">
		<div class="container">
			<header class="section-heading"><p>PARTNERSHIP MENU</p><h2>協賛メニュー</h2></header>
			<p class="partner-section-lead">協賛内容や金額は仮設定です。企業様の目的・ご予算に合わせて、オリジナルプランもご提案します。</p>
			<div class="partner-plan-grid">
				<article><span>SUPPORT</span><h3>サポートプラン</h3><strong>10,000<small>円 / 年</small></strong><ul><li>公式サイトへの企業名掲載</li><li>SNSでの企業紹介 年1回</li></ul></article>
				<article class="is-featured"><span>PARTNER</span><h3>パートナープラン</h3><strong>30,000<small>円 / 年</small></strong><ul><li>公式サイトへのロゴ・リンク掲載</li><li>SNSでの企業紹介 年2回</li><li>イベントでの企業PR</li></ul></article>
				<article><span>OFFICIAL</span><h3>オフィシャルプラン</h3><strong>50,000<small>円 / 年</small></strong><ul><li>ロゴ・リンクの上位掲載</li><li>ユニフォーム等へのロゴ掲載</li><li>地域貢献活動との連携</li></ul></article>
			</div>
			<p class="partner-plan-note">※正式な協賛内容・金額は、ヒアリング後にご案内します。</p>
		</div>
	</section>
	<section class="section recruitment-flow-section">
		<div class="container">
			<header class="section-heading"><p>HOW TO JOIN</p><h2>ご相談から掲載まで</h2></header>
			<div class="recruitment-flow"><article><span>01</span><strong>お問い合わせ</strong><p>フォームからご希望やご質問をお聞かせください。</p></article><article><span>02</span><strong>ヒアリング</strong><p>目的やご予算に合わせて内容をご相談します。</p></article><article><span>03</span><strong>プランのご提案</strong><p>掲載場所や活動連携を含めたプランをご案内します。</p></article><article><span>04</span><strong>パートナー開始</strong><p>合意した内容でクラブと一緒に活動をスタートします。</p></article></div>
		</div>
	</section>
	<section class="partner-contact section" id="inquiry">
		<div class="container">
			<header class="section-heading"><p>INQUIRY</p><h2>スポンサーお問い合わせ</h2></header>
			<p class="recruitment-contact-lead">協賛プラン、費用、掲載場所、地域活動との連携など、お気軽にご相談ください。</p>
			<?php echo do_shortcode( '[fc_cravo_partner_form]' ); ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
