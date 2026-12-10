<?php
/**
 * WordPress settings and media controls for Hero Municipal.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the capability required to edit homepage settings.
 *
 * @return string WordPress capability.
 */
function sitio_cero_hero_municipal_capability() {
	return 'edit_others_posts';
}
add_filter( 'option_page_capability_sitio_cero_hero_municipal', 'sitio_cero_hero_municipal_capability' );

/** Register the Hero Municipal menu and its screen assets. */
function sitio_cero_hero_municipal_admin_menu() {
	$screen = add_menu_page(
		__( 'Hero Municipal', 'sitio-cero' ),
		__( 'Hero Municipal', 'sitio-cero' ),
		sitio_cero_hero_municipal_capability(),
		'sitio-cero-hero-municipal',
		'sitio_cero_hero_municipal_admin_page',
		'dashicons-screenoptions',
		22
	);
	add_action( "load-{$screen}", 'sitio_cero_hero_municipal_admin_assets' );
}
add_action( 'admin_menu', 'sitio_cero_hero_municipal_admin_menu' );

/** Enqueue the media picker and slide editor. */
function sitio_cero_hero_municipal_admin_assets() {
	sitio_cero_enqueue_hero_media();
	$asset = '/assets/js/admin-hero-municipal.js';
	wp_enqueue_script( 'sitio-cero-admin-hero-municipal', SITIO_CERO_CONTENT_URL . $asset, array( 'wp-i18n' ), (string) filemtime( SITIO_CERO_CONTENT_PATH . $asset ), true );
}

/** Register the Hero Municipal option and its sanitizer. */
function sitio_cero_register_hero_municipal_settings() {
	register_setting(
		SITIO_CERO_HERO_MUNICIPAL_OPTION,
		SITIO_CERO_HERO_MUNICIPAL_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sitio_cero_sanitize_hero_municipal_settings',
		)
	);
}
add_action( 'admin_init', 'sitio_cero_register_hero_municipal_settings' );

/**
 * Validate one slide or card and normalize its editable fields.
 *
 * @param mixed $input Submitted slide or card fields.
 * @return array|null Validated fields or null when the item is invalid.
 */
function sitio_cero_sanitize_hero_municipal_item( $input ) {
	if ( ! is_array( $input ) ) {
		return null;
	}

	$item = sitio_cero_hero_municipal_card();
	foreach ( $item as $key => $value ) {
		$item[ $key ] = is_scalar( $input[ $key ] ?? null ) ? (string) $input[ $key ] : '';
	}

	$item['title']       = sanitize_text_field( $item['title'] );
	$item['kicker']      = sanitize_text_field( $item['kicker'] );
	$item['description'] = sanitize_textarea_field( $item['description'] );
	$item['cta_label']   = sanitize_text_field( $item['cta_label'] );
	$url                 = trim( $item['url'] );
	$item['url']         = esc_url_raw( $url, array( 'http', 'https' ) );
	$item['image_id']    = absint( $item['image_id'] );

	if ( '' === $item['title'] || ( '' !== $url && '' === $item['url'] ) || ( '' === $item['cta_label'] ) !== ( '' === $item['url'] ) ) {
		return null;
	}
	if ( $item['image_id'] && ! sitio_cero_attachment_can_be_associated( $item['image_id'], 'image' ) ) {
		return null;
	}
	return $item;
}

/**
 * Validate the carousel and cards before replacing the saved settings.
 *
 * @param mixed $input Submitted settings.
 * @return array|false Validated settings or the previous stored value.
 */
