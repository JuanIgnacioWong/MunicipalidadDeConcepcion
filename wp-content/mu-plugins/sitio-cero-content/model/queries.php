<?php
/**
 * Model/queries — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_get_topbar_items() {
	$items = array();

	$posts = get_posts(
		array(
			'post_type'      => 'topbar_item',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	if ( ! is_array( $posts ) || empty( $posts ) ) {
		return $items;
	}

	foreach ( $posts as $post ) {
		if ( ! $post instanceof WP_Post ) {
			continue;
		}

		$type         = get_post_meta( $post->ID, 'sitio_cero_topbar_item_type', true );
		$subtitle     = get_post_meta( $post->ID, 'sitio_cero_topbar_item_subtitle', true );
		$url          = get_post_meta( $post->ID, 'sitio_cero_topbar_item_url', true );
		$icon         = get_post_meta( $post->ID, 'sitio_cero_topbar_item_icon', true );
		$target_blank = get_post_meta( $post->ID, 'sitio_cero_topbar_item_target_blank', true );

		$type = is_string( $type ) ? sanitize_key( $type ) : 'info';
		if ( ! in_array( $type, array( 'info', 'cta', 'link' ), true ) ) {
			$type = 'info';
		}

		$items[] = array(
			'type'         => $type,
			'title'        => sanitize_text_field( (string) $post->post_title ),
			'subtitle'     => is_string( $subtitle ) ? sanitize_text_field( $subtitle ) : '',
			'url'          => is_string( $url ) ? esc_url( $url ) : '',
			'icon'         => is_string( $icon ) ? sanitize_key( $icon ) : '',
			'target_blank' => '1' === (string) $target_blank,
		);
	}

	return $items;
}

function sitio_cero_get_material_symbols_stylesheet_url() {
	return 'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0';
}

function sitio_cero_get_direccion_menu_label() {
	$post_type = get_post_type_object( 'direccion_municipal' );
	if ( $post_type && isset( $post_type->labels->name ) && is_string( $post_type->labels->name ) && '' !== trim( $post_type->labels->name ) ) {
		return $post_type->labels->name;
	}

	return __( 'Direcciones municipales', 'sitio-cero' );
}

function sitio_cero_get_direccion_menu_posts() {
	if ( ! post_type_exists( 'direccion_municipal' ) ) {
		return array();
	}

	$posts = get_posts(
		array(
			'post_type'      => 'direccion_municipal',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
				'date'       => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	return is_array( $posts ) ? $posts : array();
}

function sitio_cero_is_direcciones_menu_item( $menu_item ) {
	if ( ! $menu_item instanceof WP_Post ) {
		return false;
	}

	$item_type   = isset( $menu_item->type ) ? (string) $menu_item->type : '';
	$item_object = isset( $menu_item->object ) ? (string) $menu_item->object : '';
	if (
		( 'post_type_archive' === $item_type || 'post_type' === $item_type )
		&& 'direccion_municipal' === $item_object
	) {
		return true;
	}

	$item_url = isset( $menu_item->url ) ? strtolower( (string) $menu_item->url ) : '';
	if (
		'' !== $item_url
		&& (
			false !== strpos( $item_url, 'post_type=direccion_municipal' )
			|| false !== strpos( $item_url, '/direcciones-municipales' )
		)
	) {
		return true;
	}

	return false;
}

function sitio_cero_get_footer_columns( $limit = 4 ) {
	$limit = absint( $limit );
	if ( $limit <= 0 ) {
		return array();
	}

	$posts = get_posts(
		array(
			'post_type'      => 'footer_columna',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$columns = array();

	if ( is_array( $posts ) ) {
		foreach ( $posts as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}

			$title       = sanitize_text_field( (string) $post->post_title );
			$raw_content = is_string( $post->post_content ) ? $post->post_content : '';

			$columns[] = array(
				'title'   => $title,
				'slug'    => $post->post_name,
				'content' => apply_filters( 'the_content', $raw_content ),
			);
		}
	}

	if ( empty( $columns ) ) {
		$defaults = sitio_cero_get_default_footer_columns();
		foreach ( $defaults as $item ) {
			if ( count( $columns ) >= $limit ) {
				break;
			}

			$columns[] = array(
				'title'   => isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '',
				'content' => isset( $item['content'] ) ? (string) $item['content'] : '',
			);
		}
	}

	return array_slice( $columns, 0, $limit );
}

function sitio_cero_get_participacion_ciudadana_content() {
	$content_file = get_template_directory() . '/template-parts/participacion-ciudadana-content.html';
	if ( ! file_exists( $content_file ) ) {
		return '';
	}

	$content = file_get_contents( $content_file );
	if ( ! is_string( $content ) ) {
		return '';
	}

	return $content;
}

function sitio_cero_remove_participacion_ciudadana_editor_support() {
	if ( ! post_type_exists( 'participacion_c' ) ) {
		return;
	}

	remove_post_type_support( 'participacion_c', 'editor' );
}
add_action( 'init', 'sitio_cero_remove_participacion_ciudadana_editor_support', 52 );

function sitio_cero_participacion_ciudadana_has_meta( $post_id ) {
	$keys = array(
		'sitio_cero_pc_hero_title',
		'sitio_cero_pc_hero_actions',
		'sitio_cero_pc_subnav_items',
		'sitio_cero_pc_audiencias_title',
		'sitio_cero_pc_audiencias_links',
		'sitio_cero_pc_kit_title',
		'sitio_cero_pc_kit_items',
		'sitio_cero_pc_online_title',
		'sitio_cero_pc_online_items',
		'sitio_cero_pc_recursos_title',
		'sitio_cero_pc_recursos_items',
	);

	foreach ( $keys as $key ) {
		if ( metadata_exists( 'post', $post_id, $key ) ) {
			return true;
		}
	}

	return false;
}

function sitio_cero_set_participacion_ciudadana_defaults( $post_id ) {
	if ( ! sitio_cero_setup_is_running() ) {
		return;
	}
	sitio_cero_setup_assert_new_post( $post_id );
	$defaults = sitio_cero_get_default_participacion_ciudadana_meta();

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_hero_eyebrow', $defaults['hero']['eyebrow'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_hero_title', $defaults['hero']['title'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_hero_lead', $defaults['hero']['lead'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_hero_actions', $defaults['hero']['actions'] );

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_subnav_items', $defaults['subnav'] );

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_audiencias_kicker', $defaults['audiencias']['kicker'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_audiencias_title', $defaults['audiencias']['title'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_audiencias_body', $defaults['audiencias']['body'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_audiencias_links', $defaults['audiencias']['links'] );

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_kit_kicker', $defaults['kit']['kicker'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_kit_title', $defaults['kit']['title'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_kit_items', $defaults['kit']['items'] );

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_online_kicker', $defaults['online']['kicker'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_online_title', $defaults['online']['title'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_online_items', $defaults['online']['items'] );

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_recursos_kicker', $defaults['recursos']['kicker'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_recursos_title', $defaults['recursos']['title'] );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_pc_recursos_items', $defaults['recursos']['items'] );
}

function sitio_cero_get_participacion_ciudadana_meta( $post_id ) {
	$defaults = sitio_cero_get_default_participacion_ciudadana_meta();

	$hero_eyebrow      = get_post_meta( $post_id, 'sitio_cero_pc_hero_eyebrow', true );
	$hero_title        = get_post_meta( $post_id, 'sitio_cero_pc_hero_title', true );
	$hero_lead         = get_post_meta( $post_id, 'sitio_cero_pc_hero_lead', true );
	$hero_actions      = get_post_meta( $post_id, 'sitio_cero_pc_hero_actions', true );
	$subnav_items      = get_post_meta( $post_id, 'sitio_cero_pc_subnav_items', true );
	$audiencias_kicker = get_post_meta( $post_id, 'sitio_cero_pc_audiencias_kicker', true );
	$audiencias_title  = get_post_meta( $post_id, 'sitio_cero_pc_audiencias_title', true );
	$audiencias_body   = get_post_meta( $post_id, 'sitio_cero_pc_audiencias_body', true );
	$audiencias_links  = get_post_meta( $post_id, 'sitio_cero_pc_audiencias_links', true );
	$kit_kicker        = get_post_meta( $post_id, 'sitio_cero_pc_kit_kicker', true );
	$kit_title         = get_post_meta( $post_id, 'sitio_cero_pc_kit_title', true );
	$kit_items         = get_post_meta( $post_id, 'sitio_cero_pc_kit_items', true );
	$online_kicker     = get_post_meta( $post_id, 'sitio_cero_pc_online_kicker', true );
	$online_title      = get_post_meta( $post_id, 'sitio_cero_pc_online_title', true );
	$online_items      = get_post_meta( $post_id, 'sitio_cero_pc_online_items', true );
	$recursos_kicker   = get_post_meta( $post_id, 'sitio_cero_pc_recursos_kicker', true );
	$recursos_title    = get_post_meta( $post_id, 'sitio_cero_pc_recursos_title', true );
	$recursos_items    = get_post_meta( $post_id, 'sitio_cero_pc_recursos_items', true );

	$hero_actions     = is_array( $hero_actions ) ? $hero_actions : $defaults['hero']['actions'];
	$subnav_items     = is_array( $subnav_items ) ? $subnav_items : $defaults['subnav'];
	$audiencias_links = is_array( $audiencias_links ) ? $audiencias_links : $defaults['audiencias']['links'];
	$kit_items        = is_array( $kit_items ) ? $kit_items : $defaults['kit']['items'];
	$online_items     = is_array( $online_items ) ? $online_items : $defaults['online']['items'];
	$recursos_items   = is_array( $recursos_items ) ? $recursos_items : $defaults['recursos']['items'];

	return array(
		'hero'       => array(
			'eyebrow' => is_string( $hero_eyebrow ) && '' !== trim( $hero_eyebrow ) ? $hero_eyebrow : $defaults['hero']['eyebrow'],
			'title'   => is_string( $hero_title ) && '' !== trim( $hero_title ) ? $hero_title : $defaults['hero']['title'],
			'lead'    => is_string( $hero_lead ) && '' !== trim( $hero_lead ) ? $hero_lead : $defaults['hero']['lead'],
			'actions' => $hero_actions,
		),
		'subnav'     => $subnav_items,
		'audiencias' => array(
			'kicker' => is_string( $audiencias_kicker ) && '' !== trim( $audiencias_kicker ) ? $audiencias_kicker : $defaults['audiencias']['kicker'],
			'title'  => is_string( $audiencias_title ) && '' !== trim( $audiencias_title ) ? $audiencias_title : $defaults['audiencias']['title'],
			'body'   => is_string( $audiencias_body ) && '' !== trim( $audiencias_body ) ? $audiencias_body : $defaults['audiencias']['body'],
			'links'  => $audiencias_links,
		),
		'kit'        => array(
			'kicker' => is_string( $kit_kicker ) && '' !== trim( $kit_kicker ) ? $kit_kicker : $defaults['kit']['kicker'],
			'title'  => is_string( $kit_title ) && '' !== trim( $kit_title ) ? $kit_title : $defaults['kit']['title'],
			'items'  => $kit_items,
		),
		'online'     => array(
			'kicker' => is_string( $online_kicker ) && '' !== trim( $online_kicker ) ? $online_kicker : $defaults['online']['kicker'],
			'title'  => is_string( $online_title ) && '' !== trim( $online_title ) ? $online_title : $defaults['online']['title'],
			'items'  => $online_items,
		),
		'recursos'   => array(
			'kicker' => is_string( $recursos_kicker ) && '' !== trim( $recursos_kicker ) ? $recursos_kicker : $defaults['recursos']['kicker'],
			'title'  => is_string( $recursos_title ) && '' !== trim( $recursos_title ) ? $recursos_title : $defaults['recursos']['title'],
			'items'  => $recursos_items,
		),
	);
}

function sitio_cero_get_evento_fecha( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$date_value = get_post_meta( $post_id, 'sitio_cero_evento_fecha', true );
	if ( ! is_string( $date_value ) ) {
		return '';
	}

	return sitio_cero_sanitize_evento_date( $date_value );
}

function sitio_cero_get_evento_hora( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$time_value = get_post_meta( $post_id, 'sitio_cero_evento_hora', true );
	if ( ! is_string( $time_value ) ) {
		return '';
	}

	return sitio_cero_sanitize_evento_time( $time_value );
}

function sitio_cero_format_evento_fecha( $date_value, $format = 'd M' ) {
	$clean_date = sitio_cero_sanitize_evento_date( $date_value );
	if ( '' === $clean_date ) {
		return '';
	}

	$timestamp = strtotime( $clean_date . ' 12:00:00' );
	if ( false === $timestamp ) {
		return '';
	}

	$formatted = wp_date( $format, $timestamp );
	return is_string( $formatted ) ? trim( $formatted ) : '';
}

function sitio_cero_get_evento_badge_fecha( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$date_value = sitio_cero_get_evento_fecha( $post_id );
	if ( '' === $date_value ) {
		$date_value = get_post_time( 'Y-m-d', false, $post_id );
	}

	$badge = sitio_cero_format_evento_fecha( $date_value, 'd M' );
	if ( '' === $badge ) {
		return '';
	}

	if ( function_exists( 'mb_strtoupper' ) ) {
		return mb_strtoupper( $badge, 'UTF-8' );
	}

	return strtoupper( $badge );
}

function sitio_cero_get_evento_full_fecha( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$date_value = sitio_cero_get_evento_fecha( $post_id );
	if ( '' === $date_value ) {
		$date_value = get_post_time( 'Y-m-d', false, $post_id );
	}

	return sitio_cero_format_evento_fecha( $date_value, 'd \d\e F \d\e Y' );
}

function sitio_cero_get_evento_mapa_embed_url( $map_url, $place = '' ) {
	$map_url = trim( (string) $map_url );
	$place   = trim( (string) $place );

	if ( '' === $map_url && '' === $place ) {
		return '';
	}

	$query_text = '';
	$clean_url  = '';

	if ( '' !== $map_url ) {
		$clean_url = esc_url_raw( $map_url );
		if ( '' !== $clean_url ) {
			$lower_url = strtolower( $clean_url );
			if (
				false !== strpos( $lower_url, 'google.com/maps/embed' )
				|| false !== strpos( $lower_url, 'google.com/maps/d/embed' )
			) {
				return $clean_url;
			}

			$parsed_query = wp_parse_url( $clean_url, PHP_URL_QUERY );
			if ( is_string( $parsed_query ) && '' !== $parsed_query ) {
				$query_args = array();
				parse_str( $parsed_query, $query_args );

				if ( is_array( $query_args ) ) {
					$candidate_keys = array( 'q', 'query', 'destination', 'daddr' );
					foreach ( $candidate_keys as $candidate_key ) {
						if ( ! isset( $query_args[ $candidate_key ] ) ) {
							continue;
						}

						$candidate_value = trim( (string) $query_args[ $candidate_key ] );
						if ( '' !== $candidate_value ) {
							$query_text = $candidate_value;
							break;
						}
					}
				}
			}

			if ( '' === $query_text ) {
				$path = wp_parse_url( $clean_url, PHP_URL_PATH );
				if ( is_string( $path ) && false !== strpos( $path, '/maps/place/' ) ) {
					$place_parts = explode( '/maps/place/', $path, 2 );
					if ( isset( $place_parts[1] ) && '' !== trim( (string) $place_parts[1] ) ) {
						$place_path     = (string) $place_parts[1];
						$place_segments = explode( '/', $place_path );
						$first_segment  = isset( $place_segments[0] ) ? (string) $place_segments[0] : '';
						if ( '' !== trim( $first_segment ) ) {
							$query_text = str_replace( '+', ' ', rawurldecode( $first_segment ) );
						}
					}
				}
			}
		}
	}

	if ( '' === $query_text && '' !== $place ) {
		$query_text = $place;
	}

	if ( '' === $query_text && '' !== $clean_url ) {
		$query_text = $clean_url;
	}

	if ( '' === trim( $query_text ) ) {
		return '';
	}

	$embed_url = add_query_arg(
		array(
			'q'      => $query_text,
			'output' => 'embed',
		),
		'https://www.google.com/maps'
	);

	return esc_url_raw( $embed_url );
}

function sitio_cero_get_home_eventos( $limit = 3 ) {
	$limit = absint( $limit );
	if ( $limit <= 0 || ! post_type_exists( 'evento_municipal' ) ) {
		return array();
	}

	$today = wp_date( 'Y-m-d' );
	$posts = get_posts(
		array(
			'post_type'      => 'evento_municipal',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => 'sitio_cero_evento_fecha',
			'meta_type'      => 'DATE',
			'orderby'        => array(
				'meta_value' => 'ASC',
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'meta_query'     => array(
				array(
					'key'     => 'sitio_cero_evento_fecha',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
			'no_found_rows'  => true,
		)
	);

	if ( ! is_array( $posts ) ) {
		$posts = array();
	}

	return $posts;
}

function sitio_cero_get_direccion_allowed_html() {
	$allowed = wp_kses_allowed_html( 'post' );

	$allowed['iframe'] = array(
		'class'           => true,
		'id'              => true,
		'src'             => true,
		'title'           => true,
		'width'           => true,
		'height'          => true,
		'frameborder'     => true,
		'allow'           => true,
		'allowfullscreen' => true,
		'loading'         => true,
		'referrerpolicy'  => true,
		'style'           => true,
	);

	$allowed['video'] = array(
		'class'       => true,
		'id'          => true,
		'src'         => true,
		'controls'    => true,
		'autoplay'    => true,
		'loop'        => true,
		'muted'       => true,
		'playsinline' => true,
		'poster'      => true,
		'preload'     => true,
		'width'       => true,
		'height'      => true,
		'style'       => true,
	);

	$allowed['source'] = array(
		'src'  => true,
		'type' => true,
	);

	if ( ! isset( $allowed['div'] ) ) {
		$allowed['div'] = array();
	}
	$allowed['div']['class'] = true;
	$allowed['div']['id']    = true;
	$allowed['div']['style'] = true;

	if ( ! isset( $allowed['span'] ) ) {
		$allowed['span'] = array();
	}
	$allowed['span']['class'] = true;
	$allowed['span']['id']    = true;
	$allowed['span']['style'] = true;

	return $allowed;
}

function sitio_cero_get_direccion_resource_blocks( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$raw_blocks = get_post_meta( $post_id, 'sitio_cero_direccion_resource_blocks', true );
	if ( ! is_array( $raw_blocks ) ) {
		return array();
	}

	return sitio_cero_sanitize_direccion_resource_blocks( $raw_blocks );
}

function sitio_cero_get_direccion_sections( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$raw_sections = get_post_meta( $post_id, 'sitio_cero_direccion_sections', true );
	if ( ! is_array( $raw_sections ) && ! is_string( $raw_sections ) ) {
		return array();
	}

	return sitio_cero_sanitize_direccion_sections( $raw_sections );
}

/**
 * Return the original and lineal catalogue artwork for municipal directions.
 *
 * @return array Icon files, labels and symbol names.
 */
