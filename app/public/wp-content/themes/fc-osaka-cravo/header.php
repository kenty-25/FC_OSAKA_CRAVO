<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$is_home = is_front_page();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( '本文へスキップ', 'fc-osaka-cravo' ); ?></a>
<header class="fc-header<?php echo $is_home ? ' fc-header--overlay' : ''; ?>" data-header>
	<div class="fc-header__inner">
		<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( fc_cravo_club_label() ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" width="40" height="49" alt="">
			<span class="fc-brand__text">
				<strong>FC OSAKA CRAVO</strong>
				<small>WOMEN'S FOOTBALL CLUB</small>
			</span>
		</a>
		<nav class="fc-nav" id="primary-menu" aria-label="<?php esc_attr_e( 'グローバルナビゲーション', 'fc-osaka-cravo' ); ?>" data-primary-nav>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'fc-nav__list',
				'fallback_cb'    => 'fc_cravo_default_primary_menu',
				'depth'          => 2,
			) );
			?>
			<a class="fc-btn fc-btn--primary fc-nav__cta" href="<?php echo esc_url( home_url( '/player/' ) ); ?>"><span>入団希望者へ</span></a>
		</nav>
		<a class="fc-btn fc-btn--primary fc-header__cta" href="<?php echo esc_url( home_url( '/player/' ) ); ?>"><span>入団希望者へ</span></a>
		<button class="fc-burger" type="button" aria-expanded="false" aria-controls="primary-menu" data-menu-toggle>
			<span class="fc-burger__bars" aria-hidden="true"><i></i><i></i><i></i></span>
			<span class="screen-reader-text"><?php esc_html_e( 'メニューを開閉', 'fc-osaka-cravo' ); ?></span>
		</button>
	</div>
</header>