function sitio_cero_sanitize_hero_municipal_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$title = is_string( $input['title'] ?? null ) ? sanitize_text_field( $input['title'] ) : '';
	$rows  = is_array( $input['slides'] ?? null ) ? $input['slides'] : array();
	$cards = is_array( $input['cards'] ?? null ) ? $input['cards'] : array();

	$slides = array_map( 'sitio_cero_sanitize_hero_municipal_item', array_values( $rows ) );
	$cards  = array_map(
		static function ( $key ) use ( $cards ) {
			return sitio_cero_sanitize_hero_municipal_item( $cards[ $key ] ?? null );
		},
		array( 'wide', 'left', 'right' )
	);

	if ( '' === $title || ! $slides || count( $slides ) > SITIO_CERO_HERO_MUNICIPAL_MAX_SLIDES || in_array( null, array_merge( $slides, $cards ), true ) ) {
		add_settings_error(
			SITIO_CERO_HERO_MUNICIPAL_OPTION,
			'hero_municipal_invalid',
			__( 'Revisa los títulos, las imágenes y los CTA. Cada CTA debe tener un texto y un enlace válido, o quedar vacío. El carrusel admite de una a seis diapositivas.', 'sitio-cero' )
		);
		return get_option( SITIO_CERO_HERO_MUNICIPAL_OPTION );
	}

	return array(
		'enabled' => ! empty( $input['enabled'] ),
		'title'   => $title,
		'slides'  => $slides,
		'cards'   => array_combine( array( 'wide', 'left', 'right' ), $cards ),
	);
}

/**
 * Render the fields shared by a hero card and a slide.
 *
 * @param array  $item   Current field values.
 * @param string $prefix Input name prefix for this item.
 */
function sitio_cero_hero_municipal_admin_fields( $item, $prefix ) {
	$fields = array(
		'kicker'      => __( 'Categoría', 'sitio-cero' ),
		'title'       => __( 'Título', 'sitio-cero' ),
		'description' => __( 'Descripción breve', 'sitio-cero' ),
		'cta_label'   => __( 'Texto del botón', 'sitio-cero' ),
		'url'         => __( 'Enlace del botón', 'sitio-cero' ),
	);
	?>
	<?php foreach ( $fields as $key => $label ) : ?>
		<p>
			<label>
				<strong><?php echo esc_html( $label ); ?></strong><br>
				<?php if ( 'description' === $key ) : ?>
					<textarea class="large-text" name="<?php echo esc_attr( "{$prefix}[{$key}]" ); ?>" rows="2"><?php echo esc_textarea( $item[ $key ] ); ?></textarea>
				<?php else : ?>
					<input class="large-text" type="text" name="<?php echo esc_attr( "{$prefix}[{$key}]" ); ?>" value="<?php echo esc_attr( $item[ $key ] ); ?>"<?php echo 'title' === $key ? ' required' : ''; ?><?php echo 'url' === $key ? ' inputmode="url"' : ''; ?>>
				<?php endif; ?>
			</label>
		</p>
	<?php endforeach; ?>
	<p><strong><?php esc_html_e( 'Imagen', 'sitio-cero' ); ?></strong></p>
	<?php sitio_cero_hero_image_control( $item['image_id'], "{$prefix}[image_id]" ); ?>
	<?php
}

/**
 * Render one carousel slide editor or the template for new slides.
 *
 * @param array      $item  Current slide fields.
 * @param int|string $index Slide index or the editor template placeholder.
 */
function sitio_cero_hero_municipal_admin_slide( $item, $index ) {
	$is_template = '__index__' === $index;
	?>
	<fieldset class="card" data-hero-slide-editor>
		<legend><strong data-hero-slide-label><?php if ( ! $is_template ) : ?>
			<?php
			/* translators: %d: Slide number. */
			echo esc_html( sprintf( __( 'Diapositiva %d', 'sitio-cero' ), $index + 1 ) );
			?>
		<?php endif; ?></strong></legend>
		<?php sitio_cero_hero_municipal_admin_fields( $item, SITIO_CERO_HERO_MUNICIPAL_OPTION . "[slides][{$index}]" ); ?>
		<p class="hide-if-no-js">
			<button class="button" type="button" data-hero-slide-action="up"><?php esc_html_e( 'Subir', 'sitio-cero' ); ?></button>
			<button class="button" type="button" data-hero-slide-action="down"><?php esc_html_e( 'Bajar', 'sitio-cero' ); ?></button>
			<button class="button" type="button" data-hero-slide-action="remove"><?php esc_html_e( 'Quitar diapositiva', 'sitio-cero' ); ?></button>
		</p>
	</fieldset>
	<?php
}