function sitio_cero_get_direccion_icon_catalog() {
	return array(
		'dideco'         => array(
			'file'   => 'dideco.png',
			'title'  => __( 'Icono DIDECO', 'sitio-cero' ),
			'symbol' => 'groups',
		),
		'obras'          => array(
			'file'   => 'obras.png',
			'title'  => __( 'Icono Direccion de Obras', 'sitio-cero' ),
			'symbol' => 'apartment',
		),
		'transito'       => array(
			'file'   => 'transito.png',
			'title'  => __( 'Icono Direccion de Transito', 'sitio-cero' ),
			'symbol' => 'directions_car',
		),
		'medio-ambiente' => array(
			'file'   => 'medio-ambiente.png',
			'title'  => __( 'Icono Direccion de Medio Ambiente', 'sitio-cero' ),
			'symbol' => 'park',
		),
		'seguridad'      => array(
			'file'   => 'seguridad.png',
			'title'  => __( 'Icono Direccion de Seguridad Publica', 'sitio-cero' ),
			'symbol' => 'verified_user',
		),
	);
}

function sitio_cero_get_noticia_gallery_ids( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$gallery_ids = get_post_meta( $post_id, 'sitio_cero_noticia_gallery_ids', true );
	return sitio_cero_sanitize_attachment_ids_list( $gallery_ids );
}

