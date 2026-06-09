<?php
/**
 * Admin pages and list table customization.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds settings and instruction pages under the plugin menu.
 */
function gspcp_admin_menu() {
	$parent = 'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE;

	add_submenu_page( $parent, __( 'Добавить программу', 'gsp-children-portal' ), __( 'Добавить программу', 'gsp-children-portal' ), 'edit_posts', 'post-new.php?post_type=' . GSPCP_PROGRAM_POST_TYPE );
	add_submenu_page( $parent, __( 'Направления программ', 'gsp-children-portal' ), __( 'Направления программ', 'gsp-children-portal' ), 'manage_categories', 'edit-tags.php?taxonomy=' . GSPCP_PROGRAM_TAXONOMY . '&post_type=' . GSPCP_PROGRAM_POST_TYPE );
	add_submenu_page( $parent, __( 'Добавить мероприятие', 'gsp-children-portal' ), __( 'Добавить мероприятие', 'gsp-children-portal' ), 'edit_posts', 'post-new.php?post_type=' . GSPCP_EVENT_POST_TYPE );
	add_submenu_page( $parent, __( 'Типы мероприятий', 'gsp-children-portal' ), __( 'Типы мероприятий', 'gsp-children-portal' ), 'manage_categories', 'edit-tags.php?taxonomy=' . GSPCP_EVENT_TAXONOMY . '&post_type=' . GSPCP_EVENT_POST_TYPE );
	add_submenu_page( $parent, __( 'Детям сотрудников — настройки', 'gsp-children-portal' ), __( 'Настройки', 'gsp-children-portal' ), 'manage_options', 'gsp-children-portal-settings', 'gspcp_render_settings_page' );
	add_submenu_page( $parent, __( 'Инструкция', 'gsp-children-portal' ), __( 'Инструкция', 'gsp-children-portal' ), 'manage_options', 'gsp-children-portal-help', 'gspcp_render_help_page' );
}
add_action( 'admin_menu', 'gspcp_admin_menu' );

/**
 * Reorders submenu items.
 */
function gspcp_reorder_submenu() {
	global $submenu;
	$parent = 'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE;
	if ( empty( $submenu[ $parent ] ) ) {
		return;
	}

	$order = array(
		'edit.php?post_type=' . GSPCP_PROGRAM_POST_TYPE,
		'post-new.php?post_type=' . GSPCP_PROGRAM_POST_TYPE,
		'edit-tags.php?taxonomy=' . GSPCP_PROGRAM_TAXONOMY . '&post_type=' . GSPCP_PROGRAM_POST_TYPE,
		'edit.php?post_type=' . GSPCP_EVENT_POST_TYPE,
		'post-new.php?post_type=' . GSPCP_EVENT_POST_TYPE,
		'edit-tags.php?taxonomy=' . GSPCP_EVENT_TAXONOMY . '&post_type=' . GSPCP_EVENT_POST_TYPE,
		'edit.php?post_type=' . GSPCP_STORY_POST_TYPE,
		'edit.php?post_type=' . GSPCP_BANNER_POST_TYPE,
		'gsp-children-portal-settings',
		'gsp-children-portal-help',
	);

	$items = $submenu[ $parent ];
	usort(
		$items,
		function ( $a, $b ) use ( $order ) {
			$ai = array_search( $a[2], $order, true );
			$bi = array_search( $b[2], $order, true );
			return ( false === $ai ? 99 : $ai ) <=> ( false === $bi ? 99 : $bi );
		}
	);
	$submenu[ $parent ] = $items;
}
add_action( 'admin_menu', 'gspcp_reorder_submenu', 99 );

/**
 * Handles settings save.
 */
function gspcp_handle_admin_actions() {
	if ( ! isset( $_POST['gspcp_settings_submit'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_POST['gspcp_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gspcp_settings_nonce'] ) ), 'gspcp_settings_action' ) ) {
		return;
	}

	$raw      = isset( $_POST['gspcp_settings'] ) && is_array( $_POST['gspcp_settings'] ) ? wp_unslash( $_POST['gspcp_settings'] ) : array();
	$settings = array(
		'hero_title'          => sanitize_text_field( $raw['hero_title'] ?? '' ),
		'hero_subtitle'       => sanitize_textarea_field( $raw['hero_subtitle'] ?? '' ),
		'hero_button_1_text'  => sanitize_text_field( $raw['hero_button_1_text'] ?? '' ),
		'hero_button_1_url'   => esc_url_raw( $raw['hero_button_1_url'] ?? '' ),
		'hero_button_2_text'  => sanitize_text_field( $raw['hero_button_2_text'] ?? '' ),
		'hero_button_2_url'   => esc_url_raw( $raw['hero_button_2_url'] ?? '' ),
		'hand_phrase_left'    => wp_kses_post( $raw['hand_phrase_left'] ?? '' ),
		'hand_phrase_right'   => wp_kses_post( $raw['hand_phrase_right'] ?? '' ),
		'show_banner'         => ! empty( $raw['show_banner'] ) ? 1 : 0,
		'programs_count'      => max( 1, absint( $raw['programs_count'] ?? 6 ) ),
		'events_count'        => max( 1, absint( $raw['events_count'] ?? 4 ) ),
		'stories_count'       => max( 1, absint( $raw['stories_count'] ?? 2 ) ),
		'enable_demo'         => ! empty( $raw['enable_demo'] ) ? 1 : 0,
	);
	update_option( 'gspcp_settings', $settings );
	add_settings_error( 'gspcp_messages', 'gspcp_saved', __( 'Настройки сохранены.', 'gsp-children-portal' ), 'updated' );
}
add_action( 'admin_init', 'gspcp_handle_admin_actions' );

