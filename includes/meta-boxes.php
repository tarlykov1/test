<?php
/**
 * Meta boxes.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns meta field config by CPT.
 *
 * @param string $post_type Post type.
 * @return array
 */
function gspcp_get_meta_fields( $post_type ) {
	$common = array(
		'link'   => array( 'label' => __( 'Ссылка', 'gsp-children-portal' ), 'type' => 'url' ),
		'order'  => array( 'label' => __( 'Порядок сортировки', 'gsp-children-portal' ), 'type' => 'number' ),
		'active' => array( 'label' => __( 'Активность', 'gsp-children-portal' ), 'type' => 'checkbox' ),
	);

	switch ( $post_type ) {
		case GSPCP_PROGRAM_POST_TYPE:
			return array_merge( array( 'short_description' => array( 'label' => __( 'Краткое описание', 'gsp-children-portal' ), 'type' => 'textarea' ), 'age' => array( 'label' => __( 'Возраст', 'gsp-children-portal' ), 'type' => 'text' ) ), $common );
		case GSPCP_EVENT_POST_TYPE:
			return array_merge( array( 'short_description' => array( 'label' => __( 'Краткое описание', 'gsp-children-portal' ), 'type' => 'textarea' ), 'event_date' => array( 'label' => __( 'Дата мероприятия', 'gsp-children-portal' ), 'type' => 'date' ), 'registration_end' => array( 'label' => __( 'Дата окончания регистрации', 'gsp-children-portal' ), 'type' => 'date' ) ), $common );
		case GSPCP_STORY_POST_TYPE:
			return array_merge( array( 'author_name' => array( 'label' => __( 'Имя автора', 'gsp-children-portal' ), 'type' => 'text' ), 'position' => array( 'label' => __( 'Должность/подпись', 'gsp-children-portal' ), 'type' => 'text' ), 'story_text' => array( 'label' => __( 'Текст истории', 'gsp-children-portal' ), 'type' => 'textarea' ) ), $common );
		case GSPCP_BANNER_POST_TYPE:
			return array( 'banner_description' => array( 'label' => __( 'Описание', 'gsp-children-portal' ), 'type' => 'textarea' ), 'benefits' => array( 'label' => __( 'Список преимуществ (каждое с новой строки)', 'gsp-children-portal' ), 'type' => 'textarea' ), 'discount' => array( 'label' => __( 'Размер скидки', 'gsp-children-portal' ), 'type' => 'text' ), 'button_1_text' => array( 'label' => __( 'Текст кнопки 1', 'gsp-children-portal' ), 'type' => 'text' ), 'button_1_url' => array( 'label' => __( 'Ссылка кнопки 1', 'gsp-children-portal' ), 'type' => 'url' ), 'button_2_text' => array( 'label' => __( 'Текст кнопки 2', 'gsp-children-portal' ), 'type' => 'text' ), 'button_2_url' => array( 'label' => __( 'Ссылка кнопки 2', 'gsp-children-portal' ), 'type' => 'url' ), 'partner' => array( 'label' => __( 'Логотип/название партнера', 'gsp-children-portal' ), 'type' => 'text' ), 'active' => array( 'label' => __( 'Активность', 'gsp-children-portal' ), 'type' => 'checkbox' ) );
	}

	return array();
}

function gspcp_add_meta_boxes() {
	foreach ( array( GSPCP_PROGRAM_POST_TYPE, GSPCP_EVENT_POST_TYPE, GSPCP_STORY_POST_TYPE, GSPCP_BANNER_POST_TYPE ) as $post_type ) {
		add_meta_box( 'gspcp_details', __( 'Поля портала', 'gsp-children-portal' ), 'gspcp_render_meta_box', $post_type, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'gspcp_add_meta_boxes' );

function gspcp_render_meta_box( $post ) {
	wp_nonce_field( 'gspcp_save_meta', 'gspcp_meta_nonce' );
	foreach ( gspcp_get_meta_fields( $post->post_type ) as $key => $field ) {
		$value = gspcp_get_meta( $post->ID, $key, 'active' === $key ? '1' : '' );
		printf( '<p><label for="gspcp_%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $field['label'] ) );
		if ( 'textarea' === $field['type'] ) {
			printf( '<textarea id="gspcp_%1$s" name="gspcp_meta[%1$s]" rows="4" style="width:100%%;">%2$s</textarea>', esc_attr( $key ), esc_textarea( $value ) );
		} elseif ( 'checkbox' === $field['type'] ) {
			printf( '<label><input type="checkbox" id="gspcp_%1$s" name="gspcp_meta[%1$s]" value="1" %2$s> %3$s</label>', esc_attr( $key ), checked( '1', $value, false ), esc_html__( 'Показывать на странице', 'gsp-children-portal' ) );
		} else {
			printf( '<input id="gspcp_%1$s" name="gspcp_meta[%1$s]" type="%2$s" value="%3$s" style="width:100%%;max-width:680px;">', esc_attr( $key ), esc_attr( $field['type'] ), esc_attr( $value ) );
		}
		echo '</p>';
	}
}

function gspcp_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['gspcp_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gspcp_meta_nonce'] ) ), 'gspcp_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );
	$fields    = gspcp_get_meta_fields( $post_type );
	$posted    = isset( $_POST['gspcp_meta'] ) && is_array( $_POST['gspcp_meta'] ) ? wp_unslash( $_POST['gspcp_meta'] ) : array();

	foreach ( $fields as $key => $field ) {
		$raw = isset( $posted[ $key ] ) ? $posted[ $key ] : '';
		if ( 'checkbox' === $field['type'] ) {
			$value = $raw ? '1' : '0';
		} elseif ( 'url' === $field['type'] ) {
			$value = esc_url_raw( $raw );
		} elseif ( 'number' === $field['type'] ) {
			$value = (string) absint( $raw );
		} elseif ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_gspcp_' . $key, $value );
	}
}
add_action( 'save_post', 'gspcp_save_meta_box' );
