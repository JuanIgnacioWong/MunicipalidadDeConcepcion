<?php
/**
 * Admin/assets — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_enqueue_topbar_sort_admin_assets( $hook_suffix ) {
	if ( 'edit.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'topbar_item' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'sitio-cero-admin-topbar-sort',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-topbar-sort.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-topbar-sort',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-topbar-sort.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-topbar-sort',
		'sitioCeroTopbarSort',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'sitio_cero_topbar_sort' ),
			'savingText' => __( 'Guardando orden...', 'sitio-cero' ),
			'savedText'  => __( 'Orden guardado.', 'sitio-cero' ),
			'errorText'  => __( 'No fue posible guardar el orden.', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_topbar_sort_admin_assets' );

function sitio_cero_enqueue_lamina_sort_admin_assets( $hook_suffix ) {
	if ( 'edit.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'lamina_hero' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'sitio-cero-admin-lamina-sort',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-topbar-sort.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-lamina-sort',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-lamina-sort.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-lamina-sort',
		'sitioCeroLaminaSort',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'sitio_cero_lamina_sort' ),
			'savingText' => __( 'Guardando orden...', 'sitio-cero' ),
			'savedText'  => __( 'Orden guardado.', 'sitio-cero' ),
			'errorText'  => __( 'No fue posible guardar el orden.', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_lamina_sort_admin_assets' );

function sitio_cero_admin_assets( $hook_suffix ) {
	if ( 'nav-menus.php' !== $hook_suffix ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'sitio-cero-material-symbols',
		sitio_cero_get_material_symbols_stylesheet_url(),
		array(),
		null
	);

	wp_enqueue_style(
		'sitio-cero-admin-menu-icons',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-menu-icons.css',
		array( 'sitio-cero-material-symbols' ),
		$version
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_admin_assets' );

function sitio_cero_enqueue_aviso_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'aviso' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();

	wp_enqueue_style(
		'sitio-cero-admin-aviso-files',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-aviso-files.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-aviso-files',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-aviso-files.js',
		array( 'jquery' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-aviso-files',
		'sitioCeroAvisoFiles',
		array(
			'frameTitle'  => __( 'Selecciona archivos', 'sitio-cero' ),
			'frameButton' => __( 'Agregar archivos', 'sitio-cero' ),
			'addItemText' => __( 'Agregar item manual', 'sitio-cero' ),
			'removeText'  => __( 'Quitar', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_aviso_admin_assets' );

function sitio_cero_enqueue_aviso_grilla_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'aviso_grilla' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();

	wp_enqueue_script(
		'sitio-cero-admin-aviso-grilla',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-aviso-grilla.js',
		array( 'jquery' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-aviso-grilla',
		'sitioCeroAvisoGrilla',
		array(
			'frameTitle'  => __( 'Selecciona una imagen', 'sitio-cero' ),
			'frameButton' => __( 'Usar imagen', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_aviso_grilla_admin_assets' );

function sitio_cero_enqueue_municipalidad_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'municipalidad' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();

	wp_enqueue_script(
		'sitio-cero-admin-aviso-grilla',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-aviso-grilla.js',
		array( 'jquery' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-aviso-grilla',
		'sitioCeroAvisoGrilla',
		array(
			'frameTitle'  => __( 'Selecciona una imagen horizontal', 'sitio-cero' ),
			'frameButton' => __( 'Usar imagen', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_municipalidad_admin_assets' );

function sitio_cero_enqueue_noticia_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'noticia' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();

	wp_enqueue_style(
		'sitio-cero-admin-noticia-gallery',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-noticia-gallery.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-noticia-gallery',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-noticia-gallery.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-noticia-gallery',
		'sitioCeroNoticiaGallery',
		array(
			'frameTitle'  => __( 'Selecciona imágenes para la galeria', 'sitio-cero' ),
			'frameButton' => __( 'Usar imágenes', 'sitio-cero' ),
			'emptyText'   => __( 'No hay imágenes seleccionadas. Haz clic en "Seleccionar imágenes".', 'sitio-cero' ),
			'removeText'  => __( 'Quitar', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_noticia_admin_assets' );

/**
 * Load direction editing controls on direction entry screens.
 *
 * @param string $hook_suffix Current admin screen hook.
 */
