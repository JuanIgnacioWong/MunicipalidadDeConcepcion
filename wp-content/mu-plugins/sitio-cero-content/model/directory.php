<?php
/**
 * Directory topics and public archive query.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the editorial directory taxonomy.
 */
function sitio_cero_register_directory_topics() {
	register_taxonomy(
		'direccion_tema',
		'direccion_municipal',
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
 * Resolve display values from the archive's already-loaded posts and metadata.
 *
 * @param WP_Post[] $posts Public municipal directions.
 * @return array[]
 */
function sitio_cero_get_directory_entries( $posts ) {
	$entries = array();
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
