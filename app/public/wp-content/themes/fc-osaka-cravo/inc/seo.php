<?php
/**
 * Document head: titles, descriptions, social cards, structured data and
 * browser-level performance hints.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_club_label() {
	return trim( (string) get_option( 'fc_cravo_club_name', 'FC大阪CRAVO' ) ) ?: 'FC大阪CRAVO';
}

function fc_cravo_title_separator() {
	return '｜';
}
add_filter( 'document_title_separator', 'fc_cravo_title_separator' );

function fc_cravo_document_title_parts( $parts ) {
	$parts['site'] = fc_cravo_club_label();
	if ( is_front_page() ) {
		$parts['title']   = fc_cravo_club_label() . ' 公式サイト';
		$parts['tagline'] = fc_cravo_get_catchcopy();
		unset( $parts['site'] );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'fc_cravo_document_title_parts' );

function fc_cravo_hero_image_url() {
	return get_option( 'fc_cravo_hero_image' ) ?: get_theme_file_uri( 'assets/images/top-hero.jpg' );
}

function fc_cravo_meta_description() {
	$default = fc_cravo_club_label() . 'の公式サイト。' . fc_cravo_get_catchcopy() . '試合日程・結果、選手・スタッフ、アカデミー、スポンサー情報をお届けします。';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
			if ( '' !== $text ) {
				return mb_strimwidth( $text, 0, 120, '…' );
			}
		}
	}

	$page_descriptions = array(
		'club'        => 'FC大阪CRAVOのクラブ概要、理念、歴史、拠点・活動エリアをご紹介します。',
		'matches'     => 'FC大阪CRAVOの試合日程・結果をシーズン別にご覧いただけます。',
		'team'        => 'FC大阪CRAVOに所属する選手・スタッフのプロフィールを紹介します。',
		'players'     => 'FC大阪CRAVOに所属する選手・スタッフのプロフィールを紹介します。',
		'news'        => 'FC大阪CRAVOの最新ニュース・お知らせ。',
		'events'      => 'FC大阪CRAVOのイベント情報。',
		'gallery'     => 'FC大阪CRAVOの試合・活動の写真ギャラリー。',
		'school'      => '女子小学生対象のサッカースクールとパーソナルレッスン。無料体験受付中。',
		'academy'     => '女子小学生対象のサッカースクールとパーソナルレッスン。無料体験受付中。',
		'personal'    => '小学生から社会人まで、個人・ペアで指導するパーソナルレッスン。',
		'partner'     => 'FC大阪CRAVOを支えるオフィシャルパートナー・スポンサー企業のご紹介。',
		'recruitment' => 'FC大阪CRAVOのスポンサー募集。地域とともに挑戦をつなぎませんか。',
		'player'      => 'FC大阪CRAVOの入団希望者向け情報。体験参加は無料です。',
		'contact'     => 'FC大阪CRAVOへのお問い合わせはこちらから。',
	);
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $page_descriptions[ $slug ] ) ) {
			return $page_descriptions[ $slug ];
		}
	}

	return $default;
}

function fc_cravo_social_image_url() {
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
		if ( $image ) {
			return $image;
		}
	}
	return fc_cravo_hero_image_url();
}

function fc_cravo_head_meta() {
	$description = fc_cravo_meta_description();
	$title       = wp_get_document_title();
	global $wp;
	$url         = is_singular() ? get_permalink() : trailingslashit( home_url( $wp->request ) );
	$image       = fc_cravo_social_image_url();
	$type        = is_front_page() ? 'website' : ( is_singular( array( 'news', 'post' ) ) ? 'article' : 'website' );

	echo '<meta name="theme-color" content="#E30098">' . "\n";
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( fc_cravo_club_label() ) . '">' . "\n";
	echo '<meta property="og:locale" content="ja_JP">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	// Starts the hero image download before the stylesheet has been parsed.
	if ( is_front_page() ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( fc_cravo_hero_image_url() ) );
	}
}
add_action( 'wp_head', 'fc_cravo_head_meta', 2 );

function fc_cravo_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fc_cravo_resource_hints', 10, 2 );

function fc_cravo_structured_data() {
	if ( ! is_front_page() ) {
		return;
	}

	$same_as = array_values( array_filter( array_map( 'esc_url_raw', array(
		(string) get_option( 'fc_cravo_instagram_url', 'https://www.instagram.com/fcosaka_cravo/' ),
		(string) get_option( 'fc_cravo_x_url' ),
		(string) get_option( 'fc_cravo_youtube_url' ),
		(string) get_option( 'fc_cravo_tiktok_url' ),
	) ) ) );

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'SportsTeam',
				'@id'         => home_url( '/#team' ),
				'name'        => fc_cravo_club_label(),
				'alternateName' => get_option( 'fc_cravo_club_name_en', 'FC Osaka CRAVO' ),
				'sport'       => 'Soccer',
				'gender'      => 'Female',
				'url'         => home_url( '/' ),
				'logo'        => get_theme_file_uri( 'assets/images/cravo-emblem.png' ),
				'image'       => fc_cravo_hero_image_url(),
				'description' => fc_cravo_meta_description(),
				'foundingDate' => preg_replace( '/\D/', '', (string) get_option( 'fc_cravo_foundation', '2013' ) ) ?: null,
				'sameAs'      => $same_as,
			),
			array(
				'@type'     => 'WebSite',
				'@id'       => home_url( '/#website' ),
				'url'       => home_url( '/' ),
				'name'      => fc_cravo_club_label(),
				'inLanguage' => 'ja',
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'fc_cravo_structured_data', 5 );

/**
 * Same-origin prefetch on hover/focus so page-to-page navigation feels instant.
 * Unsupported browsers ignore the script type.
 */
function fc_cravo_speculation_rules() {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	$rules = array(
		'prefetch' => array(
			array(
				'where'     => array(
					'and' => array(
						array( 'href_matches' => '/*' ),
						array( 'not' => array( 'href_matches' => '/wp-*' ) ),
						array( 'not' => array( 'selector_matches' => '[rel~=nofollow], [target=_blank]' ) ),
					),
				),
				'eagerness' => 'moderate',
			),
		),
	);
	echo '<script type="speculationrules">' . wp_json_encode( $rules ) . '</script>' . "\n";
}
add_action( 'wp_head', 'fc_cravo_speculation_rules', 20 );
