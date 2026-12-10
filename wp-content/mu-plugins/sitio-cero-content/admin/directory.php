<?php
/**
 * Editorial fields and presentation settings for the municipal directory.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the directory panel beside the existing municipal fields.
 *
 * @param WP_Post $post Current post.
 */
function sitio_cero_add_directory_metabox( $post ) {
	if ( 'direccion_municipal' !== $post->post_type && ! sitio_cero_is_legacy_directory_page( $post ) ) {
		return;
	}

	add_meta_box(
		'sitio_cero_directory',
		__( 'Directorio municipal', 'sitio-cero' ),
		'sitio_cero_render_directory_metabox',
		$post->post_type
	);
}
add_action( 'add_meta_boxes_direccion_municipal', 'sitio_cero_add_directory_metabox' );
add_action( 'add_meta_boxes_page', 'sitio_cero_add_directory_metabox' );

/**
 * Render the single topic selector and public search metadata.
 *
 * @param WP_Post $post Municipal direction.
 */
function sitio_cero_render_directory_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_directory_meta', 'sitio_cero_directory_nonce' );
	$taxonomy = get_taxonomy( 'direccion_tema' );
	?>
	<p><?php esc_html_e( 'El extracto de la ficha también aporta palabras a la búsqueda del directorio.', 'sitio-cero' ); ?></p>
	<?php if ( $taxonomy && current_user_can( $taxonomy->cap->assign_terms ) ) : ?>
		<?php
		$assigned = get_the_terms( $post, $taxonomy->name );
		$selected = is_array( $assigned ) ? (int) reset( $assigned )->term_id : 0;
		$topics   = get_terms(
			array(
				'taxonomy'   => $taxonomy->name,
				'hide_empty' => false,
				'orderby'    => 'name',
			)
		);
		?>
		<fieldset class="sitio-cero-directory-topics">
			<legend><strong><?php esc_html_e( 'Tema del directorio', 'sitio-cero' ); ?></strong></legend>
			<?php if ( is_array( $topics ) && $topics ) : ?>
				<label><input type="radio" name="sitio_cero_directory_topic" value="0" <?php checked( 0, $selected ); ?>> <?php esc_html_e( 'Sin clasificar', 'sitio-cero' ); ?></label>
				<?php foreach ( $topics as $topic ) : ?>
					<label><input type="radio" name="sitio_cero_directory_topic" value="<?php echo esc_attr( $topic->term_id ); ?>" <?php checked( (int) $topic->term_id, $selected ); ?>> <?php echo esc_html( $topic->name ); ?></label>
				<?php endforeach; ?>
			<?php elseif ( is_wp_error( $topics ) ) : ?>
				<p class="description"><?php esc_html_e( 'No se pudieron cargar los temas. Vuelve a abrir la ficha para intentarlo de nuevo.', 'sitio-cero' ); ?></p>
			<?php else : ?>
				<p class="description"><?php esc_html_e( 'Crea un tema para poder asignarlo a la ficha.', 'sitio-cero' ); ?></p>
			<?php endif; ?>
			<?php if ( current_user_can( $taxonomy->cap->manage_terms ) ) : ?>
				<p><a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=direccion_tema&post_type=direccion_municipal' ) ); ?>"><?php esc_html_e( 'Gestionar temas', 'sitio-cero' ); ?></a></p>
			<?php endif; ?>
		</fieldset>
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
	sitio_cero_render_directory_icon_control( $post->ID );
}

/**
 * Render catalogue choices and the standard WordPress media picker.
 *
 * @param int $post_id Municipal direction ID.
 */
