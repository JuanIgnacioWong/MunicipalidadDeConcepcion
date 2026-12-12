<?php
/**
 * Model/initial-content — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_seed_default_topbar_items() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'topbar_item', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'topbar_item' ) ) {
		return;
	}

	$seed_version = '2';
	$seed_option  = 'sitio_cero_topbar_items_seeded_version';
	$existing     = get_posts(
		array(
			'post_type'      => 'topbar_item',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ( ! empty( $existing ) ) {
		sitio_cero_setup_update_option( $seed_option, $seed_version );
		return;
	}

	$defaults = array(
		array(
			'title'    => __( 'Fono central', 'sitio-cero' ),
			'subtitle' => '+56 2 3386 8000',
			'type'     => 'info',
		),
		array(
			'title'    => __( 'Emergencias', 'sitio-cero' ),
			'subtitle' => '1414',
			'type'     => 'info',
		),
		array(
			'title'        => __( 'Solicitud de información', 'sitio-cero' ),
			'subtitle'     => __( 'Ley de Transparencia', 'sitio-cero' ),
			'type'         => 'cta',
			'url'          => 'https://www.portaltransparencia.cl/PortalPdT/ingreso-sai-v2',
			'icon'         => 'info',
			'target_blank' => '1',
		),
		array(
			'title'        => __( 'Transparencia activa', 'sitio-cero' ),
			'subtitle'     => __( 'Ley de Transparencia', 'sitio-cero' ),
			'type'         => 'cta',
			'url'          => 'https://www.portaltransparencia.cl/PortalPdT/directorio-de-organismos-regulados',
			'icon'         => 'folder_open',
			'target_blank' => '1',
		),
		array(
			'title' => __( 'Canales de atención', 'sitio-cero' ),
			'type'  => 'link',
			'url'   => home_url( '/#canales' ),
		),
	);

	foreach ( $defaults as $index => $item ) {
		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'   => 'topbar_item',
				'post_status' => 'publish',
				'post_title'  => isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '',
				'menu_order'  => (int) $index,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_topbar_item_type', isset( $item['type'] ) ? sanitize_key( (string) $item['type'] ) : 'info' );
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_topbar_item_subtitle', isset( $item['subtitle'] ) ? sanitize_text_field( (string) $item['subtitle'] ) : '' );
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_topbar_item_url', isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '' );
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_topbar_item_icon', isset( $item['icon'] ) ? sanitize_key( (string) $item['icon'] ) : '' );
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_topbar_item_target_blank', isset( $item['target_blank'] ) ? '1' : '0' );
	}

	sitio_cero_setup_update_option( $seed_option, $seed_version );
}

function sitio_cero_normalize_topbar_items_spelling() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_get_default_primary_menu_items() {
	return array(
		array(
			'title' => __( 'Inicio', 'sitio-cero' ),
			'url'   => home_url( '/' ),
		),
		array(
			'title' => __( 'Avisos', 'sitio-cero' ),
			'url'   => home_url( '/#avisos' ),
		),
		array(
			'title' => __( 'Noticias', 'sitio-cero' ),
			'url'   => home_url( '/#noticias' ),
		),
		array(
			'title' => sitio_cero_get_direccion_menu_label(),
			'url'   => home_url( '/?post_type=direccion_municipal' ),
		),
		array(
			'title' => __( 'Agenda', 'sitio-cero' ),
			'url'   => home_url( '/#agenda' ),
		),
	);
}

function sitio_cero_seed_primary_menu_once() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, '', 'primary' ) ) {
		return;
	}

	$seed_option = 'sitio_cero_primary_menu_seeded';
	if ( ! function_exists( 'has_nav_menu' ) || ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	if ( has_nav_menu( 'primary' ) ) {
		sitio_cero_setup_update_option( $seed_option, '1' );
		return;
	}

	$menu_name   = __( 'Menu principal', 'sitio-cero' );
	$menu_object = wp_get_nav_menu_object( $menu_name );
	$menu_id     = $menu_object && isset( $menu_object->term_id ) ? (int) $menu_object->term_id : 0;

	if ( $menu_id <= 0 ) {
		$created_menu_id = sitio_cero_setup_create_nav_menu( $menu_name );
		if ( is_wp_error( $created_menu_id ) || (int) $created_menu_id <= 0 ) {
			return;
		}
		$menu_id = (int) $created_menu_id;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( empty( $existing_items ) ) {
		$default_items = sitio_cero_get_default_primary_menu_items();
		foreach ( $default_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$item_title = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
			$item_url   = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
			if ( '' === $item_title || '' === $item_url ) {
				continue;
			}

			sitio_cero_setup_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item_title,
					'menu-item-type'   => 'custom',
					'menu-item-url'    => $item_url,
					'menu-item-status' => 'publish',
				)
			);
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	$locations['primary'] = $menu_id;
	sitio_cero_setup_set_theme_mod( 'nav_menu_locations', $locations );

	sitio_cero_setup_update_option( $seed_option, '1' );
}

function sitio_cero_seed_primary_direcciones_mega_once() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, '', 'primary' ) ) {
		return;
	}

	$seed_option  = 'sitio_cero_primary_menu_direcciones_mega_seeded';
	$seed_version = '2';
	if ( ! post_type_exists( 'direccion_municipal' ) ) {
		return;
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	$menu_id   = ( is_array( $locations ) && isset( $locations['primary'] ) ) ? absint( $locations['primary'] ) : 0;
	if ( $menu_id <= 0 ) {
		return;
	}

	$menu_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( ! is_array( $menu_items ) ) {
		$menu_items = array();
	}

	$direcciones_parent_id = 0;
	foreach ( $menu_items as $menu_item ) {
		if ( ! $menu_item instanceof WP_Post ) {
			continue;
		}

		if ( (int) $menu_item->menu_item_parent !== 0 ) {
			continue;
		}

		if ( sitio_cero_is_direcciones_menu_item( $menu_item ) ) {
			$direcciones_parent_id = (int) $menu_item->ID;
			break;
		}
	}

	$direcciones_archive_url = get_post_type_archive_link( 'direccion_municipal' );
	if ( ! is_string( $direcciones_archive_url ) || '' === trim( $direcciones_archive_url ) ) {
		$direcciones_archive_url = home_url( '/?post_type=direccion_municipal' );
	}

	if ( $direcciones_parent_id <= 0 ) {
		$parent_result = sitio_cero_setup_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => sitio_cero_get_direccion_menu_label(),
				'menu-item-type'   => 'custom',
				'menu-item-url'    => esc_url_raw( $direcciones_archive_url ),
				'menu-item-status' => 'publish',
			)
		);
		if ( is_wp_error( $parent_result ) || (int) $parent_result <= 0 ) {
			return;
		}
		$direcciones_parent_id = (int) $parent_result;
	}

	$menu_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( ! is_array( $menu_items ) ) {
		$menu_items = array();
	}

	$existing_child_object_ids = array();
	foreach ( $menu_items as $menu_item ) {
		if (
			! $menu_item instanceof WP_Post
			|| (int) $menu_item->menu_item_parent !== $direcciones_parent_id
		) {
			continue;
		}

		if ( 'post_type' === (string) $menu_item->type && 'direccion_municipal' === (string) $menu_item->object ) {
			$existing_child_object_ids[ (int) $menu_item->object_id ] = (int) $menu_item->ID;
		}
	}

	$direcciones_posts = sitio_cero_get_direccion_menu_posts();
	foreach ( $direcciones_posts as $direccion_post ) {
		if ( ! $direccion_post instanceof WP_Post ) {
			continue;
		}

		$direccion_id = (int) $direccion_post->ID;
		if ( $direccion_id <= 0 ) {
			continue;
		}

		if ( isset( $existing_child_object_ids[ $direccion_id ] ) ) {
			// Preserve existing menu items, including intentionally empty icons.
			continue;
		}

		$child_result = sitio_cero_setup_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => sanitize_text_field( (string) $direccion_post->post_title ),
				'menu-item-object-id' => $direccion_id,
				'menu-item-object'    => 'direccion_municipal',
				'menu-item-parent-id' => $direcciones_parent_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);

		if ( ! is_wp_error( $child_result ) && (int) $child_result > 0 ) {
			sitio_cero_setup_update_post_meta( (int) $child_result, '_sitio_cero_menu_icon', 'google:apartment' );
		}
	}

	sitio_cero_setup_update_option( $seed_option, $seed_version );
}

function sitio_cero_get_temas_ciudadanos_default_items() {
	return array(
		array(
			'label' => __( 'Aseo y ornato', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Seguridad pública', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Tránsito y movilidad', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Cultura y deporte', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Salud comunal', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Educación municipal', 'sitio-cero' ),
			'url'   => '#',
		),
	);
}

function sitio_cero_seed_temas_ciudadanos_menu_once() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, '', 'temas_ciudadanos' ) ) {
		return;
	}

	$seed_option = 'sitio_cero_temas_ciudadanos_menu_seeded';
	if ( ! function_exists( 'has_nav_menu' ) || ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	if ( has_nav_menu( 'temas_ciudadanos' ) ) {
		sitio_cero_setup_update_option( $seed_option, '1' );
		return;
	}

	$menu_name   = __( 'Temas ciudadanos', 'sitio-cero' );
	$menu_object = wp_get_nav_menu_object( $menu_name );
	$menu_id     = $menu_object && isset( $menu_object->term_id ) ? (int) $menu_object->term_id : 0;

	if ( $menu_id <= 0 ) {
		$created_menu_id = sitio_cero_setup_create_nav_menu( $menu_name );
		if ( is_wp_error( $created_menu_id ) || (int) $created_menu_id <= 0 ) {
			return;
		}
		$menu_id = (int) $created_menu_id;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( empty( $existing_items ) ) {
		$default_items = sitio_cero_get_temas_ciudadanos_default_items();
		foreach ( $default_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$item_label = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
			$item_url   = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
			if ( '' === $item_label || '' === $item_url ) {
				continue;
			}

			sitio_cero_setup_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item_label,
					'menu-item-type'   => 'custom',
					'menu-item-url'    => $item_url,
					'menu-item-status' => 'publish',
				)
			);
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	$locations['temas_ciudadanos'] = $menu_id;
	sitio_cero_setup_set_theme_mod( 'nav_menu_locations', $locations );

	sitio_cero_setup_update_option( $seed_option, '1' );
}

function sitio_cero_get_default_footer_columns() {
	return array(
		array(
			'title'   => __( 'La municipalidad', 'sitio-cero' ),
			'content' => '<ul><li><a href="#">Alcaldía</a></li><li><a href="#">Concejo municipal</a></li><li><a href="#">Direcciones</a></li><li><a href="#">Cuenta pública</a></li></ul>',
		),
		array(
			'title'   => __( 'Servicios', 'sitio-cero' ),
			'content' => '<ul><li><a href="#avisos">Avisos</a></li><li><a href="#">Patentes</a></li><li><a href="#">Permisos de circulación</a></li><li><a href="#">Pagos municipales</a></li></ul>',
		),
		array(
			'title'   => __( 'Transparencia', 'sitio-cero' ),
			'content' => '<ul><li><a href="#">Ley de transparencia</a></li><li><a href="#">Compras públicas</a></li><li><a href="#">Datos abiertos</a></li><li><a href="#">Solicitudes de información</a></li></ul>',
		),
		array(
			'title'   => __( 'Contacto', 'sitio-cero' ),
			'content' => '<ul><li>Av. Principal 100, Concepción</li><li>+56 2 3386 8000</li><li>contacto@municipio.cl</li><li>Lun a Vie: 08:30 - 14:00</li></ul>',
		),
	);
}

function sitio_cero_seed_default_footer_columns() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'footer_columna', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'footer_columna' ) ) {
		return;
	}

	$seed_version           = '3';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_footer_columns_seeded_version', '' );
	$existing_items         = get_posts(
		array(
			'post_type'      => 'footer_columna',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing_items ) ) {
		sitio_cero_setup_update_option( 'sitio_cero_default_footer_columns_seeded_version', $seed_version );
		return;
	}

	$defaults = sitio_cero_get_default_footer_columns();

	foreach ( $defaults as $index => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title   = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
		$content = isset( $item['content'] ) ? (string) $item['content'] : '';
		if ( '' === $title && '' === trim( wp_strip_all_tags( $content ) ) ) {
			continue;
		}

		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'footer_columna',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $content,
				'menu_order'   => (int) $index,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_footer_columna_default', '1' );
	}

	sitio_cero_setup_update_option( 'sitio_cero_default_footer_columns_seeded_version', $seed_version );
}

function sitio_cero_seed_default_participacion_ciudadana() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'participacion_c', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'participacion_c' ) ) {
		return;
	}

	$seed_version   = '2';
	$seed_option    = 'sitio_cero_default_participacion_ciudadana_seeded_version';
	$existing_items = get_posts(
		array(
			'post_type'      => 'participacion_c',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing_items ) ) {
		$post_id = (int) $existing_items[0];
		if ( $post_id > 0 && ! sitio_cero_participacion_ciudadana_has_meta( $post_id ) ) {
			sitio_cero_set_participacion_ciudadana_defaults( $post_id );
		}
		sitio_cero_setup_update_option( $seed_option, $seed_version );
		return;
	}

	$post_id = sitio_cero_setup_insert_post(
		array(
			'post_type'    => 'participacion_c',
			'post_status'  => 'publish',
			'post_title'   => __( 'Participacion C', 'sitio-cero' ),
			'post_name'    => 'participacion-ciudadana',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	sitio_cero_set_participacion_ciudadana_defaults( (int) $post_id );
	sitio_cero_setup_update_option( $seed_option, $seed_version );
}

function sitio_cero_migrate_participacion_ciudadana_post_type() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__ ) ) {
		return;
	}
	global $wpdb;
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s FOR UPDATE", 'participacion_ciudadana' ) );
	if ( $wpdb->last_error ) {
		throw new RuntimeException( 'legacy_read_failed' );
	}
	foreach ( $ids as $post_id ) {
		$GLOBALS['sitio_cero_setup_context']['posts'][] = (int) $post_id;
	}
	$updated = 0;
	if ( ! empty( $ids ) ) {
		$updated = $wpdb->update( $wpdb->posts, array( 'post_type' => 'participacion_c' ), array( 'post_type' => 'participacion_ciudadana' ), array( '%s' ), array( '%s' ) );
	}
	if ( false === $updated ) {
		throw new RuntimeException( 'legacy_migration_failed' );
	}
	foreach ( $ids as $post_id ) {
		clean_post_cache( (int) $post_id );
	}
	sitio_cero_setup_update_option( 'sitio_cero_participacion_ciudadana_post_type_migrated', '1' );
}

function sitio_cero_migrate_participacion_ciudadana_title() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_migrate_participacion_ciudadana_slug() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_get_default_participacion_ciudadana_meta() {
	return array(
		'hero'       => array(
			'eyebrow' => 'Municipalidad de Concepción',
			'title'   => 'Participación Ciudadana',
			'lead'    => 'Información, documentos y mecanismos para fortalecer la organización social, la transparencia y la participación activa en la comuna.',
			'actions' => array(
				array(
					'label'  => 'Proyecto de Habilitación Normativa: Pedro del Río Zañartu',
					'url'    => 'https://concepcion.cl/proyecto-de-habilitacion-normativa-prz/',
					'target' => '_blank',
					'icon'   => 'folder',
				),
				array(
					'label'  => 'Ordenanza de Participación Ciudadana',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/02/Ordenanza-de-Participación-Ciudadana.pdf',
					'target' => '_blank',
					'icon'   => 'document',
				),
				array(
					'label'  => 'Solicitud Ministro de fe',
					'url'    => 'https://concepcion.cl/formulario-de-solicitud-de-designacion-de-funcionario-municipal-como-ministro-de-fe/',
					'target' => '_blank',
					'icon'   => 'form',
				),
				array(
					'label'  => 'Servicios en Línea',
					'url'    => '#online',
					'target' => '',
					'icon'   => 'screen',
				),
				array(
					'label'  => 'ODS y Sociedad Civil',
					'url'    => 'https://concepcion.cl/ods/',
					'target' => '_blank',
					'icon'   => 'globe',
				),
			),
		),
		'subnav'     => array(
			array(
				'label' => 'Audiencias Públicas',
				'url'   => '#audiencias',
			),
			array(
				'label' => 'Kit Elecciones',
				'url'   => '#kit',
			),
			array(
				'label' => 'Servicios en línea',
				'url'   => '#online',
			),
			array(
				'label' => 'Recursos y documentos',
				'url'   => '#recursos',
			),
			array(
				'label' => 'Mecanismos de participación',
				'url'   => '#mecanismos',
			),
			array(
				'label' => 'CCOSOC',
				'url'   => '#ccosoc',
			),
		),
		'audiencias' => array(
			'kicker' => 'Participación',
			'title'  => 'Audiencias Públicas',
			'body'   => '<p><strong>¿Qué son las Audiencias Públicas?</strong></p>
<p>Las audiencias públicas representarán un medio por el cual el alcalde y el concejo municipal conocerán desde la perspectiva de los propios ciudadanos de las materias que estimen de interés comunal.</p>
<p>Las audiencias públicas podrán ser convocadas por el alcalde o a requerimiento de a lo menos, un tercio del mismo concejo municipal. También podrán ser solicitadas por no menos de cien ciudadanos inscritos en los registros electorales de la comuna.</p>
<p><strong>Nota:</strong> Conoce sobre el procedimiento de solicitud de Audiencia Pública en la Ordenanza de Participación Ciudadana de la comuna de Concepción.</p>',
			'links'  => array(
				array(
					'label'  => 'ACTA AUDIENCIA PÚBLICA Nº 1',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/01/ACTA-AUDIENCIA-PÚBLICA-Nº-1-.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'ACTA AUDIENCIA PUBLICA Nº 2',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/01/ACTA-AUDIENCIA-PUBLICA-Nº-2-2022.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'ACTA AUDIENCIA PUBLICA Nº 3',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/01/ACTA-AUDIENCIA-PUBLICA-Nº-3-2022.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'ACTA AUDIENCIA PÚBLICA Nº 4',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/01/ACTA-AUDIENCIA-PÚBLICA-Nº-4-2022.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Ordenanza de Participación Ciudadana',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/01/Ordenanza-de-Participación-Ciudadana.pdf',
					'target' => '_blank',
				),
			),
		),
		'kit'        => array(
			'kicker' => 'Descargas',
			'title'  => 'Kit Elecciones',
			'items'  => array(
				array(
					'label'  => 'Comunicación de directorio',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2024/05/Comunicación-de-Directorio-Ley-21.146.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Guía proceso eleccionario',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2025/04/02-Actualización-de-Directorio-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Funciones comisión electoral',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2022/05/Comisioìn-Electoral-.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Comunicación fecha de la elección',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2023/09/comunicación-fecha-de-elección.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Ley 19.418, sobre juntas de vecinos y demás organizaciones comunitarias',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2021/09/Ley-19.418-ultima-versión.pdf',
					'target' => '_blank',
				),
				array(
					'label'  => 'Ley 21.146, simplifica el procedimiento de calificación de las elecciones',
					'url'    => 'https://concepcion.cl/wp-content/uploads/2021/09/Ley-21146_27-FEB-2019-2.pdf',
					'target' => '_blank',
				),
			),
		),
		'online'     => array(
			'kicker' => 'Atención digital',
			'title'  => 'Servicios en línea',
			'items'  => array(
				array(
					'label'  => 'Registro Público de Organizaciones Sociales (Elecciones, reclamos, fallos TER), Ley 21.146',
					'url'    => 'https://appl2.smc.cl/orgcomunwebdoc/home/index/concepcion',
					'target' => '_blank',
				),
				array(
					'label'  => 'Ingreso Digital Oficina Partes',
					'url'    => 'https://concepcion.cl/formulario-oficina-de-partes/',
					'target' => '_blank',
				),
				array(
					'label'  => 'Busca tu inscripción en el Registro Civil',
					'url'    => 'https://www.portaltransparencia.cl/PortalPdT/pdtta/-/ta/AK002/OA/PJSFL',
					'target' => '_blank',
				),
				array(
					'label'  => 'Sistema de atención al vecino',
					'url'    => 'http://vecino.concepcion.cl',
					'target' => '_blank',
				),
				array(
					'label'  => 'Consulta Ingresos Oficina Partes',
					'url'    => 'http://sgd.smc.cl/mesa/concepcion.aspx',
					'target' => '_blank',
				),
				array(
					'label'  => 'Formulario Solicitud de copia de estatutos',
					'url'    => 'https://concepcion.cl/formulario-solicitud-de-estatutos/',
					'target' => '_blank',
				),
				array(
					'label'  => 'Solicitud de designación ministro de fe',
					'url'    => 'https://concepcion.cl/formulario-de-solicitud-de-designacion-de-funcionario-municipal-como-ministro-de-fe/',
					'target' => '_blank',
				),
			),
		),
		'recursos'   => array(
			'kicker' => 'Biblioteca',
			'title'  => 'Recursos y documentos',
			'items'  => array(
				array(
					'title'   => 'Kit Digital Dirigente Social',
					'anchor'  => '',
					'content' => '<a class="pc-link" href="https://concepcion.cl/wp-content/uploads/2019/09/Kit-Digital.zip" target="_blank" rel="noopener">Descarga aquí tu Kit Digital</a>',
				),
				array(
					'title'   => 'Audiencia Pública',
					'anchor'  => '',
					'content' => '<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2023/01/Decreto-0008.pdf" target="_blank" rel="noopener">Audiencia n°6</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2023/01/audiencia-5.pdf" target="_blank" rel="noopener">Audiencia n°5</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/09/audiencia-n°4.pdf" target="_blank" rel="noopener">Audiencia n°4</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/09/Dec-949-AUDIENCIA-Nº-1.pdf" target="_blank" rel="noopener">Dec 949 AUDIENCIA Nº 1</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/09/Dec-Nº-632-CONVOCA-AUDIENCIA-PUBLICA-Nº3.pdf" target="_blank" rel="noopener">Dec Nº 632 CONVOCA AUDIENCIA PUBLICA Nº3</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/09/Dec-Nº-845-CONVOCA-A-AUDIENCIA-Nº-4.pdf" target="_blank" rel="noopener">Dec Nº 845 CONVOCA A AUDIENCIA Nº 4</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/09/Dec-Nº442-Audiencia-Pùblica-Nº2.pdf" target="_blank" rel="noopener">Dec Nº442 Audiencia Pública Nº2</a></li>
</ul>',
				),
				array(
					'title'   => 'Guía de trámites personalidad jurídica',
					'anchor'  => '',
					'content' => '<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/01__Constitución_de_Personas_Jurídicas_Ley_19_418_Juntas_de_Vecinos_y_Demás_Organizaciones_Comunitarias.pdf" target="_blank" rel="noopener">Pasos para constituir juntas de vecinos y organizaciones comunitarias</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/03-Modificación-de-Estatutos-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Modificación Estatuto Ley 19.418 (juntas de vecinos y organizaciones comunitarias)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/06-De-la-Disolución-de-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Disolución de Organización Ley 19.418 (juntas de vecinos y organizaciones comunitarias)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/04-Modificación-de-Directorio-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Modificación del Directorio Ley 19.418 (juntas de vecinos y organizaciones comunitarias)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/05-De-la-Constitución-de-Uniones-Comunales-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Constitución Uniones Comunales Ley 19.418</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/07-De-la-Censura-de-Dirigentes-Sociales-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Censura dirigentes sociales Ley 19.418</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/04/08-Otro-Trámites-Personas-Jurídicas-Ley-19.418-Juntas-de-Vecinos-y-Demás-Organizaciones-Comunitarias.pdf" target="_blank" rel="noopener">Otros trámites Ley 19.418</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/08/Modificación-Estatuto-Corpporación-ONG-Asociación-y-Fundación.pdf" target="_blank" rel="noopener">Modificación Estatuto (Corporación ONG, Asociación y Fundación)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/08/Constitucion-de-Organizaciones-regidas-bajo-el-Codigo-Civil.pdf" target="_blank" rel="noopener">Constitución Asociación, Corporaciones, Fundaciones y ONG</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/08/Tenencia-responsable-de-mascotas-1.pdf" target="_blank" rel="noopener">Registro organizaciones promotoras de tenencia responsable de mascotas (Ley Nº 21020)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/08/TRAMITES-LEY-DE-COPROPIEDAD-21.442.pdf" target="_blank" rel="noopener">Trámites de la Ley de Copropiedad N°21.442</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/08/REGLAMENTO-DE-COPROPIEDAD.pdf" target="_blank" rel="noopener">Reglamento de Copropiedad</a></li>
</ul>
<h3>Formato macro tipo, instructivos de participación ciudadana</h3>
<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2024/12/Instructivo-Comunicación-de-Directorio.-ley-21.146.docx" target="_blank" rel="noopener">Instructivo Comunicación de Directorio Ley 21.146</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/COMUNICACIÓN-DE-COMITÉ-DE-ADMINISTRACION-LEY-DE-COPROPIEDAD-INMOBILIARIA3.docx" target="_blank" rel="noopener">Comunicación de comité de administración Ley de Copropiedad Inmobiliaria</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/DOCUMENTOS-PARA-REGISTRO-PJ-PROMOTORAS-DE-TENENCIA-RESPONSABLE-DE-MASCOTAS2.docx" target="_blank" rel="noopener">Documento para registro PJ promotoras de tenencia responsable de mascotas</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/Instructivo-Constitución-de-Corporaciones-y-Fundaciones1.docx" target="_blank" rel="noopener">Instructivo Constitución de Corporaciones y Fundaciones</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2024/12/Instructivo-Modificacion-Directorio-Corporaciones.docx" target="_blank" rel="noopener">Instructivo Modificación Directorio Corporaciones</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2024/12/Instructivo-Modificacion-Estatutos-Ley-Nº-19418.docx" target="_blank" rel="noopener">Instructivo Modificación Estatutos Ley Nº 19.418</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2024/12/Instructivo-Obtención-Personalidad-Jurídica-OO-CC.docx" target="_blank" rel="noopener">Instructivo Obtención Personalidad Jurídica OO CC</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/Instructivo-Otros-Tramites1.docx" target="_blank" rel="noopener">Instructivo Otros Trámites</a></li>
</ul>',
				),
				array(
					'title'   => 'Cartas Ciudadanas',
					'anchor'  => '',
					'content' => '<a class="pc-link" href="https://concepcion.cl/wp-content/uploads/2019/09/carta-ciudadanal-laguna-redonda.pdf" target="_blank" rel="noopener">Carta Ciudadana Laguna Redonda</a>',
				),
				array(
					'title'   => 'Estatutos Tipo',
					'anchor'  => '',
					'content' => '<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/1-ESTATUTOS-JUNTA-DE-VECINOS-.docx" target="_blank" rel="noopener">Estatuto tipo Junta de Vecinos</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/Estatutos_Organización_Comunitaria_3_0.docx" target="_blank" rel="noopener">Estatuto tipo Organización Comunitaria</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/Estatutos_Organización_Comunitaria_CLUB_DE_ADULTO_MAYOR_3_0.docx" target="_blank" rel="noopener">Estatuto tipo Club de Adulto Mayor</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/Estatutos_Organización_Comunitaria_COMITÉ_DE_VIVIENDA_3_0.docx" target="_blank" rel="noopener">Estatuto tipo Comité de Vivienda</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/Estatutos_Organización_Comunitaria_COMITÉ_DE_SEGURIDAD_3_0.docx" target="_blank" rel="noopener">Estatuto tipo Comité de Seguridad</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2025/03/6-Modelo_estatutos_asociacion.doc" target="_blank" rel="noopener">Modelo estatutos asociación (Código Civil)</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2022/06/Modelo_estatutos_centro_de_padres.pdf" target="_blank" rel="noopener">Modelo estatutos Centro de Padres</a></li>
</ul>',
				),
				array(
					'title'   => 'Capacitaciones',
					'anchor'  => '',
					'content' => '<ul class="pc-list">
<li><a href="https://www.concepcion.cl/infobanner/capacitacion-ley-20-500-sobre-asociaciones-y-participacion-ciudadana-en-la-gestion-publica/" target="_blank" rel="noopener">Capacitación Ley 20.500 sobre asociaciones y participación ciudadana en la gestión pública</a></li>
<li><a href="https://www.concepcion.cl/infobanner/capacitacion-codes-16-05-2018/" target="_blank" rel="noopener">Capacitación CODES (16-05-2018)</a></li>
</ul>',
				),
				array(
					'title'   => 'CCOSOC',
					'anchor'  => 'ccosoc',
					'content' => '<p><strong>Fallo Tribunal Electoral Regional Elección Consejeros(as) Consejo Comunal de Organizaciones de la Sociedad Civil Comuna de Concepción.</strong></p>
<p><a class="pc-link" href="https://concepcion.cl/wp-content/uploads/2023/01/8_175-2022_Sentencia.pdf" target="_blank" rel="noopener">Documento</a></p>
<h3>Reglamentos</h3>
<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/REGLAMENTO_01-2014.pdf" target="_blank" rel="noopener">Reglamento Comisiones y Sesiones</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/REGLAMENTO_01-2014.pdf" target="_blank" rel="noopener">Reglamento 01-2014</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/REGLAMENTO_01-2014.pdf" target="_blank" rel="noopener">Reglamento CCOSOC 2018</a></li>
</ul>
<h3>Constitución</h3>
<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/DECRETO-Constitución-CCOSOC-2014-2018.pdf" target="_blank" rel="noopener">DECRETO Constitución CCOSOC 2014-2018</a></li>
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/DECRETO-Constitución-CCOSOC-2018-2022.pdf" target="_blank" rel="noopener">DECRETO Constitución CCOSOC 2018-2022</a></li>
</ul>
<h3>Actas</h3>
<h4>Sesiones 2014-2018</h4>
<h5>Sesiones Extraordinarias</h5>
<ul class="pc-list">
<li><a href="http://ventatuning.webkonce.cl/wp-content/uploads/2019/09/actaextra_01-2016.pdf" target="_blank" rel="noopener">actaextra_01-2016</a></li>
<li><a href="http://ventatuning.webkonce.cl/wp-content/uploads/2019/09/actaextra_01-2017.pdf" target="_blank" rel="noopener">actaextra_01-2017</a></li>
<li><a href="http://ventatuning.webkonce.cl/wp-content/uploads/2019/09/actaextra_02-2017.pdf" target="_blank" rel="noopener">actaextra_02-2017</a></li>
</ul>
<h5>Sesiones Ordinarias</h5>
<ul class="pc-list">
<li><a href="https://concepcion.cl/wp-content/uploads/2019/09/Acta-ord.-constitucion-ccosoc.pdf" target="_blank" rel="noopener">Acta ordinaria constitución CCOSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_ccosoc_01-2015.pdf" target="_blank" rel="noopener">Acta CCOSOC 01-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_ccosoc_02-2015.pdf" target="_blank" rel="noopener">Acta CCOSOC 02-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta-ord.-03-2015.pdf" target="_blank" rel="noopener">Acta ordinaria 03-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta-sesi%C3%B3n-ordinaria-n%C2%BA-04-2015.pdf" target="_blank" rel="noopener">Acta sesión ordinaria Nº 04-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta-sesi%C3%B3-n%C2%BA-05-2015.pdf" target="_blank" rel="noopener">Acta sesión Nº 05-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta.ordinaria-n%C2%BA-06-2015.pdf" target="_blank" rel="noopener">Acta ordinaria Nº 06-2015</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_07-2016.pdf" target="_blank" rel="noopener">Acta 07-2016</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_08-2016.pdf" target="_blank" rel="noopener">Acta 08-2016</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_9-2016.pdf" target="_blank" rel="noopener">Acta 9-2016</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta-09-2016.pdf" target="_blank" rel="noopener">Acta 09-2016</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_10-2016.pdf" target="_blank" rel="noopener">Acta 10-2016</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/actaextra_01-20171.pdf" target="_blank" rel="noopener">Acta extra ordinaria 01-2017</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/acta_12-2017.pdf" target="_blank" rel="noopener">Acta 12-2017</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/actaccosoc_13-2017.pdf" target="_blank" rel="noopener">Acta CCOSOC 13-2017</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/actacosoc_14-2017.pdf" target="_blank" rel="noopener">Acta CCOSOC 14-2017</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/actaextracosoc_03-2017.pdf" target="_blank" rel="noopener">Acta extra CCOSOC 03-2017</a></li>
</ul>
<h3>Comisiones</h3>
<h4>CCOSOC 2014-2018</h4>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/COMISIONES-COSOC.pdf" target="_blank" rel="noopener">Comisiones COSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Comisiones-Ccosoc.pdf" target="_blank" rel="noopener">Comisiones CCOSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/FORMATO-DE-ACTAS.pdf" target="_blank" rel="noopener">Formato de actas</a></li>
</ul>
<h3>Documentos</h3>
<h4>Decretos de Convocatoria 2014-2018</h4>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_403-2014-SEGUNDA-CONVOCATORIA-A-ELECCIONES-DE-ORGANIZACIONES-INTERES-PUBLICO-Y-ASOCIACIONES...pdf" target="_blank" rel="noopener">Decreto Alcaldicio 403-2014 Segunda Convocatoria a elecciones de organizaciones interés público y asociaciones</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_183-2014-convocatoria-elecciones-consejo-de-la-sociedad-civil.pdf" target="_blank" rel="noopener">DA 183-2014 Convocatoria elecciones CCOSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_146-2014.pdf" target="_blank" rel="noopener">Decreto Alcaldicio 146-2014</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_26-2014-convocatoria-elecciones.pdf" target="_blank" rel="noopener">Decreto Alcaldicio 26-2014 convocatoria elecciones</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Decreto-385-paro-del-Registro-Civil.pdf" target="_blank" rel="noopener">Decreto 385 paro del Registro-Civil</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Decreto-1era-convocatoria.pdf" target="_blank" rel="noopener">Decreto 1era convocatoria</a></li>
</ul>
<h4>Decreto tablas de materias</h4>
<h5>Sesión Extraordinaria</h5>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_604-2014-CONVOCATORIA-SESI%C3%93N-EXTRAORDINARIA-N%C2%B01.pdf" target="_blank" rel="noopener">DA 604-2014 Convocatoria sesión extraordinaria Nº1</a></li>
</ul>
<h5>Sesión Ordinaria</h5>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/181204160626_0001.pdf" target="_blank" rel="noopener">Decreto de convocatoria sesión Nº1 CCOSOC</a></li>
</ul>
<h4>Elecciones CCOSOC 2018-2022</h4>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/ORG.-RELEVANTES-PARA-EL-DESARROLLO-ECONOMICO-SOCIAL-Y-CULTURAL-DE-LA-CIUDAD.pdf" target="_blank" rel="noopener">Organizaciones relevantes para el desarrollo económico social y cultural de la ciudad</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/DA_1006-2018.pdf" target="_blank" rel="noopener">Decreto Alcaldicio 1006-2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/CRONOGRAMA-ELECCIONES-CCOSOC-2018.pdf" target="_blank" rel="noopener">Cronograma Elecciones CCOSOC 2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LISTADO-FUNCIONALES-CCOSOC-20181.pdf" target="_blank" rel="noopener">Listado Fundido CCOSOC 2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LISTADO-ORG.-INTERES-PUBLICO-CCOSOC-2018.pdf" target="_blank" rel="noopener">Listado Org Interés Público CCOSOC 2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LISTADO-TERRITORIALES-CCOSOC-2018.pdf" target="_blank" rel="noopener">Listado Territoriales CCOSOC 2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LISTADO-ASOC.-SINDICALES-CCOSOC-2018.pdf" target="_blank" rel="noopener">Listado Asociaciones Sindicales CCOSOC 2018</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LISTADO-CCOSOC-2018.xlsx" target="_blank" rel="noopener">Listado CCOSOC 2018</a></li>
</ul>
<h4>Capacitaciones</h4>
<h5>CCOSOC 2014-2018</h5>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Ley-20.500-y-CCOSOSC.pdf" target="_blank" rel="noopener">Ley 20.500 y CCOSOSC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/PROYECTOS-FNDRcosoc.pdf" target="_blank" rel="noopener">Proyectos FNDR CCOSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Reglamento-del-Consejo-Comunal-de-Organizaciones-de-la-Sociedad-Civil.pdf" target="_blank" rel="noopener">Reglamento del CCOSOC</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LEY-N%C2%B0-20.500.pptx" target="_blank" rel="noopener">LEY N° 20.500</a></li>
</ul>
<h5>CCOSOC 2018-2022</h5>
<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/Presentaci%C3%B3n-Reglamento-COSOC.ppt" target="_blank" rel="noopener">Presentación Reglamento COSOC</a></li>
</ul>',
				),
				array(
					'title'   => 'Mecanismos de Participación',
					'anchor'  => 'mecanismos',
					'content' => '<h3>Consejo de la Sociedad Civil</h3>
<p>Descripción: Será un órgano asesor y colaborador de la municipalidad, el cual tendrá por objetivo asegurar la participación de las organizaciones comunitarias de carácter territorial y funcional y de las organizaciones de interés público de la comuna.</p>
<h4>Requisitos</h4>
<p>a) Tener 18 años de edad, con excepción de los representantes de organizaciones señaladas en la ley Nº 19.418 sobre juntas de vecinos y demás organizaciones comunitarias;</p>
<p>b) Tener un año de afiliación a una organización del estamento, en caso que corresponda, en el momento de la elección;</p>
<p>c) Ser chileno o extranjero avecindado en el país, durante 3 años.</p>
<p>d) No haber sido condenado por delito que merezca pena aflictiva.</p>
<p>Para más información del CCOSOC AQUÍ</p>
<h3>Cabildos Comunales</h3>
<p>Descripción: Instrumento de participación ciudadana, consultiva, convocada por la municipalidad, que tendrá por objeto requerir la opinión de la comunidad en temas de interés local, a los que se podrá invitar a actores relevantes en los temas que se debatirán.</p>
<p>La participación de la comunidad local en los cabildos comunales es voluntaria y sus conclusiones no serán vinculantes para la Municipalidad de Concepción.</p>
<p>Requisitos: Los cabildos comunales serán convocados por el alcalde o por requerimiento de un tercio del concejo municipal. El alcalde iniciará el procedimiento del cabildo, en cualquier época, mediante convocatoria que deberá expedir a lo menos 15 días corridos, antes de la fecha de realización del mismo.</p>
<p>La convocatoria se hará a través de medios escritos de circulación comunal, publicación en la web municipal y/o mediante la disposición de informativos en puntos relevante de la comuna.</p>
<p>Enlace: <a href="https://concepcion.cl/wp-content/uploads/2023/01/Ordenanza-de-Participación-Ciudadana.pdf" target="_blank" rel="noopener">Ordenanza de Participación Ciudadana</a></p>
<h3>Audiencias Públicas</h3>
<p>Descripción: Mecanismo por el cual el alcalde y el concejo municipal conocerán desde la perspectiva de los propios ciudadanos de las materias que estimen de interés comunal.</p>
<p>Las audiencias públicas podrán ser convocadas por el alcalde o a requerimiento de a lo menos, un tercio del mismo concejo municipal.</p>
<p>También podrán ser solicitadas por no menos de cien ciudadanos inscritos en los registros electorales de la comuna.</p>
<p>Requisitos: Para solicitar una audiencia pública se requerirá:</p>
<p>a) Presentar una solicitud escrita identificando, a lo más, a cinco personas que representarán a los requirentes, indicando nombre completo, número de cédula de nacional de identidad, domicilio y firma;</p>
<p>b) Señalar y fundamentar la materia que se someterá a conocimiento del concejo municipal, y</p>
<p>c) Nómina de, a lo menos, cien ciudadanos inscritos en los registros electorales de la comuna, indicando nombre completo, número de cédula de nacional de identidad, domicilio y firma.</p>
<p>Enlace: <a href="https://concepcion.cl/wp-content/uploads/2023/01/Ordenanza-de-Participación-Ciudadana.pdf" target="_blank" rel="noopener">Ordenanza de Participación Ciudadana</a></p>
<h3>Encuestas de opinión, consultas o sondeos</h3>
<p>Descripción: Mecanismo que tiene por objeto explorar y conocer las percepciones, sentimientos y pensamientos de la comunidad local respecto de la gestión municipal y de materias de interés comunal.</p>
<p>No se podrá efectuar ninguna encuesta de opinión, consulta o sondeo dentro de los seis meses anteriores a cualquier elección, ya sea presidencial, parlamentaria o municipal.</p>
<p>Requisitos: La consulta vecinal será convocada, en cualquier época, por la municipalidad. En dicha convocatoria se expresará el objeto de la consulta, así como la fecha y el lugar de su realización por lo menos siete días antes de la fecha establecida.</p>
<p>La convocatoria impresa se colocará en lugares de mayor afluencia y se difundirá en los medios masivos de comunicación local. Las encuestas, consultas o sondeos serán dispuestas mediante un decreto alcaldicio.</p>
<p>Enlace: <a href="https://concepcion.cl/wp-content/uploads/2023/01/Ordenanza-de-Participación-Ciudadana.pdf" target="_blank" rel="noopener">Ordenanza de Participación Ciudadana</a></p>
<h3>Plebiscitos Comunales</h3>
<p>Descripción: Acto mediante el cual se manifiesta la voluntad soberana de la ciudadanía local, mediante su opinión en relación a materias determinadas de interés comunal, que le son consultadas.</p>
<p>Requisitos: Ciudadanos inscritos en los registros electorales de la comuna.</p>
<p>Enlace: <a href="https://concepcion.cl/wp-content/uploads/2023/01/Ordenanza-de-Participación-Ciudadana.pdf" target="_blank" rel="noopener">Ordenanza de Participación Ciudadana</a></p>
<h3>Fondo de Desarrollo Vecinal</h3>
<p>Descripción: Fondo municipal que debe destinarse a brindar apoyo financiero a proyectos específicos de desarrollo comunitario, presentados por las juntas de vecinos y organizaciones funcionales.</p>
<p>Requisitos: Indirecta a través de juntas de vecinos.</p>
<h3>Constitución de Organizaciones Comunitarias como Mecanismos de Participación</h3>
<p>Descripción: Las Organizaciones Comunitarias son entidades de participación de los habitantes de la comuna, a través de ellas, los vecinos pueden hacer llegar a las autoridades distintos proyectos, priorizaciones de intereses comunales, influir en las decisiones de las autoridades, gestionar y/o ejecutar obras y/o proyectos de incidencia en la unidad vecinal o en la comuna entre otras.</p>
<p>Requisitos: La Comunidad local podrá formar, en cualquier época, organizaciones de intereses público, entendiéndose por el solo ministerio de la ley, como este tipo de organizaciones, las de carácter funcional, territorial, e indígenas, asegurándose en general la participación de todo tipo de asociación que tenga por finalidad la agrupación de personas en torno a objetos de intereses común a los asociados, o de afectación de bienes a un fin determinado.</p>
<p>Enlace:</p>
<p><a href="https://concepcion.cl/wp-content/uploads/2021/09/Ley-19.418-ultima-versión.pdf" target="_blank" rel="noopener">Ley 19.418 de Juntas de Vecinos y demás organizaciones Comunitarias</a></p>
<p><a href="https://www.concepcion.cl/wp-content/uploads/2019/02/LEY-N%C2%B0-20.500.pptx" target="_blank" rel="noopener">Ley 20.500 sobre asociaciones y participación ciudadana en la gestión pública</a></p>',
				),
				array(
					'title'   => 'Reglamento FONDEVE',
					'anchor'  => '',
					'content' => '<ul class="pc-list">
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/04/Reglamento-6-del-7-sept.-2001.-FONDEVE.pdf" target="_blank" rel="noopener">Reglamento Nº 6 – 7 sept. 2001</a></li>
<li><a href="https://www.concepcion.cl/wp-content/uploads/2019/04/Reglamento-6Modificacion-FONDEVE-16-Oct-2009.pdf" target="_blank" rel="noopener">Reglamento Nº 4 Modificación – 16 Oct 2009</a></li>
</ul>',
				),
				array(
					'title'   => 'Credencial del Dirigente Social',
					'anchor'  => '',
					'content' => '<a class="pc-link" href="https://www.concepcion.cl/wp-content/uploads/2019/05/convenio-dirigente-nov.2018.pdf" target="_blank" rel="noopener">Convenio</a>',
				),
			),
		),
	);
}

function sitio_cero_get_default_municipalidad_pages() {
	return array(
		array(
			'title'      => __( 'Alcalde', 'sitio-cero' ),
			'slug'       => 'alcalde',
			'menu_order' => 1,
			'content'    => __( 'Ingresa aqui la informacion del alcalde, su mensaje y lineamientos de gestion municipal.', 'sitio-cero' ),
		),
		array(
			'title'      => __( 'Concejo Municipal', 'sitio-cero' ),
			'slug'       => 'concejo-municipal',
			'menu_order' => 2,
			'content'    => __( 'Ingresa aqui la informacion del concejo municipal, integrantes, comisiones y actas.', 'sitio-cero' ),
		),
	);
}

function sitio_cero_get_default_concejo_members() {
	$base_url       = trailingslashit( get_template_directory_uri() ) . 'assets/images/concejo';
	$default_images = array(
		$base_url . '/concejo-01.svg',
		$base_url . '/concejo-02.svg',
		$base_url . '/concejo-03.svg',
		$base_url . '/concejo-04.svg',
		$base_url . '/concejo-05.svg',
		$base_url . '/concejo-06.svg',
		$base_url . '/concejo-07.svg',
		$base_url . '/concejo-08.svg',
		$base_url . '/concejo-09.svg',
		$base_url . '/concejo-10.svg',
	);

	$names = array(
		'José Eduardo Piña Faúndez (Republicano)',
		'Oscar Iván Ramírez Romero (PDC)',
		'Daniel Pacheco Ponce (PSC)',
		'Claudia Arriagada Parra (Igualdad)',
		'Olimpia Fernanda Riveros Ravelo (PCCH)',
		'Andrea del Pilar Estrada Arteaga (Republicano)',
		'Christian Paulsen Garbarino (UDI)',
		'Francisca Collipal Lagos (PSC)',
		'Eric Alexis Riquelme Sanhueza (FA)',
		'Miguel Ángel Berríos Garate (RN)',
	);

	$image_overrides = array(
		1  => $default_images[0],
		2  => 'https://www.pdc.cl/wp-content/uploads/2024/12/OSCAR-RAMIREZ-ROMERO-CONCEJAL-CONCEPCION.png',
		3  => 'https://socialcristiano.cl/wp-content/uploads/2025/03/images.jpg',
		4  => 'https://i1.sndcdn.com/artworks-000059564033-kgmnlg-t1080x1080.jpg',
		5  => 'https://assets.diarioconcepcion.cl/2024/04/pag-5-Olimpia-Riveros-candidata-a-alcaldesa-de-Concepcion-foto-carolina-e1712215694190-850x500.jpg',
		6  => $default_images[5],
		7  => 'https://static.wixstatic.com/media/e9676d_313b71a28e2b4835a7a9f8fd13ede236~mv2.jpg/v1/crop/x_0%2Cy_6%2Cw_718%2Ch_707/fill/w_195%2Ch_192%2Cal_c%2Cq_80%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/CPaulsenfoto_edited.jpg',
		8  => 'https://socialcristiano.cl/wp-content/uploads/2025/03/Francisca-Collipal-e1742306962434.jpeg',
		9  => $default_images[8],
		10 => $default_images[9],
	);

	$members = array();
	foreach ( $names as $index => $name ) {
		$position  = $index + 1;
		$image_url = isset( $image_overrides[ $position ] ) ? $image_overrides[ $position ] : $default_images[ $index ];
		$members[] = array(
			'name'      => $name,
			'email'     => 'concejal' . $position . '@municipio.cl',
			'image_url' => esc_url_raw( $image_url ),
			'facebook'  => '',
			'instagram' => '',
			'x'         => '',
			'whatsapp'  => '',
		);
	}

	return $members;
}

function sitio_cero_seed_default_municipalidad_pages() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'municipalidad', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'municipalidad' ) ) {
		return;
	}

	$seed_version           = '4';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_municipalidad_seeded_version', '' );
	$defaults               = sitio_cero_get_default_municipalidad_pages();
	foreach ( $defaults as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title = isset( $item['title'] ) ? trim( (string) $item['title'] ) : '';
		if ( '' === $title ) {
			continue;
		}

		$slug_source = isset( $item['slug'] ) ? (string) $item['slug'] : $title;
		$slug        = sanitize_title( $slug_source );
		if ( '' === $slug ) {
			$slug = sanitize_title( $title );
		}

		$existing = get_posts(
			array(
				'post_type'      => 'municipalidad',
				'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'name'           => $slug,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		if ( ! empty( $existing ) ) {
			$post_id = (int) $existing[0];
		} else {
			$post_id = sitio_cero_setup_insert_post(
				array(
					'post_type'    => 'municipalidad',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => isset( $item['content'] ) ? (string) $item['content'] : '',
					'menu_order'   => isset( $item['menu_order'] ) ? (int) $item['menu_order'] : 0,
				),
				true
			);
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( (int) $post_id, '_sitio_cero_demo_municipalidad', '1' );

		if ( 'alcalde' === $slug ) {
			$bio_enabled = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_bio_enabled', true );
			if ( '' === $bio_enabled ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_bio_enabled', '1' );
			}

			$bio_title = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_bio_title', true );
			if ( '' === trim( $bio_title ) ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_bio_title', __( 'Mensaje del alcalde', 'sitio-cero' ) );
			}

			$bio_text = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_bio_text', true );
			if ( '' === trim( $bio_text ) ) {
				sitio_cero_setup_update_post_meta(
					(int) $post_id,
					'sitio_cero_municipalidad_bio_text',
					__( 'Este espacio esta pensado para publicar una biografia politica e institucional del alcalde, destacando trayectoria, prioridades y compromiso con la comuna.', 'sitio-cero' )
				);
			}

			$signer_name = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_signer_name', true );
			if ( '' === trim( $signer_name ) ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_signer_name', __( 'Nombre del alcalde', 'sitio-cero' ) );
			}

			$signer_role = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_signer_role', true );
			if ( '' === trim( $signer_role ) ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_signer_role', __( 'Alcalde', 'sitio-cero' ) );
			}
		} elseif ( 'concejo-municipal' === $slug ) {
			$concejo_enabled = (string) get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_concejo_enabled', true );
			if ( '' === $concejo_enabled ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_concejo_enabled', '1' );
			}

			$concejo_members = get_post_meta( (int) $post_id, 'sitio_cero_municipalidad_concejo_members', true );
			$needs_refresh   = false;
			if ( ! is_array( $concejo_members ) || empty( $concejo_members ) ) {
				$needs_refresh = true;
			} else {
				$placeholder_count = 0;
				foreach ( $concejo_members as $member ) {
					$member_name = is_array( $member ) && isset( $member['name'] ) ? trim( (string) $member['name'] ) : '';
					if ( '' === $member_name || preg_match( '/^Concejal\\s+\\d+$/iu', $member_name ) ) {
						$placeholder_count++;
					}
				}
				if ( $placeholder_count === count( $concejo_members ) ) {
					$needs_refresh = true;
				}
			}

			if ( $needs_refresh ) {
				sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_concejo_members', sitio_cero_get_default_concejo_members() );
			} else {
				$has_any_image = false;
				foreach ( $concejo_members as $member ) {
					if ( is_array( $member ) && ! empty( $member['image_url'] ) ) {
						$has_any_image = true;
						break;
					}
				}

				if ( ! $has_any_image ) {
					$defaults        = sitio_cero_get_default_concejo_members();
					$updated_members = array();
					foreach ( $concejo_members as $index => $member ) {
						if ( ! is_array( $member ) ) {
							continue;
						}

						$image_url           = isset( $defaults[ $index ]['image_url'] ) ? (string) $defaults[ $index ]['image_url'] : '';
						$member['image_url'] = '' === trim( (string) ( $member['image_url'] ?? '' ) ) ? $image_url : $member['image_url'];
						$updated_members[]   = $member;
					}

					if ( ! empty( $updated_members ) ) {
						sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_municipalidad_concejo_members', $updated_members );
					}
				}
			}
		}
	}

	sitio_cero_setup_update_option( 'sitio_cero_default_municipalidad_seeded_version', $seed_version );
}

function sitio_cero_flush_municipalidad_rewrite_rules_once() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_seed_default_canal_ciudadano() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'canal_ciudadano', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'canal_ciudadano' ) ) {
		return;
	}

	$seed_version           = '1';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_canal_ciudadano_seeded_version', '' );
	$title                  = __( 'Canal de reportes y emergencias urbanas', 'sitio-cero' );
	$slug                   = sanitize_title( $title );

	$existing = get_posts(
		array(
			'post_type'      => 'canal_ciudadano',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing ) ) {
		$post_id = (int) $existing[0];
	} else {
		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'canal_ciudadano',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => __( 'Si detectas luminarias apagadas, semáforos con falla o situación de riesgo vial, ingresa tu reporte en línea y recibe seguimiento.', 'sitio-cero' ),
				'menu_order'   => 1,
			),
			true
		);
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	sitio_cero_setup_update_post_meta( (int) $post_id, '_sitio_cero_demo_canal_ciudadano', '1' );
	sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_canal_visible', '1' );
	sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_canal_button_label', __( 'Ir a canales de atención', 'sitio-cero' ) );
	sitio_cero_setup_update_post_meta( (int) $post_id, 'sitio_cero_canal_button_url', '#canales' );

	sitio_cero_setup_update_option( 'sitio_cero_default_canal_ciudadano_seeded_version', $seed_version );
}

function sitio_cero_flush_eventos_rewrite_rules_once() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_seed_default_eventos_municipales() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'evento_municipal', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'evento_municipal' ) ) {
		return;
	}

	$seed_version           = '1';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_eventos_seeded_version', '' );
	$existing_items         = get_posts(
		array(
			'post_type'      => 'evento_municipal',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing_items ) ) {
		sitio_cero_setup_update_option( 'sitio_cero_default_eventos_seeded_version', $seed_version );
		return;
	}

	$base_timestamp = (int) current_time( 'timestamp' );
	$defaults       = array(
		array(
			'offset_days' => 6,
			'title'       => __( 'Operativo de limpieza barrial', 'sitio-cero' ),
			'content'     => __( 'Equipo municipal desplegado para retiro de residuos voluminosos y recuperacion de espacios comunes.', 'sitio-cero' ),
			'lugar'       => __( 'Plaza principal de Concepcion', 'sitio-cero' ),
			'hora'        => '09:30',
			'mapa'        => 'https://maps.google.com/?q=Plaza+de+la+Independencia+Concepcion',
		),
		array(
			'offset_days' => 10,
			'title'       => __( 'Feria de servicios municipales', 'sitio-cero' ),
			'content'     => __( 'Atencion en terreno con orientacion de tramites, beneficios sociales y programas comunitarios.', 'sitio-cero' ),
			'lugar'       => __( 'Centro comunitario Lorenzo Arenas', 'sitio-cero' ),
			'hora'        => '11:00',
			'mapa'        => 'https://maps.google.com/?q=Lorenzo+Arenas+Concepcion',
		),
		array(
			'offset_days' => 14,
			'title'       => __( 'Cabildo ciudadano sector norte', 'sitio-cero' ),
			'content'     => __( 'Instancia participativa para levantar propuestas vecinales y priorizar mejoras urbanas del sector.', 'sitio-cero' ),
			'lugar'       => __( 'Sede vecinal sector norte', 'sitio-cero' ),
			'hora'        => '18:30',
			'mapa'        => 'https://maps.google.com/?q=Concepcion+Chile',
		),
	);

	foreach ( $defaults as $index => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title   = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
		$content = isset( $item['content'] ) ? (string) $item['content'] : '';
		if ( '' === $title ) {
			continue;
		}

		$offset_days     = isset( $item['offset_days'] ) ? (int) $item['offset_days'] : 0;
		$event_timestamp = strtotime( '+' . $offset_days . ' days', $base_timestamp );
		if ( false === $event_timestamp ) {
			$event_timestamp = $base_timestamp;
		}
		$event_date = wp_date( 'Y-m-d', $event_timestamp );

		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'evento_municipal',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $content,
				'menu_order'   => (int) $index,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_evento_municipal', '1' );
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_evento_fecha', $event_date );

		$event_time = isset( $item['hora'] ) ? sitio_cero_sanitize_evento_time( $item['hora'] ) : '';
		if ( '' !== $event_time ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_evento_hora', $event_time );
		}

		$place = isset( $item['lugar'] ) ? sanitize_text_field( (string) $item['lugar'] ) : '';
		if ( '' !== $place ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_evento_lugar', $place );
		}

		$map_url = isset( $item['mapa'] ) ? esc_url_raw( (string) $item['mapa'] ) : '';
		if ( '' !== $map_url ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_evento_mapa_url', $map_url );
		}
	}

	sitio_cero_setup_update_option( 'sitio_cero_default_eventos_seeded_version', $seed_version );
}

function sitio_cero_get_or_create_direccion_icon_attachment_id( $icon_key ) {
	$icon_key = sanitize_key( (string) $icon_key );
	if ( '' === $icon_key ) {
		return 0;
	}

	$catalog = sitio_cero_get_direccion_icon_catalog();
	if ( ! isset( $catalog[ $icon_key ] ) || ! is_array( $catalog[ $icon_key ] ) ) {
		return 0;
	}

	$option_key = 'sitio_cero_demo_direccion_icon_' . $icon_key . '_id';
	$cached_id  = (int) get_option( $option_key, 0 );
	if ( $cached_id > 0 && get_post( $cached_id ) instanceof WP_Post ) {
		return $cached_id;
	}

	$file_name = isset( $catalog[ $icon_key ]['file'] ) ? sanitize_file_name( (string) $catalog[ $icon_key ]['file'] ) : '';
	if ( '' === $file_name ) {
		return 0;
	}

	$source_file = get_template_directory() . '/assets/images/direcciones-icons/' . $file_name;
	if ( ! file_exists( $source_file ) ) {
		return 0;
	}

	$file_content = file_get_contents( $source_file );
	if ( false === $file_content || '' === $file_content ) {
		return 0;
	}

	$upload = wp_upload_bits( 'direccion-icono-' . $file_name, null, $file_content );
	if ( ! is_array( $upload ) || ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype         = wp_check_filetype( $upload['file'] );
	$attachment_title = isset( $catalog[ $icon_key ]['title'] ) && is_string( $catalog[ $icon_key ]['title'] )
		? $catalog[ $icon_key ]['title']
		: __( 'Icono direccion municipal', 'sitio-cero' );

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => isset( $filetype['type'] ) && '' !== (string) $filetype['type'] ? $filetype['type'] : 'image/png',
			'post_title'     => sanitize_text_field( $attachment_title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	if ( is_array( $metadata ) ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}

	update_option( $option_key, (int) $attachment_id );
	return (int) $attachment_id;
}

function sitio_cero_get_default_direcciones_municipales_examples() {
	return array(
		array(
			'title'             => __( 'Direccion de Desarrollo Comunitario', 'sitio-cero' ),
			'content'           => '<p>Unidad encargada de programas sociales, apoyo territorial y articulacion con organizaciones comunitarias.</p><p>Atiende consultas de beneficios municipales, derivaciones y acompanamiento social.</p>',
			'director'          => 'Carolina Mendez Rojas',
			'profesion'         => 'Trabajadora social',
			'telefonos'         => array( '+56 41 220 3101', '+56 41 220 3102' ),
			'email'             => 'dideco@municipio.cl',
			'direccion'         => 'Orompello 570, Concepcion',
			'recursos_titulo'   => 'Documentos y archivos de apoyo',
			'documentos_titulo' => 'Documentos oficiales',
			'documentos_html'   => '<p>En este bloque puedes publicar documentos normativos y formularios principales.</p>',
			'archivos_titulo'   => 'Archivos complementarios',
			'archivos_html'     => '<p>Aqui puedes agregar anexos, material de apoyo y recursos embebidos.</p>',
			'documentos'        => array(
				array(
					'label' => 'Guia de programas sociales',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'pdf',
				),
			),
			'archivos'          => array(
				array(
					'label' => 'Ficha de contacto DIDECO',
					'url'   => 'https://concepcion.cl/contacto/',
					'icon'  => 'doc',
				),
			),
			'custom_html'       => '<h3>Canales digitales</h3><p>Tambien puedes gestionar solicitudes por formulario web y mesa de ayuda municipal.</p>',
			'custom_css'        => '{{selector}} h3{color:#0f2343;} {{selector}} p{line-height:1.65;}',
			'icon_key'          => 'dideco',
		),
		array(
			'title'       => __( 'Direccion de Obras Municipales', 'sitio-cero' ),
			'content'     => '<p>Area tecnica responsable de permisos de edificacion, recepciones finales y control normativo urbano.</p>',
			'director'    => 'Mauricio Riquelme Soto',
			'profesion'   => 'Arquitecto',
			'telefonos'   => array( '+56 41 220 4201' ),
			'email'       => 'dom@municipio.cl',
			'direccion'   => 'Caupolican 385, Concepcion',
			'documentos'  => array(
				array(
					'label' => 'Requisitos permisos DOM',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'pdf',
				),
			),
			'archivos'    => array(
				array(
					'label' => 'Formulario solicitud DOM',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'doc',
				),
			),
			'custom_html' => '<div class="dm-note"><strong>Nota:</strong> Revisa requisitos actualizados antes de ingresar tu solicitud.</div>',
			'custom_css'  => '{{selector}} .dm-note{padding:12px 14px;border-radius:10px;background:#edf4ff;border:1px solid #c9d7ee;}',
			'icon_key'    => 'obras',
		),
		array(
			'title'       => __( 'Direccion de Transito y Transporte Publico', 'sitio-cero' ),
			'content'     => '<p>Gestiona licencias de conducir, senalizacion vial, permisos y seguridad del transito comunal.</p>',
			'director'    => 'Andrea Fuentes Herrera',
			'profesion'   => 'Ingeniera en transporte',
			'telefonos'   => array( '+56 41 220 5100', '+56 41 220 5103' ),
			'email'       => 'transito@municipio.cl',
			'direccion'   => 'Anibal Pinto 210, Concepcion',
			'documentos'  => array(
				array(
					'label' => 'Checklist licencia de conducir',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'pdf',
				),
			),
			'archivos'    => array(
				array(
					'label' => 'Formulario renovacion licencia',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'doc',
				),
			),
			'custom_html' => '<p><a href="#">Ver calendario de atencion</a></p>',
			'custom_css'  => '{{selector}} a{font-weight:700;text-decoration:underline;}',
			'icon_key'    => 'transito',
		),
		array(
			'title'       => __( 'Direccion de Medio Ambiente', 'sitio-cero' ),
			'content'     => '<p>Coordina iniciativas de reciclaje, educacion ambiental y gestion sustentable en barrios y establecimientos.</p>',
			'director'    => 'Pablo Araya Saavedra',
			'profesion'   => 'Ingeniero ambiental',
			'telefonos'   => array( '+56 41 220 6201' ),
			'email'       => 'medioambiente@municipio.cl',
			'direccion'   => 'Freire 880, Concepcion',
			'documentos'  => array(
				array(
					'label' => 'Calendario reciclaje comunal',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'pdf',
				),
			),
			'archivos'    => array(
				array(
					'label' => 'Material educativo ambiental',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'img',
				),
			),
			'custom_html' => '<p>Integra material audiovisual y recursos descargables para actividades comunitarias.</p>',
			'custom_css'  => '{{selector}} p{margin-bottom:.6rem;}',
			'icon_key'    => 'medio-ambiente',
		),
		array(
			'title'       => __( 'Direccion de Seguridad Publica', 'sitio-cero' ),
			'content'     => '<p>Implementa planes de prevencion situacional, coordinacion territorial y respuesta comunitaria.</p>',
			'director'    => 'Ricardo Valenzuela Cardenas',
			'profesion'   => 'Administrador publico',
			'telefonos'   => array( '+56 41 220 7300' ),
			'email'       => 'seguridadpublica@municipio.cl',
			'direccion'   => 'Barros Arana 1200, Concepcion',
			'documentos'  => array(
				array(
					'label' => 'Protocolo seguridad barrial',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'pdf',
				),
			),
			'archivos'    => array(
				array(
					'label' => 'Formato reporte vecinal',
					'url'   => 'https://concepcion.cl/',
					'icon'  => 'xls',
				),
			),
			'custom_html' => '<iframe width="560" height="315" src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video informativo" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>',
			'custom_css'  => '{{selector}} iframe{max-width:100%;width:100%;border-radius:12px;}',
			'icon_key'    => 'seguridad',
		),
	);
}

function sitio_cero_seed_default_direcciones_municipales() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'direccion_municipal', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'direccion_municipal' ) ) {
		return;
	}

	$seed_version           = '4';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_direcciones_seeded_version', '' );
	$defaults               = sitio_cero_get_default_direcciones_municipales_examples();

	foreach ( $defaults as $index => $item ) {
		if ( ! is_array( $item ) || ! isset( $item['title'] ) ) {
			continue;
		}

		$title = sanitize_text_field( (string) $item['title'] );
		if ( '' === $title ) {
			continue;
		}

		$slug     = sanitize_title( $title );
		$existing = get_posts(
			array(
				'post_type'      => 'direccion_municipal',
				'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'name'           => $slug,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		if ( ! empty( $existing ) ) {
			$post_id = (int) $existing[0];
		} else {
			$content = isset( $item['content'] ) ? (string) $item['content'] : '';
			$post_id = sitio_cero_setup_insert_post(
				array(
					'post_type'    => 'direccion_municipal',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => $content,
					'menu_order'   => (int) $index + 1,
				),
				true
			);
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_direccion', '1' );

		if ( isset( $item['director'] ) && is_string( $item['director'] ) ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_director', sanitize_text_field( $item['director'] ) );
		}
		if ( isset( $item['profesion'] ) && is_string( $item['profesion'] ) ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_profesion', sanitize_text_field( $item['profesion'] ) );
		}
		if ( isset( $item['telefonos'] ) && is_array( $item['telefonos'] ) ) {
			$phones = array();
			foreach ( $item['telefonos'] as $phone ) {
				$clean_phone = sanitize_text_field( (string) $phone );
				if ( '' !== $clean_phone ) {
					$phones[] = $clean_phone;
				}
			}
			if ( ! empty( $phones ) ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_telefonos', $phones );
			}
		}
		if ( isset( $item['email'] ) && is_string( $item['email'] ) ) {
			$clean_email = sanitize_email( $item['email'] );
			if ( '' !== $clean_email ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_email', $clean_email );
			}
		}
		if ( isset( $item['direccion'] ) && is_string( $item['direccion'] ) ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_direccion', sanitize_text_field( $item['direccion'] ) );
		}

		if ( isset( $item['icon_key'] ) && is_string( $item['icon_key'] ) && ! has_post_thumbnail( $post_id ) ) {
			$icon_attachment_id = absint( get_option( 'sitio_cero_demo_direccion_icon_' . sanitize_key( $item['icon_key'] ) . '_id', 0 ) );
			if ( $icon_attachment_id > 0 ) {
				set_post_thumbnail( $post_id, $icon_attachment_id );
			}
		}

		$recursos_titulo = isset( $item['recursos_titulo'] ) && is_string( $item['recursos_titulo'] )
			? sanitize_text_field( $item['recursos_titulo'] )
			: __( 'Documentos y archivos', 'sitio-cero' );
		if ( '' !== $recursos_titulo ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_recursos_titulo', $recursos_titulo );
		}

		$documentos_titulo = isset( $item['documentos_titulo'] ) && is_string( $item['documentos_titulo'] )
			? sanitize_text_field( $item['documentos_titulo'] )
			: __( 'Documentos', 'sitio-cero' );
		if ( '' !== $documentos_titulo ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_documentos_titulo', $documentos_titulo );
		}

		$archivos_titulo = isset( $item['archivos_titulo'] ) && is_string( $item['archivos_titulo'] )
			? sanitize_text_field( $item['archivos_titulo'] )
			: __( 'Archivos', 'sitio-cero' );
		if ( '' !== $archivos_titulo ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_archivos_titulo', $archivos_titulo );
		}

		if ( isset( $item['documentos_html'] ) && is_string( $item['documentos_html'] ) ) {
			$documentos_html = sitio_cero_sanitize_direccion_html( $item['documentos_html'] );
			if ( '' !== $documentos_html ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_documentos_html', $documentos_html );
			}
		}

		if ( isset( $item['archivos_html'] ) && is_string( $item['archivos_html'] ) ) {
			$archivos_html = sitio_cero_sanitize_direccion_html( $item['archivos_html'] );
			if ( '' !== $archivos_html ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_archivos_html', $archivos_html );
			}
		}

		if ( isset( $item['documentos'] ) && is_array( $item['documentos'] ) && ! empty( $item['documentos'] ) ) {
			$documentos_lines = array();
			foreach ( $item['documentos'] as $doc_item ) {
				if ( ! is_array( $doc_item ) ) {
					continue;
				}
				$label = isset( $doc_item['label'] ) ? sanitize_text_field( (string) $doc_item['label'] ) : '';
				$url   = isset( $doc_item['url'] ) ? esc_url_raw( (string) $doc_item['url'] ) : '';
				$icon  = isset( $doc_item['icon'] ) ? sitio_cero_sanitize_aviso_file_icon( (string) $doc_item['icon'] ) : '';
				if ( '' === $url ) {
					continue;
				}
				$line = '' !== $label ? ( $label . '|' . $url ) : $url;
				if ( '' !== $icon ) {
					$line .= '|' . $icon;
				}
				$documentos_lines[] = $line;
			}
			$documentos_value = sitio_cero_sanitize_aviso_links_textarea( implode( "\n", $documentos_lines ) );
			if ( '' !== $documentos_value ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_documentos', $documentos_value );
			}
		}

		if ( isset( $item['archivos'] ) && is_array( $item['archivos'] ) && ! empty( $item['archivos'] ) ) {
			$archivos_lines = array();
			foreach ( $item['archivos'] as $file_item ) {
				if ( ! is_array( $file_item ) ) {
					continue;
				}
				$label = isset( $file_item['label'] ) ? sanitize_text_field( (string) $file_item['label'] ) : '';
				$url   = isset( $file_item['url'] ) ? esc_url_raw( (string) $file_item['url'] ) : '';
				$icon  = isset( $file_item['icon'] ) ? sitio_cero_sanitize_aviso_file_icon( (string) $file_item['icon'] ) : '';
				if ( '' === $url ) {
					continue;
				}
				$line = '' !== $label ? ( $label . '|' . $url ) : $url;
				if ( '' !== $icon ) {
					$line .= '|' . $icon;
				}
				$archivos_lines[] = $line;
			}
			$archivos_value = sitio_cero_sanitize_aviso_links_textarea( implode( "\n", $archivos_lines ) );
			if ( '' !== $archivos_value ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_archivos', $archivos_value );
			}
		}

		sitio_cero_setup_delete_post_meta( $post_id, 'sitio_cero_direccion_acordeon_items' );
		if ( isset( $item['custom_html'] ) && is_string( $item['custom_html'] ) ) {
			$clean_html = sitio_cero_sanitize_direccion_html( $item['custom_html'] );
			if ( '' !== $clean_html ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_custom_html', $clean_html );
			}
		}
		if ( isset( $item['custom_css'] ) && is_string( $item['custom_css'] ) ) {
			$clean_css = function_exists( 'sitio_cero_sanitize_tramite_custom_css' )
				? sitio_cero_sanitize_tramite_custom_css( $item['custom_css'] )
				: trim( (string) wp_kses( (string) $item['custom_css'], array() ) );
			if ( '' !== $clean_css ) {
				sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_direccion_custom_css', $clean_css );
			}
		}
	}

	sitio_cero_setup_update_option( 'sitio_cero_default_direcciones_seeded_version', $seed_version );
}

function sitio_cero_get_or_create_demo_noticia_image_id() {
	$cached_id = (int) get_option( 'sitio_cero_demo_noticia_image_id', 0 );
	if ( $cached_id > 0 && get_post( $cached_id ) instanceof WP_Post ) {
		return $cached_id;
	}

	$source_file = get_template_directory() . '/assets/images/logo-concepcion-2025.png';
	if ( ! file_exists( $source_file ) ) {
		return 0;
	}

	$upload = wp_upload_bits(
		'noticia-ejemplo-concepcion.png',
		null,
		file_get_contents( $source_file )
	);

	if ( ! is_array( $upload ) || ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$filetype      = wp_check_filetype( $upload['file'] );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => isset( $filetype['type'] ) ? $filetype['type'] : 'image/png',
			'post_title'     => __( 'Imagen de ejemplo para noticias', 'sitio-cero' ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	if ( is_array( $metadata ) ) {
		wp_update_attachment_metadata( $attachment_id, $metadata );
	}

	update_option( 'sitio_cero_demo_noticia_image_id', (int) $attachment_id );
	return (int) $attachment_id;
}

function sitio_cero_seed_demo_noticias() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'noticia', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'noticia' ) || ! taxonomy_exists( 'categoria_noticia' ) ) {
		return;
	}

	$already_seeded = get_option( 'sitio_cero_demo_noticias_seeded', '0' );
	$existing_demo  = get_posts(
		array(
			'post_type'      => 'noticia',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_sitio_cero_demo_noticia',
			'meta_value'     => '1',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing_demo ) ) {
		sitio_cero_setup_update_option( 'sitio_cero_demo_noticias_seeded', '1' );
		return;
	}

	$term = get_term_by( 'slug', 'noticias', 'categoria_noticia' );
	if ( ! $term instanceof WP_Term ) {
		$term_result = sitio_cero_setup_insert_term(
			__( 'Noticias', 'sitio-cero' ),
			'categoria_noticia',
			array( 'slug' => 'noticias' )
		);
		if ( ! is_wp_error( $term_result ) && is_array( $term_result ) && isset( $term_result['term_id'] ) ) {
			$term = get_term( (int) $term_result['term_id'], 'categoria_noticia' );
		}
	}

	$term_id           = $term instanceof WP_Term ? (int) $term->term_id : 0;
	$featured_image_id = 0;

	$items = array(
		array(
			'title'   => __( 'Concepcion refuerza plan preventivo de incendios urbanos', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: equipos municipales y Senapred activan patrullajes y puntos de abastecimiento.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. Se informa el despliegue coordinado de cuadrillas, monitoreo de zonas de riesgo y campañas de autocuidado en barrios de Concepcion, dentro de un plan de alcance nacional para temporada de altas temperaturas.', 'sitio-cero' ),
		),
		array(
			'title'   => __( 'Nueva agenda de seguridad publica integra apoyo regional en Concepcion', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: autoridades anuncian medidas de vigilancia y recuperacion de espacios.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. El municipio presenta una agenda de seguridad con enfoque preventivo, trabajo comunitario y coordinacion con instituciones regionales para fortalecer la convivencia y el uso seguro del espacio publico.', 'sitio-cero' ),
		),
		array(
			'title'   => __( 'Concepcion inicia programa nacional de empleo juvenil en servicios locales', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: se abren cupos de capacitacion y practica para jovenes de la comuna.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. El plan considera formacion en competencias digitales, atencion ciudadana y apoyo a proyectos locales, con foco en insercion laboral y acompanamiento durante los primeros meses.', 'sitio-cero' ),
		),
		array(
			'title'   => __( 'Obras de movilidad sustentable conectaran ejes estrategicos de Concepcion', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: nuevo trazado prioriza transporte publico, ciclovias y accesibilidad universal.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. El proyecto incorpora mejoras de veredas, cruces seguros, paraderos y senaletica, alineado con lineamientos nacionales de ciudades sostenibles y reduccion de tiempos de traslado.', 'sitio-cero' ),
		),
		array(
			'title'   => __( 'Concepcion amplifica red cultural con actividades abiertas en toda la comuna', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: cartelera incluye musica, patrimonio, lectura y talleres familiares.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. La programacion busca descentralizar el acceso cultural y activar espacios barriales mediante alianzas con organizaciones comunitarias y actores del ecosistema creativo local.', 'sitio-cero' ),
		),
		array(
			'title'   => __( 'Plan comunal de salud preventiva suma operativos territoriales en Concepcion', 'sitio-cero' ),
			'excerpt' => __( 'Noticia de ejemplo: se refuerzan controles, orientacion y vacunacion en distintos sectores.', 'sitio-cero' ),
			'content' => __( 'Contenido de referencia para maquetacion. El despliegue considera atencion primaria en terreno, educacion para el autocuidado y derivaciones oportunas, en coordinacion con la red publica de salud y equipos de apoyo comunitario.', 'sitio-cero' ),
		),
	);

	foreach ( $items as $index => $item ) {
		$timestamp = strtotime( '-' . (int) $index . ' days 09:00:00' );
		if ( false === $timestamp ) {
			$timestamp = time();
		}

		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'     => 'noticia',
				'post_status'   => 'publish',
				'post_title'    => $item['title'],
				'post_excerpt'  => $item['excerpt'],
				'post_content'  => $item['content'],
				'post_date'     => gmdate( 'Y-m-d H:i:s', $timestamp + (int) ( get_option( 'gmt_offset', 0 ) * HOUR_IN_SECONDS ) ),
				'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $timestamp ),
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_noticia', '1' );

		if ( $term_id > 0 ) {
			sitio_cero_setup_set_object_terms( $post_id, array( $term_id ), 'categoria_noticia', false );
		}

		if ( $featured_image_id > 0 ) {
			set_post_thumbnail( $post_id, $featured_image_id );
		}
	}

	sitio_cero_setup_update_option( 'sitio_cero_demo_noticias_seeded', '1' );
}

function sitio_cero_normalize_demo_noticias() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_get_default_aviso_examples() {
	return array(
		array(
			'title'     => __( 'Aviso: mantenimiento nocturno en avenida principal', 'sitio-cero' ),
			'excerpt'   => __( 'Habra ajustes operativos entre las 22:00 y 05:00 hrs durante esta semana.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-01/1400/760',
		),
		array(
			'title'     => __( 'Aviso: operativo barrial de retiro de enseres', 'sitio-cero' ),
			'excerpt'   => __( 'Revisa puntos habilitados y horarios para retiro de residuos voluminosos.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-02/1400/760',
		),
		array(
			'title'     => __( 'Aviso: campaña comunal de reciclaje puerta a puerta', 'sitio-cero' ),
			'excerpt'   => __( 'Nueva ruta semanal para plastico, carton y vidrio en sectores priorizados.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-03/1400/760',
		),
		array(
			'title'     => __( 'Aviso: agenda de servicios municipales en terreno', 'sitio-cero' ),
			'excerpt'   => __( 'Atencion ciudadana y orientacion de tramites en distintos barrios.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-04/1400/760',
		),
		array(
			'title'     => __( 'Aviso: trabajos de conservacion en plazas y areas verdes', 'sitio-cero' ),
			'excerpt'   => __( 'Intervenciones programadas para mejorar espacios de recreacion comunitaria.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-05/1400/760',
		),
		array(
			'title'     => __( 'Aviso: jornada especial de salud preventiva comunal', 'sitio-cero' ),
			'excerpt'   => __( 'Controles y orientacion gratuita en puntos territoriales definidos.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-06/1400/760',
		),
		array(
			'title'     => __( 'Aviso: actualizacion de rutas de transporte local', 'sitio-cero' ),
			'excerpt'   => __( 'Cambios temporales por mejoras viales en tramos estrategicos.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-07/1400/760',
		),
		array(
			'title'     => __( 'Aviso: convocatoria cultural abierta para organizaciones', 'sitio-cero' ),
			'excerpt'   => __( 'Postula actividades para la cartelera comunal del proximo mes.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-08/1400/760',
		),
		array(
			'title'     => __( 'Aviso: plan de seguridad vial en entornos escolares', 'sitio-cero' ),
			'excerpt'   => __( 'Refuerzo de cruces, senaletica y apoyo preventivo en horarios punta.', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-aviso-09/1400/760',
		),
	);
}

function sitio_cero_seed_default_avisos() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'aviso', '' ) ) {
		return;
	}

	foreach ( sitio_cero_get_default_aviso_examples() as $index => $item ) {
		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'aviso',
				'post_title'   => sanitize_text_field( $item['title'] ),
				'post_excerpt' => isset( $item['excerpt'] ) ? sanitize_text_field( $item['excerpt'] ) : '',
				'menu_order'   => $index + 1,
			),
			true
		);
		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_aviso', '1' );
		if ( ! empty( $item['image_url'] ) ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_aviso_image_url', esc_url_raw( $item['image_url'] ) );
		}
	}
	sitio_cero_setup_update_option( 'sitio_cero_default_avisos_seeded_version', '2' );
}

function sitio_cero_get_default_aviso_grilla_examples() {
	return array(
		array(
			'title'     => __( 'Grilla: servicios municipales 01', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-01/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 02', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-02/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 03', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-03/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 04', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-04/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 05', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-05/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 06', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-06/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 07', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-07/1400/900',
		),
		array(
			'title'     => __( 'Grilla: servicios municipales 08', 'sitio-cero' ),
			'image_url' => 'https://picsum.photos/seed/concepcion-grid-08/1400/900',
		),
	);
}

function sitio_cero_seed_default_aviso_grilla() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'aviso_grilla', '' ) ) {
		return;
	}

	foreach ( sitio_cero_get_default_aviso_grilla_examples() as $index => $item ) {
		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'aviso_grilla',
				'post_title'   => sanitize_text_field( $item['title'] ),
				'post_excerpt' => isset( $item['excerpt'] ) ? sanitize_text_field( $item['excerpt'] ) : '',
				'menu_order'   => $index + 1,
			),
			true
		);
		sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_aviso_grilla', '1' );
		if ( ! empty( $item['image_url'] ) ) {
			sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_aviso_grilla_image_url', esc_url_raw( $item['image_url'] ) );
		}
	}
	sitio_cero_setup_update_option( 'sitio_cero_default_aviso_grilla_seeded_version', '1' );
}

function sitio_cero_get_hero_info_default_items() {
	return array(
		array(
			'label' => __( 'Alcalde de Santiago', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Seguridad', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Juzgados', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Emergencias', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Vacunas', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Concejo Municipal', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Plan Regulador', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Bus Vecinal', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Mascotas', 'sitio-cero' ),
			'url'   => '#',
		),
		array(
			'label' => __( 'Aseo', 'sitio-cero' ),
			'url'   => '#',
		),
	);
}

function sitio_cero_get_tramites_hero_default_items() {
	return array(
		array(
			'label'     => __( 'Permiso de circulación', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Permiso de circulación', 'sitio-cero' ) ),
			'icon'      => 'leaf',
			'menu_icon' => 'directions_car',
		),
		array(
			'label'     => __( 'Patentes comerciales', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Patentes comerciales', 'sitio-cero' ) ),
			'icon'      => 'camera',
			'menu_icon' => 'storefront',
		),
		array(
			'label'     => __( 'Licencias de conducir', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Licencias de conducir', 'sitio-cero' ) ),
			'icon'      => 'id_card',
			'menu_icon' => 'badge',
		),
		array(
			'label'     => __( 'Permisos de obras', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Permisos de obras', 'sitio-cero' ) ),
			'icon'      => 'document',
			'menu_icon' => 'construction',
		),
		array(
			'label'     => __( 'Aseo y residuos', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Aseo y residuos', 'sitio-cero' ) ),
			'icon'      => 'truck',
			'menu_icon' => 'cleaning_services',
		),
		array(
			'label'     => __( 'Subsidios y beneficios', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Subsidios y beneficios', 'sitio-cero' ) ),
			'icon'      => 'people',
			'menu_icon' => 'volunteer_activism',
		),
		array(
			'label'     => __( 'Transparencia', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Transparencia', 'sitio-cero' ) ),
			'icon'      => 'star',
			'menu_icon' => 'policy',
		),
		array(
			'label'     => __( 'Atención ciudadana', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Atención ciudadana', 'sitio-cero' ) ),
			'icon'      => 'pin',
			'menu_icon' => 'support_agent',
		),
	);
}

function sitio_cero_get_tramites_grid_default_items() {
	return array(
		array(
			'label'     => __( 'Pagos en línea', 'sitio-cero' ),
			'subtitle'  => __( 'Patentes, multas y más', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Pagos en línea', 'sitio-cero' ) ),
			'icon'      => 'payment',
			'menu_icon' => 'payments',
			'classes'   => array( 'tramites-card--gold' ),
		),
		array(
			'label'     => __( 'Ordenanzas municipales', 'sitio-cero' ),
			'subtitle'  => __( 'Normativa vigente', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Ordenanzas municipales', 'sitio-cero' ) ),
			'icon'      => 'layers',
			'menu_icon' => 'gavel',
			'classes'   => array( 'tramites-card--navy' ),
		),
		array(
			'label'     => __( 'Planes y políticas comunales', 'sitio-cero' ),
			'subtitle'  => __( 'Documentos estratégicos', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Planes y políticas comunales', 'sitio-cero' ) ),
			'icon'      => 'document',
			'menu_icon' => 'description',
			'classes'   => array( 'tramites-card--rust' ),
		),
		array(
			'label'     => __( 'Licencias de conducir', 'sitio-cero' ),
			'subtitle'  => __( 'Trámites y renovaciones', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Licencias de conducir', 'sitio-cero' ) ),
			'icon'      => 'id_card',
			'menu_icon' => 'badge',
			'classes'   => array( 'tramites-card--blue' ),
		),
		array(
			'label'     => __( 'Programas sociales', 'sitio-cero' ),
			'subtitle'  => __( 'Beneficios y postulaciones', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Programas sociales', 'sitio-cero' ) ),
			'icon'      => 'social',
			'menu_icon' => 'volunteer_activism',
			'classes'   => array( 'tramites-card--orange' ),
		),
		array(
			'label'     => __( 'Publicaciones municipales', 'sitio-cero' ),
			'subtitle'  => __( 'Memorias, boletines e informes', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Publicaciones municipales', 'sitio-cero' ) ),
			'icon'      => 'publications',
			'menu_icon' => 'library_books',
			'classes'   => array( 'tramites-card--ink' ),
		),
		array(
			'label'     => __( 'Retiro residuos domiciliarios', 'sitio-cero' ),
			'subtitle'  => __( 'Calendario y zonas', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Retiro residuos domiciliarios', 'sitio-cero' ) ),
			'icon'      => 'truck',
			'menu_icon' => 'delete_sweep',
			'classes'   => array( 'tramites-card--slate' ),
		),
		array(
			'label'     => __( 'Ofertas laborales', 'sitio-cero' ),
			'subtitle'  => __( 'Empleos y convocatorias', 'sitio-cero' ),
			'url'       => get_search_link( __( 'Ofertas laborales', 'sitio-cero' ) ),
			'icon'      => 'jobs',
			'menu_icon' => 'business',
			'classes'   => array( 'tramites-card--green' ),
		),
	);
}

function sitio_cero_seed_tramites_hero_menu_once() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, '', 'tramites_hero' ) ) {
		return;
	}

	$seed_option = 'sitio_cero_tramites_hero_menu_seeded';
	if ( ! function_exists( 'has_nav_menu' ) || ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	if ( has_nav_menu( 'tramites_hero' ) ) {
		sitio_cero_setup_update_option( $seed_option, '1' );
		return;
	}

	$menu_name   = __( 'Menu Trámites - Hero', 'sitio-cero' );
	$menu_object = wp_get_nav_menu_object( $menu_name );
	$menu_id     = $menu_object && isset( $menu_object->term_id ) ? (int) $menu_object->term_id : 0;

	if ( $menu_id <= 0 ) {
		$created_menu_id = sitio_cero_setup_create_nav_menu( $menu_name );
		if ( is_wp_error( $created_menu_id ) || (int) $created_menu_id <= 0 ) {
			return;
		}
		$menu_id = (int) $created_menu_id;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( empty( $existing_items ) ) {
		$default_items = sitio_cero_get_tramites_hero_default_items();
		foreach ( $default_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$item_label = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
			$item_url   = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
			if ( '' === $item_label || '' === $item_url ) {
				continue;
			}

			$menu_item_id = sitio_cero_setup_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item_label,
					'menu-item-type'   => 'custom',
					'menu-item-url'    => $item_url,
					'menu-item-status' => 'publish',
				)
			);

			if ( ! is_wp_error( $menu_item_id ) && (int) $menu_item_id > 0 ) {
				$menu_icon = isset( $item['menu_icon'] ) ? sitio_cero_sanitize_google_menu_icon_name( (string) $item['menu_icon'] ) : '';
				if ( '' !== $menu_icon ) {
					sitio_cero_setup_update_post_meta( (int) $menu_item_id, '_sitio_cero_menu_icon', 'google:' . $menu_icon );
				}
			}
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	$locations['tramites_hero'] = $menu_id;
	sitio_cero_setup_set_theme_mod( 'nav_menu_locations', $locations );

	sitio_cero_setup_update_option( $seed_option, '1' );
}

function sitio_cero_seed_tramites_grid_menu_once() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, '', 'tramites_grid' ) ) {
		return;
	}

	$seed_option = 'sitio_cero_tramites_grid_menu_seeded';
	if ( ! function_exists( 'has_nav_menu' ) || ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	if ( has_nav_menu( 'tramites_grid' ) ) {
		sitio_cero_setup_update_option( $seed_option, '1' );
		return;
	}

	$menu_name   = __( 'Menu Trámites - Grilla', 'sitio-cero' );
	$menu_object = wp_get_nav_menu_object( $menu_name );
	$menu_id     = $menu_object && isset( $menu_object->term_id ) ? (int) $menu_object->term_id : 0;

	if ( $menu_id <= 0 ) {
		$created_menu_id = sitio_cero_setup_create_nav_menu( $menu_name );
		if ( is_wp_error( $created_menu_id ) || (int) $created_menu_id <= 0 ) {
			return;
		}
		$menu_id = (int) $created_menu_id;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	if ( empty( $existing_items ) ) {
		$default_items = sitio_cero_get_tramites_grid_default_items();
		foreach ( $default_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$item_label   = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
			$item_url     = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
			$item_desc    = isset( $item['subtitle'] ) ? sanitize_text_field( (string) $item['subtitle'] ) : '';
			$item_classes = '';
			if ( isset( $item['classes'] ) && is_array( $item['classes'] ) ) {
				$item_classes = implode( ' ', array_filter( array_map( 'sanitize_html_class', $item['classes'] ) ) );
			}

			if ( '' === $item_label || '' === $item_url ) {
				continue;
			}

			$menu_item_args = array(
				'menu-item-title'  => $item_label,
				'menu-item-type'   => 'custom',
				'menu-item-url'    => $item_url,
				'menu-item-status' => 'publish',
			);
			if ( '' !== $item_desc ) {
				$menu_item_args['menu-item-description'] = $item_desc;
			}
			if ( '' !== $item_classes ) {
				$menu_item_args['menu-item-classes'] = $item_classes;
			}

			$menu_item_id = sitio_cero_setup_update_nav_menu_item( $menu_id, 0, $menu_item_args );
			if ( ! is_wp_error( $menu_item_id ) && (int) $menu_item_id > 0 ) {
				$menu_icon = isset( $item['menu_icon'] ) ? sitio_cero_sanitize_google_menu_icon_name( (string) $item['menu_icon'] ) : '';
				if ( '' !== $menu_icon ) {
					sitio_cero_setup_update_post_meta( (int) $menu_item_id, '_sitio_cero_menu_icon', 'google:' . $menu_icon );
				}
			}
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( ! is_array( $locations ) ) {
		$locations = array();
	}
	$locations['tramites_grid'] = $menu_id;
	sitio_cero_setup_set_theme_mod( 'nav_menu_locations', $locations );

	sitio_cero_setup_update_option( $seed_option, '1' );
}

function sitio_cero_seed_default_lamina() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'lamina_hero', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'lamina_hero' ) ) {
		return;
	}

	$already_seeded  = get_option( 'sitio_cero_default_lamina_seeded', '0' );
	$existing_lamina = get_posts(
		array(
			'post_type'      => 'lamina_hero',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing_lamina ) ) {
		sitio_cero_setup_update_option( 'sitio_cero_default_lamina_seeded', '1' );
		return;
	}

	$post_id = sitio_cero_setup_insert_post(
		array(
			'post_type'    => 'lamina_hero',
			'post_status'  => 'publish',
			'post_title'   => __( 'Lamina de ejemplo: Programa de limpieza comunal', 'sitio-cero' ),
			'post_excerpt' => __( 'Revisa operativos de retiro de residuos, puntos limpios y calendario de intervencion por sectores de la comuna.', 'sitio-cero' ),
			'post_content' => __( 'Esta es una lamina de ejemplo para que veas como funciona el slider del hero. Puedes editar este contenido o crear nuevas laminas desde el menu Slide Banner.', 'sitio-cero' ),
			'menu_order'   => 1,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_hero_cta_text', __( 'Conocer operativos', 'sitio-cero' ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_hero_cta_url', '#avisos' );

	sitio_cero_setup_update_option( 'sitio_cero_default_lamina_seeded', '1' );
}

function sitio_cero_flush_plan_regulador_rewrite_rules_once() {
	// Retired: existing editorial content and routes must not be rewritten on visits.
	return new WP_Error( 'automatic_operation_retired', __( 'Esta operación automática fue retirada para conservar el contenido existente.', 'sitio-cero' ) );
}

function sitio_cero_plan_regulador_infer_document_type( $title ) {
	$normalized = remove_accents( (string) $title );
	$normalized = strtolower( $normalized );

	if ( false !== strpos( $normalized, 'diario oficial' ) ) {
		return 'diario-oficial';
	}

	if (
		false !== strpos( $normalized, 'decreto' )
		|| false !== strpos( $normalized, 'dto' )
		|| false !== strpos( $normalized, 'da_' )
		|| false !== strpos( $normalized, 'da ' )
		|| false !== strpos( $normalized, 'd.a.' )
	) {
		return 'decreto';
	}

	if ( false !== strpos( $normalized, 'resolucion' ) || false !== strpos( $normalized, 'res_' ) ) {
		return 'resolucion';
	}

	if ( false !== strpos( $normalized, 'informe' ) || false !== strpos( $normalized, 'oficio' ) || false !== strpos( $normalized, 'ord.' ) ) {
		return 'informe';
	}

	if ( false !== strpos( $normalized, 'memoria' ) ) {
		return 'memoria';
	}

	if (
		false !== strpos( $normalized, 'plano' )
		|| false !== strpos( $normalized, 'lamina' )
		|| false !== strpos( $normalized, 'vialidad' )
		|| false !== strpos( $normalized, 'zonificacion' )
		|| false !== strpos( $normalized, 'perfil' )
	) {
		return 'plano';
	}

	return 'otro';
}

function sitio_cero_plan_regulador_infer_date( $title ) {
	$title = (string) $title;
	if ( preg_match( '/\b(\d{2}[.\/-]\d{2}[.\/-]\d{4})\b/u', $title, $match ) ) {
		return sanitize_text_field( (string) $match[1] );
	}

	if ( preg_match( '/\b(19|20)\d{2}\b/u', $title, $match ) ) {
		return sanitize_text_field( (string) $match[0] );
	}

	return '';
}

function sitio_cero_get_plan_regulador_seed_groups() {
	$groups = array(
		array(
			'title'     => '01 PROMULGACIÓN PRCC sector Ribera Norte DO 2001',
			'year'      => '2001',
			'category'  => 'sector-ribera-norte',
			'documents' => array(
				array(
					'title' => '01 RES-144_GORE_PROMULGA PSRN_DO 07.08.2001',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01-RES-144_GORE_PROMULGA-PSRN_DO-07.08.2001.pdf',
				),
				array(
					'title' => '02 Memoria Explicativa Seccional Ribera Norte 2000',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02-Memoria-Explicativa-Seccional-Ribera-Norte-2000.pdf',
				),
				array(
					'title' => '03 PRCC 2001 L7 sector Ribera Norte Vialidad Estructurante',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/03-PRCC-2001-L7-sector-Ribera-Norte-Vialidad-Estructurante-scaled.jpg',
				),
				array(
					'title' => '04 PRCC 2001 L8 sector Ribera Norte Perfiles Viales',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/04-PRCC-2001-L8-sector-RIbera-Norte-Perfiles-Viales-scaled.jpg',
				),
				array(
					'title' => '05 PRCC 2001 L9 sector Ribera Norte Perfiles Viales',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/05-PRCC-2001-L9-sector-Ribera-Norte-Perfiles-Viales-scaled.jpg',
				),
				array(
					'title' => '06 PRCC 2001 L10 sector Ribera Norte Zonificación',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/06-PRCC-2001-L10-sector-Ribera-Norte-Zonificacion-scaled.jpg',
				),
			),
		),
		array(
			'title'     => '02 PROMULGACIÓN PRCC DO 2004',
			'year'      => '2004',
			'category'  => 'prcc',
			'documents' => array(
				array(
					'title' => '01 DTO-148 22-ABR-2004',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_-DTO-148_22-ABR-2004.pdf',
				),
				array(
					'title' => '02 L 1 Plano Plan Regulador Concepción Lámina PRC 1 Zonificación',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02-L-1-PLANO-PLAN-REGUALDOR-CONCEPCION-LAMINA-PRC-1-ZONIFICACION-scaled.jpg',
				),
				array(
					'title' => '02 L2 Plano Plan Regulador Concepción Lámina PRC 2 Vialidad Estructurante',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02-L2-PLANO-PLAN-REGULADOR-CONCEPCION-LAMINA-PRC-2-VIALIDAD-ESTRUCTURANTE-scaled.jpg',
				),
				array(
					'title' => '03 L 3 Plano Plan Regulador Concepción Lámina PRC 3 Riesgos',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/03-L-3-PLANO-PLAN-REGULADOR-CONCEPCION-LAMINA-PRC-3-RIESGOS-scaled.jpg',
				),
				array(
					'title' => '04 Memoria Explicativa 1 final',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/04-MEMORIA_EXPLICATIVA_1_final.pdf',
				),
				array(
					'title' => '05 Memoria Explicativa 2 final',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/05-MEMORIA_EXPLICATIVA_2_final.pdf',
				),
				array(
					'title' => '06 Memoria Explicativa 3 final',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/06-MEMORIA_EXPLICATIVA_3_final.pdf',
				),
				array(
					'title' => '07 Estudio factibilidad servicios sanitarios',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/07-estudio-factibilida-servicios-sanitarios.pdf',
				),
				array(
					'title' => '08 Certificado 247 ESSBIO',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/08-certificado-247-ESSBIO.pdf',
				),
				array(
					'title' => '09 Estudio demanda vial PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/09-Estudio-demanda-vial-PRCC.pdf',
				),
				array(
					'title' => '10 Resolución Exenta N°314-2000 EIA_COREMA_PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/10-Resolucion-Exenta-N°314-2000-EIA_COREMA_-PRCC.pdf',
				),
			),
		),
		array(
			'title'     => '03 PRIMERA ENMIENDA Y MODIFICACIÓN PRCC 2005',
			'year'      => '2005',
			'category'  => 'enmienda',
			'documents' => array(
				array(
					'title' => '01 DA_78_1° MOD PRCC_DO_23.03.2005',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_78_1°-MOD-PRCC_DO_23.03.2005.pdf',
				),
				array(
					'title' => 'Memoria 1 MOD_ENMIENDA_PRCC_2005',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-1-MOD_ENMIENDA_-PRCC_2005.pdf',
				),
			),
		),
		array(
			'title'     => '04 SEGUNDA MODIFICACIÓN PRCC 2006',
			'year'      => '2006',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01 DA_463_2° MOD.PRCC_DO_05.08.2006',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_463_2°-MOD.PRCC_DO_05.08.2006.pdf',
				),
				array(
					'title' => 'Memoria 2°MOD PRCC2006',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-2°MOD-PRCC2006.pdf',
				),
			),
		),
		array(
			'title'     => '05 PRIMERA MODIFICACIÓN PRCC sector Ribera Norte 2006',
			'year'      => '2006',
			'category'  => 'sector-ribera-norte',
			'documents' => array(
				array(
					'title' => '01_DA_712_1°MOD PSRN_DO_09.08.2006',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_712_1°MOD-PSRN_DO_09.08.2006.pdf',
				),
				array(
					'title' => 'MEMORIA 1° MOD PSRN 2006',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-1°-MOD-PSRN-2006.pdf',
				),
			),
		),
		array(
			'title'     => '06 TERCERA MODIFICACIÓN PRCC febrero 2009',
			'year'      => '2009',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01_DA_78_3° MOD_PRCC_DO_09.02.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_78_3°-MOD_PRCC_DO_09.02.2009.pdf',
				),
				array(
					'title' => 'MEM_3MOD_PRCC_26092008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEM_3MOD_PRCC_26092008.pdf',
				),
			),
		),
		array(
			'title'     => '07 SEGUNDA MODIFICACIÓN PRCC sector Ribera Norte enero 2009',
			'year'      => '2009',
			'category'  => 'sector-ribera-norte',
			'documents' => array(
				array(
					'title' => '01_DA_98_2°MOD. PSRN_DO_09.02.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_98_2°MOD.-PSRN_DO_09.02.2009.pdf',
				),
				array(
					'title' => '02_2° MOD PLAN SECCIONAL RIBERA NORTE LAMINA 7 VIALIDAD ESTRUCTURANTE 2008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02_2°-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-7-VIALIDAD-ESTRUCTURANTE-2008-scaled.jpg',
				),
				array(
					'title' => '03_2° MOD PLAN SECCIONAL RIBERA NORTE LAMINA 8 PERFILES VIALES 2008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/03_2°-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-8-PERFILES-VIALES-2008-scaled.jpg',
				),
				array(
					'title' => '04_2° MOD PLAN SECCIONAL RIBERA NORTE LAMINA 9 PERFILES VIALES 2008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/04_2°-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-9-PERFILES-VIALES-2008-scaled.jpg',
				),
				array(
					'title' => '05_2° MOD PLAN SECCIONAL RIBERA NORTE LAMINA 10 ZONIFICACION 2008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/05_2°-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-10-ZONIFICACION-2008-scaled.jpg',
				),
				array(
					'title' => 'MEM_2MOD_PSRN_26092008',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEM_2MOD_PSRN_26092008.pdf',
				),
			),
		),
		array(
			'title'     => '08 CUARTA MODIFICACIÓN PRCC septiembre 2009',
			'year'      => '2009',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01_DA_1088_4° MOD PRCC_DO_07.10.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_1088_4°-MOD-PRCC_DO_07.10.2009.pdf',
				),
				array(
					'title' => '02 LAMINA PRC 2 VIALIDAD ESTRUCTURANTE 4 MODIFICACION 2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02-LAMINA-PRC-2-VIALIDAD-ESTRUCTURANTE-4-MODIFICACION-2009-scaled.jpg',
				),
				array(
					'title' => '4° mod_PRCC_MEMORIA_07.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/4°-mod_PRCC_MEMORIA_07.2009.pdf',
				),
			),
		),
		array(
			'title'     => '09 TERCERA MODIFICACIÓN PRCC sector Ribera Norte diciembre 2009',
			'year'      => '2009',
			'category'  => 'sector-ribera-norte',
			'documents' => array(
				array(
					'title' => '01_DA_1480_3°MOD PSRN_DO_30.12.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_1480_3°MOD-PSRN_DO_30.12.2009.pdf',
				),
				array(
					'title' => '3 MOD PLAN SECCIONAL RIBERA NORTE LAMINA 7 VIALIDAD ESTRUCTURANTE 2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/3-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-7-VIALIDAD-ESTRUCTURANTE-2009-scaled.jpg',
				),
				array(
					'title' => '3 MOD PLAN SECCIONAL RIBERA NORTE LAMINA 8 PERFILES VIALES 2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/3-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-8-PERFILES-VIALES-2009-scaled.jpg',
				),
				array(
					'title' => '3 MOD PLAN SECCIONAL RIBERA NORTE LAMINA 9 PERFILES VIALES 2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/3-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-8-PERFILES-VIALES-2009-scaled.jpg',
				),
				array(
					'title' => '3 MOD PLAN SECCIONAL RIBERA NORTE LAMINA 10 ZONIFICACION 2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/3-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-8-PERFILES-VIALES-2009-scaled.jpg',
				),
				array(
					'title' => 'MEM_3MOD_PSRN_09.07.2009',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEM_3MOD_PSRN_09.07.2009.pdf',
				),
			),
		),
		array(
			'title'     => '10 CUARTA MODIFICACIÓN PRCC Sector Ribera Norte 2012',
			'year'      => '2012',
			'category'  => 'sector-ribera-norte',
			'documents' => array(
				array(
					'title' => '01_DA_390_4° MOD_PSRN_DO_22.05.2012',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_390_4°-MOD_PSRN_DO_22.05.2012.pdf',
				),
				array(
					'title' => '4 MOD PLAN SECCIONAL RIBERA NORTE LAMINA 10 ZONIFICACIÓN 2012',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/4-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-10-ZONIFICACION-2012.jpg',
				),
				array(
					'title' => '4 MOD PLAN SECCIONAL RIBERA NORTE LAMINA VIALIDAD ESTRUCTURANTE 2012',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/4-MOD-PLAN-SECCIONAL-RIBERA-NORTE-LAMINA-VIALIDAD-ESTRUCTURANTE-2012.jpg',
				),
			),
		),
		array(
			'title'     => '11 DEJA SIN EFECTO DUP / ASIGNA NORMAS ANTIGUAS DUP 2015',
			'year'      => '2015',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01_DA 154 deja sin efecto DUP_DO_28.04.2015',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_-DA-154-deja-sin-efecto-DUP_DO_28.04.2015.pdf',
				),
				array(
					'title' => '02_DA 192 asigna normas DUP caducas_DO_29.05.2015',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02_DA-192-asigna-nomas-DUP-caducas_DO_29.05.2015.pdf',
				),
			),
		),
		array(
			'title'     => '12 SEGUNDA ENMIENDA PRCC sector Ribera Norte 2016',
			'year'      => '2016',
			'category'  => 'enmienda',
			'documents' => array(
				array(
					'title' => '01_DA_135_2° ENMIENDA PRCC sector Ribera Norte_DO_16.06.2016',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA_135_2°-ENMIENDA-PRCC-sector-Ribera-Norte_DO_16.06.2016.pdf',
				),
				array(
					'title' => 'MEMORIA 2 ENMIENDA SECTOR SUR RIBERA',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-2-ENMIENDA-SECTOR-SUR-RIBERA-NORTE_07.01.2016.pdf',
				),
			),
		),
		array(
			'title'     => '13 DECIMOTERCERA MODIFICACIÓN PRCC 2019',
			'year'      => '2019',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01 DA_208_13 MO PRCC DIARIO OFICIAL_DO_03.04.2019',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01-DA_-208_-13-MO-PRCC-DIARIO-OFICIAL_DO_03.04.2019.pdf',
				),
				array(
					'title' => '13 Mod – Lam 7 Vialidad RN',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/13-Mod-Lam-7-Vialidad-RN-scaled.jpg',
				),
				array(
					'title' => '13 Mod – Lam 9 Perfil RN',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/13-Mod-Lam-9-Perfil-RN-scaled.jpg',
				),
				array(
					'title' => '13 Mod – Lam 10 Zonificación RN',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/13-Mod-Lam-10-Zonificacion-RN-scaled.jpg',
				),
				array(
					'title' => '13 Mod – Plano Vialidad PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/13-Mod-Plano-Vialidad-PRCC-scaled.jpg',
				),
				array(
					'title' => '13 Mod – Plano Zonificación PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/13-Mod-Plano-Zonificacion-PRCC-scaled.jpg',
				),
				array(
					'title' => 'Memoria 13° Mod. PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Memoria-13°-Mod.-PRCC.pdf',
				),
			),
		),
		array(
			'title'     => '14 DECIMOCUARTA MODIFICACIÓN PARQUE HUMEDAL PAICAVÍ PRCC 2020',
			'year'      => '2020',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01_DA 756_14°MOD PRCC_DO_23.10.2020',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01_DA-756_-14°MOD-PRCC_DO_23.10.2020.pdf',
				),
				array(
					'title' => 'MEMORIA 14 MODIF PRC según Decreto Alcaldicio N 756 de 2020',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-14-MODIF-PRC-segun-Decreto-Alcaldicio-N-756-de-2020.pdf',
				),
				array(
					'title' => 'Vialidad Lam 02 de 02 - 14 Mod PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Vialidad-Lam-02-de-02-14-Mod-PRCC-scaled.jpg',
				),
				array(
					'title' => 'Zonificación Lam 01 de 02 - 14 Mod PRCC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Zonificacion-Lam-01-de-02-14-Mod-PRCC-scaled.jpg',
				),
			),
		),
		array(
			'title'     => '15 DECIMOQUINTA MODIFICACIÓN PRCC 2021',
			'year'      => '2021',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => '01 DA 494 15° MOD PRCC DO_06.07.2021',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/01-DA-494-15°-MOD-PRCC-DO_06.07.2021.pdf',
				),
				array(
					'title' => '02 MEMORIA 15 MOD DIAGNOSTICO PARTE 1',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/02-MEMORIA-15-MOD-DIAGNOSTICOPARTE-1.pdf',
				),
				array(
					'title' => '03 MEMORIA 15 MOD PLAN PROPUESTO PARTE 2',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/03-MEMORIA-15-MOD-PLAN-PROPUESTO-PARTE-2.pdf',
				),
				array(
					'title' => '04 MEMORIA 15 MOD DESCRIPCIÓN DEL PLAN PARTE 3',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/04-MEMORIA-15-MOD_DESCRIPCION-DEL-PLAN-PARTE-3.pdf',
				),
				array(
					'title' => 'PLANO VIALIDAD 15 MOD',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO-VIALIDAD-15-MOD-scaled.jpg',
				),
				array(
					'title' => 'PLANO ZONIFICACIÓN PRC 15 MOD',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO-ZONIFICACION-PRC-15-MOD-scaled.jpg',
				),
				array(
					'title' => 'PLANO ZONIFICACIÓN SECTOR RN 15 MOD',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO-ZONIFICACION-SECTOR-RN-15-MOD-scaled.jpg',
				),
			),
		),
		array(
			'title'     => '16 DECIMOSEXTA HUMEDAL PICHIMAPU PRCC 2024',
			'year'      => '2024',
			'category'  => 'modificacion',
			'documents' => array(
				array(
					'title' => 'D.A. Nº1280 DE 2024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/D.A.-No1280-DE-2024.pdf',
				),
				array(
					'title' => 'MEMORIA_HU_PICHIMAPU_25072024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA_HU_PICHIMAPU_25072024.pdf',
				),
				array(
					'title' => 'PLANO_PE3-2023 Pichimapu',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO_PE3-2023-Pichimapu.pdf',
				),
				array(
					'title' => 'RES_EJ_18042024_25072024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/RES_EJ_18042024_25072024.pdf',
				),
			),
		),
		array(
			'title'     => '17 DECIMOSÉPTIMA ENMIENDA PRCC 2026',
			'year'      => '2026',
			'category'  => 'enmienda',
			'documents' => array(
				array(
					'title' => '01 DECRETO N°139 SECMUN',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2026/02/01-DECRETO-N°139-SECMUN.pdf',
				),
				array(
					'title' => '02 ACUERDO CONCEJO 0173',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2026/02/02-ACUERDO-CONCEJO-0173.pdf',
				),
				array(
					'title' => '03 17 enmienda MEMORIA CORREGIDA según IT_ver D 22 oct',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2026/02/03-17-enmienda-MEMORIA-CORREGIDA-segun-IT_ver-D-22-oct.pdf',
				),
				array(
					'title' => '04 PRC1 ZONIFICACION 2025',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2026/02/04-PRC1-ZONIFICACION-2025.pdf',
				),
				array(
					'title' => '05 PRC2 VIALIDAD 2025',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2026/02/05-PRC2-VIALIDAD-2025.pdf',
				),
				array(
					'title' => 'Publicación en Diario Oficial',
					'url'   => 'https://www.diariooficial.interior.gob.cl/publicaciones/2026/04/07/44418/04/2788347.pdf',
				),
			),
		),
		array(
			'title'     => 'PLANO DETALLE 1 VÍAS BONILLA Y OTRAS AGOSTO 2018',
			'year'      => '2018',
			'category'  => 'plano-detalle',
			'documents' => array(
				array(
					'title' => '20180629 Memoria Firmada',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/20180629-Memoria-Firmada.pdf',
				),
				array(
					'title' => 'Decreto Nº 893',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Decreto-No-893.pdf',
				),
				array(
					'title' => 'Municipalidad de Concepción Aprueba Plano PL-DET-072018',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MUNICIPALIDAD-DE-CONCEPCION-Aprueba-Plano-PL-DET-072018.pdf',
				),
				array(
					'title' => 'Oficio 1792 informe favorable planos de detalle',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/oficio-1792-informe-favorable-planos-de-detalle.pdf',
				),
				array(
					'title' => 'PLANO_DET_VIAS_BONILLA_NORTE_VIALIDAD',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO_DET_VIAS_BONILLA_NORTE_VIALIDAD.jpg',
				),
				array(
					'title' => 'PLANO_DET_VIAS_BONILLA_NORTE_ZONIFICACION',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO_DET_VIAS_BONILLA_NORTE_ZONIFICACION.jpg',
				),
				array(
					'title' => 'PRC_1_PLANO_DETVIAS_BONILLA_NORTE_DTO-893_22-SEP-2018',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PRC_1_PLANO_DETVIAS_BONILLA_NORTE_DTO-893_22-SEP-2018.pdf',
				),
			),
		),
		array(
			'title'     => 'PLANO DETALLE 2 LO MÉNDEZ JUNIO 2022',
			'year'      => '2022',
			'category'  => 'plano-detalle',
			'documents' => array(
				array(
					'title' => 'Decreto',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/decreto.pdf',
				),
				array(
					'title' => 'Informe Plano de Detalle Lo Méndez firmado KRC',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Informe-Plano-de-Detalle-Lo-Mendez-firmado-KRC.pdf',
				),
				array(
					'title' => 'Ord. N°1299 MINVU it plano Lo Méndez firmado Seremi MINVU',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/Ord.-N°1299-MINVU-it-plano-os-mendez-firmado-seremi-minvu.pdf',
				),
				array(
					'title' => 'PLANO DE DETALLE LO MENDEZ FIRMADO',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO-DE-DETALLE-LO-MENDEZ-FIRMADO-scaled.jpg',
				),
			),
		),
		array(
			'title'     => 'PLANO DETALLE 3 ALEMPARTE JULIO 2022',
			'year'      => '2022',
			'category'  => 'plano-detalle',
			'documents' => array(
				array(
					'title' => 'Acuerdo N°2118-100-2024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/ACUIERDO-N°-2118-100-2024.pdf',
				),
				array(
					'title' => 'Decreto N°660-2024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/DECRETO-N°-660-2024-Copy.pdf',
				),
				array(
					'title' => 'Informe Plano Detalle Alemparte_07072022',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/INFORME-PLANO-DETALLE-ALEMPARTE_07072022.pdf',
				),
				array(
					'title' => 'Ord Nº2808 MINVU aprueba plano detalle Alemparte',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/10/ORD-No-2808-minvu-aprueba-plano-detalle-alemparte.pdf',
				),
				array(
					'title' => 'PD_alemparte',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/10/PD_alemparte.pdf',
				),
			),
		),
		array(
			'title'     => 'PLANO DETALLE 4 TUCAPEL ROL 6900-1 MARZO 2024',
			'year'      => '2024',
			'category'  => 'plano-detalle',
			'documents' => array(
				array(
					'title' => 'Acuerdo Concejo N°2116-100-2024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/ACUERDO-CONCEJO-N°-2116-100-2024.pdf',
				),
				array(
					'title' => 'Decreto Alcaldicio aprueba PD',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/DECRETO-ALCALDICIO-APRUEBA-PD.pdf',
				),
				array(
					'title' => 'Informe favorable Seremi MINVU 6900-1',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/INFORME-FAVORABLE-SEREMI-MINVU-6900-1-1.pdf',
				),
				array(
					'title' => 'Informe Plano Detalle Tucapel 6900-1',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/INFORME-PLANO-DETALLE-TUCAPEL-6900-1.pdf',
				),
				array(
					'title' => 'Plano de Detalle Tucapel 6900-1',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/11/Plano_detalle_tucapel_6900-1.pdf',
				),
			),
		),
		array(
			'title'     => 'PLANO DETALLE 5 TUCAPEL 6900-3 MAYO 2024',
			'year'      => '2024',
			'category'  => 'plano-detalle',
			'documents' => array(
				array(
					'title' => 'Acuerdo Concejo N°2117-100-2024',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/ACUERDO-CONCEJO-N°-2117-100-2024.pdf',
				),
				array(
					'title' => 'Decreto Alcaldicio aprueba PD-1',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/DECRETO-ALCALDICIO-APRUEBA-PD-1.pdf',
				),
				array(
					'title' => 'Informe favorable Seremi MINVU 6900-3',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/INFORME-FAVORABLE-SEREMI-MINVU-6900-3.pdf',
				),
				array(
					'title' => 'Memoria Explicativa Plano Detalle Tucapel 6900-3',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/MEMORIA-EXPLICATIVA-PLANO-DETALLE-TUCAPEL-6900-3.pdf',
				),
				array(
					'title' => 'Plano Detalle Tucapel 6900-3',
					'url'   => 'https://concepcion.cl/wp-content/uploads/2025/09/PLANO-DETALLE-TUCAPEL-6900-3.pdf',
				),
			),
		),
	);

	$normalized = array();
	foreach ( $groups as $group ) {
		if ( ! is_array( $group ) ) {
			continue;
		}

		$documents            = isset( $group['documents'] ) && is_array( $group['documents'] ) ? $group['documents'] : array();
		$normalized_documents = array();

		foreach ( $documents as $document ) {
			if ( ! is_array( $document ) ) {
				continue;
			}

			$title = isset( $document['title'] ) ? sanitize_text_field( (string) $document['title'] ) : '';
			$url   = isset( $document['url'] ) ? esc_url_raw( (string) $document['url'] ) : '';
			if ( '' === $title && '' === $url ) {
				continue;
			}

			$normalized_documents[] = array(
				'title'    => $title,
				'url'      => $url,
				'type'     => sitio_cero_plan_regulador_infer_document_type( $title ),
				'date'     => sitio_cero_plan_regulador_infer_date( $title ),
				'label'    => '',
				'featured' => '',
			);
		}

		if ( empty( $normalized_documents ) ) {
			continue;
		}

		$normalized[] = array(
			'title'       => isset( $group['title'] ) ? sanitize_text_field( (string) $group['title'] ) : '',
			'year'        => isset( $group['year'] ) ? sanitize_text_field( (string) $group['year'] ) : '',
			'category'    => isset( $group['category'] ) ? sanitize_key( (string) $group['category'] ) : '',
			'description' => isset( $group['description'] ) ? sanitize_textarea_field( (string) $group['description'] ) : '',
			'documents'   => $normalized_documents,
		);
	}

	return sitio_cero_sanitize_plan_regulador_document_groups( $normalized );
}

function sitio_cero_seed_plan_regulador_content() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'plan_regulador', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'plan_regulador' ) ) {
		return;
	}

	$seed_version           = '1';
	$already_seeded_version = (string) get_option( 'sitio_cero_plan_regulador_seeded_version', '' );
	$title                  = 'Plan Regulador';
	$slug                   = 'plan-regulador';

	$existing = get_posts(
		array(
			'post_type'      => 'plan_regulador',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing ) ) {
		$post_id = (int) $existing[0];
	} else {
		$post_id = sitio_cero_setup_insert_post(
			array(
				'post_type'    => 'plan_regulador',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_excerpt' => 'Repositorio de instrumentos de planificación territorial del Plan Regulador Comunal de Concepción, incluyendo promulgaciones, modificaciones, enmiendas, planos de detalle y documentos normativos asociados.',
				'post_content' => '<p>Instrumentos de planificación territorial del Plan Regulador Comunal de Concepción.</p>',
			),
			true
		);
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	$post_id = (int) $post_id;

	if ( ! has_excerpt( $post_id ) ) {
		sitio_cero_setup_update_post(
			array(
				'ID'           => $post_id,
				'post_excerpt' => 'Repositorio de instrumentos de planificación territorial del Plan Regulador Comunal de Concepción, incluyendo promulgaciones, modificaciones, enmiendas, planos de detalle y documentos normativos asociados.',
			)
		);
	}

	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_plan_regulador_subtitulo', 'Instrumentos de Planificación Territorial' );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_plan_regulador_bajada', 'Repositorio documental del Plan Regulador Comunal de Concepción.' );

	$groups = sitio_cero_get_plan_regulador_seed_groups();
	if ( ! empty( $groups ) ) {
		sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_plan_regulador_document_groups', $groups );
	}

	sitio_cero_setup_update_option( 'sitio_cero_plan_regulador_seeded_version', $seed_version );
}

function sitio_cero_seed_default_agenda_canal_content() {
	if ( ! sitio_cero_setup_guard( __FUNCTION__, 'agenda_canal', '' ) ) {
		return;
	}

	if ( ! post_type_exists( 'agenda_canal' ) ) {
		return;
	}

	$seed_version           = '1';
	$already_seeded_version = (string) get_option( 'sitio_cero_default_agenda_canal_seeded_version', '' );
	$existing               = get_posts(
		array(
			'post_type'      => 'agenda_canal',
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( ! empty( $existing ) ) {
		sitio_cero_setup_update_option( 'sitio_cero_default_agenda_canal_seeded_version', $seed_version );
		return;
	}

	$post_id = sitio_cero_setup_insert_post(
		array(
			'post_type'   => 'agenda_canal',
			'post_status' => 'publish',
			'post_title'  => __( 'Canales de atención principal', 'sitio-cero' ),
			'menu_order'  => 1,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}

	$post_id = (int) $post_id;

	$channels = array(
		array(
			'icon'        => 'home_pin',
			'title'       => __( 'Presencial', 'sitio-cero' ),
			'description' => __( 'Lunes a viernes, 08:30 a 14:00 hrs. Atención en edificio consistorial.', 'sitio-cero' ),
			'url'         => '',
			'target'      => '_self',
			'visible'     => true,
			'order'       => 10,
		),
		array(
			'icon'        => 'call',
			'title'       => __( 'Telefónico', 'sitio-cero' ),
			'description' => __( '+56 2 3386 8000', 'sitio-cero' ),
			'url'         => 'tel:+56233868000',
			'target'      => '_self',
			'visible'     => true,
			'order'       => 20,
		),
		array(
			'icon'        => 'mail',
			'title'       => __( 'Correo', 'sitio-cero' ),
			'description' => __( 'contacto@municipio.cl', 'sitio-cero' ),
			'url'         => 'mailto:contacto@municipio.cl',
			'target'      => '_self',
			'visible'     => true,
			'order'       => 30,
		),
		array(
			'icon'        => 'language',
			'title'       => __( 'Oficina virtual', 'sitio-cero' ),
			'description' => __( 'Trámites, solicitudes y seguimiento en línea.', 'sitio-cero' ),
			'url'         => home_url( '/oficina-virtual/' ),
			'target'      => '_self',
			'visible'     => true,
			'order'       => 40,
		),
	);

	sitio_cero_setup_update_post_meta( $post_id, '_sitio_cero_demo_agenda_canal', '1' );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_active', '1' );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_block_title', __( 'Canales para resolver tus consultas', 'sitio-cero' ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_block_description', __( 'Elige el canal que más te acomode para recibir orientación municipal.', 'sitio-cero' ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_channels', sitio_cero_sanitize_agenda_channels_rows( $channels ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_label', __( 'Ingresar a oficina virtual', 'sitio-cero' ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_url', esc_url_raw( home_url( '/oficina-virtual/' ) ) );
	sitio_cero_setup_update_post_meta( $post_id, 'sitio_cero_agenda_canal_cta_target', '_self' );

	sitio_cero_setup_update_option( 'sitio_cero_default_agenda_canal_seeded_version', $seed_version );
}
