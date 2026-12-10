<?php
/**
 * Plugin Name: Concepción — modelo de contenido
 * Description: Tipos de contenido, campos y operaciones administrativas independientes del tema.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.2
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

// Loading after the theme also permits a code-only upgrade from the legacy theme.
add_action(
	'after_setup_theme',
	static function () {
		define( 'SITIO_CERO_CONTENT_PATH', __DIR__ . '/sitio-cero-content' );
		define( 'SITIO_CERO_CONTENT_URL', plugin_dir_url( __FILE__ ) . 'sitio-cero-content' );
		require_once SITIO_CERO_CONTENT_PATH . '/model/i18n.php';
		if ( function_exists( 'sitio_cero_register_noticia_post_type' ) ) {
			return;
		}
		$configuration = json_decode( file_get_contents( SITIO_CERO_CONTENT_PATH . '/config/fields.json' ), true, 64, JSON_THROW_ON_ERROR );
		foreach ( $configuration['modules'] as $module ) {
			require_once SITIO_CERO_CONTENT_PATH . '/' . $module . '.php';
		}
		do_action( 'sitio_cero_content_loaded' );
	},
	-1000
);
