<?php
/**
 * Field contracts, bounded input validation and editorial security policy.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_field_contracts() {
	static $contracts;
	if ( null === $contracts ) {
		$contracts = json_decode( file_get_contents( SITIO_CERO_CONTENT_PATH . '/config/fields.json' ), true, 64, JSON_THROW_ON_ERROR );
	}
	return $contracts;
}

function sitio_cero_contract_shape_is_valid( $value, $schema, &$nodes = 0 ) {
	if ( ++$nodes > 5000 ) {
		return false;
	}
	$kind = $schema['kind'];
	if ( 'gallery_input' === $kind ) {
		return ( is_string( $value ) && strlen( $value ) <= 10000 && substr_count( $value, ',' ) < 500 && 1 === preg_match( '/^\s*(?:\d+\s*(?:,\s*\d+\s*)*)?$/D', $value ) ) || ( is_array( $value ) && sitio_cero_contract_shape_is_valid(
			$value,
			array(
				'kind'  => 'list',
				'items' => array( 'kind' => 'integer' ),
			),
			$nodes
		) );
	}
	if ( in_array( $kind, array( 'list', 'map', 'object' ), true ) ) {
		if ( ! is_array( $value ) || count( $value ) > 500 ) {
			return false;
		}
		foreach ( $value as $key => $item ) {
			if ( 'object' === $kind ) {
				if ( ! isset( $schema['properties'][ $key ] ) || ! sitio_cero_contract_shape_is_valid( $item, $schema['properties'][ $key ], $nodes ) ) {
					return false;
				}
			} elseif ( ! ctype_digit( (string) $key ) || ! sitio_cero_contract_shape_is_valid( $item, $schema['items'], $nodes ) ) {
				return false;
			}
		}
		return true;
	}
	if ( ! is_scalar( $value ) || strlen( (string) $value ) > 1000000 ) {
		return false;
	}
	if ( isset( $schema['choices'] ) ) {
		return in_array( (string) $value, $schema['choices'], true );
	}
	if ( in_array( $kind, array( 'integer', 'attachment_document' ), true ) ) {
		return (bool) preg_match( '/^-?\d+$/D', (string) $value );
	}
	if ( 'boolean' === $kind ) {
		return in_array( $value, array( true, false, 1, 0, '1', '0', '' ), true );
	}
	if ( 'url' === $kind && '' !== trim( (string) $value ) ) {
		return '' !== esc_url_raw( $value );
	}
	if ( 'email' === $kind && '' !== trim( (string) $value ) ) {
		return false !== is_email( $value );
	}
	return true;
}

function sitio_cero_invalid_editor_request() {
	add_filter(
		'redirect_post_location',
		static function ( $url ) {
			return add_query_arg( 'sitio_cero_invalid_fields', '1', $url );
		}
	);
	return false;
}

function sitio_cero_validate_editor_request( $callback, $post_id ) {
	$handlers = sitio_cero_field_contracts()['handlers'];
	if ( ! isset( $handlers[ $callback ] ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return false;
	}
	$handler     = $handlers[ $callback ];
	$types       = '*seo' === $handler['post_type'] ? sitio_cero_get_seo_supported_post_types() : array( $handler['post_type'] );
	$is_eligible = in_array( get_post_type( $post_id ), $types, true )
		|| ( ! empty( $handler['allow_legacy_directory_page'] ) && sitio_cero_is_legacy_directory_page( get_post( $post_id ) ) );
	if ( ! $is_eligible || ! isset( $_POST[ $handler['nonce'] ] ) || ! is_string( $_POST[ $handler['nonce'] ] ) || ! wp_verify_nonce( wp_unslash( $_POST[ $handler['nonce'] ] ), $handler['nonce_action'] ) ) {
		return false;
	}
	foreach ( $handler['fields'] as $name => $field ) {
		if ( ! array_key_exists( $name, $_POST ) ) {
			continue;
		}
		$schema = $field['schema'];
		if ( 'css' === $schema['kind'] && ! current_user_can( 'manage_options' ) ) {
			// An editor may save the rest of the form without erasing existing CSS.
			unset( $_POST[ $name ] );
			continue;
		}
		if ( in_array( $name, array( 'sitio_cero_noticia_gallery_ids', 'sitio_cero_concurso_documentos' ), true ) && ! current_user_can( 'upload_files' ) ) {
			unset( $_POST[ $name ] );
			continue;
		}
		$nodes = 0;
		if ( ! sitio_cero_contract_shape_is_valid( wp_unslash( $_POST[ $name ] ), $schema, $nodes ) ) {
			return sitio_cero_invalid_editor_request();
		}
		if ( 'css' === $schema['kind'] && '' !== trim( wp_unslash( $_POST[ $name ] ) ) && '' === sitio_cero_filter_scoped_css( wp_unslash( $_POST[ $name ] ) ) ) {
			return sitio_cero_invalid_editor_request();
		}
		if ( 'sitio_cero_noticia_gallery_ids' === $name ) {
			foreach ( sitio_cero_sanitize_attachment_ids_list( wp_unslash( $_POST[ $name ] ) ) as $id ) {
				if ( ! sitio_cero_attachment_can_be_associated( $id, 'image' ) ) {
					return sitio_cero_invalid_editor_request();
				}
			}
		}
		if ( 'sitio_cero_concurso_documentos' === $name ) {
			foreach ( wp_unslash( $_POST[ $name ] ) as $row ) {
				if ( ! empty( $row['id'] ) && ! sitio_cero_attachment_can_be_associated( (int) $row['id'], 'document' ) ) {
					return sitio_cero_invalid_editor_request();
				}
			}
		}
	}
	return true;
}

add_action(
	'admin_notices',
	static function () {
		if ( isset( $_GET['sitio_cero_invalid_fields'] ) && is_string( $_GET['sitio_cero_invalid_fields'] ) && '1' === wp_unslash( $_GET['sitio_cero_invalid_fields'] ) && current_user_can( 'edit_posts' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Los campos personalizados no se actualizaron porque la solicitud contenía datos inválidos. Revisa los campos y vuelve a guardar.', 'sitio-cero' ) . '</p></div>';
		}
	}
);

function sitio_cero_embed_url_is_allowed( $url ) {
	$parts = wp_parse_url( $url );
	if ( ! is_array( $parts ) || 'https' !== ( $parts['scheme'] ?? '' ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || ( isset( $parts['port'] ) && 443 !== $parts['port'] ) ) {
		return false;
	}
	$providers = array(
		'www.youtube.com'          => '#^/embed/[a-zA-Z0-9_-]+$#',
		'www.youtube-nocookie.com' => '#^/embed/[a-zA-Z0-9_-]+$#',
		'player.vimeo.com'         => '#^/video/\d+$#',
		'www.google.com'           => '#^/maps/embed(?:/|$)#',
		'www.openstreetmap.org'    => '#^/export/embed\.html$#',
	);
	$host      = strtolower( $parts['host'] ?? '' );
	return isset( $providers[ $host ] ) && 1 === preg_match( $providers[ $host ], $parts['path'] ?? '' );
}

function sitio_cero_filter_editorial_html( $html ) {
	if ( ! is_string( $html ) ) {
		return '';
	}
	$html = wp_kses( $html, sitio_cero_get_direccion_allowed_html() );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'IFRAME' ) ) {
		$src = $tags->get_attribute( 'src' );
		if ( ! is_string( $src ) || ! sitio_cero_embed_url_is_allowed( $src ) ) {
			$tags->remove_attribute( 'src' );
			$tags->set_attribute( 'title', __( 'Contenido incrustado no permitido', 'sitio-cero' ) );
		}
		$tags->remove_attribute( 'srcdoc' );
	}
	return trim( $tags->get_updated_html() );
}

function sitio_cero_css_declarations_are_allowed( $css ) {
	foreach ( explode( ';', $css ) as $declaration ) {
		if ( '' === trim( $declaration ) ) {
			continue;
		}
		if ( ! preg_match( '/^\s*([a-z-]+)\s*:\s*(.+)$/s', $declaration, $match ) || '' === safecss_filter_attr( $declaration ) ) {
			return false;
		}
		// Custom variables could later carry unvalidated URLs into another rule.
		if ( str_starts_with( $match[1], '--' ) ) {
			return false;
		}
	}
	return true;
}

function sitio_cero_css_blocks_are_allowed( $css, $depth = 0 ) {
	if ( $depth > 4 ) {
		return false;
	}
	$position = 0;
	$length   = strlen( $css );
	while ( $position < $length ) {
		if ( '' === trim( substr( $css, $position ) ) ) {
			return true;
		}
		$open = strpos( $css, '{', $position );
		if ( false === $open ) {
			return false;
		}
		$header = trim( substr( $css, $position, $open - $position ) );
		$level  = 1;
		$end    = $open + 1;
		for ( ; $end < $length && $level; $end++ ) {
			$level += '{' === $css[ $end ] ? 1 : ( '}' === $css[ $end ] ? -1 : 0 );
		}
		if ( $level ) {
			return false;
		}
		$body = substr( $css, $open + 1, $end - $open - 2 );
		if ( str_starts_with( $header, '@media ' ) ) {
			if ( ! preg_match( '/^@media [a-zA-Z0-9\s():.\-]+$/D', $header ) || ! sitio_cero_css_blocks_are_allowed( $body, $depth + 1 ) ) {
				return false;
			}
		} else {
			foreach ( explode( ',', $header ) as $selector ) {
				if ( ! preg_match( '/^SCOPEROOT(?:$|[\s.:#\[>])/', trim( $selector ) ) || preg_match( '/[+~@{}]/', $selector ) ) {
					return false;
				}
			}
			if ( false !== strpos( $body, '{' ) || false !== strpos( $body, '}' ) || ! sitio_cero_css_declarations_are_allowed( $body ) ) {
				return false;
			}
		}
		$position = $end;
	}
	return true;
}

function sitio_cero_filter_scoped_css( $css ) {
	if ( ! is_string( $css ) || strlen( $css ) > 20000 || preg_match( '/[<>\\\\\x00-\x08\x0b\x0c\x0e-\x1f]|\/\*|url\s*\(|expression\s*\(|@(?:import|supports|font-face|keyframes)|(?:behavior|-moz-binding)\s*:/i', $css ) ) {
		return '';
	}
	$css     = trim( $css );
	$checked = str_replace( '{{selector}}', 'SCOPEROOT', $css );
	$allowed = false === strpos( $checked, '{' ) && false === strpos( $checked, '}' )
		? sitio_cero_css_declarations_are_allowed( $checked )
		: sitio_cero_css_blocks_are_allowed( $checked );
	return $allowed ? $css : '';
}

function sitio_cero_attachment_can_be_associated( $id, $kind ) {
	$post = get_post( $id );
	if ( ! $post instanceof WP_Post || 'attachment' !== $post->post_type || in_array( $post->post_status, array( 'trash', 'auto-draft' ), true ) || ! current_user_can( 'upload_files' ) || ! current_user_can( 'read_post', $id ) ) {
		return false;
	}
	$path = get_attached_file( $id );
	if ( ! is_string( $path ) || ! is_file( $path ) ) {
		return false;
	}
	$mime = get_post_mime_type( $id );
	if ( 'image' === $kind ) {
		$checked = wp_check_filetype( $path );
		return in_array( $mime, array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif' ), true ) && $mime === wp_get_image_mime( $path ) && $mime === $checked['type'];
	}
	$allowed   = array(
		'application/pdf'                                => array( 'pdf' ),
		'application/msword'                             => array( 'doc' ),
		'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => array( 'docx' ),
		'application/vnd.ms-excel'                       => array( 'xls' ),
		'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => array( 'xlsx' ),
		'application/vnd.oasis.opendocument.text'        => array( 'odt' ),
		'application/vnd.oasis.opendocument.spreadsheet' => array( 'ods' ),
		'text/plain'                                     => array( 'txt' ),
		'text/csv'                                       => array( 'csv' ),
		'application/zip'                                => array( 'zip' ),
	);
	$extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	if ( ! isset( $allowed[ $mime ] ) || ! in_array( $extension, $allowed[ $mime ], true ) ) {
		return false;
	}
	$actual  = ( new finfo( FILEINFO_MIME_TYPE ) )->file( $path );
	$aliases = array( $mime );
	if ( in_array( $extension, array( 'docx', 'xlsx', 'odt', 'ods', 'zip' ), true ) ) {
		$aliases[] = 'application/zip';
		$aliases[] = 'application/x-zip-compressed';
	}
	if ( in_array( $extension, array( 'doc', 'xls' ), true ) ) {
		$aliases[] = 'application/CDFV2';
		$aliases[] = 'application/x-ole-storage';
	}
	if ( 'text/csv' === $mime ) {
		$aliases[] = 'text/plain';
	}
	return in_array( $actual, $aliases, true );
}

function sitio_cero_sanitize_contract_value( $value, $schema ) {
	$kind = $schema['kind'];
	if ( in_array( $kind, array( 'list', 'map', 'object' ), true ) ) {
		$clean = array();
		foreach ( is_array( $value ) ? $value : array() as $key => $item ) {
			$child = 'object' === $kind ? ( $schema['properties'][ $key ] ?? null ) : $schema['items'];
			if ( ! $child ) {
				continue;
			}
			$nodes = 0;
			if ( ! sitio_cero_contract_shape_is_valid( $item, $child, $nodes ) ) {
				continue;
			}
			$filtered = sitio_cero_sanitize_contract_value( $item, $child );
			if ( 'list' === $kind && isset( $child['properties']['id'] ) && 'attachment_document' === $child['properties']['id']['kind'] && empty( $filtered['id'] ) ) {
				continue;
			}
			if ( 'list' === $kind ) {
				$clean[] = $filtered;
			} else {
				$clean[ $key ] = $filtered;
			}
		}
		return $clean;
	}
	if ( ! is_scalar( $value ) ) {
		return '';
	}
	if ( isset( $schema['choices'] ) && ! in_array( (string) $value, $schema['choices'], true ) ) {
		return $schema['choices'][0];
	}
	switch ( $kind ) {
		case 'url':
			return esc_url_raw( $value );
		case 'html':
			return sitio_cero_filter_editorial_html( (string) $value );
		case 'post_html':
			return wp_kses_post( (string) $value );
		case 'css':
			return sitio_cero_filter_scoped_css( (string) $value );
		case 'email':
			return sanitize_email( $value );
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'slug':
			return sanitize_title( $value );
		case 'integer':
			return (int) $value;
		case 'boolean':
			return in_array( $value, array( true, 1, '1' ), true );
		case 'date':
			return sitio_cero_sanitize_evento_date( $value );
		case 'time':
			return sitio_cero_sanitize_evento_time( $value );
		case 'links':
			return sitio_cero_sanitize_aviso_links_textarea( (string) $value );
		case 'attachment_document':
			return sitio_cero_attachment_can_be_associated( (int) $value, 'document' ) ? (int) $value : 0;
		case 'gallery':
			$ids = sitio_cero_sanitize_attachment_ids_list( $value );
			return implode(
				',',
				array_filter(
					$ids,
					static function ( $id ) {
						return sitio_cero_attachment_can_be_associated( $id, 'image' );
					}
				)
			);
		case 'menu_icon':
			return str_starts_with( (string) $value, 'google:' ) ? 'google:' . sitio_cero_sanitize_google_menu_icon_name( substr( $value, 7 ) ) : sanitize_text_field( $value );
		default:
			return sanitize_text_field( $value );
	}
}
