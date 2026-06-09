<?php
/**
 * Portal shortcode template.
 *
 * @package GSP_Children_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $context['settings'];
$links    = $context['links'];
?>
<div class="gsp-children-page">
	<div class="page-shell">
		<header class="site-header">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Газстройпром', 'gsp-children-portal' ); ?>"><?php esc_html_e( 'ГАЗСТРОЙПРОМ', 'gsp-children-portal' ); ?></a>
			<nav class="main-nav" aria-label="<?php esc_attr_e( 'Главное меню', 'gsp-children-portal' ); ?>">
				<a href="#programs"><?php esc_html_e( 'Программы', 'gsp-children-portal' ); ?></a>
				<a href="#events"><?php esc_html_e( 'Мероприятия', 'gsp-children-portal' ); ?></a>
				<a href="#partners"><?php esc_html_e( 'Партнёры', 'gsp-children-portal' ); ?></a>
				<a href="#stories"><?php esc_html_e( 'Истории', 'gsp-children-portal' ); ?></a>
				<a href="#faq"><?php esc_html_e( 'Вопросы и ответы', 'gsp-children-portal' ); ?></a>
			</nav>
			<a class="account-link" href="<?php echo esc_url( $links['account_url'] ); ?>"><span class="account-icon">♙</span><?php esc_html_e( 'Личный кабинет', 'gsp-children-portal' ); ?></a>
		</header>

		<main>
			<section class="hero" aria-labelledby="hero-title">
				<div class="hero__content">
					<div class="hero__slogan hero__slogan--left"><span class="star">✦</span><?php echo wp_kses_post( $settings['hand_phrase_left'] ); ?></div>
					<h1 id="hero-title"><?php echo esc_html( $settings['hero_title'] ); ?></h1>
					<p><?php echo esc_html( $settings['hero_subtitle'] ); ?></p>
					<div class="hero__actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $settings['hero_button_1_url'] ); ?>"><?php echo esc_html( $settings['hero_button_1_text'] ); ?></a>
						<a class="btn btn--outline" href="<?php echo esc_url( $settings['hero_button_2_url'] ); ?>"><?php echo esc_html( $settings['hero_button_2_text'] ); ?></a>
					</div>
				</div>
				<div class="hero__illustration" aria-hidden="true">
					<div class="hero__slogan hero__slogan--right"><?php echo wp_kses_post( $settings['hand_phrase_right'] ); ?></div>
					<div class="sun"></div><div class="mountains"></div>
					<div class="children-placeholder"><div class="child child--boy"><span></span></div><div class="child child--girl"><span></span></div></div>
					<div class="factory-placeholder"><i></i><i></i><i></i><i></i><b></b></div><div class="pipeline"></div><div class="plane">✈</div>
				</div>
			</section>

			<section class="section programs" id="programs" aria-labelledby="programs-title">
				<h2 id="programs-title"><?php esc_html_e( 'Программы и направления', 'gsp-children-portal' ); ?></h2>
				<div class="programs-layout">
					<div class="program-grid">
						<?php if ( ! empty( $context['programs'] ) ) : ?>
							<?php foreach ( $context['programs'] as $program ) : $url = gspcp_get_meta( $program->ID, 'link', '#' ); ?>
								<article class="program-card">
									<a href="<?php echo esc_url( $url ); ?>">
										<?php gspcp_render_thumbnail_or_placeholder( $program->ID, 'thumb', '★' ); ?>
										<h3><?php echo esc_html( get_the_title( $program ) ); ?></h3>
										<p><?php echo esc_html( gspcp_get_meta( $program->ID, 'short_description', wp_strip_all_tags( $program->post_content ) ) ); ?></p>
										<div class="card-bottom"><span><?php echo esc_html( gspcp_get_meta( $program->ID, 'age', '' ) ); ?></span><span aria-hidden="true">→</span></div>
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<?php foreach ( $context['demo']['programs'] as $program ) : ?>
								<article class="program-card"><a href="<?php echo esc_url( $program['url'] ); ?>"><div class="thumb <?php echo esc_attr( $program['class'] ); ?>"><span><?php echo esc_html( $program['icon'] ); ?></span></div><h3><?php echo esc_html( $program['title'] ); ?></h3><p><?php echo esc_html( $program['description'] ); ?></p><div class="card-bottom"><span><?php echo esc_html( $program['age'] ); ?></span><span aria-hidden="true">→</span></div></a></article>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $settings['show_banner'] ) ) : ?>
						<?php $banner = $context['banner']; $demo_banner = $context['demo']['banner']; ?>
						<?php if ( $banner || ! empty( $demo_banner ) ) : ?>
							<aside class="promo" id="partners" aria-label="<?php esc_attr_e( 'Партнёрская программа', 'gsp-children-portal' ); ?>">
								<?php
								$banner_title       = $banner ? get_the_title( $banner ) : $demo_banner['title'];
								$banner_description = $banner ? gspcp_get_meta( $banner->ID, 'banner_description', wp_strip_all_tags( $banner->post_content ) ) : $demo_banner['description'];
								$benefits           = $banner ? preg_split( '/\r\n|\r|\n/', gspcp_get_meta( $banner->ID, 'benefits', '' ) ) : $demo_banner['benefits'];
								$discount           = $banner ? gspcp_get_meta( $banner->ID, 'discount', '' ) : $demo_banner['discount'];
								$button_1           = $banner ? gspcp_get_meta( $banner->ID, 'button_1_text', '' ) : $demo_banner['button_1'];
								$url_1              = $banner ? gspcp_get_meta( $banner->ID, 'button_1_url', '#' ) : $demo_banner['url_1'];
								$button_2           = $banner ? gspcp_get_meta( $banner->ID, 'button_2_text', '' ) : $demo_banner['button_2'];
								$url_2              = $banner ? gspcp_get_meta( $banner->ID, 'button_2_url', '#' ) : $demo_banner['url_2'];
								$partner            = $banner ? gspcp_get_meta( $banner->ID, 'partner', '' ) : $demo_banner['partner'];
								?>
								<div class="promo__copy"><h2><?php echo esc_html( $banner_title ); ?></h2><p><?php echo esc_html( $banner_description ); ?></p><ul><?php foreach ( array_filter( $benefits ) as $benefit ) : ?><li><?php echo esc_html( $benefit ); ?></li><?php endforeach; ?></ul><div class="promo__actions"><a class="btn btn--green" href="<?php echo esc_url( $url_1 ); ?>"><?php echo esc_html( $button_1 ); ?></a><a class="btn btn--outline-light" href="<?php echo esc_url( $url_2 ); ?>"><?php echo esc_html( $button_2 ); ?></a></div></div>
								<div class="promo__art" aria-hidden="true"><div class="discount"><?php echo esc_html( $discount ); ?><small><?php esc_html_e( 'для сотрудников ГСП', 'gsp-children-portal' ); ?></small></div><div class="rocket">🚀</div><div class="online-child"></div><div class="skysmart"><?php echo esc_html( $partner ); ?></div></div>
							</aside>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<div class="center-action"><a class="btn btn--outline small" href="<?php echo esc_url( $links['programs_url'] ); ?>"><?php esc_html_e( 'Все программы', 'gsp-children-portal' ); ?></a></div>
			</section>

			<section class="content-row">
				<section class="section events" id="events" aria-labelledby="events-title"><h2 id="events-title"><?php esc_html_e( 'Ближайшие мероприятия', 'gsp-children-portal' ); ?></h2><div class="event-list">
					<?php if ( ! empty( $context['events'] ) ) : foreach ( $context['events'] as $event ) : $parts = gspcp_format_event_date_parts( gspcp_get_meta( $event->ID, 'event_date', '' ) ); ?>
						<article class="event-card"><a class="event-card__link" href="<?php echo esc_url( gspcp_get_meta( $event->ID, 'link', '#' ) ); ?>"><?php gspcp_render_thumbnail_or_placeholder( $event->ID, 'event-thumb', '★' ); ?><div class="event-date"><b><?php echo esc_html( $parts['day'] ); ?></b><span><?php echo esc_html( $parts['month'] ); ?></span></div><div class="event-info"><h3><?php echo esc_html( get_the_title( $event ) ); ?></h3><p><?php echo esc_html( gspcp_get_meta( $event->ID, 'short_description', wp_strip_all_tags( $event->post_content ) ) ); ?></p></div><span aria-hidden="true">→</span></a></article>
					<?php endforeach; else : foreach ( $context['demo']['events'] as $event ) : $parts = gspcp_format_event_date_parts( $event['date'] ); ?>
						<article class="event-card"><a class="event-card__link" href="<?php echo esc_url( $event['url'] ); ?>"><div class="event-thumb <?php echo esc_attr( $event['class'] ); ?>"><span><?php echo esc_html( $event['icon'] ); ?></span></div><div class="event-date"><b><?php echo esc_html( $parts['day'] ); ?></b><span><?php echo esc_html( $parts['month'] ); ?></span></div><div class="event-info"><h3><?php echo esc_html( $event['title'] ); ?></h3><p><?php echo esc_html( $event['description'] ); ?></p></div><span aria-hidden="true">→</span></a></article>
					<?php endforeach; endif; ?>
				</div><div class="center-action"><a class="btn btn--outline small" href="<?php echo esc_url( $links['events_url'] ); ?>"><?php esc_html_e( 'Все мероприятия', 'gsp-children-portal' ); ?></a></div></section>

				<section class="section stories" id="stories" aria-labelledby="stories-title"><h2 id="stories-title"><?php esc_html_e( 'Истории сотрудников', 'gsp-children-portal' ); ?></h2><div class="story-list">
					<?php if ( ! empty( $context['stories'] ) ) : foreach ( $context['stories'] as $story ) : ?>
						<article class="story-card"><a href="<?php echo esc_url( gspcp_get_meta( $story->ID, 'link', '#' ) ); ?>"><?php gspcp_render_thumbnail_or_placeholder( $story->ID, 'story-photo', '☻' ); ?><div><blockquote><?php echo esc_html( gspcp_get_meta( $story->ID, 'story_text', wp_strip_all_tags( $story->post_content ) ) ); ?></blockquote><p><b><?php echo esc_html( gspcp_get_meta( $story->ID, 'author_name', get_the_title( $story ) ) ); ?></b>, <?php echo esc_html( gspcp_get_meta( $story->ID, 'position', '' ) ); ?></p></div></a></article>
					<?php endforeach; else : foreach ( $context['demo']['stories'] as $story ) : ?>
						<article class="story-card"><a href="<?php echo esc_url( $story['url'] ); ?>"><div class="story-photo <?php echo esc_attr( $story['class'] ); ?>"></div><div><blockquote><?php echo esc_html( $story['text'] ); ?></blockquote><p><b><?php echo esc_html( $story['author'] ); ?></b>, <?php echo esc_html( $story['position'] ); ?><br><span><?php echo esc_html( $story['caption'] ); ?></span></p></div></a></article>
					<?php endforeach; endif; ?>
				</div><div class="center-action"><a class="btn btn--outline small" href="#stories"><?php esc_html_e( 'Все истории', 'gsp-children-portal' ); ?></a></div></section>

				<aside class="help-box" id="faq" aria-label="<?php esc_attr_e( 'Полезные ссылки', 'gsp-children-portal' ); ?>"><a href="#apply"><span>☑</span><b><?php esc_html_e( 'Как подать заявку', 'gsp-children-portal' ); ?></b><small><?php esc_html_e( 'Пошаговая инструкция', 'gsp-children-portal' ); ?></small></a><a href="#faq"><span>?</span><b><?php esc_html_e( 'Вопросы и ответы', 'gsp-children-portal' ); ?></b><small><?php esc_html_e( 'Ответы на частые вопросы', 'gsp-children-portal' ); ?></small></a><a href="#materials"><span>▣</span><b><?php esc_html_e( 'Полезные материалы', 'gsp-children-portal' ); ?></b><small><?php esc_html_e( 'Советы для родителей', 'gsp-children-portal' ); ?></small></a><a href="#contacts"><span>☎</span><b><?php esc_html_e( 'Контакты', 'gsp-children-portal' ); ?></b><small><?php esc_html_e( 'Мы всегда на связи', 'gsp-children-portal' ); ?></small></a><div class="note"><?php esc_html_e( 'Забота о детях — это вклад в будущее!', 'gsp-children-portal' ); ?></div></aside>
			</section>
		</main>

		<footer class="site-footer"><div class="footer-feature"><span>☼</span><?php esc_html_e( 'Мы создаём возможности', 'gsp-children-portal' ); ?></div><div class="footer-feature"><span>♙</span><?php esc_html_e( 'Мы поддерживаем развитие', 'gsp-children-portal' ); ?></div><div class="footer-feature"><span>◉</span><?php esc_html_e( 'Мы вдохновляем на достижения', 'gsp-children-portal' ); ?></div><div class="footer-feature"><span>▥</span><?php esc_html_e( 'Мы строим будущее вместе', 'gsp-children-portal' ); ?></div><div class="footer-skyline" aria-hidden="true"></div></footer>
	</div>
</div>