function gspcp_render_settings_field( $settings, $key, $label, $type = 'text' ) {
	$value = $settings[ $key ] ?? '';
	echo '<tr><th scope="row"><label for="gspcp_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		printf( '<textarea id="gspcp_%1$s" name="gspcp_settings[%1$s]" rows="4" class="large-text">%2$s</textarea>', esc_attr( $key ), esc_textarea( $value ) );
	} elseif ( 'checkbox' === $type ) {
		printf( '<label><input id="gspcp_%1$s" name="gspcp_settings[%1$s]" type="checkbox" value="1" %2$s> %3$s</label>', esc_attr( $key ), checked( 1, (int) $value, false ), esc_html__( 'Включено', 'gsp-children-portal' ) );
	} else {
		printf( '<input id="gspcp_%1$s" name="gspcp_settings[%1$s]" type="%2$s" value="%3$s" class="regular-text">', esc_attr( $key ), esc_attr( $type ), esc_attr( $value ) );
	}
	echo '</td></tr>';
}

function gspcp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = gspcp_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Детям сотрудников — настройки', 'gsp-children-portal' ); ?></h1>
		<?php settings_errors( 'gspcp_messages' ); ?>
		<form method="post">
			<?php wp_nonce_field( 'gspcp_settings_action', 'gspcp_settings_nonce' ); ?>
			<table class="form-table" role="presentation">
				<?php
				gspcp_render_settings_field( $settings, 'hero_title', __( 'Заголовок hero-блока', 'gsp-children-portal' ) );
				gspcp_render_settings_field( $settings, 'hero_subtitle', __( 'Подзаголовок hero-блока', 'gsp-children-portal' ), 'textarea' );
				gspcp_render_settings_field( $settings, 'hero_button_1_text', __( 'Текст кнопки 1', 'gsp-children-portal' ) );
				gspcp_render_settings_field( $settings, 'hero_button_1_url', __( 'Ссылка кнопки 1', 'gsp-children-portal' ), 'url' );
				gspcp_render_settings_field( $settings, 'hero_button_2_text', __( 'Текст кнопки 2', 'gsp-children-portal' ) );
				gspcp_render_settings_field( $settings, 'hero_button_2_url', __( 'Ссылка кнопки 2', 'gsp-children-portal' ), 'url' );
				gspcp_render_settings_field( $settings, 'hand_phrase_left', __( 'Верхняя рукописная фраза слева', 'gsp-children-portal' ), 'textarea' );
				gspcp_render_settings_field( $settings, 'hand_phrase_right', __( 'Верхняя рукописная фраза справа', 'gsp-children-portal' ), 'textarea' );
				gspcp_render_settings_field( $settings, 'show_banner', __( 'Включить/выключить партнерский баннер', 'gsp-children-portal' ), 'checkbox' );
				gspcp_render_settings_field( $settings, 'programs_count', __( 'Количество программ на главной', 'gsp-children-portal' ), 'number' );
				gspcp_render_settings_field( $settings, 'events_count', __( 'Количество мероприятий на главной', 'gsp-children-portal' ), 'number' );
				gspcp_render_settings_field( $settings, 'stories_count', __( 'Количество историй на главной', 'gsp-children-portal' ), 'number' );
				gspcp_render_settings_field( $settings, 'enable_demo', __( 'Включить демо-заглушки, если контента нет', 'gsp-children-portal' ), 'checkbox' );
				?>
			</table>
			<?php submit_button( __( 'Сохранить настройки', 'gsp-children-portal' ), 'primary', 'gspcp_settings_submit' ); ?>
		</form>
	</div>
	<?php
}

function gspcp_render_help_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Инструкция', 'gsp-children-portal' ); ?></h1>
		<div class="card">
			<p><?php esc_html_e( 'Создайте обычную страницу WordPress и вставьте шорткод:', 'gsp-children-portal' ); ?> <code>[gsp_children_portal]</code></p>
			<p><?php esc_html_e( 'Контент добавляется только через меню «Детям сотрудников»: программы, мероприятия, истории и баннеры.', 'gsp-children-portal' ); ?></p>
			<p><?php esc_html_e( 'Если активного контента нет и включены демо-заглушки, портал покажет HTML/CSS-карточки из референсной верстки.', 'gsp-children-portal' ); ?></p>
		</div>
	</div>
	<?php
}

function gspcp_manage_columns( $columns ) {
	$columns['gspcp_active'] = __( 'Активность', 'gsp-children-portal' );
	$columns['gspcp_order']  = __( 'Порядок', 'gsp-children-portal' );
	return $columns;
}
foreach ( array( GSPCP_PROGRAM_POST_TYPE, GSPCP_EVENT_POST_TYPE, GSPCP_STORY_POST_TYPE, GSPCP_BANNER_POST_TYPE ) as $gspcp_type ) {
	add_filter( 'manage_' . $gspcp_type . '_posts_columns', 'gspcp_manage_columns' );
}

function gspcp_render_column( $column, $post_id ) {
	if ( 'gspcp_active' === $column ) {
		echo '1' === gspcp_get_meta( $post_id, 'active', '1' ) ? esc_html__( 'Да', 'gsp-children-portal' ) : esc_html__( 'Нет', 'gsp-children-portal' );
	}
	if ( 'gspcp_order' === $column ) {
		echo esc_html( gspcp_get_meta( $post_id, 'order', '0' ) );
	}
}
foreach ( array( GSPCP_PROGRAM_POST_TYPE, GSPCP_EVENT_POST_TYPE, GSPCP_STORY_POST_TYPE, GSPCP_BANNER_POST_TYPE ) as $gspcp_type ) {
	add_action( 'manage_' . $gspcp_type . '_posts_custom_column', 'gspcp_render_column', 10, 2 );
}
