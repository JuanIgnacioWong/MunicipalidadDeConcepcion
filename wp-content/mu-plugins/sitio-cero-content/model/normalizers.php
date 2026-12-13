<?php
/**
 * Model/normalizers — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allowed decorative icons for editable quick links.
 *
 * @return array Icon identifiers and editor labels.
 */
function sitio_cero_get_participacion_link_icons() {
	return array(
		''         => __( 'Automático', 'sitio-cero' ),
		'folder'   => __( 'Carpeta', 'sitio-cero' ),
		'document' => __( 'Documento', 'sitio-cero' ),
		'form'     => __( 'Formulario', 'sitio-cero' ),
		'screen'   => __( 'Monitor', 'sitio-cero' ),
		'globe'    => __( 'Globo', 'sitio-cero' ),
		'link'     => __( 'Enlace', 'sitio-cero' ),
	);
}

/**
 * Resolve legacy links by destination, independently of their editorial order.
 *
 * @param array $item Stored link.
 * @return string Allowed icon identifier.
 */
function sitio_cero_get_participacion_link_icon( $item ) {
	$icon = is_string( $item['icon'] ?? null ) ? $item['icon'] : '';
	if ( '' !== $icon && isset( sitio_cero_get_participacion_link_icons()[ $icon ] ) ) {
		return $icon;
	}

	$url = is_string( $item['url'] ?? null ) ? $item['url'] : '';
	static $defaults;
	if ( null === $defaults ) {
		$defaults = sitio_cero_get_default_participacion_ciudadana_meta()['hero']['actions'];
	}
	foreach ( $defaults as $default ) {
		if ( wp_parse_url( $url, PHP_URL_PATH ) === wp_parse_url( $default['url'], PHP_URL_PATH )
			&& wp_parse_url( $url, PHP_URL_FRAGMENT ) === wp_parse_url( $default['url'], PHP_URL_FRAGMENT ) ) {
			return $default['icon'];
		}
	}

	return 'link';
}

function sitio_cero_collect_participacion_link_items( $labels, $urls, $targets, $icons = null ) {
	$items   = array();
	$labels  = is_array( $labels ) ? $labels : array();
	$urls    = is_array( $urls ) ? $urls : array();
	$targets = is_array( $targets ) ? $targets : array();
	$count   = max( count( $labels ), count( $urls ), count( $targets ) );

	for ( $i = 0; $i < $count; $i++ ) {
		$label  = isset( $labels[ $i ] ) ? sanitize_text_field( (string) $labels[ $i ] ) : '';
		$url    = isset( $urls[ $i ] ) ? esc_url_raw( (string) $urls[ $i ] ) : '';
		$target = isset( $targets[ $i ] ) && '_blank' === $targets[ $i ] ? '_blank' : '';

		if ( '' === $label && '' === $url ) {
			continue;
		}

		$items[] = array(
			'label'  => $label,
			'url'    => $url,
			'target' => $target,
		);
		if ( is_array( $icons ) ) {
			$icon = is_string( $icons[ $i ] ?? null ) ? $icons[ $i ] : '';

			$items[ count( $items ) - 1 ]['icon'] = isset( sitio_cero_get_participacion_link_icons()[ $icon ] ) ? $icon : '';
		}
	}

	return $items;
}

function sitio_cero_collect_participacion_nav_items( $labels, $urls ) {
	$items  = array();
	$labels = is_array( $labels ) ? $labels : array();
	$urls   = is_array( $urls ) ? $urls : array();
	$count  = max( count( $labels ), count( $urls ) );

	for ( $i = 0; $i < $count; $i++ ) {
		$label = isset( $labels[ $i ] ) ? sanitize_text_field( (string) $labels[ $i ] ) : '';
		$url   = isset( $urls[ $i ] ) ? esc_url_raw( (string) $urls[ $i ] ) : '';

		if ( '' === $label && '' === $url ) {
			continue;
		}

		$items[] = array(
			'label' => $label,
			'url'   => $url,
		);
	}

	return $items;
}