function sitio_cero_render_directory_icon_control( $post_id ) {
	$choice     = get_post_meta( $post_id, 'sitio_cero_directory_icon', true );
	$choice     = is_string( $choice ) ? $choice : '';
	$attachment = str_starts_with( $choice, 'media:' ) ? absint( substr( $choice, 6 ) ) : 0;
	$selection  = $attachment ? 'media' : ( '' === $choice ? 'auto' : $choice );
	$can_upload = current_user_can( 'upload_files' );
	$catalog    = sitio_cero_get_direccion_icon_catalog();
	$groups     = array(
		'lineal' => __( 'Iconos lineales azules', 'sitio-cero' ),
		'color'  => __( 'Iconos originales del sitio', 'sitio-cero' ),
	);
	?>
	<p>
		<label for="sitio_cero_directory_icon"><?php esc_html_e( 'Icono del directorio', 'sitio-cero' ); ?></label><br>
		<select id="sitio_cero_directory_icon" name="sitio_cero_directory_icon">
			<option value="auto" <?php selected( $selection, 'auto' ); ?>><?php esc_html_e( 'Automático', 'sitio-cero' ); ?></option>
			<option value="none" <?php selected( $selection, 'none' ); ?>><?php esc_html_e( 'Sin icono', 'sitio-cero' ); ?></option>
			<?php foreach ( $groups as $source => $label ) : ?>
				<optgroup label="<?php echo esc_attr( $label ); ?>">
					<?php foreach ( $catalog as $key => $item ) : ?>
						<?php $value = $source . ':' . $key; ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $selection, $value ); ?>><?php echo esc_html( $item['title'] ); ?></option>
					<?php endforeach; ?>
				</optgroup>
			<?php endforeach; ?>
			<?php if ( $can_upload || $attachment ) : ?>
				<option value="media" <?php selected( $selection, 'media' ); ?> <?php disabled( ! $can_upload ); ?>><?php esc_html_e( 'Biblioteca de medios', 'sitio-cero' ); ?></option>
			<?php endif; ?>
		</select>
	</p>
	<?php if ( $can_upload ) : ?>
		<p class="description" id="sitio-cero-directory-icon-help"><?php esc_html_e( 'Para usar un icono propio, selecciona Biblioteca de medios y elige o sube una imagen.', 'sitio-cero' ); ?></p>
		<div data-hero-media-editor="<?php esc_attr_e( 'Elige el icono del directorio', 'sitio-cero' ); ?>">
			<?php sitio_cero_hero_image_control( $attachment, 'sitio_cero_directory_icon_attachment', 'sitio-cero-directory-icon-help' ); ?>
		</div>
	<?php endif; ?>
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

	$icon = null;
	if ( isset( $_POST['sitio_cero_directory_icon'] ) ) {
		$icon = sanitize_text_field( wp_unslash( $_POST['sitio_cero_directory_icon'] ) );
		if ( 'media' === $icon ) {
			$image_id        = isset( $_POST['sitio_cero_directory_icon_attachment'] ) ? (int) sanitize_text_field( wp_unslash( $_POST['sitio_cero_directory_icon_attachment'] ) ) : 0;
			$belongs_to_post = $image_id > 0 && wp_get_post_parent_id( $image_id ) === (int) $post_id;
			if ( $image_id <= 0 || ! sitio_cero_attachment_can_be_associated( $image_id, 'image' ) || ( ! $belongs_to_post && ! sitio_cero_directory_icon_is_public( $image_id ) ) ) {
				sitio_cero_invalid_editor_request();
				return;
			}
			$icon = 'media:' . $image_id;
		} elseif ( ! in_array( $icon, array( 'auto', 'none' ), true ) ) {
			list( $source, $key ) = array_pad( explode( ':', $icon, 2 ), 2, '' );
			if ( ! in_array( $source, array( 'lineal', 'color' ), true ) || ! isset( sitio_cero_get_direccion_icon_catalog()[ $key ] ) ) {
				sitio_cero_invalid_editor_request();
				return;
			}
		}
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
	if ( 'auto' === $icon ) {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_directory_icon' );
	} elseif ( null !== $icon ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_directory_icon', $icon );
	}
}
add_action( 'save_post_direccion_municipal', 'sitio_cero_save_directory_meta' );
add_action( 'save_post_page', 'sitio_cero_save_directory_meta' );

/**
 * Allow the editorial team to save directory presentation through WordPress.
 *
 * @return string Capability required for shared presentation settings.
 */
function sitio_cero_directory_presentation_capability() {
	return 'edit_others_posts';
}
add_filter( 'option_page_capability_sitio_cero_directory_presentation', 'sitio_cero_directory_presentation_capability' );

/**
 * Add Presentation to the Directions menu.
 */
