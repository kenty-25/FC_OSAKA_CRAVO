<?php
/**
 * Home page component: Academy.
 *
 * @package FC_Osaka_CRAVO
 */

$academy_url      = $args['academy_url'];
$academy_external = $args['academy_external'];
?>
	<section class="fc-section fc-academy" aria-labelledby="academy-title">
		<div class="fc-container fc-academy__inner" data-reveal>
			<div>
				<p class="fc-eyebrow">ACADEMY</p>
				<h2 id="academy-title" class="fc-heading__title">アカデミー</h2>
				<p>サッカーを始める年代からしっかり基礎を身につけられる環境づくりを大切にしています。活動内容・コース・見学や体験のお申込みは、アカデミーの案内をご覧ください。</p>
			</div>
			<a class="fc-btn fc-btn--primary fc-btn--lg" href="<?php echo esc_url( $academy_url ); ?>"<?php if ( $academy_external ) : ?> target="_blank" rel="noopener noreferrer" aria-label="アカデミー公式サイトを見る（新しいタブで開きます）"<?php endif; ?>><span>アカデミーを見る</span></a>
		</div>
	</section>
