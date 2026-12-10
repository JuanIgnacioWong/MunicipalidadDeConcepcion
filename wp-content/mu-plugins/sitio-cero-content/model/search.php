<?php
/**
 * Bounded public search. One paginated query, including the complete result count.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_search_input( $value ) {
	$value      = is_string( $value ) ? sanitize_text_field( $value ) : '';
	$value      = function_exists( 'mb_substr' ) ? mb_substr( $value, 0, 160, 'UTF-8' ) : wp_html_excerpt( $value, 160, '' );
	$normalized = strtolower( remove_accents( $value ) );
	$raw        = preg_split( '/\s+/u', $normalized );
	$tokens     = array();
	$blocked    = array( 'wp-admin', 'wp-content', 'wp-includes', 'wp-json', 'wp-login', 'xmlrpc', 'wordpress', 'wp' );
	foreach ( (array) $raw as $token ) {
		$token = preg_replace( '/[^a-z0-9_-]/i', '', $token );
		if ( is_string( $token ) && '' !== $token && ! in_array( $token, $blocked, true ) && ! in_array( $token, $tokens, true ) ) {
			$tokens[] = $token;
		}
		if ( count( $tokens ) >= 8 ) {
			break;
		}
	}
	return array(
		'display' => trim( $value ),
		'tokens'  => $tokens,
		'query'   => implode( ' ', $tokens ),
	);
}

function sitio_cero_search_post_types() {
	return array_values( array_filter( array( 'post', 'page', 'noticia', 'aviso', 'direccion_municipal', 'evento_municipal', 'municipalidad', 'plan_regulador' ), 'post_type_exists' ) );
}

function sitio_cero_prepare_public_search( $query ) {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}
	$input = sitio_cero_search_input( $query->get( 's' ) );
	$query->set( 'sitio_cero_search', $input );
	$query->set( 's', $input['display'] );
	$query->set( 'post_type', sitio_cero_search_post_types() );
	$query->set( 'post_status', 'publish' );
	$query->set( 'posts_per_page', min( 50, max( 1, (int) get_option( 'posts_per_page', 10 ) ) ) );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'sitio_cero_prepare_public_search' );

function sitio_cero_search_conditions( $tokens ) {
	global $wpdb;
	$conditions = array();
	foreach ( $tokens as $token ) {
		$like         = '%' . $wpdb->esc_like( $token ) . '%';
		$conditions[] = $wpdb->prepare( "({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s)", $like, $like, $like );
	}
	return $conditions;
}

function sitio_cero_public_posts_search( $search, $query ) {
	global $wpdb;
	$input = $query->get( 'sitio_cero_search' );
	if ( ! is_array( $input ) ) {
		return $search;
	}
	$conditions = sitio_cero_search_conditions( $input['tokens'] );
	$search     = $conditions ? ' AND (' . implode( ' OR ', $conditions ) . ')' : ' AND 1=0';
	if ( ! is_user_logged_in() ) {
		$search .= " AND {$wpdb->posts}.post_password = ''";
	}
	return $search;
}
add_filter( 'posts_search', 'sitio_cero_public_posts_search', 10, 2 );

function sitio_cero_public_search_order( $orderby, $query ) {
	global $wpdb;
	$input = $query->get( 'sitio_cero_search' );
	if ( ! is_array( $input ) || ! $input['tokens'] ) {
		return $orderby;
	}
	$conditions = sitio_cero_search_conditions( $input['tokens'] );
	$scores     = array( 'CASE WHEN (' . implode( ' AND ', $conditions ) . ') THEN 220 ELSE 0 END' );
	foreach ( $conditions as $index => $condition ) {
		$weight   = 65 + min( strlen( $input['tokens'][ $index ] ) * 3, 24 );
		$scores[] = 'CASE WHEN ' . $condition . ' THEN ' . (int) $weight . ' ELSE 0 END';
	}
	return '(' . implode( ' + ', $scores ) . ") DESC, {$wpdb->posts}.post_date DESC, {$wpdb->posts}.ID DESC";
}
add_filter( 'posts_orderby', 'sitio_cero_public_search_order', 10, 2 );

function sitio_cero_search_terms_clauses( $clauses, $taxonomies, $args ) {
	global $wpdb;
	if ( empty( $args['sitio_cero_search_tokens'] ) || ! is_array( $args['sitio_cero_search_tokens'] ) ) {
		return $clauses;
	}
	$parts = array();
	foreach ( $args['sitio_cero_search_tokens'] as $token ) {
		$like    = '%' . $wpdb->esc_like( $token ) . '%';
		$parts[] = $wpdb->prepare( '(t.name LIKE %s OR t.slug LIKE %s)', $like, $like );
	}
	$clauses['where'] .= ' AND (' . implode( ' OR ', $parts ) . ')';
	$scores            = array();
	$phrase            = '%' . $wpdb->esc_like( implode( ' ', $args['sitio_cero_search_tokens'] ) ) . '%';
	$scores[]          = $wpdb->prepare( 'CASE WHEN t.name LIKE %s THEN 140 ELSE 0 END', $phrase );
	$scores[]          = $wpdb->prepare( 'CASE WHEN t.slug LIKE %s THEN 130 ELSE 0 END', $phrase );
	foreach ( $args['sitio_cero_search_tokens'] as $token ) {
		$like     = '%' . $wpdb->esc_like( $token ) . '%';
		$scores[] = $wpdb->prepare( 'CASE WHEN t.name LIKE %s THEN 35 WHEN t.slug LIKE %s THEN 30 ELSE 0 END', $like, $like );
	}
	$clauses['orderby'] = 'ORDER BY (' . implode( ' + ', $scores ) . ') DESC, t.name ASC, t.term_id ASC';
	$clauses['order']   = '';

	return $clauses;
}
add_filter( 'terms_clauses', 'sitio_cero_search_terms_clauses', 10, 3 );

/** Bound the existing header autocomplete endpoint without changing REST permissions. */
function sitio_cero_bound_rest_post_search( $args, $request ) {
	if ( isset( $args['s'] ) ) {
		$input     = sitio_cero_search_input( $args['s'] );
		$args['s'] = $input['query'];
		if ( ! $input['tokens'] ) {
			$args['post__in'] = array( 0 );
		}
	}
	return $args;
}
add_filter( 'rest_post_search_query', 'sitio_cero_bound_rest_post_search', 10, 2 );
