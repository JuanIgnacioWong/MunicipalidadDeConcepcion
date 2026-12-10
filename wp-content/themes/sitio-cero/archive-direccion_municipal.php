<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase -- WordPress requires the registered post type in the filename.
/**
 * Public archive of municipal directions.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$presentation    = sitio_cero_get_directory_presentation();
$directory_posts = sitio_cero_get_directory_archive_posts( $wp_query->posts );
$delegations     = sitio_cero_get_directory_delegations();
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
			'entries'      => sitio_cero_get_directory_entries( $directory_posts ),
			'presentation' => $presentation,
		)
	);
	?>
	<?php if ( $delegations ) : ?>
		<section class="section" aria-labelledby="municipal-delegations">
			<header class="section__header">
				<h2 id="municipal-delegations"><?php esc_html_e( 'Delegaciones Municipales', 'sitio-cero' ); ?></h2>
			</header>
			<ul>
				<?php foreach ( $delegations as $delegation ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $delegation ) ); ?>"><?php echo esc_html( get_the_title( $delegation ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
