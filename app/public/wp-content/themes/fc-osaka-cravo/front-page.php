<?php
/**
 * Front page.
 *
 * @package FC_Osaka_CRAVO
 */

get_header();

$hero_image   = fc_cravo_hero_image_url();
$catchcopy_en = fc_cravo_get_catchcopy_en();
$catchcopy    = fc_cravo_get_catchcopy();
$hero_lines   = 'Challenge for the Future' === $catchcopy_en ? array( 'Challenge', 'for the Future' ) : array( $catchcopy_en );

$next_match = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'ASC',
	'no_found_rows'  => true,
	'meta_query'     => array(
		array(
			'key'     => '_fc_cravo_match_date',
			'value'   => wp_date( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		),
	),
) );
$latest_result = new WP_Query( array(
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'meta_key'       => '_fc_cravo_match_date',
	'orderby'        => 'meta_value',
	'order'          => 'DESC',
	'no_found_rows'  => true,
	'meta_query'     => array(
		array( 'key' => '_fc_cravo_match_status', 'value' => 'finished', 'compare' => '=' ),
	),
) );
$news = new WP_Query( array(
	'post_type'      => 'news',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
) );
$ranking = new WP_Query( array(
	'post_type'      => 'ranking',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_rank',
	'orderby'        => 'meta_value_num',
	'order'          => 'ASC',
	'no_found_rows'  => true,
) );

$foundation = get_option( 'fc_cravo_foundation', '2013年' );
$hometown   = get_option( 'fc_cravo_hometown', '大阪府守口市・門真市' );
$mission    = get_option( 'fc_cravo_mission', 'サッカーを通じて地域に愛されるクラブを目指す' );

$academy_url      = get_option( 'fc_cravo_academy_url' );
$academy_external = (bool) $academy_url;
$academy_url      = $academy_url ?: home_url( '/school/' );

$instagram_accounts = array(
	array(
		'name'     => 'FC大阪CRAVO',
		'handle'   => '@fcosaka_cravo',
		'posts'    => fc_cravo_get_instagram_media( 'fc_cravo_instagram_access_token', 'fcosaka_cravo', 'FC大阪CRAVO' ),
		'url'      => trim( (string) get_option( 'fc_cravo_instagram_url', '' ) ) ?: 'https://www.instagram.com/fcosaka_cravo/',
	),
	array(
		'name'     => 'スクール',
		'handle'   => '@osakapioneu15',
		'posts'    => fc_cravo_get_instagram_media( 'fc_cravo_instagram_school_access_token', 'osakapioneu15', 'スクール' ),
		'url'      => trim( (string) get_option( 'fc_cravo_instagram_school_url', '' ) ) ?: 'https://www.instagram.com/osakapioneu15/',
	),
);

$ticker = array( 'CHALLENGE FOR THE FUTURE', 'FC OSAKA CRAVO', 'OSAKA — MORIGUCHI / KADOMA', 'WOMEN\'S FOOTBALL' );
?>
<main id="main" class="fc-main fc-home" tabindex="-1">
	<?php get_template_part( 'template-parts/home/hero', null, array( 'hero_image' => $hero_image, 'catchcopy_en' => $catchcopy_en, 'catchcopy' => $catchcopy, 'hero_lines' => $hero_lines, 'ticker' => $ticker ) ); ?>

	<?php get_template_part( 'template-parts/home/match-center', null, array( 'next_match' => $next_match, 'latest_result' => $latest_result, 'ranking' => $ranking ) ); ?>

	<?php get_template_part( 'template-parts/home/news', null, array( 'news' => $news ) ); ?>

	<?php get_template_part( 'template-parts/home/explore' ); ?>

	<?php get_template_part( 'template-parts/home/vision', null, array( 'mission' => $mission, 'foundation' => $foundation, 'hometown' => $hometown ) ); ?>

	<?php get_template_part( 'template-parts/home/academy', null, array( 'academy_url' => $academy_url, 'academy_external' => $academy_external ) ); ?>

	<?php get_template_part( 'template-parts/home/instagram', null, array( 'instagram_accounts' => $instagram_accounts ) ); ?>

	<?php get_template_part( 'template-parts/partners' ); ?>
</main>
<?php get_footer(); ?>
