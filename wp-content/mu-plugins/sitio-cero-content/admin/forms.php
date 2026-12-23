<?php
/**
 * Admin/forms — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_add_topbar_item_metaboxes() {
	add_meta_box(
		'sitio_cero_topbar_item_details',
		__( 'Configuracion del item', 'sitio-cero' ),
		'sitio_cero_render_topbar_item_metabox',
		'topbar_item',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_topbar_item_metaboxes' );

function sitio_cero_render_topbar_item_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_topbar_item_meta', 'sitio_cero_topbar_item_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_topbar_fields_present' );

	$type         = get_post_meta( $post->ID, 'sitio_cero_topbar_item_type', true );
	$subtitle     = get_post_meta( $post->ID, 'sitio_cero_topbar_item_subtitle', true );
	$url          = get_post_meta( $post->ID, 'sitio_cero_topbar_item_url', true );
	$icon         = get_post_meta( $post->ID, 'sitio_cero_topbar_item_icon', true );
	$target_blank = get_post_meta( $post->ID, 'sitio_cero_topbar_item_target_blank', true );

	if ( ! is_string( $type ) || '' === trim( $type ) ) {
		$type = 'info';
	}
	if ( ! is_string( $subtitle ) ) {
		$subtitle = '';
	}
	if ( ! is_string( $url ) ) {
		$url = '';
	}
	if ( ! is_string( $icon ) ) {
		$icon = '';
	}

	?>
	<p>
		<label for="sitio_cero_topbar_item_type"><strong><?php esc_html_e( 'Tipo de item', 'sitio-cero' ); ?></strong></label><br>
		<select id="sitio_cero_topbar_item_type" name="sitio_cero_topbar_item_type">
			<option value="info" <?php selected( $type, 'info' ); ?>><?php esc_html_e( 'Informacion', 'sitio-cero' ); ?></option>
			<option value="cta" <?php selected( $type, 'cta' ); ?>><?php esc_html_e( 'Boton destacado', 'sitio-cero' ); ?></option>
			<option value="link" <?php selected( $type, 'link' ); ?>><?php esc_html_e( 'Link simple', 'sitio-cero' ); ?></option>
		</select>
	</p>
	<p>
		<label for="sitio_cero_topbar_item_subtitle"><strong><?php esc_html_e( 'Subtitulo / valor', 'sitio-cero' ); ?></strong></label><br>
		<input type="text" class="widefat" id="sitio_cero_topbar_item_subtitle" name="sitio_cero_topbar_item_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: Ley de Transparencia', 'sitio-cero' ); ?>">
	</p>
	<p>
		<label for="sitio_cero_topbar_item_url"><strong><?php esc_html_e( 'URL (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<input type="url" class="widefat" id="sitio_cero_topbar_item_url" name="sitio_cero_topbar_item_url" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
	</p>
	<p>
		<label for="sitio_cero_topbar_item_icon"><strong><?php esc_html_e( 'Icono Material Symbols (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<input type="text" class="widefat" id="sitio_cero_topbar_item_icon" name="sitio_cero_topbar_item_icon" value="<?php echo esc_attr( $icon ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: info', 'sitio-cero' ); ?>">
	</p>
	<p>
		<label>
			<input type="checkbox" name="sitio_cero_topbar_item_target_blank" value="1" <?php checked( '1', (string) $target_blank ); ?>>
			<?php esc_html_e( 'Abrir enlace en nueva pestaña', 'sitio-cero' ); ?>
		</label>
	</p>
	<p><em><?php esc_html_e( 'Ordena los items con "Atributos de pagina > Orden" para simular un menu.', 'sitio-cero' ); ?></em></p>
	<?php
}

function sitio_cero_add_participacion_ciudadana_metaboxes() {
	add_meta_box(
		'sitio_cero_participacion_ciudadana',
		__( 'Contenido Participación Ciudadana', 'sitio-cero' ),
		'sitio_cero_render_participacion_ciudadana_metabox',
		'participacion_c',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_participacion_ciudadana_metaboxes' );

/**
 * Render a quick-link row in the existing editorial repeater.
 *
 * @param array $action Stored link, or an empty row for the add template.
 */
