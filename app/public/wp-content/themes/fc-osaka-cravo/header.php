<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( '本文へスキップ', 'fc-osaka-cravo' ); ?></a>
<header class="site-header" data-header>
	<div class="header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" width="44" height="54" alt="">
			<span class="brand-main">FC OSAKA CRAVO</span>
		</a>
		<div class="header-links">
			<a href="<?php echo esc_url( home_url( '/fan/' ) ); ?>">ファン</a>
			<a href="<?php echo esc_url( get_option( 'fc_cravo_shop_url', home_url( '/goods/' ) ) ); ?>"<?php if ( get_option( 'fc_cravo_shop_url' ) ) : ?> target="_blank" rel="noopener"<?php endif; ?>>グッズ</a>
			<a class="header-entry" href="<?php echo esc_url( home_url( '/player/' ) ); ?>">選手募集</a>
		</div>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" data-menu-toggle>
			<span></span><span></span><span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'メニュー', 'fc-osaka-cravo' ); ?></span>
		</button>
	</div>
	<nav class="primary-nav" id="primary-menu" aria-label="<?php esc_attr_e( 'グローバルナビゲーション', 'fc-osaka-cravo' ); ?>" data-primary-nav>
		<div class="primary-nav-inner">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'fallback_cb'    => 'fc_cravo_default_primary_menu',
				'depth'          => 1,
			) );
			?>
		</div>
	</nav>
</header>
