<?php
/**
 * Public Participación Ciudadana detail page.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<main id="content" class="municipal-participation" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		sitio_cero_render_breadcrumbs( get_permalink() );
		?>
		<article <?php post_class(); ?>>
			<?php sitio_cero_render_participacion_ciudadana( get_the_ID() ); ?>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
?>
