<?php
/**
 * Municipal campaigns and public notices on the front page.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$banners = sitio_cero_collection_query( 'lamina_hero', 'laminas_pagina', 3 );
$notices = sitio_cero_collection_query( 'aviso', 'avisos_pagina', 4 );
$links   = sitio_cero_collection_query( 'aviso_grilla', 'grilla_pagina', 8 );
?>

<?php if ( $banners->have_posts() ) : ?>
	<section id="laminas" class="municipal-home__section">
		<div class="container">
			<div class="municipal-home__heading">
				<h2><?php esc_html_e( 'Destacados municipales', 'sitio-cero' ); ?></h2>
			</div>
			<div class="municipal-home__banners">
				<?php while ( $banners->have_posts() ) : ?>
					<?php
					$banners->the_post();
					$cta_url = trim( (string) get_post_meta( get_the_ID(), 'sitio_cero_hero_cta_url', true ) );
					if ( '' === $cta_url ) {
						$cta_url = trim( (string) get_post_meta( get_the_ID(), 'hero_cta_url', true ) );
					}
					$cta_url = '#' === $cta_url ? '' : esc_url( $cta_url );
					?>
					<article class="municipal-banner">
						<?php if ( $cta_url ) : ?>
							<a href="<?php echo esc_url( $cta_url ); ?>">
						<?php endif; ?>
						<?php
						the_post_thumbnail(
							'large',
							array(
								'class'   => 'municipal-banner__image',
								'loading' => 'lazy',
								'sizes'   => '(max-width: 550px) 92vw, (max-width: 925px) 46vw, 400px',
							)
						);
						?>
						<h3><?php the_title(); ?></h3>
						<?php if ( $cta_url ) : ?>
							</a>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php sitio_cero_collection_pagination( $banners, 'laminas_pagina', 'laminas', __( 'Más destacados', 'sitio-cero' ) ); ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
<?php endif; ?>

<section id="avisos" class="municipal-home__section municipal-home__section--notices">
	<div class="container">
		<div class="municipal-home__heading">
			<h2><?php esc_html_e( 'Avisos municipales', 'sitio-cero' ); ?></h2>
		</div>

		<?php if ( $notices->have_posts() ) : ?>
			<div class="municipal-home__notices">
				<?php while ( $notices->have_posts() ) : ?>
					<?php
					$notices->the_post();
					$image_url = has_post_thumbnail() ? '' : sitio_cero_get_aviso_image_url( get_the_ID(), 'large' );
					?>
					<article class="municipal-banner">
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'   => 'municipal-banner__image',
										'loading' => 'lazy',
										'sizes'   => '(max-width: 550px) 92vw, (max-width: 925px) 46vw, 305px',
									)
								);
								?>
							<?php elseif ( $image_url ) : ?>
								<img class="municipal-banner__image" src="<?php echo esc_url( $image_url ); ?>" alt="" width="833" height="537" loading="lazy" decoding="async">
							<?php endif; ?>
							<h3><?php the_title(); ?></h3>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php sitio_cero_collection_pagination( $notices, 'avisos_pagina', 'avisos', __( 'Más avisos', 'sitio-cero' ) ); ?>
			<?php wp_reset_postdata(); ?>
		<?php elseif ( ! $links->have_posts() ) : ?>
			<p><?php esc_html_e( 'Aún no hay avisos publicados.', 'sitio-cero' ); ?></p>
		<?php endif; ?>

		<div id="avisos-grilla">
			<?php if ( $links->have_posts() ) : ?>
				<div class="municipal-home__notices">
					<?php while ( $links->have_posts() ) : ?>
						<?php
						$links->the_post();
						$notice_id   = get_the_ID();
						$image_url   = sitio_cero_get_aviso_grilla_image_url( $notice_id, 'large' );
						$hover_image = sitio_cero_get_aviso_grilla_hover_image_url( $notice_id );
						if ( ! $image_url ) {
							$image_url = $hover_image;
						}
						?>
						<article class="municipal-banner">
							<a href="<?php echo esc_url( sitio_cero_get_aviso_grilla_target_url( $notice_id ) ); ?>">
								<?php if ( $image_url ) : ?>
									<div class="municipal-banner__media">
										<img class="municipal-banner__image" src="<?php echo esc_url( $image_url ); ?>" alt="" width="833" height="537" loading="lazy" decoding="async">
										<?php if ( $hover_image && $hover_image !== $image_url ) : ?>
											<img class="municipal-banner__image municipal-banner__image--alternate" src="<?php echo esc_url( $hover_image ); ?>" alt="" width="833" height="537" loading="lazy" decoding="async">
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<h3><?php the_title(); ?></h3>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
				<?php sitio_cero_collection_pagination( $links, 'grilla_pagina', 'avisos-grilla', __( 'Más avisos de la grilla', 'sitio-cero' ) ); ?>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		</div>
	</div>
</section>
