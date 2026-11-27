<?php
/**
 * Admin/listings — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_is_cpt_admin_menu_item( $item ) {
	if ( ! is_array( $item ) || empty( $item[2] ) ) {
		return false;
	}

	return ( strpos( (string) $item[2], 'edit.php?post_type=' ) === 0 );
}

function sitio_cero_get_cpt_admin_menu_sort_label( $item ) {
	$title     = isset( $item[0] ) ? wp_strip_all_tags( (string) $item[0] ) : '';
	$slug      = isset( $item[2] ) ? (string) $item[2] : '';
	$post_type = '';

	if ( '' !== $slug ) {
		$query = wp_parse_url( $slug, PHP_URL_QUERY );
		if ( is_string( $query ) ) {
			parse_str( $query, $query_args );
			if ( ! empty( $query_args['post_type'] ) ) {
				$post_type = (string) $query_args['post_type'];
			}
		}
	}

	if ( '' !== $post_type ) {
		$post_type_object = get_post_type_object( $post_type );
		if ( $post_type_object instanceof WP_Post_Type && ! empty( $post_type_object->labels->menu_name ) ) {
			$title = (string) $post_type_object->labels->menu_name;
		}
	}

	return strtolower( remove_accents( trim( $title ) ) );
}

add_action(
	'admin_menu',
	function () {
		sitio_cero_sort_cpt_admin_menus();
	},
	99999
);

function sitio_cero_sort_cpt_admin_menus() {
	global $menu, $submenu;

	if ( empty( $menu ) || ! is_array( $menu ) ) {
		return;
	}

	$compare = static function ( $a, $b ) {
		return strcmp(
			sitio_cero_get_cpt_admin_menu_sort_label( $a ),
			sitio_cero_get_cpt_admin_menu_sort_label( $b )
		);
	};

	// 1) Ordenar items de menú de CPT.
	$cpt_items   = array();
	$cpt_indexes = array();

	foreach ( $menu as $idx => $item ) {
		if ( ! sitio_cero_is_cpt_admin_menu_item( $item ) ) {
			continue;
		}

		$cpt_items[]   = $item;
		$cpt_indexes[] = $idx;
	}

	if ( count( $cpt_items ) > 1 ) {
		usort( $cpt_items, $compare );

		// Reinsertar en las mismas posiciones que ocupaban los CPTs.
		foreach ( $cpt_indexes as $i => $idx ) {
			$menu[ $idx ] = $cpt_items[ $i ];
		}
	}

	// 2) Ordenar submenús de cada CPT.
	if ( empty( $submenu ) || ! is_array( $submenu ) ) {
		return;
	}

	foreach ( $submenu as $parent_slug => $items ) {
		if ( strpos( (string) $parent_slug, 'edit.php?post_type=' ) !== 0 ) {
			continue;
		}

		if ( ! is_array( $items ) || count( $items ) <= 1 ) {
			continue;
		}

		$sorted = $items;
		usort( $sorted, $compare );
		$submenu[ $parent_slug ] = $sorted;
	}
}

add_action( 'admin_head', 'sitio_cero_sort_cpt_admin_menus', 99999 );

// Orden alfabético por título en listados admin de todos los CPT.

function sitio_cero_sort_cpt_admin_listings( $query ) {
	if ( ! is_admin() || ! ( $query instanceof WP_Query ) || ! $query->is_main_query() ) {
		return;
	}

	global $pagenow;
	if ( 'edit.php' !== $pagenow ) {
		return;
	}

	$post_type = (string) $query->get( 'post_type' );
	if ( '' === $post_type || 'any' === $post_type || ! post_type_exists( $post_type ) ) {
		return;
	}

	$post_type_object = get_post_type_object( $post_type );
	if ( ! ( $post_type_object instanceof WP_Post_Type ) || ! empty( $post_type_object->_builtin ) ) {
		return;
	}

	if ( '' !== (string) $query->get( 'orderby' ) ) {
		return;
	}

	$query->set( 'orderby', 'title' );
	$query->set( 'order', 'ASC' );
}
add_action( 'pre_get_posts', 'sitio_cero_sort_cpt_admin_listings', 100 );

function sitio_cero_order_topbar_admin_list( $query ) {
	if ( ! is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() ) {
		return;
	}

	global $pagenow;
	if ( 'edit.php' !== $pagenow ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	if ( 'topbar_item' !== $post_type ) {
		return;
	}

	if ( (string) $query->get( 'orderby' ) !== '' ) {
		return;
	}

	$query->set( 'orderby', 'menu_order title' );
	$query->set( 'order', 'ASC' );
}
add_action( 'pre_get_posts', 'sitio_cero_order_topbar_admin_list' );

function sitio_cero_order_lamina_admin_list( $query ) {
	if ( ! is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() ) {
		return;
	}

	global $pagenow;
	if ( 'edit.php' !== $pagenow ) {
		return;
	}

	$post_type = $query->get( 'post_type' );
	if ( 'lamina_hero' !== $post_type ) {
		return;
	}

	if ( (string) $query->get( 'orderby' ) !== '' ) {
		return;
	}

	$query->set( 'orderby', 'menu_order title' );
	$query->set( 'order', 'ASC' );
}
add_action( 'pre_get_posts', 'sitio_cero_order_lamina_admin_list' );

function sitio_cero_get_seo_dashboard_report() {
	$cache_key  = 'sitio_cero_seo_dashboard_report_v2';
	$generation = sitio_cero_seo_report_generation();
	$cached     = get_transient( $cache_key );
	if ( is_array( $cached ) && isset( $cached['generation'], $cached['report'] ) && $generation === $cached['generation'] && $cached['locale'] === get_locale() ) {
		return $cached['report'];
	}

	$post_types         = sitio_cero_get_seo_supported_post_types();
	$distribution       = array();
	$distribution_total = 0;

	foreach ( $post_types as $post_type ) {
		$counts    = wp_count_posts( $post_type );
		$published = ( $counts && isset( $counts->publish ) ) ? (int) $counts->publish : 0;
		if ( $published <= 0 ) {
			continue;
		}

		$post_type_object           = get_post_type_object( $post_type );
		$label                      = $post_type_object ? (string) $post_type_object->labels->name : (string) $post_type;
		$distribution[ $post_type ] = array(
			'label' => $label,
			'count' => $published,
		);
		$distribution_total        += $published;
	}

	$total               = 0;
	$title_optimal       = 0;
	$title_short         = 0;
	$title_long          = 0;
	$custom_title_count  = 0;
	$description_missing = 0;
	$description_optimal = 0;
	$thin_content        = 0;

	global $wpdb;
	$cursor      = 0;
	$types_sql   = implode( ', ', array_fill( 0, count( $post_types ), '%s' ) );
	$upper_bound = (int) $wpdb->get_var( $wpdb->prepare( "SELECT MAX(ID) FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ({$types_sql})", $post_types ) );
	do {
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type IN ({$types_sql}) AND ID > %d AND ID <= %d ORDER BY ID ASC LIMIT 100",
				array_merge( $post_types, array( $cursor, $upper_bound ) )
			)
		);
		if ( ! $rows ) {
			break;
		}
		$ids       = array_map( 'intval', wp_list_pluck( $rows, 'ID' ) );
		$ids_sql   = implode( ', ', array_fill( 0, count( $ids ), '%d' ) );
		$meta_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id IN ({$ids_sql}) AND meta_key IN (%s, %s) ORDER BY meta_id ASC",
				array_merge( $ids, array( 'sitio_cero_seo_title', 'sitio_cero_seo_description' ) )
			)
		);
		$meta      = array();
		foreach ( $meta_rows as $row ) {
			if ( ! isset( $meta[ $row->post_id ][ $row->meta_key ] ) ) {
				$value                                   = maybe_unserialize( $row->meta_value );
				$meta[ $row->post_id ][ $row->meta_key ] = is_string( $value ) ? trim( $value ) : '';
			}
		}
		foreach ( $rows as $row ) {
			$post         = new WP_Post( $row );
			$post_id      = (int) $post->ID;
			$cursor       = $post_id;
			$added        = wp_cache_add( $post_id, $post, 'posts' );
			$custom_title = isset( $meta[ $post_id ]['sitio_cero_seo_title'] ) ? sanitize_text_field( $meta[ $post_id ]['sitio_cero_seo_title'] ) : '';
			$total++;
			$effective_title = '' !== $custom_title ? $custom_title : (string) get_the_title( $post );
			if ( '' !== $custom_title ) {
				$custom_title_count++;
			}

			$title_length = sitio_cero_seo_strlen( $effective_title );
			if ( $title_length < 30 ) {
				$title_short++;
			} elseif ( $title_length > 60 ) {
				$title_long++;
			} else {
				$title_optimal++;
			}

			$description        = isset( $meta[ $post_id ]['sitio_cero_seo_description'] ) ? $meta[ $post_id ]['sitio_cero_seo_description'] : '';
			$description        = is_string( $description ) ? trim( $description ) : '';
			$description_length = sitio_cero_seo_strlen( $description );

			if ( '' === $description ) {
				$description_missing++;
			} elseif ( $description_length >= 70 && $description_length <= 160 ) {
				$description_optimal++;
			}

			$word_count = sitio_cero_count_words( (string) get_post_field( 'post_content', $post ) );
			if ( $word_count < 120 ) {
				$thin_content++;
			}
			if ( $added ) {
				wp_cache_delete( $post_id, 'posts' );
			}
		}
	} while ( count( $rows ) === 100 );

	$score = 0;
	if ( $total > 0 ) {
		$score_titles       = ( $title_optimal / $total ) * 40;
		$score_descriptions = ( ( $total - $description_missing ) / $total ) * 35;
		$score_content      = ( ( $total - $thin_content ) / $total ) * 25;
		$score              = (int) round( $score_titles + $score_descriptions + $score_content );
	}

	$status = 'critico';
	if ( $score >= 80 ) {
		$status = 'saludable';
	} elseif ( $score >= 60 ) {
		$status = 'medio';
	}

	$recommendations = array();
	if ( $title_short > 0 || $title_long > 0 ) {
		$recommendations[] = sprintf(
			/* translators: %1$d: number of titles outside the recommended range. */            __( 'Ajusta %1$d titulos fuera de rango SEO (30-60).', 'sitio-cero' ),
			$title_short + $title_long
		);
	}
	if ( $description_missing > 0 ) {
		$recommendations[] = sprintf(
			/* translators: %d: number of posts without a description. */            __( 'Completa meta descripcion en %d contenidos.', 'sitio-cero' ),
			$description_missing
		);
	}
	if ( $thin_content > 0 ) {
		$recommendations[] = sprintf(
			/* translators: %d: number of posts with short content. */            __( 'Refuerza contenido en %d entradas con menos de 120 palabras.', 'sitio-cero' ),
			$thin_content
		);
	}
	if ( $distribution_total > 0 && count( $distribution ) > 1 ) {
		$max_type = 0;
		foreach ( $distribution as $item ) {
			$max_type = max( $max_type, (int) $item['count'] );
		}
		$max_share = ( $distribution_total > 0 ) ? ( $max_type / $distribution_total ) * 100 : 0;
		if ( $max_share >= 75 ) {
			$recommendations[] = __( 'La distribucion de contenidos esta concentrada en un solo tipo. Diversifica secciones.', 'sitio-cero' );
		}
	}

	$report = array(
		'score'               => $score,
		'status'              => $status,
		'total'               => $total,
		'title_optimal'       => $title_optimal,
		'title_short'         => $title_short,
		'title_long'          => $title_long,
		'custom_title_count'  => $custom_title_count,
		'description_missing' => $description_missing,
		'description_optimal' => $description_optimal,
		'thin_content'        => $thin_content,
		'distribution'        => $distribution,
		'distribution_total'  => $distribution_total,
		'recommendations'     => $recommendations,
	);

	if ( $generation === sitio_cero_seo_report_generation() ) {
		set_transient(
			$cache_key,
			array(
				'generation' => $generation,
				'locale'     => get_locale(),
				'report'     => $report,
			),
			10 * MINUTE_IN_SECONDS
		);
	}
	return $report;
}

