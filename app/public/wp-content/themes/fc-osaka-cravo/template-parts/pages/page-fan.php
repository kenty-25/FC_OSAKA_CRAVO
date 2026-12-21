<?php
/**
 * Page component: Fan.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/components/page-hero', null, array( 'eyebrow' => 'FOR FAN', 'title' => 'ファン・サポーター' ) ); ?>
	<section class="section">
		<div class="container entry-links">
			<a class="card-link" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>">試合日程・結果</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">最新ニュース</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/players/' ) ); ?>">選手・スタッフ</a>
			<a class="card-link" href="<?php echo esc_url( home_url( '/events/' ) ); ?>">イベント・ギャラリー</a>
		</div>
	</section>
</main>