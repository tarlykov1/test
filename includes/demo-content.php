<?php
/**
 * Demo data arrays rendered when no CPT content exists.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function gspcp_get_demo_programs() {
	return array(
		array( 'title' => 'Образование', 'description' => 'Дополнительные занятия, подготовка к экзаменам, образовательные курсы', 'age' => '6–17 лет', 'icon' => '★', 'class' => 'thumb--education', 'url' => '#' ),
		array( 'title' => 'Спорт', 'description' => 'Спортивные секции, турниры и оздоровительные программы', 'age' => '6–17 лет', 'icon' => '🏒', 'class' => 'thumb--sport', 'url' => '#' ),
		array( 'title' => 'Лагеря', 'description' => 'Загородные и тематические лагеря, смены и экспедиции', 'age' => '7–17 лет', 'icon' => '⛺', 'class' => 'thumb--camp', 'url' => '#' ),
		array( 'title' => 'Олимпиады', 'description' => 'Олимпиады и конкурсы по различным предметам и направлениям', 'age' => '7–17 лет', 'icon' => '✍', 'class' => 'thumb--olymp', 'url' => '#' ),
		array( 'title' => 'Развитие', 'description' => 'Творческие студии, технические кружки и мастер-классы', 'age' => '6–17 лет', 'icon' => '🤖', 'class' => 'thumb--develop', 'url' => '#' ),
		array( 'title' => 'Профориентация', 'description' => 'Профориентационные программы и экскурсии на объекты', 'age' => '12–17 лет', 'icon' => '🔭', 'class' => 'thumb--career', 'url' => '#' ),
	);
}

function gspcp_get_demo_events() {
	return array(
		array( 'title' => 'Олимпиада по математике', 'description' => 'Регистрация до 15 мая', 'date' => '2026-05-25', 'icon' => '✍', 'class' => 'thumb--olymp', 'url' => '#' ),
		array( 'title' => 'Летняя смена «Путешествие к открытиям»', 'description' => 'Регистрация до 20 мая', 'date' => '2026-06-07', 'icon' => '⛺', 'class' => 'thumb--camp', 'url' => '#' ),
		array( 'title' => 'Вебинар для родителей «Как поддержать ребёнка»', 'description' => 'Онлайн', 'date' => '2026-06-15', 'icon' => '★', 'class' => 'thumb--education', 'url' => '#' ),
		array( 'title' => 'Технический лагерь «Инженеры будущего»', 'description' => 'Регистрация до 25 июня', 'date' => '2026-07-01', 'icon' => '🤖', 'class' => 'thumb--develop', 'url' => '#' ),
	);
}

function gspcp_get_demo_stories() {
	return array(
		array( 'author' => 'Андрей К.', 'position' => 'инженер', 'text' => '«Мой сын участвует в программе профориентации и уже побывал на настоящем строительном объекте. Это вдохновляет его на новые цели!»', 'caption' => 'сын участвует в программе профориентации', 'class' => 'thumb--story-boy', 'url' => '#' ),
		array( 'author' => 'Елена М.', 'position' => 'экономист', 'text' => '«Благодаря программам Газстройпрома дочь получила грант и нашла новых друзей!»', 'caption' => 'дочь участвует в творческой студии', 'class' => 'thumb--story-girl', 'url' => '#' ),
	);
}

function gspcp_get_demo_banner() {
	return array(
		'title'       => 'Скидка для сотрудников Газстройпрома от Skysmart',
		'description' => 'Онлайн-занятия для детей по школьным предметам, программированию и английскому языку на специальных условиях для сотрудников группы Газстройпром.',
		'benefits'    => array( 'Индивидуальные занятия', 'Подготовка к ОГЭ/ЕГЭ', 'Английский язык', 'Программирование' ),
		'discount'    => '−20%',
		'button_1'    => 'Получить скидку',
		'url_1'       => '#discount',
		'button_2'    => 'Подробнее о программе',
		'url_2'       => '#details',
		'partner'     => '▶ skysmart',
	);
}
