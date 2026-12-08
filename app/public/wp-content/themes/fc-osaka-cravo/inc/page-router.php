<?php
/**
 * Route dedicated Lovable page slugs to WordPress theme templates.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_route_page( $template ) {
	if ( is_post_type_archive( 'match' ) ) {
		$matched = get_theme_file_path( 'page-templates/page-matches.php' );
		if ( file_exists( $matched ) ) {
			return $matched;
		}
	}

	if ( ! is_page() ) {
		return $template;
	}

	$page = get_queried_object();
	if ( ! $page instanceof WP_Post ) {
		return $template;
	}

	$routes = array(
		'club'        => 'page-club.php',
		'about'       => 'page-club.php',
		'club/access' => 'page-club.php',
		'access'      => 'page-club.php',
		'fan'         => 'page-fan.php',
		'team'        => 'page-team.php',
		'players'     => 'page-team.php',
		'staff'       => 'page-team.php',
		'matches'     => 'page-matches.php',
		'schedule'    => 'page-matches.php',
		'news'        => 'page-news.php',
		'events'      => 'page-news.php',
		'gallery'     => 'page-gallery.php',
		'school'      => 'page-school.php',
		'personal'    => 'page-school.php',
		'lesson'      => 'page-school.php',
		'join'        => 'page-player.php',
		'recruit'     => 'page-player.php',
		'player'      => 'page-player.php',
		'supporters'  => 'page-fan.php',
		'partner'     => 'page-partner.php',
		'sponsor'     => 'page-partner.php',
		'partners'    => 'page-partner.php',
		'contact'     => 'page-contact.php',
	);

	if ( isset( $routes[ $page->post_name ] ) ) {
		$matched = get_theme_file_path( 'page-templates/' . $routes[ $page->post_name ] );
		if ( file_exists( $matched ) ) {
			return $matched;
		}
	}

	return $template;
}
add_filter( 'template_include', 'fc_cravo_route_page' );
