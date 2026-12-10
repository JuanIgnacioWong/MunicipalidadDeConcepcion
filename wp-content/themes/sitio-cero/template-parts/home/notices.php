<?php
/**
 * Published notices and notice-grid items on the front page.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

// The carousel handles paging while the collection helper retains the editorial order.
$all_pages        = array(
	'nopaging'      => true,
	'paged'         => 1,
	'no_found_rows' => true,
);
$notices          = sitio_cero_collection_query( 'aviso', 'avisos_pagina', 4, $all_pages )->posts;
$links            = sitio_cero_collection_query( 'aviso_grilla', 'grilla_pagina', 8, $all_pages )->posts;
$items            = array_merge( $notices, $links );
$multiple         = count( $items ) > 1;
$first_link_index = count( $notices );
$notices_page     = sitio_cero_collection_page( 'avisos_pagina' );
$links_page       = sitio_cero_collection_page( 'grilla_pagina' );
$initial_index    = $links && $links_page > 1
	? $first_link_index + min( intdiv( count( $links ) - 1, 8 ), $links_page - 1 ) * 8
	: ( $notices ? min( intdiv( count( $notices ) - 1, 4 ), $notices_page - 1 ) * 4 : 0 );
?>

<div class="municipal-home__section--notices">
	<section id="avisos" class="notices-carousel" aria-labelledby="avisos-heading">
		<div class="municipal-home__heading">
			<h2 id="avisos-heading"><?php esc_html_e( 'Avisos municipales', 'sitio-cero' ); ?></h2>
		</div>

		<?php if ( ! $links ) : ?>
			<span id="avisos-grilla" aria-hidden="true"></span>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<div
				<?php if ( $multiple ) : ?>
					data-notices-carousel role="region" aria-roledescription="<?php esc_attr_e( 'carrusel', 'sitio-cero' ); ?>" aria-label="<?php esc_attr_e( 'Avisos publicados', 'sitio-cero' ); ?>"
				<?php endif; ?>
			>
				<div class="notices-carousel__stage">
					<?php if ( $multiple ) : ?>
						<button class="notices-carousel__arrow notices-carousel__arrow--prev" type="button" data-notices-step="-1" aria-controls="avisos-carrusel" aria-label="<?php esc_attr_e( 'Anterior aviso', 'sitio-cero' ); ?>" hidden>
							<span class="material-symbols-rounded" aria-hidden="true">chevron_left</span>
						</button>
						<button class="notices-carousel__arrow notices-carousel__arrow--next" type="button" data-notices-step="1" aria-controls="avisos-carrusel" aria-label="<?php esc_attr_e( 'Siguiente aviso', 'sitio-cero' ); ?>" hidden>
							<span class="material-symbols-rounded" aria-hidden="true">chevron_right</span>
						</button>
					<?php endif; ?>

					<div class="notices-carousel__track" id="avisos-carrusel" data-notices-initial="<?php echo esc_attr( $initial_index ); ?>"
						<?php if ( $multiple ) : ?>
							tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Desplazamiento de avisos', 'sitio-cero' ); ?>"
						<?php endif; ?>
					>
						<?php foreach ( $items as $index => $item ) : ?>
							<?php
							get_template_part(
								'template-parts/home/notice-card',
								null,
								array(
									'notice'         => $item,
									'is_grid_anchor' => $index === $first_link_index,
								)
							);
							?>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( $multiple ) : ?>
					<div class="notices-carousel__pagination" role="group" aria-label="<?php esc_attr_e( 'Posiciones de avisos', 'sitio-cero' ); ?>" hidden></div>
					<p class="screen-reader-text" role="status" data-notices-status></p>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'Aún no hay avisos publicados.', 'sitio-cero' ); ?></p>
		<?php endif; ?>
	</section>
</div>
