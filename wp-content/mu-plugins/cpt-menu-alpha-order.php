<?php
/**
 * Plugin Name: CPT Menu Alphabetical Order — compatibility bridge
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;
function concepcion_is_cpt_admin_menu_item( $item ) {
	return function_exists( 'sitio_cero_is_cpt_admin_menu_item' ) && sitio_cero_is_cpt_admin_menu_item( $item ); }
function concepcion_get_cpt_admin_menu_sort_label( $item ) {
	return function_exists( 'sitio_cero_get_cpt_admin_menu_sort_label' ) ? sitio_cero_get_cpt_admin_menu_sort_label( $item ) : ''; }
function concepcion_sort_cpt_admin_menus() {
	if ( function_exists( 'sitio_cero_sort_cpt_admin_menus' ) ) {
		sitio_cero_sort_cpt_admin_menus(); } }
