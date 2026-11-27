<?php
/**
 * Typed, private metadata, with explicit authorization and revision support.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_register_content_metadata() {
	foreach ( sitio_cero_field_contracts()['metadata'] as $key => $contract ) {
		$types = in_array( '*seo', $contract['post_types'], true ) ? sitio_cero_get_seo_supported_post_types() : $contract['post_types'];
		foreach ( $types as $type ) {
			if ( ! post_type_exists( $type ) ) {
				continue;
			}
			if ( $contract['revisions_enabled'] ) {
				add_post_type_support( $type, 'revisions' );
			}
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => $contract['type'],
					'single'            => true,
					'show_in_rest'      => false,
					'revisions_enabled' => $contract['revisions_enabled'],
					'sanitize_callback' => static function ( $value ) use ( $contract ) {
						return sitio_cero_sanitize_contract_value( $value, $contract['schema'] );
					},
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id, $user_id ) use ( $contract ) {
						$capability = $contract['schema']['capability'] ?? '';
						return user_can( $user_id, 'edit_post', $post_id ) && ( '' === $capability || user_can( $user_id, $capability ) );
					},
				)
			);
		}
	}
}
add_action( 'init', 'sitio_cero_register_content_metadata', 30 );
