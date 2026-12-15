<?php
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="container empty-state">
		<p class="eyebrow">404 / NOT FOUND</p>
		<h1><?php esc_html_e( 'ページが見つかりません', 'fc-osaka-cravo' ); ?></h1>
		<p><?php esc_html_e( 'お探しのページは移動または削除された可能性があります。', 'fc-osaka-cravo' ); ?></p>
		<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップへ戻る</a>
	</section>
</main>
<?php get_footer(); ?>