function sitio_cero_get_aviso_file_icon_options() {
	return array(
		''     => __( 'Icono automatico', 'sitio-cero' ),
		'doc'  => __( 'DOC', 'sitio-cero' ),
		'pdf'  => __( 'PDF', 'sitio-cero' ),
		'img'  => __( 'IMG', 'sitio-cero' ),
		'xls'  => __( 'XLS', 'sitio-cero' ),
		'file' => __( 'Archivo', 'sitio-cero' ),
	);
}

function sitio_cero_detect_aviso_file_icon_by_url( $url ) {
	$url = is_string( $url ) ? trim( $url ) : '';
	if ( '' === $url ) {
		return 'file';
	}

	$path      = wp_parse_url( $url, PHP_URL_PATH );
	$extension = is_string( $path ) ? strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) ) : '';

	if ( in_array( $extension, array( 'pdf' ), true ) ) {
		return 'pdf';
	}

	if ( in_array( $extension, array( 'doc', 'docx', 'odt', 'rtf', 'txt' ), true ) ) {
		return 'doc';
	}

	if ( in_array( $extension, array( 'xls', 'xlsx', 'csv', 'ods' ), true ) ) {
		return 'xls';
	}

	if ( in_array( $extension, array( 'jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'heic', 'bmp', 'tif', 'tiff' ), true ) ) {
		return 'img';
	}

	return 'file';
}

function sitio_cero_get_aviso_file_icon_symbol( $icon_key ) {
	$icon_key = sitio_cero_sanitize_aviso_file_icon( $icon_key );
	if ( '' === $icon_key ) {
		$icon_key = 'file';
	}

	$map = array(
		'doc'  => 'description',
		'pdf'  => 'picture_as_pdf',
		'img'  => 'image',
		'xls'  => 'table_view',
		'file' => 'attach_file',
	);

	return isset( $map[ $icon_key ] ) ? $map[ $icon_key ] : 'attach_file';
}

function sitio_cero_parse_aviso_links_textarea( $value ) {
	$value = is_string( $value ) ? $value : '';
	if ( '' === trim( $value ) ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', $value );
	if ( ! is_array( $lines ) ) {
		return array();
	}

	$items = array();
	foreach ( $lines as $line ) {
		$line = trim( (string) $line );
		if ( '' === $line ) {
			continue;
		}

		$parts = explode( '|', $line, 3 );
		$label = '';
		$url   = $line;
		$icon  = '';

		if ( 2 === count( $parts ) ) {
			$first       = trim( (string) $parts[0] );
			$second      = trim( (string) $parts[1] );
			$second_icon = sitio_cero_sanitize_aviso_file_icon( $second );

			if ( '' !== esc_url_raw( $first ) && '' !== $second_icon && '' === esc_url_raw( $second ) ) {
				// Legacy shorthand when label is empty: url|icon
				$url  = $first;
				$icon = $second_icon;
			} else {
				$label = sanitize_text_field( $first );
				$url   = $second;
			}
		} elseif ( 3 <= count( $parts ) ) {
			$label = sanitize_text_field( trim( (string) $parts[0] ) );
			$url   = trim( (string) $parts[1] );
			$icon  = sitio_cero_sanitize_aviso_file_icon( (string) $parts[2] );
		}

		$url = esc_url_raw( $url );
		if ( '' === $url ) {
			continue;
		}

		if ( '' === $label ) {
			$path = wp_parse_url( $url, PHP_URL_PATH );
			if ( is_string( $path ) && '' !== trim( $path ) ) {
				$basename = basename( $path );
				if ( is_string( $basename ) && '' !== trim( $basename ) ) {
					$label = sanitize_text_field( urldecode( $basename ) );
				}
			}
		}

		if ( '' === $label ) {
			$label = __( 'Descargar archivo', 'sitio-cero' );
		}

		if ( '' === $icon ) {
			$icon = sitio_cero_detect_aviso_file_icon_by_url( $url );
		}

		$items[] = array(
			'label' => $label,
			'url'   => $url,
			'icon'  => $icon,
		);
	}

	return $items;
}

function sitio_cero_get_aviso_links( $post_id, $meta_key ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$raw_value = get_post_meta( $post_id, $meta_key, true );
	return sitio_cero_parse_aviso_links_textarea( is_string( $raw_value ) ? $raw_value : '' );
}

function sitio_cero_get_aviso_image_url( $post_id, $size = 'large' ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	if ( has_post_thumbnail( $post_id ) ) {
		$image_src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), $size );
		if ( is_array( $image_src ) && ! empty( $image_src[0] ) ) {
			return (string) $image_src[0];
		}
	}

	$image_url = get_post_meta( $post_id, 'sitio_cero_aviso_image_url', true );
	if ( ! is_string( $image_url ) ) {
		return '';
	}

	return esc_url_raw( $image_url );
}

