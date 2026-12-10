<?php
/**
 * Directory topics, presentation settings, and public archive query.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalize directory presentation for storage and rendering.
 *
 * @param mixed $input Presentation options.
 * @return array Validated settings.
 */
function sitio_cero_sanitize_directory_presentation( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$settings = array(
		'title'              => sitio_cero_get_direccion_menu_label(),
		'cards_label'        => __( 'Tarjetas', 'sitio-cero' ),
		'index_label'        => __( 'Índice A–Z', 'sitio-cero' ),
		'topics_label'       => __( 'Por tema', 'sitio-cero' ),
		'search_placeholder' => __( 'Nombre, sigla o trámite', 'sitio-cero' ),
	);
	foreach ( $settings as $field => $default ) {
		$value              = is_string( $input[ $field ] ?? null ) ? sanitize_text_field( $input[ $field ] ) : '';
		$settings[ $field ] = '' !== $value ? $value : $default;
	}

	$columns                 = $input['columns'] ?? 3;
	$settings['columns']     = in_array( $columns, array( 3, 4, 5, '3', '4', '5' ), true ) ? (int) $columns : 3;
	$settings['show_index']  = ! in_array( $input['show_index'] ?? true, array( false, 0, '0' ), true );
	$settings['show_topics'] = ! in_array( $input['show_topics'] ?? true, array( false, 0, '0' ), true );

	return $settings;
}

/**
 * Retrieve the presentation options, with defaults for existing sites.
 *
 * @return array Directory presentation.
 */
function sitio_cero_get_directory_presentation() {
	return sitio_cero_sanitize_directory_presentation( get_option( 'sitio_cero_directory_presentation' ) );
}

/**
 * Register the editorial directory taxonomy.
 */
function sitio_cero_register_directory_topics() {
	register_taxonomy(
		'direccion_tema',
		array( 'direccion_municipal', 'page' ),
		array(
			'labels'             => array(
				'name'          => __( 'Temas del directorio', 'sitio-cero' ),
				'singular_name' => __( 'Tema del directorio', 'sitio-cero' ),
				'search_items'  => __( 'Buscar temas', 'sitio-cero' ),
				'all_items'     => __( 'Todos los temas', 'sitio-cero' ),
				'edit_item'     => __( 'Editar tema', 'sitio-cero' ),
				'update_item'   => __( 'Actualizar tema', 'sitio-cero' ),
				'add_new_item'  => __( 'Añadir tema', 'sitio-cero' ),
				'new_item_name' => __( 'Nombre del nuevo tema', 'sitio-cero' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_rest'       => false,
			'show_in_quick_edit' => false,
			'show_admin_column'  => true,
			'meta_box_cb'        => false,
			'rewrite'            => false,
		)
	);
}
add_action( 'init', 'sitio_cero_register_directory_topics' );

/**
 * Keep the directory taxonomy out of the generic Pages table.
 *
 * @param string[] $taxonomies Taxonomy columns for Pages.
 * @return string[] Taxonomy columns.
 */
function sitio_cero_filter_page_taxonomy_columns( $taxonomies ) {
	return array_diff( $taxonomies, array( 'direccion_tema' ) );
}
add_filter( 'manage_taxonomies_for_page_columns', 'sitio_cero_filter_page_taxonomy_columns' );

/**
 * Keep the first submitted topic when a bulk assignment or append uses WordPress APIs.
 *
 * @param int    $post_id  Object ID.
 * @param array  $terms    Requested terms.
 * @param array  $term_taxonomy_ids Resolved term taxonomy IDs in submission order.
 * @param string $taxonomy Taxonomy name.
 * @param bool   $append   Whether existing terms would be retained.
 */
function sitio_cero_keep_single_directory_topic( $post_id, $terms, $term_taxonomy_ids, $taxonomy, $append ) {
	if ( 'direccion_tema' !== $taxonomy || ! $term_taxonomy_ids || ( ! $append && 1 === count( $term_taxonomy_ids ) ) ) {
		return;
	}

	$assigned = wp_get_object_terms( $post_id, $taxonomy );
	if ( is_wp_error( $assigned ) ) {
		return;
	}
	$keep = (int) reset( $term_taxonomy_ids );
	foreach ( $assigned as $term ) {
		if ( $keep !== (int) $term->term_taxonomy_id ) {
			wp_remove_object_terms( $post_id, (int) $term->term_id, $taxonomy );
		}
	}
}
add_action( 'set_object_terms', 'sitio_cero_keep_single_directory_topic', 10, 5 );

/**
 * Fetch the complete public inventory for the archive instead of a paginated subset.
 *
 * @param WP_Query $query WordPress query.
 */
function sitio_cero_prepare_directory_archive( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'direccion_municipal' ) || $query->is_feed() || $query->is_search() || $query->is_embed() ) {
		return;
	}

	$query->set( 'post_status', 'publish' );
	$query->set( 'has_password', false );
	$query->set( 'posts_per_page', -1 );
	$query->set( 'no_found_rows', true );
}
add_action( 'pre_get_posts', 'sitio_cero_prepare_directory_archive' );

