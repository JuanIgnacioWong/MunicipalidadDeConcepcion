<?php
/**
 * Presentation helpers; editorial values and external image fallbacks are preserved.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_collection_pagination( $query, $key, $anchor, $label ) {
	if ( $query->max_num_pages <= 1 ) {
		return;
	}
	$base  = add_query_arg( $key, 'SC_PAGE', remove_query_arg( $key ) );
	$base  = str_replace( 'SC_PAGE', '%#%', $base ) . '#' . sanitize_html_class( $anchor );
	$links = paginate_links(
		array(
			'base'      => $base,
			'format'    => '',
			'current'   => max( 1, (int) $query->get( 'paged' ) ),
			'total'     => (int) $query->max_num_pages,
			'type'      => 'list',
			'prev_text' => __( 'Anterior', 'sitio-cero' ),
			'next_text' => __( 'Siguiente', 'sitio-cero' ),
		)
	);
	if ( $links ) {
		echo '<nav class="collection-pagination" aria-label="' . esc_attr( $label ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}

function sitio_cero_carousel_pause_button( $label ) {
	echo '<button type="button" class="carousel-rotation" data-carousel-rotation aria-pressed="false" aria-label="' . esc_attr( sprintf( /* translators: %s: carousel name. */ __( 'Pausar %s', 'sitio-cero' ), $label ) ) . '" data-carousel-label="' . esc_attr( $label ) . '" data-pause-text="' . esc_attr__( 'Pausar', 'sitio-cero' ) . '" data-play-text="' . esc_attr__( 'Reproducir', 'sitio-cero' ) . '">' . esc_html__( 'Pausar', 'sitio-cero' ) . '</button>';
}

function sitio_cero_public_uses_dashicons() {
	$cached = get_transient( 'sitio_cero_public_dashicons_v1' );
	if ( in_array( $cached, array( '0', '1' ), true ) ) {
		return '1' === $cached;
	}
	global $wpdb;
	$like  = '%' . $wpdb->esc_like( 'dashicons' ) . '%';
	$found = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} p WHERE p.post_status = 'publish' AND (p.post_content LIKE %s OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id = p.ID AND pm.meta_value LIKE %s)) LIMIT 1",
			$like,
			$like
		)
	);
	set_transient( 'sitio_cero_public_dashicons_v1', $found ? '1' : '0', HOUR_IN_SECONDS );
	return (bool) $found;
}

function sitio_cero_invalidate_public_icon_assets() {
	delete_transient( 'sitio_cero_public_dashicons_v1' );
}
add_action( 'wp_after_insert_post', 'sitio_cero_invalidate_public_icon_assets' );
add_action( 'deleted_post', 'sitio_cero_invalidate_public_icon_assets' );
add_action( 'added_post_meta', 'sitio_cero_invalidate_public_icon_assets' );
add_action( 'updated_post_meta', 'sitio_cero_invalidate_public_icon_assets' );
add_action( 'deleted_post_meta', 'sitio_cero_invalidate_public_icon_assets' );