function sitio_cero_get_aviso_grilla_image_url( $post_id, $size = 'large' ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	if ( has_post_thumbnail( $post_id ) ) {
		$image_src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), $size );
		if ( is_array( $image_src ) && ! empty( $image_src[0] ) ) {
			return (string) $image_src[0];
		}
	}

	$image_url = get_post_meta( $post_id, 'sitio_cero_aviso_grilla_image_url', true );
	if ( ! is_string( $image_url ) ) {
		return '';
	}

	return esc_url_raw( $image_url );
}

function sitio_cero_get_aviso_grilla_hover_image_url( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$image_url = get_post_meta( $post_id, 'sitio_cero_aviso_grilla_hover_image_url', true );
	if ( ! is_string( $image_url ) ) {
		return '';
	}

	return esc_url_raw( $image_url );
}

function sitio_cero_get_aviso_grilla_target_url( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$target_url = get_post_meta( $post_id, 'sitio_cero_aviso_grilla_target_url', true );
	if ( is_string( $target_url ) ) {
		$target_url = esc_url_raw( $target_url );
		if ( '' !== $target_url ) {
			return $target_url;
		}
	}

	$permalink = get_permalink( $post_id );
	return is_string( $permalink ) ? $permalink : '';
}

function sitio_cero_get_google_menu_icon_options() {
	return array(
		'info'                   => __( 'Informacion', 'sitio-cero' ),
		'help'                   => __( 'Ayuda', 'sitio-cero' ),
		'contact_support'        => __( 'Soporte', 'sitio-cero' ),
		'campaign'               => __( 'Noticias', 'sitio-cero' ),
		'announcement'           => __( 'Comunicados', 'sitio-cero' ),
		'newspaper'              => __( 'Prensa', 'sitio-cero' ),
		'article'                => __( 'Articulos', 'sitio-cero' ),
		'feed'                   => __( 'Novedades', 'sitio-cero' ),
		'notifications'          => __( 'Alertas', 'sitio-cero' ),
		'warning'                => __( 'Advertencia', 'sitio-cero' ),
		'error'                  => __( 'Error', 'sitio-cero' ),
		'report'                 => __( 'Reportes', 'sitio-cero' ),
		'emergency_home'         => __( 'Emergencias hogar', 'sitio-cero' ),
		'local_fire_department'  => __( 'Bomberos', 'sitio-cero' ),
		'health_and_safety'      => __( 'Salud y seguridad', 'sitio-cero' ),
		'sos'                    => __( 'SOS', 'sitio-cero' ),
		'medical_information'    => __( 'Informacion medica', 'sitio-cero' ),
		'local_hospital'         => __( 'Hospital', 'sitio-cero' ),
		'vaccines'               => __( 'Vacunas', 'sitio-cero' ),
		'medication'             => __( 'Medicacion', 'sitio-cero' ),
		'monitor_heart'          => __( 'Monitoreo de salud', 'sitio-cero' ),
		'contact_phone'          => __( 'Contacto telefonico', 'sitio-cero' ),
		'phone_in_talk'          => __( 'Linea directa', 'sitio-cero' ),
		'support_agent'          => __( 'Atencion ciudadana', 'sitio-cero' ),
		'chat'                   => __( 'Chat', 'sitio-cero' ),
		'forum'                  => __( 'Foro', 'sitio-cero' ),
		'mail'                   => __( 'Correo', 'sitio-cero' ),
		'mail_outline'           => __( 'Correo simple', 'sitio-cero' ),
		'alternate_email'        => __( 'Email alternativo', 'sitio-cero' ),
		'account_circle'         => __( 'Cuenta', 'sitio-cero' ),
		'groups'                 => __( 'Vecinos', 'sitio-cero' ),
		'group'                  => __( 'Grupo', 'sitio-cero' ),
		'person'                 => __( 'Persona', 'sitio-cero' ),
		'badge'                  => __( 'Credencial', 'sitio-cero' ),
		'public'                 => __( 'Comunidad', 'sitio-cero' ),
		'travel_explore'         => __( 'Turismo', 'sitio-cero' ),
		'place'                  => __( 'Lugar', 'sitio-cero' ),
		'location_on'            => __( 'Ubicacion', 'sitio-cero' ),
		'map'                    => __( 'Mapa', 'sitio-cero' ),
		'explore'                => __( 'Explorar', 'sitio-cero' ),
		'directions'             => __( 'Rutas', 'sitio-cero' ),
		'directions_bus'         => __( 'Bus', 'sitio-cero' ),
		'directions_car'         => __( 'Auto', 'sitio-cero' ),
		'directions_walk'        => __( 'Peaton', 'sitio-cero' ),
		'train'                  => __( 'Tren', 'sitio-cero' ),
		'two_wheeler'            => __( 'Motocicleta', 'sitio-cero' ),
		'traffic'                => __( 'Transito', 'sitio-cero' ),
		'local_taxi'             => __( 'Taxi', 'sitio-cero' ),
		'payments'               => __( 'Pagos', 'sitio-cero' ),
		'receipt_long'           => __( 'Boletas', 'sitio-cero' ),
		'credit_card'            => __( 'Tarjeta', 'sitio-cero' ),
		'account_balance_wallet' => __( 'Billetera', 'sitio-cero' ),
		'account_balance'        => __( 'Municipio', 'sitio-cero' ),
		'request_quote'          => __( 'Cotizaciones', 'sitio-cero' ),
		'paid'                   => __( 'Pagado', 'sitio-cero' ),
		'gavel'                  => __( 'Juzgados', 'sitio-cero' ),
		'policy'                 => __( 'Politicas', 'sitio-cero' ),
		'verified_user'          => __( 'Usuario verificado', 'sitio-cero' ),
		'fact_check'             => __( 'Fiscalizacion', 'sitio-cero' ),
		'assignment'             => __( 'Tramites', 'sitio-cero' ),
		'description'            => __( 'Documentos', 'sitio-cero' ),
		'folder'                 => __( 'Carpetas', 'sitio-cero' ),
		'folder_shared'          => __( 'Expedientes', 'sitio-cero' ),
		'home'                   => __( 'Hogar', 'sitio-cero' ),
		'apartment'              => __( 'Urbanismo', 'sitio-cero' ),
		'home_work'              => __( 'Vivienda', 'sitio-cero' ),
		'storefront'             => __( 'Comercio', 'sitio-cero' ),
		'business'               => __( 'Empresas', 'sitio-cero' ),
		'construction'           => __( 'Obras', 'sitio-cero' ),
		'engineering'            => __( 'Ingenieria', 'sitio-cero' ),
		'build'                  => __( 'Mantencion', 'sitio-cero' ),
		'handyman'               => __( 'Reparaciones', 'sitio-cero' ),
		'plumbing'               => __( 'Agua y alcantarillado', 'sitio-cero' ),
		'electrical_services'    => __( 'Electricidad', 'sitio-cero' ),
		'cleaning_services'      => __( 'Aseo', 'sitio-cero' ),
		'delete_sweep'           => __( 'Limpieza urbana', 'sitio-cero' ),
		'recycling'              => __( 'Reciclaje', 'sitio-cero' ),
		'park'                   => __( 'Parques', 'sitio-cero' ),
		'forest'                 => __( 'Areas verdes', 'sitio-cero' ),
		'pets'                   => __( 'Mascotas', 'sitio-cero' ),
		'eco'                    => __( 'Medio ambiente', 'sitio-cero' ),
		'water_drop'             => __( 'Agua', 'sitio-cero' ),
		'wb_sunny'               => __( 'Clima', 'sitio-cero' ),
		'thunderstorm'           => __( 'Alerta climatica', 'sitio-cero' ),
		'school'                 => __( 'Educacion', 'sitio-cero' ),
		'menu_book'              => __( 'Biblioteca', 'sitio-cero' ),
		'library_books'          => __( 'Libros', 'sitio-cero' ),
		'event'                  => __( 'Eventos', 'sitio-cero' ),
		'event_available'        => __( 'Agenda', 'sitio-cero' ),
		'calendar_month'         => __( 'Calendario', 'sitio-cero' ),
		'celebration'            => __( 'Celebraciones', 'sitio-cero' ),
		'sports_soccer'          => __( 'Deportes', 'sitio-cero' ),
		'sports_basketball'      => __( 'Canchas', 'sitio-cero' ),
		'museum'                 => __( 'Museo', 'sitio-cero' ),
		'theaters'               => __( 'Cultura', 'sitio-cero' ),
		'music_note'             => __( 'Musica', 'sitio-cero' ),
		'camera_alt'             => __( 'Galeria', 'sitio-cero' ),
		'photo_library'          => __( 'Fotos', 'sitio-cero' ),
		'image'                  => __( 'Imagen', 'sitio-cero' ),
		'volunteer_activism'     => __( 'Voluntariado', 'sitio-cero' ),
		'diversity_3'            => __( 'Inclusion', 'sitio-cero' ),
		'local_police'           => __( 'Seguridad publica', 'sitio-cero' ),
		'security'               => __( 'Seguridad', 'sitio-cero' ),
		'shield'                 => __( 'Proteccion', 'sitio-cero' ),
		'admin_panel_settings'   => __( 'Administracion', 'sitio-cero' ),
		'bolt'                   => __( 'Urgente', 'sitio-cero' ),
		'wifi'                   => __( 'Conectividad', 'sitio-cero' ),
		'language'               => __( 'Web municipal', 'sitio-cero' ),
		'search'                 => __( 'Busqueda', 'sitio-cero' ),
	);
}

