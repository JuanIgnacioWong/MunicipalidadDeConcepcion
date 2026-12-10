<?php
/**
 * WordPress editor for the front-page hero.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'option_page_capability_sitio_cero_hero_principal', 'sitio_cero_hero_municipal_capability' );

/** Register the Hero Principal settings screen. */
function sitio_cero_hero_principal_admin_menu() {
	$screen = add_submenu_page(
		'sitio-cero-hero-municipal',
		__( 'Hero principal', 'sitio-cero' ),
		__( 'Hero principal', 'sitio-cero' ),
		sitio_cero_hero_municipal_capability(),
		'sitio-cero-hero-principal',
		'sitio_cero_hero_principal_admin_page'
	);

	if ( $screen ) {
		add_action( "load-{$screen}", 'sitio_cero_hero_principal_prepare_editor' );
	}
}
add_action( 'admin_menu', 'sitio_cero_hero_principal_admin_menu', 20 );

/** Prepare the settings screen and load its media picker. */
function sitio_cero_hero_principal_prepare_editor() {
	add_meta_box(
		'sitio-cero-hero-principal-content',
		__( 'Contenido del hero principal', 'sitio-cero' ),
		'sitio_cero_hero_principal_metabox',
		get_current_screen(),
		'normal'
	);
	sitio_cero_enqueue_hero_media();
	wp_enqueue_script( 'postbox' );
	wp_add_inline_script( 'postbox', 'jQuery(function () { postboxes.add_postbox_toggles(pagenow); });' );
}

/** Register the Hero Principal option and its sanitizer. */
function sitio_cero_hero_principal_register_settings() {
	register_setting(
		SITIO_CERO_HERO_PRINCIPAL_OPTION,
		SITIO_CERO_HERO_PRINCIPAL_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sitio_cero_hero_principal_sanitize',
		)
	);
}
add_action( 'admin_init', 'sitio_cero_hero_principal_register_settings' );

/**
 * Check whether a homepage anchor would collide with another section.
 *
 * @param string $anchor         Proposed anchor.
 * @param string $default_anchor Default anchor for this section.
 * @param string $other_anchor   Configured anchor of the other editable section.
 * @return bool Whether the anchor is reserved.
 */
function sitio_cero_home_anchor_is_reserved( $anchor, $default_anchor, $other_anchor ) {
	$reserved = array(
		'top',
		'content',
		'menu-principal',
		'tramites',
		'comunidad',
		'hero-principal',
		'hero-municipal',
		'noticias',
		'avisos',
		'avisos-grilla',
		'agenda',
		'canales',
		'servicios-municipales',
		strtolower( $other_anchor ),
	);

	if ( 0 === strcasecmp( $anchor, $default_anchor ) ) {
		return false;
	}

	$anchor = strtolower( $anchor );
	return in_array( $anchor, $reserved, true ) || preg_match( '/\A(?:municipal-home|site-header|menu-item|menu-quiero|hero-municipal|noticias-editorial|avisos)-/', $anchor );
}

/**
 * Validate the hero and retain the saved values if the submission is invalid.
 *
 * @param mixed $input Submitted hero settings.
 * @return array|false Validated settings or the previous stored value.
 */
function sitio_cero_hero_principal_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$hero  = sitio_cero_hero_principal_defaults();
	foreach ( $hero as $key => $value ) {
		$hero[ $key ] = is_scalar( $input[ $key ] ?? null ) ? sanitize_text_field( (string) $input[ $key ] ) : '';
	}
	$credit_url         = $hero['credit_url'];
	$hero['credit_url'] = esc_url_raw( $credit_url, array( 'https', 'http' ) );
	$hero['image_id']   = absint( $hero['image_id'] );
	$tramites           = sitio_cero_get_tramites_settings();
	$error              = '';

	if ( ! preg_match( '/\A[A-Za-z][A-Za-z0-9_-]{0,79}\z/', $hero['anchor_id'] ) ) {
		$error = __( 'El ancla debe comenzar con una letra y usar solo letras sin tilde, números, guiones o guiones bajos.', 'sitio-cero' );
	} elseif ( sitio_cero_home_anchor_is_reserved( $hero['anchor_id'], SITIO_CERO_HERO_PRINCIPAL_ANCHOR, $tramites['anchor_id'] ) ) {
		$error = __( 'Esa ancla ya está reservada para la portada. Elige otra.', 'sitio-cero' );
	} elseif ( '' === $hero['title'] || '' === $hero['search_label'] || '' === $hero['search_button'] ) {
		$error = __( 'Completa el título principal, la etiqueta del buscador y el texto del botón.', 'sitio-cero' );
	} elseif ( '' !== $credit_url && ( '' === $hero['credit_url'] || '' === $hero['credit'] ) ) {
		$error = __( 'Escribe el crédito y una dirección web válida para enlazarlo.', 'sitio-cero' );
	} elseif ( $hero['image_id'] && ! sitio_cero_attachment_can_be_associated( $hero['image_id'], 'image' ) ) {
		$error = __( 'Selecciona una imagen disponible en la biblioteca de medios.', 'sitio-cero' );
	}

	if ( $error ) {
		add_settings_error( SITIO_CERO_HERO_PRINCIPAL_OPTION, 'hero_principal_invalid', $error );
		return get_option( SITIO_CERO_HERO_PRINCIPAL_OPTION );
	}

	return $hero;
}