function sitio_cero_add_directory_presentation_page() {
	add_submenu_page(
		'edit.php?post_type=direccion_municipal',
		__( 'Presentación del directorio', 'sitio-cero' ),
		__( 'Presentación', 'sitio-cero' ),
		sitio_cero_directory_presentation_capability(),
		'sitio-cero-directory-presentation',
		'sitio_cero_render_directory_presentation_page'
	);
}
add_action( 'admin_menu', 'sitio_cero_add_directory_presentation_page' );

/**
 * Register the option and its sanitizer for the Settings API.
 */
function sitio_cero_register_directory_presentation() {
	register_setting(
		'sitio_cero_directory_presentation',
		'sitio_cero_directory_presentation',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sitio_cero_sanitize_directory_presentation',
		)
	);
}
add_action( 'admin_init', 'sitio_cero_register_directory_presentation' );

/**
 * Render the shared presentation controls.
 */
function sitio_cero_render_directory_presentation_page() {
	if ( ! current_user_can( sitio_cero_directory_presentation_capability() ) ) {
		return;
	}

	$settings = sitio_cero_get_directory_presentation();
	$fields   = array(
		'title'              => __( 'Título principal (H1)', 'sitio-cero' ),
		'cards_label'        => __( 'Nombre de la vista Tarjetas', 'sitio-cero' ),
		'index_label'        => __( 'Nombre de la vista Índice A–Z', 'sitio-cero' ),
		'topics_label'       => __( 'Nombre de la vista Por tema', 'sitio-cero' ),
		'search_placeholder' => __( 'Texto dentro del buscador', 'sitio-cero' ),
	);
	?>
	<div class="wrap">
		<h1 id="directory-presentation"><?php esc_html_e( 'Presentación del directorio', 'sitio-cero' ); ?></h1>
		<p><a href="<?php echo esc_url( get_post_type_archive_link( 'direccion_municipal' ) ); ?>"><?php esc_html_e( 'Ver directorio municipal', 'sitio-cero' ); ?></a></p>
		<?php settings_errors(); ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" aria-labelledby="directory-presentation">
			<?php settings_fields( 'sitio_cero_directory_presentation' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $field => $label ) : ?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( 'directory-' . $field ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td><input class="regular-text" type="text" required
							id="<?php echo esc_attr( 'directory-' . $field ); ?>"
							name="<?php echo esc_attr( 'sitio_cero_directory_presentation[' . $field . ']' ); ?>"
							value="<?php echo esc_attr( $settings[ $field ] ); ?>"></td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row" id="directory-visible-views"><?php esc_html_e( 'Vistas disponibles', 'sitio-cero' ); ?></th>
					<td>
						<fieldset aria-labelledby="directory-visible-views">
							<input type="hidden" name="sitio_cero_directory_presentation[show_index]" value="0">
							<label><input type="checkbox" name="sitio_cero_directory_presentation[show_index]" value="1" <?php checked( $settings['show_index'] ); ?>> <?php esc_html_e( 'Mostrar Índice A–Z', 'sitio-cero' ); ?></label><br>
							<input type="hidden" name="sitio_cero_directory_presentation[show_topics]" value="0">
							<label><input type="checkbox" name="sitio_cero_directory_presentation[show_topics]" value="1" <?php checked( $settings['show_topics'] ); ?>> <?php esc_html_e( 'Mostrar Por tema', 'sitio-cero' ); ?></label>
						</fieldset>
						<p class="description"><?php esc_html_e( 'Tarjetas es siempre la vista inicial. Si ocultas las otras dos vistas, el selector desaparece.', 'sitio-cero' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="directory-columns"><?php esc_html_e( 'Columnas de tarjetas', 'sitio-cero' ); ?></label></th>
					<td>
						<select id="directory-columns" name="sitio_cero_directory_presentation[columns]" aria-describedby="directory-columns-description">
							<?php foreach ( array( 3, 4, 5 ) as $columns ) : ?>
								<option value="<?php echo esc_attr( $columns ); ?>" <?php selected( $settings['columns'], $columns ); ?>><?php echo esc_html( $columns ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description" id="directory-columns-description"><?php esc_html_e( 'Se aplica al listado completo en pantallas anchas. Durante la búsqueda, la grilla se adapta al espacio.', 'sitio-cero' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
