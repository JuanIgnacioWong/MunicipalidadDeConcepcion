<?php
/**
 * Editable content for the front-page hero.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

const SITIO_CERO_HERO_PRINCIPAL_OPTION = 'sitio_cero_hero_principal';
const SITIO_CERO_HERO_PRINCIPAL_ANCHOR = 'Hero-principal';

/**
 * Return the default Hero Principal text, anchor and image settings.
 *
 * @return array Default hero settings.
 */
function sitio_cero_hero_principal_defaults() {
	return array(
		'anchor_id'          => SITIO_CERO_HERO_PRINCIPAL_ANCHOR,
		'eyebrow'            => __( 'Municipalidad de Concepción', 'sitio-cero' ),
		'title'              => __( '¿Qué necesitas hacer?', 'sitio-cero' ),
		'search_label'       => __( 'Busca trámites, servicios o noticias.', 'sitio-cero' ),
		'search_placeholder' => __( 'Ej. permiso de circulación', 'sitio-cero' ),
		'search_button'      => __( 'Buscar', 'sitio-cero' ),
		'image_id'           => 0,
		'image_alt'          => '',
		'credit'             => '',
		'credit_url'         => '',
	);
}

/**
 * Return the saved Hero Principal settings with defaults for missing fields.
 *
 * @return array Effective hero settings.
 */
function sitio_cero_get_hero_principal() {
	$defaults = sitio_cero_hero_principal_defaults();
	$saved    = get_option( SITIO_CERO_HERO_PRINCIPAL_OPTION );

	return is_array( $saved ) ? array_replace( $defaults, array_intersect_key( $saved, $defaults ) ) : $defaults;
}
