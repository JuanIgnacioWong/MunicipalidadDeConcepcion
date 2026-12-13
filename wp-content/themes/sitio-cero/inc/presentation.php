<?php
/**
 * Theme/presentation — existing public function names retained.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_should_render_breadcrumbs() {
	if ( is_admin() ) {
		return false;
	}

	if ( is_front_page() || is_home() ) {
		return false;
	}

	return true;
}

function sitio_cero_get_term_breadcrumb_items( $term ) {
	$items = array();
	if ( ! $term instanceof WP_Term ) {
		return $items;
	}

	$ancestors = array_reverse( get_ancestors( (int) $term->term_id, (string) $term->taxonomy, 'taxonomy' ) );
	foreach ( $ancestors as $ancestor_id ) {
		$ancestor = get_term( (int) $ancestor_id, (string) $term->taxonomy );
		if ( ! $ancestor instanceof WP_Term || is_wp_error( $ancestor ) ) {
			continue;
		}

		$ancestor_link = get_term_link( $ancestor );
		$items[]       = array(
			'label' => (string) $ancestor->name,
			'url'   => ! is_wp_error( $ancestor_link ) ? (string) $ancestor_link : '',
		);
	}

	$term_link = get_term_link( $term );
	$items[]   = array(
		'label' => (string) $term->name,
		'url'   => ! is_wp_error( $term_link ) ? (string) $term_link : '',
	);

	return $items;
}

function sitio_cero_get_breadcrumb_items() {
	$items = array(
		array(
			'label' => __( 'Inicio', 'sitio-cero' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_search() ) {
		$items[] = array(
			'label' => sprintf( /* translators: %s: search query. */ __( 'Búsqueda: %s', 'sitio-cero' ), get_search_query() ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_404() ) {
		$items[] = array(
			'label' => __( 'Página no encontrada', 'sitio-cero' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_post_type_archive() ) {
		$post_type = get_query_var( 'post_type' );
		if ( is_array( $post_type ) ) {
			$post_type = reset( $post_type );
		}
		$post_type_obj = is_string( $post_type ) ? get_post_type_object( $post_type ) : null;
		$items[]       = array(
			'label' => $post_type_obj ? (string) $post_type_obj->labels->name : __( 'Archivo', 'sitio-cero' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$term_items = sitio_cero_get_term_breadcrumb_items( $term );
			if ( ! empty( $term_items ) ) {
				$last_index = count( $term_items ) - 1;
				foreach ( $term_items as $index => $term_item ) {
					if ( ! is_array( $term_item ) ) {
						continue;
					}
					if ( $index === $last_index ) {
						$term_item['url'] = '';
					}
					$items[] = $term_item;
				}
			}
		}
		return $items;
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id <= 0 ) {
			return $items;
		}

		$post_type = (string) get_post_type( $post_id );

		if ( 'page' === $post_type ) {
			$ancestors = array_reverse( get_post_ancestors( $post_id ) );
			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'label' => get_the_title( (int) $ancestor_id ),
					'url'   => get_permalink( (int) $ancestor_id ),
				);
			}

			$items[] = array(
				'label' => get_the_title( $post_id ),
				'url'   => '',
			);
			return $items;
		}

		if ( 'post' === $post_type ) {
			$page_for_posts = (int) get_option( 'page_for_posts' );
			if ( $page_for_posts > 0 ) {
				$items[] = array(
					'label' => get_the_title( $page_for_posts ),
					'url'   => get_permalink( $page_for_posts ),
				);
			}

			$categories = get_the_category( $post_id );
			if ( is_array( $categories ) && ! empty( $categories ) && $categories[0] instanceof WP_Term ) {
				$term_items = sitio_cero_get_term_breadcrumb_items( $categories[0] );
				if ( ! empty( $term_items ) ) {
					foreach ( $term_items as $term_item ) {
						if ( ! is_array( $term_item ) ) {
							continue;
						}
						$items[] = $term_item;
					}
				}
			}
		} else {
			$archive_url   = get_post_type_archive_link( $post_type );
			$post_type_obj = get_post_type_object( $post_type );
			if ( is_string( $archive_url ) && '' !== trim( $archive_url ) && $post_type_obj ) {
				$items[] = array(
					'label' => (string) $post_type_obj->labels->name,
					'url'   => $archive_url,
				);
			}
		}

		$items[] = array(
			'label' => get_the_title( $post_id ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_author() ) {
		$author  = get_queried_object();
		$items[] = array(
			'label' => $author instanceof WP_User ? (string) $author->display_name : __( 'Autor', 'sitio-cero' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_date() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
		return $items;
	}

	$title = wp_strip_all_tags( get_the_archive_title() );
	if ( '' !== trim( $title ) ) {
		$items[] = array(
			'label' => $title,
			'url'   => '',
		);
	}

	return $items;
}

function sitio_cero_render_breadcrumbs( $current_url = '' ) {
	if ( ! sitio_cero_should_render_breadcrumbs() ) {
		return;
	}

	$items = sitio_cero_get_breadcrumb_items();
	if ( ! is_array( $items ) || count( $items ) < 2 ) {
		return;
	}

	echo '<div class="site-breadcrumbs" aria-label="' . esc_attr__( 'Miga de pan', 'sitio-cero' ) . '">';
	echo '<div class="container">';
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Miga de pan', 'sitio-cero' ) . '">';
	echo '<ol class="breadcrumbs__list">';

	$last_index = count( $items ) - 1;
	foreach ( $items as $index => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$label = isset( $item['label'] ) ? trim( (string) $item['label'] ) : '';
		$url   = isset( $item['url'] ) ? trim( (string) $item['url'] ) : '';
		if ( '' === $label ) {
			continue;
		}

		$is_current = $index === $last_index;
		echo '<li class="breadcrumbs__item">';
		if ( ! $is_current && '' !== $url ) {
			echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
		} elseif ( $is_current && $current_url ) {
			echo '<a href="' . esc_url( $current_url ) . '" aria-current="page">' . esc_html( $label ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $label ) . '</span>';
		}
		echo '</li>';
	}

	echo '</ol>';
	echo '</nav>';
	echo '</div>';
	echo '</div>';
}

function sitio_cero_enqueue_direccion_custom_css() {
	if ( ! is_singular( 'direccion_municipal' ) ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return;
	}

	$custom_css = get_post_meta( $post_id, 'sitio_cero_direccion_custom_css', true );
	if ( ! is_string( $custom_css ) || '' === trim( $custom_css ) ) {
		return;
	}

	$clean_css = function_exists( 'sitio_cero_sanitize_tramite_custom_css' )
		? sitio_cero_sanitize_tramite_custom_css( $custom_css )
		: trim( (string) wp_kses( (string) $custom_css, array() ) );

	if ( '' === $clean_css ) {
		return;
	}

	$selector          = '#direccion-municipal-' . $post_id;
	$custom_css_output = false !== strpos( $clean_css, '{{selector}}' )
		? str_replace( '{{selector}}', $selector, $clean_css )
		: $selector . ' { ' . $clean_css . ' }';

	wp_add_inline_style( 'sitio-cero-main', $custom_css_output );
}
add_action( 'wp_enqueue_scripts', 'sitio_cero_enqueue_direccion_custom_css', 20 );

function sitio_cero_menu_fallback() {
	$home            = esc_url( home_url( '/' ) );
	$direcciones_url = get_post_type_archive_link( 'direccion_municipal' );
	if ( ! is_string( $direcciones_url ) || '' === trim( $direcciones_url ) ) {
		$direcciones_url = home_url( '/?post_type=direccion_municipal' );
	}
	$direcciones_url   = esc_url( $direcciones_url );
	$direcciones_label = sitio_cero_get_direccion_menu_label();
	$direcciones_posts = sitio_cero_get_direccion_menu_posts();

	echo '<ul class="site-nav__list">';
	echo '<li><a href="' . $home . '">' . esc_html__( 'Inicio', 'sitio-cero' ) . '</a></li>';
	echo '<li><a href="' . $home . '#avisos">' . esc_html__( 'Avisos', 'sitio-cero' ) . '</a></li>';
	echo '<li><a href="' . $home . '#noticias">' . esc_html__( 'Noticias', 'sitio-cero' ) . '</a></li>';

	if ( ! empty( $direcciones_posts ) ) {
		echo '<li class="menu-item-has-children">';
		echo '<a href="' . $direcciones_url . '">' . esc_html( $direcciones_label ) . '</a>';
		echo '<ul class="sub-menu">';
		foreach ( $direcciones_posts as $direccion_post ) {
			if ( ! $direccion_post instanceof WP_Post ) {
				continue;
			}

			$direccion_title = sanitize_text_field( (string) $direccion_post->post_title );
			$direccion_url   = get_permalink( (int) $direccion_post->ID );
			if ( ! is_string( $direccion_url ) || '' === trim( $direccion_url ) ) {
				continue;
			}

			echo '<li><a href="' . esc_url( $direccion_url ) . '">' . esc_html( $direccion_title ) . '</a></li>';
		}
		echo '</ul>';
		echo '</li>';
	} else {
		echo '<li><a href="' . $direcciones_url . '">' . esc_html( $direcciones_label ) . '</a></li>';
	}

	echo '<li><a href="' . $home . '#agenda">' . esc_html__( 'Agenda', 'sitio-cero' ) . '</a></li>';
	echo '</ul>';
}

function sitio_cero_temas_ciudadanos_menu_fallback( $args = array() ) {
	$default_items = sitio_cero_get_temas_ciudadanos_default_items();
	$menu_id       = $args['menu_id'] ?? 'menu-temas-ciudadanos';
	$menu_class    = $args['menu_class'] ?? 'topic-grid';

	echo '<ul id="' . esc_attr( $menu_id ) . '" class="' . esc_attr( $menu_class ) . '" role="list">';
	foreach ( $default_items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$item_label = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
		if ( '' === $item_label ) {
			continue;
		}
		$item_url = trim( (string) ( $item['url'] ?? '' ) );
		if ( '' === $item_url || '#' === $item_url ) {
			$item_url = get_search_link( $item_label );
		}

		echo '<li class="menu-item">';
		echo '<a href="' . esc_url( $item_url ) . '">' . esc_html( $item_label ) . '</a>';
		echo '</li>';
	}
	echo '</ul>';
}

function sitio_cero_public_menu_links( $items, $args ) {
	$location        = $args->theme_location ?? '';
	$home_locations  = array( 'tramites_hero', 'tramites_grid', 'hero_info', 'temas_ciudadanos' );
	$is_service_menu = in_array( $location, $home_locations, true );
	if ( 'primary' !== $location && ( ! is_front_page() || ! $is_service_menu ) ) {
		return $items;
	}

	foreach ( $items as $index => $item ) {
		$url         = trim( (string) $item->url );
		$title       = trim( wp_strip_all_tags( (string) $item->title ) );
		$replacement = '';
		if ( 'primary' === $location && '/Municipalidad' === rtrim( $url, '/' ) ) {
			$replacement = get_post_type_archive_link( 'municipalidad' );
		} elseif ( $is_service_menu && ( '' === $url || '#' === $url ) && '' !== $title ) {
			$replacement = get_search_link( $title );
		}

		if ( $replacement ) {
			$items[ $index ]      = clone $item;
			$items[ $index ]->url = $replacement;
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'sitio_cero_public_menu_links', 10, 2 );

function sitio_cero_primary_menu_item_attributes( $attributes, $item, $args, $depth ) {
	if ( 0 === $depth && 'primary' === ( $args->theme_location ?? '' ) && 'submenu' === get_post_meta( $item->ID, '_sitio_cero_menu_parent_action', true ) ) {
		$attributes['data-submenu-only'] = 'true';
	}

	return $attributes;
}
add_filter( 'nav_menu_item_attributes', 'sitio_cero_primary_menu_item_attributes', 10, 4 );

function sitio_cero_render_participacion_ciudadana( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id ) {
		get_template_part(
			'template-parts/participation/content',
			null,
			sitio_cero_get_participacion_ciudadana_meta( $post_id )
		);
	}
}

function sitio_cero_get_participacion_public_links( $items ) {
	$links = array();
	foreach ( $items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$label = sanitize_text_field( $item['label'] ?? '' );
		$url   = sanitize_url( is_string( $item['url'] ?? null ) ? trim( $item['url'] ) : '' );
		if ( '' === $label || '' === $url ) {
			continue;
		}

		$links[] = array(
			'label'   => $label,
			'url'     => $url,
			'new_tab' => '_blank' === ( $item['target'] ?? '' ),
			'icon'    => sitio_cero_get_participacion_link_icon( $item ),
		);
	}

	return $links;
}

// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Native DOM property names.
/**
 * Adapt stored footer markup without changing the editor content.
 *
 * @param string $content    Rendered footer column content.
 * @param bool   $is_contact Whether the column contains contact details.
 * @param array  $channels   Configured contact channels.
 * @return string Adapted footer column HTML.
 */
function sitio_cero_prepare_footer_column( $content, $is_contact, $channels ) {
	$content = wp_kses_post( $content );
	if ( '' === trim( $content ) || ! class_exists( 'DOMDocument' ) ) {
		return $content;
	}

	$document = new DOMDocument();
	$document->loadHTML(
		'<!doctype html><html><head><meta charset="UTF-8"></head><body>' . $content . '</body></html>',
		LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
	);
	$body = $document->getElementsByTagName( 'body' )->item( 0 );
	if ( ! $body ) {
		return $content;
	}

	$xpath = new DOMXPath( $document );
	foreach ( $xpath->query( './/a | .//button', $body ) as $link ) {
		$href  = trim( $link->getAttribute( 'href' ) );
		$label = strtolower( remove_accents( trim( $link->textContent . ' ' . $link->getAttribute( 'aria-label' ) ) ) );
		$host  = strtolower( (string) wp_parse_url( $href, PHP_URL_HOST ) );
		if ( 'vecino.concepcion.cl' === $host || str_contains( $label, 'atencion al vecino' ) ) {
			$item = $link->parentNode;
			while ( $item instanceof DOMElement && ! in_array( $item->tagName, array( 'li', 'body', 'p' ), true ) ) {
				$item = $item->parentNode;
			}
			// Remove a dedicated row, or only the link when the row has other content.
			if ( $item instanceof DOMElement && 'body' !== $item->tagName && 1 === $xpath->query( './/a | .//button', $item )->length &&
				trim( $item->textContent ) === trim( $link->textContent ) ) {
				$item->parentNode->removeChild( $item );
			} else {
				$link->parentNode->removeChild( $link );
			}
		} elseif ( '#' === $href ) {
			$label = $document->createElement( 'span' );
			$label->setAttribute( 'class', 'footer-col__label' );
			while ( $link->firstChild ) {
				$label->appendChild( $link->firstChild );
			}
			$link->parentNode->replaceChild( $label, $link );
		} elseif ( '#avisos' === $href && ! is_front_page() ) {
			$link->setAttribute( 'href', home_url( '/#avisos' ) );
		}
	}

	if ( $is_contact ) {
		sitio_cero_format_footer_contact( $body, $channels );
	}

	foreach ( $body->getElementsByTagName( 'ul' ) as $list ) {
		if ( ! $list->hasAttribute( 'role' ) ) {
			$list->setAttribute( 'role', 'list' );
		}
	}

	$html = '';
	foreach ( $body->childNodes as $node ) {
		$html .= $document->saveHTML( $node );
	}
	return $html;
}

/**
 * Add icons to existing contact rows and fill a missing email from Canales.
 *
 * @param DOMElement $body     Root of the contact column fragment.
 * @param array      $channels Configured contact channels.
 */
function sitio_cero_format_footer_contact( DOMElement $body, $channels ) {
	$document = $body->ownerDocument;
	$list     = $body->getElementsByTagName( 'ul' )->item( 0 );
	$phone    = array();
	$email    = '';

	foreach ( $channels as $channel ) {
		$url = $channel['url'] ?? '';
		if ( str_starts_with( $url, 'tel:' ) ) {
			$display = trim( $channel['description'] ?? '' );
			if ( preg_match( '/^\+?[\d ().-]+$/D', $display ) && preg_replace( '/[^\d]/', '', $display ) === preg_replace( '/[^\d]/', '', $url ) ) {
				$phone[ $url ] = $display;
			}
		} elseif ( '' === $email && str_starts_with( $url, 'mailto:' ) ) {
			$email = is_email( substr( $url, 7 ) ) ? $url : '';
		}
	}

	if ( '' !== $email && ! preg_match( '/[\w.+-]+@[\w.-]+\.[a-z]{2,}/iu', $body->textContent ) ) {
		foreach ( $body->getElementsByTagName( 'a' ) as $link ) {
			if ( str_starts_with( strtolower( $link->getAttribute( 'href' ) ), 'mailto:' ) ) {
				$email = '';
				break;
			}
		}
		if ( '' !== $email ) {
			if ( ! $list ) {
				$list = $body->appendChild( $document->createElement( 'ul' ) );
			}
			$row  = $list->appendChild( $document->createElement( 'li' ) );
			$link = $row->appendChild( $document->createElement( 'a' ) );
			$link->setAttribute( 'href', $email );
			$link->appendChild( $document->createTextNode( substr( $email, 7 ) ) );
		}
	}

	if ( ! $list ) {
		return;
	}

	foreach ( $list->childNodes as $row ) {
		if ( ! $row instanceof DOMElement || 'li' !== $row->tagName ) {
			continue;
		}
		$text = trim( $row->textContent );
		$link = $row->getElementsByTagName( 'a' )->item( 0 );
		$href = $link ? trim( $link->getAttribute( 'href' ) ) : '';
		$icon = '';

		if ( str_starts_with( strtolower( $href ), 'mailto:' ) || is_email( $text ) ) {
			$icon = 'mail';
		} elseif ( str_starts_with( strtolower( $href ), 'tel:' ) || preg_match( '/^\+?\d[\d ().-]{5,18}\d\.?$/D', $text ) ) {
			$icon = 'call';
			if ( isset( $phone[ $href ] ) && $link->firstChild instanceof DOMText && 1 === $link->childNodes->length &&
				trim( $link->textContent ) === $text && preg_match( '/^\+?[\d ().-]+$/D', $text ) &&
				preg_replace( '/[^\d]/', '', $text ) === preg_replace( '/[^\d]/', '', $phone[ $href ] ) ) {
				$link->firstChild->data = $phone[ $href ];
			}
		} elseif ( preg_match( '/\b\d{1,2}:\d{2}\b/', $text ) ) {
			$icon = 'schedule';
		} elseif ( preg_match( '/\p{L}\s*\d/u', $text ) ) {
			$icon = 'location_on';
			if ( $row->firstChild instanceof DOMText && 1 === $row->childNodes->length ) {
				$row->firstChild->data = preg_replace( '/(?<=\p{L})(\d+)(?=,|$)/u', ' $1', $text );
			}
		}

		if ( '' === $icon ) {
			continue;
		}
		if ( ! $link && $row->firstChild instanceof DOMText && 1 === $row->childNodes->length && in_array( $icon, array( 'mail', 'call' ), true ) ) {
			$link = $document->createElement( 'a' );
			$link->setAttribute( 'href', 'mail' === $icon ? 'mailto:' . $text : 'tel:' . preg_replace( '/[^\d+]/', '', $text ) );
			$link->appendChild( $row->firstChild );
			$row->appendChild( $link );
		}

		$row->setAttribute( 'class', trim( $row->getAttribute( 'class' ) . ' footer-col__contact-row' ) );
		$symbol = $document->createElement( 'span', $icon );
		$symbol->setAttribute( 'class', 'material-symbols-rounded' );
		$symbol->setAttribute( 'aria-hidden', 'true' );
		$row->insertBefore( $symbol, $row->firstChild );
	}
}
// phpcs:enable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase

function sitio_cero_get_menu_item_icon_markup( $menu_item_id, $base_class = 'acciones-bt__icon' ) {
	$base_class = preg_replace( '/[^A-Za-z0-9_\\-]/', '', (string) $base_class );
	if ( '' === trim( (string) $base_class ) ) {
		$base_class = 'acciones-bt__icon';
	}

	$icon_value = trim( (string) get_post_meta( $menu_item_id, '_sitio_cero_menu_icon', true ) );
	if ( '' === $icon_value ) {
		return '';
	}

	if ( 0 === strpos( $icon_value, 'google:' ) ) {
		$icon_name = sitio_cero_sanitize_google_menu_icon_name( substr( $icon_value, 7 ) );
		if ( '' !== $icon_name ) {
			return '<span class="' . esc_attr( $base_class ) . ' ' . esc_attr( $base_class ) . '--google material-symbols-rounded" aria-hidden="true">' . esc_html( $icon_name ) . '</span>';
		}
	}

	if ( wp_http_validate_url( $icon_value ) ) {
		return '<span class="' . esc_attr( $base_class ) . ' ' . esc_attr( $base_class ) . '--image" aria-hidden="true"><img class="' . esc_attr( $base_class ) . '-image" src="' . esc_url( $icon_value ) . '" alt=""></span>';
	}

	$icon_classes = preg_replace( '/[^A-Za-z0-9_\\-\\s]/', '', $icon_value );
	$icon_classes = trim( (string) $icon_classes );
	if ( '' === $icon_classes ) {
		return '';
	}

	return '<span class="' . esc_attr( $base_class ) . ' ' . esc_attr( $icon_classes ) . '" aria-hidden="true"></span>';
}

function sitio_cero_primary_menu_item_title_with_icon( $title, $menu_item, $args, $depth ) {
	if ( ! $menu_item instanceof WP_Post || ! is_object( $args ) ) {
		return $title;
	}

	if ( ! isset( $args->theme_location ) || 'primary' !== (string) $args->theme_location || $depth <= 0 ) {
		return esc_html( wp_strip_all_tags( $title ) );
	}

	$icon_markup  = sitio_cero_get_menu_item_icon_markup( $menu_item->ID, 'site-nav__item-icon' );
	$label_markup = '<span class="site-nav__item-label">' . esc_html( wp_strip_all_tags( $title ) ) . '</span>';

	if ( '' === $icon_markup ) {
		return $label_markup;
	}

	return $icon_markup . $label_markup;
}
add_filter( 'nav_menu_item_title', 'sitio_cero_primary_menu_item_title_with_icon', 10, 4 );

function sitio_cero_hero_info_menu_fallback() {
	$default_items = sitio_cero_get_hero_info_default_items();

	echo '<ul id="menu-quiero-informacion-de" class="acciones-bt">';
	foreach ( $default_items as $item ) {
		echo '<li class="menu-item">';
		echo '<a href="' . esc_url( $item['url'] ) . '">';
		echo '<span class="acciones-bt__text">' . esc_html( $item['label'] ) . '</span>';
		echo '</a>';
		echo '</li>';
	}
	echo '</ul>';
}

if ( ! class_exists( 'Sitio_Cero_Hero_Info_Menu_Walker' ) ) {
	class Sitio_Cero_Hero_Info_Menu_Walker extends Walker_Nav_Menu {

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $id = 0 ) {
			if ( ! $data_object instanceof WP_Post ) {
				return;
			}

			$menu_item = $data_object;

			$classes     = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
			$classes[]   = 'menu-item-' . $menu_item->ID;
			$class_names = '';
			if ( ! empty( $classes ) ) {
				$sanitized_classes = array_filter( array_map( 'sanitize_html_class', $classes ) );
				$class_names       = ' class="' . esc_attr( implode( ' ', $sanitized_classes ) ) . '"';
			}

			$output .= '<li' . $class_names . '>';

			$atts           = array();
			$atts['title']  = ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '';
			$atts['target'] = ! empty( $menu_item->target ) ? $menu_item->target : '';
			$atts['rel']    = ! empty( $menu_item->xfn ) ? $menu_item->xfn : '';
			$atts['href']   = ! empty( $menu_item->url ) ? $menu_item->url : '';

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' === $value ) {
					continue;
				}

				$escaped_value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes   .= ' ' . $attr . '="' . $escaped_value . '"';
			}

			$title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
			$title = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );

			$item_output  = isset( $args->before ) ? $args->before : '';
			$item_output .= '<a' . $attributes . '>';
			$item_output .= sitio_cero_get_menu_item_icon_markup( $menu_item->ID );
			$item_output .= '<span class="acciones-bt__text">';
			$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . esc_html( wp_strip_all_tags( $title ) ) . ( isset( $args->link_after ) ? $args->link_after : '' );
			$item_output .= '</span>';
			$item_output .= '</a>';
			$item_output .= isset( $args->after ) ? $args->after : '';

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
		}
	}
}

