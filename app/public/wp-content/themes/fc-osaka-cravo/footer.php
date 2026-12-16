<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_front_page() ) {
	get_template_part( 'template-parts/partners' );
}

$socials = array(
	'Instagram' => get_option( 'fc_cravo_instagram_url', 'https://www.instagram.com/fcosaka_cravo/' ),
	'X'         => get_option( 'fc_cravo_x_url' ),
	'YouTube'   => get_option( 'fc_cravo_youtube_url' ),
	'TikTok'    => get_option( 'fc_cravo_tiktok_url' ),
);
$email = get_option( 'fc_cravo_contact_email', 'info@fcosaka-cravo.jp' );
?>
<footer class="fc-footer">
	<div class="fc-footer__cta">
		<div class="fc-container fc-footer__cta-inner">
			<p class="fc-footer__cta-title">挑戦は、<em>ここから。</em></p>
			<div class="fc-footer__cta-actions">
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/player/' ) ); ?>"><span>入団希望者へ</span></a>
				<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><span>お問い合わせ</span></a>
			</div>
		</div>
	</div>
	<div class="fc-container fc-footer__main">
		<div class="fc-footer__about">
			<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" width="52" height="63" alt="" loading="lazy">
				<span class="fc-brand__text"><strong>FC OSAKA CRAVO</strong><small><?php echo esc_html( fc_cravo_club_label() ); ?></small></span>
			</a>
			<p><?php echo esc_html( fc_cravo_get_catchcopy() ); ?></p>
			<?php if ( $email ) : ?><a class="fc-footer__mail" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a><?php endif; ?>
		</div>
		<nav class="fc-footer__nav" aria-label="<?php esc_attr_e( 'フッターナビゲーション', 'fc-osaka-cravo' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'fc-footer__list',
				'fallback_cb'    => false,
				'depth'          => 1,
			) );
			?>
		</nav>
		<?php $socials = array_filter( $socials ); ?>
		<?php if ( $socials ) : ?>
			<ul class="fc-footer__social" aria-label="<?php esc_attr_e( '公式SNS', 'fc-osaka-cravo' ); ?>">
				<?php foreach ( $socials as $label => $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label . '（新しいタブで開きます）' ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<p class="fc-footer__watermark" aria-hidden="true">CRAVO</p>
	<div class="fc-container fc-footer__bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( fc_cravo_club_label() ); ?></p>
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">プライバシーポリシー</a></li>
			<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">利用規約</a></li>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
