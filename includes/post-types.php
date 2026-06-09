<?php
/**
 * Custom post type registration.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const GSPCP_PROGRAM_POST_TYPE = 'gsp_child_program';
const GSPCP_EVENT_POST_TYPE   = 'gsp_child_event';
const GSPCP_STORY_POST_TYPE   = 'gsp_child_story';
const GSPCP_BANNER_POST_TYPE  = 'gsp_child_banner';
const GSPCP_POST_TYPE         = GSPCP_PROGRAM_POST_TYPE;

/**
 * Registers children portal CPTs.
 */
function gspcp_register_post_type() {
	$types = array(
		GSPCP_PROGRAM_POST_TYPE => array(
			'name'          => __( 'Программы для детей', 'gsp-children-portal' ),
			'singular'      => __( 'Программа для детей', 'gsp-children-portal' ),
			'menu'          => __( 'Детям сотрудников', 'gsp-children-portal' ),
			'all_items'     => __( 'Все программы', 'gsp-children-portal' ),
			'add_new_item'  => __( 'Добавить программу', 'gsp-children-portal' ),
			'featured'      => __( 'Изображение программы', 'gsp-children-portal' ),
			'dashicon'      => 'dashicons-groups',
			'show_in_menu'  => true,
			'menu_position' => 26,
		),
		GSPCP_EVENT_POST_TYPE   => array(
			'name'         => __( 'Мероприятия', 'gsp-children-portal' ),
			'singular'     => __( 'Мероприятие', 'gsp-children-portal' ),
			'menu'         => __( 'Мероприятия', 'gsp-children-portal' ),
			'all_items'    => __( 'Все мероприятия', 'gsp-children-portal' ),
			'add_new_item' => __( 'Добавить мероприятие', 'gsp-children-portal' ),
			'featured'     => __( 'Изображение мероприятия', 'gsp-children-portal' ),
			'dashicon'     => 'dashicons-calendar-alt',
			'show_in_menu' => 'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE,
		),
		GSPCP_STORY_POST_TYPE   => array(
			'name'         => __( 'Истории сотрудников', 'gsp-children-portal' ),
			'singular'     => __( 'История сотрудника', 'gsp-children-portal' ),
			'menu'         => __( 'Истории сотрудников', 'gsp-children-portal' ),
			'all_items'    => __( 'Истории сотрудников', 'gsp-children-portal' ),
			'add_new_item' => __( 'Добавить историю', 'gsp-children-portal' ),
			'featured'     => __( 'Изображение автора', 'gsp-children-portal' ),
			'dashicon'     => 'dashicons-format-quote',
			'show_in_menu' => 'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE,
		),
		GSPCP_BANNER_POST_TYPE  => array(
			'name'         => __( 'Баннеры', 'gsp-children-portal' ),
			'singular'     => __( 'Партнерский баннер', 'gsp-children-portal' ),
			'menu'         => __( 'Баннеры', 'gsp-children-portal' ),
			'all_items'    => __( 'Баннеры', 'gsp-children-portal' ),
			'add_new_item' => __( 'Добавить баннер', 'gsp-children-portal' ),
			'featured'     => __( 'Изображение/заглушка баннера', 'gsp-children-portal' ),
			'dashicon'     => 'dashicons-megaphone',
			'show_in_menu' => 'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE,
		),
	);

	foreach ( $types as $post_type => $config ) {
		$labels = array(
			'name'               => $config['name'],
			'singular_name'      => $config['singular'],
			'menu_name'          => $config['menu'],
			'name_admin_bar'     => $config['singular'],
			'add_new'            => __( 'Добавить', 'gsp-children-portal' ),
			'add_new_item'       => $config['add_new_item'],
			'new_item'           => __( 'Новая запись', 'gsp-children-portal' ),
			'edit_item'          => __( 'Редактировать', 'gsp-children-portal' ),
			'view_item'          => __( 'Просмотреть', 'gsp-children-portal' ),
			'all_items'          => $config['all_items'],
			'search_items'       => __( 'Искать', 'gsp-children-portal' ),
			'not_found'          => __( 'Записи не найдены.', 'gsp-children-portal' ),
			'not_found_in_trash' => __( 'В корзине записей не найдено.', 'gsp-children-portal' ),
			'featured_image'     => $config['featured'],
			'set_featured_image' => __( 'Задать изображение', 'gsp-children-portal' ),
		);

		register_post_type(
			$post_type,
			array(
				'labels'             => $labels,
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => $config['show_in_menu'],
				'menu_position'      => isset( $config['menu_position'] ) ? absint( $config['menu_position'] ) : null,
				'menu_icon'          => $config['dashicon'],
				'show_in_rest'       => true,
				'has_archive'        => false,
				'hierarchical'       => false,
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'capability_type'    => 'post',
				'map_meta_cap'       => true,
			)
		);
	}
}
add_action( 'init', 'gspcp_register_post_type' );
