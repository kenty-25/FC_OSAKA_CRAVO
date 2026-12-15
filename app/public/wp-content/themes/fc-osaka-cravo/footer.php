<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( ! is_front_page() ) : ?>
	<section class="official-partners official-partners-footer" aria-labelledby="official-partners-footer-title">
		<div class="container">
			<p class="official-partners-kicker">SUPPORTING OUR CHALLENGE</p>
			<h2 id="official-partners-footer-title">OFFICIAL PARTNER</h2>
			<?php
			$footer_partners = new WP_Query( array(
				'post_type'      => 'sponsor',
				'posts_per_page' => 6,
				'post_status'    => 'publish',
				'meta_key'       => '_fc_cravo_order',
				'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
			) );
			?>
			<div class="partner-logo-grid">
				<?php if ( $footer_partners->have_posts() ) : ?>
					<?php while ( $footer_partners->have_posts() ) : $footer_partners->the_post(); ?>
						<?php
						$partner_url  = get_post_meta( get_the_ID(), '_fc_cravo_url', true );
						$partner_logo = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
						?>
						<article class="partner-logo">
							<?php if ( $partner_url ) : ?><a href="<?php echo esc_url( $partner_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . '（新しいタブで開きます）' ); ?>"><?php endif; ?>
							<?php if ( $partner_logo ) : ?><img src="<?php echo esc_url( $partner_logo ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy"><?php else : ?><span><?php echo esc_html( get_the_title() ); ?></span><?php endif; ?>
							<?php if ( $partner_url ) : ?></a><?php endif; ?>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<?php for ( $i = 0; $i < 6; $i++ ) : ?><article class="partner-logo partner-logo-placeholder"><span>スポンサー準備中</span></article><?php endfor; ?>
				<?php endif; ?>
			</div>
			<a class="partner-more" href="<?php echo esc_url( home_url( '/partner/' ) ); ?>">パートナー企業を見る <span aria-hidden="true">→</span></a>
		</div>
	</section>
<?php endif; ?>
<footer class="site-footer">
	<div class="footer-inner">
		<div>
			<a class="brand brand-footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" width="56" height="68" alt="">
				<span>FC大阪CRAVO</span>
			</a>
			<p><?php echo esc_html( get_option( 'fc_cravo_catchcopy', '大阪から、女子サッカーの未来へ。' ) ); ?></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'フッターナビゲーション', 'fc-osaka-cravo' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-nav',
				'fallback_cb'    => false,
			) );
			?>
		</nav>
	</div>
	<div class="footer-bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> FC大阪CRAVO</p>
		<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">プライバシーポリシー</a>
		<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">利用規約</a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
