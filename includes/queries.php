<?php
/**
 * Front-end queries.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gets active posts.
 *
 * @param string $post_type Post type.
 * @param int    $count     Limit.
 * @return WP_Post[]
 */
function gspcp_get_active_posts( $post_type, $count ) {
	$query = new WP_Query(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, absint( $count ) ),
			'orderby'        => array( 'meta_value_num' => 'ASC', 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'meta_key'       => '_gspcp_order',
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_gspcp_active',
					'value'   => '1',
					'compare' => '=',
				),
				array(
					'key'     => '_gspcp_active',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	return $query->posts;
}

/**
 * Gets first active banner.
 *
 * @return WP_Post|null
 */
function gspcp_get_active_banner() {
	$posts = gspcp_get_active_posts( GSPCP_BANNER_POST_TYPE, 1 );
	return empty( $posts ) ? null : $posts[0];
}

/**
 * Builds template context.
 *
 * @return array
 */
function gspcp_get_portal_context() {
	$settings = gspcp_get_settings();
	$demo     = ! empty( $settings['enable_demo'] );

	return array(
		'settings' => $settings,
		'programs' => gspcp_get_active_posts( GSPCP_PROGRAM_POST_TYPE, $settings['programs_count'] ),
		'events'   => gspcp_get_active_posts( GSPCP_EVENT_POST_TYPE, $settings['events_count'] ),
		'stories'  => gspcp_get_active_posts( GSPCP_STORY_POST_TYPE, $settings['stories_count'] ),
		'banner'   => ! empty( $settings['show_banner'] ) ? gspcp_get_active_banner() : null,
		'demo'     => array(
			'programs' => $demo ? gspcp_get_demo_programs() : array(),
			'events'   => $demo ? gspcp_get_demo_events() : array(),
			'stories'  => $demo ? gspcp_get_demo_stories() : array(),
			'banner'   => ( $demo && ! empty( $settings['show_banner'] ) ) ? gspcp_get_demo_banner() : array(),
		),
	);
}
