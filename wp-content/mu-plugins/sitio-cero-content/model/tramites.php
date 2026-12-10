<?php
/**
 * Editable content for the front-page services section.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

const SITIO_CERO_TRAMITES_OPTION = 'sitio_cero_home_tramites';
const SITIO_CERO_TRAMITES_ANCHOR = 'tramites';

/**
 * Return the default text, anchor and menu settings for Trámites y Servicios.
 *
 * @return array Default section settings.
 */
function sitio_cero_tramites_defaults() {
	return array(
		'anchor_id'            => SITIO_CERO_TRAMITES_ANCHOR,
		'title'                => __( 'Trámites y servicios', 'sitio-cero' ),
		'more_link_label'      => __( 'Más servicios', 'sitio-cero' ),
		'community_link_label' => __( 'Accesos de la comunidad', 'sitio-cero' ),
		'service_nav_label'    => __( 'Trámites destacados', 'sitio-cero' ),
		'community_nav_label'  => __( 'Accesos rápidos para la comunidad', 'sitio-cero' ),
		'community_label'      => __( 'Información municipal', 'sitio-cero' ),
		'tramites_hero'        => 0,
		'hero_info'            => 0,
	);
}

/**
 * Return the saved section settings with defaults for missing fields.
 *
 * @return array Effective section settings.
 */
function sitio_cero_get_tramites_settings() {
	$defaults = sitio_cero_tramites_defaults();
	$saved    = get_option( SITIO_CERO_TRAMITES_OPTION );

	return is_array( $saved ) ? array_replace( $defaults, array_intersect_key( $saved, $defaults ) ) : $defaults;
}
