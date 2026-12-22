<?php

/**
 * Route dedicated Lovable page slugs to WordPress theme templates.
 *
 * @package FC_Osaka_CRAVO
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Slugs served by a theme template even when no matching WordPress page exists.
 *
 * @return array<string, string> Request path => template file name.
 */
function fc_cravo_request_routes()
{
	return array(
		'news'     => 'page-news.php',
		'events'   => 'page-news.php',
		'team'     => 'page-team.php',
		'players'  => 'page-team.php',
		'staff'    => 'page-team.php',
		'academy'  => 'page-school.php',
		'personal' => 'page-school.php',
	);
}

function fc_cravo_current_request_path()
{
	return trim((string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH), '/');
}

// Theme-served slugs must not be reported as 404. template_redirect runs before
// WordPress answers HEAD requests, so status and query flags are corrected there.
function fc_cravo_clear_404_for_theme_routes()
{
	if (! is_404()) {
		return;
	}
	$routes = fc_cravo_request_routes();
	$path   = fc_cravo_current_request_path();
	if (isset($routes[$path]) && file_exists(get_theme_file_path('page-templates/' . $routes[$path]))) {
		global $wp_query;
		$wp_query->is_404 = false;
		status_header(200);
	}
}
add_action('template_redirect', 'fc_cravo_clear_404_for_theme_routes');

function fc_cravo_route_page($template)
{
	if (is_post_type_archive('match')) {
		$matched = get_theme_file_path('page-templates/page-matches.php');
		if (file_exists($matched)) {
			return $matched;
		}
	}

	// A site may use the NEWS page as WordPress's posts page, which is not
	// reported as is_page() during the main query.
	if (is_home() && get_option('page_for_posts')) {
		$matched = get_theme_file_path('page-templates/page-news.php');
		if (file_exists($matched)) {
			return $matched;
		}
	}

	$request_routes = fc_cravo_request_routes();
	$request_path   = fc_cravo_current_request_path();
	if (isset($request_routes[$request_path])) {
		$matched = get_theme_file_path('page-templates/' . $request_routes[$request_path]);
		if (file_exists($matched)) {
			return $matched;
		}
	}

	if (! is_page()) {
		return $template;
	}

	$page = get_queried_object();
	if (! $page instanceof WP_Post) {
		return $template;
	}

	$routes = array(
		'club'        => 'page-club.php',
		'about'       => 'page-club.php',
		'club/access' => 'page-club.php',
		'access'      => 'page-club.php',
		'fan'         => 'page-fan.php',
		'academy'     => 'page-school.php',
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
		'recruitment' => 'page-recruitment.php',
		'contact'     => 'page-contact.php',
	);

	if (isset($routes[$page->post_name])) {
		$matched = get_theme_file_path('page-templates/' . $routes[$page->post_name]);
		if (file_exists($matched)) {
			return $matched;
		}
	}

	return $template;
}
add_filter('template_include', 'fc_cravo_route_page');
