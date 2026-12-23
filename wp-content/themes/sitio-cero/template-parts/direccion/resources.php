<?php
/**
 * Adapt direction resource blocks to the existing participation topic directory.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$resources = array();
foreach ( $args['blocks'] as $block ) {
	$content = $block['html'];
	if ( $block['items'] ) {
		$content .= '<ul class="pc-list" role="list">';
		foreach ( $block['items'] as $item ) {
			if ( empty( $item['url'] ) ) {
				continue;
			}
			$content .= '<li><a class="pc-link" href="' . esc_url( $item['url'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $item['label'] ) . '</a></li>';
		}
		$content .= '</ul>';
	}
	if ( '' === trim( $content ) ) {
		$content = '<p class="dm-resource-empty">' . esc_html__( 'No hay documentos disponibles en esta categoría.', 'sitio-cero' ) . '</p>';
	}
	$resources[] = array(
		'title'   => $block['title'],
		'anchor'  => '',
		'content' => $content,
	);
}

get_template_part(
	'template-parts/participation/resource-directory',
	null,
	array(
		'resources' => $resources,
		'used_ids'  => $args['used_ids'],
	)
);
