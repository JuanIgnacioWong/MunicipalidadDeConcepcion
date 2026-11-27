<?php
/**
 * Render the archive concurso publico template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<main id="content" class="site-main pc-single">
	<article <?php post_class( 'pc-article' ); ?>>
		<div class="pc-page">
			<section class="pc-hero">
				<div class="pc-hero__inner">
					<p class="pc-hero__eyebrow"><?php esc_html_e( 'Municipalidad de Concepción', 'sitio-cero' ); ?></p>
					<h1 class="pc-hero__title"><?php esc_html_e( 'Concursos Públicos', 'sitio-cero' ); ?></h1>
					<p class="pc-hero__lead">
						<?php esc_html_e( 'Repositorio de concursos públicos vigentes y cerrados, con sus documentos oficiales y antecedentes.', 'sitio-cero' ); ?>
					</p>
				</div>
			</section>

			<?php get_template_part( 'template-parts/concursos-list' ); ?>
		</div>
	</article>
</main>

<?php
get_footer();
?>