/** Render the Hero Principal settings page for authorized editors. */
function sitio_cero_hero_principal_admin_page() {
	if ( ! current_user_can( sitio_cero_hero_municipal_capability() ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1 id="hero-principal-editor"><?php esc_html_e( 'Hero principal', 'sitio-cero' ); ?></h1>
		<?php settings_errors(); ?>
		<form method="post" action="options.php" aria-labelledby="hero-principal-editor" data-hero-media-editor="<?php esc_attr_e( 'Elegir imagen para el hero principal', 'sitio-cero' ); ?>">
			<?php
			settings_fields( SITIO_CERO_HERO_PRINCIPAL_OPTION );
			wp_nonce_field( 'closedpostboxes', 'closedpostboxesnonce', false );
			wp_nonce_field( 'meta-box-order', 'meta-box-order-nonce', false );
			?>
			<div id="poststuff">
				<?php do_meta_boxes( get_current_screen(), 'normal', sitio_cero_get_hero_principal() ); ?>
			</div>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Render the editable hero text, photo and search settings.
 *
 * @param array $hero Current hero settings.
 */
function sitio_cero_hero_principal_metabox( $hero ) {
	$fields = array(
		'anchor_id'          => __( 'Ancla de la sección', 'sitio-cero' ),
		'eyebrow'            => __( 'Texto sobre el título', 'sitio-cero' ),
		'title'              => __( 'Título principal', 'sitio-cero' ),
		'search_label'       => __( 'Etiqueta del buscador', 'sitio-cero' ),
		'search_placeholder' => __( 'Ejemplo dentro del buscador', 'sitio-cero' ),
		'search_button'      => __( 'Texto del botón de búsqueda', 'sitio-cero' ),
		'image_id'           => __( 'Imagen', 'sitio-cero' ),
		'image_alt'          => __( 'Texto alternativo', 'sitio-cero' ),
		'credit'             => __( 'Crédito de la imagen', 'sitio-cero' ),
		'credit_url'         => __( 'Enlace del crédito', 'sitio-cero' ),
	);
	$help   = array(
		'anchor_id' => __( 'Úsala para enlazar a esta sección de la portada. Empieza con una letra y usa hasta 80 caracteres entre letras sin tilde, números, guiones y guiones bajos.', 'sitio-cero' ),
		'image_id'  => __( 'Si dejas este campo vacío, se muestra la panorámica de Concepción con su texto alternativo y crédito originales.', 'sitio-cero' ),
		'image_alt' => __( 'Si dejas este campo vacío, se usa el texto alternativo de la biblioteca de medios para la imagen elegida.', 'sitio-cero' ),
	);
	?>
	<table class="form-table" role="presentation">
		<?php foreach ( $fields as $key => $label ) : ?>
			<?php
			$id          = 'hero-principal-' . $key;
			$name        = SITIO_CERO_HERO_PRINCIPAL_OPTION . "[{$key}]";
			$description = isset( $help[ $key ] ) ? $id . '-description' : '';
			$is_image    = 'image_id' === $key;
			$is_required = in_array( $key, array( 'anchor_id', 'title', 'search_label', 'search_button' ), true );
			?>
			<tr>
				<th scope="row">
					<?php if ( $is_image ) : ?>
						<?php echo esc_html( $label ); ?>
					<?php else : ?>
						<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
					<?php endif; ?>
				</th>
				<td>
					<?php if ( $is_image ) : ?>
						<?php sitio_cero_hero_image_control( $hero[ $key ], $name, $description ); ?>
					<?php else : ?>
						<input
							class="regular-text"
							type="<?php echo 'credit_url' === $key ? 'url' : 'text'; ?>"
							id="<?php echo esc_attr( $id ); ?>"
							name="<?php echo esc_attr( $name ); ?>"
							value="<?php echo esc_attr( $hero[ $key ] ); ?>"
							<?php if ( $is_required ) : ?>
								required
							<?php endif; ?>
							<?php if ( $description ) : ?>
								aria-describedby="<?php echo esc_attr( $description ); ?>"
							<?php endif; ?>
							<?php if ( 'anchor_id' === $key ) : ?>
								pattern="[A-Za-z][A-Za-z0-9_\-]{0,79}" maxlength="80"
							<?php endif; ?>
						>
					<?php endif; ?>
					<?php if ( $description ) : ?>
						<p class="description" id="<?php echo esc_attr( $description ); ?>"><?php echo esc_html( $help[ $key ] ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
