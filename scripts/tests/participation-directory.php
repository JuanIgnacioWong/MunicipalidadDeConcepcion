<?php
/**
 * Read-only regression test. Run with: php participation-directory.php /path/to/wp-load.php.
 * An optional second argument overrides the resource-directory template path.
 */

if ( PHP_SAPI !== 'cli' || empty( $argv[1] ) ) {
	exit( 1 );
}

defined( 'DISABLE_WP_CRON' ) || define( 'DISABLE_WP_CRON', true );
require $argv[1];

$template = $argv[2] ?? dirname( __DIR__, 2 ) . '/wp-content/themes/sitio-cero/template-parts/participation/resource-directory.php';
$calls    = 0;
add_shortcode(
	'participation_directory_test',
	static function () use ( &$calls ) {
		++$calls;
		return '<div id="recursos-informes">Informe editorial</div>';
	}
);

$args = array(
	'used_ids'  => array( 'recursos', 'mecanismos', 'ccosoc' ),
	'resources' => array(
		array(
			'title'   => 'Antecedentes',
			'anchor'  => 'mecanismos',
			'content' => '<div id="recursos-documentos">Editorial</div><div id="recursos-temas">Temas</div><ul class="pc-list"><li><a href="https://example.org/archivo.pdf">Archivo</a></li></ul>[participation_directory_test]',
		),
		array( 'title' => 'Documentos', 'anchor' => '', 'content' => '<p>Documento principal</p>' ),
		array( 'title' => 'Documentos', 'anchor' => '', 'content' => '<p>Documento adicional</p>' ),
		array( 'title' => 'Informes', 'anchor' => '', 'content' => '<p>Informes</p>' ),
		array( 'title' => 'Planes', 'anchor' => '', 'content' => '<p>Planes</p>' ),
		array(
			'title'   => 'Consejo',
			'anchor'  => 'ccosoc',
			'content' => '<div id="recursos-documentos-2">Otro ID editorial</div><div id="recursos-planes">Plan editorial posterior</div>',
		),
	),
);
foreach ( $args['resources'] as &$resource ) {
	$resource['content'] = sitio_cero_sanitize_direccion_html( $resource['content'] );
}
unset( $resource );

ob_start();
require $template;
$html = ob_get_clean();
remove_shortcode( 'participation_directory_test' );

$processor = new WP_HTML_Tag_Processor( $html );
$ids       = array();
$panels    = array();
$topics    = array();
$list_role = false;
while ( $processor->next_tag() ) {
	$id = $processor->get_attribute( 'id' );
	if ( is_string( $id ) && '' !== $id ) {
		if ( isset( $ids[ $id ] ) ) {
			throw new RuntimeException( 'Duplicate rendered ID: ' . $id );
		}
		$ids[ $id ] = true;
	}
	if ( $processor->has_class( 'participation-resource' ) ) {
		$panels[] = $id;
	}
	if ( 'A' === $processor->get_tag() ) {
		$href = $processor->get_attribute( 'href' );
		if ( is_string( $href ) && str_starts_with( $href, '#' ) && ! $processor->has_class( 'participation-resource__back' ) ) {
			$topics[] = rawurldecode( substr( $href, 1 ) );
		}
	}
	if ( 'UL' === $processor->get_tag() && $processor->has_class( 'pc-list' ) ) {
		$list_role = 'list' === $processor->get_attribute( 'role' );
	}
}

$expected = array( 'mecanismos', 'recursos-documentos-3', 'recursos-documentos-4', 'recursos-informes-2', 'recursos-planes-2', 'ccosoc' );
if ( $panels !== $expected || $topics !== $panels ) {
	throw new RuntimeException( 'Topic links do not point to the expected unique panels.' );
}
if ( ! isset( $ids['recursos-temas-2'] ) || ! $list_role || 1 !== $calls ) {
	throw new RuntimeException( 'Index ID, list semantics or single shortcode expansion regressed.' );
}
if ( ! str_contains( $html, 'href="https://example.org/archivo.pdf"' ) ) {
	throw new RuntimeException( 'The original document link changed.' );
}
echo "Participation directory: unique IDs, forward collisions, topic targets, saved anchors, shortcode output and document links passed.\n";
