<?php
/**
 * Custom post types.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_register_post_types() {
	$post_types = array(
		'news'    => array( 'news', 'ニュース', 'News', 'dashicons-media-text' ),
		'player'  => array( 'players', '選手', 'Players', 'dashicons-groups' ),
		'staff'   => array( 'staff', 'スタッフ', 'Staff', 'dashicons-id' ),
		'match'   => array( 'matches', '試合', 'Matches', 'dashicons-awards' ),
		'sponsor' => array( 'sponsors', 'スポンサー', 'Sponsors', 'dashicons-businessman' ),
		'event'   => array( 'events', 'イベント', 'Events', 'dashicons-calendar-alt' ),
		'gallery' => array( 'gallery', 'ギャラリー', 'Gallery', 'dashicons-format-gallery' ),
		'school'  => array( 'schools', 'スクール', 'Schools', 'dashicons-welcome-learn-more' ),
		'lesson'  => array( 'lessons', 'レッスン・活動', 'Lessons', 'dashicons-lightbulb' ),
		'ranking' => array( 'rankings', '順位表', 'Rankings', 'dashicons-chart-bar' ),
	);

	foreach ( $post_types as $name => $labels ) {
		$args = array(
			'labels'             => array(
				'name'          => $labels[2],
				'singular_name' => $labels[2],
				'menu_name'     => $labels[1],
				'add_new_item'  => sprintf( __( '%sを追加', 'fc-osaka-cravo' ), $labels[1] ),
			),
			'public'             => true,
			'show_in_rest'       => true,
			'menu_icon'          => $labels[3],
			'menu_position'      => 20,
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			'has_archive'        => $labels[0],
			'rewrite'            => array( 'slug' => $labels[0], 'with_front' => false ),
			'publicly_queryable' => true,
		);
		register_post_type( $name, $args );
	}
}
add_action( 'init', 'fc_cravo_register_post_types', 5 );
