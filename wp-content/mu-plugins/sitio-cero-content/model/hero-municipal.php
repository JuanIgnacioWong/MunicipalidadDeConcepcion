<?php
/**
 * Editorial data for the homepage's Hero Municipal.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

const SITIO_CERO_HERO_MUNICIPAL_OPTION     = 'sitio_cero_hero_municipal';
const SITIO_CERO_HERO_MUNICIPAL_MAX_SLIDES = 6;

/**
 * Build the shared data structure for a hero card or slide.
 *
 * @param string $title       Item title.
 * @param string $kicker      Category label.
 * @param string $description Brief description.
 * @param string $cta_label   Action label.
 * @param string $url         Action URL.
 * @param int    $image_id    Image attachment ID.
 * @return array Hero card or slide fields.
 */
function sitio_cero_hero_municipal_card( $title = '', $kicker = '', $description = '', $cta_label = '', $url = '', $image_id = 0 ) {
	return array(
		'title'       => $title,
		'kicker'      => $kicker,
		'description' => $description,
		'cta_label'   => $cta_label,
		'url'         => $url,
		'image_id'    => $image_id,
	);
}

/**
 * Build a hero card for an available public news article.
 *
 * @param string $slug        News article slug.
 * @param string $title       Card title.
 * @param string $kicker      Category label.
 * @param string $description Brief description.
 * @param string $cta_label   Action label.
 * @return array|null Card fields or null when the article is unavailable.
 */
function sitio_cero_hero_municipal_default_news( $slug, $title, $kicker, $description, $cta_label ) {
	$post = get_page_by_path( $slug, OBJECT, array( 'noticia' ) );
	if ( ! $post || ! is_post_publicly_viewable( $post ) || ! empty( $post->post_password ) ) {
		return null;
	}

	return sitio_cero_hero_municipal_card( $title, $kicker, $description, $cta_label, get_permalink( $post ), get_post_thumbnail_id( $post ) );
}

/**
 * Return the saved Hero Municipal settings or the default editorial cards.
 *
 * @return array Effective hero settings.
 */
function sitio_cero_get_hero_municipal() {
	$saved = get_option( SITIO_CERO_HERO_MUNICIPAL_OPTION );
	if ( is_array( $saved ) ) {
		return $saved;
	}

	static $defaults;
	if ( isset( $defaults ) ) {
		return $defaults;
	}

	$news_label = __( 'Leer la noticia', 'sitio-cero' );
	$lead       = sitio_cero_hero_municipal_default_news(
		'un-85-de-avance-presentan-obras-del-nuevo-cesfam-ohiggins',
		__( 'Nuevo Cesfam O’Higgins alcanza un 85 % de avance', 'sitio-cero' ),
		__( 'Salud municipal', 'sitio-cero' ),
		__( 'Conoce el progreso de las obras del nuevo centro de salud de Concepción.', 'sitio-cero' ),
		$news_label
	);
	$prevention = sitio_cero_hero_municipal_default_news(
		'concepcion-refuerza-plan-preventivo-de-incendios-urbanos-2',
		__( 'Concepción refuerza su plan preventivo de incendios', 'sitio-cero' ),
		__( 'Prevención', 'sitio-cero' ),
		__( 'Infórmate sobre el trabajo municipal para prevenir incendios urbanos.', 'sitio-cero' ),
		$news_label
	);
	$wide       = sitio_cero_hero_municipal_default_news(
		'gabinete-presente-reunio-a-cerca-de-200-dirigentes-sociales-de-concepcion',
		__( 'Gabinete Presente', 'sitio-cero' ),
		__( 'Participación ciudadana', 'sitio-cero' ),
		__( 'Cerca de 200 dirigentes sociales se reunieron en Concepción.', 'sitio-cero' ),
		__( 'Conocer el encuentro', 'sitio-cero' )
	);
	$banners    = get_posts(
		array(
			'post_type'      => 'lamina_hero',
			'posts_per_page' => 1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
				'ID'         => 'DESC',
			),
			'has_password'   => false,
		)
	);
	$defaults   = array(
		'enabled' => true,
		'title'   => __( 'En Concepción', 'sitio-cero' ),
		'slides'  => array_values(
			array_filter(
				array(
					$lead ?? sitio_cero_hero_municipal_card(
						__( 'Noticias de Concepción', 'sitio-cero' ),
						__( 'Información municipal', 'sitio-cero' ),
						__( 'Consulta las novedades y el trabajo de la Municipalidad.', 'sitio-cero' ),
						__( 'Ver noticias', 'sitio-cero' ),
						'#noticias'
					),
					$prevention,
					sitio_cero_hero_municipal_card(
						__( 'Encuentra tus trámites municipales en línea', 'sitio-cero' ),
						__( 'Trámites y servicios', 'sitio-cero' ),
						__( 'Accede a pagos, permisos, licencias y otros servicios de la Municipalidad.', 'sitio-cero' ),
						__( 'Ver trámites', 'sitio-cero' ),
						'#tramites'
					),
				)
			)
		),
		'cards'   => array(
			'wide'  => $wide ?? sitio_cero_hero_municipal_card(
				__( 'Participación Ciudadana', 'sitio-cero' ),
				__( 'Comunidad', 'sitio-cero' ),
				__( 'Conoce los espacios de participación y los accesos para la comunidad.', 'sitio-cero' ),
				__( 'Ver accesos', 'sitio-cero' ),
				'#comunidad'
			),
			'left'  => sitio_cero_hero_municipal_card(
				__( 'Convocatorias culturales', 'sitio-cero' ),
				__( 'Cultura', 'sitio-cero' ),
				__( 'Fondos para iniciativas artísticas y creativas.', 'sitio-cero' ),
				__( 'Ver agenda', 'sitio-cero' ),
				'#agenda',
				$banners ? get_post_thumbnail_id( $banners[0] ) : 0
			),
			'right' => sitio_cero_hero_municipal_card(
				__( 'Atención al Vecino', 'sitio-cero' ),
				__( 'Servicios', 'sitio-cero' ),
				__( 'Encuentra el canal de atención que necesitas.', 'sitio-cero' ),
				__( 'Ver canales', 'sitio-cero' ),
				sitio_cero_get_agenda_channels_block_data()['enabled'] ? '#canales' : '#servicios-municipales'
			),
		),
	);

	return $defaults;
}
