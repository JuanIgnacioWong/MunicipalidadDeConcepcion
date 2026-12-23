<?php
/**
 * Theme/setup — existing public function names retained.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary'          => __( 'Menú principal', 'sitio-cero' ),
			'hero_info'        => __( 'Menú Quiero información', 'sitio-cero' ),
			'temas_ciudadanos' => __( 'Menú Temas ciudadanos', 'sitio-cero' ),
			'tramites_hero'    => __( 'Menu Trámites - Hero', 'sitio-cero' ),
			'tramites_grid'    => __( 'Menu Trámites - Grilla', 'sitio-cero' ),
		)
	);
}
add_action( 'after_setup_theme', 'sitio_cero_setup' );

function sitio_cero_assets() {
	$version = (string) max( filemtime( get_template_directory() . '/assets/css/main.css' ), filemtime( get_template_directory() . '/assets/js/main.js' ) );

	if ( sitio_cero_public_uses_dashicons() ) {
		wp_enqueue_style( 'dashicons' );
	}
	wp_enqueue_style( 'sitio-cero-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@100;400;600;700&family=Poppins:wght@100;300;700&family=Raleway:wght@400&family=Source+Sans+3:wght@400;600;700&family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0&display=swap', array(), null );
	wp_register_style( 'sitio-cero-material-symbols', false, array( 'sitio-cero-fonts' ), null );
	wp_enqueue_style( 'sitio-cero-material-symbols' );

	wp_enqueue_style(
		'sitio-cero-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'sitio-cero-fonts' ),
		$version
	);

	$is_participation = is_singular( 'participacion_c' );
	$is_direction     = is_singular( 'direccion_municipal' );
	$municipal_slug   = is_singular( 'municipalidad' ) ? get_post_field( 'post_name', get_queried_object_id() ) : '';
	if ( in_array( $municipal_slug, array( 'alcalde', 'concejo-municipal' ), true ) ) {
		$header_style = '/assets/css/municipal-header.css';
		wp_enqueue_style( 'sitio-cero-municipal-header', get_theme_file_uri( $header_style ), array( 'sitio-cero-main' ), (string) filemtime( get_theme_file_path( $header_style ) ) );
	}
	if ( 'alcalde' === $municipal_slug ) {
		$profile_style = '/assets/css/mayor-profile.css';
		wp_enqueue_style( 'sitio-cero-mayor-profile', get_theme_file_uri( $profile_style ), array( 'sitio-cero-municipal-header' ), (string) filemtime( get_theme_file_path( $profile_style ) ) );
	}
	if ( 'concejo-municipal' === $municipal_slug ) {
		$council_style = '/assets/css/council-directory.css';
		wp_enqueue_style( 'sitio-cero-council-directory', get_theme_file_uri( $council_style ), array( 'sitio-cero-municipal-header' ), (string) filemtime( get_theme_file_path( $council_style ) ) );
	}

	if ( is_front_page() || $is_participation || $is_direction ) {
		wp_enqueue_style(
			'sitio-cero-home',
			get_theme_file_uri( '/assets/css/home.css' ),
			array( 'sitio-cero-main' ),
			(string) filemtime( get_theme_file_path( '/assets/css/home.css' ) )
		);
	}

	if ( $is_participation || $is_direction ) {
		wp_enqueue_style(
			'sitio-cero-participation',
			get_theme_file_uri( '/assets/css/participation.css' ),
			array( 'sitio-cero-home' ),
			(string) filemtime( get_theme_file_path( '/assets/css/participation.css' ) )
		);
		wp_enqueue_script(
			'sitio-cero-participation',
			get_theme_file_uri( '/assets/js/participation.js' ),
			array(),
			(string) filemtime( get_theme_file_path( '/assets/js/participation.js' ) ),
			true
		);
	}

	if ( is_front_page() || $is_participation || $is_direction || in_array( $municipal_slug, array( 'alcalde', 'concejo-municipal' ), true ) ) {
		$fade_style      = '/assets/css/hero-image-fade.css';
		$fade_dependency = 'sitio-cero-municipal-header';
		if ( is_front_page() || $is_participation || $is_direction ) {
			$fade_dependency = $is_participation || $is_direction ? 'sitio-cero-participation' : 'sitio-cero-home';
		}
		wp_enqueue_style( 'sitio-cero-hero-image-fade', get_theme_file_uri( $fade_style ), array( $fade_dependency ), (string) filemtime( get_theme_file_path( $fade_style ) ) );
	}

	if ( $is_direction ) {
		$direction_style = '/assets/css/direction-single.css';
		wp_enqueue_style( 'sitio-cero-direction-single', get_theme_file_uri( $direction_style ), array( 'sitio-cero-participation', 'sitio-cero-hero-image-fade' ), (string) filemtime( get_theme_file_path( $direction_style ) ) );
	}

	if ( is_post_type_archive( 'direccion_municipal' ) && ! is_embed() ) {
		$directory_style  = '/assets/css/municipal-directory.css';
		$directory_script = '/assets/js/municipal-directory.js';
		wp_enqueue_style( 'sitio-cero-municipal-directory', get_theme_file_uri( $directory_style ), array( 'sitio-cero-main' ), (string) filemtime( get_theme_file_path( $directory_style ) ) );
		wp_enqueue_script(
			'sitio-cero-municipal-directory',
			get_theme_file_uri( $directory_script ),
			array(),
			(string) filemtime( get_theme_file_path( $directory_script ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_front_page() ) {
		$news_style  = '/assets/css/news-editorial.css';
		$news_script = '/assets/js/news-editorial.js';
		wp_enqueue_style( 'sitio-cero-news-editorial', get_theme_file_uri( $news_style ), array( 'sitio-cero-home' ), (string) filemtime( get_theme_file_path( $news_style ) ) );
		wp_enqueue_script(
			'sitio-cero-news-editorial',
			get_theme_file_uri( $news_script ),
			array( 'wp-i18n' ),
			(string) filemtime( get_theme_file_path( $news_script ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$notices_style  = '/assets/css/notices-carousel.css';
		$notices_script = '/assets/js/notices-carousel.js';
		wp_enqueue_style( 'sitio-cero-notices-carousel', get_theme_file_uri( $notices_style ), array( 'sitio-cero-home' ), (string) filemtime( get_theme_file_path( $notices_style ) ) );
		wp_enqueue_script(
			'sitio-cero-notices-carousel',
			get_theme_file_uri( $notices_script ),
			array( 'wp-i18n' ),
			(string) filemtime( get_theme_file_path( $notices_script ) ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_front_page() && function_exists( 'sitio_cero_get_hero_municipal' ) ) {
		$hero_municipal = sitio_cero_get_hero_municipal();
		if ( $hero_municipal['enabled'] ) {
			$style = '/assets/css/hero-municipal.css';
			wp_enqueue_style( 'sitio-cero-hero-municipal', get_theme_file_uri( $style ), array( 'sitio-cero-home' ), (string) filemtime( get_theme_file_path( $style ) ) );
			if ( count( $hero_municipal['slides'] ) > 1 ) {
				$script = '/assets/js/hero-municipal.js';
				wp_enqueue_script(
					'sitio-cero-hero-municipal',
					get_theme_file_uri( $script ),
					array(),
					(string) filemtime( get_theme_file_path( $script ) ),
					array(
						'in_footer' => true,
						'strategy'  => 'defer',
					)
				);
			}
		}
	}

	$logo_height_desktop = sitio_cero_sanitize_logo_height( get_theme_mod( 'sitio_cero_brand_logo_height_desktop', 102 ) );
	$logo_height_mobile  = sitio_cero_sanitize_logo_height( get_theme_mod( 'sitio_cero_brand_logo_height_mobile', 72 ) );
	$inline_css          = ':root{--sitio-cero-brand-logo-max-height:' . $logo_height_desktop . 'px;--sitio-cero-brand-logo-max-height-mobile:' . $logo_height_mobile . 'px;}';
	wp_add_inline_style( 'sitio-cero-main', $inline_css );

	wp_enqueue_script(
		'sitio-cero-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sitio_cero_assets' );

function sitio_cero_sanitize_attachment_id( $value ) {
	$id = is_scalar( $value ) ? absint( $value ) : 0;
	return $id && sitio_cero_attachment_can_be_associated( $id, 'image' ) ? $id : 0;
}

function sitio_cero_sanitize_logo_height( $value ) {
	$value = absint( $value );
	if ( $value < 36 ) {
		return 36;
	}
	if ( $value > 280 ) {
		return 280;
	}

	return $value;
}

function sitio_cero_get_brand_logo_data() {
	$fallback = array(
		'url'        => get_theme_file_uri( '/assets/images/logo-municipal-concepcion-2025.png' ),
		'width'      => 1241,
		'height'     => 532,
		'is_default' => true,
	);

	$logo_id = absint( get_theme_mod( 'sitio_cero_brand_logo_id', 0 ) );
	if ( $logo_id > 0 ) {
		$logo_src = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( is_array( $logo_src ) && ! empty( $logo_src[0] ) ) {
			$width  = ! empty( $logo_src[1] ) ? (int) $logo_src[1] : $fallback['width'];
			$height = ! empty( $logo_src[2] ) ? (int) $logo_src[2] : $fallback['height'];
			return array(
				'url'    => $logo_src[0],
				'width'  => $width,
				'height' => $height,
			);
		}
	}

	$custom_logo_id = absint( get_theme_mod( 'custom_logo', 0 ) );
	if ( $custom_logo_id > 0 ) {
		$logo_src = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( is_array( $logo_src ) && ! empty( $logo_src[0] ) ) {
			$width  = ! empty( $logo_src[1] ) ? (int) $logo_src[1] : $fallback['width'];
			$height = ! empty( $logo_src[2] ) ? (int) $logo_src[2] : $fallback['height'];
			return array(
				'url'    => $logo_src[0],
				'width'  => $width,
				'height' => $height,
			);
		}
	}

	return $fallback;
}

function sitio_cero_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'sitio_cero_header_brand',
		array(
			'title'       => __( 'Cabecera: Logo superior', 'sitio-cero' ),
			'priority'    => 35,
			'description' => __( 'Configura el archivo y tamaño del logo ubicado entre el topbar y el menu principal.', 'sitio-cero' ),
		)
	);

	$wp_customize->add_setting(
		'sitio_cero_brand_logo_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'sitio_cero_sanitize_attachment_id',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'sitio_cero_brand_logo_id',
			array(
				'label'       => __( 'Archivo de logo', 'sitio-cero' ),
				'section'     => 'sitio_cero_header_brand',
				'mime_type'   => 'image',
				'description' => __( 'Si no seleccionas uno, se usara el logo de Sitio (Identidad del sitio) o el logo por defecto del tema.', 'sitio-cero' ),
			)
		)
	);

	$wp_customize->add_setting(
		'sitio_cero_brand_logo_height_desktop',
		array(
			'default'           => 102,
			'sanitize_callback' => 'sitio_cero_sanitize_logo_height',
		)
	);

	$wp_customize->add_control(
		'sitio_cero_brand_logo_height_desktop',
		array(
			'label'       => __( 'Altura logo desktop (px)', 'sitio-cero' ),
			'section'     => 'sitio_cero_header_brand',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 36,
				'max'  => 280,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'sitio_cero_brand_logo_height_mobile',
		array(
			'default'           => 72,
			'sanitize_callback' => 'sitio_cero_sanitize_logo_height',
		)
	);

	$wp_customize->add_control(
		'sitio_cero_brand_logo_height_mobile',
		array(
			'label'       => __( 'Altura logo movil (px)', 'sitio-cero' ),
			'section'     => 'sitio_cero_header_brand',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 36,
				'max'  => 220,
				'step' => 1,
			),
		)
	);
}
add_action( 'customize_register', 'sitio_cero_customize_register' );