/** Render the Hero Municipal settings screen for authorized editors. */
function sitio_cero_hero_municipal_admin_page() {
	if ( ! current_user_can( sitio_cero_hero_municipal_capability() ) ) {
		return;
	}

	$hero   = sitio_cero_get_hero_municipal();
	$option = SITIO_CERO_HERO_MUNICIPAL_OPTION;
	$labels = array(
		'wide'  => __( 'Tarjeta horizontal', 'sitio-cero' ),
		'left'  => __( 'Primera tarjeta secundaria', 'sitio-cero' ),
		'right' => __( 'Segunda tarjeta secundaria', 'sitio-cero' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hero Municipal', 'sitio-cero' ); ?></h1>
		<?php settings_errors(); ?>
		<p><?php esc_html_e( 'Edita la sección que aparece debajo de Trámites y servicios en la portada.', 'sitio-cero' ); ?></p>
		<form action="options.php" method="post" data-hero-municipal-editor data-hero-media-editor="<?php esc_attr_e( 'Elegir imagen para Hero Municipal', 'sitio-cero' ); ?>">
			<?php settings_fields( $option ); ?>
			<p>
				<label><input type="checkbox" name="<?php echo esc_attr( $option . '[enabled]' ); ?>" value="1" <?php checked( $hero['enabled'] ); ?>> <?php esc_html_e( 'Mostrar sección en la portada', 'sitio-cero' ); ?></label>
			</p>
			<p>
				<label><strong><?php esc_html_e( 'Título de la sección', 'sitio-cero' ); ?></strong><br>
					<input class="regular-text" type="text" required name="<?php echo esc_attr( $option . '[title]' ); ?>" value="<?php echo esc_attr( $hero['title'] ); ?>">
				</label>
			</p>
			<?php submit_button(); ?>

			<h2><?php esc_html_e( 'Carrusel principal', 'sitio-cero' ); ?></h2>
			<p><?php esc_html_e( 'Agrega hasta seis diapositivas. Si una diapositiva queda sin imagen, se muestra la vista de Concepción.', 'sitio-cero' ); ?></p>
			<div data-hero-slides-editor data-max-slides="<?php echo esc_attr( SITIO_CERO_HERO_MUNICIPAL_MAX_SLIDES ); ?>">
				<?php foreach ( $hero['slides'] as $index => $item ) : ?>
					<?php sitio_cero_hero_municipal_admin_slide( $item, $index ); ?>
				<?php endforeach; ?>
			</div>
			<template data-hero-slide-template>
				<?php sitio_cero_hero_municipal_admin_slide( sitio_cero_hero_municipal_card(), '__index__' ); ?>
			</template>
			<p class="hide-if-no-js">
				<button type="button" class="button" data-hero-slide-add><?php esc_html_e( 'Agregar diapositiva', 'sitio-cero' ); ?></button>
			</p>

			<h2><?php esc_html_e( 'Tarjetas destacadas', 'sitio-cero' ); ?></h2>
			<p><?php esc_html_e( 'Usa un enlace completo, una ruta del sitio o un destino de la portada como #agenda.', 'sitio-cero' ); ?></p>
			<?php foreach ( $labels as $key => $label ) : ?>
				<fieldset class="card">
					<legend><strong><?php echo esc_html( $label ); ?></strong></legend>
					<?php sitio_cero_hero_municipal_admin_fields( $hero['cards'][ $key ], "{$option}[cards][{$key}]" ); ?>
				</fieldset>
			<?php endforeach; ?>
			<?php submit_button( null, 'primary', 'submit-bottom' ); ?>
		</form>
	</div>
	<?php
}