function sitio_cero_get_concurso_publico_estado( $post_id ) {
	$estado = get_post_meta( $post_id, 'sitio_cero_concurso_estado', true );
	if ( ! is_string( $estado ) || '' === $estado ) {
		$estado = 'activo';
	}
	if ( 'activo' !== $estado && 'inactivo' !== $estado ) {
		$estado = 'activo';
	}
	return $estado;
}

function sitio_cero_get_concurso_publico_documentos( $post_id ) {
	$docs = get_post_meta( $post_id, 'sitio_cero_concurso_documentos', true );
	if ( ! is_array( $docs ) ) {
		return array();
	}
	return $docs;
}

function sitio_cero_get_seo_supported_post_types() {
	$candidates = array(
		'page',
		'post',
		'municipalidad',
		'noticia',
		'aviso',
		'direccion_municipal',
		'evento_municipal',
		'aviso_grilla',
	);

	$types = array();
	foreach ( $candidates as $post_type ) {
		if ( ! post_type_exists( $post_type ) ) {
			continue;
		}

		$post_type_object = get_post_type_object( $post_type );
		if ( ! $post_type_object || empty( $post_type_object->show_ui ) ) {
			continue;
		}

		$types[] = (string) $post_type;
	}

	return $types;
}

function sitio_cero_seo_strlen( $value ) {
	$value = (string) $value;
	if ( function_exists( 'mb_strlen' ) ) {
		return (int) mb_strlen( $value, 'UTF-8' );
	}

	return (int) strlen( $value );
}