function sitio_cero_enqueue_direccion_municipal_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ( 'direccion_municipal' !== $screen->post_type && ! sitio_cero_is_legacy_directory_page( get_post() ) ) ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	sitio_cero_enqueue_hero_media();

	wp_enqueue_style(
		'sitio-cero-admin-aviso-files',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-aviso-files.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-aviso-files',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-aviso-files.js',
		array( 'jquery' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-aviso-files',
		'sitioCeroAvisoFiles',
		array(
			'frameTitle'  => __( 'Selecciona archivos', 'sitio-cero' ),
			'frameButton' => __( 'Agregar archivos', 'sitio-cero' ),
			'addItemText' => __( 'Agregar item manual', 'sitio-cero' ),
			'removeText'  => __( 'Quitar', 'sitio-cero' ),
		)
	);

	$directory_style = '/assets/css/admin-direccion-municipal.css';
	wp_enqueue_style(
		'sitio-cero-admin-direccion-municipal',
		SITIO_CERO_CONTENT_URL . $directory_style,
		array(),
		(string) filemtime( SITIO_CERO_CONTENT_PATH . $directory_style )
	);

	wp_enqueue_script(
		'sitio-cero-admin-direccion-municipal',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-direccion-municipal.js',
		array( 'jquery' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-direccion-municipal',
		'sitioCeroDireccionMunicipal',
		array(
			'phoneLabel'         => __( 'Telefono', 'sitio-cero' ),
			'resourceBlockLabel' => __( 'Bloque', 'sitio-cero' ),
			'sectionLabel'       => __( 'Sección', 'sitio-cero' ),
			'removeText'         => __( 'Quitar', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_direccion_municipal_admin_assets' );

function sitio_cero_enqueue_participacion_ciudadana_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'participacion_c' !== $screen->post_type ) {
		return;
	}

	$version = (string) max(
		filemtime( SITIO_CERO_CONTENT_PATH . '/assets/css/admin-participacion-ciudadana.css' ),
		filemtime( SITIO_CERO_CONTENT_PATH . '/assets/js/admin-participacion-ciudadana.js' )
	);

	wp_enqueue_style(
		'sitio-cero-admin-participacion-ciudadana',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-participacion-ciudadana.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-participacion-ciudadana',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-participacion-ciudadana.js',
		array( 'jquery' ),
		$version,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_participacion_ciudadana_admin_assets' );

function sitio_cero_enqueue_concurso_publico_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'concurso_publico' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'sitio-cero-admin-concursos-publicos',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-concursos-publicos.js',
		array( 'jquery' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_concurso_publico_admin_assets' );

function sitio_cero_enqueue_seo_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( (string) $screen->post_type, sitio_cero_get_seo_supported_post_types(), true ) ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'sitio-cero-admin-seo-live',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-seo-live.css',
		array(),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-seo-live',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-seo-live.js',
		array(),
		$version,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_seo_admin_assets' );

function sitio_cero_enqueue_plan_regulador_admin_assets( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'plan_regulador' !== $screen->post_type ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();

	wp_enqueue_style(
		'sitio-cero-admin-direccion-municipal',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-direccion-municipal.css',
		array(),
		$version
	);

	wp_enqueue_style(
		'sitio-cero-admin-plan-regulador',
		SITIO_CERO_CONTENT_URL . '/assets/css/admin-plan-regulador.css',
		array( 'sitio-cero-admin-direccion-municipal' ),
		$version
	);

	wp_enqueue_script(
		'sitio-cero-admin-plan-regulador',
		SITIO_CERO_CONTENT_URL . '/assets/js/admin-plan-regulador.js',
		array( 'jquery', 'jquery-ui-sortable' ),
		$version,
		true
	);

	wp_localize_script(
		'sitio-cero-admin-plan-regulador',
		'sitioCeroPlanRegulador',
		array(
			'groupLabel'   => __( 'Grupo', 'sitio-cero' ),
			'sectionLabel' => __( 'Sección', 'sitio-cero' ),
			'frameTitle'   => __( 'Selecciona documento', 'sitio-cero' ),
			'frameButton'  => __( 'Usar documento', 'sitio-cero' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_plan_regulador_admin_assets' );

/** Associated labels cover newly added repeater rows as well as existing fields. */
function sitio_cero_enqueue_field_labels( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen        = get_current_screen();
	$configuration = sitio_cero_field_contracts();
	$types         = array_unique( array_merge( array_column( $configuration['handlers'], 'post_type' ), sitio_cero_get_seo_supported_post_types() ) );
	if ( ! $screen || ! in_array( $screen->post_type, $types, true ) ) {
		return;
	}
	wp_enqueue_script( 'sitio-cero-admin-field-labels', SITIO_CERO_CONTENT_URL . '/assets/js/admin-field-labels.js', array(), (string) filemtime( SITIO_CERO_CONTENT_PATH . '/assets/js/admin-field-labels.js' ), true );
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_field_labels' );

/**
 * Load extracted styles and repeater behavior only on their owning screens.
 *
 * @param string $hook_suffix Current administration page.
 * @return void
 */
function sitio_cero_enqueue_extracted_admin_assets( $hook_suffix ) {
	if ( 'index.php' === $hook_suffix ) {
		wp_enqueue_style( 'sitio-cero-admin-seo-widget', SITIO_CERO_CONTENT_URL . '/assets/css/admin-seo-widget.css', array(), (string) filemtime( SITIO_CERO_CONTENT_PATH . '/assets/css/admin-seo-widget.css' ) );
		return;
	}
	$screen = get_current_screen();
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || ! $screen ) {
		return;
	}
	if ( in_array( $screen->post_type, array( 'municipalidad', 'agenda_canal' ), true ) ) {
		wp_enqueue_style( 'sitio-cero-admin-content', SITIO_CERO_CONTENT_URL . '/assets/css/admin-content.css', array(), (string) filemtime( SITIO_CERO_CONTENT_PATH . '/assets/css/admin-content.css' ) );
	}
	if ( 'agenda_canal' === $screen->post_type ) {
		wp_enqueue_script( 'sitio-cero-admin-agenda-canal', SITIO_CERO_CONTENT_URL . '/assets/js/admin-agenda-canal.js', array( 'wp-i18n' ), (string) filemtime( SITIO_CERO_CONTENT_PATH . '/assets/js/admin-agenda-canal.js' ), true );
	}
}
add_action( 'admin_enqueue_scripts', 'sitio_cero_enqueue_extracted_admin_assets' );
