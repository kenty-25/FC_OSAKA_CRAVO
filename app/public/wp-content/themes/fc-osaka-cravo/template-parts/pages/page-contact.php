<?php
/**
 * Page component: Contact.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/components/page-hero', null, array( 'eyebrow' => 'CONTACT', 'title' => 'お問い合わせ' ) ); ?>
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