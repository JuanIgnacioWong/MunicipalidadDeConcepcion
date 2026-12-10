<?php
/**
 * Published municipal pages that retain their historical URLs.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the existing root-page slugs in the public municipal directory.
 *
 * @return string[] Page slugs.
 */
function sitio_cero_legacy_directory_slugs() {
	return array(
		'direccion-de-administracion-de-salud',
		'administracion-municipal',
		'direccion-de-aseo-y-ornato',
		'direccion-de-control',
		'direccion-de-cultura',
		'direccion-de-desarrollo-comunitario',
		'direccion-de-finanzas',
		'direccion-de-gestion-administrativa',
		'direccion-de-gestion-del-riesgo-y-emergencias',
		'direccion-de-gestion-y-desarrollo-de-las-personas',
		'direccion-de-informatica',
		'direccion-juridica',
		'direccion-de-medio-ambiente',
		'direccion-de-obras-municipales',
		'direccion-de-relaciones-y-prensa',
		'secretaria-comunal-de-planificacion-y-coordinacion',
		'secretaria-municipal-2',
		'direccion-de-seguridad-publica',
		'direccion-de-transito-y-transporte-publico',
	);
}

/**
 * Identify legacy direction pages without including child or unrelated pages.
 *
 * @param WP_Post|null $post WordPress post.
 * @return bool Whether the page belongs to the legacy directory.
 */
function sitio_cero_is_legacy_directory_page( $post ) {
	return $post instanceof WP_Post && 'page' === $post->post_type && ! $post->post_parent && in_array( $post->post_name, sitio_cero_legacy_directory_slugs(), true );
}

/**
 * Reuse published pages at their existing URLs, preferring them over duplicate CPT entries.
 *
 * @param WP_Post[] $native_posts Published direction posts from the archive.
 * @return WP_Post[] Public directory entries.
 */
function sitio_cero_get_directory_archive_posts( $native_posts ) {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'has_password'   => false,
			'post_parent'    => 0,
			'post_name__in'  => sitio_cero_legacy_directory_slugs(),
			'posts_per_page' => -1,
		)
	);
	$slugs = wp_list_pluck( $pages, 'post_name' );

	foreach ( $native_posts as $post ) {
		if ( ! in_array( $post->post_name, $slugs, true ) ) {
			$pages[] = $post;
		}
	}

	return $pages;
}

/**
 * Return the public delegation paths in display order.
 *
 * @return string[] Page paths relative to the WordPress home.
 */
function sitio_cero_directory_delegation_paths() {
	return array(
		'delegacion-barrio-norte',
		'direcciones-municipales/delegacion-municipal-collao',
		'direcciones-municipales/delegacion-municipal-lorenzo-arenas',
		'direcciones-municipales/delegacion-municipal-rural',
	);
}

/**
 * Get the published delegations separately from searchable directions.
 *
 * @return WP_Post[] Public delegation pages.
 */
function sitio_cero_get_directory_delegations() {
	$paths   = sitio_cero_directory_delegation_paths();
	$pages   = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'has_password'   => false,
			'post_name__in'  => array_map( 'wp_basename', $paths ),
			'posts_per_page' => -1,
		)
	);
	$ordered = array_fill_keys( $paths, null );
	foreach ( $pages as $page ) {
		$path = get_page_uri( $page );
		if ( array_key_exists( $path, $ordered ) ) {
			$ordered[ $path ] = $page;
		}
	}

	return array_filter( $ordered );
}

/**
 * Resolve known child pages ahead of the overlapping directions CPT rules.
 *
 * @param array $query_vars Parsed WordPress request variables.
 * @return array Request variables.
 */
function sitio_cero_resolve_directory_delegation( $query_vars ) {
	global $wp;

	$path = $wp->request ?? '';
	if ( ! isset( $query_vars['direccion_municipal'] ) || ! in_array( $path, sitio_cero_directory_delegation_paths(), true ) ) {
		return $query_vars;
	}

	$page = get_page_by_path( $path, OBJECT, array( 'page' ) );
	if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status || '' !== $page->post_password ) {
		return $query_vars;
	}

	unset( $query_vars['direccion_municipal'], $query_vars['post_type'], $query_vars['name'], $query_vars['pagename'] );
	$query_vars['page_id'] = $page->ID;
	return $query_vars;
}
add_filter( 'request', 'sitio_cero_resolve_directory_delegation' );