function sitio_cero_seo_report_generation() {
	global $wpdb;
	// Read directly to observe edits made by another request during a batch build.
	return (string) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", 'sitio_cero_seo_report_generation' ) );
}

function sitio_cero_clear_seo_dashboard_report_cache() {
	delete_transient( 'sitio_cero_seo_dashboard_report_v1' );
	delete_transient( 'sitio_cero_seo_dashboard_report_v2' );
	update_option( 'sitio_cero_seo_report_generation', wp_generate_uuid4(), false );
}

function sitio_cero_seo_report_relevant_post( $post ) {
	return $post instanceof WP_Post && 'publish' === $post->post_status && in_array( $post->post_type, sitio_cero_get_seo_supported_post_types(), true );
}

function sitio_cero_seo_report_post_changed( $post_id, $post, $update, $before ) {
	if ( ! sitio_cero_seo_report_relevant_post( $post ) && ! sitio_cero_seo_report_relevant_post( $before ) ) {
		return;
	}
	foreach ( array( 'post_title', 'post_content', 'post_status', 'post_type' ) as $field ) {
		if ( ! $before || $post->$field !== $before->$field ) {
			sitio_cero_clear_seo_dashboard_report_cache();
			return;
		}
	}
}
add_action( 'wp_after_insert_post', 'sitio_cero_seo_report_post_changed', 10, 4 );