function sitio_cero_collect_participacion_recursos_items( $titles, $anchors, $contents ) {
	$items    = array();
	$titles   = is_array( $titles ) ? $titles : array();
	$anchors  = is_array( $anchors ) ? $anchors : array();
	$contents = is_array( $contents ) ? $contents : array();
	$count    = max( count( $titles ), count( $anchors ), count( $contents ) );

	for ( $i = 0; $i < $count; $i++ ) {
		$title   = isset( $titles[ $i ] ) ? sanitize_text_field( (string) $titles[ $i ] ) : '';
		$anchor  = isset( $anchors[ $i ] ) ? sanitize_title( ltrim( (string) $anchors[ $i ], '#' ) ) : '';
		$content = isset( $contents[ $i ] ) ? sitio_cero_sanitize_direccion_html( (string) $contents[ $i ] ) : '';

		if ( '' === $title && '' === trim( (string) wp_strip_all_tags( $content ) ) ) {
			continue;
		}

		$items[] = array(
			'title'   => $title,
			'anchor'  => $anchor,
			'content' => $content,
		);
	}

	return $items;
}

function sitio_cero_normalize_whatsapp_url( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}

	if ( wp_http_validate_url( $raw ) ) {
		return esc_url_raw( $raw );
	}

	$digits = preg_replace( '/\\D+/', '', $raw );
	if ( '' === $digits ) {
		return '';
	}

	return 'https://wa.me/' . $digits;
}

function sitio_cero_sanitize_evento_date( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
		return '';
	}

	$parts = explode( '-', $value );
	if ( 3 !== count( $parts ) ) {
		return '';
	}

	$year  = (int) $parts[0];
	$month = (int) $parts[1];
	$day   = (int) $parts[2];

	if ( ! checkdate( $month, $day, $year ) ) {
		return '';
	}

	return sprintf( '%04d-%02d-%02d', $year, $month, $day );
}

function sitio_cero_sanitize_evento_time( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	if ( ! preg_match( '/^\d{2}:\d{2}$/', $value ) ) {
		return '';
	}

	$parts = explode( ':', $value );
	if ( 2 !== count( $parts ) ) {
		return '';
	}

	$hours   = (int) $parts[0];
	$minutes = (int) $parts[1];

	if ( $hours < 0 || $hours > 23 || $minutes < 0 || $minutes > 59 ) {
		return '';
	}

	return sprintf( '%02d:%02d', $hours, $minutes );
}

function sitio_cero_sanitize_direccion_html( $value ) {
	return sitio_cero_filter_editorial_html( $value );
}

function sitio_cero_sanitize_css_shorthand( $value, $max_length = 120 ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	$value = preg_replace( '/[^#,%.\-a-zA-Z0-9\s()\/]/', '', $value );
	$value = preg_replace( '/\s+/', ' ', (string) $value );
	$value = trim( (string) $value );

	$max_length = absint( $max_length );
	if ( $max_length <= 0 ) {
		$max_length = 120;
	}

	return substr( $value, 0, $max_length );
}

function sitio_cero_sanitize_direccion_subtabs( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$items = array();

	foreach ( $value as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title   = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
		$content = isset( $item['content'] ) ? sitio_cero_sanitize_direccion_html( (string) $item['content'] ) : '';

		if ( '' === $title && '' === trim( wp_strip_all_tags( $content ) ) ) {
			continue;
		}

		$items[] = array(
			'title'   => $title,
			'content' => $content,
		);
	}

	return $items;
}

