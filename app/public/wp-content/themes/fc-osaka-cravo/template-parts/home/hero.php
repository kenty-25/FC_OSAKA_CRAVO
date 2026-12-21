<?php
/**
 * Home page component: Hero.
 *
 * @package FC_Osaka_CRAVO
 */

$hero_image   = $args['hero_image'];
$catchcopy_en = $args['catchcopy_en'];
$catchcopy    = $args['catchcopy'];
$hero_lines   = $args['hero_lines'];
$ticker       = $args['ticker'];
?>
	<section class="fc-hero" aria-labelledby="hero-title">
		<div class="fc-hero__media">
			<img src="<?php echo esc_url( $hero_image ); ?>" alt="" width="1600" height="1200" fetchpriority="high" decoding="async">
		</div>
		<div class="fc-container fc-hero__inner">
			<div class="fc-hero__top">
				<p class="fc-hero__kicker"><span>FC OSAKA CRAVO</span><span>OSAKA, JAPAN</span></p>
				<h1 id="hero-title" class="fc-hero__title" aria-label="<?php echo esc_attr( $catchcopy_en . ' — ' . $catchcopy ); ?>">
					<?php foreach ( $hero_lines as $line ) : ?><span aria-hidden="true"><?php echo esc_html( $line ); ?></span><?php endforeach; ?>
				</h1>
			</div>
			<div class="fc-hero__bottom">
				<p class="fc-hero__lead"><?php echo esc_html( $catchcopy ); ?></p>
				<div class="fc-hero__actions">
					<a class="fc-btn fc-btn--primary fc-btn--lg" href="<?php echo esc_url( home_url( '/player/' ) ); ?>"><span>入団希望者へ</span></a>
					<a class="fc-btn fc-btn--light fc-btn--lg" href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span>試合日程・結果</span></a>
				</div>
			</div>
			<a class="fc-hero__scroll" href="#match-center"><span>SCROLL</span></a>
		</div>
		<div class="fc-ticker" aria-hidden="true">
			<div class="fc-ticker__track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<ul>
						<?php foreach ( $ticker as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
						<?php foreach ( $ticker as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
					</ul>
				<?php endfor; ?>
			</div>
		</div>
	</section>