function sitio_cero_render_participacion_quicklink_row( $action = array() ) {
	?>
	<div class="sitio-cero-pc-row sitio-cero-pc-row--quicklink" data-pc-row>
		<div class="sitio-cero-pc-field">
			<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong>
				<input type="text" class="widefat" name="sitio_cero_pc_hero_action_label[]" value="<?php echo esc_attr( (string) ( $action['label'] ?? '' ) ); ?>">
			</label>
		</div>
		<div class="sitio-cero-pc-field">
			<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong>
				<input type="text" inputmode="url" class="widefat" name="sitio_cero_pc_hero_action_url[]" value="<?php echo esc_attr( (string) ( $action['url'] ?? '' ) ); ?>">
			</label>
		</div>
		<div class="sitio-cero-pc-field">
			<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong>
				<select class="widefat" name="sitio_cero_pc_hero_action_target[]">
					<option value=""<?php selected( '', $action['target'] ?? '' ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
					<option value="_blank"<?php selected( '_blank', $action['target'] ?? '' ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
				</select>
			</label>
		</div>
		<div class="sitio-cero-pc-field">
			<label><strong><?php esc_html_e( 'Icono', 'sitio-cero' ); ?></strong>
				<select class="widefat" name="sitio_cero_pc_hero_action_icon[]">
					<?php foreach ( sitio_cero_get_participacion_link_icons() as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $value, $action['icon'] ?? '' ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</div>
		<div class="sitio-cero-pc-row-actions">
			<button type="button" class="button" data-pc-move="up"><?php esc_html_e( 'Subir', 'sitio-cero' ); ?></button>
			<button type="button" class="button" data-pc-move="down"><?php esc_html_e( 'Bajar', 'sitio-cero' ); ?></button>
			<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
		</div>
	</div>
	<?php
}

function sitio_cero_render_participacion_ciudadana_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_participacion_ciudadana_meta', 'sitio_cero_participacion_ciudadana_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_pc_hero_actions_present' );
	sitio_cero_form_marker( 'sitio_cero_pc_subnav_items_present' );
	sitio_cero_form_marker( 'sitio_cero_pc_audiencias_links_present' );
	sitio_cero_form_marker( 'sitio_cero_pc_kit_items_present' );
	sitio_cero_form_marker( 'sitio_cero_pc_online_items_present' );
	sitio_cero_form_marker( 'sitio_cero_pc_recursos_items_present' );

	$data             = sitio_cero_get_participacion_ciudadana_meta( $post->ID );
	$hero_actions     = ! empty( $data['hero']['actions'] ) ? $data['hero']['actions'] : array(
		array(
			'label'  => '',
			'url'    => '',
			'target' => '',
		),
	);
	$subnav_items     = ! empty( $data['subnav'] ) ? $data['subnav'] : array(
		array(
			'label' => '',
			'url'   => '',
		),
	);
	$audiencias_links = ! empty( $data['audiencias']['links'] ) ? $data['audiencias']['links'] : array(
		array(
			'label'  => '',
			'url'    => '',
			'target' => '',
		),
	);
	$kit_items        = ! empty( $data['kit']['items'] ) ? $data['kit']['items'] : array(
		array(
			'label'  => '',
			'url'    => '',
			'target' => '',
		),
	);
	$online_items     = ! empty( $data['online']['items'] ) ? $data['online']['items'] : array(
		array(
			'label'  => '',
			'url'    => '',
			'target' => '',
		),
	);
	$recursos_items   = ! empty( $data['recursos']['items'] ) ? $data['recursos']['items'] : array(
		array(
			'title'   => '',
			'anchor'  => '',
			'content' => '',
		),
	);

	?>
	<div class="sitio-cero-pc-metabox">
		<h3><?php esc_html_e( 'Hero', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-grid">
			<p>
				<label for="sitio_cero_pc_hero_eyebrow"><strong><?php esc_html_e( 'Eyebrow', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_hero_eyebrow" name="sitio_cero_pc_hero_eyebrow" type="text" class="widefat" value="<?php echo esc_attr( $data['hero']['eyebrow'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_hero_title"><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_hero_title" name="sitio_cero_pc_hero_title" type="text" class="widefat" value="<?php echo esc_attr( $data['hero']['title'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_hero_lead"><strong><?php esc_html_e( 'Bajada', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_hero_lead" name="sitio_cero_pc_hero_lead" type="text" class="widefat" value="<?php echo esc_attr( $data['hero']['lead'] ); ?>">
			</p>
		</div>

		<h4><?php esc_html_e( 'Accesos directos (tarjetas)', 'sitio-cero' ); ?></h4>
		<p><?php esc_html_e( 'Agrega accesos, elige su icono y cambia el orden con Subir o Bajar. Una lista vacía oculta la sección.', 'sitio-cero' ); ?></p>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $hero_actions as $action ) : ?>
					<?php sitio_cero_render_participacion_quicklink_row( $action ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar acceso', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<?php sitio_cero_render_participacion_quicklink_row(); ?>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Subnav', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $subnav_items as $item ) : ?>
					<div class="sitio-cero-pc-row" data-pc-row>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_subnav_label[]" value="<?php echo esc_attr( (string) ( $item['label'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Enlace', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_subnav_url[]" value="<?php echo esc_attr( (string) ( $item['url'] ?? '' ) ); ?>" placeholder="#audiencias">
						</div>
						<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar enlace', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<div class="sitio-cero-pc-row" data-pc-row>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_subnav_label[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Enlace', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_subnav_url[]" value="" placeholder="#audiencias">
					</div>
					<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Audiencias Públicas', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-grid">
			<p>
				<label for="sitio_cero_pc_audiencias_kicker"><strong><?php esc_html_e( 'Kicker', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_audiencias_kicker" name="sitio_cero_pc_audiencias_kicker" type="text" class="widefat" value="<?php echo esc_attr( $data['audiencias']['kicker'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_audiencias_title"><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_audiencias_title" name="sitio_cero_pc_audiencias_title" type="text" class="widefat" value="<?php echo esc_attr( $data['audiencias']['title'] ); ?>">
			</p>
		</div>
		<p>
			<label for="sitio_cero_pc_audiencias_body"><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
			<textarea id="sitio_cero_pc_audiencias_body" name="sitio_cero_pc_audiencias_body" class="widefat" rows="6"><?php echo esc_textarea( $data['audiencias']['body'] ); ?></textarea>
			<small><?php esc_html_e( 'Puedes usar HTML básico (p, strong, ul, li, a).', 'sitio-cero' ); ?></small>
		</p>

		<h4><?php esc_html_e( 'Documentos de Audiencias', 'sitio-cero' ); ?></h4>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $audiencias_links as $link ) : ?>
					<div class="sitio-cero-pc-row" data-pc-row>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_audiencias_link_label[]" value="<?php echo esc_attr( (string) ( $link['label'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
							<input type="url" class="widefat" name="sitio_cero_pc_audiencias_link_url[]" value="<?php echo esc_url( (string) ( $link['url'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_pc_audiencias_link_target[]">
								<option value=""<?php selected( '', $link['target'] ?? '' ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
								<option value="_blank"<?php selected( '_blank', $link['target'] ?? '' ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
							</select>
						</div>
						<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar documento', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<div class="sitio-cero-pc-row" data-pc-row>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_audiencias_link_label[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
						<input type="url" class="widefat" name="sitio_cero_pc_audiencias_link_url[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
						<select class="widefat" name="sitio_cero_pc_audiencias_link_target[]">
							<option value=""><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
							<option value="_blank"><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
						</select>
					</div>
					<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Kit Elecciones', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-grid">
			<p>
				<label for="sitio_cero_pc_kit_kicker"><strong><?php esc_html_e( 'Kicker', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_kit_kicker" name="sitio_cero_pc_kit_kicker" type="text" class="widefat" value="<?php echo esc_attr( $data['kit']['kicker'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_kit_title"><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_kit_title" name="sitio_cero_pc_kit_title" type="text" class="widefat" value="<?php echo esc_attr( $data['kit']['title'] ); ?>">
			</p>
		</div>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $kit_items as $item ) : ?>
					<div class="sitio-cero-pc-row" data-pc-row>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_kit_item_label[]" value="<?php echo esc_attr( (string) ( $item['label'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
							<input type="url" class="widefat" name="sitio_cero_pc_kit_item_url[]" value="<?php echo esc_url( (string) ( $item['url'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_pc_kit_item_target[]">
								<option value=""<?php selected( '', $item['target'] ?? '' ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
								<option value="_blank"<?php selected( '_blank', $item['target'] ?? '' ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
							</select>
						</div>
						<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar archivo', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<div class="sitio-cero-pc-row" data-pc-row>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_kit_item_label[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
						<input type="url" class="widefat" name="sitio_cero_pc_kit_item_url[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
						<select class="widefat" name="sitio_cero_pc_kit_item_target[]">
							<option value=""><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
							<option value="_blank"><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
						</select>
					</div>
					<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Servicios en línea', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-grid">
			<p>
				<label for="sitio_cero_pc_online_kicker"><strong><?php esc_html_e( 'Kicker', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_online_kicker" name="sitio_cero_pc_online_kicker" type="text" class="widefat" value="<?php echo esc_attr( $data['online']['kicker'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_online_title"><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_online_title" name="sitio_cero_pc_online_title" type="text" class="widefat" value="<?php echo esc_attr( $data['online']['title'] ); ?>">
			</p>
		</div>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $online_items as $item ) : ?>
					<div class="sitio-cero-pc-row" data-pc-row>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_online_item_label[]" value="<?php echo esc_attr( (string) ( $item['label'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
							<input type="url" class="widefat" name="sitio_cero_pc_online_item_url[]" value="<?php echo esc_url( (string) ( $item['url'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_pc_online_item_target[]">
								<option value=""<?php selected( '', $item['target'] ?? '' ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
								<option value="_blank"<?php selected( '_blank', $item['target'] ?? '' ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
							</select>
						</div>
						<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar servicio', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<div class="sitio-cero-pc-row" data-pc-row>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_online_item_label[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
						<input type="url" class="widefat" name="sitio_cero_pc_online_item_url[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
						<select class="widefat" name="sitio_cero_pc_online_item_target[]">
							<option value=""><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
							<option value="_blank"><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
						</select>
					</div>
					<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Recursos y documentos', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-pc-grid">
			<p>
				<label for="sitio_cero_pc_recursos_kicker"><strong><?php esc_html_e( 'Kicker', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_recursos_kicker" name="sitio_cero_pc_recursos_kicker" type="text" class="widefat" value="<?php echo esc_attr( $data['recursos']['kicker'] ); ?>">
			</p>
			<p>
				<label for="sitio_cero_pc_recursos_title"><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_pc_recursos_title" name="sitio_cero_pc_recursos_title" type="text" class="widefat" value="<?php echo esc_attr( $data['recursos']['title'] ); ?>">
			</p>
		</div>
		<p class="description"><?php esc_html_e( 'Cada item es un acordeón. Puedes usar HTML (ul, li, a, h3, p).', 'sitio-cero' ); ?></p>
		<div class="sitio-cero-pc-repeater" data-pc-repeater>
			<div class="sitio-cero-pc-list" data-pc-list>
				<?php foreach ( $recursos_items as $item ) : ?>
					<div class="sitio-cero-pc-row sitio-cero-pc-row--stack" data-pc-row>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Título del acordeón', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_recursos_item_title[]" value="<?php echo esc_attr( (string) ( $item['title'] ?? '' ) ); ?>">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Anchor (opcional)', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_pc_recursos_item_anchor[]" value="<?php echo esc_attr( (string) ( $item['anchor'] ?? '' ) ); ?>" placeholder="ccosoc">
						</div>
						<div class="sitio-cero-pc-field">
							<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
							<textarea class="widefat" rows="8" name="sitio_cero_pc_recursos_item_content[]"><?php echo esc_textarea( (string) ( $item['content'] ?? '' ) ); ?></textarea>
						</div>
						<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-pc-add><?php esc_html_e( 'Agregar acordeón', 'sitio-cero' ); ?></button>
			<template data-pc-template>
				<div class="sitio-cero-pc-row sitio-cero-pc-row--stack" data-pc-row>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Título del acordeón', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_recursos_item_title[]" value="">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Anchor (opcional)', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_pc_recursos_item_anchor[]" value="" placeholder="ccosoc">
					</div>
					<div class="sitio-cero-pc-field">
						<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
						<textarea class="widefat" rows="8" name="sitio_cero_pc_recursos_item_content[]"></textarea>
					</div>
					<button type="button" class="button-link-delete" data-pc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>
	</div>
	<?php
}

function sitio_cero_add_municipalidad_metaboxes( $post_type, $post ) {
	if ( 'municipalidad' !== (string) $post_type ) {
		return;
	}

	$post_slug = '';
	if ( $post instanceof WP_Post ) {
		$post_slug = (string) $post->post_name;
	}

	$concejo_slugs   = array( 'concejo-municipal', 'concejales' );
	$is_concejo_page = in_array( $post_slug, $concejo_slugs, true );

	if ( ! $is_concejo_page ) {
		add_meta_box(
			'sitio_cero_municipalidad_bio',
			__( 'Bloque biografia de autoridad', 'sitio-cero' ),
			'sitio_cero_render_municipalidad_bio_metabox',
			'municipalidad',
			'normal',
			'high'
		);
	}

	add_meta_box(
		'sitio_cero_municipalidad_concejo',
		__( 'Grilla Concejo Municipal (5x2)', 'sitio-cero' ),
		'sitio_cero_render_municipalidad_concejo_metabox',
		'municipalidad',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_municipalidad_metaboxes', 10, 2 );

function sitio_cero_render_municipalidad_bio_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_bio_fields_present' );

	$is_alcalde        = 'alcalde' === (string) $post->post_name;
	$bio_enabled_value = (string) get_post_meta( $post->ID, 'sitio_cero_municipalidad_bio_enabled', true );
	$bio_enabled       = '1' === $bio_enabled_value || ( $is_alcalde && '' === $bio_enabled_value );
	$bio_title         = get_post_meta( $post->ID, 'sitio_cero_municipalidad_bio_title', true );
	$bio_text          = get_post_meta( $post->ID, 'sitio_cero_municipalidad_bio_text', true );
	$signer_name       = get_post_meta( $post->ID, 'sitio_cero_municipalidad_signer_name', true );
	$signer_role       = get_post_meta( $post->ID, 'sitio_cero_municipalidad_signer_role', true );

	if ( ! is_string( $bio_title ) ) {
		$bio_title = '';
	}
	if ( ! is_string( $bio_text ) ) {
		$bio_text = '';
	}
	if ( ! is_string( $signer_name ) ) {
		$signer_name = '';
	}
	if ( ! is_string( $signer_role ) ) {
		$signer_role = '';
	}
	?>
	<?php if ( ! $is_alcalde ) : ?>
		<p class="description"><?php esc_html_e( 'Este bloque fue pensado para la pagina con slug "alcalde". Puedes dejarlo vacio en otras paginas.', 'sitio-cero' ); ?></p>
	<?php endif; ?>

	<p>
		<label>
			<input type="checkbox" name="sitio_cero_municipalidad_bio_enabled" value="1" <?php checked( $bio_enabled ); ?>>
			<?php esc_html_e( 'Activar perfil de Alcaldía', 'sitio-cero' ); ?>
		</label>
	</p>

	<p class="description">
		<?php esc_html_e( 'El retrato usa la Imagen destacada y se muestra a la derecha en escritorio y antes de la biografía en móvil.', 'sitio-cero' ); ?>
	</p>

	<p>
		<label for="sitio_cero_municipalidad_bio_title"><strong><?php esc_html_e( 'Título del mensaje', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_municipalidad_bio_title" type="text" name="sitio_cero_municipalidad_bio_title" class="widefat" value="<?php echo esc_attr( $bio_title ); ?>">
	</p>

	<p>
		<label for="sitio_cero_municipalidad_bio_text"><strong><?php esc_html_e( 'Biografía y mensaje', 'sitio-cero' ); ?></strong></label>
		<textarea id="sitio_cero_municipalidad_bio_text" name="sitio_cero_municipalidad_bio_text" class="widefat" rows="12" aria-describedby="sitio-cero-mayor-content-help"><?php echo esc_textarea( $bio_text ); ?></textarea>
		<span class="description" id="sitio-cero-mayor-content-help"><?php esc_html_e( 'Escribe primero la biografía. El mensaje comienza en el primer párrafo que abre con comillas o en una cita HTML (blockquote); los párrafos siguientes pertenecen al mensaje. Si no hay una cita, todo el texto se conserva como biografía.', 'sitio-cero' ); ?></span>
	</p>

	<div class="sitio-cero-bio-signers">
		<p class="sitio-cero-bio-signers__field">
			<label for="sitio_cero_municipalidad_signer_name"><strong><?php esc_html_e( 'Nombre firmante', 'sitio-cero' ); ?></strong></label>
			<input id="sitio_cero_municipalidad_signer_name" type="text" name="sitio_cero_municipalidad_signer_name" class="widefat" value="<?php echo esc_attr( $signer_name ); ?>">
		</p>
		<p class="sitio-cero-bio-signers__field">
			<label for="sitio_cero_municipalidad_signer_role"><strong><?php esc_html_e( 'Cargo firmante', 'sitio-cero' ); ?></strong></label>
			<input id="sitio_cero_municipalidad_signer_role" type="text" name="sitio_cero_municipalidad_signer_role" class="widefat" value="<?php echo esc_attr( $signer_role ); ?>">
		</p>
	</div>
	<?php
}

function sitio_cero_render_municipalidad_concejo_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_concejo_fields_present' );
	sitio_cero_form_marker( 'sitio_cero_municipalidad_concejo_members_present' );

	$is_concejo_page       = 'concejo-municipal' === (string) $post->post_name;
	$concejo_enabled_value = (string) get_post_meta( $post->ID, 'sitio_cero_municipalidad_concejo_enabled', true );
	$concejo_enabled       = '1' === $concejo_enabled_value || ( $is_concejo_page && '' === $concejo_enabled_value );
	$members               = get_post_meta( $post->ID, 'sitio_cero_municipalidad_concejo_members', true );

	if ( ! is_array( $members ) || empty( $members ) ) {
		$members = sitio_cero_get_default_concejo_members();
	}

	$members = array_slice( array_values( $members ), 0, 10 );
	while ( count( $members ) < 10 ) {
		$members[] = array(
			'name'      => '',
			'email'     => '',
			'image_url' => '',
		);
	}
	?>
	<?php if ( ! $is_concejo_page ) : ?>
		<p class="description"><?php esc_html_e( 'Este bloque fue pensado para la pagina con slug "concejo-municipal".', 'sitio-cero' ); ?></p>
	<?php endif; ?>

	<p>
		<label>
			<input type="checkbox" name="sitio_cero_municipalidad_concejo_enabled" value="1" <?php checked( $concejo_enabled ); ?>>
			<?php esc_html_e( 'Activar directorio del Concejo Municipal', 'sitio-cero' ); ?>
		</label>
	</p>

	<p class="description"><?php esc_html_e( 'Edita nombre, correo, redes sociales, WhatsApp e imagen vertical de cada integrante. La imagen acepta URL (por ejemplo desde Biblioteca de Medios).', 'sitio-cero' ); ?></p>
	<p class="description"><?php esc_html_e( 'Conserva la afiliación entre paréntesis al final del nombre; se mostrará por separado. Las filas con nombre vacío no se publican. Selecciona un retrato distinto de la Biblioteca de Medios para cada persona; si falta o se repite, se mostrarán iniciales provisionales. Comprueba que cada red corresponda al perfil de la persona en el servicio indicado.', 'sitio-cero' ); ?></p>


	<table class="widefat striped sitio-cero-concejo-table">
		<thead>
			<tr>
				<th class="sitio-cero-concejo-table__name"><?php esc_html_e( 'Nombre', 'sitio-cero' ); ?></th>
				<th class="sitio-cero-concejo-table__email"><?php esc_html_e( 'Correo electronico', 'sitio-cero' ); ?></th>
				<th class="sitio-cero-concejo-table__social"><?php esc_html_e( 'Redes y WhatsApp', 'sitio-cero' ); ?></th>
				<th class="sitio-cero-concejo-table__image"><?php esc_html_e( 'URL imagen (vertical)', 'sitio-cero' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $members as $index => $member ) : ?>
				<?php
				$member_name      = is_array( $member ) && isset( $member['name'] ) ? (string) $member['name'] : '';
				$member_email     = is_array( $member ) && isset( $member['email'] ) ? (string) $member['email'] : '';
				$member_image_url = is_array( $member ) && isset( $member['image_url'] ) ? (string) $member['image_url'] : '';
				$member_facebook  = is_array( $member ) && isset( $member['facebook'] ) ? (string) $member['facebook'] : '';
				$member_instagram = is_array( $member ) && isset( $member['instagram'] ) ? (string) $member['instagram'] : '';
				$member_x         = is_array( $member ) && isset( $member['x'] ) ? (string) $member['x'] : '';
				$member_whatsapp  = is_array( $member ) && isset( $member['whatsapp'] ) ? (string) $member['whatsapp'] : '';
				$preview_alt      = '' !== $member_name
					? sprintf( /* translators: %s: council member name. */ __( 'Imagen de %s', 'sitio-cero' ), $member_name )
					: __( 'Previsualizacion de imagen', 'sitio-cero' );
				?>
				<tr>
					<td>
						<label for="sitio_cero_municipalidad_concejo_member_name_<?php echo esc_attr( (string) $index ); ?>" class="screen-reader-text"><?php esc_html_e( 'Nombre', 'sitio-cero' ); ?></label>
						<input
							id="sitio_cero_municipalidad_concejo_member_name_<?php echo esc_attr( (string) $index ); ?>"
							type="text"
							name="sitio_cero_municipalidad_concejo_member_name[]"
							class="widefat"
							value="<?php echo esc_attr( $member_name ); ?>"
							placeholder="<?php echo esc_attr( sprintf( /* translators: %d: council member number. */ __( 'Concejal %d', 'sitio-cero' ), $index + 1 ) ); ?>"
						>
					</td>
					<td>
						<label for="sitio_cero_municipalidad_concejo_member_email_<?php echo esc_attr( (string) $index ); ?>" class="screen-reader-text"><?php esc_html_e( 'Correo electronico', 'sitio-cero' ); ?></label>
						<input
							id="sitio_cero_municipalidad_concejo_member_email_<?php echo esc_attr( (string) $index ); ?>"
							type="email"
							name="sitio_cero_municipalidad_concejo_member_email[]"
							class="widefat"
							value="<?php echo esc_attr( $member_email ); ?>"
							placeholder="<?php echo esc_attr( 'concejal' . ( $index + 1 ) . '@municipio.cl' ); ?>"
						>
					</td>
					<td>
						<div class="sitio-cero-concejo-social">
							<label class="sitio-cero-concejo-social__field">
								<?php esc_html_e( 'Facebook', 'sitio-cero' ); ?>
								<input
									type="url"
									name="sitio_cero_municipalidad_concejo_member_facebook[]"
									class="widefat"
									value="<?php echo esc_attr( esc_url_raw( $member_facebook ) ); ?>"
									placeholder="https://facebook.com/usuario"
								>
							</label>
							<label class="sitio-cero-concejo-social__field">
								<?php esc_html_e( 'Instagram', 'sitio-cero' ); ?>
								<input
									type="url"
									name="sitio_cero_municipalidad_concejo_member_instagram[]"
									class="widefat"
									value="<?php echo esc_attr( esc_url_raw( $member_instagram ) ); ?>"
									placeholder="https://instagram.com/usuario"
								>
							</label>
							<label class="sitio-cero-concejo-social__field">
								<?php esc_html_e( 'X / Twitter', 'sitio-cero' ); ?>
								<input
									type="url"
									name="sitio_cero_municipalidad_concejo_member_x[]"
									class="widefat"
									value="<?php echo esc_attr( esc_url_raw( $member_x ) ); ?>"
									placeholder="https://x.com/usuario"
								>
							</label>
							<label class="sitio-cero-concejo-social__field">
								<?php esc_html_e( 'WhatsApp', 'sitio-cero' ); ?>
								<input
									type="text"
									name="sitio_cero_municipalidad_concejo_member_whatsapp[]"
									class="widefat"
									value="<?php echo esc_attr( $member_whatsapp ); ?>"
									placeholder="https://wa.me/569..."
								>
							</label>
						</div>
					</td>
					<td>
						<label for="sitio_cero_municipalidad_concejo_member_image_<?php echo esc_attr( (string) $index ); ?>" class="screen-reader-text"><?php esc_html_e( 'URL imagen', 'sitio-cero' ); ?></label>
						<input
							id="sitio_cero_municipalidad_concejo_member_image_<?php echo esc_attr( (string) $index ); ?>"
							type="url"
							name="sitio_cero_municipalidad_concejo_member_image[]"
							class="widefat sitio-cero-concejo-image-url"
							value="<?php echo esc_attr( esc_url_raw( $member_image_url ) ); ?>"
							placeholder="https://..."
						>
						<button type="button" class="button button-secondary sitio-cero-media-picker" data-target="#sitio_cero_municipalidad_concejo_member_image_<?php echo esc_attr( (string) $index ); ?>">
							<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
						</button>
						<div class="sitio-cero-concejo-image-preview">
							<img
								class="sitio-cero-concejo-image-preview__img<?php echo '' === $member_image_url ? ' is-hidden' : ''; ?>"
								src="<?php echo esc_url( $member_image_url ); ?>"
								alt="<?php echo esc_attr( $preview_alt ); ?>"
							>
							<span class="sitio-cero-concejo-image-placeholder<?php echo '' !== $member_image_url ? ' is-hidden' : ''; ?>">
								<?php esc_html_e( 'Sin imagen', 'sitio-cero' ); ?>
							</span>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

function sitio_cero_add_canal_ciudadano_metaboxes() {
	add_meta_box(
		'sitio_cero_canal_ciudadano_settings',
		__( 'Configuracion de portada', 'sitio-cero' ),
		'sitio_cero_render_canal_ciudadano_metabox',
		'canal_ciudadano',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_canal_ciudadano_metaboxes' );

function sitio_cero_render_canal_ciudadano_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_canal_ciudadano_meta', 'sitio_cero_canal_ciudadano_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_canal_fields_present' );

	$visible_value = get_post_meta( $post->ID, 'sitio_cero_canal_visible', true );
	$visible       = '' === (string) $visible_value || '1' === (string) $visible_value;
	$button_label  = get_post_meta( $post->ID, 'sitio_cero_canal_button_label', true );
	$button_url    = get_post_meta( $post->ID, 'sitio_cero_canal_button_url', true );

	if ( ! is_string( $button_label ) ) {
		$button_label = '';
	}
	if ( ! is_string( $button_url ) ) {
		$button_url = '';
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="sitio_cero_canal_visible" value="1"<?php checked( $visible ); ?>>
			<?php esc_html_e( 'Mostrar este bloque en el front page', 'sitio-cero' ); ?>
		</label>
	</p>
	<p>
		<label for="sitio_cero_canal_button_label"><strong><?php esc_html_e( 'Texto del boton (opcional)', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_canal_button_label" type="text" name="sitio_cero_canal_button_label" class="widefat" value="<?php echo esc_attr( $button_label ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: Ir a canales de atencion', 'sitio-cero' ); ?>">
	</p>
	<p>
		<label for="sitio_cero_canal_button_url"><strong><?php esc_html_e( 'URL del boton (opcional)', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_canal_button_url" type="url" name="sitio_cero_canal_button_url" class="widefat" value="<?php echo esc_attr( esc_url_raw( $button_url ) ); ?>" placeholder="#canales">
	</p>
	<p class="description">
		<?php esc_html_e( 'Si creas varios canales visibles, se mostrara el primero segun orden de menu.', 'sitio-cero' ); ?>
	</p>
	<?php
}

function sitio_cero_add_evento_municipal_metaboxes() {
	add_meta_box(
		'sitio_cero_evento_municipal_datos',
		__( 'Datos del evento', 'sitio-cero' ),
		'sitio_cero_render_evento_municipal_metabox',
		'evento_municipal',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_evento_municipal_metaboxes' );

function sitio_cero_render_evento_municipal_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_evento_municipal_meta', 'sitio_cero_evento_municipal_meta_nonce' );

	$date_value  = sitio_cero_get_evento_fecha( $post->ID );
	$time_value  = sitio_cero_get_evento_hora( $post->ID );
	$place_value = get_post_meta( $post->ID, 'sitio_cero_evento_lugar', true );
	$map_value   = get_post_meta( $post->ID, 'sitio_cero_evento_mapa_url', true );

	if ( ! is_string( $place_value ) ) {
		$place_value = '';
	}
	if ( ! is_string( $map_value ) ) {
		$map_value = '';
	}
	?>
	<p>
		<label for="sitio_cero_evento_fecha"><strong><?php esc_html_e( 'Fecha del evento', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_evento_fecha"
			name="sitio_cero_evento_fecha"
			type="date"
			class="widefat"
			value="<?php echo esc_attr( $date_value ); ?>"
		>
	</p>

	<p>
		<label for="sitio_cero_evento_hora"><strong><?php esc_html_e( 'Hora (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_evento_hora"
			name="sitio_cero_evento_hora"
			type="time"
			class="widefat"
			value="<?php echo esc_attr( $time_value ); ?>"
		>
	</p>

	<p>
		<label for="sitio_cero_evento_lugar"><strong><?php esc_html_e( 'Lugar (texto)', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_evento_lugar"
			name="sitio_cero_evento_lugar"
			type="text"
			class="widefat"
			value="<?php echo esc_attr( $place_value ); ?>"
			placeholder="<?php esc_attr_e( 'Ejemplo: Plaza principal, Concepcion', 'sitio-cero' ); ?>"
		>
	</p>

	<p>
		<label for="sitio_cero_evento_mapa_url"><strong><?php esc_html_e( 'Google Maps o enlace de ubicacion (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_evento_mapa_url"
			name="sitio_cero_evento_mapa_url"
			type="url"
			class="widefat"
			value="<?php echo esc_attr( esc_url_raw( $map_value ) ); ?>"
			placeholder="https://maps.google.com/..."
		>
	</p>
	<?php
}

function sitio_cero_add_direccion_municipal_metaboxes() {
	add_meta_box(
		'sitio_cero_direccion_municipal_datos',
		__( 'Estructura de la direccion municipal', 'sitio-cero' ),
		'sitio_cero_render_direccion_municipal_metabox',
		'direccion_municipal',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_direccion_municipal_metaboxes' );

function sitio_cero_render_direccion_municipal_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_direccion_municipal_meta', 'sitio_cero_direccion_municipal_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_direccion_telefonos_present' );
	sitio_cero_form_marker( 'sitio_cero_direccion_resource_blocks_present' );
	sitio_cero_form_marker( 'sitio_cero_direccion_sections_present' );

	$director_label = get_post_meta( $post->ID, 'sitio_cero_direccion_director_label', true );
	if ( ! is_string( $director_label ) ) {
		$director_label = '';
	}

	$director    = get_post_meta( $post->ID, 'sitio_cero_direccion_director', true );
	$profesion   = get_post_meta( $post->ID, 'sitio_cero_direccion_profesion', true );
	$telefonos   = get_post_meta( $post->ID, 'sitio_cero_direccion_telefonos', true );
	$email       = get_post_meta( $post->ID, 'sitio_cero_direccion_email', true );
	$direccion   = get_post_meta( $post->ID, 'sitio_cero_direccion_direccion', true );
	$mapa_url    = get_post_meta( $post->ID, 'sitio_cero_direccion_mapa_url', true );
	$custom_html = get_post_meta( $post->ID, 'sitio_cero_direccion_custom_html', true );
	$custom_css  = get_post_meta( $post->ID, 'sitio_cero_direccion_custom_css', true );

	if ( ! is_string( $director ) ) {
		$director = '';
	}
	if ( ! is_string( $profesion ) ) {
		$profesion = '';
	}
	if ( ! is_array( $telefonos ) ) {
		$telefonos = array();
	}
	if ( empty( $telefonos ) ) {
		$telefonos = array( '' );
	}
	if ( ! is_string( $email ) ) {
		$email = '';
	}
	if ( ! is_string( $direccion ) ) {
		$direccion = '';
	}
	if ( ! is_string( $mapa_url ) ) {
		$mapa_url = '';
	}
	if ( ! is_string( $custom_html ) ) {
		$custom_html = '';
	}
	if ( ! is_string( $custom_css ) ) {
		$custom_css = '';
	}

	$documentos = get_post_meta( $post->ID, 'sitio_cero_direccion_documentos', true );
	if ( ! is_string( $documentos ) ) {
		$documentos = '';
	}
	$archivos = get_post_meta( $post->ID, 'sitio_cero_direccion_archivos', true );
	if ( ! is_string( $archivos ) ) {
		$archivos = '';
	}
	$recursos_titulo = get_post_meta( $post->ID, 'sitio_cero_direccion_recursos_titulo', true );
	if ( ! is_string( $recursos_titulo ) ) {
		$recursos_titulo = '';
	}
	$documentos_titulo = get_post_meta( $post->ID, 'sitio_cero_direccion_documentos_titulo', true );
	if ( ! is_string( $documentos_titulo ) ) {
		$documentos_titulo = '';
	}
	$archivos_titulo = get_post_meta( $post->ID, 'sitio_cero_direccion_archivos_titulo', true );
	if ( ! is_string( $archivos_titulo ) ) {
		$archivos_titulo = '';
	}
	$documentos_html = get_post_meta( $post->ID, 'sitio_cero_direccion_documentos_html', true );
	if ( ! is_string( $documentos_html ) ) {
		$documentos_html = '';
	}
	$archivos_html = get_post_meta( $post->ID, 'sitio_cero_direccion_archivos_html', true );
	if ( ! is_string( $archivos_html ) ) {
		$archivos_html = '';
	}
	$icon_options          = sitio_cero_get_aviso_file_icon_options();
	$resource_type_options = array(
		'documentos' => __( 'Documentos', 'sitio-cero' ),
		'archivos'   => __( 'Archivos', 'sitio-cero' ),
	);
	$resource_blocks       = sitio_cero_get_direccion_resource_blocks( $post->ID );
	$sections              = function_exists( 'sitio_cero_get_direccion_sections' )
		? sitio_cero_get_direccion_sections( $post->ID )
		: array();

	if ( empty( $resource_blocks ) ) {
		if ( '' !== trim( $documentos ) || '' !== trim( (string) wp_strip_all_tags( $documentos_html ) ) || '' !== trim( $documentos_titulo ) ) {
			$resource_blocks[] = array(
				'title' => '' !== trim( $documentos_titulo ) ? $documentos_titulo : __( 'Documentos', 'sitio-cero' ),
				'type'  => 'documentos',
				'html'  => $documentos_html,
				'links' => $documentos,
			);
		}

		if ( '' !== trim( $archivos ) || '' !== trim( (string) wp_strip_all_tags( $archivos_html ) ) || '' !== trim( $archivos_titulo ) ) {
			$resource_blocks[] = array(
				'title' => '' !== trim( $archivos_titulo ) ? $archivos_titulo : __( 'Archivos', 'sitio-cero' ),
				'type'  => 'archivos',
				'html'  => $archivos_html,
				'links' => $archivos,
			);
		}
	}

	if ( empty( $resource_blocks ) ) {
		$resource_blocks[] = array(
			'title' => __( 'Documentos', 'sitio-cero' ),
			'type'  => 'documentos',
			'html'  => '',
			'links' => '',
		);
	}

	$section_style_options        = array(
		''      => __( 'Predeterminado', 'sitio-cero' ),
		'paper' => __( 'Papel', 'sitio-cero' ),
		'soft'  => __( 'Suave', 'sitio-cero' ),
		'dark'  => __( 'Oscuro', 'sitio-cero' ),
	);
	$section_button_style_options = array(
		'pill'      => __( 'Blanco', 'sitio-cero' ),
		'card'      => __( 'Azul A', 'sitio-cero' ),
		'card-dark' => __( 'Azul B', 'sitio-cero' ),
	);

	?>
	<div class="sitio-cero-dm-metabox">
		<h3><?php esc_html_e( 'Columna 1: Organizacion', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-dm-grid">
			<p>
				<label for="sitio_cero_direccion_director_label"><strong><?php esc_html_e( 'Etiqueta del cargo', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_direccion_director_label" name="sitio_cero_direccion_director_label" type="text" class="widefat" value="<?php echo esc_attr( $director_label ); ?>" placeholder="<?php esc_attr_e( 'Director o directora', 'sitio-cero' ); ?>" aria-describedby="sitio_cero_direccion_director_label_help">
				<span id="sitio_cero_direccion_director_label_help" class="description"><?php esc_html_e( 'Texto sobre el nombre, por ejemplo: Director, Directora o Directora (s). Si se deja vacío, se muestra Director o directora.', 'sitio-cero' ); ?></span>
			</p>
			<p>
				<label for="sitio_cero_direccion_director"><strong><?php esc_html_e( 'Nombre de la persona a cargo', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_direccion_director" name="sitio_cero_direccion_director" type="text" class="widefat" value="<?php echo esc_attr( $director ); ?>" placeholder="<?php esc_attr_e( 'Nombre del director o directora', 'sitio-cero' ); ?>">
			</p>
			<p>
				<label for="sitio_cero_direccion_profesion"><strong><?php esc_html_e( 'Profesion (opcional)', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_direccion_profesion" name="sitio_cero_direccion_profesion" type="text" class="widefat" value="<?php echo esc_attr( $profesion ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: Administrador publico', 'sitio-cero' ); ?>">
			</p>
			<p>
				<label for="sitio_cero_direccion_email"><strong><?php esc_html_e( 'Email', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_direccion_email" name="sitio_cero_direccion_email" type="email" class="widefat" value="<?php echo esc_attr( $email ); ?>" placeholder="direccion@municipio.cl">
			</p>
			<p>
				<label for="sitio_cero_direccion_direccion"><strong><?php esc_html_e( 'Direccion', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_direccion_direccion" name="sitio_cero_direccion_direccion" type="text" class="widefat" value="<?php echo esc_attr( $direccion ); ?>" placeholder="<?php esc_attr_e( 'Calle, numero, comuna', 'sitio-cero' ); ?>">
			</p>
		</div>

		<p><strong><?php esc_html_e( 'Telefonos (puedes agregar mas de uno)', 'sitio-cero' ); ?></strong></p>
		<div class="sitio-cero-dm-phones">
			<div class="sitio-cero-dm-phones__list" data-phones-list>
				<?php foreach ( $telefonos as $telefono ) : ?>
					<div class="sitio-cero-dm-phones__row" data-phone-row>
						<input type="text" class="widefat" name="sitio_cero_direccion_telefonos[]" value="<?php echo esc_attr( sanitize_text_field( (string) $telefono ) ); ?>" placeholder="+56 41 220 0000">
						<button type="button" class="button-link-delete" data-phone-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" data-phone-add><?php esc_html_e( 'Agregar telefono', 'sitio-cero' ); ?></button>
			<template data-phone-template>
				<div class="sitio-cero-dm-phones__row" data-phone-row>
					<input type="text" class="widefat" name="sitio_cero_direccion_telefonos[]" value="" placeholder="+56 41 220 0000">
					<button type="button" class="button-link-delete" data-phone-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Columna 2: Mapa (Google Maps)', 'sitio-cero' ); ?></h3>
		<p>
			<label for="sitio_cero_direccion_mapa_url"><strong><?php esc_html_e( 'URL embed de Google Maps (opcional)', 'sitio-cero' ); ?></strong></label>
			<input id="sitio_cero_direccion_mapa_url" name="sitio_cero_direccion_mapa_url" type="url" class="widefat" value="<?php echo esc_attr( esc_url_raw( $mapa_url ) ); ?>" placeholder="https://www.google.com/maps/embed?...">
			<small><?php esc_html_e( 'Si lo dejas vacio, el mapa se generara desde el campo Direccion.', 'sitio-cero' ); ?></small>
		</p>

		<hr>
		<h3><?php esc_html_e( 'Documentos y archivos', 'sitio-cero' ); ?></h3>

		<p>
			<label for="sitio_cero_direccion_recursos_titulo"><strong><?php esc_html_e( 'Titulo principal de la seccion (opcional)', 'sitio-cero' ); ?></strong></label>
			<input id="sitio_cero_direccion_recursos_titulo" name="sitio_cero_direccion_recursos_titulo" type="text" class="widefat" value="<?php echo esc_attr( $recursos_titulo ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: Documentos y archivos', 'sitio-cero' ); ?>">
		</p>
		<p class="description"><?php esc_html_e( 'Puedes crear bloques ilimitados. Cada bloque permite definir tipo (documentos o archivos), titulo, texto/HTML embebido e items con enlace e icono.', 'sitio-cero' ); ?></p>

		<div class="sitio-cero-dm-resource-blocks" data-dm-resource-blocks>
			<div class="sitio-cero-dm-resource-blocks__list" data-dm-resource-blocks-list>
				<?php foreach ( $resource_blocks as $block_index => $resource_block ) : ?>
					<?php
					$block_type = isset( $resource_block['type'] ) ? sanitize_key( (string) $resource_block['type'] ) : 'documentos';
					if ( ! in_array( $block_type, array( 'documentos', 'archivos' ), true ) ) {
						$block_type = 'documentos';
					}
					$block_title       = isset( $resource_block['title'] ) ? sanitize_text_field( (string) $resource_block['title'] ) : '';
					$block_html        = isset( $resource_block['html'] ) ? (string) $resource_block['html'] : '';
					$block_links       = isset( $resource_block['links'] ) ? (string) $resource_block['links'] : '';
					$block_links_items = sitio_cero_parse_aviso_links_textarea( $block_links );
					$block_key         = 'existing-' . $block_index;
					$block_html_id     = 'sitio_cero_direccion_resource_block_html_' . $block_key;
					$block_links_id    = 'sitio_cero_direccion_resource_block_links_' . $block_key;
					?>
					<div class="sitio-cero-dm-resource-block" data-dm-resource-block-row>
						<div class="sitio-cero-dm-resource-block__head">
							<strong><?php echo esc_html( sprintf( /* translators: %d: block number. */ __( 'Bloque %d', 'sitio-cero' ), $block_index + 1 ) ); ?></strong>
							<button type="button" class="button-link-delete" data-dm-resource-block-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
						</div>
						<div class="sitio-cero-dm-grid">
							<p>
								<label><strong><?php esc_html_e( 'Titulo del bloque', 'sitio-cero' ); ?></strong></label>
								<input type="text" class="widefat" name="sitio_cero_direccion_resource_block_title[]" value="<?php echo esc_attr( $block_title ); ?>" placeholder="<?php esc_attr_e( 'Ejemplo: Documentos tributarios', 'sitio-cero' ); ?>">
							</p>
							<p>
								<label><strong><?php esc_html_e( 'Tipo de bloque', 'sitio-cero' ); ?></strong></label>
								<select class="widefat" name="sitio_cero_direccion_resource_block_type[]">
									<?php foreach ( $resource_type_options as $type_key => $type_label ) : ?>
										<option value="<?php echo esc_attr( $type_key ); ?>"<?php selected( $block_type, $type_key ); ?>><?php echo esc_html( $type_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
						</div>

						<p>
							<label><strong><?php esc_html_e( 'Texto / HTML / embebido del bloque (opcional)', 'sitio-cero' ); ?></strong></label>
							<textarea id="<?php echo esc_attr( $block_html_id ); ?>" class="widefat" rows="5" name="sitio_cero_direccion_resource_block_html[]" placeholder="<?php esc_attr_e( 'Ejemplo: <p>Informacion del bloque...</p><iframe ...></iframe>', 'sitio-cero' ); ?>"><?php echo esc_textarea( $block_html ); ?></textarea>
						</p>
						<p><strong><?php esc_html_e( 'Items del bloque (titulo + enlace + icono)', 'sitio-cero' ); ?></strong></p>
						<div class="sitio-cero-aviso-files" data-target="#<?php echo esc_attr( $block_links_id ); ?>">
							<div class="sitio-cero-aviso-files__actions">
								<button type="button" class="button button-secondary sitio-cero-aviso-files__library">
									<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
								</button>
								<button type="button" class="button button-secondary sitio-cero-aviso-files__add">
									<?php esc_html_e( 'Agregar item manual', 'sitio-cero' ); ?>
								</button>
							</div>
							<div class="sitio-cero-aviso-files__list" data-file-list>
								<?php foreach ( $block_links_items as $item ) : ?>
									<?php
									$item_label = isset( $item['label'] ) ? (string) $item['label'] : '';
									$item_url   = isset( $item['url'] ) ? (string) $item['url'] : '';
									$item_icon  = isset( $item['icon'] ) ? (string) $item['icon'] : '';
									?>
									<div class="sitio-cero-aviso-files__row" data-file-row>
										<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="<?php echo esc_attr( $item_label ); ?>">
										<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="<?php echo esc_attr( $item_url ); ?>">
										<select class="sitio-cero-aviso-files__select" data-key="icon">
											<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
												<option value="<?php echo esc_attr( $icon_key ); ?>"<?php selected( $item_icon, $icon_key ); ?>><?php echo esc_html( $icon_label ); ?></option>
											<?php endforeach; ?>
										</select>
										<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
									</div>
								<?php endforeach; ?>
							</div>
							<template class="sitio-cero-aviso-files__template">
								<div class="sitio-cero-aviso-files__row" data-file-row>
									<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="">
									<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="">
									<select class="sitio-cero-aviso-files__select" data-key="icon">
										<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
											<option value="<?php echo esc_attr( $icon_key ); ?>"><?php echo esc_html( $icon_label ); ?></option>
										<?php endforeach; ?>
									</select>
									<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
								</div>
							</template>
						</div>
						<textarea id="<?php echo esc_attr( $block_links_id ); ?>" name="sitio_cero_direccion_resource_block_links[]" class="widefat" rows="4" hidden><?php echo esc_textarea( $block_links ); ?></textarea>
					</div>
				<?php endforeach; ?>
			</div>

			<button type="button" class="button button-primary" data-dm-resource-block-add><?php esc_html_e( 'Agregar bloque', 'sitio-cero' ); ?></button>

			<template data-dm-resource-block-template>
				<div class="sitio-cero-dm-resource-block" data-dm-resource-block-row>
					<div class="sitio-cero-dm-resource-block__head">
						<strong><?php esc_html_e( 'Bloque', 'sitio-cero' ); ?></strong>
						<button type="button" class="button-link-delete" data-dm-resource-block-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
					<div class="sitio-cero-dm-grid">
						<p>
							<label><strong><?php esc_html_e( 'Titulo del bloque', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_direccion_resource_block_title[]" value="" placeholder="<?php esc_attr_e( 'Ejemplo: Documentos tributarios', 'sitio-cero' ); ?>">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Tipo de bloque', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_direccion_resource_block_type[]">
								<?php foreach ( $resource_type_options as $type_key => $type_label ) : ?>
									<option value="<?php echo esc_attr( $type_key ); ?>"<?php selected( 'documentos', $type_key ); ?>><?php echo esc_html( $type_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>

					<p>
						<label><strong><?php esc_html_e( 'Texto / HTML / embebido del bloque (opcional)', 'sitio-cero' ); ?></strong></label>
						<textarea id="sitio_cero_direccion_resource_block_html___KEY__" class="widefat" rows="5" name="sitio_cero_direccion_resource_block_html[]" placeholder="<?php esc_attr_e( 'Ejemplo: <p>Informacion del bloque...</p><iframe ...></iframe>', 'sitio-cero' ); ?>"></textarea>
					</p>
					<p><strong><?php esc_html_e( 'Items del bloque (titulo + enlace + icono)', 'sitio-cero' ); ?></strong></p>
					<div class="sitio-cero-aviso-files" data-target="#sitio_cero_direccion_resource_block_links___KEY__">
						<div class="sitio-cero-aviso-files__actions">
							<button type="button" class="button button-secondary sitio-cero-aviso-files__library">
								<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
							</button>
							<button type="button" class="button button-secondary sitio-cero-aviso-files__add">
								<?php esc_html_e( 'Agregar item manual', 'sitio-cero' ); ?>
							</button>
						</div>
						<div class="sitio-cero-aviso-files__list" data-file-list></div>
						<template class="sitio-cero-aviso-files__template">
							<div class="sitio-cero-aviso-files__row" data-file-row>
								<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="">
								<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="">
								<select class="sitio-cero-aviso-files__select" data-key="icon">
									<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
										<option value="<?php echo esc_attr( $icon_key ); ?>"><?php echo esc_html( $icon_label ); ?></option>
									<?php endforeach; ?>
								</select>
								<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
							</div>
						</template>
					</div>
					<textarea id="sitio_cero_direccion_resource_block_links___KEY__" name="sitio_cero_direccion_resource_block_links[]" class="widefat" rows="4" hidden></textarea>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Bloque libre adicional', 'sitio-cero' ); ?></h3>
		<p>
			<label for="sitio_cero_direccion_custom_html"><strong><?php esc_html_e( 'HTML libre (video, embebidos, estructura)', 'sitio-cero' ); ?></strong></label>
			<textarea id="sitio_cero_direccion_custom_html" name="sitio_cero_direccion_custom_html" class="widefat" rows="7" placeholder="<?php esc_attr_e( 'Ejemplo: <h3>Atencion ciudadana</h3><p>Texto...</p><iframe ...></iframe>', 'sitio-cero' ); ?>"><?php echo esc_textarea( $custom_html ); ?></textarea>
		</p>
		<p>
			<label for="sitio_cero_direccion_custom_css"><strong><?php esc_html_e( 'Estilos del contenido (opcional; administración)', 'sitio-cero' ); ?></strong></label>
			<textarea id="sitio_cero_direccion_custom_css"<?php echo current_user_can( 'manage_options' ) ? '' : ' readonly'; ?> name="sitio_cero_direccion_custom_css" class="widefat" rows="6" placeholder="<?php esc_attr_e( 'Usa {{selector}} para limitar las reglas a este contenido. Solo los administradores pueden modificarlas.', 'sitio-cero' ); ?>"><?php echo esc_textarea( $custom_css ); ?></textarea>
		</p>

		<hr>
		<h3><?php esc_html_e( 'Secciones adicionales', 'sitio-cero' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Crea secciones que se agregan al final de la página. Cada sección puede incluir botones, acordeones y pestañas.', 'sitio-cero' ); ?></p>

		<div class="sitio-cero-dm-sections" data-dm-sections>
			<div class="sitio-cero-dm-sections__list" data-dm-sections-list>
				<?php foreach ( $sections as $section_index => $section ) : ?>
					<?php
					$section_title         = isset( $section['title'] ) ? (string) $section['title'] : '';
					$section_anchor        = isset( $section['anchor'] ) ? (string) $section['anchor'] : '';
					$section_kicker        = isset( $section['kicker'] ) ? (string) $section['kicker'] : '';
					$section_content       = isset( $section['content'] ) ? (string) $section['content'] : '';
					$section_style         = isset( $section['style'] ) ? (string) $section['style'] : '';
					$section_buttons_style = isset( $section['buttons_style'] ) && '' !== $section['buttons_style']
						? (string) $section['buttons_style']
						: 'pill';
					$section_buttons       = isset( $section['buttons'] ) && is_array( $section['buttons'] ) ? $section['buttons'] : array();
					$section_accordions    = isset( $section['accordions'] ) && is_array( $section['accordions'] ) ? $section['accordions'] : array();
					$section_subtabs       = isset( $section['subtabs'] ) && is_array( $section['subtabs'] ) ? $section['subtabs'] : array();
					?>
					<div class="sitio-cero-dm-section" data-dm-section-row data-section-index="<?php echo esc_attr( (string) $section_index ); ?>">
						<div class="sitio-cero-dm-section__head">
							<strong data-section-label><?php echo esc_html( sprintf( /* translators: %d: section number. */ __( 'Sección %d', 'sitio-cero' ), $section_index + 1 ) ); ?></strong>
							<button type="button" class="button-link-delete" data-dm-section-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
						</div>

						<div class="sitio-cero-dm-grid">
							<p>
								<label><strong><?php esc_html_e( 'Título de la sección', 'sitio-cero' ); ?></strong></label>
								<input type="text" class="widefat" name="sitio_cero_direccion_section_title[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_title[__SECTION__]" value="<?php echo esc_attr( $section_title ); ?>">
							</p>
							<p>
								<label><strong><?php esc_html_e( 'Anchor (opcional)', 'sitio-cero' ); ?></strong></label>
								<input type="text" class="widefat" name="sitio_cero_direccion_section_anchor[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_anchor[__SECTION__]" value="<?php echo esc_attr( $section_anchor ); ?>" placeholder="mi-seccion">
							</p>
							<p>
								<label><strong><?php esc_html_e( 'Kicker (opcional)', 'sitio-cero' ); ?></strong></label>
								<input type="text" class="widefat" name="sitio_cero_direccion_section_kicker[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_kicker[__SECTION__]" value="<?php echo esc_attr( $section_kicker ); ?>">
							</p>
							<p>
								<label><strong><?php esc_html_e( 'Estilo de fondo', 'sitio-cero' ); ?></strong></label>
								<select class="widefat" name="sitio_cero_direccion_section_style[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_style[__SECTION__]">
									<?php foreach ( $section_style_options as $style_key => $style_label ) : ?>
										<option value="<?php echo esc_attr( $style_key ); ?>"<?php selected( $section_style, $style_key ); ?>><?php echo esc_html( $style_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
						</div>

						<p>
							<label><strong><?php esc_html_e( 'Contenido principal (HTML)', 'sitio-cero' ); ?></strong></label>
							<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_content[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_content[__SECTION__]"><?php echo esc_textarea( $section_content ); ?></textarea>
						</p>

						<div class="sitio-cero-dm-section__group">
							<div class="sitio-cero-dm-section__group-head">
								<strong><?php esc_html_e( 'Botones', 'sitio-cero' ); ?></strong>
							</div>
							<p>
								<label><strong><?php esc_html_e( 'Estilo de botones', 'sitio-cero' ); ?></strong></label>
								<select class="widefat" name="sitio_cero_direccion_section_buttons_style[<?php echo esc_attr( (string) $section_index ); ?>]" data-name-template="sitio_cero_direccion_section_buttons_style[__SECTION__]">
									<?php foreach ( $section_button_style_options as $style_key => $style_label ) : ?>
										<option value="<?php echo esc_attr( $style_key ); ?>"<?php selected( $section_buttons_style, $style_key ); ?>><?php echo esc_html( $style_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</p>
							<div class="sitio-cero-dm-repeater" data-dm-repeater>
								<div class="sitio-cero-dm-repeater__list" data-dm-list>
									<?php foreach ( $section_buttons as $button ) : ?>
										<?php
										$button_label  = isset( $button['label'] ) ? (string) $button['label'] : '';
										$button_url    = isset( $button['url'] ) ? (string) $button['url'] : '';
										$button_target = isset( $button['target'] ) ? (string) $button['target'] : '';
										?>
										<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--actions" data-dm-row>
											<p>
												<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
												<input type="text" class="widefat" name="sitio_cero_direccion_section_button_label[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_button_label[__SECTION__][]" value="<?php echo esc_attr( $button_label ); ?>">
											</p>
											<p>
												<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
												<input type="url" class="widefat" name="sitio_cero_direccion_section_button_url[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_button_url[__SECTION__][]" value="<?php echo esc_url( $button_url ); ?>">
											</p>
											<p>
												<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
												<select class="widefat" name="sitio_cero_direccion_section_button_target[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_button_target[__SECTION__][]">
													<option value=""<?php selected( '', $button_target ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
													<option value="_blank"<?php selected( '_blank', $button_target ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
												</select>
											</p>
											<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
										</div>
									<?php endforeach; ?>
								</div>
								<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar botón', 'sitio-cero' ); ?></button>
								<template data-dm-template>
									<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--actions" data-dm-row>
										<p>
											<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_direccion_section_button_label[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_label[__SECTION__][]" value="">
										</p>
										<p>
											<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
											<input type="url" class="widefat" name="sitio_cero_direccion_section_button_url[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_url[__SECTION__][]" value="">
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
											<select class="widefat" name="sitio_cero_direccion_section_button_target[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_target[__SECTION__][]">
												<option value=""><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
												<option value="_blank"><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
											</select>
										</p>
										<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
									</div>
								</template>
							</div>
						</div>

						<div class="sitio-cero-dm-section__group">
							<div class="sitio-cero-dm-section__group-head">
								<strong><?php esc_html_e( 'Acordeones', 'sitio-cero' ); ?></strong>
							</div>
							<div class="sitio-cero-dm-repeater" data-dm-repeater>
								<div class="sitio-cero-dm-repeater__list" data-dm-list>
									<?php foreach ( $section_accordions as $accordion ) : ?>
										<?php
										$accordion_title   = isset( $accordion['title'] ) ? (string) $accordion['title'] : '';
										$accordion_content = isset( $accordion['content'] ) ? (string) $accordion['content'] : '';
										?>
										<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
											<p>
												<label><strong><?php esc_html_e( 'Título del acordeón', 'sitio-cero' ); ?></strong></label>
												<input type="text" class="widefat" name="sitio_cero_direccion_section_accordion_title[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_accordion_title[__SECTION__][]" value="<?php echo esc_attr( $accordion_title ); ?>">
											</p>
											<p>
												<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
												<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_accordion_content[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_accordion_content[__SECTION__][]"><?php echo esc_textarea( $accordion_content ); ?></textarea>
											</p>
											<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
										</div>
									<?php endforeach; ?>
								</div>
								<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar acordeón', 'sitio-cero' ); ?></button>
								<template data-dm-template>
									<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
										<p>
											<label><strong><?php esc_html_e( 'Título del acordeón', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_direccion_section_accordion_title[__SECTION__][]" data-name-template="sitio_cero_direccion_section_accordion_title[__SECTION__][]" value="">
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
											<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_accordion_content[__SECTION__][]" data-name-template="sitio_cero_direccion_section_accordion_content[__SECTION__][]"></textarea>
										</p>
										<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
									</div>
								</template>
							</div>
						</div>

						<div class="sitio-cero-dm-section__group">
							<div class="sitio-cero-dm-section__group-head">
								<strong><?php esc_html_e( 'Pestañas', 'sitio-cero' ); ?></strong>
							</div>
							<div class="sitio-cero-dm-repeater" data-dm-repeater>
								<div class="sitio-cero-dm-repeater__list" data-dm-list>
									<?php foreach ( $section_subtabs as $subtab ) : ?>
										<?php
										$subtab_title   = isset( $subtab['title'] ) ? (string) $subtab['title'] : '';
										$subtab_content = isset( $subtab['content'] ) ? (string) $subtab['content'] : '';
										?>
										<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
											<p>
												<label><strong><?php esc_html_e( 'Título de la pestaña', 'sitio-cero' ); ?></strong></label>
												<input type="text" class="widefat" name="sitio_cero_direccion_section_subtab_title[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_subtab_title[__SECTION__][]" value="<?php echo esc_attr( $subtab_title ); ?>">
											</p>
											<p>
												<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
												<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_subtab_content[<?php echo esc_attr( (string) $section_index ); ?>][]" data-name-template="sitio_cero_direccion_section_subtab_content[__SECTION__][]"><?php echo esc_textarea( $subtab_content ); ?></textarea>
											</p>
											<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
										</div>
									<?php endforeach; ?>
								</div>
								<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar pestaña', 'sitio-cero' ); ?></button>
								<template data-dm-template>
									<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
										<p>
											<label><strong><?php esc_html_e( 'Título de la pestaña', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_direccion_section_subtab_title[__SECTION__][]" data-name-template="sitio_cero_direccion_section_subtab_title[__SECTION__][]" value="">
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
											<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_subtab_content[__SECTION__][]" data-name-template="sitio_cero_direccion_section_subtab_content[__SECTION__][]"></textarea>
										</p>
										<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
									</div>
								</template>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<button type="button" class="button button-primary" data-dm-section-add><?php esc_html_e( 'Agregar sección', 'sitio-cero' ); ?></button>

			<template data-dm-sections-template>
				<div class="sitio-cero-dm-section" data-dm-section-row data-section-index="__SECTION__">
					<div class="sitio-cero-dm-section__head">
						<strong data-section-label><?php esc_html_e( 'Sección', 'sitio-cero' ); ?></strong>
						<button type="button" class="button-link-delete" data-dm-section-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>

					<div class="sitio-cero-dm-grid">
						<p>
							<label><strong><?php esc_html_e( 'Título de la sección', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_direccion_section_title[__SECTION__]" data-name-template="sitio_cero_direccion_section_title[__SECTION__]" value="">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Anchor (opcional)', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_direccion_section_anchor[__SECTION__]" data-name-template="sitio_cero_direccion_section_anchor[__SECTION__]" value="" placeholder="mi-seccion">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Kicker (opcional)', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_direccion_section_kicker[__SECTION__]" data-name-template="sitio_cero_direccion_section_kicker[__SECTION__]" value="">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Estilo de fondo', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_direccion_section_style[__SECTION__]" data-name-template="sitio_cero_direccion_section_style[__SECTION__]">
								<?php foreach ( $section_style_options as $style_key => $style_label ) : ?>
									<option value="<?php echo esc_attr( $style_key ); ?>"><?php echo esc_html( $style_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
					</div>

					<p>
						<label><strong><?php esc_html_e( 'Contenido principal (HTML)', 'sitio-cero' ); ?></strong></label>
						<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_content[__SECTION__]" data-name-template="sitio_cero_direccion_section_content[__SECTION__]"></textarea>
					</p>

					<div class="sitio-cero-dm-section__group">
						<div class="sitio-cero-dm-section__group-head">
							<strong><?php esc_html_e( 'Botones', 'sitio-cero' ); ?></strong>
						</div>
						<p>
							<label><strong><?php esc_html_e( 'Estilo de botones', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_direccion_section_buttons_style[__SECTION__]" data-name-template="sitio_cero_direccion_section_buttons_style[__SECTION__]">
								<?php foreach ( $section_button_style_options as $style_key => $style_label ) : ?>
									<option value="<?php echo esc_attr( $style_key ); ?>"<?php selected( 'pill', $style_key ); ?>><?php echo esc_html( $style_label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
						<div class="sitio-cero-dm-repeater" data-dm-repeater>
							<div class="sitio-cero-dm-repeater__list" data-dm-list></div>
							<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar botón', 'sitio-cero' ); ?></button>
							<template data-dm-template>
								<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--actions" data-dm-row>
									<p>
										<label><strong><?php esc_html_e( 'Texto', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_direccion_section_button_label[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_label[__SECTION__][]" value="">
									</p>
									<p>
										<label><strong><?php esc_html_e( 'URL', 'sitio-cero' ); ?></strong></label>
										<input type="url" class="widefat" name="sitio_cero_direccion_section_button_url[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_url[__SECTION__][]" value="">
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
										<select class="widefat" name="sitio_cero_direccion_section_button_target[__SECTION__][]" data-name-template="sitio_cero_direccion_section_button_target[__SECTION__][]">
											<option value=""><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
											<option value="_blank"><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
										</select>
									</p>
									<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
								</div>
							</template>
						</div>
					</div>

					<div class="sitio-cero-dm-section__group">
						<div class="sitio-cero-dm-section__group-head">
							<strong><?php esc_html_e( 'Acordeones', 'sitio-cero' ); ?></strong>
						</div>
						<div class="sitio-cero-dm-repeater" data-dm-repeater>
							<div class="sitio-cero-dm-repeater__list" data-dm-list></div>
							<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar acordeón', 'sitio-cero' ); ?></button>
							<template data-dm-template>
								<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
									<p>
										<label><strong><?php esc_html_e( 'Título del acordeón', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_direccion_section_accordion_title[__SECTION__][]" data-name-template="sitio_cero_direccion_section_accordion_title[__SECTION__][]" value="">
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
										<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_accordion_content[__SECTION__][]" data-name-template="sitio_cero_direccion_section_accordion_content[__SECTION__][]"></textarea>
									</p>
									<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
								</div>
							</template>
						</div>
					</div>

					<div class="sitio-cero-dm-section__group">
						<div class="sitio-cero-dm-section__group-head">
							<strong><?php esc_html_e( 'Pestañas', 'sitio-cero' ); ?></strong>
						</div>
						<div class="sitio-cero-dm-repeater" data-dm-repeater>
							<div class="sitio-cero-dm-repeater__list" data-dm-list></div>
							<button type="button" class="button button-secondary" data-dm-add><?php esc_html_e( 'Agregar pestaña', 'sitio-cero' ); ?></button>
							<template data-dm-template>
								<div class="sitio-cero-dm-repeater__row sitio-cero-dm-repeater__row--stack" data-dm-row>
									<p>
										<label><strong><?php esc_html_e( 'Título de la pestaña', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_direccion_section_subtab_title[__SECTION__][]" data-name-template="sitio_cero_direccion_section_subtab_title[__SECTION__][]" value="">
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
										<textarea class="widefat" rows="6" name="sitio_cero_direccion_section_subtab_content[__SECTION__][]" data-name-template="sitio_cero_direccion_section_subtab_content[__SECTION__][]"></textarea>
									</p>
									<button type="button" class="button-link-delete" data-dm-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
								</div>
							</template>
						</div>
					</div>
				</div>
			</template>
		</div>
	</div>
	<?php
}

function sitio_cero_add_noticia_metaboxes() {
	add_meta_box(
		'sitio_cero_noticia_gallery',
		__( 'Galeria de imágenes', 'sitio-cero' ),
		'sitio_cero_render_noticia_gallery_metabox',
		'noticia',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_noticia_metaboxes' );

function sitio_cero_render_noticia_gallery_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_noticia_gallery_meta', 'sitio_cero_noticia_gallery_nonce' );

	$gallery_ids = sitio_cero_get_noticia_gallery_ids( $post->ID );
	$empty_text  = __( 'No hay imágenes seleccionadas. Haz clic en "Seleccionar imágenes".', 'sitio-cero' );
	?>
	<div class="sitio-cero-noticia-gallery" data-empty-text="<?php echo esc_attr( $empty_text ); ?>">
		<input
			type="hidden"
			id="sitio_cero_noticia_gallery_ids"
			name="sitio_cero_noticia_gallery_ids"
			value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>"
		>

		<div class="sitio-cero-noticia-gallery__actions">
			<button type="button" class="button button-primary sitio-cero-noticia-gallery__choose">
				<?php esc_html_e( 'Seleccionar imágenes', 'sitio-cero' ); ?>
			</button>
			<button type="button" class="button button-secondary sitio-cero-noticia-gallery__clear">
				<?php esc_html_e( 'Limpiar galeria', 'sitio-cero' ); ?>
			</button>
		</div>

		<p class="description">
			<?php esc_html_e( 'Puedes seleccionar multiples imágenes y arrastrarlas para cambiar el orden.', 'sitio-cero' ); ?>
		</p>

		<ul class="sitio-cero-noticia-gallery__list">
			<?php foreach ( $gallery_ids as $attachment_id ) : ?>
				<?php
				$thumb_html = wp_get_attachment_image(
					$attachment_id,
					'thumbnail',
					false,
					array(
						'class'   => 'sitio-cero-noticia-gallery__thumb-image',
						'loading' => 'lazy',
					)
				);
				if ( '' === $thumb_html ) {
					continue;
				}
				?>
				<li class="sitio-cero-noticia-gallery__item" data-id="<?php echo esc_attr( (string) $attachment_id ); ?>">
					<div class="sitio-cero-noticia-gallery__thumb"><?php echo $thumb_html; ?></div>
					<button type="button" class="button-link-delete sitio-cero-noticia-gallery__remove">
						<?php esc_html_e( 'Quitar', 'sitio-cero' ); ?>
					</button>
				</li>
			<?php endforeach; ?>
		</ul>

		<p class="sitio-cero-noticia-gallery__empty<?php echo empty( $gallery_ids ) ? '' : ' is-hidden'; ?>">
			<?php echo esc_html( $empty_text ); ?>
		</p>
	</div>
	<?php
}

function sitio_cero_add_aviso_metaboxes() {
	add_meta_box(
		'sitio_cero_aviso_options',
		__( 'Opciones del aviso', 'sitio-cero' ),
		'sitio_cero_render_aviso_metabox',
		'aviso',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_aviso_metaboxes' );

function sitio_cero_render_aviso_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_aviso_meta', 'sitio_cero_aviso_meta_nonce' );

	$image_url = get_post_meta( $post->ID, 'sitio_cero_aviso_image_url', true );
	if ( ! is_string( $image_url ) ) {
		$image_url = '';
	}

	$parrafos = get_post_meta( $post->ID, 'sitio_cero_aviso_parrafos', true );
	if ( ! is_string( $parrafos ) ) {
		$parrafos = '';
	}

	$documentos = get_post_meta( $post->ID, 'sitio_cero_aviso_documentos', true );
	if ( ! is_string( $documentos ) ) {
		$documentos = '';
	}

	$archivos = get_post_meta( $post->ID, 'sitio_cero_aviso_archivos', true );
	if ( ! is_string( $archivos ) ) {
		$archivos = '';
	}

	$documentos_items = sitio_cero_parse_aviso_links_textarea( $documentos );
	$archivos_items   = sitio_cero_parse_aviso_links_textarea( $archivos );
	$icon_options     = sitio_cero_get_aviso_file_icon_options();
	?>
	<p>
		<label for="sitio_cero_aviso_image_url"><strong><?php esc_html_e( 'URL de imagen externa (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_aviso_image_url"
			name="sitio_cero_aviso_image_url"
			type="url"
			class="widefat"
			value="<?php echo esc_attr( $image_url ); ?>"
			placeholder="https://..."
		>
	</p>
	<p class="description">
		<?php esc_html_e( 'Si no hay imagen destacada, se usara esta URL para mostrar el aviso en la portada.', 'sitio-cero' ); ?>
	</p>

	<hr>

	<p>
		<label for="sitio_cero_aviso_parrafos"><strong><?php esc_html_e( 'Parrafos de texto (opcional)', 'sitio-cero' ); ?></strong></label><br>
		<textarea
			id="sitio_cero_aviso_parrafos"
			name="sitio_cero_aviso_parrafos"
			class="widefat"
			rows="6"
			placeholder="<?php esc_attr_e( 'Escribe texto libre para la columna izquierda.', 'sitio-cero' ); ?>"
		><?php echo esc_textarea( $parrafos ); ?></textarea>
	</p>

	<p>
		<label><strong><?php esc_html_e( 'Documentos (opcional)', 'sitio-cero' ); ?></strong></label>
		<div class="sitio-cero-aviso-files" data-target="#sitio_cero_aviso_documentos">
			<div class="sitio-cero-aviso-files__actions">
				<button type="button" class="button button-secondary sitio-cero-aviso-files__library">
					<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
				</button>
				<button type="button" class="button button-secondary sitio-cero-aviso-files__add">
					<?php esc_html_e( 'Agregar item manual', 'sitio-cero' ); ?>
				</button>
			</div>
			<div class="sitio-cero-aviso-files__list" data-file-list>
				<?php foreach ( $documentos_items as $item ) : ?>
					<?php
					$item_label = isset( $item['label'] ) ? (string) $item['label'] : '';
					$item_url   = isset( $item['url'] ) ? (string) $item['url'] : '';
					$item_icon  = isset( $item['icon'] ) ? (string) $item['icon'] : '';
					?>
					<div class="sitio-cero-aviso-files__row" data-file-row>
						<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="<?php echo esc_attr( $item_label ); ?>">
						<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="<?php echo esc_attr( $item_url ); ?>">
						<select class="sitio-cero-aviso-files__select" data-key="icon">
							<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
								<option value="<?php echo esc_attr( $icon_key ); ?>"<?php selected( $item_icon, $icon_key ); ?>><?php echo esc_html( $icon_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<template class="sitio-cero-aviso-files__template">
				<div class="sitio-cero-aviso-files__row" data-file-row>
					<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="">
					<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="">
					<select class="sitio-cero-aviso-files__select" data-key="icon">
						<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
							<option value="<?php echo esc_attr( $icon_key ); ?>"><?php echo esc_html( $icon_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>
		<textarea id="sitio_cero_aviso_documentos" name="sitio_cero_aviso_documentos" class="widefat" rows="4" hidden><?php echo esc_textarea( $documentos ); ?></textarea>
	</p>

	<p>
		<label><strong><?php esc_html_e( 'Archivos (opcional)', 'sitio-cero' ); ?></strong></label>
		<div class="sitio-cero-aviso-files" data-target="#sitio_cero_aviso_archivos">
			<div class="sitio-cero-aviso-files__actions">
				<button type="button" class="button button-secondary sitio-cero-aviso-files__library">
					<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
				</button>
				<button type="button" class="button button-secondary sitio-cero-aviso-files__add">
					<?php esc_html_e( 'Agregar item manual', 'sitio-cero' ); ?>
				</button>
			</div>
			<div class="sitio-cero-aviso-files__list" data-file-list>
				<?php foreach ( $archivos_items as $item ) : ?>
					<?php
					$item_label = isset( $item['label'] ) ? (string) $item['label'] : '';
					$item_url   = isset( $item['url'] ) ? (string) $item['url'] : '';
					$item_icon  = isset( $item['icon'] ) ? (string) $item['icon'] : '';
					?>
					<div class="sitio-cero-aviso-files__row" data-file-row>
						<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="<?php echo esc_attr( $item_label ); ?>">
						<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="<?php echo esc_attr( $item_url ); ?>">
						<select class="sitio-cero-aviso-files__select" data-key="icon">
							<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
								<option value="<?php echo esc_attr( $icon_key ); ?>"<?php selected( $item_icon, $icon_key ); ?>><?php echo esc_html( $icon_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<template class="sitio-cero-aviso-files__template">
				<div class="sitio-cero-aviso-files__row" data-file-row>
					<input type="text" class="widefat sitio-cero-aviso-files__input" data-key="label" placeholder="<?php esc_attr_e( 'Nombre', 'sitio-cero' ); ?>" value="">
					<input type="url" class="widefat sitio-cero-aviso-files__input" data-key="url" placeholder="https://..." value="">
					<select class="sitio-cero-aviso-files__select" data-key="icon">
						<?php foreach ( $icon_options as $icon_key => $icon_label ) : ?>
							<option value="<?php echo esc_attr( $icon_key ); ?>"><?php echo esc_html( $icon_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<button type="button" class="button-link-delete sitio-cero-aviso-files__remove"><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>
			</template>
		</div>
		<textarea id="sitio_cero_aviso_archivos" name="sitio_cero_aviso_archivos" class="widefat" rows="4" hidden><?php echo esc_textarea( $archivos ); ?></textarea>
	</p>
	<?php
}

function sitio_cero_add_aviso_grilla_metaboxes() {
	add_meta_box(
		'sitio_cero_aviso_grilla_options',
		__( 'Imagen de la grilla', 'sitio-cero' ),
		'sitio_cero_render_aviso_grilla_metabox',
		'aviso_grilla',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_aviso_grilla_metaboxes' );

function sitio_cero_render_aviso_grilla_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_aviso_grilla_meta', 'sitio_cero_aviso_grilla_meta_nonce' );

	$image_url = get_post_meta( $post->ID, 'sitio_cero_aviso_grilla_image_url', true );
	if ( ! is_string( $image_url ) ) {
		$image_url = '';
	}

	$hover_image_url = get_post_meta( $post->ID, 'sitio_cero_aviso_grilla_hover_image_url', true );
	if ( ! is_string( $hover_image_url ) ) {
		$hover_image_url = '';
	}

	$target_url = get_post_meta( $post->ID, 'sitio_cero_aviso_grilla_target_url', true );
	if ( ! is_string( $target_url ) ) {
		$target_url = '';
	}
	?>
	<p>
		<label for="sitio_cero_aviso_grilla_image_url"><strong><?php esc_html_e( 'URL de imagen externa (opcional)', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_aviso_grilla_image_url" name="sitio_cero_aviso_grilla_image_url" type="url" class="widefat" value="<?php echo esc_attr( $image_url ); ?>" placeholder="https://...">
		<button type="button" class="button button-secondary sitio-cero-media-picker" data-target="#sitio_cero_aviso_grilla_image_url">
			<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
		</button>
	</p>
	<p>
		<label for="sitio_cero_aviso_grilla_hover_image_url"><strong><?php esc_html_e( 'URL imagen hover (opcional)', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_aviso_grilla_hover_image_url" name="sitio_cero_aviso_grilla_hover_image_url" type="url" class="widefat" value="<?php echo esc_attr( $hover_image_url ); ?>" placeholder="https://...">
		<button type="button" class="button button-secondary sitio-cero-media-picker" data-target="#sitio_cero_aviso_grilla_hover_image_url">
			<?php esc_html_e( 'Seleccionar desde biblioteca', 'sitio-cero' ); ?>
		</button>
	</p>
	<p>
		<label for="sitio_cero_aviso_grilla_target_url"><strong><?php esc_html_e( 'URL destino al hacer clic (opcional)', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_aviso_grilla_target_url" name="sitio_cero_aviso_grilla_target_url" type="url" class="widefat" value="<?php echo esc_attr( $target_url ); ?>" placeholder="https://...">
	</p>
	<p class="description">
		<?php esc_html_e( 'Puedes usar imagen destacada o URL externa como imagen principal, una imagen opcional para hover y un enlace de destino personalizado.', 'sitio-cero' ); ?>
	</p>
	<?php
}

function sitio_cero_render_menu_item_submenu_field( $item_id ) {
	$mode     = get_post_meta( $item_id, '_sitio_cero_menu_parent_action', true );
	$field_id = 'edit-menu-item-sitio-cero-parent-action-' . absint( $item_id );
	?>
	<p class="description description-wide">
		<label for="<?php echo esc_attr( $field_id ); ?>"><strong><?php esc_html_e( 'Acción del elemento padre', 'sitio-cero' ); ?></strong></label><br>
		<select class="widefat" id="<?php echo esc_attr( $field_id ); ?>" name="menu-item-sitio-cero-parent-action[<?php echo esc_attr( (string) $item_id ); ?>]" aria-describedby="<?php echo esc_attr( $field_id . '-help' ); ?>">
			<option value="auto" <?php selected( 'submenu' !== $mode ); ?>><?php esc_html_e( 'Enlace y botón para desplegar', 'sitio-cero' ); ?></option>
			<option value="submenu" <?php selected( 'submenu', $mode ); ?>><?php esc_html_e( 'Usar el nombre para desplegar', 'sitio-cero' ); ?></option>
		</select>
		<span class="description" id="<?php echo esc_attr( $field_id . '-help' ); ?>">
			<?php esc_html_e( 'En el Menú principal, mueve cada subelemento justo debajo de su padre y un nivel a la derecha. Esta opción se aplica a los elementos de primer nivel con subelementos. Si el padre tiene un enlace a #, su nombre abre el submenú.', 'sitio-cero' ); ?>
		</span>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'sitio_cero_render_menu_item_submenu_field', 9, 1 );

function sitio_cero_render_menu_item_icon_field( $item_id, $menu_item ) {
	$stored_icon_value = get_post_meta( $item_id, '_sitio_cero_menu_icon', true );
	if ( ! is_string( $stored_icon_value ) ) {
		$stored_icon_value = '';
	}

	$selected_google_icon = '';
	$custom_icon_value    = '';

	if ( 0 === strpos( $stored_icon_value, 'google:' ) ) {
		$selected_google_icon = sitio_cero_sanitize_google_menu_icon_name( substr( $stored_icon_value, 7 ) );
	} else {
		$custom_icon_value = $stored_icon_value;
	}

	$icon_options = sitio_cero_get_google_menu_icon_options();
	?>
	<p class="description description-wide sitio-cero-menu-icon-field">
		<span class="sitio-cero-icon-picker__title"><?php esc_html_e( 'Icono Google (Material Symbols)', 'sitio-cero' ); ?></span>
		<span class="description"><?php esc_html_e( 'Selecciona el icono visualmente.', 'sitio-cero' ); ?></span>
	</p>
	<div class="sitio-cero-icon-picker" role="radiogroup" aria-label="<?php esc_attr_e( 'Seleccion de icono Google', 'sitio-cero' ); ?>">
		<label class="sitio-cero-icon-picker__item">
			<input
				type="radio"
				class="sitio-cero-icon-picker__input"
				name="menu-item-sitio-cero-icon-google[<?php echo esc_attr( (string) $item_id ); ?>]"
				value=""
				<?php checked( '', $selected_google_icon ); ?>
			>
			<span class="sitio-cero-icon-picker__content">
				<span class="sitio-cero-icon-picker__preview sitio-cero-icon-picker__preview--none" aria-hidden="true">x</span>
				<span class="sitio-cero-icon-picker__label"><?php esc_html_e( 'Sin icono', 'sitio-cero' ); ?></span>
			</span>
		</label>
		<?php foreach ( $icon_options as $icon_name => $icon_label ) : ?>
			<label class="sitio-cero-icon-picker__item">
				<input
					type="radio"
					class="sitio-cero-icon-picker__input"
					name="menu-item-sitio-cero-icon-google[<?php echo esc_attr( (string) $item_id ); ?>]"
					value="<?php echo esc_attr( $icon_name ); ?>"
					<?php checked( $selected_google_icon, $icon_name ); ?>
				>
				<span class="sitio-cero-icon-picker__content">
					<span class="sitio-cero-icon-picker__preview material-symbols-rounded" aria-hidden="true"><?php echo esc_html( $icon_name ); ?></span>
					<span class="sitio-cero-icon-picker__label"><?php echo esc_html( $icon_label ); ?></span>
				</span>
			</label>
		<?php endforeach; ?>
	</div>
	<p class="description description-wide sitio-cero-menu-icon-field">
		<em><?php esc_html_e( 'Si eliges un icono Google y tambien escribes uno personalizado, se usara el icono personalizado.', 'sitio-cero' ); ?></em>
	</p>
	<p class="description description-wide sitio-cero-menu-icon-field">
		<label for="edit-menu-item-sitio-cero-icon-custom-<?php echo esc_attr( (string) $item_id ); ?>">
			<?php esc_html_e( 'Icono personalizado (opcional, clase CSS o URL)', 'sitio-cero' ); ?><br>
			<input
				type="text"
				id="edit-menu-item-sitio-cero-icon-custom-<?php echo esc_attr( (string) $item_id ); ?>"
				class="widefat code edit-menu-item-sitio-cero-icon-custom"
				name="menu-item-sitio-cero-icon-custom[<?php echo esc_attr( (string) $item_id ); ?>]"
				value="<?php echo esc_attr( $custom_icon_value ); ?>"
				placeholder="<?php echo esc_attr__( 'Ej: dashicons dashicons-admin-site o https://dominio.cl/icono.svg', 'sitio-cero' ); ?>"
			>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'sitio_cero_render_menu_item_icon_field', 10, 2 );

function sitio_cero_add_concurso_publico_metaboxes() {
	add_meta_box(
		'sitio_cero_concurso_publico',
		__( 'Datos del concurso', 'sitio-cero' ),
		'sitio_cero_render_concurso_publico_metabox',
		'concurso_publico',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_concurso_publico_metaboxes' );

function sitio_cero_render_concurso_publico_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_concurso_publico_meta', 'sitio_cero_concurso_publico_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_concurso_documentos_present' );

	$estado = sitio_cero_get_concurso_publico_estado( $post->ID );
	$docs   = sitio_cero_get_concurso_publico_documentos( $post->ID );
	?>
	<p>
		<label for="sitio_cero_concurso_estado"><strong><?php esc_html_e( 'Estado del concurso', 'sitio-cero' ); ?></strong></label><br>
		<select id="sitio_cero_concurso_estado" name="sitio_cero_concurso_estado">
			<option value="activo" <?php selected( $estado, 'activo' ); ?>><?php esc_html_e( 'Activo', 'sitio-cero' ); ?></option>
			<option value="inactivo" <?php selected( $estado, 'inactivo' ); ?>><?php esc_html_e( 'Inactivo', 'sitio-cero' ); ?></option>
		</select>
	</p>

	<div class="sitio-cero-docs" data-docs>
		<p><strong><?php esc_html_e( 'Documentos adjuntos', 'sitio-cero' ); ?></strong></p>
		<div class="sitio-cero-docs__list">
			<?php
			foreach ( $docs as $index => $doc ) :
				$doc_id    = isset( $doc['id'] ) ? absint( $doc['id'] ) : 0;
				$doc_label = isset( $doc['label'] ) ? (string) $doc['label'] : '';
				$file_name = $doc_id ? basename( (string) get_attached_file( $doc_id ) ) : '';
				?>
				<div class="sitio-cero-docs__item" data-doc-item>
					<input type="hidden" name="sitio_cero_concurso_documentos[<?php echo esc_attr( $index ); ?>][id]" value="<?php echo esc_attr( $doc_id ); ?>" data-doc-id>
					<input type="text" class="widefat" name="sitio_cero_concurso_documentos[<?php echo esc_attr( $index ); ?>][label]" value="<?php echo esc_attr( $doc_label ); ?>" placeholder="<?php esc_attr_e( 'Etiqueta del documento (opcional)', 'sitio-cero' ); ?>" data-doc-label>
					<div class="sitio-cero-docs__actions">
						<button type="button" class="button sitio-cero-docs__select" data-doc-select><?php esc_html_e( 'Seleccionar archivo', 'sitio-cero' ); ?></button>
						<button type="button" class="button-link-delete sitio-cero-docs__remove" data-doc-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
					<p class="description sitio-cero-docs__filename" data-doc-filename><?php echo esc_html( $file_name ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<p>
			<button type="button" class="button" data-doc-add><?php esc_html_e( 'Agregar documento', 'sitio-cero' ); ?></button>
		</p>
	</div>
	<?php
}

function sitio_cero_add_lamina_metaboxes() {
	add_meta_box(
		'sitio_cero_lamina_options',
		__( 'Opciones de la lamina', 'sitio-cero' ),
		'sitio_cero_render_lamina_metabox',
		'lamina_hero',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_lamina_metaboxes' );

function sitio_cero_render_lamina_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_lamina_meta', 'sitio_cero_lamina_meta_nonce' );

	$cta_text = get_post_meta( $post->ID, 'sitio_cero_hero_cta_text', true );
	$cta_url  = get_post_meta( $post->ID, 'sitio_cero_hero_cta_url', true );

	if ( ! is_string( $cta_text ) ) {
		$cta_text = '';
	}

	if ( ! is_string( $cta_url ) ) {
		$cta_url = '';
	}
	?>
	<p>
		<label for="sitio_cero_hero_cta_text"><strong><?php esc_html_e( 'Texto del boton principal', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_hero_cta_text"
			name="sitio_cero_hero_cta_text"
			type="text"
			class="widefat"
			value="<?php echo esc_attr( $cta_text ); ?>"
			placeholder="<?php esc_attr_e( 'Ej: Ver detalle', 'sitio-cero' ); ?>"
		>
	</p>

	<p>
		<label for="sitio_cero_hero_cta_url"><strong><?php esc_html_e( 'URL del boton principal', 'sitio-cero' ); ?></strong></label><br>
		<input
			id="sitio_cero_hero_cta_url"
			name="sitio_cero_hero_cta_url"
			type="url"
			class="widefat"
			value="<?php echo esc_attr( $cta_url ); ?>"
			placeholder="https://..."
		>
	</p>
	<?php
}

function sitio_cero_add_seo_metaboxes() {
	$post_types = sitio_cero_get_seo_supported_post_types();
	foreach ( $post_types as $post_type ) {
		add_meta_box(
			'sitio_cero_seo_options',
			__( 'SEO basico', 'sitio-cero' ),
			'sitio_cero_render_seo_metabox',
			$post_type,
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'sitio_cero_add_seo_metaboxes' );

function sitio_cero_render_seo_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_seo_meta', 'sitio_cero_seo_meta_nonce' );

	$seo_title = get_post_meta( $post->ID, 'sitio_cero_seo_title', true );
	if ( ! is_string( $seo_title ) ) {
		$seo_title = '';
	}

	$seo_description = get_post_meta( $post->ID, 'sitio_cero_seo_description', true );
	if ( ! is_string( $seo_description ) ) {
		$seo_description = '';
	}

	$title_length       = sitio_cero_seo_strlen( $seo_title );
	$description_length = sitio_cero_seo_strlen( $seo_description );
	?>
	<div class="sitio-cero-seo-live" data-seo-live-root>
		<p class="sitio-cero-seo-live__field">
			<label for="sitio_cero_seo_title"><strong><?php esc_html_e( 'Titulo SEO (opcional)', 'sitio-cero' ); ?></strong></label>
			<input
				id="sitio_cero_seo_title"
				name="sitio_cero_seo_title"
				type="text"
				class="widefat"
				value="<?php echo esc_attr( $seo_title ); ?>"
				maxlength="120"
				placeholder="<?php esc_attr_e( 'Ejemplo: Tramites municipales en Concepcion', 'sitio-cero' ); ?>"
				data-seo-live-input="title"
			>
			<small><?php echo esc_html( sprintf( /* translators: %d: title character count. */ __( 'Largo actual: %d caracteres. Recomendado: 30-60.', 'sitio-cero' ), $title_length ) ); ?></small>
			<span class="sitio-cero-seo-live__status" data-seo-live-status="title">
				<span class="sitio-cero-seo-live__dot" aria-hidden="true"></span>
				<span class="sitio-cero-seo-live__text"><?php esc_html_e( 'Analizando titulo…', 'sitio-cero' ); ?></span>
			</span>
		</p>
		<p class="sitio-cero-seo-live__field">
			<label for="sitio_cero_seo_description"><strong><?php esc_html_e( 'Meta descripcion (opcional)', 'sitio-cero' ); ?></strong></label>
			<textarea
				id="sitio_cero_seo_description"
				name="sitio_cero_seo_description"
				class="widefat"
				rows="3"
				maxlength="300"
				placeholder="<?php esc_attr_e( 'Describe el contenido para buscadores en una frase clara.', 'sitio-cero' ); ?>"
				data-seo-live-input="description"
			><?php echo esc_textarea( $seo_description ); ?></textarea>
			<small><?php echo esc_html( sprintf( /* translators: %d: description character count. */ __( 'Largo actual: %d caracteres. Recomendado: 70-160.', 'sitio-cero' ), $description_length ) ); ?></small>
			<span class="sitio-cero-seo-live__status" data-seo-live-status="description">
				<span class="sitio-cero-seo-live__dot" aria-hidden="true"></span>
				<span class="sitio-cero-seo-live__text"><?php esc_html_e( 'Analizando descripcion…', 'sitio-cero' ); ?></span>
			</span>
		</p>
	</div>
	<?php
}

function sitio_cero_add_plan_regulador_metaboxes() {
	add_meta_box(
		'sitio_cero_plan_regulador_datos',
		__( 'Repositorio documental del Plan Regulador', 'sitio-cero' ),
		'sitio_cero_render_plan_regulador_metabox',
		'plan_regulador',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_plan_regulador_metaboxes' );

function sitio_cero_render_plan_regulador_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_plan_regulador_meta', 'sitio_cero_plan_regulador_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_plan_regulador_document_groups_present' );
	sitio_cero_form_marker( 'sitio_cero_plan_regulador_sections_present' );

	$subtitle    = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_subtitulo', true );
	$lead        = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_bajada', true );
	$cta_text    = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_cta_texto', true );
	$cta_url     = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_cta_url', true );
	$groups      = sitio_cero_get_plan_regulador_document_groups( $post->ID );
	$custom_html = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_custom_html', true );
	$custom_css  = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_custom_css', true );

	$sections = get_post_meta( $post->ID, 'sitio_cero_plan_regulador_sections', true );
	if ( ! is_array( $sections ) ) {
		$sections = array();
	}

	if ( ! is_string( $subtitle ) ) {
		$subtitle = '';
	}
	if ( ! is_string( $lead ) ) {
		$lead = '';
	}
	if ( ! is_string( $cta_text ) ) {
		$cta_text = '';
	}
	if ( ! is_string( $cta_url ) ) {
		$cta_url = '';
	}
	if ( ! is_string( $custom_html ) ) {
		$custom_html = '';
	}
	if ( ! is_string( $custom_css ) ) {
		$custom_css = '';
	}

	if ( empty( $groups ) ) {
		$groups[] = array(
			'title'         => __( 'Grupo documental', 'sitio-cero' ),
			'year'          => '',
			'category'      => '',
			'description'   => '',
			'visual_column' => 'right',
			'manual_order'  => 0,
			'documents'     => array(
				array(
					'title'    => '',
					'url'      => '',
					'type'     => '',
					'date'     => '',
					'label'    => '',
					'featured' => '',
				),
			),
		);
	}

	if ( empty( $sections ) ) {
		$sections[] = array(
			'title'   => '',
			'content' => '',
		);
	}

	$group_categories = sitio_cero_get_plan_regulador_group_categories();
	$document_types   = sitio_cero_get_plan_regulador_document_types();
	?>
	<div class="sitio-cero-dm-metabox">
		<h3><?php esc_html_e( 'Hero / Encabezado', 'sitio-cero' ); ?></h3>
		<div class="sitio-cero-prc-grid">
			<p>
				<label for="sitio_cero_plan_regulador_subtitulo"><strong><?php esc_html_e( 'Subtítulo breve', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_plan_regulador_subtitulo" type="text" class="widefat" name="sitio_cero_plan_regulador_subtitulo" value="<?php echo esc_attr( $subtitle ); ?>">
			</p>
			<p>
				<label for="sitio_cero_plan_regulador_bajada"><strong><?php esc_html_e( 'Bajada descriptiva', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_plan_regulador_bajada" type="text" class="widefat" name="sitio_cero_plan_regulador_bajada" value="<?php echo esc_attr( $lead ); ?>">
			</p>
			<p>
				<label for="sitio_cero_plan_regulador_cta_texto"><strong><?php esc_html_e( 'Texto CTA (opcional)', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_plan_regulador_cta_texto" type="text" class="widefat" name="sitio_cero_plan_regulador_cta_texto" value="<?php echo esc_attr( $cta_text ); ?>">
			</p>
			<p>
				<label for="sitio_cero_plan_regulador_cta_url"><strong><?php esc_html_e( 'Enlace CTA (opcional)', 'sitio-cero' ); ?></strong></label>
				<input id="sitio_cero_plan_regulador_cta_url" type="url" class="widefat" name="sitio_cero_plan_regulador_cta_url" value="<?php echo esc_attr( esc_url_raw( $cta_url ) ); ?>">
			</p>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Grupos documentales', 'sitio-cero' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Crea grupos y asocia documentos con enlace, tipo, fecha y etiquetas.', 'sitio-cero' ); ?></p>

		<?php
		$render_group_row = static function ( $group, $group_index, $group_categories, $document_types, $template_mode = false ) {
			$group_title         = isset( $group['title'] ) ? (string) $group['title'] : '';
			$group_year          = isset( $group['year'] ) ? (string) $group['year'] : '';
			$group_category      = isset( $group['category'] ) ? sanitize_key( (string) $group['category'] ) : '';
			$group_description   = isset( $group['description'] ) ? (string) $group['description'] : '';
			$group_visual_column = isset( $group['visual_column'] ) ? sanitize_key( (string) $group['visual_column'] ) : 'right';
			$group_manual_order  = isset( $group['manual_order'] ) ? absint( $group['manual_order'] ) : 0;
			if ( ! in_array( $group_visual_column, array( 'left', 'right' ), true ) ) {
				$group_visual_column = 'right';
			}

			$group_documents = isset( $group['documents'] ) && is_array( $group['documents'] ) ? $group['documents'] : array();
			if ( empty( $group_documents ) ) {
				$group_documents[] = array();
			}
			?>
			<div class="sitio-cero-dm-resource-block prc-admin-group-card" data-prc-group-row data-group-index="<?php echo esc_attr( (string) $group_index ); ?>">
				<div class="sitio-cero-prc-group-head prc-admin-group-card__bar">
					<span class="prc-admin-group-card__drag material-symbols-outlined" aria-hidden="true">drag_indicator</span>
					<strong data-prc-group-label><?php esc_html_e( 'Grupo', 'sitio-cero' ); ?></strong>
					<span class="prc-admin-group-card__title" data-prc-group-title-preview><?php echo esc_html( $group_title ); ?></span>
					<button type="button" class="button button-secondary button-small prc-admin-group-card__toggle" data-prc-group-toggle><?php esc_html_e( 'Editar', 'sitio-cero' ); ?></button>
					<button type="button" class="button-link-delete" data-prc-group-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
				</div>

				<div class="prc-admin-group-editor" data-prc-group-editor>
					<div class="sitio-cero-prc-grid">
						<p>
							<label><strong><?php esc_html_e( 'Título del grupo', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_plan_regulador_group_title[]" value="<?php echo esc_attr( $group_title ); ?>" data-prc-group-title-input>
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Año (opcional)', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_plan_regulador_group_year[]" value="<?php echo esc_attr( $group_year ); ?>" placeholder="2004">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Categoría (opcional)', 'sitio-cero' ); ?></strong></label>
							<select class="widefat" name="sitio_cero_plan_regulador_group_category[]">
								<option value=""><?php esc_html_e( 'Sin categoría', 'sitio-cero' ); ?></option>
								<?php foreach ( $group_categories as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>"<?php selected( $group_category, $key ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Orden en la columna', 'sitio-cero' ); ?></strong></label>
							<input type="number" class="widefat" min="0" step="1" value="<?php echo esc_attr( (string) $group_manual_order ); ?>" data-prc-group-manual-order-input readonly>
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Descripción (opcional)', 'sitio-cero' ); ?></strong></label>
							<textarea class="widefat" rows="3" name="sitio_cero_plan_regulador_group_description[]"><?php echo esc_textarea( $group_description ); ?></textarea>
						</p>
					</div>

					<div class="sitio-cero-prc-documents prc-admin-documents" data-prc-documents>
						<div class="sitio-cero-prc-documents__list" data-prc-documents-list>
							<?php foreach ( $group_documents as $document ) : ?>
								<?php
								$document_title = isset( $document['title'] ) ? (string) $document['title'] : '';
								$document_url   = isset( $document['url'] ) ? (string) $document['url'] : '';
								$document_type  = isset( $document['type'] ) ? sanitize_key( (string) $document['type'] ) : '';
								$document_date  = isset( $document['date'] ) ? (string) $document['date'] : '';
								$document_label = isset( $document['label'] ) ? (string) $document['label'] : '';
								?>
								<div class="sitio-cero-prc-document prc-admin-document-row" data-prc-document-row>
									<div class="sitio-cero-prc-document__grid prc-admin-document-editor">
										<p>
											<label><strong><?php esc_html_e( 'Título del documento', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_title[<?php echo esc_attr( (string) $group_index ); ?>][]" value="<?php echo esc_attr( $document_title ); ?>" data-prc-document-title>
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Tipo (opcional)', 'sitio-cero' ); ?></strong></label>
											<select class="widefat" name="sitio_cero_plan_regulador_document_type[<?php echo esc_attr( (string) $group_index ); ?>][]">
												<option value=""><?php esc_html_e( 'Sin tipo', 'sitio-cero' ); ?></option>
												<?php foreach ( $document_types as $type_key => $type_label ) : ?>
													<option value="<?php echo esc_attr( $type_key ); ?>"<?php selected( $document_type, $type_key ); ?>><?php echo esc_html( $type_label ); ?></option>
												<?php endforeach; ?>
											</select>
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Fecha (opcional)', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_date[<?php echo esc_attr( (string) $group_index ); ?>][]" value="<?php echo esc_attr( $document_date ); ?>" placeholder="07.08.2001">
										</p>
										<p>
											<label><strong><?php esc_html_e( 'Etiqueta (opcional)', 'sitio-cero' ); ?></strong></label>
											<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_label[<?php echo esc_attr( (string) $group_index ); ?>][]" value="<?php echo esc_attr( $document_label ); ?>">
										</p>
									</div>

									<p class="sitio-cero-prc-document__url">
										<span>
											<label><strong><?php esc_html_e( 'URL del documento', 'sitio-cero' ); ?></strong></label>
											<input type="url" class="widefat" name="sitio_cero_plan_regulador_document_url[<?php echo esc_attr( (string) $group_index ); ?>][]" value="<?php echo esc_attr( esc_url_raw( $document_url ) ); ?>" data-prc-document-url>
										</span>
										<button type="button" class="button media-button" data-prc-document-pick-file><?php esc_html_e( 'Biblioteca', 'sitio-cero' ); ?></button>
									</p>

									<div class="sitio-cero-prc-document__actions">
										<button type="button" class="button-link-delete" data-prc-document-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<button type="button" class="button button-secondary" data-prc-document-add><?php esc_html_e( 'Agregar documento', 'sitio-cero' ); ?></button>

						<template data-prc-document-template>
							<div class="sitio-cero-prc-document prc-admin-document-row" data-prc-document-row>
								<div class="sitio-cero-prc-document__grid prc-admin-document-editor">
									<p>
										<label><strong><?php esc_html_e( 'Título del documento', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_title[<?php echo esc_attr( (string) $group_index ); ?>][]" value="" data-prc-document-title>
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Tipo (opcional)', 'sitio-cero' ); ?></strong></label>
										<select class="widefat" name="sitio_cero_plan_regulador_document_type[<?php echo esc_attr( (string) $group_index ); ?>][]">
											<option value=""><?php esc_html_e( 'Sin tipo', 'sitio-cero' ); ?></option>
											<?php foreach ( $document_types as $type_key => $type_label ) : ?>
												<option value="<?php echo esc_attr( $type_key ); ?>"><?php echo esc_html( $type_label ); ?></option>
											<?php endforeach; ?>
										</select>
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Fecha (opcional)', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_date[<?php echo esc_attr( (string) $group_index ); ?>][]" value="" placeholder="07.08.2001">
									</p>
									<p>
										<label><strong><?php esc_html_e( 'Etiqueta (opcional)', 'sitio-cero' ); ?></strong></label>
										<input type="text" class="widefat" name="sitio_cero_plan_regulador_document_label[<?php echo esc_attr( (string) $group_index ); ?>][]" value="">
									</p>
								</div>

								<p class="sitio-cero-prc-document__url">
									<span>
										<label><strong><?php esc_html_e( 'URL del documento', 'sitio-cero' ); ?></strong></label>
										<input type="url" class="widefat" name="sitio_cero_plan_regulador_document_url[<?php echo esc_attr( (string) $group_index ); ?>][]" value="" data-prc-document-url>
									</span>
									<button type="button" class="button media-button" data-prc-document-pick-file><?php esc_html_e( 'Biblioteca', 'sitio-cero' ); ?></button>
								</p>

								<div class="sitio-cero-prc-document__actions">
									<button type="button" class="button-link-delete" data-prc-document-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
								</div>
							</div>
						</template>
					</div>
				</div>

				<input type="hidden" name="sitio_cero_plan_regulador_group_visual_column[]" value="<?php echo esc_attr( $group_visual_column ); ?>" data-prc-group-visual-column>
				<input type="hidden" name="sitio_cero_plan_regulador_group_manual_order[]" value="<?php echo esc_attr( (string) $group_manual_order ); ?>" data-prc-group-manual-order>
			</div>
			<?php
		};
	?>
		<div class="sitio-cero-prc-groups" data-prc-groups>
			<div class="prc-admin-columns">
				<section class="prc-admin-column">
					<header class="prc-admin-column__head">
						<h4><?php esc_html_e( 'Columna izquierda', 'sitio-cero' ); ?></h4>
					</header>
					<div class="sitio-cero-prc-groups__list prc-admin-column-list" data-prc-column-list="left"></div>
					<button type="button" class="button button-secondary" data-prc-group-add data-target-column="left"><?php esc_html_e( 'Agregar grupo a columna izquierda', 'sitio-cero' ); ?></button>
				</section>
				<section class="prc-admin-column">
					<header class="prc-admin-column__head">
						<h4><?php esc_html_e( 'Columna derecha', 'sitio-cero' ); ?></h4>
					</header>
					<div class="sitio-cero-prc-groups__list prc-admin-column-list" data-prc-column-list="right">
						<?php foreach ( $groups as $group_index => $group ) : ?>
							<?php $render_group_row( $group, $group_index, $group_categories, $document_types ); ?>
						<?php endforeach; ?>
					</div>
					<button type="button" class="button button-primary" data-prc-group-add data-target-column="right"><?php esc_html_e( 'Agregar grupo a columna derecha', 'sitio-cero' ); ?></button>
				</section>
			</div>

			<template data-prc-group-template>
				<?php
				$render_group_row(
					array(
						'visual_column' => 'right',
						'manual_order'  => 0,
					),
					'__KEY__',
					$group_categories,
					$document_types,
					true
				);
				?>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'Secciones libres opcionales', 'sitio-cero' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Agrega bloques libres con título y contenido HTML sanitizado.', 'sitio-cero' ); ?></p>

		<div class="sitio-cero-prc-sections" data-prc-sections>
			<div class="sitio-cero-prc-sections__list" data-prc-sections-list>
				<?php foreach ( $sections as $section_index => $section ) : ?>
					<?php
					$section_title   = isset( $section['title'] ) ? (string) $section['title'] : '';
					$section_content = isset( $section['content'] ) ? (string) $section['content'] : '';
					?>
					<div class="sitio-cero-prc-section" data-prc-section-row data-section-index="<?php echo esc_attr( (string) $section_index ); ?>">
						<div class="sitio-cero-prc-section__head">
							<strong data-prc-section-label><?php echo esc_html( sprintf( /* translators: %d: section number. */ __( 'Sección %d', 'sitio-cero' ), $section_index + 1 ) ); ?></strong>
							<button type="button" class="button-link-delete" data-prc-section-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
						</div>
						<p>
							<label><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
							<input type="text" class="widefat" name="sitio_cero_plan_regulador_section_title[]" value="<?php echo esc_attr( $section_title ); ?>">
						</p>
						<p>
							<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
							<textarea class="widefat" rows="6" name="sitio_cero_plan_regulador_section_content[]"><?php echo esc_textarea( $section_content ); ?></textarea>
						</p>
					</div>
				<?php endforeach; ?>
			</div>

			<button type="button" class="button button-secondary" data-prc-section-add><?php esc_html_e( 'Agregar sección libre', 'sitio-cero' ); ?></button>

			<template data-prc-section-template>
				<div class="sitio-cero-prc-section" data-prc-section-row>
					<div class="sitio-cero-prc-section__head">
						<strong data-prc-section-label><?php esc_html_e( 'Sección', 'sitio-cero' ); ?></strong>
						<button type="button" class="button-link-delete" data-prc-section-remove><?php esc_html_e( 'Quitar', 'sitio-cero' ); ?></button>
					</div>
					<p>
						<label><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
						<input type="text" class="widefat" name="sitio_cero_plan_regulador_section_title[]" value="">
					</p>
					<p>
						<label><strong><?php esc_html_e( 'Contenido (HTML)', 'sitio-cero' ); ?></strong></label>
						<textarea class="widefat" rows="6" name="sitio_cero_plan_regulador_section_content[]"></textarea>
					</p>
				</div>
			</template>
		</div>

		<hr>
		<h3><?php esc_html_e( 'HTML y CSS libre', 'sitio-cero' ); ?></h3>
		<p>
			<label for="sitio_cero_plan_regulador_custom_html"><strong><?php esc_html_e( 'HTML libre (opcional)', 'sitio-cero' ); ?></strong></label>
			<textarea id="sitio_cero_plan_regulador_custom_html" class="widefat" rows="6" name="sitio_cero_plan_regulador_custom_html"><?php echo esc_textarea( $custom_html ); ?></textarea>
		</p>
		<p>
			<label for="sitio_cero_plan_regulador_custom_css"><strong><?php esc_html_e( 'Estilos del contenido (opcional; administración)', 'sitio-cero' ); ?></strong></label>
			<textarea id="sitio_cero_plan_regulador_custom_css"<?php echo current_user_can( 'manage_options' ) ? '' : ' readonly'; ?> class="widefat" rows="6" name="sitio_cero_plan_regulador_custom_css" placeholder="<?php esc_attr_e( 'Usa {{selector}} para limitar las reglas a este contenido. Solo los administradores pueden modificarlas.', 'sitio-cero' ); ?>"><?php echo esc_textarea( $custom_css ); ?></textarea>
			<small><?php esc_html_e( 'Se usa la misma sanitización aplicada en Direcciones.', 'sitio-cero' ); ?></small>
		</p>
	</div>
	<?php
}

function sitio_cero_add_agenda_canal_metaboxes() {
	add_meta_box(
		'sitio_cero_agenda_canal_settings',
		__( 'Configuracion de bloque #canales', 'sitio-cero' ),
		'sitio_cero_render_agenda_canal_metabox',
		'agenda_canal',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sitio_cero_add_agenda_canal_metaboxes' );

/**
 * Render the Agenda y Canales fields and their form markers.
 *
 * @param WP_Post $post Agenda y Canales post.
 */
function sitio_cero_render_agenda_canal_metabox( $post ) {
	wp_nonce_field( 'sitio_cero_save_agenda_canal_meta', 'sitio_cero_agenda_canal_meta_nonce' );
	sitio_cero_form_marker( 'sitio_cero_agenda_fields_present' );
	sitio_cero_form_marker( 'sitio_cero_agenda_canal_channels_present' );

	$is_active_value   = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_active', true );
	$is_active         = '' === (string) $is_active_value || '1' === (string) $is_active_value;
	$block_title       = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_block_title', true );
	$block_description = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_block_description', true );
	$cta_label         = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_cta_label', true );
	$cta_url           = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_cta_url', true );
	$cta_target        = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_cta_target', true );
	$channels          = get_post_meta( $post->ID, 'sitio_cero_agenda_canal_channels', true );

	if ( ! is_string( $block_title ) ) {
		$block_title = '';
	}
	if ( ! is_string( $block_description ) ) {
		$block_description = '';
	}
	if ( ! is_string( $cta_label ) ) {
		$cta_label = '';
	}
	if ( ! is_string( $cta_url ) ) {
		$cta_url = '';
	}
	if ( ! is_string( $cta_target ) || ( '_blank' !== $cta_target && '_self' !== $cta_target ) ) {
		$cta_target = '_self';
	}
	if ( ! is_array( $channels ) ) {
		$channels = array();
	}

	$channels = sitio_cero_sanitize_agenda_channels_rows( $channels );
	if ( empty( $channels ) && ! metadata_exists( 'post', $post->ID, 'sitio_cero_agenda_canal_channels' ) ) {
		$channels = sitio_cero_get_agenda_channels_fallback_data()['channels'];
	}
	?>
	<p>
		<label>
			<input type="checkbox" name="sitio_cero_agenda_canal_active" value="1"<?php checked( $is_active ); ?>>
			<?php esc_html_e( 'Usar este contenido en el bloque #canales de la portada', 'sitio-cero' ); ?>
		</label>
	</p>
	<p>
		<label for="sitio_cero_agenda_canal_block_title"><strong><?php esc_html_e( 'Título del bloque', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_agenda_canal_block_title" type="text" name="sitio_cero_agenda_canal_block_title" class="widefat" value="<?php echo esc_attr( $block_title ); ?>" placeholder="<?php esc_attr_e( 'Canales para resolver tus consultas', 'sitio-cero' ); ?>">
	</p>
	<p>
		<label for="sitio_cero_agenda_canal_block_description"><strong><?php esc_html_e( 'Descripción breve (opcional)', 'sitio-cero' ); ?></strong></label>
		<textarea id="sitio_cero_agenda_canal_block_description" name="sitio_cero_agenda_canal_block_description" class="widefat" rows="3"><?php echo esc_textarea( $block_description ); ?></textarea>
	</p>
	<hr>
	<p><strong><?php esc_html_e( 'Canales', 'sitio-cero' ); ?></strong></p>
	<div id="sitio-cero-agenda-canales-rows">
		<?php foreach ( $channels as $index => $channel ) : ?>
			<?php
			if ( ! is_array( $channel ) ) {
				continue;
			}
			$row_icon        = isset( $channel['icon'] ) ? (string) $channel['icon'] : '';
			$row_title       = isset( $channel['title'] ) ? (string) $channel['title'] : '';
			$row_description = isset( $channel['description'] ) ? (string) $channel['description'] : '';
			$row_url         = isset( $channel['url'] ) ? (string) $channel['url'] : '';
			$row_target      = isset( $channel['target'] ) ? (string) $channel['target'] : '_self';
			$row_visible     = ! isset( $channel['visible'] ) || ! empty( $channel['visible'] );
			$row_order       = isset( $channel['order'] ) ? (int) $channel['order'] : ( ( $index + 1 ) * 10 );
			?>
			<fieldset class="sitio-cero-agenda-canal-row">
				<p>
					<label><strong><?php esc_html_e( 'Título', 'sitio-cero' ); ?></strong></label>
					<input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][title]" value="<?php echo esc_attr( $row_title ); ?>">
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Descripción', 'sitio-cero' ); ?></strong></label>
					<input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][description]" value="<?php echo esc_attr( $row_description ); ?>">
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Icono Material Symbols (opcional)', 'sitio-cero' ); ?></strong></label>
					<input type="text" class="widefat" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][icon]" value="<?php echo esc_attr( $row_icon ); ?>" placeholder="call">
				</p>
				<p>
					<label><strong><?php esc_html_e( 'URL (opcional)', 'sitio-cero' ); ?></strong></label>
					<input type="url" class="widefat" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][url]" value="<?php echo esc_attr( esc_url_raw( $row_url ) ); ?>">
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Destino', 'sitio-cero' ); ?></strong></label>
					<select name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][target]">
						<option value="_self"<?php selected( '_self', $row_target ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
						<option value="_blank"<?php selected( '_blank', $row_target ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
					</select>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Orden', 'sitio-cero' ); ?></strong></label>
					<input type="number" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][order]" value="<?php echo esc_attr( (string) $row_order ); ?>" min="0" step="1">
				</p>
				<p>
					<label>
						<input type="checkbox" name="sitio_cero_agenda_canal_channels[<?php echo esc_attr( (string) $index ); ?>][visible]" value="1"<?php checked( $row_visible ); ?>>
						<?php esc_html_e( 'Visible', 'sitio-cero' ); ?>
					</label>
				</p>
				<p>
					<button type="button" class="button-link-delete sitio-cero-agenda-canal-remove-row"><?php esc_html_e( 'Eliminar canal', 'sitio-cero' ); ?></button>
				</p>
			</fieldset>
		<?php endforeach; ?>
	</div>
	<p>
		<button type="button" class="button" id="sitio-cero-agenda-canal-add-row"><?php esc_html_e( 'Agregar canal', 'sitio-cero' ); ?></button>
	</p>
	<hr>
	<p><strong><?php esc_html_e( 'Botón principal (CTA)', 'sitio-cero' ); ?></strong></p>
	<p>
		<label for="sitio_cero_agenda_canal_cta_label"><strong><?php esc_html_e( 'Texto del botón', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_agenda_canal_cta_label" type="text" name="sitio_cero_agenda_canal_cta_label" class="widefat" value="<?php echo esc_attr( $cta_label ); ?>" placeholder="<?php esc_attr_e( 'Ingresar a oficina virtual', 'sitio-cero' ); ?>">
	</p>
	<p>
		<label for="sitio_cero_agenda_canal_cta_url"><strong><?php esc_html_e( 'URL del botón', 'sitio-cero' ); ?></strong></label>
		<input id="sitio_cero_agenda_canal_cta_url" type="url" name="sitio_cero_agenda_canal_cta_url" class="widefat" value="<?php echo esc_attr( esc_url_raw( $cta_url ) ); ?>" placeholder="#">
	</p>
	<p>
		<label for="sitio_cero_agenda_canal_cta_target"><strong><?php esc_html_e( 'Destino del botón', 'sitio-cero' ); ?></strong></label>
		<select id="sitio_cero_agenda_canal_cta_target" name="sitio_cero_agenda_canal_cta_target">
			<option value="_self"<?php selected( '_self', $cta_target ); ?>><?php esc_html_e( 'Misma pestaña', 'sitio-cero' ); ?></option>
			<option value="_blank"<?php selected( '_blank', $cta_target ); ?>><?php esc_html_e( 'Nueva pestaña', 'sitio-cero' ); ?></option>
		</select>
	</p>

	<?php
}
