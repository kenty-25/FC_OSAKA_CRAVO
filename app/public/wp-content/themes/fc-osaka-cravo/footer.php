<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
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
