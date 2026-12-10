<?php
/**
 * One ordering implementation shared by both authenticated AJAX adapters.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_apply_content_order( $post_type, $order ) {
	global $wpdb;
	if ( ! in_array( $post_type, array( 'topbar_item', 'lamina_hero' ), true ) || ! current_user_can( 'edit_posts' ) ) {
		return new WP_Error( 'forbidden', __( 'Permisos insuficientes.', 'sitio-cero' ), array( 'status' => 403 ) );
	}
	if ( ! is_array( $order ) || ! $order || count( $order ) > 500 ) {
		return new WP_Error( 'invalid_order', __( 'Orden inválido.', 'sitio-cero' ), array( 'status' => 400 ) );
	}
	$ids = array();
	foreach ( $order as $value ) {
		if ( ! is_scalar( $value ) || ! ctype_digit( (string) $value ) || (int) $value <= 0 || in_array( (int) $value, $ids, true ) || $post_type !== get_post_type( (int) $value ) ) {
			return new WP_Error( 'invalid_order', __( 'Orden inválido.', 'sitio-cero' ), array( 'status' => 400 ) );
		}
		if ( ! current_user_can( 'edit_post', (int) $value ) ) {
			return new WP_Error( 'forbidden', __( 'Permisos insuficientes.', 'sitio-cero' ), array( 'status' => 403 ) );
		}
		$ids[] = (int) $value;
	}
	$storage = $wpdb->get_results( $wpdb->prepare( 'SHOW TABLE STATUS WHERE Name IN (%s, %s)', $wpdb->posts, $wpdb->postmeta ), ARRAY_A );
	if ( 2 !== count( $storage ) || array_filter(
		$storage,
		static function ( $table ) {
			return 'InnoDB' !== $table['Engine']; }
	) || false === $wpdb->query( 'START TRANSACTION' ) ) {
		return new WP_Error( 'storage_error', __( 'No se pudo guardar el orden.', 'sitio-cero' ), array( 'status' => 500 ) );
	}
	try {
		foreach ( $ids as $position => $id ) {
			$updated = wp_update_post(
				array(
					'ID'         => $id,
					'menu_order' => $position,
				),
				true
			);
			if ( is_wp_error( $updated ) || ! $updated ) {
				throw new RuntimeException( 'order_write_failed' );
			}
		}
		if ( false === $wpdb->query( 'COMMIT' ) ) {
			throw new RuntimeException( 'order_commit_failed' );
		}
		return count( $ids );
	} catch ( Throwable $error ) {
		$wpdb->query( 'ROLLBACK' );
		foreach ( $ids as $id ) {
			clean_post_cache( $id );
		}
		return new WP_Error( 'storage_error', __( 'No se pudo guardar el orden; se conservó el anterior.', 'sitio-cero' ), array( 'status' => 500 ) );
	}
}

function sitio_cero_ajax_order_content( $post_type, $nonce_action ) {
	if ( ! isset( $_POST['nonce'] ) || ! is_string( $_POST['nonce'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Solicitud inválida.', 'sitio-cero' ) ), 403 );
	}
	check_ajax_referer( $nonce_action, 'nonce' );
	$order  = isset( $_POST['order'] ) ? wp_unslash( $_POST['order'] ) : null;
	$result = sitio_cero_apply_content_order( $post_type, $order );
	if ( is_wp_error( $result ) ) {
		$data = $result->get_error_data();
		wp_send_json_error( array( 'message' => $result->get_error_message() ), $data['status'] );
	}
	wp_send_json_success( array( 'updated' => $result ) );
}
