<?php
/**
 * Editorial fields for the municipal directory.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the directory panel beside the existing municipal fields.
 */
function sitio_cero_add_directory_metabox() {
	add_meta_box(
		'sitio_cero_directory',
		__( 'Directorio municipal', 'sitio-cero' ),
		'sitio_cero_render_directory_metabox',
		'direccion_municipal'
	);
}
add_action( 'add_meta_boxes_direccion_municipal', 'sitio_cero_add_directory_metabox' );

/**
 * Render the single topic selector and public search metadata.
 *
 * @param WP_Post $post Municipal direction.
 */
function sitio_cero_render_directory_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_directory_meta', 'sitio_cero_directory_nonce' );
	$taxonomy = get_taxonomy( 'direccion_tema' );
	?>
	<p><?php esc_html_e( 'Usa el Extracto de la ficha para editar la descripción breve del directorio.', 'sitio-cero' ); ?></p>
	<?php if ( $taxonomy && current_user_can( $taxonomy->cap->assign_terms ) ) : ?>
		<?php $topics = get_the_terms( $post, $taxonomy->name ); ?>
		<p>
			<label for="sitio_cero_directory_topic"><?php esc_html_e( 'Tema del directorio', 'sitio-cero' ); ?></label><br>
			<?php
			wp_dropdown_categories(
				array(
					'taxonomy'          => $taxonomy->name,
					'name'              => 'sitio_cero_directory_topic',
					'selected'          => is_array( $topics ) ? reset( $topics )->term_id : 0,
					'hide_empty'        => false,
					'orderby'           => 'name',
					'show_option_none'  => __( 'Sin clasificar', 'sitio-cero' ),
					'option_none_value' => 0,
				)
			);
			?>
			<?php if ( current_user_can( $taxonomy->cap->manage_terms ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=direccion_tema&post_type=direccion_municipal' ) ); ?>"><?php esc_html_e( 'Gestionar temas', 'sitio-cero' ); ?></a>
			<?php endif; ?>
		</p>
	<?php endif; ?>
	<p>
		<label for="sitio_cero_directory_name"><?php esc_html_e( 'Nombre breve en el directorio (opcional)', 'sitio-cero' ); ?></label><br>
		<input class="widefat" type="text" id="sitio_cero_directory_name" name="sitio_cero_directory_name" value="<?php echo esc_attr( get_post_meta( $post->ID, 'sitio_cero_directory_name', true ) ); ?>">
	</p>
	<p>
		<label for="sitio_cero_directory_acronyms"><?php esc_html_e( 'Siglas, separadas por comas', 'sitio-cero' ); ?></label><br>
		<input class="widefat" type="text" id="sitio_cero_directory_acronyms" name="sitio_cero_directory_acronyms" value="<?php echo esc_attr( get_post_meta( $post->ID, 'sitio_cero_directory_acronyms', true ) ); ?>">
	</p>
	<p>
		<label for="sitio_cero_directory_keywords"><?php esc_html_e( 'Trámites y otros términos de búsqueda', 'sitio-cero' ); ?></label><br>
		<textarea class="widefat" rows="3" id="sitio_cero_directory_keywords" name="sitio_cero_directory_keywords"><?php echo esc_textarea( get_post_meta( $post->ID, 'sitio_cero_directory_keywords', true ) ); ?></textarea>
	</p>
	<?php
}

/**
 * Save only fields submitted by the dedicated directory panel.
 *
 * @param int $post_id Municipal direction ID.
 */
function sitio_cero_save_directory_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sitio_cero_directory_topic'] ) ) {
		$taxonomy = get_taxonomy( 'direccion_tema' );
		if ( ! $taxonomy || ! current_user_can( $taxonomy->cap->assign_terms ) ) {
			return;
		}
		$topic_id = (int) sanitize_text_field( wp_unslash( $_POST['sitio_cero_directory_topic'] ) );
		if ( $topic_id < 0 || ( $topic_id && ! term_exists( $topic_id, $taxonomy->name ) ) ) {
			sitio_cero_invalid_editor_request();
			return;
		}
		$result = wp_set_object_terms( $post_id, $topic_id ? array( $topic_id ) : array(), $taxonomy->name );
		if ( is_wp_error( $result ) ) {
			sitio_cero_invalid_editor_request();
			return;
		}
	}

	$fields = array(
		'sitio_cero_directory_name',
		'sitio_cero_directory_acronyms',
		'sitio_cero_directory_keywords',
	);
	foreach ( $fields as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
		if ( '' === $value ) {
			sitio_cero_delete_submitted_meta( $post_id, $key );
		} else {
			sitio_cero_update_submitted_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_direccion_municipal', 'sitio_cero_save_directory_meta' );
