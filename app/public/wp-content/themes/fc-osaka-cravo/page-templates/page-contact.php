<?php
/**
 * Contact page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="dedicated-hero"><div class="container"><p>CONTACT</p><?php fc_cravo_page_breadcrumb( 'お問い合わせ' ); ?><h1>お問い合わせ</h1></div></section>
	<section class="section">
		<div class="container contact-layout">
			<div>
				<h2>お問い合わせカテゴリー</h2>
				<p>クラブ全般、スクール、スポンサー、入団希望、取材のお問い合わせを管理画面で受付します。</p>
				<?php echo do_shortcode( '[fc_cravo_contact_form]' ); ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
