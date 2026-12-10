<?php
/**
 * Service tiles and community quick links on the homepage.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$settings = sitio_cero_get_tramites_settings();
?>

<section id="<?php echo esc_attr( $settings['anchor_id'] ); ?>" class="municipal-home__section municipal-home__section--services" aria-labelledby="municipal-home-service-heading">
	<?php if ( SITIO_CERO_TRAMITES_ANCHOR !== $settings['anchor_id'] ) : ?>
		<span id="<?php echo esc_attr( SITIO_CERO_TRAMITES_ANCHOR ); ?>" class="screen-reader-text" aria-hidden="true"></span>
	<?php endif; ?>
	<div class="container">
		<div class="municipal-home__heading">
			<h2 id="municipal-home-service-heading"><?php echo esc_html( $settings['title'] ); ?></h2>
			<div class="municipal-home__service-links">
				<a class="municipal-home__text-link municipal-home__community-shortcut" href="#comunidad"><?php echo esc_html( $settings['community_link_label'] ); ?></a>
				<a class="municipal-home__text-link" href="#servicios-municipales"><?php echo esc_html( $settings['more_link_label'] ); ?> <span aria-hidden="true">↓</span></a>
			</div>
		</div>
		<div class="municipal-home__service-layout">
			<nav class="municipal-home__service-nav" aria-label="<?php echo esc_attr( $settings['service_nav_label'] ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'tramites_hero',
						'menu'           => $settings['tramites_hero'],
						'container'      => false,
						'depth'          => 1,
						'menu_class'     => 'municipal-home__service-tiles',
						'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
						'fallback_cb'    => 'sitio_cero_tramites_hero_menu_fallback',
						'walker'         => new Sitio_Cero_Tramites_Hero_Menu_Walker(),
					)
				);
				?>
			</nav>

			<?php get_template_part( 'template-parts/home/community', null, $settings ); ?>
		</div>
	</div>
</section>
