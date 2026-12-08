<?php
/**
 * Template Name: FAN
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
?>
<main id="main" class="site-main">
	<section class="page-header container">
		<p class="eyebrow">FOR FAN</p>
		<h1>FAN・サポーター</h1>
		<p>試合、ニュース、選手、イベント、グッズを目的別に案内します。</p>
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
