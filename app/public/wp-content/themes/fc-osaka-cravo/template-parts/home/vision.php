<?php
/**
 * Home page component: Vision.
 *
 * @package FC_Osaka_CRAVO
 */

$mission   = $args['mission'];
$foundation = $args['foundation'];
$hometown  = $args['hometown'];
?>
	<section class="fc-section fc-vision" aria-labelledby="vision-title">
		<div class="fc-container fc-vision__grid">
			<div class="fc-vision__media" data-reveal>
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/club-about.jpg' ) ); ?>" alt="試合前に円陣を組むFC大阪CRAVOの選手たち" width="1200" height="800" loading="lazy" decoding="async">
			</div>
			<div class="fc-vision__copy" data-reveal>
				<p class="fc-eyebrow">CLUB VISION</p>
				<h2 id="vision-title" class="fc-vision__title">大阪から、<br>サッカーの未来を<br>つくる。</h2>
				<p><?php echo esc_html( $mission ); ?></p>
				<dl class="fc-vision__facts">
					<div><dt>設立</dt><dd><?php echo esc_html( $foundation ); ?></dd></div>
					<div><dt>ホームタウン</dt><dd><?php echo esc_html( $hometown ); ?></dd></div>
				</dl>
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/club/' ) ); ?>"><span>クラブについて</span></a>
			</div>
		</div>
	</section>
