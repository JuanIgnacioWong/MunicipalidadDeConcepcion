<?php
/**
 * WordPress metabox for the front-page services section.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'option_page_capability_sitio_cero_home_tramites', 'sitio_cero_hero_municipal_capability' );

/** Register the Trámites y Servicios settings screen. */
function sitio_cero_tramites_admin_menu() {
	$screen = add_submenu_page(
		'sitio-cero-hero-municipal',
		__( 'Trámites y servicios', 'sitio-cero' ),
		__( 'Trámites y servicios', 'sitio-cero' ),
		sitio_cero_hero_municipal_capability(),
		'sitio-cero-tramites',
		'sitio_cero_tramites_admin_page'
	);
	if ( $screen ) {
		add_action( "load-{$screen}", 'sitio_cero_tramites_prepare_editor' );
	}
}
add_action( 'admin_menu', 'sitio_cero_tramites_admin_menu', 20 );

/** Register the postboxes and editor assets for Trámites y Servicios. */
function sitio_cero_tramites_prepare_editor() {
	$screen = get_current_screen();
	add_meta_box(
		'sitio-cero-tramites-content',
		__( 'Textos y ancla', 'sitio-cero' ),
		'sitio_cero_tramites_text_metabox',
		$screen
	);
	add_meta_box(
		'sitio-cero-tramites-menus',
		__( 'Tarjetas y accesos de la comunidad', 'sitio-cero' ),
		'sitio_cero_tramites_menus_metabox',
		$screen
	);
	wp_enqueue_script( 'postbox' );
	wp_add_inline_script( 'postbox', 'jQuery(function () { postboxes.add_postbox_toggles(pagenow); });' );
}

/** Register the Trámites y Servicios option and its sanitizer. */
function sitio_cero_tramites_register_settings() {
	register_setting(
		SITIO_CERO_TRAMITES_OPTION,
		SITIO_CERO_TRAMITES_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sitio_cero_tramites_sanitize',
		)
	);
}
add_action( 'admin_init', 'sitio_cero_tramites_register_settings' );

/**
 * Validate the section text, anchor and menu assignments.
 *
 * @param mixed $input Submitted section settings.
 * @return array|false Validated settings or the previous stored value.
 */
function sitio_cero_tramites_sanitize( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$settings = sitio_cero_get_tramites_settings();
	$error    = '';

	foreach ( sitio_cero_tramites_defaults() as $key => $default ) {
		$value = $input[ $key ] ?? $settings[ $key ];
		if ( is_int( $default ) ) {
			if ( ! is_scalar( $value ) || ! ctype_digit( (string) $value ) || ( (int) $value && ! wp_get_nav_menu_object( (int) $value ) ) ) {
				$error = __( 'Selecciona un menú de WordPress disponible para cada grupo.', 'sitio-cero' );
				break;
			}
			$settings[ $key ] = (int) $value;
		} else {
			$settings[ $key ] = is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';
			if ( '' === $settings[ $key ] ) {
				$error = __( 'Completa todos los campos de textos y ancla.', 'sitio-cero' );
				break;
			}
		}
	}

	if ( '' === $error ) {
		if ( ! preg_match( '/\A[A-Za-z][A-Za-z0-9_-]{0,79}\z/', $settings['anchor_id'] ) ) {
			$error = __( 'Escribe un ancla de hasta 80 caracteres. Empieza con una letra y usa letras sin tilde, números, guiones o guiones bajos.', 'sitio-cero' );
		} elseif ( sitio_cero_home_anchor_is_reserved( $settings['anchor_id'], SITIO_CERO_TRAMITES_ANCHOR, sitio_cero_get_hero_principal()['anchor_id'] ) ) {
			$error = __( 'Esa ancla ya está reservada para la portada. Elige otra.', 'sitio-cero' );
		}
	}

	if ( $error ) {
		add_settings_error( SITIO_CERO_TRAMITES_OPTION, 'tramites_invalid', $error );
		return get_option( SITIO_CERO_TRAMITES_OPTION );
	}

	return $settings;
}

