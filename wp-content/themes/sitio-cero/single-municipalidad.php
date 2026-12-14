<?php
/**
 * Render the single municipalidad template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
$municipal_page_slug  = get_post_field( 'post_name', get_queried_object_id() );
$municipal_page_class = '';
if ( 'alcalde' === $municipal_page_slug ) {
	$municipal_page_class = ' municipalidad-page--alcalde';
} elseif ( 'concejo-municipal' === $municipal_page_slug ) {
	$municipal_page_class = ' municipalidad-page--concejo';
}
get_header();
?>

<main id="content" class="site-main municipalidad-page<?php echo esc_attr( $municipal_page_class ); ?>">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<?php
			$municipalidad_pages = get_posts(
				array(
					'post_type'      => 'municipalidad',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
					'order'          => 'ASC',
					'no_found_rows'  => true,
				)
			);

				$current_slug          = (string) get_post_field( 'post_name', get_the_ID() );
				$is_alcalde_page       = 'alcalde' === $current_slug;
				$is_concejo_page       = 'concejo-municipal' === $current_slug;
				$bio_enabled_value     = (string) get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_bio_enabled', true );
				$bio_enabled           = '1' === $bio_enabled_value || ( $is_alcalde_page && '' === $bio_enabled_value );
				$concejo_enabled_value = (string) get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_concejo_enabled', true );
				$concejo_enabled       = '1' === $concejo_enabled_value || ( $is_concejo_page && '' === $concejo_enabled_value );
				$concejo_members       = get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_concejo_members', true );
				$bio_title             = get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_bio_title', true );
				$bio_text              = get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_bio_text', true );
				$signer_name           = get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_signer_name', true );
				$signer_role           = get_post_meta( get_the_ID(), 'sitio_cero_municipalidad_signer_role', true );

			if ( ! is_array( $concejo_members ) || empty( $concejo_members ) ) {
				$concejo_members = function_exists( 'sitio_cero_get_default_concejo_members' )
				? sitio_cero_get_default_concejo_members()
				: array();
			}
				$concejo_members = array_slice( array_values( $concejo_members ), 0, 10 );
			while ( count( $concejo_members ) < 10 ) {
				$concejo_members[] = array(
					'name'      => '',
					'email'     => '',
					'image_url' => '',
				);
			}

			if ( ! is_string( $bio_title ) ) {
				$bio_title = '';
			}
			if ( ! is_string( $bio_text ) ) {
				$bio_text = '';
			}
			if ( ! is_string( $signer_name ) ) {
				$signer_name = '';
			}
			if ( ! is_string( $signer_role ) ) {
				$signer_role = '';
			}

			$bio_content_html = '';
			if ( '' !== trim( $bio_text ) ) {
				$bio_content_html = wpautop( wp_kses_post( $bio_text ) );
			} elseif ( $is_alcalde_page ) {
				$raw_content = get_post_field( 'post_content', get_the_ID() );
				if ( is_string( $raw_content ) && '' !== trim( $raw_content ) ) {
					$bio_content_html = apply_filters( 'the_content', $raw_content );
				}
			}

			$show_alcalde_bio  = $is_alcalde_page && $bio_enabled;
			$show_concejo_grid = $is_concejo_page && $concejo_enabled;
			?>

			<?php
			get_template_part(
				'template-parts/municipalidad/header',
				null,
				array(
					'institutional' => $is_alcalde_page || $is_concejo_page,
					'long_title'    => $is_concejo_page,
					'title'         => get_the_title(),
				)
			);
			?>

		<section class="municipalidad-page__content-wrap">
			<div class="municipalidad-page__content-inner">
				<?php if ( count( $municipalidad_pages ) > 1 ) : ?>
					<nav class="municipalidad-page__nav" aria-label="<?php esc_attr_e( 'Secciones Municipalidad', 'sitio-cero' ); ?>">
						<ul class="municipalidad-page__nav-list">
							<?php foreach ( $municipalidad_pages as $municipalidad_page ) : ?>
								<?php
								if ( ! $municipalidad_page instanceof WP_Post ) {
									continue;
								}

								$is_current_page = (int) $municipalidad_page->ID === (int) get_the_ID();
								$link_classes    = 'municipalidad-page__nav-link';
								if ( $is_current_page ) {
									$link_classes .= ' is-active';
								}
								?>
								<li>
									<a
										class="<?php echo esc_attr( $link_classes ); ?>"
										href="<?php echo esc_url( get_permalink( $municipalidad_page->ID ) ); ?>"
										<?php echo $is_current_page ? 'aria-current="page"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
										<?php echo esc_html( get_the_title( $municipalidad_page->ID ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>

				<article <?php post_class( 'municipalidad-page__article' ); ?>>
					<?php if ( $show_alcalde_bio ) : ?>
						<?php
						get_template_part(
							'template-parts/municipalidad/mayor-profile',
							null,
							array(
								'name'    => $signer_name,
								'role'    => $signer_role,
								'title'   => $bio_title,
								'content' => $bio_content_html,
							)
						);
						?>
					<?php elseif ( $show_concejo_grid ) : ?>
						<?php get_template_part( 'template-parts/municipalidad/council-directory', null, array( 'members' => $concejo_members ) ); ?>
					<?php else : ?>
						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="municipalidad-page__media">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'   => 'municipalidad-page__image',
										'loading' => 'eager',
									)
								);
								?>
							</figure>
						<?php endif; ?>

						<div class="municipalidad-page__content content-body">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>
				</article>
			</div>
		</section>
			<?php
			endwhile;
endif;
	?>
</main>

<?php
get_footer();
