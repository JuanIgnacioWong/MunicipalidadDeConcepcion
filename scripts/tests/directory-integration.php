<?php
/**
 * Regression checks for the directory. Run through PHP CLI on a disposable WordPress.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

require '/var/www/html/wp-load.php';

if ( ! defined( 'CONCEPCION_DIRECTORY_QA' ) || ! CONCEPCION_DIRECTORY_QA || 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'Use a disposable WordPress configured for the directory integration test.' );
}

function directory_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

function directory_fixture( $name, $status = 'publish', $extra = array() ) {
	$id = wp_insert_post(
		array_merge(
			array(
				'post_type'   => 'direccion_municipal',
				'post_title'  => $name,
				'post_status' => $status,
			),
			$extra
		),
		true
	);
	directory_check( is_int( $id ) && $id > 0, 'Could not create fixture: ' . $name );
	return $id;
}

$editor_id = wp_insert_user(
	array(
		'user_login' => 'directory_editor',
		'user_pass'  => wp_generate_password(),
		'role'       => 'editor',
	)
);
$reader_id = wp_insert_user(
	array(
		'user_login' => 'directory_reader',
		'user_pass'  => wp_generate_password(),
		'role'       => 'subscriber',
	)
);
directory_check( is_int( $editor_id ) && is_int( $reader_id ), 'Could not create editorial roles.' );
wp_set_current_user( $editor_id );
directory_check( current_user_can( get_taxonomy( 'direccion_tema' )->cap->manage_terms ), 'Editor cannot manage directory topics.' );

$topic_ids = array();
foreach ( array( 'Ciudad y entorno', 'Comunidad y bienestar', 'Gestión municipal', 'Planificación, finanzas y control', 'Seguridad y emergencias' ) as $name ) {
	$term = wp_insert_term( $name, 'direccion_tema' );
	directory_check( ! is_wp_error( $term ), 'Could not create topic: ' . $name );
	$topic_ids[] = (int) $term['term_id'];
}
$units = array(
	'Administración de Salud'                          => array( 1, 'DAS', 'consultorio, atención primaria' ),
	'Administración Municipal'                         => array( 2, '', '' ),
	'Aseo y Ornato'                                    => array( 0, '', 'basura, residuos domiciliarios' ),
	'Control'                                          => array( 3, '', '' ),
	'Cultura'                                          => array( 1, '', '' ),
	'Desarrollo Comunitario'                          => array( 1, 'DIDECO', 'juntas de vecinos' ),
	'Finanzas'                                         => array( 3, '', '' ),
	'Gestión Administrativa'                           => array( 2, '', '' ),
	'Gestión del Riesgo y Emergencias'                 => array( 4, '', '' ),
	'Gestión y Desarrollo de las Personas'             => array( 2, '', '' ),
	'Informática'                                      => array( 2, '', '' ),
	'Jurídica'                                         => array( 2, '', '' ),
	'Medio Ambiente'                                   => array( 0, '', '' ),
	'Obras Municipales'                                => array( 0, 'DOM', 'permiso de edificación' ),
	'Relaciones Públicas y Prensa'                     => array( 2, '', '' ),
	'Secretaría Comunal de Planificación y Coordinación' => array( 3, 'SECPLAN', '' ),
	'Secretaría Municipal'                             => array( 2, '', '' ),
	'Seguridad Pública'                                => array( 4, '', '' ),
	'Tránsito y Transporte Público'                   => array( 0, '', 'permiso de circulación, licencia de conducir' ),
);
$ids   = array();
foreach ( $units as $name => list( $topic, $acronyms, $keywords ) ) {
	$ids[ $name ] = directory_fixture(
		$name,
		'publish',
		array(
			'post_author'  => $editor_id,
			'post_excerpt' => 'Descripción de prueba para ' . $name . '.',
		)
	);
	wp_set_object_terms( $ids[ $name ], $topic_ids[ $topic ], 'direccion_tema' );
	update_post_meta( $ids[ $name ], 'sitio_cero_directory_acronyms', $acronyms );
	update_post_meta( $ids[ $name ], 'sitio_cero_directory_keywords', $keywords );
}
directory_fixture( 'Dirección en borrador', 'draft' );
directory_fixture( 'Dirección privada', 'private' );
directory_fixture( 'Dirección protegida', 'publish', array( 'post_password' => wp_generate_password() ) );

$post_id = $ids['Obras Municipales'];
$save    = static function ( $post_id, $topic, $name ) {
	$_POST = wp_slash(
		array(
			'sitio_cero_directory_nonce' => wp_create_nonce( 'sitio_cero_save_directory_meta' ),
			'sitio_cero_directory_topic' => $topic,
			'sitio_cero_directory_name'  => $name,
		)
	);
	wp_update_post( array( 'ID' => $post_id ) );
	$_POST = array();
};
$topic_names = static function ( $post_id ) {
	return wp_get_object_terms( $post_id, 'direccion_tema', array( 'fields' => 'names' ) );
};

$save( $post_id, (string) $topic_ids[1], 'Obras "A" & B < 3' );
directory_check( array( 'Comunidad y bienestar' ) === $topic_names( $post_id ), 'Editor did not replace the topic.' );
directory_check( 'Obras "A" & B &lt; 3' === get_post_meta( $post_id, 'sitio_cero_directory_name', true ), 'The editorial name did not round-trip as text.' );
directory_check( 'DOM' === get_post_meta( $post_id, 'sitio_cero_directory_acronyms', true ), 'Omitted metadata changed.' );

$save( $post_id, array( $topic_ids[0], $topic_ids[1] ), 'Asignación inválida' );
directory_check( array( 'Comunidad y bienestar' ) === $topic_names( $post_id ), 'The editor accepted a multi-value submission.' );
$save( $post_id, '-1', 'Tema inexistente' );
directory_check( array( 'Comunidad y bienestar' ) === $topic_names( $post_id ), 'An invalid term changed the assignment.' );

wp_set_current_user( $reader_id );
$save( $post_id, (string) $topic_ids[0], 'Usuario sin permisos' );
directory_check( array( 'Comunidad y bienestar' ) === $topic_names( $post_id ), 'Subscriber changed a directory topic.' );
directory_check( 'Obras "A" & B &lt; 3' === get_post_meta( $post_id, 'sitio_cero_directory_name', true ), 'An invalid submission changed the display name.' );

wp_set_current_user( $editor_id );
wp_set_object_terms( $post_id, array( $topic_ids[2], $topic_ids[1] ), 'direccion_tema' );
directory_check( array( 'Gestión municipal' ) === $topic_names( $post_id ), 'Bulk assignment left several topics on a direction.' );
$save( $post_id, '0', '' );
directory_check( array() === $topic_names( $post_id ), 'Could not clear a directory topic.' );
$save( $post_id, (string) $topic_ids[0], '' );
directory_check( '' === get_post_meta( $post_id, 'sitio_cero_directory_name', true ), 'Clearing the display name did not restore the post title.' );
directory_check( 'Obras Municipales' === get_post( $post_id )->post_title, 'Directory editing changed the ficha title.' );

wp_set_current_user( 0 );
$archive                 = new WP_Query();
$GLOBALS['wp_the_query'] = $archive;
$archive->query( array( 'post_type' => 'direccion_municipal' ) );
directory_check( 19 === $archive->post_count, 'The archive is incomplete or includes a non-public fixture.' );
foreach ( sitio_cero_get_directory_entries( $archive->posts ) as $entry ) {
	directory_check( in_array( $entry['id'], $ids, true ), 'A non-public fixture appeared.' );
	directory_check( get_permalink( $entry['id'] ) === $entry['url'], 'Directory permalink differs from WordPress.' );
}

$legacy_secretary = directory_fixture(
	'Secretaría Municipal histórica',
	'publish',
	array(
		'post_type' => 'page',
		'post_name' => 'secretaria-municipal-2',
	)
);
$native_secretary = directory_fixture( 'Secretaría Municipal duplicada', 'publish', array( 'post_name' => 'secretaria-municipal-2' ) );
$ordinary_page    = directory_fixture( 'Página ajena al directorio', 'publish', array( 'post_type' => 'page' ) );
$root_page        = directory_fixture( 'Página histórica del directorio', 'publish', array( 'post_type' => 'page', 'post_name' => 'direcciones-municipales' ) );
$delegation       = directory_fixture(
	'Delegación Municipal Collao',
	'publish',
	array(
		'post_type'   => 'page',
		'post_name'   => 'delegacion-municipal-collao',
		'post_parent' => $root_page,
	)
);

$combined = sitio_cero_get_directory_archive_posts( array( get_post( $native_secretary ) ) );
directory_check( array( $legacy_secretary ) === wp_list_pluck( $combined, 'ID' ), 'The public page must win over the duplicate CPT and exclude ordinary pages.' );
directory_check( array( $delegation ) === array_values( wp_list_pluck( sitio_cero_get_directory_delegations(), 'ID' ) ), 'Delegations must stay separate.' );

$GLOBALS['wp']->request = 'direcciones-municipales/delegacion-municipal-collao';
$cpt_request            = array(
	'direccion_municipal' => 'delegacion-municipal-collao',
	'post_type'           => 'direccion_municipal',
	'name'                => 'delegacion-municipal-collao',
);
directory_check( array( 'page_id' => $delegation ) === sitio_cero_resolve_directory_delegation( $cpt_request ), 'The nested delegation lost its page route.' );
$GLOBALS['wp']->request = 'direcciones-municipales/otra-direccion';
directory_check( $cpt_request === sitio_cero_resolve_directory_delegation( $cpt_request ), 'The delegation resolver affected an unrelated route.' );

wp_set_current_user( $editor_id );
$save( $legacy_secretary, (string) $topic_ids[2], 'Secretaría Municipal' );
directory_check( array( 'Gestión municipal' ) === $topic_names( $legacy_secretary ), 'An editor could not classify the historic page.' );
$save( $ordinary_page, (string) $topic_ids[2], 'Página ajena' );
directory_check( array() === $topic_names( $ordinary_page ), 'Directory editing must reject ordinary pages.' );

echo "PASS: directory permissions, 19 native permalinks, legacy pages, and delegation routes.\n";
