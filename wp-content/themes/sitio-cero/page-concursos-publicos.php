<?php
/**
 * Render the page concursos publicos template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
/*
Template Name: Concursos Públicos
*/
get_header();
?>

<main id="content" class="site-main pc-single">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
		<article <?php post_class( 'pc-article' ); ?>>
			<div class="pc-page">
				<section class="pc-hero">
					<div class="pc-hero__inner">
						<p class="pc-hero__eyebrow"><?php esc_html_e( 'Municipalidad de Concepción', 'sitio-cero' ); ?></p>
						<h1 class="pc-hero__title"><?php echo esc_html( get_the_title() ); ?></h1>
						<p class="pc-hero__lead">
							<?php
							$hero_lead = get_the_excerpt();
							if ( '' === trim( $hero_lead ) ) {
								$hero_lead = __( 'Repositorio de concursos públicos vigentes y cerrados, con sus documentos oficiales y antecedentes.', 'sitio-cero' );
							}
							echo esc_html( $hero_lead );
							?>
						</p>
					</div>
				</section>

						<?php get_template_part( 'template-parts/concursos-list' ); ?>
			</div>
		</article>
			<?php
	endwhile;
endif;
	?>
</main>

<?php
get_footer();
?>
