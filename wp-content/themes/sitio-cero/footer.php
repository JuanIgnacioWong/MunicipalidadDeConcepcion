<?php
/**
 * Render the footer template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
$footer_columns = function_exists( 'sitio_cero_get_footer_columns' )
	? sitio_cero_get_footer_columns( 4 )
	: array();
$channels       = $args['channels'] ?? null;
?>

<footer class="site-footer">
	<div class="container site-footer__grid">
		<div class="site-footer__brand">
			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Municipalidad de Concepción, inicio', 'sitio-cero' ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo-municipal-concepcion-footer-blanco.png' ) ); ?>"
					alt="<?php esc_attr_e( 'Municipalidad de Concepción', 'sitio-cero' ); ?>"
					width="1241" height="532" loading="lazy" decoding="async">
			</a>
		</div>
		<?php foreach ( $footer_columns as $column ) : ?>
			<?php
			if ( ! is_array( $column ) ) {
				continue;
			}

			$column_title    = sanitize_text_field( (string) ( $column['title'] ?? '' ) );
			$slug            = $column['slug'] ?? sanitize_title( $column_title );
			$is_contact      = 'contacto' === $slug || sanitize_title( __( 'Contacto', 'sitio-cero' ) ) === sanitize_title( $column_title );
			$is_transparency = 'transparencia' === $slug;
			if ( $is_contact && null === $channels && function_exists( 'sitio_cero_get_agenda_channels_block_data' ) ) {
				$channels = sitio_cero_get_agenda_channels_block_data();
			}
			$content        = sitio_cero_prepare_footer_column( (string) ( $column['content'] ?? '' ), $is_contact, $channels['channels'] ?? array() );
			$heading_id     = wp_unique_id( 'footer-col-' );
			$links          = new WP_HTML_Tag_Processor( $content );
			$has_navigation = false;
			while ( ! $is_contact && '' !== $column_title && $links->next_tag( 'A' ) ) {
				if ( $links->get_attribute( 'href' ) ) {
					$has_navigation = true;
					break;
				}
			}
			?>
			<section class="footer-col<?php echo $is_contact ? ' footer-col--contact' : ''; ?><?php echo $is_transparency ? ' footer-col--transparency' : ''; ?>"
				<?php if ( $is_contact && '' !== $column_title ) : ?>
					aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"
				<?php endif; ?>
			>
				<?php if ( '' !== $column_title ) : ?>
					<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $column_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $has_navigation ) : ?>
					<nav aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
				<?php endif; ?>
				<div class="footer-col__content">
					<?php echo wp_kses_post( $content ); ?>
				</div>
				<?php if ( $has_navigation ) : ?>
					</nav>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>

	<div class="site-footer__bar">
		<div class="container site-footer__bar-inner">
			<p>
				<?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
				<?php esc_html_e( 'Portal institucional.', 'sitio-cero' ); ?>
			</p>
			<a href="#top"><?php esc_html_e( 'Volver arriba', 'sitio-cero' ); ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
