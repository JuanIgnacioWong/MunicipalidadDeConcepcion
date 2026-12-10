<?php
/**
 * Front page of the Municipalidad de Concepción.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="content" class="municipal-home" tabindex="-1">
	<?php get_template_part( 'template-parts/home/hero-principal' ); ?>

	<?php get_template_part( 'template-parts/home/tramites' ); ?>

	<?php get_template_part( 'template-parts/home/hero-municipal' ); ?>

	<?php get_template_part( 'template-parts/home/news' ); ?>

	<?php get_template_part( 'template-parts/home/notices' ); ?>

	<section id="servicios-municipales" class="municipal-home__section" aria-labelledby="municipal-home-services-heading">
		<div class="container">
			<div class="municipal-home__heading">
				<h2 id="municipal-home-services-heading"><?php esc_html_e( 'Más servicios municipales', 'sitio-cero' ); ?></h2>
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

	<?php
	$channels = sitio_cero_get_agenda_channels_block_data();
	get_template_part( 'template-parts/home/agenda', null, array( 'channels' => $channels ) );
	?>
</main>

<?php
get_footer( null, array( 'channels' => $channels ) );