function sitio_cero_sanitize_direccion_resource_blocks( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$blocks = array();
	foreach ( $value as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		$title = isset( $block['title'] ) ? sanitize_text_field( (string) $block['title'] ) : '';
		$type  = isset( $block['type'] ) ? sanitize_key( (string) $block['type'] ) : 'documentos';
		if ( ! in_array( $type, array( 'documentos', 'archivos' ), true ) ) {
			$type = 'documentos';
		}

		$html  = isset( $block['html'] ) ? sitio_cero_sanitize_direccion_html( (string) $block['html'] ) : '';
		$links = isset( $block['links'] ) ? sitio_cero_sanitize_aviso_links_textarea( (string) $block['links'] ) : '';

		if (
			'' === $title
			&& '' === trim( (string) wp_strip_all_tags( $html ) )
			&& '' === trim( $links )
		) {
			continue;
		}

		$blocks[] = array(
			'title' => $title,
			'type'  => $type,
			'html'  => $html,
			'links' => $links,
		);
	}

	return $blocks;
}

function sitio_cero_sanitize_direccion_buttons( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$items = array();

	foreach ( $value as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$label  = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
		$url    = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
		$target = isset( $item['target'] ) && '_blank' === $item['target'] ? '_blank' : '';

		if ( '' === $label && '' === $url ) {
			continue;
		}

		$items[] = array(
			'label'  => $label,
			'url'    => $url,
			'target' => $target,
		);
	}

	return $items;
}

function sitio_cero_sanitize_direccion_accordions( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$items = array();

	foreach ( $value as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$title   = isset( $item['title'] ) ? sanitize_text_field( (string) $item['title'] ) : '';
		$content = isset( $item['content'] ) ? sitio_cero_sanitize_direccion_html( (string) $item['content'] ) : '';

		if ( '' === $title && '' === trim( (string) wp_strip_all_tags( $content ) ) ) {
			continue;
		}

		$items[] = array(
			'title'   => $title,
			'content' => $content,
		);
	}

	return $items;
}

function sitio_cero_sanitize_direccion_sections( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$sections            = array();
	$valid_styles        = array( 'paper', 'soft', 'dark' );
	$valid_button_styles = array( 'pill', 'card', 'card-dark' );

	foreach ( $value as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}

		$title   = isset( $section['title'] ) ? sanitize_text_field( (string) $section['title'] ) : '';
		$anchor  = isset( $section['anchor'] ) ? sanitize_title( ltrim( (string) $section['anchor'], '#' ) ) : '';
		$kicker  = isset( $section['kicker'] ) ? sanitize_text_field( (string) $section['kicker'] ) : '';
		$content = isset( $section['content'] ) ? sitio_cero_sanitize_direccion_html( (string) $section['content'] ) : '';

		$style = isset( $section['style'] ) ? sanitize_key( (string) $section['style'] ) : '';
		if ( ! in_array( $style, $valid_styles, true ) ) {
			$style = '';
		}

		$buttons_style = isset( $section['buttons_style'] ) ? sanitize_key( (string) $section['buttons_style'] ) : '';
		if ( ! in_array( $buttons_style, $valid_button_styles, true ) ) {
			$buttons_style = '';
		}

		$buttons    = isset( $section['buttons'] ) ? sitio_cero_sanitize_direccion_buttons( $section['buttons'] ) : array();
		$accordions = isset( $section['accordions'] ) ? sitio_cero_sanitize_direccion_accordions( $section['accordions'] ) : array();
		$subtabs    = isset( $section['subtabs'] ) ? sitio_cero_sanitize_direccion_subtabs( $section['subtabs'] ) : array();

		if (
			'' === $title
			&& '' === $kicker
			&& '' === trim( (string) wp_strip_all_tags( $content ) )
			&& empty( $buttons )
			&& empty( $accordions )
			&& empty( $subtabs )
		) {
			continue;
		}

		$sections[] = array(
			'title'         => $title,
			'anchor'        => $anchor,
			'kicker'        => $kicker,
			'content'       => $content,
			'style'         => $style,
			'buttons_style' => $buttons_style,
			'buttons'       => $buttons,
			'accordions'    => $accordions,
			'subtabs'       => $subtabs,
		);
	}

	return $sections;
}