function sitio_cero_get_tramites_icon_svg_map() {
	return array(
		'leaf'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22V12M12 12C12 6 7 4 2 4c0 5 2 10 10 8M12 12c0-6 5-8 10-8-1 5-4 10-10 8"/></svg>',
		'camera'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.9L15 14"/><rect x="1" y="6" width="15" height="13" rx="2"/></svg>',
		'id_card'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M8 9h8M8 13h5"/></svg>',
		'document'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
		'people'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>',
		'pin'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		'star'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
		'truck'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8l5 1v9l-5 1V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
		'payment'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
		'layers'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
		'social'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 11l-4 4-2-2"/></svg>',
		'publications' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 22h16a2 2 0 002-2V4a2 2 0 00-2-2H8a2 2 0 00-2 2v2"/><path d="M2 12h10m0 0l-4-4m4 4l-4 4"/></svg>',
		'jobs'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><path d="M11 8v6M8 11h6"/></svg>',
	);
}

/**
 * Return trusted icon markup for a known services icon.
 *
 * @param string $icon_key Icon identifier.
 * @return string Icon markup, or an empty string for an unknown icon.
 */
function sitio_cero_get_tramites_icon_svg( $icon_key ) {
	$icon_key = strtolower( trim( (string) $icon_key ) );
	$icons    = sitio_cero_get_tramites_icon_svg_map();
	if ( ! isset( $icons[ $icon_key ] ) ) {
		return '';
	}
	return $icons[ $icon_key ];
}

