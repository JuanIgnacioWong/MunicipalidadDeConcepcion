<?php
/**
 * Shared photographic header used by participation and municipal directions.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
$hero  = $args['hero'];
$index = $args['index'] ?? array();
?>
<header class="municipal-home__hero participation-hero">
	<div class="container municipal-home__hero-inner">
		<div class="municipal-home__intro participation-hero__intro">
			<p class="municipal-home__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
			<h1><?php echo esc_html( $hero['title'] ); ?></h1>
			<?php if ( '' !== trim( $hero['lead'] ?? '' ) ) : ?>
				<p class="participation-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $index ) : ?>
			<nav class="participation-index" aria-labelledby="participation-index-title">
				<h2 id="participation-index-title"><?php esc_html_e( 'En esta página', 'sitio-cero' ); ?></h2>
				<?php
				get_template_part(
					'template-parts/participation/links',
					null,
					array(
						'items' => $index,
						'index' => true,
					)
				);
				?>
			</nav>
		<?php endif; ?>
		<figure class="municipal-home__city">
			<img
				src="https://assets.tvu.cl/2022/04/conce-850x500.jpeg"
				width="850"
				height="500"
				alt="<?php esc_attr_e( 'Vista panorámica del centro de Concepción', 'sitio-cero' ); ?>"
				loading="eager"
				fetchpriority="high"
			>
			<figcaption>
				<a href="https://assets.tvu.cl/2022/04/conce-850x500.jpeg"><?php esc_html_e( 'Fuente: TVU', 'sitio-cero' ); ?></a>
			</figcaption>
		</figure>
	</div>
</header>
