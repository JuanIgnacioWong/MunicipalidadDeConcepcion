<?php
/**
 * Model/post-types — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_register_topbar_item_post_type() {
	$labels = array(
		'name'               => __( 'Topbar', 'sitio-cero' ),
		'singular_name'      => __( 'Item Topbar', 'sitio-cero' ),
		'menu_name'          => __( 'Topbar', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Item Topbar', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar item Topbar', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo item Topbar', 'sitio-cero' ),
		'edit_item'          => __( 'Editar item Topbar', 'sitio-cero' ),
		'view_item'          => __( 'Ver item Topbar', 'sitio-cero' ),
		'all_items'          => __( 'Todos los items Topbar', 'sitio-cero' ),
		'search_items'       => __( 'Buscar items Topbar', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron items.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay items en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'topbar_item',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'hierarchical'        => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-editor-ul',
			'supports'            => array( 'title', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_topbar_item_post_type' );

function sitio_cero_register_footer_columna_post_type() {
	$labels = array(
		'name'               => __( 'Columnas footer', 'sitio-cero' ),
		'singular_name'      => __( 'Columna footer', 'sitio-cero' ),
		'menu_name'          => __( 'Footer', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Columna footer', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar columna footer', 'sitio-cero' ),
		'new_item'           => __( 'Nueva columna footer', 'sitio-cero' ),
		'edit_item'          => __( 'Editar columna footer', 'sitio-cero' ),
		'view_item'          => __( 'Ver columna footer', 'sitio-cero' ),
		'all_items'          => __( 'Todas las columnas', 'sitio-cero' ),
		'search_items'       => __( 'Buscar columnas', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron columnas.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay columnas en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'footer_columna',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-columns',
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_footer_columna_post_type' );

function sitio_cero_register_direccion_municipal_post_type() {
	$labels = array(
		'name'               => __( 'Direcciones municipales', 'sitio-cero' ),
		'singular_name'      => __( 'Dirección municipal', 'sitio-cero' ),
		'menu_name'          => __( 'Direcciones', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Dirección municipal', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar dirección municipal', 'sitio-cero' ),
		'new_item'           => __( 'Nueva dirección municipal', 'sitio-cero' ),
		'edit_item'          => __( 'Editar dirección municipal', 'sitio-cero' ),
		'view_item'          => __( 'Ver dirección municipal', 'sitio-cero' ),
		'all_items'          => __( 'Todas las direcciones', 'sitio-cero' ),
		'search_items'       => __( 'Buscar direcciones', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron direcciones.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay direcciones en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'direccion_municipal',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'has_archive'       => true,
			'rewrite'           => array( 'slug' => 'direcciones-municipales' ),
			'menu_position'     => 24,
			'menu_icon'         => 'dashicons-building',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_direccion_municipal_post_type' );

function sitio_cero_register_municipalidad_post_type() {
	$labels = array(
		'name'               => __( 'Municipalidad', 'sitio-cero' ),
		'singular_name'      => __( 'Página municipalidad', 'sitio-cero' ),
		'menu_name'          => __( 'Municipalidad', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Página municipalidad', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar página municipalidad', 'sitio-cero' ),
		'new_item'           => __( 'Nueva página municipalidad', 'sitio-cero' ),
		'edit_item'          => __( 'Editar página municipalidad', 'sitio-cero' ),
		'view_item'          => __( 'Ver página municipalidad', 'sitio-cero' ),
		'all_items'          => __( 'Páginas municipalidad', 'sitio-cero' ),
		'search_items'       => __( 'Buscar páginas municipalidad', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron páginas municipalidad.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay páginas municipalidad en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'municipalidad',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'has_archive'       => true,
			'rewrite'           => array( 'slug' => 'municipalidad' ),
			'menu_position'     => 25,
			'menu_icon'         => 'dashicons-admin-site-alt3',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_municipalidad_post_type' );

function sitio_cero_register_participacion_ciudadana_post_type() {
	$labels = array(
		'name'               => __( 'Participación C', 'sitio-cero' ),
		'singular_name'      => __( 'Participación C', 'sitio-cero' ),
		'menu_name'          => __( 'Participación C', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Participación C', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar participación C', 'sitio-cero' ),
		'new_item'           => __( 'Nueva participación C', 'sitio-cero' ),
		'edit_item'          => __( 'Editar participación C', 'sitio-cero' ),
		'view_item'          => __( 'Ver participación C', 'sitio-cero' ),
		'all_items'          => __( 'Participación C', 'sitio-cero' ),
		'search_items'       => __( 'Buscar participación C', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron registros.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay registros en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'participacion_c',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'hierarchical'      => false,
			'has_archive'       => false,
			'rewrite'           => array( 'slug' => 'participacion-ciudadana' ),
			'menu_position'     => 26,
			'menu_icon'         => 'dashicons-groups',
			'supports'          => array( 'title', 'editor', 'revisions', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_participacion_ciudadana_post_type' );

function sitio_cero_register_canal_ciudadano_post_type() {
	$labels = array(
		'name'               => __( 'Canales ciudadanos', 'sitio-cero' ),
		'singular_name'      => __( 'Canal ciudadano', 'sitio-cero' ),
		'menu_name'          => __( 'Canal reportes', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Canal ciudadano', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar canal ciudadano', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo canal ciudadano', 'sitio-cero' ),
		'edit_item'          => __( 'Editar canal ciudadano', 'sitio-cero' ),
		'view_item'          => __( 'Ver canal ciudadano', 'sitio-cero' ),
		'all_items'          => __( 'Todos los canales', 'sitio-cero' ),
		'search_items'       => __( 'Buscar canales', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron canales.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay canales en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'canal_ciudadano',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-warning',
			'supports'            => array( 'title', 'editor', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_canal_ciudadano_post_type' );

function sitio_cero_register_evento_municipal_post_type() {
	$labels = array(
		'name'               => __( 'Actividades', 'sitio-cero' ),
		'singular_name'      => __( 'Actividad', 'sitio-cero' ),
		'menu_name'          => __( 'Próximas actividades', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Actividad', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar actividad', 'sitio-cero' ),
		'new_item'           => __( 'Nueva actividad', 'sitio-cero' ),
		'edit_item'          => __( 'Editar actividad', 'sitio-cero' ),
		'view_item'          => __( 'Ver actividad', 'sitio-cero' ),
		'all_items'          => __( 'Todas las actividades', 'sitio-cero' ),
		'search_items'       => __( 'Buscar actividades', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron actividades.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay actividades en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'evento_municipal',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'has_archive'       => true,
			'rewrite'           => array( 'slug' => 'eventos' ),
			'menu_position'     => 23,
			'menu_icon'         => 'dashicons-calendar-alt',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_evento_municipal_post_type' );

function sitio_cero_register_noticia_post_type() {
	$labels = array(
		'name'               => __( 'Noticias', 'sitio-cero' ),
		'singular_name'      => __( 'Noticia', 'sitio-cero' ),
		'menu_name'          => __( 'Noticias', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Noticia', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar noticia', 'sitio-cero' ),
		'new_item'           => __( 'Nueva noticia', 'sitio-cero' ),
		'edit_item'          => __( 'Editar noticia', 'sitio-cero' ),
		'view_item'          => __( 'Ver noticia', 'sitio-cero' ),
		'all_items'          => __( 'Todas las noticias', 'sitio-cero' ),
		'search_items'       => __( 'Buscar noticias', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron noticias.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay noticias en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'noticia',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_rest'      => true,
			'has_archive'       => true,
			'rewrite'           => array( 'slug' => 'noticias' ),
			'menu_position'     => 21,
			'menu_icon'         => 'dashicons-megaphone',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_noticia_post_type' );

function sitio_cero_register_noticia_taxonomy() {
	$labels = array(
		'name'          => __( 'Categorias de noticias', 'sitio-cero' ),
		'singular_name' => __( 'Categoria de noticia', 'sitio-cero' ),
		'search_items'  => __( 'Buscar categorias', 'sitio-cero' ),
		'all_items'     => __( 'Todas las categorias', 'sitio-cero' ),
		'edit_item'     => __( 'Editar categoria', 'sitio-cero' ),
		'update_item'   => __( 'Actualizar categoria', 'sitio-cero' ),
		'add_new_item'  => __( 'Agregar categoria', 'sitio-cero' ),
		'new_item_name' => __( 'Nombre de nueva categoria', 'sitio-cero' ),
		'menu_name'     => __( 'Categorias de noticias', 'sitio-cero' ),
	);

	register_taxonomy(
		'categoria_noticia',
		array( 'noticia' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'categoria-noticias' ),
			'default_term'      => array(
				'name' => __( 'Noticias', 'sitio-cero' ),
				'slug' => 'noticias',
			),
		)
	);
}
add_action( 'init', 'sitio_cero_register_noticia_taxonomy', 11 );

function sitio_cero_register_aviso_post_type() {
	$labels = array(
		'name'               => __( 'Avisos', 'sitio-cero' ),
		'singular_name'      => __( 'Aviso', 'sitio-cero' ),
		'menu_name'          => __( 'Avisos', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Aviso', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar aviso', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo aviso', 'sitio-cero' ),
		'edit_item'          => __( 'Editar aviso', 'sitio-cero' ),
		'view_item'          => __( 'Ver aviso', 'sitio-cero' ),
		'all_items'          => __( 'Todos los avisos', 'sitio-cero' ),
		'search_items'       => __( 'Buscar avisos', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron avisos.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay avisos en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'aviso',
		array(
			'labels'              => $labels,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => false,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'avisos' ),
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-format-gallery',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_aviso_post_type' );

function sitio_cero_register_aviso_grilla_post_type() {
	$labels = array(
		'name'               => __( 'Grilla de avisos', 'sitio-cero' ),
		'singular_name'      => __( 'Item grilla', 'sitio-cero' ),
		'menu_name'          => __( 'Grilla avisos', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Item grilla', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar item de grilla', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo item de grilla', 'sitio-cero' ),
		'edit_item'          => __( 'Editar item de grilla', 'sitio-cero' ),
		'view_item'          => __( 'Ver item de grilla', 'sitio-cero' ),
		'all_items'          => __( 'Todos los items de grilla', 'sitio-cero' ),
		'search_items'       => __( 'Buscar items de grilla', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron items.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay items en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'aviso_grilla',
		array(
			'labels'              => $labels,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => false,
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'grilla-avisos' ),
			'menu_position'       => 23,
			'menu_icon'           => 'dashicons-screenoptions',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_aviso_grilla_post_type' );

function sitio_cero_register_concurso_publico_post_type() {
	$labels = array(
		'name'               => __( 'Concursos Públicos', 'sitio-cero' ),
		'singular_name'      => __( 'Concurso Público', 'sitio-cero' ),
		'menu_name'          => __( 'Concursos Públicos', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Concurso Público', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar concurso público', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo concurso público', 'sitio-cero' ),
		'edit_item'          => __( 'Editar concurso público', 'sitio-cero' ),
		'view_item'          => __( 'Ver concurso público', 'sitio-cero' ),
		'all_items'          => __( 'Todos los concursos públicos', 'sitio-cero' ),
		'search_items'       => __( 'Buscar concursos públicos', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron concursos públicos.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay concursos públicos en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'concurso_publico',
		array(
			'labels'              => $labels,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => false,
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'concursos-publicos' ),
			'menu_position'       => 24,
			'menu_icon'           => 'dashicons-awards',
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_concurso_publico_post_type' );

function sitio_cero_register_lamina_post_type() {
	$labels = array(
		'name'               => __( 'Slide Banner', 'sitio-cero' ),
		'singular_name'      => __( 'Lamina Hero', 'sitio-cero' ),
		'menu_name'          => __( 'Slide Banner', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Lamina Hero', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nueva', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar nueva lamina', 'sitio-cero' ),
		'new_item'           => __( 'Nueva lamina', 'sitio-cero' ),
		'edit_item'          => __( 'Editar lamina', 'sitio-cero' ),
		'view_item'          => __( 'Ver lamina', 'sitio-cero' ),
		'all_items'          => __( 'Todas las laminas', 'sitio-cero' ),
		'search_items'       => __( 'Buscar laminas', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron laminas.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay laminas en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'lamina_hero',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-images-alt2',
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_lamina_post_type' );

function sitio_cero_register_plan_regulador_post_type() {
	$labels = array(
		'name'               => __( 'Plan Regulador', 'sitio-cero' ),
		'singular_name'      => __( 'Plan Regulador', 'sitio-cero' ),
		'menu_name'          => __( 'Plan Regulador', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Plan Regulador', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar Plan Regulador', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo Plan Regulador', 'sitio-cero' ),
		'edit_item'          => __( 'Editar Plan Regulador', 'sitio-cero' ),
		'view_item'          => __( 'Ver Plan Regulador', 'sitio-cero' ),
		'all_items'          => __( 'Plan Regulador', 'sitio-cero' ),
		'search_items'       => __( 'Buscar Plan Regulador', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron registros.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay registros en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'plan_regulador',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_admin_bar' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'has_archive'       => true,
			'rewrite'           => array( 'slug' => 'plan-regulador' ),
			'menu_position'     => 27,
			'menu_icon'         => 'dashicons-media-document',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_plan_regulador_post_type' );

function sitio_cero_register_agenda_canal_post_type() {
	$labels = array(
		'name'               => __( 'Canales agenda', 'sitio-cero' ),
		'singular_name'      => __( 'Canal agenda', 'sitio-cero' ),
		'menu_name'          => __( 'Canales agenda', 'sitio-cero' ),
		'name_admin_bar'     => __( 'Canal agenda', 'sitio-cero' ),
		'add_new'            => __( 'Agregar nuevo', 'sitio-cero' ),
		'add_new_item'       => __( 'Agregar canal agenda', 'sitio-cero' ),
		'new_item'           => __( 'Nuevo canal agenda', 'sitio-cero' ),
		'edit_item'          => __( 'Editar canal agenda', 'sitio-cero' ),
		'view_item'          => __( 'Ver canal agenda', 'sitio-cero' ),
		'all_items'          => __( 'Todos los canales agenda', 'sitio-cero' ),
		'search_items'       => __( 'Buscar canales agenda', 'sitio-cero' ),
		'not_found'          => __( 'No se encontraron canales agenda.', 'sitio-cero' ),
		'not_found_in_trash' => __( 'No hay canales agenda en la papelera.', 'sitio-cero' ),
	);

	register_post_type(
		'agenda_canal',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-phone',
			'supports'            => array( 'title', 'revisions', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'sitio_cero_register_agenda_canal_post_type' );