/** Render the Trámites y Servicios settings page for authorized editors. */
function sitio_cero_tramites_admin_page() {
	if ( ! current_user_can( sitio_cero_hero_municipal_capability() ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1 id="sitio-cero-tramites-editor"><?php esc_html_e( 'Trámites y servicios de la portada', 'sitio-cero' ); ?></h1>
		<?php settings_errors(); ?>
		<form action="options.php" method="post" aria-labelledby="sitio-cero-tramites-editor">
			<?php
			settings_fields( SITIO_CERO_TRAMITES_OPTION );
			wp_nonce_field( 'closedpostboxes', 'closedpostboxesnonce', false );
			wp_nonce_field( 'meta-box-order', 'meta-box-order-nonce', false );
			?>
			<div id="poststuff">
				<?php do_meta_boxes( get_current_screen(), 'advanced', sitio_cero_get_tramites_settings() ); ?>
			</div>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Render the text and anchor controls for Trámites y Servicios.
 *
 * @param array $settings Current section settings.
 */
function sitio_cero_tramites_text_metabox( $settings ) {
	$fields = array(
		'title'                => __( 'Título de la sección', 'sitio-cero' ),
		'anchor_id'            => __( 'Ancla de la sección', 'sitio-cero' ),
		'more_link_label'      => __( 'Texto del enlace a más servicios', 'sitio-cero' ),
		'community_link_label' => __( 'Texto del enlace a la comunidad', 'sitio-cero' ),
		'service_nav_label'    => __( 'Nombre accesible del menú de tarjetas', 'sitio-cero' ),
		'community_nav_label'  => __( 'Nombre accesible del menú de comunidad', 'sitio-cero' ),
		'community_label'      => __( 'Etiqueta visible de los chips', 'sitio-cero' ),
	);
	?>
	<table class="form-table" role="presentation">
		<?php foreach ( $fields as $key => $label ) : ?>
			<?php $id = 'sitio-cero-tramites-' . $key; ?>
			<tr>
				<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
				<td>
					<input
						type="text"
						class="regular-text"
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( SITIO_CERO_TRAMITES_OPTION . "[{$key}]" ); ?>"
						value="<?php echo esc_attr( $settings[ $key ] ); ?>"
						required
						<?php if ( 'anchor_id' === $key ) : ?>
							pattern="[A-Za-z][A-Za-z0-9_\-]{0,79}" maxlength="80" spellcheck="false"
							autocapitalize="none" aria-describedby="tramites-anchor-help"
						<?php endif; ?>
					>
					<?php if ( 'anchor_id' === $key ) : ?>
						<p id="tramites-anchor-help" class="description"><?php esc_html_e( 'Empieza con una letra y usa hasta 80 caracteres entre letras sin tilde, números, guiones y guiones bajos. Los enlaces a #tramites seguirán funcionando.', 'sitio-cero' ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}

/**
 * Render the menu selectors and show their effective assignments.
 *
 * @param array $settings Current section settings.
 */
function sitio_cero_tramites_menus_metabox( $settings ) {
	$labels    = array(
		'tramites_hero' => __( 'Menú de tarjetas', 'sitio-cero' ),
		'hero_info'     => __( 'Menú de chips', 'sitio-cero' ),
	);
	$menus     = wp_get_nav_menus();
	$locations = get_nav_menu_locations();
	$can_edit  = current_user_can( 'edit_theme_options' );
	?>
	<p><?php esc_html_e( 'Las tarjetas muestran hasta ocho elementos de primer nivel. Los chips muestran los elementos de primer nivel de su menú.', 'sitio-cero' ); ?></p>
	<table class="form-table" role="presentation">
		<?php foreach ( $labels as $location => $label ) : ?>
			<?php
			$id       = 'sitio-cero-tramites-' . $location;
			$selected = wp_get_nav_menu_object( (int) $settings[ $location ] );
			$default  = wp_get_nav_menu_object( (int) ( $locations[ $location ] ?? 0 ) );
			$menu_id  = $selected ? $selected->term_id : 0;
			$active   = $selected ? $selected : $default;
			?>
			<tr>
				<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
				<td>
					<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( SITIO_CERO_TRAMITES_OPTION . "[{$location}]" ); ?>" aria-describedby="<?php echo esc_attr( $id . '-help' ); ?>">
						<option value="0" <?php selected( $menu_id, 0 ); ?>>
							<?php
							echo $default
								/* translators: %s: assigned WordPress menu name. */
								? esc_html( sprintf( __( 'Menú asignado (%s)', 'sitio-cero' ), $default->name ) )
								: esc_html__( 'Usar asignación de Apariencia → Menús', 'sitio-cero' );
							?>
						</option>
						<?php foreach ( $menus as $menu ) : ?>
							<option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( $menu_id, $menu->term_id ); ?>><?php echo esc_html( $menu->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description" id="<?php echo esc_attr( $id . '-help' ); ?>"><?php esc_html_e( 'Edita los nombres, destinos, iconos y orden desde Apariencia → Menús.', 'sitio-cero' ); ?></p>
					<?php if ( $can_edit ) : ?>
						<p>
							<a href="<?php echo esc_url( admin_url( $active ? 'nav-menus.php?action=edit&menu=' . $active->term_id : 'nav-menus.php?action=locations' ) ); ?>">
								<?php
								echo $active
									/* translators: %s: published WordPress menu name. */
									? esc_html( sprintf( __( 'Editar menú «%s»', 'sitio-cero' ), $active->name ) )
									: esc_html__( 'Asignar un menú a esta ubicación', 'sitio-cero' );
								?>
							</a>
						</p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