function sitio_cero_sanitize_attachment_ids_list( $value ) {
	$ids = array();

	if ( is_array( $value ) ) {
		$raw_values = $value;
	} else {
		$raw_values = explode( ',', (string) $value );
	}

	foreach ( $raw_values as $raw_value ) {
		$attachment_id = absint( $raw_value );
		if ( $attachment_id <= 0 ) {
			continue;
		}

		if ( ! in_array( $attachment_id, $ids, true ) ) {
			$ids[] = $attachment_id;
		}
	}

	return $ids;
}

function sitio_cero_sanitize_aviso_file_icon( $value ) {
	$value   = strtolower( trim( (string) $value ) );
	$options = sitio_cero_get_aviso_file_icon_options();
	return isset( $options[ $value ] ) ? $value : '';
}

function sitio_cero_sanitize_aviso_links_textarea( $value ) {
	$value = is_string( $value ) ? $value : '';
	if ( '' === trim( $value ) ) {
		return '';
	}

	$lines = preg_split( '/\r\n|\r|\n/', $value );
	if ( ! is_array( $lines ) ) {
		return '';
	}

	$normalized = array();
	foreach ( $lines as $line ) {
		$line = trim( (string) $line );
		if ( '' === $line ) {
			continue;
		}

		$parts = explode( '|', $line, 3 );
		$label = '';
		$url   = $line;
		$icon  = '';

		if ( 2 === count( $parts ) ) {
			$first       = trim( (string) $parts[0] );
			$second      = trim( (string) $parts[1] );
			$second_icon = sitio_cero_sanitize_aviso_file_icon( $second );

			if ( '' !== esc_url_raw( $first ) && '' !== $second_icon && '' === esc_url_raw( $second ) ) {
				// Legacy shorthand when label is empty: url|icon
				$url  = $first;
				$icon = $second_icon;
			} else {
				$label = sanitize_text_field( $first );
				$url   = $second;
			}
		} elseif ( 3 <= count( $parts ) ) {
			$label = sanitize_text_field( trim( (string) $parts[0] ) );
			$url   = trim( (string) $parts[1] );
			$icon  = sitio_cero_sanitize_aviso_file_icon( (string) $parts[2] );
		}

		$url = esc_url_raw( $url );
		if ( '' === $url ) {
			continue;
		}

		if ( '' === $label ) {
			$normalized_line = $url;
		} else {
			$normalized_line = $label . '|' . $url;
		}

		if ( '' !== $icon ) {
			$normalized_line .= '|' . $icon;
		}

		$normalized[] = $normalized_line;
	}

	return implode( "\n", $normalized );
}

function sitio_cero_sanitize_tramite_custom_css( $css ) {
	return sitio_cero_filter_scoped_css( $css );
}

function sitio_cero_sanitize_google_menu_icon_name( $icon_name ) {
	$icon_name = strtolower( trim( (string) $icon_name ) );
	$icon_name = preg_replace( '/[^a-z0-9_]/', '', $icon_name );

	$allowed_icons = sitio_cero_get_google_menu_icon_options();
	if ( ! isset( $allowed_icons[ $icon_name ] ) ) {
		return '';
	}

	return $icon_name;
}

function sitio_cero_plan_regulador_normalize_documents( $documents ) {
	if ( ! is_array( $documents ) ) {
		return array();
	}

	$valid_types = array_keys( sitio_cero_get_plan_regulador_document_types() );
	$clean       = array();

	foreach ( $documents as $document ) {
		if ( ! is_array( $document ) ) {
			continue;
		}

		$title    = isset( $document['title'] ) ? sanitize_text_field( (string) $document['title'] ) : '';
		$url      = isset( $document['url'] ) ? esc_url_raw( (string) $document['url'] ) : '';
		$type     = isset( $document['type'] ) ? sanitize_key( (string) $document['type'] ) : '';
		$date     = isset( $document['date'] ) ? sanitize_text_field( (string) $document['date'] ) : '';
		$label    = isset( $document['label'] ) ? sanitize_text_field( (string) $document['label'] ) : '';
		$featured = ! empty( $document['featured'] ) ? '1' : '';

		if ( ! in_array( $type, $valid_types, true ) ) {
			$type = '';
		}

		if ( '' === $title && '' === $url ) {
			continue;
		}

		$clean[] = array(
			'title'    => $title,
			'url'      => $url,
			'type'     => $type,
			'date'     => $date,
			'label'    => $label,
			'featured' => $featured,
		);
	}

	return $clean;
}

