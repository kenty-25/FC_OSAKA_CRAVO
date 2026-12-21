<?php
/**
 * Home page component: Instagram.
 *
 * @package FC_Osaka_CRAVO
 */

$instagram_accounts = $args['instagram_accounts'];
?>
	<section class="fc-section fc-instagram" aria-labelledby="instagram-title">
		<div class="fc-container">
			<header class="fc-heading" data-reveal>
				<p class="fc-eyebrow">FOLLOW US</p>
				<h2 id="instagram-title" class="fc-heading__title">Instagram</h2>
				<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><span>ギャラリーを見る</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
			</header>
			<div class="fc-instagram__accounts" data-reveal>
				<?php foreach ( $instagram_accounts as $account ) : ?>
					<div class="fc-instagram__account">
						<div class="fc-instagram__head">
							<h3><?php echo esc_html( $account['name'] ); ?> <small><?php echo esc_html( $account['handle'] ); ?></small></h3>
							<a class="fc-btn fc-btn--outline fc-btn--sm" href="<?php echo esc_url( $account['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $account['name'] . 'のInstagramをフォロー（新しいタブで開きます）' ); ?>"><span>フォロー</span></a>
						</div>
						<?php if ( is_wp_error( $account['posts'] ) ) : ?>
							<?php if ( current_user_can( 'manage_options' ) ) : ?><p class="fc-instagram__notice" role="status"><?php echo esc_html( $account['posts']->get_error_message() ); ?></p><?php endif; ?>
							<p class="fc-instagram__empty">最新の投稿はInstagramでご覧ください。</p>
						<?php elseif ( ! empty( $account['posts'] ) ) : ?>
							<ul class="fc-instagram__grid">
								<?php foreach ( $account['posts'] as $instagram_post ) : ?>
									<li><a href="<?php echo esc_url( $instagram_post['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $instagram_post['alt'] . '（新しいタブで開きます）' ); ?>"><img src="<?php echo esc_url( $instagram_post['image_url'] ); ?>" alt="<?php echo esc_attr( $instagram_post['alt'] ); ?>" loading="lazy" decoding="async"></a></li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							<p class="fc-instagram__empty">最新の投稿はInstagramでご覧ください。</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
