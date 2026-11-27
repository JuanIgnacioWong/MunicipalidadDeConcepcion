<?php
/**
 * Public collections are bounded and navigable without changing stored metadata.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_collection_page( $key ) {
	$value = isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? wp_unslash( $_GET[ $key ] ) : '1';
	return ctype_digit( $value ) ? max( 1, min( 1000000, (int) $value ) ) : 1;
}

function sitio_cero_collection_query( $post_type, $key, $per_page = 20, $extra = array() ) {
	$args  = array_merge(
		array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, min( 50, $per_page ) ),
			'paged'               => sitio_cero_collection_page( $key ),
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
				'ID'         => 'DESC',
			),
			'ignore_sticky_posts' => true,
		),
		$extra
	);
	$query = new WP_Query( $args );
	// A stale page link still resolves to the last available page after an editor deletes content.
	if ( ! $query->posts && $args['paged'] > 1 ) {
		// Core does not calculate found_posts on an empty page; obtain it from page one.
		$args['paged'] = 1;
		$query         = new WP_Query( $args );
		if ( $query->max_num_pages > 1 ) {
			$args['paged'] = (int) $query->max_num_pages;
			$query         = new WP_Query( $args );
		}
	}
	return $query;
}

function sitio_cero_concurso_state_where( $where, $query ) {
	global $wpdb;
	$state = $query->get( 'sitio_cero_concurso_state' );
	if ( ! in_array( $state, array( 'activo', 'inactivo' ), true ) ) {
		return $where;
	}
	// Same first-value/default semantics as sitio_cero_get_concurso_publico_estado().
	$value = $wpdb->prepare( "COALESCE((SELECT sc_estado.meta_value FROM {$wpdb->postmeta} sc_estado WHERE sc_estado.post_id = {$wpdb->posts}.ID AND sc_estado.meta_key = %s ORDER BY sc_estado.meta_id ASC LIMIT 1), '')", 'sitio_cero_concurso_estado' );
	return $where . ( $state === 'inactivo' ? " AND BINARY {$value} = 'inactivo'" : " AND BINARY {$value} <> 'inactivo'" );
}
add_filter( 'posts_where', 'sitio_cero_concurso_state_where', 10, 2 );
