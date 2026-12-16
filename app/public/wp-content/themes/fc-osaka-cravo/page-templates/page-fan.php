<?php
/**
 * Template Name: FAN
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="dedicated-hero">
		<div class="container"><p>FOR FAN</p><?php fc_cravo_page_breadcrumb( 'ファン・サポーター' ); ?><h1>ファン・サポーター</h1></div>
	</section>
	<section class="section">
		<div class="container entry-links">
			<a class="card-link" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>">試合日程・結果</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">最新ニュース</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/players/' ) ); ?>">選手・スタッフ</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/events/' ) ); ?>">イベント・ギャラリー</a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