function sitio_cero_seo_trim_text( $value, $max_chars = 160 ) {
	$value = trim( (string) wp_strip_all_tags( (string) $value ) );
	if ( '' === $value ) {
		return '';
	}

	$max_chars = max( 20, (int) $max_chars );
	if ( sitio_cero_seo_strlen( $value ) <= $max_chars ) {
		return $value;
	}

	if ( function_exists( 'mb_substr' ) ) {
		$cut = (string) mb_substr( $value, 0, $max_chars - 1, 'UTF-8' );
	} else {
		$cut = (string) substr( $value, 0, $max_chars - 1 );
	}

	return rtrim( $cut ) . '…';
}

function sitio_cero_get_singular_seo_title( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$custom_title = get_post_meta( $post_id, 'sitio_cero_seo_title', true );
	if ( is_string( $custom_title ) && '' !== trim( $custom_title ) ) {
		return sanitize_text_field( $custom_title );
	}

	return '';
}

function sitio_cero_get_singular_seo_description( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return '';
	}

	$custom_description = get_post_meta( $post_id, 'sitio_cero_seo_description', true );
	if ( is_string( $custom_description ) && '' !== trim( $custom_description ) ) {
		return sanitize_textarea_field( $custom_description );
	}

	$excerpt = get_post_field( 'post_excerpt', $post_id );
	if ( is_string( $excerpt ) && '' !== trim( $excerpt ) ) {
		return sitio_cero_seo_trim_text( $excerpt, 160 );
	}

	$content = get_post_field( 'post_content', $post_id );
	if ( is_string( $content ) && '' !== trim( (string) wp_strip_all_tags( $content ) ) ) {
		return sitio_cero_seo_trim_text( $content, 160 );
	}

	return '';
}

