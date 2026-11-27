<?php
/**
 * Compatibility path; installation actions now belong to the content MU-plugin.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
// A cached legacy functions.php may still require this path during an upgrade.
if ( ! function_exists( 'sitio_cero_setup_guard' ) ) {
	require_once WPMU_PLUGIN_DIR . '/sitio-cero-content/model/installation.php';
}