function sitio_cero_seo_report_meta_changed( $meta_id, $post_id, $key ) {
	if ( in_array( $key, array( 'sitio_cero_seo_title', 'sitio_cero_seo_description' ), true ) && sitio_cero_seo_report_relevant_post( get_post( $post_id ) ) ) {
		sitio_cero_clear_seo_dashboard_report_cache();
	}
}
add_action( 'added_post_meta', 'sitio_cero_seo_report_meta_changed', 10, 3 );
add_action( 'updated_post_meta', 'sitio_cero_seo_report_meta_changed', 10, 3 );
add_action( 'deleted_post_meta', 'sitio_cero_seo_report_meta_changed', 10, 3 );

function sitio_cero_seo_report_post_deleted( $post_id, $post ) {
	if ( sitio_cero_seo_report_relevant_post( $post ) ) {
		sitio_cero_clear_seo_dashboard_report_cache();
	}
}
add_action( 'deleted_post', 'sitio_cero_seo_report_post_deleted', 10, 2 );

function sitio_cero_register_seo_dashboard_widget() {
	wp_add_dashboard_widget(
		'sitio_cero_seo_dashboard_widget',
		__( 'Estado SEO del sitio', 'sitio-cero' ),
		'sitio_cero_render_seo_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'sitio_cero_register_seo_dashboard_widget' );

function sitio_cero_render_seo_dashboard_widget() {
	$report     = sitio_cero_get_seo_dashboard_report();
	$status_map = array(
		'saludable' => array(
			'label' => __( 'Saludable', 'sitio-cero' ),
			'color' => '#0a7f37',
		),
		'medio'     => array(
			'label' => __( 'Medio', 'sitio-cero' ),
			'color' => '#a16800',
		),
		'critico'   => array(
			'label' => __( 'Critico', 'sitio-cero' ),
			'color' => '#b42318',
		),
	);
	$status     = isset( $status_map[ $report['status'] ] ) ? $status_map[ $report['status'] ] : $status_map['critico'];
	?>
	<div class="sitio-cero-seo-widget">
		<div class="sitio-cero-seo-widget__score">
			<strong><?php echo esc_html( sprintf( /* translators: %d: SEO score. */ __( 'Puntaje SEO: %d/100', 'sitio-cero' ), (int) $report['score'] ) ); ?></strong>
			<span class="sitio-cero-seo-widget__badge sitio-cero-seo-widget__badge--<?php echo esc_attr( isset( $status_map[ $report['status'] ] ) ? $report['status'] : 'critico' ); ?>"><?php echo esc_html( $status['label'] ); ?></span>
		</div>

		<div class="sitio-cero-seo-widget__grid">
			<div class="sitio-cero-seo-widget__metric">
				<strong><?php echo esc_html( (string) $report['total'] ); ?></strong>
				<span><?php esc_html_e( 'Contenidos analizados', 'sitio-cero' ); ?></span>
			</div>
			<div class="sitio-cero-seo-widget__metric">
				<strong><?php echo esc_html( (string) $report['title_optimal'] ); ?></strong>
				<span><?php esc_html_e( 'Titulos en rango 30-60', 'sitio-cero' ); ?></span>
			</div>
			<div class="sitio-cero-seo-widget__metric">
				<strong><?php echo esc_html( (string) $report['description_optimal'] ); ?></strong>
				<span><?php esc_html_e( 'Meta descripciones optimas', 'sitio-cero' ); ?></span>
			</div>
			<div class="sitio-cero-seo-widget__metric">
				<strong><?php echo esc_html( (string) $report['thin_content'] ); ?></strong>
				<span><?php esc_html_e( 'Contenidos delgados (<120 palabras)', 'sitio-cero' ); ?></span>
			</div>
		</div>

		<?php if ( ! empty( $report['distribution'] ) && is_array( $report['distribution'] ) ) : ?>
			<div class="sitio-cero-seo-widget__distribution">
				<strong><?php esc_html_e( 'Distribucion de contenido', 'sitio-cero' ); ?></strong>
				<ul class="sitio-cero-seo-widget__list">
					<?php foreach ( $report['distribution'] as $row ) : ?>
						<?php
						$count = isset( $row['count'] ) ? (int) $row['count'] : 0;
						$label = isset( $row['label'] ) ? (string) $row['label'] : '';
						$share = ( $report['distribution_total'] > 0 )
							? round( ( $count / (int) $report['distribution_total'] ) * 100 )
							: 0;
						?>
						<li><?php echo esc_html( $label . ': ' . $count . ' (' . $share . '%)' ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div class="sitio-cero-seo-widget__distribution">
			<strong><?php esc_html_e( 'Recomendaciones', 'sitio-cero' ); ?></strong>
			<?php if ( ! empty( $report['recommendations'] ) ) : ?>
				<ul class="sitio-cero-seo-widget__list">
					<?php foreach ( $report['recommendations'] as $recommendation ) : ?>
						<li><?php echo esc_html( (string) $recommendation ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p><?php esc_html_e( 'No hay alertas criticas. Mantener consistencia en titulos y descripciones.', 'sitio-cero' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/*
-------------------------------------------------------------------------- */
/*
Plan Regulador (Fase 1: arquitectura mínima funcional) */
/* -------------------------------------------------------------------------- */
