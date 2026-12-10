<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase -- WordPress requires the registered post type in the filename.
/**
 * Public archive of municipal directions.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$presentation = sitio_cero_get_directory_presentation();
get_header();
?>

<main id="content" class="site-main section container">
	<header class="section__header">
		<h1><?php echo esc_html( $presentation['title'] ); ?></h1>
	</header>
	<?php
	get_template_part(
		'template-parts/municipal-directory',
		null,
		array(
			'entries'      => sitio_cero_get_directory_entries( $wp_query->posts ),
			'presentation' => $presentation,
		)
	);
	?>
</main>

<?php get_footer(); ?>
