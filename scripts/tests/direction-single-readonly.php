<?php
/**
 * Read-only direction regression checks. Run with PHP and a wp-load.php path.
 * Fixture metadata and save operations are intercepted; no posts are created.
 */

if ( PHP_SAPI !== 'cli' || empty( $argv[1] ) ) {
	exit( 1 );
}

defined( 'DISABLE_WP_CRON' ) || define( 'DISABLE_WP_CRON', true );
$_SERVER['SERVER_NAME'] = $_SERVER['SERVER_NAME'] ?? 'localhost';
require $argv[1];

$checks = array();
$check  = static function ( $name, $condition ) use ( &$checks ) {
	if ( ! $condition ) {
		throw new RuntimeException( $name );
	}
	$checks[] = $name;
};
$posts = get_posts( array( 'post_type' => 'direccion_municipal', 'post_status' => 'publish', 'numberposts' => 1 ) );
$check( 'a published direction is available', ! empty( $posts ) );
$direction = $posts[0];
$before    = get_post_meta( $direction->ID );
$key       = 'sitio_cero_direccion_director_label';
$contract  = sitio_cero_field_contracts();
$registered = get_registered_meta_keys( 'post', 'direccion_municipal' );
$check( 'label has a text contract and private registered metadata', 'text' === $contract['handlers']['sitio_cero_save_direccion_municipal_meta']['fields'][ $key ]['schema']['kind'] && isset( $registered[ $key ] ) && ! $registered[ $key ]['show_in_rest'] );

ob_start();
sitio_cero_render_direccion_municipal_metabox( $direction );
$form = ob_get_clean();
$check( 'editor associates label, field and help text', str_contains( $form, 'for="' . $key . '"' ) && str_contains( $form, 'name="' . $key . '"' ) && str_contains( $form, 'aria-describedby="' . $key . '_help"' ) );

$fixture = array();
$filter  = static function ( $value, $id, $name, $single ) use ( &$fixture, $direction ) {
	if ( (int) $id === $direction->ID && str_starts_with( $name, 'sitio_cero_direccion_' ) ) {
		return array( $fixture[ $name ] ?? '' );
	}
	return $value;
};
add_filter( 'get_post_metadata', $filter, PHP_INT_MAX, 4 );
$render = static function () use ( $direction ) {
	$GLOBALS['wp_query'] = new WP_Query( array( 'post_type' => 'direccion_municipal', 'p' => $direction->ID ) );
	ob_start();
	require get_theme_file_path( '/single-direccion_municipal.php' );
	return ob_get_clean();
};
$xpath = static function ( $html ) {
	$dom = new DOMDocument();
	@$dom->loadHTML( '<?xml encoding="UTF-8">' . $html );
	return new DOMXPath( $dom );
};
$original_query = $GLOBALS['wp_query'];
$original_post  = $GLOBALS['post'] ?? null;
$shortcode_calls = 0;
add_shortcode( 'direction_regression', static function () use ( &$shortcode_calls ) {
	++$shortcode_calls;
	return '<div id="recursos-informes">Informe editorial</div>';
} );
try {
	$fixture = array(
		'sitio_cero_direccion_director' => 'Persona de prueba',
		'sitio_cero_direccion_telefonos' => array( '', array(), '+', '+56 41 123 4567' ),
		'sitio_cero_direccion_email' => 'correo inválido',
		'sitio_cero_direccion_direccion' => 'O’Higgins 525, Concepción',
		'sitio_cero_direccion_resource_blocks' => array(
			array( 'title' => 'Informes', 'html' => '[direction_regression]', 'links' => 'Archivo|https://example.org/archivo.pdf' ),
			array( 'title' => 'Informes', 'html' => '', 'links' => '' ),
		),
		'sitio_cero_direccion_sections' => array(
			array( 'title' => 'Subdirecciones', 'buttons' => array( array( 'label' => 'Sin destino', 'url' => '' ), array( 'label' => 'Con destino', 'url' => 'https://example.org/subdireccion' ) ) ),
		),
	);
	$html = $render();
	$dom  = $xpath( $html );
	$check( 'empty label uses the default job title', str_contains( $html, '>Director o directora</span>' ) );
	$check( 'invalid phone and email do not become broken links', 1 === $dom->query( '//main//a[starts-with(@href,"tel:")]' )->length && 0 === $dom->query( '//main//a[starts-with(@href,"mailto:")]' )->length );
	$check( 'map has an accessible title and directions link', 1 === $dom->query( '//iframe[contains(@class,"dm-map__iframe") and string-length(@title)>0]' )->length && str_contains( $html, '>Cómo llegar</a>' ) );
	$check( 'subdirections support names with and without a URL', 1 === $dom->query( '//ul[@class="dm-subdirectory"]/li/span' )->length && 1 === $dom->query( '//ul[@class="dm-subdirectory"]/li/a' )->length );
	$check( 'resource shortcode expands exactly once', 1 === $shortcode_calls && ! str_contains( $html, '[direction_regression]' ) );
	$check( 'empty resource category has an explicit message', str_contains( $html, 'No hay documentos disponibles en esta categoría.' ) );
	$check( 'original document URL is retained', str_contains( $html, 'href="https://example.org/archivo.pdf"' ) );
	$ids = array();
	foreach ( $dom->query( '//*[@id]' ) as $node ) {
		$id = $node->getAttribute( 'id' );
		$check( 'unique rendered ID: ' . $id, ! isset( $ids[ $id ] ) );
		$ids[ $id ] = true;
	}
	foreach ( $dom->query( '//main//a[starts-with(@href,"#")]' ) as $link ) {
		$target = rawurldecode( substr( $link->getAttribute( 'href' ), 1 ) );
		$check( 'internal destination exists: ' . $target, isset( $ids[ $target ] ) );
	}
	$fixture[ $key ] = 'Directora <img src=x onerror=alert(1)>';
	$html = $render();
	$dom = $xpath( $html );
	$check( 'custom title is escaped as text', str_contains( $html, 'Directora &lt;img' ) && 0 === $dom->query( '//*[contains(@class,"dm-org__label--director")]//img' )->length );
	$fixture = array( 'sitio_cero_direccion_mapa_url' => 'javascript:alert(1)' );
	$html = $render();
	$check( 'empty optional sections and invalid maps are omitted', ! str_contains( $html, 'id="organizacion"' ) && ! str_contains( $html, 'id="recursos"' ) && ! str_contains( $html, 'javascript:' ) );
} finally {
	remove_filter( 'get_post_metadata', $filter, PHP_INT_MAX );
	remove_shortcode( 'direction_regression' );
	$GLOBALS['wp_query'] = $original_query;
	$GLOBALS['post'] = $original_post;
}

