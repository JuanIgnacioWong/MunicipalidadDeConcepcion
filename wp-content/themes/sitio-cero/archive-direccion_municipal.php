<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase -- WordPress requires the registered post type in the filename.
/**
 * Public archive of municipal directions.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

get_header();
?>

<main id="content" class="site-main section container">
	<header class="section__header">
		<h1><?php echo esc_html( post_type_archive_title( '', false ) ); ?></h1>
	</header>
	<?php
	get_template_part(
		'template-parts/municipal-directory',
		null,
		array( 'entries' => sitio_cero_get_directory_entries( $wp_query->posts ) )
	);
	?>
</main>

<?php get_footer(); ?>