function sitio_cero_count_words( $value ) {
	$clean = trim( (string) wp_strip_all_tags( (string) $value ) );
	if ( '' === $clean ) {
		return 0;
	}

	$tokens = preg_split( '/\s+/u', $clean );
	if ( ! is_array( $tokens ) ) {
		return 0;
	}

	return count(
		array_filter(
			$tokens,
			static function ( $token ) {
				return '' !== trim( (string) $token );
			}
		)
	);
}

function sitio_cero_get_plan_regulador_group_categories() {
	return array(
		'prcc'                => __( 'PRCC', 'sitio-cero' ),
		'sector-ribera-norte' => __( 'Sector Ribera Norte', 'sitio-cero' ),
		'enmienda'            => __( 'Enmienda', 'sitio-cero' ),
		'modificacion'        => __( 'Modificación', 'sitio-cero' ),
		'plano-detalle'       => __( 'Plano de Detalle', 'sitio-cero' ),
		'otro'                => __( 'Otro', 'sitio-cero' ),
	);
}

function sitio_cero_get_plan_regulador_document_types() {
	return array(
		'decreto'        => __( 'Decreto', 'sitio-cero' ),
		'memoria'        => __( 'Memoria', 'sitio-cero' ),
		'plano'          => __( 'Plano', 'sitio-cero' ),
		'diario-oficial' => __( 'Diario Oficial', 'sitio-cero' ),
		'informe'        => __( 'Informe', 'sitio-cero' ),
		'resolucion'     => __( 'Resolución', 'sitio-cero' ),
		'otro'           => __( 'Otro', 'sitio-cero' ),
	);
}