function sitio_cero_sanitize_plan_regulador_document_groups( $groups ) {
	if ( is_string( $groups ) ) {
		$decoded = json_decode( $groups, true );
		$groups  = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $groups ) ) {
		return array();
	}

	$valid_categories = array_keys( sitio_cero_get_plan_regulador_group_categories() );
	$clean_groups     = array();

	foreach ( $groups as $group_index => $group ) {
		if ( ! is_array( $group ) ) {
			continue;
		}

		$title         = isset( $group['title'] ) ? sanitize_text_field( (string) $group['title'] ) : '';
		$year          = isset( $group['year'] ) ? sanitize_text_field( (string) $group['year'] ) : '';
		$category      = isset( $group['category'] ) ? sanitize_key( (string) $group['category'] ) : '';
		$description   = isset( $group['description'] ) ? sanitize_textarea_field( (string) $group['description'] ) : '';
		$visual_column = isset( $group['visual_column'] ) ? sanitize_key( (string) $group['visual_column'] ) : 'right';
		$manual_order  = isset( $group['manual_order'] ) ? absint( $group['manual_order'] ) : absint( $group_index );
		$documents     = isset( $group['documents'] ) ? sitio_cero_plan_regulador_normalize_documents( $group['documents'] ) : array();

		if ( ! in_array( $category, $valid_categories, true ) ) {
			$category = '';
		}
		if ( ! in_array( $visual_column, array( 'left', 'right' ), true ) ) {
			$visual_column = 'right';
		}

		if ( '' === $title && empty( $documents ) ) {
			continue;
		}

		$clean_groups[] = array(
			'title'         => $title,
			'year'          => $year,
			'category'      => $category,
			'description'   => $description,
			'visual_column' => $visual_column,
			'manual_order'  => $manual_order,
			'documents'     => $documents,
		);
	}

	return $clean_groups;
}

function sitio_cero_sanitize_agenda_channel_row( $row ) {
	if ( ! is_array( $row ) ) {
		return null;
	}

	$icon        = isset( $row['icon'] ) ? sanitize_text_field( (string) $row['icon'] ) : '';
	$title       = isset( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '';
	$description = isset( $row['description'] ) ? sanitize_textarea_field( (string) $row['description'] ) : '';
	$url         = isset( $row['url'] ) ? esc_url_raw( (string) $row['url'] ) : '';
	$target      = isset( $row['target'] ) ? sanitize_key( (string) $row['target'] ) : '_self';
	$visible     = isset( $row['visible'] ) && '1' === (string) $row['visible'];
	$order       = isset( $row['order'] ) ? (int) $row['order'] : 0;

	if ( '_blank' !== $target ) {
		$target = '_self';
	}

	if ( '' === $title && '' === $description && '' === $url ) {
		return null;
	}

	return array(
		'icon'        => $icon,
		'title'       => $title,
		'description' => $description,
		'url'         => $url,
		'target'      => $target,
		'visible'     => $visible,
		'order'       => $order,
	);
}

function sitio_cero_sanitize_agenda_channels_rows( $rows ) {
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$normalized = array();
	foreach ( $rows as $row ) {
		$clean_row = sitio_cero_sanitize_agenda_channel_row( $row );
		if ( is_array( $clean_row ) ) {
			$normalized[] = $clean_row;
		}
	}

	usort(
		$normalized,
		function ( $a, $b ) {
			$a_order = isset( $a['order'] ) ? (int) $a['order'] : 0;
			$b_order = isset( $b['order'] ) ? (int) $b['order'] : 0;
			if ( $a_order === $b_order ) {
				return 0;
			}

			return ( $a_order < $b_order ) ? -1 : 1;
		}
	);

	return $normalized;
}
