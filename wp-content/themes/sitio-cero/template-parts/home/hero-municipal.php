<?php
/**
 * Split Hero Grid displayed between services and news.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'sitio_cero_get_hero_municipal' ) ) {
	return;
}

$hero = sitio_cero_get_hero_municipal();
if ( ! $hero['enabled'] ) {
	return;
}
$slide_count = count( $hero['slides'] );
?>

<section id="hero-municipal" aria-labelledby="hero-municipal-title">
	<div class="municipal-home__heading">
		<h2 id="hero-municipal-title"><?php echo esc_html( $hero['title'] ); ?></h2>
	</div>

	<div class="hero-municipal__grid">
		<div class="hero-municipal__carousel"
			<?php if ( $slide_count > 1 ) : ?>
				role="region" aria-roledescription="<?php esc_attr_e( 'carrusel', 'sitio-cero' ); ?>" aria-label="<?php esc_attr_e( 'Contenidos municipales destacados', 'sitio-cero' ); ?>"
			<?php endif; ?>
		>
			<?php if ( $slide_count > 1 ) : ?>
				<div class="hero-municipal__controls" role="group" aria-label="<?php esc_attr_e( 'Controles del carrusel', 'sitio-cero' ); ?>" hidden>
					<button class="hero-municipal__direction" type="button" data-step="-1" aria-controls="hero-municipal-track" aria-label="<?php esc_attr_e( 'Diapositiva anterior', 'sitio-cero' ); ?>">
						<span class="material-symbols-rounded" aria-hidden="true">chevron_left</span>
					</button>
					<?php for ( $index = 0; $index < $slide_count; ++$index ) : ?>
						<?php
						/* translators: %d: Slide number. */
						$label = sprintf( __( 'Ir a la diapositiva %d', 'sitio-cero' ), $index + 1 );
						?>
						<button class="hero-municipal__dot" type="button" data-slide-index="<?php echo esc_attr( $index ); ?>" aria-controls="hero-municipal-track" aria-label="<?php echo esc_attr( $label ); ?>"<?php echo 0 === $index ? ' aria-current="true"' : ''; ?>></button>
					<?php endfor; ?>
					<button class="hero-municipal__direction" type="button" data-step="1" aria-controls="hero-municipal-track" aria-label="<?php esc_attr_e( 'Siguiente diapositiva', 'sitio-cero' ); ?>">
						<span class="material-symbols-rounded" aria-hidden="true">chevron_right</span>
					</button>
				</div>
				<p class="screen-reader-text" role="status" data-hero-status></p>
			<?php endif; ?>

			<div id="hero-municipal-track" class="hero-municipal__track"
				<?php if ( $slide_count > 1 ) : ?>
					tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Diapositivas', 'sitio-cero' ); ?>"
				<?php endif; ?>
			>
				<?php foreach ( $hero['slides'] as $index => $slide ) : ?>
					<?php
					/* translators: 1: Slide number, 2: Total slides. */
					$position = $slide_count > 1 ? sprintf( __( 'Diapositiva %1$d de %2$d', 'sitio-cero' ), $index + 1, $slide_count ) : '';
					get_template_part(
						'template-parts/home/hero-municipal-item',
						null,
						array(
							'item'     => $slide,
							'variant'  => 'slide',
							'position' => $position,
						)
					);
					?>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="hero-municipal__side">
			<?php
			get_template_part(
				'template-parts/home/hero-municipal-item',
				null,
				array(
					'item'    => $hero['cards']['wide'],
					'variant' => 'wide',
				)
			);
			?>
			<div class="hero-municipal__secondary">
				<?php
				get_template_part(
					'template-parts/home/hero-municipal-item',
					null,
					array(
						'item'    => $hero['cards']['left'],
						'variant' => 'left',
					)
				);
				?>
				<?php
				get_template_part(
					'template-parts/home/hero-municipal-item',
					null,
					array(
						'item'    => $hero['cards']['right'],
						'variant' => 'right',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>
