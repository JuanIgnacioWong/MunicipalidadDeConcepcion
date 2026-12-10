<?php
/**
 * Shared media picker for the home hero editors.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/** Load the media picker for the homepage settings screens. */
function sitio_cero_enqueue_hero_media() {
	wp_enqueue_media();
	$asset = '/assets/js/admin-hero-media.js';
	wp_enqueue_script(
		'sitio-cero-admin-hero-media',
		SITIO_CERO_CONTENT_URL . $asset,
		array( 'media-editor', 'wp-i18n' ),
		(string) filemtime( SITIO_CERO_CONTENT_PATH . $asset ),
		true
	);
}

/**
 * Render a hidden attachment ID, image preview and picker controls.
 *
 * @param int    $image_id       Selected attachment ID, or zero.
 * @param string $name           Form field name.
 * @param string $description_id Optional ID of the picker help text.
 */
function sitio_cero_hero_image_control( $image_id, $name, $description_id = '' ) {
	$preview = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : false;
	?>
	<div data-hero-media>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $image_id ); ?>" data-hero-image-id>
		<p data-hero-image-preview<?php echo $preview ? '' : ' hidden'; ?>>
			<img width="180" alt=""
				<?php if ( $preview ) : ?>
					src="<?php echo esc_url( $preview ); ?>"
				<?php endif; ?>
			>
		</p>
		<button type="button" class="button hide-if-no-js" data-hero-image-select
			<?php if ( $description_id ) : ?>
				aria-describedby="<?php echo esc_attr( $description_id ); ?>"
			<?php endif; ?>
		><?php esc_html_e( 'Elegir imagen', 'sitio-cero' ); ?></button>
		<button type="button" class="button-link hide-if-no-js" data-hero-image-remove<?php echo $preview ? '' : ' hidden'; ?>><?php esc_html_e( 'Quitar imagen', 'sitio-cero' ); ?></button>
	</div>
	<?php
}
