<?php
/**
 * Shared interface translations for the content plugin and its companion theme.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

load_muplugin_textdomain( 'sitio-cero', 'sitio-cero-content/languages' );

/**
 * Add translations and cache versions only to enqueued project assets.
 *
 * @return void
 */
function sitio_cero_prepare_asset_translations() {
	$scripts   = wp_scripts();
	$locations = array(
		SITIO_CERO_CONTENT_URL . '/assets/js/' => SITIO_CERO_CONTENT_PATH . '/assets/js/',
		get_theme_root_uri( 'sitio-cero' ) . '/sitio-cero/assets/js/' => get_theme_root( 'sitio-cero' ) . '/sitio-cero/assets/js/',
	);
	foreach ( $scripts->queue as $handle ) {
		$script = $scripts->registered[ $handle ] ?? null;
		if ( ! $script || ! is_string( $script->src ) ) {
			continue;
		}
		foreach ( $locations as $url => $directory ) {
			if ( 0 !== strpos( $script->src, $url ) ) {
				continue;
			}
			$filename = basename( wp_parse_url( $script->src, PHP_URL_PATH ) );
			if ( ! preg_match( '/^[a-z0-9-]+\.js$/D', $filename ) || ! is_file( $directory . $filename ) ) {
				continue;
			}
			$script->deps = array_values( array_unique( array_merge( $script->deps, array( 'wp-i18n', 'wp-escape-html' ) ) ) );
			$script->ver  = (string) filemtime( $directory . $filename );
			wp_set_script_translations( $handle, 'sitio-cero', SITIO_CERO_CONTENT_PATH . '/languages' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'sitio_cero_prepare_asset_translations', PHP_INT_MAX );
add_action( 'admin_enqueue_scripts', 'sitio_cero_prepare_asset_translations', PHP_INT_MAX );
add_action( 'wp_print_footer_scripts', 'sitio_cero_prepare_asset_translations', 0 );
