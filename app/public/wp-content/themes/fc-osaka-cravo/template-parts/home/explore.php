<?php
/**
 * Home page component: Explore.
 *
 * @package FC_Osaka_CRAVO
 */
?>
	<section class="fc-section fc-explore" aria-labelledby="explore-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">EXPLORE</p>
				<h2 id="explore-title" class="fc-heading__title">CRAVOをもっと知る</h2>
			</header>
			<ul class="fc-explore__grid" data-reveal>
				<li><a href="<?php echo esc_url( home_url( '/matches/' ) ); ?>"><span class="fc-explore__no">01</span><span class="fc-explore__en">MATCH</span><strong>試合日程・結果</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/players/' ) ); ?>"><span class="fc-explore__no">02</span><span class="fc-explore__en">TEAM</span><strong>選手・スタッフ</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/school/' ) ); ?>"><span class="fc-explore__no">03</span><span class="fc-explore__en">ACADEMY</span><strong>スクール・レッスン</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
				<li><a href="<?php echo esc_url( home_url( '/recruitment/' ) ); ?>"><span class="fc-explore__no">04</span><span class="fc-explore__en">PARTNER</span><strong>スポンサー募集</strong><svg aria-hidden="true" viewBox="0 0 24 24" width="24" height="24"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
			</ul>
		</div>
	</section>
