<?php
/**
 * Taxonomy registration.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const GSPCP_PROGRAM_TAXONOMY = 'gsp_child_program_category';
const GSPCP_EVENT_TAXONOMY   = 'gsp_child_event_category';
const GSPCP_TAXONOMY         = GSPCP_PROGRAM_TAXONOMY;

/**
 * Registers taxonomies.
 */
function gspcp_register_taxonomy() {
	register_taxonomy(
		GSPCP_PROGRAM_TAXONOMY,
		array( GSPCP_PROGRAM_POST_TYPE ),
		array(
			'labels'            => array(
				'name'          => __( 'Направления программ', 'gsp-children-portal' ),
				'singular_name' => __( 'Направление программ', 'gsp-children-portal' ),
				'menu_name'     => __( 'Направления программ', 'gsp-children-portal' ),
				'all_items'     => __( 'Все направления программ', 'gsp-children-portal' ),
				'add_new_item'  => __( 'Добавить направление', 'gsp-children-portal' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
		)
	);

	register_taxonomy(
		GSPCP_EVENT_TAXONOMY,
		array( GSPCP_EVENT_POST_TYPE ),
		array(
			'labels'            => array(
				'name'          => __( 'Типы мероприятий', 'gsp-children-portal' ),
				'singular_name' => __( 'Тип мероприятия', 'gsp-children-portal' ),
				'menu_name'     => __( 'Типы мероприятий', 'gsp-children-portal' ),
				'all_items'     => __( 'Все типы мероприятий', 'gsp-children-portal' ),
				'add_new_item'  => __( 'Добавить тип мероприятия', 'gsp-children-portal' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
		)
	);
}
add_action( 'init', 'gspcp_register_taxonomy' );

/**
 * Kept for activation compatibility.
 */
function gspcp_ensure_section_terms() {}
