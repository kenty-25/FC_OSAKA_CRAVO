<?php
/**
 * Theme setup.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_setup() {
	load_theme_textdomain( 'fc-osaka-cravo', get_theme_file_path( 'languages' ) );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 120,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'fc-osaka-cravo' ),
		'footer'  => __( 'Footer Navigation', 'fc-osaka-cravo' ),
	) );
}
add_action( 'after_setup_theme', 'fc_cravo_setup' );

function fc_cravo_default_primary_menu() {
	$items = array(
		'news'    => array(
			'label' => 'ニュース',
			'items' => array(
				'news' => 'ニュース一覧',
				'news/category/team' => 'チーム',
				'news/category/match' => '試合',
				'news/category/event' => 'イベント',
			),
		),
		'matches' => array(
			'label' => '試合',
			'items' => array(
				'matches' => '試合一覧',
				'schedule' => '試合日程',
			),
		),
		'players' => array(
			'label' => 'チーム',
			'items' => array(
				'players' => '選手一覧',
				'staff' => 'チームスタッフ',
			),
		),
		'club' => array(
			'label' => 'クラブ',
			'items' => array(
				'club' => 'クラブについて',
				'school' => 'スクール',
				'club/access' => 'アクセス',
			),
		),
		'academy' => array(
			'label' => 'アカデミー',
			'items' => array(
				'school' => 'スクール一覧',
				'personal' => 'パーソナルレッスン',
				'lesson' => 'レッスン・活動',
			),
		),
		'partner' => array(
			'label' => 'パートナー',
			'items' => array(
				'partner' => 'スポンサー募集',
				'partners' => 'スポンサー企業',
				'contact' => 'お問い合わせ',
			),
		),
	);
	echo '<ul class="fc-nav__list">';
	foreach ( $items as $slug => $data ) {
		printf(
			'<li><a href="%1$s" aria-expanded="false">%2$s</a><ul class="sub-menu">',
			esc_url( home_url( '/' . $slug . '/' ) ),
			esc_html( $data['label'] )
		);
		foreach ( $data['items'] as $sub_slug => $sub_label ) {
			printf(
				'<li><a href="%1$s">%2$s</a></li>',
				esc_url( home_url( '/' . $sub_slug . '/' ) ),
				esc_html( $sub_label )
			);
		}
		echo '</ul></li>';
	}
	echo '</ul>';
}

/**
 * Keep an existing WordPress menu aligned with the current information architecture.
 *
 * Older installs may still contain separate "ファン" and "スクール" items.
 */
function fc_cravo_adjust_primary_menu( $items, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( 'ファン' === $item->title || false !== strpos( (string) $item->url, '/supporters/' ) ) {
			$item->title = 'アカデミー';
			$item->url   = home_url( '/academy/' );
		} elseif ( 'スクール' === $item->title || false !== strpos( (string) $item->url, '/school/' ) ) {
			$item->title = 'アカデミー';
			$item->url   = home_url( '/academy/' );
		}
	}

	$academy_seen = false;
	return array_values( array_filter( $items, function ( $item ) use ( &$academy_seen ) {
		if ( 'アカデミー' !== $item->title ) {
			return true;
		}
		if ( $academy_seen ) {
			return false;
		}
		$academy_seen = true;
		return true;
	} ) );
}
add_filter( 'wp_nav_menu_objects', 'fc_cravo_adjust_primary_menu', 10, 2 );