/**
 * Check whether a media image can appear on the public directory.
 *
 * @param int $attachment_id WordPress attachment ID.
 * @return bool Whether the image and its parent are public.
 */
function sitio_cero_directory_icon_is_public( $attachment_id ) {
	$attachment = get_post( $attachment_id );
	if ( ! $attachment || 'attachment' !== $attachment->post_type || 'publish' !== get_post_status( $attachment ) || ! wp_attachment_is_image( $attachment ) ) {
		return false;
	}

	$parent = $attachment->post_parent ? get_post( $attachment->post_parent ) : null;
	return ! $parent || ( is_post_publicly_viewable( $parent ) && '' === $parent->post_password );
}

/**
 * Resolve catalogue choices and attachment icons for the public archive.
 *
 * @param WP_Post[] $posts Public municipal directions.
 * @return array Icons indexed by direction ID.
 */
function sitio_cero_get_directory_icons( $posts ) {
	$catalog     = sitio_cero_get_direccion_icon_catalog();
	$symbols     = array();
	$icons       = array();
	$attachments = array();

	foreach ( $catalog as $item ) {
		$symbols[ 'direccion-icono-' . $item['file'] ] = $item['symbol'];
	}

	foreach ( $posts as $post ) {
		$choice = get_post_meta( $post->ID, 'sitio_cero_directory_icon', true );

		list( $source, $value ) = array_pad( explode( ':', is_string( $choice ) ? $choice : '', 2 ), 2, '' );
		if ( 'lineal' === $source && isset( $catalog[ $value ] ) ) {
			$icons[ $post->ID ] = array( 'symbol' => $catalog[ $value ]['symbol'] );
		} elseif ( 'color' === $source && isset( $catalog[ $value ] ) ) {
			$icons[ $post->ID ] = array( 'url' => get_theme_file_uri( '/assets/images/direcciones-icons/' . $catalog[ $value ]['file'] ) );
		} elseif ( '' === $source || 'media' === $source ) {
			$id = 'media' === $source ? absint( $value ) : get_post_thumbnail_id( $post );
			if ( $id ) {
				$attachments[ $post->ID ] = array(
					'id'        => $id,
					'automatic' => '' === $source,
				);
			}
		}
	}

	if ( $attachments ) {
		_prime_post_caches( array_unique( array_column( $attachments, 'id' ) ), false, true );
	}
	foreach ( $attachments as $post_id => $attachment ) {
		$id       = $attachment['id'];
		$filename = wp_basename( (string) get_post_meta( $id, '_wp_attached_file', true ) );
		if ( $attachment['automatic'] && isset( $symbols[ $filename ] ) ) {
			$icons[ $post_id ] = array( 'symbol' => $symbols[ $filename ] );
		} elseif ( sitio_cero_directory_icon_is_public( $id ) ) {
			$url = wp_get_attachment_image_url( $id, 'thumbnail' );
			if ( $url ) {
				$icons[ $post_id ] = array( 'url' => $url );
			}
		}
	}

	return $icons;
}

/**
 * Resolve display values from the archive's already-loaded posts and metadata.
 *
 * @param WP_Post[] $posts Public municipal directions.
 * @return array[]
 */
function sitio_cero_get_directory_entries( $posts ) {
	$entries = array();
	$icons   = sitio_cero_get_directory_icons( $posts );
	foreach ( $posts as $post ) {
		$title   = html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' );
		$name    = get_post_meta( $post->ID, 'sitio_cero_directory_name', true );
		$topics  = get_the_terms( $post, 'direccion_tema' );
		$excerpt = get_the_excerpt( $post );
		if ( '' === trim( $title ) ) {
			$title = __( 'Dirección sin título', 'sitio-cero' );
		}

		$entries[] = array(
			'id'          => $post->ID,
			'name'        => '' !== $name ? $name : $title,
			'title'       => $title,
			'description' => html_entity_decode( wp_trim_words( $excerpt, 28 ), ENT_QUOTES, 'UTF-8' ),
			'url'         => get_permalink( $post ),
			'topic'       => is_array( $topics ) ? reset( $topics ) : null,
			'acronyms'    => get_post_meta( $post->ID, 'sitio_cero_directory_acronyms', true ),
			'keywords'    => get_post_meta( $post->ID, 'sitio_cero_directory_keywords', true ),
			'icon'        => $icons[ $post->ID ] ?? array(),
		);
	}

	// Compare Spanish names alphabetically while keeping Ñ after N.
	$sort_key = static function ( $name ) {
		return remove_accents( str_replace( array( 'ñ', 'Ñ' ), 'n~', $name ) );
	};
	usort(
		$entries,
		static function ( $left, $right ) use ( $sort_key ) {
			return strnatcasecmp( $sort_key( $left['name'] ), $sort_key( $right['name'] ) );
		}
	);

	return $entries;
}