$original_user = get_current_user_id();
$original_input = $_POST;
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
$check( 'an existing administrator is available for permission checks', ! empty( $admins ) );
$writes = array();
$intercept = static function ( $value, $id, $name, $content = null ) use ( &$writes, $direction ) {
	if ( (int) $id === $direction->ID ) {
		$writes[ $name ] = $content;
		return true;
	}
	return $value;
};
add_filter( 'update_post_metadata', $intercept, PHP_INT_MAX, 4 );
add_filter( 'delete_post_metadata', $intercept, PHP_INT_MAX, 4 );
try {
	wp_set_current_user( (int) $admins[0] );
	$nonce = wp_create_nonce( 'sitio_cero_save_direccion_municipal_meta' );
	$_POST = array( 'sitio_cero_direccion_municipal_meta_nonce' => $nonce, $key => wp_slash( '<b>Directora</b> (s)' ) );
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'authorized save sanitizes the label without touching absent fields', array( $key => 'Directora (s)' ) === $writes );
	$writes = array();
	$_POST = array( 'sitio_cero_direccion_municipal_meta_nonce' => $nonce );
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'an absent label preserves stored metadata', array() === $writes );
	$_POST[ $key ] = '';
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'an explicitly empty label is cleared', array_key_exists( $key, $writes ) );
	$writes = array();
	$_POST[ $key ] = array( 'invalid shape' );
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'array input is rejected before any write', array() === $writes );
	$_POST = array( 'sitio_cero_direccion_municipal_meta_nonce' => 'invalid', $key => 'Directora' );
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'invalid nonce cannot save', array() === $writes );
	wp_set_current_user( 0 );
	$_POST['sitio_cero_direccion_municipal_meta_nonce'] = $nonce;
	sitio_cero_save_direccion_municipal_meta( $direction->ID );
	$check( 'anonymous users cannot save', array() === $writes );
} finally {
	remove_filter( 'update_post_metadata', $intercept, PHP_INT_MAX );
	remove_filter( 'delete_post_metadata', $intercept, PHP_INT_MAX );
	wp_set_current_user( $original_user );
	$_POST = $original_input;
}
$check( 'existing metadata is unchanged after all tests', $before === get_post_meta( $direction->ID ) );
echo wp_json_encode( array( 'status' => 'passed', 'count' => count( $checks ), 'checks' => $checks ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . PHP_EOL;
