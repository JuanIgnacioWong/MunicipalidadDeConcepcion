<?php
/**
 * Explicit installation actions and preservation of fields not submitted.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_content_operations() {
	return array(
		'topbar'               => array( 'Barra superior', 'sitio_cero_seed_default_topbar_items', 'topbar_item' ),
		'footer'               => array( 'Columnas del pie', 'sitio_cero_seed_default_footer_columns', 'footer_columna' ),
		'participacion'        => array( 'Participación Ciudadana', 'sitio_cero_seed_default_participacion_ciudadana', 'participacion_c' ),
		'municipalidad'        => array( 'Municipalidad', 'sitio_cero_seed_default_municipalidad_pages', 'municipalidad' ),
		'canal'                => array( 'Canal Ciudadano', 'sitio_cero_seed_default_canal_ciudadano', 'canal_ciudadano' ),
		'eventos'              => array( 'Eventos', 'sitio_cero_seed_default_eventos_municipales', 'evento_municipal' ),
		'direcciones'          => array( 'Direcciones municipales', 'sitio_cero_seed_default_direcciones_municipales', 'direccion_municipal' ),
		'noticias'             => array( 'Noticias de ejemplo', 'sitio_cero_seed_demo_noticias', 'noticia' ),
		'avisos'               => array( 'Avisos de ejemplo', 'sitio_cero_seed_default_avisos', 'aviso' ),
		'grilla'               => array( 'Avisos de grilla', 'sitio_cero_seed_default_aviso_grilla', 'aviso_grilla' ),
		'laminas'              => array( 'Láminas', 'sitio_cero_seed_default_lamina', 'lamina_hero' ),
		'plan'                 => array( 'Plan Regulador', 'sitio_cero_seed_plan_regulador_content', 'plan_regulador' ),
		'agenda'               => array( 'Canales de atención', 'sitio_cero_seed_default_agenda_canal_content', 'agenda_canal' ),
		'menu_principal'       => array( 'Menú principal', 'sitio_cero_seed_primary_menu_once', '', 'primary' ),
		'menu_direcciones'     => array( 'Menú de direcciones', 'sitio_cero_seed_primary_direcciones_mega_once', '', 'primary' ),
		'menu_temas'           => array( 'Menú de temas ciudadanos', 'sitio_cero_seed_temas_ciudadanos_menu_once', '', 'temas_ciudadanos' ),
		'menu_tramites'        => array( 'Menú de trámites destacados', 'sitio_cero_seed_tramites_hero_menu_once', '', 'tramites_hero' ),
		'menu_grilla'          => array( 'Menú de trámites', 'sitio_cero_seed_tramites_grid_menu_once', '', 'tramites_grid' ),
		'migrar_participacion' => array( 'Compatibilidad de Participación Ciudadana', 'sitio_cero_migrate_participacion_ciudadana_post_type', '' ),
		'rutas'                => array( 'Actualizar enlaces internos', 'sitio_cero_setup_rewrite_rules', '' ),
	);
}

function sitio_cero_setup_is_running( $callback = '' ) {
	$context = isset( $GLOBALS['sitio_cero_setup_context'] ) ? $GLOBALS['sitio_cero_setup_context'] : null;
	return is_array( $context ) && current_user_can( 'manage_options' )
		&& ( '' === $callback || $context['callback'] === $callback );
}

function sitio_cero_setup_guard( $callback, $post_type = '', $location = '' ) {
	if ( ! sitio_cero_setup_is_running( $callback ) ) {
		return false;
	}
	if ( '' !== $post_type ) {
		if ( ! post_type_exists( $post_type ) ) {
			throw new RuntimeException( 'post_type_unavailable' );
		}
		$existing = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => array_keys( get_post_stati() ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( $existing ) {
			$GLOBALS['sitio_cero_setup_context']['preserved'] = true;
			return false;
		}
	}
	if ( '' !== $location && has_nav_menu( $location ) ) {
		$GLOBALS['sitio_cero_setup_context']['preserved'] = true;
		return false;
	}
	return true;
}

function sitio_cero_setup_assert_new_post( $post_id ) {
	if ( ! sitio_cero_setup_is_running() || ! in_array( (int) $post_id, $GLOBALS['sitio_cero_setup_context']['posts'], true ) ) {
		throw new RuntimeException( 'existing_content_is_protected' );
	}
}

function sitio_cero_setup_insert_post( $data, $wp_error = true ) {
	if ( ! sitio_cero_setup_is_running() || ! empty( $data['ID'] ) ) {
		throw new RuntimeException( 'invalid_installation_context' );
	}
	$data['post_status'] = 'draft';
	$result              = wp_insert_post( $data, true );
	if ( is_wp_error( $result ) || ! $result ) {
		throw new RuntimeException( 'post_creation_failed' );
	}
	$GLOBALS['sitio_cero_setup_context']['posts'][] = (int) $result;
	return $result;
}

function sitio_cero_setup_update_post( $data ) {
	sitio_cero_setup_assert_new_post( isset( $data['ID'] ) ? $data['ID'] : 0 );
	$data['post_status'] = 'draft';
	$result              = wp_update_post( $data, true );
	if ( is_wp_error( $result ) || ! $result ) {
		throw new RuntimeException( 'post_update_failed' );
	}
	return $result;
}

function sitio_cero_setup_update_post_meta( $post_id, $key, $value ) {
	sitio_cero_setup_assert_new_post( $post_id );
	update_post_meta( $post_id, $key, wp_slash( $value ) );
	if ( ! metadata_exists( 'post', $post_id, $key ) ) {
		throw new RuntimeException( 'metadata_write_failed' );
	}
	if ( get_post_meta( $post_id, $key, true ) !== $value ) {
		// WordPress stores scalar numbers and booleans as strings.
		if ( is_array( $value ) || is_object( $value ) || (string) get_post_meta( $post_id, $key, true ) !== (string) $value ) {
			throw new RuntimeException( 'metadata_write_failed' );
		}
	}
}

function sitio_cero_setup_delete_post_meta( $post_id, $key ) {
	sitio_cero_setup_assert_new_post( $post_id );
	delete_post_meta( $post_id, $key );
	if ( metadata_exists( 'post', $post_id, $key ) ) {
		throw new RuntimeException( 'metadata_delete_failed' );
	}
}

function sitio_cero_setup_update_option( $key, $value ) {
	if ( ! sitio_cero_setup_is_running() ) {
		throw new RuntimeException( 'invalid_installation_context' );
	}
	$GLOBALS['sitio_cero_setup_context']['options'][] = $key;
	update_option( $key, $value, false );
	if ( get_option( $key ) !== $value && ( ! is_scalar( $value ) || (string) get_option( $key ) !== (string) $value ) ) {
		throw new RuntimeException( 'option_write_failed' );
	}
}

function sitio_cero_setup_create_nav_menu( $name ) {
	if ( ! sitio_cero_setup_is_running() ) {
		throw new RuntimeException( 'invalid_installation_context' );
	}
	$result = wp_create_nav_menu( $name );
	if ( is_wp_error( $result ) || ! $result ) {
		throw new RuntimeException( 'menu_creation_failed' );
	}
	$GLOBALS['sitio_cero_setup_context']['terms'][] = (int) $result;
	return $result;
}

function sitio_cero_setup_update_nav_menu_item( $menu_id, $item_id, $data ) {
	if ( ! sitio_cero_setup_is_running() || $item_id ) {
		throw new RuntimeException( 'existing_menu_items_are_protected' );
	}
	$result = wp_update_nav_menu_item( $menu_id, 0, $data );
	if ( is_wp_error( $result ) || ! $result ) {
		throw new RuntimeException( 'menu_item_creation_failed' );
	}
	$GLOBALS['sitio_cero_setup_context']['posts'][] = (int) $result;
	return $result;
}

function sitio_cero_setup_set_theme_mod( $name, $value ) {
	if ( ! sitio_cero_setup_is_running() ) {
		throw new RuntimeException( 'invalid_installation_context' );
	}
	$GLOBALS['sitio_cero_setup_context']['options'][] = 'theme_mods_' . get_option( 'stylesheet' );
	set_theme_mod( $name, $value );
	if ( get_theme_mod( $name ) !== $value ) {
		throw new RuntimeException( 'menu_assignment_failed' );
	}
	$GLOBALS['sitio_cero_setup_context']['configured'] = true;
}

function sitio_cero_setup_insert_term( $name, $taxonomy, $args = array() ) {
	if ( ! sitio_cero_setup_is_running() ) {
		throw new RuntimeException( 'invalid_installation_context' );
	}
	$result = wp_insert_term( $name, $taxonomy, $args );
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( 'term_creation_failed' );
	}
	$GLOBALS['sitio_cero_setup_context']['terms'][] = (int) $result['term_id'];
	return $result;
}

function sitio_cero_setup_set_object_terms( $post_id, $terms, $taxonomy, $append = false ) {
	sitio_cero_setup_assert_new_post( $post_id );
	$result = wp_set_object_terms( $post_id, $terms, $taxonomy, $append );
	if ( is_wp_error( $result ) ) {
		throw new RuntimeException( 'term_assignment_failed' );
	}
	return $result;
}

function sitio_cero_setup_rewrite_rules() {
	if ( ! sitio_cero_setup_is_running( __FUNCTION__ ) ) {
		return new WP_Error( 'explicit_action_required', __( 'Utiliza la herramienta de configuración inicial.', 'sitio-cero' ) );
	}
	$GLOBALS['sitio_cero_setup_context']['options'][] = 'rewrite_rules';
	flush_rewrite_rules( false );
	if ( ! is_array( get_option( 'rewrite_rules' ) ) ) {
		throw new RuntimeException( 'rewrite_update_failed' );
	}
}

function sitio_cero_setup_clear_rollback_caches( $context ) {
	foreach ( array_unique( $context['posts'] ) as $id ) {
		wp_cache_delete( $id, 'posts' );
		wp_cache_delete( $id, 'post_meta' );
	}
	foreach ( array_unique( $context['terms'] ) as $id ) {
		clean_term_cache( $id );
	}
	foreach ( array_unique( $context['options'] ) as $key ) {
		wp_cache_delete( $key, 'options' );
	}
	wp_cache_delete( 'alloptions', 'options' );
	wp_cache_delete( 'notoptions', 'options' );
	if ( function_exists( 'wp_cache_set_posts_last_changed' ) ) {
		wp_cache_set_posts_last_changed();
	}
	if ( function_exists( 'wp_cache_set_terms_last_changed' ) ) {
		wp_cache_set_terms_last_changed();
	}
}

function sitio_cero_run_content_operation( $operation ) {
	global $wpdb;
	$operations = sitio_cero_content_operations();
	if ( ! current_user_can( 'manage_options' ) || ! is_string( $operation ) || ! isset( $operations[ $operation ] ) || sitio_cero_setup_is_running() ) {
		return new WP_Error( 'operation_not_allowed', __( 'La operación no está permitida.', 'sitio-cero' ) );
	}
	$state_key = '_sitio_cero_setup_' . $operation;
	$previous  = get_option( $state_key, array() );
	if ( is_array( $previous ) && isset( $previous['status'], $previous['version'] ) && 'complete' === $previous['status'] && 1 === $previous['version'] ) {
		return $previous;
	}
	// Refuse to run on tables that cannot be rolled back.
	$tables = $wpdb->get_results( 'SHOW TABLE STATUS', ARRAY_A );
	if ( ! $tables ) {
		return new WP_Error( 'storage_unavailable', __( 'No se pudo comprobar la recuperación de datos.', 'sitio-cero' ) );
	}
	foreach ( $tables as $table ) {
		if ( in_array( $table['Name'], array( $wpdb->posts, $wpdb->postmeta, $wpdb->options, $wpdb->terms, $wpdb->term_taxonomy, $wpdb->term_relationships ), true ) && 'InnoDB' !== $table['Engine'] ) {
			return new WP_Error( 'transaction_required', __( 'Esta instalación requiere tablas que permitan recuperar una operación incompleta.', 'sitio-cero' ) );
		}
	}
	$lock_key  = '_sitio_cero_setup_lock';
	$lock_time = time();
	$old_lock  = get_option( $lock_key );
	if ( $old_lock && (int) $old_lock < $lock_time - 300 ) {
		$wpdb->delete(
			$wpdb->options,
			array(
				'option_name'  => $lock_key,
				'option_value' => (string) $old_lock,
			),
			array( '%s', '%s' )
		);
		wp_cache_delete( $lock_key, 'options' );
	}
	if ( ! add_option( $lock_key, $lock_time, '', false ) ) {
		return new WP_Error( 'operation_busy', __( 'Hay otra operación en curso. Inténtalo nuevamente más tarde.', 'sitio-cero' ) );
	}
	update_option(
		$state_key,
		array(
			'version' => 1,
			'status'  => 'running',
		),
		false
	);
	$GLOBALS['sitio_cero_setup_context'] = array(
		'callback'   => $operations[ $operation ][1],
		'posts'      => array(),
		'terms'      => array(),
		'options'    => array( $state_key ),
		'preserved'  => false,
		'configured' => false,
	);
	$started                             = false;
	try {
		if ( false === $wpdb->query( 'START TRANSACTION' ) ) {
			throw new RuntimeException( 'transaction_start_failed' );
		}
		$started = true;
		$result  = call_user_func( $operations[ $operation ][1] );
		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( 'operation_failed' );
		}
		$context = $GLOBALS['sitio_cero_setup_context'];
		if ( ! $context['preserved'] && ! $context['posts'] && ! $context['configured'] && ! in_array( $operation, array( 'migrar_participacion', 'rutas' ), true ) ) {
			throw new RuntimeException( 'operation_prerequisite_missing' );
		}
		$state = array(
			'version'   => 1,
			'status'    => 'complete',
			'created'   => count( $context['posts'] ),
			'preserved' => $context['preserved'],
		);
		sitio_cero_setup_update_option( $state_key, $state );
		if ( false === $wpdb->query( 'COMMIT' ) ) {
			throw new RuntimeException( 'transaction_commit_failed' );
		}
		$started = false;
		return $state;
	} catch ( Throwable $error ) {
		if ( $started ) {
			$wpdb->query( 'ROLLBACK' );
		}
		sitio_cero_setup_clear_rollback_caches( $GLOBALS['sitio_cero_setup_context'] );
		update_option(
			$state_key,
			array(
				'version' => 1,
				'status'  => 'failed',
			),
			false
		);
		return new WP_Error( 'operation_failed', __( 'La operación no se completó. Sus cambios se revirtieron y puedes volver a intentarlo.', 'sitio-cero' ) );
	} finally {
		unset( $GLOBALS['sitio_cero_setup_context'] );
		$wpdb->delete(
			$wpdb->options,
			array(
				'option_name'  => $lock_key,
				'option_value' => (string) $lock_time,
			),
			array( '%s', '%s' )
		);
		wp_cache_delete( $lock_key, 'options' );
	}
}

function sitio_cero_handle_content_operation() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tienes permisos para realizar esta acción.', 'sitio-cero' ), '', array( 'response' => 403 ) );
	}
	$operation = isset( $_POST['operation'] ) && is_string( $_POST['operation'] ) ? sanitize_key( wp_unslash( $_POST['operation'] ) ) : '';
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || ! isset( sitio_cero_content_operations()[ $operation ] ) ) {
		wp_die( esc_html__( 'Solicitud inválida.', 'sitio-cero' ), '', array( 'response' => 400 ) );
	}
	check_admin_referer( 'sitio_cero_content_setup_' . $operation );
	$result = sitio_cero_run_content_operation( $operation );
	$url    = admin_url( 'tools.php?page=sitio-cero-content-setup' );
	if ( is_wp_error( $result ) ) {
		$url = add_query_arg( 'setup_error', $result->get_error_code(), $url );
	}
	wp_safe_redirect( $url );
	exit;
}
add_action( 'admin_post_sitio_cero_content_setup', 'sitio_cero_handle_content_operation' );

function sitio_cero_content_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'Configuración inicial', 'sitio-cero' ) . '</h1>';
	echo '<p>' . esc_html__( 'Los ejemplos nuevos se crean en borrador. Se conserva el contenido existente, incluidos los registros en papelera. Las acciones se ejecutan individualmente.', 'sitio-cero' ) . '</p>';
	if ( isset( $_GET['setup_error'] ) && is_string( $_GET['setup_error'] ) ) {
		$errors = array(
			'operation_busy'       => __( 'Hay otra operación en curso. Inténtalo nuevamente más tarde.', 'sitio-cero' ),
			'transaction_required' => __( 'Esta instalación requiere tablas que permitan recuperar una operación incompleta.', 'sitio-cero' ),
			'storage_unavailable'  => __( 'No se pudo comprobar la recuperación de datos.', 'sitio-cero' ),
			'operation_failed'     => __( 'La operación no se completó. Sus cambios se revirtieron y puedes volver a intentarlo.', 'sitio-cero' ),
		);
		$error  = sanitize_key( wp_unslash( $_GET['setup_error'] ) );
		if ( isset( $errors[ $error ] ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $errors[ $error ] ) . '</p></div>';
		}
	}
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Sección', 'sitio-cero' ) . '</th><th>' . esc_html__( 'Resultado', 'sitio-cero' ) . '</th><th>' . esc_html__( 'Acción', 'sitio-cero' ) . '</th></tr></thead><tbody>';
	foreach ( sitio_cero_content_operations() as $key => $operation ) {
		$state = get_option( '_sitio_cero_setup_' . $key, array() );
		$label = __( 'Sin ejecutar', 'sitio-cero' );
		if ( isset( $state['status'] ) && 'complete' === $state['status'] ) {
			$label = ! empty( $state['preserved'] ) ? __( 'Contenido existente conservado', 'sitio-cero' ) : __( 'Completado', 'sitio-cero' );
		} elseif ( isset( $state['status'] ) && 'failed' === $state['status'] ) {
			$label = __( 'No completado; puedes reintentar', 'sitio-cero' );
		} elseif ( isset( $state['status'] ) && 'running' === $state['status'] ) {
			$label = __( 'En curso o pendiente de recuperación', 'sitio-cero' );
		}
		echo '<tr><td>' . esc_html( $operation[0] ) . '</td><td>' . esc_html( $label ) . '</td><td><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="sitio_cero_content_setup"><input type="hidden" name="operation" value="' . esc_attr( $key ) . '">';
		wp_nonce_field( 'sitio_cero_content_setup_' . $key );
		submit_button( __( 'Comprobar o completar', 'sitio-cero' ), 'secondary', 'submit', false );
		echo '</form></td></tr>';
	}
	echo '</tbody></table></div>';
}

function sitio_cero_add_content_setup_page() {
	add_management_page( __( 'Configuración inicial', 'sitio-cero' ), __( 'Configuración inicial', 'sitio-cero' ), 'manage_options', 'sitio-cero-content-setup', 'sitio_cero_content_setup_page' );
}
add_action( 'admin_menu', 'sitio_cero_add_content_setup_page' );

function sitio_cero_form_marker( $name ) {
	echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="1">';
}

function sitio_cero_submitted_marker( $name ) {
	return isset( $_POST[ $name ] ) && is_string( $_POST[ $name ] ) && '1' === wp_unslash( $_POST[ $name ] );
}

function sitio_cero_meta_was_submitted( $key ) {
	if ( array_key_exists( $key, $_POST ) ) {
		return true;
	}
	$groups = array(
		'sitio_cero_pc_hero_actions'                => array( 'sitio_cero_pc_hero_action_label', 'sitio_cero_pc_hero_action_url', 'sitio_cero_pc_hero_action_target' ),
		'sitio_cero_pc_subnav_items'                => array( 'sitio_cero_pc_subnav_label', 'sitio_cero_pc_subnav_url' ),
		'sitio_cero_pc_audiencias_links'            => array( 'sitio_cero_pc_audiencias_link_label', 'sitio_cero_pc_audiencias_link_url', 'sitio_cero_pc_audiencias_link_target' ),
		'sitio_cero_pc_kit_items'                   => array( 'sitio_cero_pc_kit_item_label', 'sitio_cero_pc_kit_item_url', 'sitio_cero_pc_kit_item_target' ),
		'sitio_cero_pc_online_items'                => array( 'sitio_cero_pc_online_item_label', 'sitio_cero_pc_online_item_url', 'sitio_cero_pc_online_item_target' ),
		'sitio_cero_pc_recursos_items'              => array( 'sitio_cero_pc_recursos_item_title', 'sitio_cero_pc_recursos_item_anchor', 'sitio_cero_pc_recursos_item_content' ),
		'sitio_cero_municipalidad_concejo_members'  => array( 'sitio_cero_municipalidad_concejo_member_name', 'sitio_cero_municipalidad_concejo_member_email', 'sitio_cero_municipalidad_concejo_member_image', 'sitio_cero_municipalidad_concejo_member_facebook', 'sitio_cero_municipalidad_concejo_member_instagram', 'sitio_cero_municipalidad_concejo_member_x', 'sitio_cero_municipalidad_concejo_member_whatsapp' ),
		'sitio_cero_direccion_resource_blocks'      => array( 'sitio_cero_direccion_resource_block_title', 'sitio_cero_direccion_resource_block_type', 'sitio_cero_direccion_resource_block_html', 'sitio_cero_direccion_resource_block_links' ),
		'sitio_cero_direccion_sections'             => array( 'sitio_cero_direccion_section_title', 'sitio_cero_direccion_section_content', 'sitio_cero_direccion_section_button_label', 'sitio_cero_direccion_section_accordion_title', 'sitio_cero_direccion_section_subtab_title' ),
		'sitio_cero_plan_regulador_document_groups' => array( 'sitio_cero_plan_regulador_group_title', 'sitio_cero_plan_regulador_document_title', 'sitio_cero_plan_regulador_document_url' ),
		'sitio_cero_plan_regulador_sections'        => array( 'sitio_cero_plan_regulador_section_title', 'sitio_cero_plan_regulador_section_content' ),
		'sitio_cero_concurso_documentos'            => array( 'sitio_cero_concurso_documentos' ),
		'sitio_cero_agenda_canal_channels'          => array( 'sitio_cero_agenda_canal_channels' ),
		'sitio_cero_direccion_telefonos'            => array( 'sitio_cero_direccion_telefonos' ),
	);
	if ( preg_match( '/^sitio_cero_direccion_(documentos|archivos)(?:_titulo|_html)?$/', $key ) ) {
		$key = 'sitio_cero_direccion_resource_blocks';
	}
	if ( isset( $groups[ $key ] ) ) {
		if ( sitio_cero_submitted_marker( $key . '_present' ) ) {
			return true;
		}
		foreach ( $groups[ $key ] as $input ) {
			if ( array_key_exists( $input, $_POST ) ) {
				return true;
			}
		}
		return false;
	}
	$checkboxes = array(
		'sitio_cero_topbar_item_target_blank'      => array( 'sitio_cero_topbar_fields_present', array( 'sitio_cero_topbar_item_type', 'sitio_cero_topbar_item_subtitle', 'sitio_cero_topbar_item_url', 'sitio_cero_topbar_item_icon' ) ),
		'sitio_cero_municipalidad_bio_enabled'     => array( 'sitio_cero_bio_fields_present', array( 'sitio_cero_municipalidad_bio_title', 'sitio_cero_municipalidad_bio_text', 'sitio_cero_municipalidad_signer_name', 'sitio_cero_municipalidad_signer_role' ) ),
		'sitio_cero_municipalidad_concejo_enabled' => array( 'sitio_cero_concejo_fields_present', $groups['sitio_cero_municipalidad_concejo_members'] ),
		'sitio_cero_canal_visible'                 => array( 'sitio_cero_canal_fields_present', array( 'sitio_cero_canal_button_label', 'sitio_cero_canal_button_url' ) ),
		'sitio_cero_agenda_canal_active'           => array( 'sitio_cero_agenda_fields_present', array( 'sitio_cero_agenda_canal_block_title', 'sitio_cero_agenda_canal_block_description', 'sitio_cero_agenda_canal_cta_label', 'sitio_cero_agenda_canal_cta_url', 'sitio_cero_agenda_canal_cta_target' ) ),
	);
	if ( isset( $checkboxes[ $key ] ) ) {
		$marker = $checkboxes[ $key ][0];
		if ( sitio_cero_submitted_marker( $marker ) ) {
			return true;
		}
		return false;
	}
	return false;
}

function sitio_cero_update_submitted_meta( $post_id, $key, $value ) {
	if ( sitio_cero_meta_was_submitted( $key ) ) {
		return update_post_meta( $post_id, $key, wp_slash( $value ) );
	}
	return false;
}

function sitio_cero_delete_submitted_meta( $post_id, $key ) {
	if ( ! sitio_cero_meta_was_submitted( $key ) ) {
		return false;
	}
	// Persist intentional empty collections, so readers cannot resurrect defaults.
	if ( in_array( $key, array( 'sitio_cero_agenda_canal_channels', 'sitio_cero_pc_hero_actions', 'sitio_cero_pc_subnav_items', 'sitio_cero_pc_audiencias_links', 'sitio_cero_pc_kit_items', 'sitio_cero_pc_online_items', 'sitio_cero_pc_recursos_items' ), true ) ) {
		return update_post_meta( $post_id, $key, array() );
	}
	return delete_post_meta( $post_id, $key );
}
