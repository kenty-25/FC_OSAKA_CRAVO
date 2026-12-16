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
		<div class="container"><p>RECRUITMENT</p><?php fc_cravo_page_breadcrumb( 'スポンサー募集' ); ?><h1>スポンサー募集</h1><span>FC大阪CRAVOの活動を一緒に支えてくださる企業様へ</span></div>
	</section>
	<section class="section sponsorship-concept">
		<div class="container">
			<header class="section-heading"><p>CONCEPT</p><h2>パートナーシップへの想い</h2></header>
			<div class="sponsorship-concept-layout">
				<h3>地域とともに、<br>挑戦を未来へ。</h3>
				<div>
					<p>FC大阪CRAVOは、サッカーを通じて地域に愛されるクラブを目指しています。</p>
					<p>選手が挑戦を続ける環境と、子どもたちがサッカーに親しむ機会を、企業・団体の皆さまとともに育んでいきたいと考えています。</p>
					<a class="sponsorship-text-link" href="#inquiry">パートナーシップを相談する <span aria-hidden="true">→</span></a>
				</div>
			</div>
		</div>
	</section>
	<section class="section sponsorship-values">
		<div class="container">
			<header class="section-heading"><p>OUR VALUES</p><h2>ともに育てたい価値</h2></header>
			<div class="sponsorship-values-grid">
				<article><span>01</span><h3>挑戦を支える</h3><p>選手が目標に向かって取り組める環境を、ともにつくります。</p></article>
				<article><span>02</span><h3>地域とつながる</h3><p>クラブの活動を通じて、地域の皆さまとのつながりを大切にします。</p></article>
				<article><span>03</span><h3>未来を育む</h3><p>女子サッカーに親しむ次世代へ、挑戦する楽しさを届けます。</p></article>
			</div>
		</div>
	</section>
	<section class="section sponsorship-ideas">
		<div class="container">
			<header class="section-heading"><p>PARTNERSHIP</p><h2>一緒にできること</h2></header>
			<p class="sponsorship-ideas-lead">企業・団体の皆さまの想いや目的を伺い、クラブとともに取り組める形を考えます。</p>
			<div class="sponsorship-ideas-grid">
				<article><span>01 / COMMUNICATION</span><h3>クラブとともに発信する</h3><p>クラブの活動を通じた情報発信や、企業・団体の皆さまの想いを伝える方法をご相談いただけます。</p></article>
				<article><span>02 / COMMUNITY</span><h3>地域とのつながりを育む</h3><p>女子サッカーの普及や地域との交流に向けた取り組みについて、一緒に考えます。</p></article>
			</div>
			<p class="sponsorship-note">※具体的な取り組みやご支援内容は、ご相談のうえで決定します。</p>
		</div>
	</section>
	<section class="section sponsorship-plan" id="plan">
		<div class="container sponsorship-plan-inner">
			<header class="section-heading"><p>PLAN</p><h2>協賛プラン</h2></header>
			<div><p>協賛プランの詳細は、現在準備中です。</p><a class="sponsorship-text-link" href="#inquiry">プランについて問い合わせる <span aria-hidden="true">→</span></a></div>
		</div>
	</section>
	<section class="section recruitment-flow-section">
		<div class="container">
			<header class="section-heading"><p>FLOW</p><h2>ご相談の流れ</h2></header>
			<div class="recruitment-flow"><article><span>01</span><strong>お問い合わせ</strong><p>フォームからご希望やご質問をお聞かせください。</p></article><article><span>02</span><strong>ヒアリング</strong><p>目的やご予算、ご希望を伺います。</p></article><article><span>03</span><strong>ご提案</strong><p>ご相談内容に合わせて支援の形をご案内します。</p></article><article><span>04</span><strong>パートナー開始</strong><p>合意した内容でクラブと一緒に活動をスタートします。</p></article></div>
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
