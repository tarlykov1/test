<?php
/**
 * Helpers.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings.
 *
 * @return array
 */
function gspcp_get_default_settings() {
	return array(
		'hero_title'          => 'Детям сотрудников Газстройпрома',
		'hero_subtitle'       => 'Социальные, образовательные и развивающие программы для детей сотрудников группы компаний Газстройпром',
		'hero_button_1_text'  => 'Смотреть программы',
		'hero_button_1_url'   => '#programs',
		'hero_button_2_text'  => 'Подать заявку',
		'hero_button_2_url'   => '#apply',
		'hand_phrase_left'    => 'Строим будущее<br><span>вместе!</span>',
		'hand_phrase_right'   => 'Сильной стране —<br><span>будущее поколение!</span>',
		'show_banner'         => 1,
		'programs_count'      => 6,
		'events_count'        => 4,
		'stories_count'       => 2,
		'enable_demo'         => 1,
	);
}

/**
 * Returns merged settings.
 *
 * @return array
 */
function gspcp_get_settings() {
	$saved = get_option( 'gspcp_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), gspcp_get_default_settings() );
}

/**
 * Returns meta value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key without prefix.
 * @param mixed  $default Default value.
 * @return mixed
 */
function gspcp_get_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, '_gspcp_' . $key, true );
	return '' === $value ? $default : $value;
}

/**
 * Formats event date.
 *
 * @param string $date Date in Y-m-d.
 * @return array
 */
function gspcp_format_event_date_parts( $date ) {
	if ( empty( $date ) ) {
		return array( 'day' => '—', 'month' => '' );
	}

	$timestamp = strtotime( $date );
	if ( ! $timestamp ) {
		return array( 'day' => '—', 'month' => '' );
	}

	$months = array( 1 => 'янв', 2 => 'фев', 3 => 'мар', 4 => 'апр', 5 => 'май', 6 => 'июня', 7 => 'июля', 8 => 'авг', 9 => 'сен', 10 => 'окт', 11 => 'ноя', 12 => 'дек' );
	return array(
		'day'   => gmdate( 'd', $timestamp ),
		'month' => $months[ (int) gmdate( 'n', $timestamp ) ],
	);
}

/**
 * Outputs an image or placeholder.
 *
 * @param int    $post_id Post ID.
 * @param string $class   CSS class.
 * @param string $label   Placeholder label.
 */
function gspcp_render_thumbnail_or_placeholder( $post_id, $class, $label = '★' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( $post_id, 'medium', array( 'class' => esc_attr( $class . '__image' ) ) );
		return;
	}

	printf( '<div class="%1$s gspcp-css-placeholder" aria-hidden="true"><span>%2$s</span></div>', esc_attr( $class ), esc_html( $label ) );
}
