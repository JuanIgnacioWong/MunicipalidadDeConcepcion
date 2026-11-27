<?php
/**
 * Front page of the Municipalidad de Concepción.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

get_header();

$image_base = get_theme_file_uri( '/assets/images/' );
?>

<main id="content" class="municipal-home" tabindex="-1">
	<section class="municipal-home__hero">
		<div class="container municipal-home__hero-inner">
			<div class="municipal-home__intro">
				<p class="municipal-home__eyebrow"><?php esc_html_e( 'Municipalidad de Concepción', 'sitio-cero' ); ?></p>
				<h1><?php esc_html_e( '¿Qué necesitas hacer?', 'sitio-cero' ); ?></h1>
				<?php get_template_part( 'template-parts/site-search', null, array( 'placement' => 'inline' ) ); ?>
			</div>

			<figure class="municipal-home__city">
				<img
					src="<?php echo esc_url( $image_base . 'concepcion-panorama.webp' ); ?>"
					srcset="<?php echo esc_url( $image_base . 'concepcion-panorama-760.webp' ); ?> 760w, <?php echo esc_url( $image_base . 'concepcion-panorama.webp' ); ?> 1332w"
					sizes="(max-width: 760px) 100vw, (max-width: 1360px) 58vw, 790px"
					width="1332"
					height="453"
					alt="<?php esc_attr_e( 'Vista del centro de Concepción desde el surponiente', 'sitio-cero' ); ?>"
					fetchpriority="high"
				>
				<figcaption>
					<a href="https://commons.wikimedia.org/wiki/File:Centro_de_Concepci%C3%B3n_surponiente.png"><?php esc_html_e( 'Foto de WikiAlexCcp · CC0', 'sitio-cero' ); ?></a>
				</figcaption>
			</figure>
		</div>
	</section>

	<section id="tramites" class="municipal-home__section municipal-home__section--services" aria-labelledby="municipal-home-service-heading">
		<div class="container">
			<div class="municipal-home__heading">
				<h2 id="municipal-home-service-heading"><?php esc_html_e( 'Trámites y servicios', 'sitio-cero' ); ?></h2>
				<div class="municipal-home__service-links">
					<a class="municipal-home__text-link municipal-home__community-shortcut" href="#comunidad"><?php esc_html_e( 'Accesos de la comunidad', 'sitio-cero' ); ?></a>
					<a class="municipal-home__text-link" href="#servicios-municipales"><?php esc_html_e( 'Más servicios', 'sitio-cero' ); ?> <span aria-hidden="true">↓</span></a>
				</div>
			</div>
			<div class="municipal-home__service-layout">
				<nav class="municipal-home__service-nav" aria-label="<?php esc_attr_e( 'Trámites destacados', 'sitio-cero' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'tramites_hero',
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

				<?php get_template_part( 'template-parts/home/community' ); ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home/news' ); ?>

	<?php get_template_part( 'template-parts/home/notices' ); ?>

	<section id="servicios-municipales" class="municipal-home__section municipal-home__section--tinted">
		<div class="container">
			<div class="municipal-home__heading">
				<h2><?php esc_html_e( 'Más servicios municipales', 'sitio-cero' ); ?></h2>
			</div>
			<nav class="municipal-home__services" aria-label="<?php esc_attr_e( 'Otros servicios y recursos', 'sitio-cero' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'tramites_grid',
						'container'      => false,
						'depth'          => 1,
						'items_wrap'     => '%3$s',
						'fallback_cb'    => 'sitio_cero_tramites_grid_menu_fallback',
						'walker'         => new Sitio_Cero_Tramites_Grid_Menu_Walker(),
					)
				);
				?>
			</nav>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home/agenda' ); ?>
</main>

<?php
get_footer();