/**
 * Render the icon and formatted label for a service link.
 *
 * @param string $label       Service label.
 * @param string $icon_markup Trusted icon markup, or an empty string to use the default icon.
 * @return string Service tile HTML.
 */
function sitio_cero_service_tile_content( $label, $icon_markup = '' ) {
	if ( '' === $icon_markup ) {
		$icon_markup = '<span class="municipal-service-tile__icon municipal-service-tile__icon--google material-symbols-rounded" aria-hidden="true">description</span>';
	}

	$text = html_entity_decode( esc_html( wp_strip_all_tags( $label ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	// CSS preserves these line breaks only in the compact layout.
	$text  = trim( preg_replace( '/(*UCP)\s+/u', "\n", $text ) );
	$title = htmlspecialchars( $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
	if ( preg_match( '/(*UCP)\A(\S*[\p{L}\p{N}]\S*)\n(de)\n(\S*[\p{L}\p{N}]\S*)\z/iu', $text, $parts ) ) {
		$first     = htmlspecialchars( $parts[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		$connector = htmlspecialchars( $parts[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		$last      = htmlspecialchars( $parts[3], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		$title     = '<span class="municipal-service-tile__title-group">'
			. '<span class="municipal-service-tile__title-group-content">' . $first
			. ' <span class="municipal-service-tile__title-rest">' . $connector . '</span></span></span>'
			. ' <span class="municipal-service-tile__title-rest municipal-service-tile__title-last">' . $last . '</span>';
	} elseif ( preg_match( '/(*UCP)\A([\s\p{P}\p{S}]*[\p{L}\p{N}]\S*)(\s+.*[\p{L}\p{N}].*)\z/us', $text, $parts ) ) {
		$first = htmlspecialchars( $parts[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		$rest  = htmlspecialchars( $parts[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
		$title = $first . '<span class="municipal-service-tile__title-rest">' . $rest . '</span>';
	}

	return $icon_markup
		. '<span class="municipal-service-tile__title-box">'
		. '<span class="municipal-service-tile__title">' . $title . '</span>'
		. '</span>';
}

function sitio_cero_tramites_hero_menu_fallback() {
	$items = array_slice( sitio_cero_get_tramites_hero_default_items(), 0, Sitio_Cero_Tramites_Hero_Menu_Walker::TILE_LIMIT );

	echo '<ul class="municipal-home__service-tiles" role="list">';
	foreach ( $items as $item ) {
		$label       = isset( $item['label'] ) ? (string) $item['label'] : '';
		$url         = isset( $item['url'] ) ? (string) $item['url'] : '#';
		$icon        = sitio_cero_sanitize_google_menu_icon_name( $item['menu_icon'] ?? '' );
		$icon_markup = '' !== $icon
			? '<span class="municipal-service-tile__icon municipal-service-tile__icon--google material-symbols-rounded" aria-hidden="true">' . esc_html( $icon ) . '</span>'
			: '';

		echo '<li><a class="municipal-service-tile" href="' . esc_url( $url ) . '">';
		echo sitio_cero_service_tile_content( $label, $icon_markup ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped label and decorative icon.
		echo '</a></li>';
	}
	echo '</ul>';
}

function sitio_cero_tramites_grid_menu_fallback() {
	$items = sitio_cero_get_tramites_grid_default_items();
	foreach ( $items as $item ) {
		$label       = isset( $item['label'] ) ? (string) $item['label'] : '';
		$subtitle    = isset( $item['subtitle'] ) ? (string) $item['subtitle'] : '';
		$url         = isset( $item['url'] ) ? (string) $item['url'] : '#';
		$icon        = isset( $item['icon'] ) ? sitio_cero_get_tramites_icon_svg( $item['icon'] ) : '';
		$classes     = isset( $item['classes'] ) && is_array( $item['classes'] ) ? $item['classes'] : array();
		$classes[]   = 'tramites-card';
		$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

		echo '<a class="' . esc_attr( $class_names ) . '" href="' . esc_url( $url ) . '">';
		echo '<span class="tramites-card__icon" aria-hidden="true">';
		if ( '' !== $icon ) {
			echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</span>';
		echo '<span class="tramites-card__body">';
		echo '<span class="tramites-card__title">' . esc_html( $label ) . '</span>';
		if ( '' !== trim( $subtitle ) ) {
			echo '<span class="tramites-card__sub">' . esc_html( $subtitle ) . '</span>';
		}
		echo '</span>';
		echo '<span class="tramites-card__arrow material-symbols-rounded" aria-hidden="true">chevron_right</span>';
		echo '</a>';
	}
}

if ( ! class_exists( 'Sitio_Cero_Tramites_Hero_Menu_Walker' ) ) {
	class Sitio_Cero_Tramites_Hero_Menu_Walker extends Walker_Nav_Menu {

		public const TILE_LIMIT = 8;

		/**
		 * Number of top-level tiles rendered in the current walk.
		 *
		 * @var int
		 */
		private $tiles_rendered = 0;

		/**
		 * Render the menu with a fresh top-level tile count.
		 *
		 * @param array $elements  Menu items to walk.
		 * @param int   $max_depth Maximum depth to render.
		 * @param mixed ...$args   Extra arguments from the walker.
		 * @return string Menu markup.
		 */
		public function walk( $elements, $max_depth, ...$args ) {
			$this->tiles_rendered = 0;
			return parent::walk( $elements, $max_depth, ...$args );
		}

		/**
		 * Render a menu item if it fits within the top-level tile limit.
		 *
		 * @param object $element           Menu item being visited.
		 * @param array  $children_elements Menu items grouped by parent.
		 * @param int    $max_depth         Maximum depth to render.
		 * @param int    $depth             Current menu depth.
		 * @param array  $args              Arguments from the walker.
		 * @param string $output            Accumulated menu markup.
		 */
		public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
			if ( 0 === $depth ) {
				if ( $this->tiles_rendered >= self::TILE_LIMIT ) {
					return;
				}
				++$this->tiles_rendered;
			}

			parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
		}

		/**
		 * Append the opening list item and its service tile.
		 *
		 * @param string   $output      Accumulated menu markup.
		 * @param WP_Post  $data_object Menu item being rendered.
		 * @param int      $depth       Current menu depth.
		 * @param stdClass $args        Menu rendering arguments.
		 * @param int      $id          Current item ID passed by the walker.
		 */
		public function start_el( &$output, $data_object, $depth = 0, $args = null, $id = 0 ) {
			if ( ! $data_object instanceof WP_Post ) {
				return;
			}

			$menu_item = $data_object;

			$classes     = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
			$classes[]   = 'municipal-service-tile';
			$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

			$atts           = array();
			$atts['title']  = ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '';
			$atts['target'] = ! empty( $menu_item->target ) ? $menu_item->target : '';
			$atts['rel']    = ! empty( $menu_item->xfn ) ? $menu_item->xfn : '';
			$atts['href']   = ! empty( $menu_item->url ) ? $menu_item->url : '';

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' === $value ) {
					continue;
				}

				$escaped_value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes   .= ' ' . $attr . '="' . $escaped_value . '"';
			}

			$title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
			$title = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );

			$icon_markup = sitio_cero_get_menu_item_icon_markup( $menu_item->ID, 'municipal-service-tile__icon' );
			$item_output = '<a class="' . esc_attr( $class_names ) . '"' . $attributes . '>'
				. sitio_cero_service_tile_content( $title, $icon_markup )
				. '</a>';

			$output .= '<li>' . apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
		}
	}
}

if ( ! class_exists( 'Sitio_Cero_Tramites_Grid_Menu_Walker' ) ) {
	class Sitio_Cero_Tramites_Grid_Menu_Walker extends Walker_Nav_Menu {

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $id = 0 ) {
			if ( ! $data_object instanceof WP_Post ) {
				return;
			}

			$menu_item = $data_object;

			$classes     = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
			$classes[]   = 'tramites-card';
			$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

			$atts           = array();
			$atts['title']  = ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '';
			$atts['target'] = ! empty( $menu_item->target ) ? $menu_item->target : '';
			$atts['rel']    = ! empty( $menu_item->xfn ) ? $menu_item->xfn : '';
			$atts['href']   = ! empty( $menu_item->url ) ? $menu_item->url : '';

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' === $value ) {
					continue;
				}

				$escaped_value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes   .= ' ' . $attr . '="' . $escaped_value . '"';
			}

			$title       = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
			$title       = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );
			$description = isset( $menu_item->description ) ? trim( (string) $menu_item->description ) : '';

			$icon_markup = sitio_cero_get_menu_item_icon_markup( $menu_item->ID, 'tramites-card__icon' );
			if ( '' === $icon_markup ) {
				$icon_markup = '<span class="tramites-card__icon tramites-card__icon--placeholder" aria-hidden="true"></span>';
			}

			$item_output  = '<a class="' . esc_attr( $class_names ) . '"' . $attributes . '>';
			$item_output .= $icon_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$item_output .= '<span class="tramites-card__body">';
			$item_output .= '<span class="tramites-card__title">' . esc_html( wp_strip_all_tags( $title ) ) . '</span>';
			if ( '' !== $description ) {
				$item_output .= '<span class="tramites-card__sub">' . esc_html( $description ) . '</span>';
			}
			$item_output .= '</span>';
			$item_output .= '<span class="tramites-card__arrow material-symbols-rounded" aria-hidden="true">chevron_right</span>';
			$item_output .= '</a>';

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			return;
		}
	}
}

function sitio_cero_enqueue_concursos_publicos_assets() {
	if ( ! is_page_template( 'page-concursos-publicos.php' ) && ! is_post_type_archive( 'concurso_publico' ) ) {
		return;
	}

	wp_enqueue_script(
		'sitio-cero-concursos-publicos',
		get_template_directory_uri() . '/assets/js/concursos-publicos.js',
		array(),
		(string) filemtime( get_template_directory() . '/assets/js/concursos-publicos.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sitio_cero_enqueue_concursos_publicos_assets' );

function sitio_cero_render_concursos_publicos_accordion( $posts ) {
	if ( empty( $posts ) ) {
		echo '<p class="pc-flow">' . esc_html__( 'No hay concursos disponibles por ahora.', 'sitio-cero' ) . '</p>';
		return;
	}

	echo '<div class="pc-accordion concurso-accordion" data-concurso-accordion>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	foreach ( $posts as $post ) {
		setup_postdata( $post );
		$post_id = $post->ID;
		$docs    = get_post_meta( $post_id, 'sitio_cero_concurso_documentos', true );
		if ( ! is_array( $docs ) ) {
			$docs = array();
		}
		$content = get_the_content( null, false, $post_id );
		$content = wp_kses_post( wpautop( $content ) );
		?>
		<details class="concurso-item">
			<summary><?php echo esc_html( get_the_title( $post_id ) ); ?></summary>
			<div class="pc-accordion__body">
				<?php if ( '' !== trim( wp_strip_all_tags( $content ) ) ) : ?>
					<div class="concurso-desc">
						<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
				<div class="concurso-columns">
					<div class="concurso-docs" aria-label="<?php echo esc_attr__( 'Documentos del concurso', 'sitio-cero' ); ?>">
						<?php
						if ( empty( $docs ) ) {
							echo '<p>' . esc_html__( 'No hay documentos asociados.', 'sitio-cero' ) . '</p>';
						} else {
							foreach ( $docs as $doc ) {
								$doc_id = isset( $doc['id'] ) ? absint( $doc['id'] ) : 0;
								if ( $doc_id <= 0 ) {
									continue;
								}
								$url = wp_get_attachment_url( $doc_id );
								if ( ! $url ) {
									continue;
								}
								$label = isset( $doc['label'] ) ? trim( (string) $doc['label'] ) : '';
								if ( '' === $label ) {
									$label = get_the_title( $doc_id );
								}
								if ( '' === $label ) {
									$label = __( 'Documento', 'sitio-cero' );
								}
								?>
								<a class="pc-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener">
									<?php echo esc_html( $label ); ?>
								</a>
								<?php
							}
						}
						?>
					</div>
					<div class="concurso-media">
						<?php if ( has_post_thumbnail( $post_id ) ) : ?>
							<?php
							echo get_the_post_thumbnail(
								$post_id,
								'large',
								array(
									'class'   => 'concurso-image',
									'loading' => 'lazy',
								)
							);
							?>
						<?php else : ?>
							<div class="concurso-image--empty">
								<?php esc_html_e( 'Sin imagen referencial.', 'sitio-cero' ); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</details>
		<?php
	}

	wp_reset_postdata();

	echo '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function sitio_cero_filter_document_title( $title ) {
	if ( is_admin() || ! is_singular() ) {
		return $title;
	}

	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return $title;
	}

	$post_type = (string) get_post_type( $post_id );
	if ( ! in_array( $post_type, sitio_cero_get_seo_supported_post_types(), true ) ) {
		return $title;
	}

	$seo_title = sitio_cero_get_singular_seo_title( $post_id );
	if ( '' === $seo_title ) {
		return $title;
	}

	return $seo_title;
}
add_filter( 'pre_get_document_title', 'sitio_cero_filter_document_title', 20 );

function sitio_cero_should_skip_theme_meta_description() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function sitio_cero_print_meta_description() {
	if ( is_admin() || sitio_cero_should_skip_theme_meta_description() ) {
		return;
	}

	$description = '';

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id > 0 ) {
			$description = sitio_cero_get_singular_seo_description( $post_id );
		}
	} elseif ( is_search() ) {
		$query = sanitize_text_field( (string) get_search_query() );
		if ( '' !== $query ) {
			$description = sprintf( /* translators: %s: search query. */ __( 'Resultados de busqueda para: %s', 'sitio-cero' ), $query );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term && is_string( $term->description ) && '' !== trim( $term->description ) ) {
			$description = sitio_cero_seo_trim_text( $term->description, 160 );
		} else {
			$description = sitio_cero_seo_trim_text( wp_strip_all_tags( (string) get_the_archive_title() ), 160 );
		}
	} elseif ( is_post_type_archive() || is_archive() ) {
		$description = sitio_cero_seo_trim_text( wp_strip_all_tags( (string) get_the_archive_title() ), 160 );
	}

	if ( '' === trim( $description ) ) {
		return;
	}

	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
}
add_action( 'wp_head', 'sitio_cero_print_meta_description', 1 );

function sitio_cero_enqueue_plan_regulador_custom_css() {
	if ( ! is_singular( 'plan_regulador' ) ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return;
	}

	$custom_css = get_post_meta( $post_id, 'sitio_cero_plan_regulador_custom_css', true );
	if ( ! is_string( $custom_css ) || '' === trim( $custom_css ) ) {
		return;
	}

	$clean_css = function_exists( 'sitio_cero_sanitize_tramite_custom_css' )
		? sitio_cero_sanitize_tramite_custom_css( $custom_css )
		: trim( (string) wp_kses( (string) $custom_css, array() ) );

	if ( '' === $clean_css ) {
		return;
	}

	$selector          = '#plan-regulador-' . $post_id;
	$custom_css_output = false !== strpos( $clean_css, '{{selector}}' )
		? str_replace( '{{selector}}', $selector, $clean_css )
		: $selector . ' { ' . $clean_css . ' }';

	wp_add_inline_style( 'sitio-cero-main', $custom_css_output );
}
add_action( 'wp_enqueue_scripts', 'sitio_cero_enqueue_plan_regulador_custom_css', 20 );

/*
-------------------------------------------------------------------------- */
/*
Plan Regulador (Fase 2: seed versionado con grupos y documentos) */
/* -------------------------------------------------------------------------- */

function sitio_cero_normalize_news_quotes( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}

	return str_replace(
		array( '«', '»', '&laquo;', '&raquo;', '&#171;', '&#187;' ),
		'"',
		$text
	);
}

function sitio_cero_normalize_news_title_quotes( $title, $post_id ) {
	if ( is_admin() || ! $post_id || 'noticia' !== get_post_type( $post_id ) ) {
		return $title;
	}

	return sitio_cero_normalize_news_quotes( $title );
}
add_filter( 'the_title', 'sitio_cero_normalize_news_title_quotes', 20, 2 );

function sitio_cero_normalize_news_content_quotes( $content ) {
	if ( is_admin() || ! is_singular( 'noticia' ) ) {
		return $content;
	}

	return sitio_cero_normalize_news_quotes( $content );
}
add_filter( 'the_content', 'sitio_cero_normalize_news_content_quotes', 20 );

function sitio_cero_normalize_news_document_title_quotes( $parts ) {
	if ( is_admin() || ! is_singular( 'noticia' ) || ! is_array( $parts ) ) {
		return $parts;
	}

	if ( isset( $parts['title'] ) ) {
		$parts['title'] = sitio_cero_normalize_news_quotes( (string) $parts['title'] );
	}

	return $parts;
}
add_filter( 'document_title_parts', 'sitio_cero_normalize_news_document_title_quotes', 20 );

function sitio_cero_normalize_news_document_title_text( $title ) {
	if ( is_admin() || ! is_singular( 'noticia' ) ) {
		return $title;
	}

	return sitio_cero_normalize_news_quotes( $title );
}
add_filter( 'document_title', 'sitio_cero_normalize_news_document_title_text', 20 );