function sitio_cero_get_plan_regulador_document_groups( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return array();
	}

	$raw = get_post_meta( $post_id, 'sitio_cero_plan_regulador_document_groups', true );
	if ( ! is_array( $raw ) && ! is_string( $raw ) ) {
		return array();
	}

	return sitio_cero_sanitize_plan_regulador_document_groups( $raw );
}

function sitio_cero_get_agenda_channels_fallback_data() {
	return array(
		'title'       => __( 'Canales para resolver tus consultas', 'sitio-cero' ),
		'description' => '',
		'channels'    => array(
			array(
				'icon'        => '',
				'title'       => __( 'Presencial', 'sitio-cero' ),
				'description' => __( 'Lunes a viernes, 08:30 a 14:00 hrs.', 'sitio-cero' ),
				'url'         => '',
				'target'      => '_self',
				'visible'     => true,
				'order'       => 10,
			),
			array(
				'icon'        => '',
				'title'       => __( 'Telefónico', 'sitio-cero' ),
				'description' => '+56 2 3386 8000.',
				'url'         => '',
				'target'      => '_self',
				'visible'     => true,
				'order'       => 20,
			),
			array(
				'icon'        => '',
				'title'       => __( 'Correo', 'sitio-cero' ),
				'description' => 'contacto@municipio.cl.',
				'url'         => '',
				'target'      => '_self',
				'visible'     => true,
				'order'       => 30,
			),
			array(
				'icon'        => '',
				'title'       => __( 'Oficina virtual', 'sitio-cero' ),
				'description' => __( 'Trámites, solicitudes y seguimiento.', 'sitio-cero' ),
				'url'         => '',
				'target'      => '_self',
				'visible'     => true,
				'order'       => 40,
			),
		),
		'cta'         => array(
			'label'  => __( 'Ingresar a oficina virtual', 'sitio-cero' ),
			'url'    => '#',
			'target' => '_self',
		),
	);
}

function sitio_cero_get_agenda_channels_block_data() {
	$fallback            = sitio_cero_get_agenda_channels_fallback_data();
	$fallback['enabled'] = true;

	if ( ! post_type_exists( 'agenda_canal' ) ) {
		return $fallback;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'agenda_canal',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => 'sitio_cero_agenda_canal_active',
					'compare' => 'NOT EXISTS',
				),
				array(
					'key'     => 'sitio_cero_agenda_canal_active',
					'value'   => '1',
					'compare' => '=',
				),
			),
			'no_found_rows'  => true,
		)
	);

	if ( ! $query->have_posts() ) {
		$configured = get_posts(
			array(
				'post_type'      => 'agenda_canal',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		return $configured ? array(
			'enabled'     => false,
			'title'       => '',
			'description' => '',
			'channels'    => array(),
			'cta'         => array(
				'label'  => '',
				'url'    => '',
				'target' => '_self',
			),
		) : $fallback;
	}

	$query->the_post();
	$post_id = get_the_ID();

	$title               = get_post_meta( $post_id, 'sitio_cero_agenda_canal_block_title', true );
	$description         = get_post_meta( $post_id, 'sitio_cero_agenda_canal_block_description', true );
	$cta_label           = get_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_label', true );
	$cta_url             = get_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_url', true );
	$cta_target          = get_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_target', true );
	$channels            = get_post_meta( $post_id, 'sitio_cero_agenda_canal_channels', true );
	$channels_configured = metadata_exists( 'post', $post_id, 'sitio_cero_agenda_canal_channels' );
	wp_reset_postdata();

	if ( ! is_string( $title ) || '' === trim( $title ) ) {
		$title = $fallback['title'];
	}
	if ( ! is_string( $description ) ) {
		$description = '';
	}
	if ( ! is_string( $cta_label ) || '' === trim( $cta_label ) ) {
		$cta_label = isset( $fallback['cta']['label'] ) ? (string) $fallback['cta']['label'] : '';
	}
	if ( ! is_string( $cta_url ) || '' === trim( $cta_url ) ) {
		$cta_url = isset( $fallback['cta']['url'] ) ? (string) $fallback['cta']['url'] : '';
	}
	if ( ! is_string( $cta_target ) || ( '_blank' !== $cta_target && '_self' !== $cta_target ) ) {
		$cta_target = '_self';
	}

	$channels = sitio_cero_sanitize_agenda_channels_rows( $channels );
	$channels = array_values(
		array_filter(
			$channels,
			function ( $channel ) {
				return is_array( $channel ) && isset( $channel['visible'] ) && ! empty( $channel['visible'] );
			}
		)
	);
	if ( empty( $channels ) && ! $channels_configured ) {
		$channels = $fallback['channels'];
	}

	return array(
		'enabled'     => true,
		'title'       => $title,
		'description' => $description,
		'channels'    => $channels,
		'cta'         => array(
			'label'  => $cta_label,
			'url'    => $cta_url,
			'target' => $cta_target,
		),
	);
}
