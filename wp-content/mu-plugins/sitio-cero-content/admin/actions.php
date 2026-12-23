<?php
/**
 * Admin/actions — existing public function names retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

function sitio_cero_save_topbar_item_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$allowed_types = array( 'info', 'cta', 'link' );
	$type          = isset( $_POST['sitio_cero_topbar_item_type'] ) ? sanitize_key( wp_unslash( $_POST['sitio_cero_topbar_item_type'] ) ) : 'info';
	if ( ! in_array( $type, $allowed_types, true ) ) {
		$type = 'info';
	}
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_topbar_item_type', $type );

	$subtitle = isset( $_POST['sitio_cero_topbar_item_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_topbar_item_subtitle'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_topbar_item_subtitle', $subtitle );

	$url = isset( $_POST['sitio_cero_topbar_item_url'] ) ? esc_url_raw( wp_unslash( $_POST['sitio_cero_topbar_item_url'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_topbar_item_url', $url );

	$icon = isset( $_POST['sitio_cero_topbar_item_icon'] ) ? sanitize_key( wp_unslash( $_POST['sitio_cero_topbar_item_icon'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_topbar_item_icon', $icon );

	$target_blank = isset( $_POST['sitio_cero_topbar_item_target_blank'] ) && is_string( $_POST['sitio_cero_topbar_item_target_blank'] ) && '1' === wp_unslash( $_POST['sitio_cero_topbar_item_target_blank'] ) ? '1' : '0';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_topbar_item_target_blank', $target_blank );
}
add_action( 'save_post_topbar_item', 'sitio_cero_save_topbar_item_meta' );

function sitio_cero_ajax_sort_topbar_items() {
	sitio_cero_ajax_order_content( 'topbar_item', 'sitio_cero_topbar_sort' );
}
add_action( 'wp_ajax_sitio_cero_sort_topbar_items', 'sitio_cero_ajax_sort_topbar_items' );

function sitio_cero_ajax_sort_lamina_items() {
	sitio_cero_ajax_order_content( 'lamina_hero', 'sitio_cero_lamina_sort' );
}
add_action( 'wp_ajax_sitio_cero_sort_lamina_items', 'sitio_cero_ajax_sort_lamina_items' );

function sitio_cero_save_participacion_ciudadana_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$hero_eyebrow = isset( $_POST['sitio_cero_pc_hero_eyebrow'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_hero_eyebrow'] ) ) : '';
	$hero_title   = isset( $_POST['sitio_cero_pc_hero_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_hero_title'] ) ) : '';
	$hero_lead    = isset( $_POST['sitio_cero_pc_hero_lead'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_hero_lead'] ) ) : '';

	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_hero_eyebrow', $hero_eyebrow );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_hero_title', $hero_title );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_hero_lead', $hero_lead );

	$hero_actions = sitio_cero_collect_participacion_link_items(
		isset( $_POST['sitio_cero_pc_hero_action_label'] ) ? wp_unslash( $_POST['sitio_cero_pc_hero_action_label'] ) : array(),
		isset( $_POST['sitio_cero_pc_hero_action_url'] ) ? wp_unslash( $_POST['sitio_cero_pc_hero_action_url'] ) : array(),
		isset( $_POST['sitio_cero_pc_hero_action_target'] ) ? wp_unslash( $_POST['sitio_cero_pc_hero_action_target'] ) : array(),
		isset( $_POST['sitio_cero_pc_hero_action_icon'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['sitio_cero_pc_hero_action_icon'] ) ) : array()
	);
	if ( ! empty( $hero_actions ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_hero_actions', $hero_actions );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_hero_actions' );
	}

	$subnav_items = sitio_cero_collect_participacion_nav_items(
		isset( $_POST['sitio_cero_pc_subnav_label'] ) ? wp_unslash( $_POST['sitio_cero_pc_subnav_label'] ) : array(),
		isset( $_POST['sitio_cero_pc_subnav_url'] ) ? wp_unslash( $_POST['sitio_cero_pc_subnav_url'] ) : array()
	);
	if ( ! empty( $subnav_items ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_subnav_items', $subnav_items );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_subnav_items' );
	}

	$audiencias_kicker = isset( $_POST['sitio_cero_pc_audiencias_kicker'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_audiencias_kicker'] ) ) : '';
	$audiencias_title  = isset( $_POST['sitio_cero_pc_audiencias_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_audiencias_title'] ) ) : '';
	$audiencias_body   = isset( $_POST['sitio_cero_pc_audiencias_body'] ) ? sitio_cero_sanitize_direccion_html( wp_unslash( $_POST['sitio_cero_pc_audiencias_body'] ) ) : '';

	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_audiencias_kicker', $audiencias_kicker );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_audiencias_title', $audiencias_title );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_audiencias_body', $audiencias_body );

	$audiencias_links = sitio_cero_collect_participacion_link_items(
		isset( $_POST['sitio_cero_pc_audiencias_link_label'] ) ? wp_unslash( $_POST['sitio_cero_pc_audiencias_link_label'] ) : array(),
		isset( $_POST['sitio_cero_pc_audiencias_link_url'] ) ? wp_unslash( $_POST['sitio_cero_pc_audiencias_link_url'] ) : array(),
		isset( $_POST['sitio_cero_pc_audiencias_link_target'] ) ? wp_unslash( $_POST['sitio_cero_pc_audiencias_link_target'] ) : array()
	);
	if ( ! empty( $audiencias_links ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_audiencias_links', $audiencias_links );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_audiencias_links' );
	}

	$kit_kicker = isset( $_POST['sitio_cero_pc_kit_kicker'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_kit_kicker'] ) ) : '';
	$kit_title  = isset( $_POST['sitio_cero_pc_kit_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_kit_title'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_kit_kicker', $kit_kicker );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_kit_title', $kit_title );

	$kit_items = sitio_cero_collect_participacion_link_items(
		isset( $_POST['sitio_cero_pc_kit_item_label'] ) ? wp_unslash( $_POST['sitio_cero_pc_kit_item_label'] ) : array(),
		isset( $_POST['sitio_cero_pc_kit_item_url'] ) ? wp_unslash( $_POST['sitio_cero_pc_kit_item_url'] ) : array(),
		isset( $_POST['sitio_cero_pc_kit_item_target'] ) ? wp_unslash( $_POST['sitio_cero_pc_kit_item_target'] ) : array()
	);
	if ( ! empty( $kit_items ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_kit_items', $kit_items );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_kit_items' );
	}

	$online_kicker = isset( $_POST['sitio_cero_pc_online_kicker'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_online_kicker'] ) ) : '';
	$online_title  = isset( $_POST['sitio_cero_pc_online_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_online_title'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_online_kicker', $online_kicker );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_online_title', $online_title );

	$online_items = sitio_cero_collect_participacion_link_items(
		isset( $_POST['sitio_cero_pc_online_item_label'] ) ? wp_unslash( $_POST['sitio_cero_pc_online_item_label'] ) : array(),
		isset( $_POST['sitio_cero_pc_online_item_url'] ) ? wp_unslash( $_POST['sitio_cero_pc_online_item_url'] ) : array(),
		isset( $_POST['sitio_cero_pc_online_item_target'] ) ? wp_unslash( $_POST['sitio_cero_pc_online_item_target'] ) : array()
	);
	if ( ! empty( $online_items ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_online_items', $online_items );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_online_items' );
	}

	$recursos_kicker = isset( $_POST['sitio_cero_pc_recursos_kicker'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_recursos_kicker'] ) ) : '';
	$recursos_title  = isset( $_POST['sitio_cero_pc_recursos_title'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_pc_recursos_title'] ) ) : '';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_recursos_kicker', $recursos_kicker );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_recursos_title', $recursos_title );

	$recursos_items = sitio_cero_collect_participacion_recursos_items(
		isset( $_POST['sitio_cero_pc_recursos_item_title'] ) ? wp_unslash( $_POST['sitio_cero_pc_recursos_item_title'] ) : array(),
		isset( $_POST['sitio_cero_pc_recursos_item_anchor'] ) ? wp_unslash( $_POST['sitio_cero_pc_recursos_item_anchor'] ) : array(),
		isset( $_POST['sitio_cero_pc_recursos_item_content'] ) ? wp_unslash( $_POST['sitio_cero_pc_recursos_item_content'] ) : array()
	);
	if ( ! empty( $recursos_items ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_pc_recursos_items', $recursos_items );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_pc_recursos_items' );
	}
}
add_action( 'save_post_participacion_c', 'sitio_cero_save_participacion_ciudadana_meta' );

function sitio_cero_save_municipalidad_bio_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$bio_enabled = isset( $_POST['sitio_cero_municipalidad_bio_enabled'] ) && is_string( $_POST['sitio_cero_municipalidad_bio_enabled'] ) && '1' === wp_unslash( $_POST['sitio_cero_municipalidad_bio_enabled'] ) ? '1' : '0';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_bio_enabled', $bio_enabled );

	$bio_title = isset( $_POST['sitio_cero_municipalidad_bio_title'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_municipalidad_bio_title'] ) )
		: '';
	if ( '' !== trim( $bio_title ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_bio_title', $bio_title );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_municipalidad_bio_title' );
	}

	$bio_text = isset( $_POST['sitio_cero_municipalidad_bio_text'] )
		? wp_kses_post( wp_unslash( $_POST['sitio_cero_municipalidad_bio_text'] ) )
		: '';
	if ( '' !== trim( wp_strip_all_tags( $bio_text ) ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_bio_text', $bio_text );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_municipalidad_bio_text' );
	}

	$signer_name = isset( $_POST['sitio_cero_municipalidad_signer_name'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_municipalidad_signer_name'] ) )
		: '';
	if ( '' !== trim( $signer_name ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_signer_name', $signer_name );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_municipalidad_signer_name' );
	}

	$signer_role = isset( $_POST['sitio_cero_municipalidad_signer_role'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_municipalidad_signer_role'] ) )
		: '';
	if ( '' !== trim( $signer_role ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_signer_role', $signer_role );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_municipalidad_signer_role' );
	}

	$concejo_enabled = isset( $_POST['sitio_cero_municipalidad_concejo_enabled'] ) && is_string( $_POST['sitio_cero_municipalidad_concejo_enabled'] ) && '1' === wp_unslash( $_POST['sitio_cero_municipalidad_concejo_enabled'] ) ? '1' : '0';
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_concejo_enabled', $concejo_enabled );

	$member_names      = isset( $_POST['sitio_cero_municipalidad_concejo_member_name'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_name'] )
		: array();
	$member_emails     = isset( $_POST['sitio_cero_municipalidad_concejo_member_email'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_email'] )
		: array();
	$member_images     = isset( $_POST['sitio_cero_municipalidad_concejo_member_image'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_image'] )
		: array();
	$member_facebooks  = isset( $_POST['sitio_cero_municipalidad_concejo_member_facebook'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_facebook'] )
		: array();
	$member_instagrams = isset( $_POST['sitio_cero_municipalidad_concejo_member_instagram'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_instagram'] )
		: array();
	$member_x_urls     = isset( $_POST['sitio_cero_municipalidad_concejo_member_x'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_x'] )
		: array();
	$member_whatsapps  = isset( $_POST['sitio_cero_municipalidad_concejo_member_whatsapp'] )
		? wp_unslash( $_POST['sitio_cero_municipalidad_concejo_member_whatsapp'] )
		: array();

	if ( ! is_array( $member_names ) ) {
		$member_names = array();
	}
	if ( ! is_array( $member_emails ) ) {
		$member_emails = array();
	}
	if ( ! is_array( $member_images ) ) {
		$member_images = array();
	}
	if ( ! is_array( $member_facebooks ) ) {
		$member_facebooks = array();
	}
	if ( ! is_array( $member_instagrams ) ) {
		$member_instagrams = array();
	}
	if ( ! is_array( $member_x_urls ) ) {
		$member_x_urls = array();
	}
	if ( ! is_array( $member_whatsapps ) ) {
		$member_whatsapps = array();
	}

	$members     = array();
	$max_members = 10;
	for ( $index = 0; $index < $max_members; $index++ ) {
		$name_raw      = isset( $member_names[ $index ] ) ? (string) $member_names[ $index ] : '';
		$email_raw     = isset( $member_emails[ $index ] ) ? (string) $member_emails[ $index ] : '';
		$image_raw     = isset( $member_images[ $index ] ) ? (string) $member_images[ $index ] : '';
		$facebook_raw  = isset( $member_facebooks[ $index ] ) ? (string) $member_facebooks[ $index ] : '';
		$instagram_raw = isset( $member_instagrams[ $index ] ) ? (string) $member_instagrams[ $index ] : '';
		$x_raw         = isset( $member_x_urls[ $index ] ) ? (string) $member_x_urls[ $index ] : '';
		$whatsapp_raw  = isset( $member_whatsapps[ $index ] ) ? (string) $member_whatsapps[ $index ] : '';

		$name      = sanitize_text_field( $name_raw );
		$email     = sanitize_email( $email_raw );
		$image_url = esc_url_raw( $image_raw );
		$facebook  = esc_url_raw( $facebook_raw );
		$instagram = esc_url_raw( $instagram_raw );
		$x_url     = esc_url_raw( $x_raw );
		$whatsapp  = sitio_cero_normalize_whatsapp_url( $whatsapp_raw );

		if ( '' === trim( $name ) && '' === trim( $email ) && '' === trim( $image_url ) && '' === trim( $facebook ) && '' === trim( $instagram ) && '' === trim( $x_url ) && '' === trim( $whatsapp ) ) {
			continue;
		}

		$members[] = array(
			'name'      => $name,
			'email'     => $email,
			'image_url' => $image_url,
			'facebook'  => $facebook,
			'instagram' => $instagram,
			'x'         => $x_url,
			'whatsapp'  => $whatsapp,
		);
	}

	if ( ! empty( $members ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_municipalidad_concejo_members', $members );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_municipalidad_concejo_members' );
	}
}
add_action( 'save_post_municipalidad', 'sitio_cero_save_municipalidad_bio_meta' );

function sitio_cero_save_canal_ciudadano_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$is_visible = isset( $_POST['sitio_cero_canal_visible'] ) && '1' === (string) wp_unslash( $_POST['sitio_cero_canal_visible'] );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_canal_visible', $is_visible ? '1' : '0' );

	$button_label = isset( $_POST['sitio_cero_canal_button_label'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_canal_button_label'] ) )
		: '';
	if ( '' !== $button_label ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_canal_button_label', $button_label );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_canal_button_label' );
	}

	$button_url = isset( $_POST['sitio_cero_canal_button_url'] )
		? esc_url_raw( wp_unslash( $_POST['sitio_cero_canal_button_url'] ) )
		: '';
	if ( '' !== $button_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_canal_button_url', $button_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_canal_button_url' );
	}
}
add_action( 'save_post_canal_ciudadano', 'sitio_cero_save_canal_ciudadano_meta' );

function sitio_cero_save_evento_municipal_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$date_value = isset( $_POST['sitio_cero_evento_fecha'] )
		? sitio_cero_sanitize_evento_date( wp_unslash( $_POST['sitio_cero_evento_fecha'] ) )
		: '';
	if ( '' !== $date_value ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_evento_fecha', $date_value );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_evento_fecha' );
	}

	$time_value = isset( $_POST['sitio_cero_evento_hora'] )
		? sitio_cero_sanitize_evento_time( wp_unslash( $_POST['sitio_cero_evento_hora'] ) )
		: '';
	if ( '' !== $time_value ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_evento_hora', $time_value );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_evento_hora' );
	}

	$place_value = isset( $_POST['sitio_cero_evento_lugar'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_evento_lugar'] ) )
		: '';
	if ( '' !== $place_value ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_evento_lugar', $place_value );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_evento_lugar' );
	}

	$map_value = isset( $_POST['sitio_cero_evento_mapa_url'] )
		? esc_url_raw( wp_unslash( $_POST['sitio_cero_evento_mapa_url'] ) )
		: '';
	if ( '' !== $map_value ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_evento_mapa_url', $map_value );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_evento_mapa_url' );
	}
}
add_action( 'save_post_evento_municipal', 'sitio_cero_save_evento_municipal_meta' );

function sitio_cero_save_direccion_municipal_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$director_label = isset( $_POST['sitio_cero_direccion_director_label'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_direccion_director_label'] ) ) : '';
	if ( '' !== $director_label ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_director_label', $director_label );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_director_label' );
	}

	$director  = isset( $_POST['sitio_cero_direccion_director'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_direccion_director'] ) ) : '';
	$profesion = isset( $_POST['sitio_cero_direccion_profesion'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_direccion_profesion'] ) ) : '';
	$email     = isset( $_POST['sitio_cero_direccion_email'] ) ? sanitize_email( wp_unslash( $_POST['sitio_cero_direccion_email'] ) ) : '';
	$direccion = isset( $_POST['sitio_cero_direccion_direccion'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_cero_direccion_direccion'] ) ) : '';
	$mapa_url  = isset( $_POST['sitio_cero_direccion_mapa_url'] ) ? esc_url_raw( wp_unslash( $_POST['sitio_cero_direccion_mapa_url'] ) ) : '';

	if ( '' !== $director ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_director', $director );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_director' );
	}

	if ( '' !== $profesion ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_profesion', $profesion );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_profesion' );
	}

	if ( '' !== $email ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_email', $email );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_email' );
	}

	if ( '' !== $direccion ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_direccion', $direccion );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_direccion' );
	}

	if ( '' !== $mapa_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_mapa_url', $mapa_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_mapa_url' );
	}

	$telefonos = array();
	if ( isset( $_POST['sitio_cero_direccion_telefonos'] ) && is_array( $_POST['sitio_cero_direccion_telefonos'] ) ) {
		foreach ( wp_unslash( $_POST['sitio_cero_direccion_telefonos'] ) as $raw_phone ) {
			$phone = sanitize_text_field( (string) $raw_phone );
			$phone = preg_replace( '/\s+/', ' ', $phone );
			$phone = trim( (string) $phone );
			if ( '' !== $phone && ! in_array( $phone, $telefonos, true ) ) {
				$telefonos[] = $phone;
			}
		}
	}

	if ( ! empty( $telefonos ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_telefonos', $telefonos );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_telefonos' );
	}

	$recursos_titulo = isset( $_POST['sitio_cero_direccion_recursos_titulo'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_direccion_recursos_titulo'] ) )
		: '';
	if ( '' !== $recursos_titulo ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_recursos_titulo', $recursos_titulo );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_recursos_titulo' );
	}

	$resource_titles = isset( $_POST['sitio_cero_direccion_resource_block_title'] ) && is_array( $_POST['sitio_cero_direccion_resource_block_title'] )
		? wp_unslash( $_POST['sitio_cero_direccion_resource_block_title'] )
		: array();
	$resource_types  = isset( $_POST['sitio_cero_direccion_resource_block_type'] ) && is_array( $_POST['sitio_cero_direccion_resource_block_type'] )
		? wp_unslash( $_POST['sitio_cero_direccion_resource_block_type'] )
		: array();
	$resource_htmls  = isset( $_POST['sitio_cero_direccion_resource_block_html'] ) && is_array( $_POST['sitio_cero_direccion_resource_block_html'] )
		? wp_unslash( $_POST['sitio_cero_direccion_resource_block_html'] )
		: array();
	$resource_links  = isset( $_POST['sitio_cero_direccion_resource_block_links'] ) && is_array( $_POST['sitio_cero_direccion_resource_block_links'] )
		? wp_unslash( $_POST['sitio_cero_direccion_resource_block_links'] )
		: array();

	$resource_total  = max( count( $resource_titles ), count( $resource_types ), count( $resource_htmls ), count( $resource_links ) );
	$resource_blocks = array();

	for ( $index = 0; $index < $resource_total; $index++ ) {
		$block_title = isset( $resource_titles[ $index ] ) ? sanitize_text_field( (string) $resource_titles[ $index ] ) : '';
		$block_type  = isset( $resource_types[ $index ] ) ? sanitize_key( (string) $resource_types[ $index ] ) : 'documentos';
		if ( ! in_array( $block_type, array( 'documentos', 'archivos' ), true ) ) {
			$block_type = 'documentos';
		}
		$block_html  = isset( $resource_htmls[ $index ] ) ? sitio_cero_sanitize_direccion_html( (string) $resource_htmls[ $index ] ) : '';
		$block_links = isset( $resource_links[ $index ] ) ? sitio_cero_sanitize_aviso_links_textarea( (string) $resource_links[ $index ] ) : '';

		if (
			'' === $block_title
			&& '' === trim( (string) wp_strip_all_tags( $block_html ) )
			&& '' === trim( $block_links )
		) {
			continue;
		}

		$resource_blocks[] = array(
			'title' => $block_title,
			'type'  => $block_type,
			'html'  => $block_html,
			'links' => $block_links,
		);
	}

	if ( ! empty( $resource_blocks ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_resource_blocks', $resource_blocks );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_resource_blocks' );
	}

	$first_documentos = null;
	$first_archivos   = null;
	foreach ( $resource_blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}
		$current_type = isset( $block['type'] ) ? sanitize_key( (string) $block['type'] ) : 'documentos';
		if ( 'documentos' === $current_type && null === $first_documentos ) {
			$first_documentos = $block;
		}
		if ( 'archivos' === $current_type && null === $first_archivos ) {
			$first_archivos = $block;
		}
	}

	if ( is_array( $first_documentos ) ) {
		$legacy_title = isset( $first_documentos['title'] ) ? sanitize_text_field( (string) $first_documentos['title'] ) : '';
		$legacy_html  = isset( $first_documentos['html'] ) ? sitio_cero_sanitize_direccion_html( (string) $first_documentos['html'] ) : '';
		$legacy_links = isset( $first_documentos['links'] ) ? sitio_cero_sanitize_aviso_links_textarea( (string) $first_documentos['links'] ) : '';

		if ( '' !== $legacy_title ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_titulo', $legacy_title );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_titulo' );
		}

		if ( '' !== $legacy_html ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_html', $legacy_html );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_html' );
		}

		if ( '' !== $legacy_links ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_documentos', $legacy_links );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos' );
		}
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_titulo' );
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos_html' );
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_documentos' );
	}

	if ( is_array( $first_archivos ) ) {
		$legacy_title = isset( $first_archivos['title'] ) ? sanitize_text_field( (string) $first_archivos['title'] ) : '';
		$legacy_html  = isset( $first_archivos['html'] ) ? sitio_cero_sanitize_direccion_html( (string) $first_archivos['html'] ) : '';
		$legacy_links = isset( $first_archivos['links'] ) ? sitio_cero_sanitize_aviso_links_textarea( (string) $first_archivos['links'] ) : '';

		if ( '' !== $legacy_title ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_titulo', $legacy_title );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_titulo' );
		}

		if ( '' !== $legacy_html ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_html', $legacy_html );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_html' );
		}

		if ( '' !== $legacy_links ) {
			sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_archivos', $legacy_links );
		} else {
			sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos' );
		}
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_titulo' );
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos_html' );
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_archivos' );
	}

	// Legacy metadata is retained until a separately validated migration.

	$custom_html = '';
	if ( isset( $_POST['sitio_cero_direccion_custom_html'] ) ) {
		$custom_html = sitio_cero_sanitize_direccion_html( wp_unslash( $_POST['sitio_cero_direccion_custom_html'] ) );
	}

	if ( '' !== $custom_html ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_custom_html', $custom_html );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_custom_html' );
	}

	$custom_css = '';
	if ( isset( $_POST['sitio_cero_direccion_custom_css'] ) ) {
		$custom_css = wp_unslash( $_POST['sitio_cero_direccion_custom_css'] );
		if ( ! current_user_can( 'unfiltered_html' ) ) {
			$custom_css = sanitize_textarea_field( $custom_css );
		}

		if ( function_exists( 'sitio_cero_sanitize_tramite_custom_css' ) ) {
			$custom_css = sitio_cero_sanitize_tramite_custom_css( $custom_css );
		} else {
			$custom_css = trim( (string) wp_kses( (string) $custom_css, array() ) );
		}
	}

	if ( '' !== $custom_css ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_custom_css', $custom_css );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_custom_css' );
	}

	$section_titles             = isset( $_POST['sitio_cero_direccion_section_title'] ) && is_array( $_POST['sitio_cero_direccion_section_title'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_title'] )
		: array();
	$section_anchors            = isset( $_POST['sitio_cero_direccion_section_anchor'] ) && is_array( $_POST['sitio_cero_direccion_section_anchor'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_anchor'] )
		: array();
	$section_kickers            = isset( $_POST['sitio_cero_direccion_section_kicker'] ) && is_array( $_POST['sitio_cero_direccion_section_kicker'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_kicker'] )
		: array();
	$section_contents           = isset( $_POST['sitio_cero_direccion_section_content'] ) && is_array( $_POST['sitio_cero_direccion_section_content'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_content'] )
		: array();
	$section_styles             = isset( $_POST['sitio_cero_direccion_section_style'] ) && is_array( $_POST['sitio_cero_direccion_section_style'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_style'] )
		: array();
	$section_buttons_styles     = isset( $_POST['sitio_cero_direccion_section_buttons_style'] ) && is_array( $_POST['sitio_cero_direccion_section_buttons_style'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_buttons_style'] )
		: array();
	$section_button_labels      = isset( $_POST['sitio_cero_direccion_section_button_label'] ) && is_array( $_POST['sitio_cero_direccion_section_button_label'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_button_label'] )
		: array();
	$section_button_urls        = isset( $_POST['sitio_cero_direccion_section_button_url'] ) && is_array( $_POST['sitio_cero_direccion_section_button_url'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_button_url'] )
		: array();
	$section_button_targets     = isset( $_POST['sitio_cero_direccion_section_button_target'] ) && is_array( $_POST['sitio_cero_direccion_section_button_target'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_button_target'] )
		: array();
	$section_accordion_titles   = isset( $_POST['sitio_cero_direccion_section_accordion_title'] ) && is_array( $_POST['sitio_cero_direccion_section_accordion_title'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_accordion_title'] )
		: array();
	$section_accordion_contents = isset( $_POST['sitio_cero_direccion_section_accordion_content'] ) && is_array( $_POST['sitio_cero_direccion_section_accordion_content'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_accordion_content'] )
		: array();
	$section_subtab_titles      = isset( $_POST['sitio_cero_direccion_section_subtab_title'] ) && is_array( $_POST['sitio_cero_direccion_section_subtab_title'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_subtab_title'] )
		: array();
	$section_subtab_contents    = isset( $_POST['sitio_cero_direccion_section_subtab_content'] ) && is_array( $_POST['sitio_cero_direccion_section_subtab_content'] )
		? wp_unslash( $_POST['sitio_cero_direccion_section_subtab_content'] )
		: array();

	$section_total        = max(
		count( $section_titles ),
		count( $section_anchors ),
		count( $section_kickers ),
		count( $section_contents ),
		count( $section_styles ),
		count( $section_buttons_styles )
	);
	$sections             = array();
	$valid_section_styles = array( 'paper', 'soft', 'dark' );
	$valid_button_styles  = array( 'pill', 'card', 'card-dark' );

	for ( $index = 0; $index < $section_total; $index++ ) {
		$section_title   = isset( $section_titles[ $index ] ) ? sanitize_text_field( (string) $section_titles[ $index ] ) : '';
		$section_anchor  = isset( $section_anchors[ $index ] ) ? sanitize_title( ltrim( (string) $section_anchors[ $index ], '#' ) ) : '';
		$section_kicker  = isset( $section_kickers[ $index ] ) ? sanitize_text_field( (string) $section_kickers[ $index ] ) : '';
		$section_content = isset( $section_contents[ $index ] ) ? sitio_cero_sanitize_direccion_html( (string) $section_contents[ $index ] ) : '';

		$section_style = isset( $section_styles[ $index ] ) ? sanitize_key( (string) $section_styles[ $index ] ) : '';
		if ( ! in_array( $section_style, $valid_section_styles, true ) ) {
			$section_style = '';
		}

		$buttons_style = isset( $section_buttons_styles[ $index ] ) ? sanitize_key( (string) $section_buttons_styles[ $index ] ) : '';
		if ( ! in_array( $buttons_style, $valid_button_styles, true ) ) {
			$buttons_style = '';
		}

		$button_labels  = isset( $section_button_labels[ $index ] ) && is_array( $section_button_labels[ $index ] ) ? $section_button_labels[ $index ] : array();
		$button_urls    = isset( $section_button_urls[ $index ] ) && is_array( $section_button_urls[ $index ] ) ? $section_button_urls[ $index ] : array();
		$button_targets = isset( $section_button_targets[ $index ] ) && is_array( $section_button_targets[ $index ] ) ? $section_button_targets[ $index ] : array();
		$buttons        = sitio_cero_collect_participacion_link_items( $button_labels, $button_urls, $button_targets );

		$accordion_titles   = isset( $section_accordion_titles[ $index ] ) && is_array( $section_accordion_titles[ $index ] ) ? $section_accordion_titles[ $index ] : array();
		$accordion_contents = isset( $section_accordion_contents[ $index ] ) && is_array( $section_accordion_contents[ $index ] ) ? $section_accordion_contents[ $index ] : array();
		$accordion_total    = max( count( $accordion_titles ), count( $accordion_contents ) );
		$accordions         = array();

		for ( $accordion_index = 0; $accordion_index < $accordion_total; $accordion_index++ ) {
			$accordion_title   = isset( $accordion_titles[ $accordion_index ] ) ? sanitize_text_field( (string) $accordion_titles[ $accordion_index ] ) : '';
			$accordion_content = isset( $accordion_contents[ $accordion_index ] ) ? sitio_cero_sanitize_direccion_html( (string) $accordion_contents[ $accordion_index ] ) : '';

			if ( '' === $accordion_title && '' === trim( (string) wp_strip_all_tags( $accordion_content ) ) ) {
				continue;
			}

			$accordions[] = array(
				'title'   => $accordion_title,
				'content' => $accordion_content,
			);
		}

		$subtab_titles   = isset( $section_subtab_titles[ $index ] ) && is_array( $section_subtab_titles[ $index ] ) ? $section_subtab_titles[ $index ] : array();
		$subtab_contents = isset( $section_subtab_contents[ $index ] ) && is_array( $section_subtab_contents[ $index ] ) ? $section_subtab_contents[ $index ] : array();
		$subtab_total    = max( count( $subtab_titles ), count( $subtab_contents ) );
		$subtabs         = array();

		for ( $subtab_index = 0; $subtab_index < $subtab_total; $subtab_index++ ) {
			$subtab_title   = isset( $subtab_titles[ $subtab_index ] ) ? sanitize_text_field( (string) $subtab_titles[ $subtab_index ] ) : '';
			$subtab_content = isset( $subtab_contents[ $subtab_index ] ) ? sitio_cero_sanitize_direccion_html( (string) $subtab_contents[ $subtab_index ] ) : '';

			if ( '' === $subtab_title && '' === trim( (string) wp_strip_all_tags( $subtab_content ) ) ) {
				continue;
			}

			$subtabs[] = array(
				'title'   => $subtab_title,
				'content' => $subtab_content,
			);
		}

		if (
			'' === $section_title
			&& '' === $section_kicker
			&& '' === trim( (string) wp_strip_all_tags( $section_content ) )
			&& empty( $buttons )
			&& empty( $accordions )
			&& empty( $subtabs )
		) {
			continue;
		}

		$sections[] = array(
			'title'         => $section_title,
			'anchor'        => $section_anchor,
			'kicker'        => $section_kicker,
			'content'       => $section_content,
			'style'         => $section_style,
			'buttons_style' => $buttons_style,
			'buttons'       => $buttons,
			'accordions'    => $accordions,
			'subtabs'       => $subtabs,
		);
	}

	if ( ! empty( $sections ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_direccion_sections', $sections );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_direccion_sections' );
	}
}
add_action( 'save_post_direccion_municipal', 'sitio_cero_save_direccion_municipal_meta' );

function sitio_cero_save_noticia_gallery_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$gallery_ids = array();
	if ( isset( $_POST['sitio_cero_noticia_gallery_ids'] ) ) {
		$raw_gallery_ids = wp_unslash( $_POST['sitio_cero_noticia_gallery_ids'] );
		$gallery_ids     = array_values(
			array_filter(
				sitio_cero_sanitize_attachment_ids_list( $raw_gallery_ids ),
				static function ( $id ) {
					return sitio_cero_attachment_can_be_associated( $id, 'image' );
				}
			)
		);
	}

	if ( ! empty( $gallery_ids ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_noticia_gallery_ids', implode( ',', $gallery_ids ) );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_noticia_gallery_ids' );
	}
}
add_action( 'save_post_noticia', 'sitio_cero_save_noticia_gallery_meta' );

function sitio_cero_save_aviso_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$image_url = '';
	if ( isset( $_POST['sitio_cero_aviso_image_url'] ) ) {
		$image_url = esc_url_raw( wp_unslash( $_POST['sitio_cero_aviso_image_url'] ) );
	}

	if ( '' !== $image_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_image_url', $image_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_image_url' );
	}

	$parrafos = '';
	if ( isset( $_POST['sitio_cero_aviso_parrafos'] ) ) {
		$parrafos = wp_unslash( $_POST['sitio_cero_aviso_parrafos'] );
		if ( current_user_can( 'unfiltered_html' ) ) {
			$parrafos = preg_replace( '/<\/?script[^>]*>/i', '', (string) $parrafos );
			$parrafos = preg_replace( '/\s+on[a-z]+\s*=\s*([\'"]).*?\1/i', '', (string) $parrafos );
			$parrafos = trim( (string) $parrafos );
		} else {
			$parrafos = sanitize_textarea_field( (string) $parrafos );
		}
	}

	if ( '' !== $parrafos ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_parrafos', $parrafos );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_parrafos' );
	}

	$documentos = '';
	if ( isset( $_POST['sitio_cero_aviso_documentos'] ) ) {
		$documentos = sitio_cero_sanitize_aviso_links_textarea( wp_unslash( $_POST['sitio_cero_aviso_documentos'] ) );
	}

	if ( '' !== $documentos ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_documentos', $documentos );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_documentos' );
	}

	$archivos = '';
	if ( isset( $_POST['sitio_cero_aviso_archivos'] ) ) {
		$archivos = sitio_cero_sanitize_aviso_links_textarea( wp_unslash( $_POST['sitio_cero_aviso_archivos'] ) );
	}

	if ( '' !== $archivos ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_archivos', $archivos );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_archivos' );
	}
}
add_action( 'save_post_aviso', 'sitio_cero_save_aviso_meta' );

function sitio_cero_save_aviso_grilla_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$image_url = '';
	if ( isset( $_POST['sitio_cero_aviso_grilla_image_url'] ) ) {
		$image_url = esc_url_raw( wp_unslash( $_POST['sitio_cero_aviso_grilla_image_url'] ) );
	}

	if ( '' !== $image_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_image_url', $image_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_image_url' );
	}

	$hover_image_url = '';
	if ( isset( $_POST['sitio_cero_aviso_grilla_hover_image_url'] ) ) {
		$hover_image_url = esc_url_raw( wp_unslash( $_POST['sitio_cero_aviso_grilla_hover_image_url'] ) );
	}

	if ( '' !== $hover_image_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_hover_image_url', $hover_image_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_hover_image_url' );
	}

	$target_url = '';
	if ( isset( $_POST['sitio_cero_aviso_grilla_target_url'] ) ) {
		$target_url = esc_url_raw( wp_unslash( $_POST['sitio_cero_aviso_grilla_target_url'] ) );
	}

	if ( '' !== $target_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_target_url', $target_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_aviso_grilla_target_url' );
	}
}
add_action( 'save_post_aviso_grilla', 'sitio_cero_save_aviso_grilla_meta' );

function sitio_cero_save_menu_item_icon_field( $menu_id, $menu_item_db_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $menu_item_db_id ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$has_custom = isset( $_POST['menu-item-sitio-cero-icon-custom'] ) && is_array( $_POST['menu-item-sitio-cero-icon-custom'] ) && array_key_exists( $menu_item_db_id, $_POST['menu-item-sitio-cero-icon-custom'] );
	$has_google = isset( $_POST['menu-item-sitio-cero-icon-google'] ) && is_array( $_POST['menu-item-sitio-cero-icon-google'] ) && array_key_exists( $menu_item_db_id, $_POST['menu-item-sitio-cero-icon-google'] );
	if ( ! $has_custom && ! $has_google ) {
		return;
	}

	$custom_icon_value = '';
	if ( isset( $_POST['menu-item-sitio-cero-icon-custom'] ) ) {
		$raw_custom_icons = wp_unslash( $_POST['menu-item-sitio-cero-icon-custom'] );
		if ( is_array( $raw_custom_icons ) && isset( $raw_custom_icons[ $menu_item_db_id ] ) ) {
			$custom_icon_value = sanitize_text_field( $raw_custom_icons[ $menu_item_db_id ] );
			$custom_icon_value = trim( $custom_icon_value );
		}
	}

	if ( '' !== $custom_icon_value ) {
		update_post_meta( $menu_item_db_id, '_sitio_cero_menu_icon', $custom_icon_value );
		return;
	}

	$google_icon_value = '';
	if ( isset( $_POST['menu-item-sitio-cero-icon-google'] ) ) {
		$raw_google_icons = wp_unslash( $_POST['menu-item-sitio-cero-icon-google'] );
		if ( is_array( $raw_google_icons ) && isset( $raw_google_icons[ $menu_item_db_id ] ) ) {
			$google_icon_value = sitio_cero_sanitize_google_menu_icon_name( $raw_google_icons[ $menu_item_db_id ] );
		}
	}

	if ( '' !== $google_icon_value ) {
		update_post_meta( $menu_item_db_id, '_sitio_cero_menu_icon', 'google:' . $google_icon_value );
		return;
	}

	$stored = (string) get_post_meta( $menu_item_db_id, '_sitio_cero_menu_icon', true );
	if ( ( ! $has_google && 0 === strpos( $stored, 'google:' ) ) || ( ! $has_custom && 0 !== strpos( $stored, 'google:' ) ) ) {
		return;
	}

	delete_post_meta( $menu_item_db_id, '_sitio_cero_menu_icon' );
}
add_action( 'wp_update_nav_menu_item', 'sitio_cero_save_menu_item_icon_field', 10, 2 );

function sitio_cero_save_menu_item_submenu_field( $menu_id, $menu_item_db_id ) {
	if ( ! isset( $_POST['menu-item-sitio-cero-parent-action'][ $menu_item_db_id ] )
		|| ! current_user_can( 'edit_theme_options' )
		|| ! sitio_cero_validate_editor_request( __FUNCTION__, $menu_item_db_id ) ) {
		return;
	}

	$mode = wp_unslash( $_POST['menu-item-sitio-cero-parent-action'][ $menu_item_db_id ] );
	if ( 'submenu' === $mode ) {
		update_post_meta( $menu_item_db_id, '_sitio_cero_menu_parent_action', $mode );
	} elseif ( 'auto' === $mode ) {
		delete_post_meta( $menu_item_db_id, '_sitio_cero_menu_parent_action' );
	}
}
add_action( 'wp_update_nav_menu_item', 'sitio_cero_save_menu_item_submenu_field', 10, 2 );

function sitio_cero_save_concurso_publico_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$estado = 'activo';
	if ( isset( $_POST['sitio_cero_concurso_estado'] ) ) {
		$estado_input = sanitize_text_field( wp_unslash( $_POST['sitio_cero_concurso_estado'] ) );
		if ( 'inactivo' === $estado_input ) {
			$estado = 'inactivo';
		}
	}
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_concurso_estado', $estado );

	$docs_input = array();
	if ( isset( $_POST['sitio_cero_concurso_documentos'] ) && is_array( $_POST['sitio_cero_concurso_documentos'] ) ) {
		$docs_input = $_POST['sitio_cero_concurso_documentos'];
	}

	$docs = array();
	foreach ( $docs_input as $doc ) {
		if ( ! is_array( $doc ) ) {
			continue;
		}
		$doc_id = isset( $doc['id'] ) ? absint( $doc['id'] ) : 0;
		if ( $doc_id <= 0 || ! sitio_cero_attachment_can_be_associated( $doc_id, 'document' ) ) {
			continue;
		}
		$label  = isset( $doc['label'] ) ? sanitize_text_field( wp_unslash( $doc['label'] ) ) : '';
		$docs[] = array(
			'id'    => $doc_id,
			'label' => $label,
		);
	}

	if ( ! empty( $docs ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_concurso_documentos', $docs );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_concurso_documentos' );
	}
}
add_action( 'save_post_concurso_publico', 'sitio_cero_save_concurso_publico_meta' );

function sitio_cero_save_lamina_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$cta_text = '';
	if ( isset( $_POST['sitio_cero_hero_cta_text'] ) ) {
		$cta_text = sanitize_text_field( wp_unslash( $_POST['sitio_cero_hero_cta_text'] ) );
	}

	$cta_url = '';
	if ( isset( $_POST['sitio_cero_hero_cta_url'] ) ) {
		$cta_url = esc_url_raw( wp_unslash( $_POST['sitio_cero_hero_cta_url'] ) );
	}

	if ( '' !== $cta_text ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_hero_cta_text', $cta_text );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_hero_cta_text' );
	}

	if ( '' !== $cta_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_hero_cta_url', $cta_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_hero_cta_url' );
	}
}
add_action( 'save_post_lamina_hero', 'sitio_cero_save_lamina_meta' );

function sitio_cero_add_clone_lamina_action( $actions, $post ) {
	if ( ! $post instanceof WP_Post ) {
		return $actions;
	}

	if ( 'lamina_hero' !== $post->post_type ) {
		return $actions;
	}

	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}

	$clone_url = add_query_arg(
		array(
			'action' => 'sitio_cero_clone_lamina',
			'post'   => $post->ID,
		),
		admin_url( 'admin.php' )
	);

	$clone_url                   = wp_nonce_url( $clone_url, 'sitio_cero_clone_lamina_' . $post->ID );
	$actions['sitio_cero_clone'] = '<a href="' . esc_url( $clone_url ) . '">' . esc_html__( 'Clonar', 'sitio-cero' ) . '</a>';

	return $actions;
}
add_filter( 'post_row_actions', 'sitio_cero_add_clone_lamina_action', 10, 2 );

function sitio_cero_handle_clone_lamina_action() {
	if ( ! isset( $_GET['post'] ) || ! is_string( $_GET['post'] ) || ! ctype_digit( wp_unslash( $_GET['post'] ) ) ) {
		wp_die( esc_html__( 'No se recibio una lamina para clonar.', 'sitio-cero' ), '', array( 'response' => 400 ) );
	}

	$source_post_id = absint( wp_unslash( $_GET['post'] ) );
	if ( ! $source_post_id ) {
		wp_die( esc_html__( 'ID de lamina invalido.', 'sitio-cero' ), '', array( 'response' => 400 ) );
	}

	if ( ! current_user_can( 'edit_post', $source_post_id ) || ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'No tienes permisos para clonar esta lamina.', 'sitio-cero' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'sitio_cero_clone_lamina_' . $source_post_id );

	$source_post = get_post( $source_post_id );
	if ( ! $source_post instanceof WP_Post || 'lamina_hero' !== $source_post->post_type ) {
		wp_die( esc_html__( 'La lamina origen no existe.', 'sitio-cero' ), '', array( 'response' => 404 ) );
	}

	$clone_post_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'lamina_hero',
				'post_status'  => 'draft',
				'post_title'   => sprintf( /* translators: %s: original slide title. */ __( 'Copia de %s', 'sitio-cero' ), $source_post->post_title ),
				'post_content' => $source_post->post_content,
				'post_excerpt' => $source_post->post_excerpt,
				'menu_order'   => $source_post->menu_order,
				'post_author'  => get_current_user_id(),
			)
		),
		true
	);

	if ( is_wp_error( $clone_post_id ) || ! $clone_post_id ) {
		wp_die( esc_html__( 'No se pudo clonar la lamina.', 'sitio-cero' ), '', array( 'response' => 500 ) );
	}

	$source_meta        = get_post_meta( $source_post_id );
	$excluded_meta_keys = array( '_edit_lock', '_edit_last' );

	foreach ( $source_meta as $meta_key => $meta_values ) {
		if ( in_array( $meta_key, $excluded_meta_keys, true ) ) {
			continue;
		}

		if ( ! is_array( $meta_values ) ) {
			continue;
		}

		foreach ( $meta_values as $meta_value ) {
			add_post_meta( $clone_post_id, $meta_key, wp_slash( maybe_unserialize( $meta_value ) ) );
		}
	}

	$taxonomies = get_object_taxonomies( 'lamina_hero' );
	foreach ( $taxonomies as $taxonomy ) {
		$term_ids = wp_get_object_terms( $source_post_id, $taxonomy, array( 'fields' => 'ids' ) );
		if ( is_wp_error( $term_ids ) ) {
			continue;
		}

		wp_set_object_terms( $clone_post_id, $term_ids, $taxonomy );
	}

	$redirect_url = add_query_arg(
		array(
			'post'   => $clone_post_id,
			'action' => 'edit',
			'cloned' => '1',
		),
		admin_url( 'post.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_action_sitio_cero_clone_lamina', 'sitio_cero_handle_clone_lamina_action' );

function sitio_cero_show_clone_lamina_notice() {
	if ( ! is_admin() ) {
		return;
	}

	if ( ! isset( $_GET['cloned'] ) || ! is_string( $_GET['cloned'] ) || '1' !== wp_unslash( $_GET['cloned'] ) ) {
		return;
	}

	if ( ! isset( $_GET['post'] ) || ! is_string( $_GET['post'] ) || ! ctype_digit( wp_unslash( $_GET['post'] ) ) ) {
		return;
	}

	$post_id = absint( wp_unslash( $_GET['post'] ) );
	if ( ! $post_id || 'lamina_hero' !== get_post_type( $post_id ) ) {
		return;
	}

	echo '<div class="notice notice-success is-dismissible"><p>';
	echo esc_html__( 'Lamina clonada correctamente. Ya puedes editar la copia.', 'sitio-cero' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'sitio_cero_show_clone_lamina_notice' );

function sitio_cero_save_seo_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$seo_title = '';
	if ( isset( $_POST['sitio_cero_seo_title'] ) ) {
		$seo_title = sanitize_text_field( wp_unslash( $_POST['sitio_cero_seo_title'] ) );
	}

	if ( '' !== trim( $seo_title ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_seo_title', $seo_title );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_seo_title' );
	}

	$seo_description = '';
	if ( isset( $_POST['sitio_cero_seo_description'] ) ) {
		$seo_description = sanitize_textarea_field( wp_unslash( $_POST['sitio_cero_seo_description'] ) );
	}

	if ( '' !== trim( $seo_description ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_seo_description', $seo_description );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_seo_description' );
	}
}
add_action( 'save_post', 'sitio_cero_save_seo_meta' );

function sitio_cero_save_plan_regulador_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$subtitle = isset( $_POST['sitio_cero_plan_regulador_subtitulo'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_plan_regulador_subtitulo'] ) )
		: '';
	$lead     = isset( $_POST['sitio_cero_plan_regulador_bajada'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_plan_regulador_bajada'] ) )
		: '';
	$cta_text = isset( $_POST['sitio_cero_plan_regulador_cta_texto'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_plan_regulador_cta_texto'] ) )
		: '';
	$cta_url  = isset( $_POST['sitio_cero_plan_regulador_cta_url'] )
		? esc_url_raw( wp_unslash( $_POST['sitio_cero_plan_regulador_cta_url'] ) )
		: '';

	if ( '' !== $subtitle ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_subtitulo', $subtitle );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_subtitulo' );
	}

	if ( '' !== $lead ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_bajada', $lead );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_bajada' );
	}

	if ( '' !== $cta_text ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_cta_texto', $cta_text );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_cta_texto' );
	}

	if ( '' !== $cta_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_cta_url', $cta_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_cta_url' );
	}

	$group_titles         = isset( $_POST['sitio_cero_plan_regulador_group_title'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_title'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_title'] )
		: array();
	$group_years          = isset( $_POST['sitio_cero_plan_regulador_group_year'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_year'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_year'] )
		: array();
	$group_categories     = isset( $_POST['sitio_cero_plan_regulador_group_category'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_category'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_category'] )
		: array();
	$group_descriptions   = isset( $_POST['sitio_cero_plan_regulador_group_description'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_description'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_description'] )
		: array();
	$group_visual_columns = isset( $_POST['sitio_cero_plan_regulador_group_visual_column'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_visual_column'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_visual_column'] )
		: array();
	$group_manual_orders  = isset( $_POST['sitio_cero_plan_regulador_group_manual_order'] ) && is_array( $_POST['sitio_cero_plan_regulador_group_manual_order'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_group_manual_order'] )
		: array();

	$document_titles   = isset( $_POST['sitio_cero_plan_regulador_document_title'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_title'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_title'] )
		: array();
	$document_urls     = isset( $_POST['sitio_cero_plan_regulador_document_url'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_url'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_url'] )
		: array();
	$document_types    = isset( $_POST['sitio_cero_plan_regulador_document_type'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_type'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_type'] )
		: array();
	$document_dates    = isset( $_POST['sitio_cero_plan_regulador_document_date'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_date'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_date'] )
		: array();
	$document_labels   = isset( $_POST['sitio_cero_plan_regulador_document_label'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_label'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_label'] )
		: array();
	$document_featured = isset( $_POST['sitio_cero_plan_regulador_document_featured'] ) && is_array( $_POST['sitio_cero_plan_regulador_document_featured'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_document_featured'] )
		: array();

	$document_titles   = array_values( $document_titles );
	$document_urls     = array_values( $document_urls );
	$document_types    = array_values( $document_types );
	$document_dates    = array_values( $document_dates );
	$document_labels   = array_values( $document_labels );
	$document_featured = array_values( $document_featured );

	$group_total = max(
		count( $group_titles ),
		count( $group_years ),
		count( $group_categories ),
		count( $group_descriptions ),
		count( $group_visual_columns ),
		count( $group_manual_orders )
	);
	$groups      = array();

	for ( $group_index = 0; $group_index < $group_total; $group_index++ ) {
		$group_title         = isset( $group_titles[ $group_index ] ) ? sanitize_text_field( (string) $group_titles[ $group_index ] ) : '';
		$group_year          = isset( $group_years[ $group_index ] ) ? sanitize_text_field( (string) $group_years[ $group_index ] ) : '';
		$group_category      = isset( $group_categories[ $group_index ] ) ? sanitize_key( (string) $group_categories[ $group_index ] ) : '';
		$group_description   = isset( $group_descriptions[ $group_index ] ) ? sanitize_textarea_field( (string) $group_descriptions[ $group_index ] ) : '';
		$group_visual_column = isset( $group_visual_columns[ $group_index ] ) ? sanitize_key( (string) $group_visual_columns[ $group_index ] ) : 'right';
		if ( ! in_array( $group_visual_column, array( 'left', 'right' ), true ) ) {
			$group_visual_column = 'right';
		}
		$group_manual_order = isset( $group_manual_orders[ $group_index ] ) && '' !== trim( (string) $group_manual_orders[ $group_index ] )
			? absint( $group_manual_orders[ $group_index ] )
			: absint( $group_index );

		$group_document_titles   = isset( $document_titles[ $group_index ] ) && is_array( $document_titles[ $group_index ] ) ? $document_titles[ $group_index ] : array();
		$group_document_urls     = isset( $document_urls[ $group_index ] ) && is_array( $document_urls[ $group_index ] ) ? $document_urls[ $group_index ] : array();
		$group_document_types    = isset( $document_types[ $group_index ] ) && is_array( $document_types[ $group_index ] ) ? $document_types[ $group_index ] : array();
		$group_document_dates    = isset( $document_dates[ $group_index ] ) && is_array( $document_dates[ $group_index ] ) ? $document_dates[ $group_index ] : array();
		$group_document_labels   = isset( $document_labels[ $group_index ] ) && is_array( $document_labels[ $group_index ] ) ? $document_labels[ $group_index ] : array();
		$group_document_featured = isset( $document_featured[ $group_index ] ) && is_array( $document_featured[ $group_index ] ) ? $document_featured[ $group_index ] : array();

		$document_total = max(
			count( $group_document_titles ),
			count( $group_document_urls ),
			count( $group_document_types ),
			count( $group_document_dates ),
			count( $group_document_labels ),
			count( $group_document_featured )
		);

		$documents = array();

		for ( $document_index = 0; $document_index < $document_total; $document_index++ ) {
			$title    = isset( $group_document_titles[ $document_index ] ) ? sanitize_text_field( (string) $group_document_titles[ $document_index ] ) : '';
			$url      = isset( $group_document_urls[ $document_index ] ) ? esc_url_raw( (string) $group_document_urls[ $document_index ] ) : '';
			$type     = isset( $group_document_types[ $document_index ] ) ? sanitize_key( (string) $group_document_types[ $document_index ] ) : '';
			$date     = isset( $group_document_dates[ $document_index ] ) ? sanitize_text_field( (string) $group_document_dates[ $document_index ] ) : '';
			$label    = isset( $group_document_labels[ $document_index ] ) ? sanitize_text_field( (string) $group_document_labels[ $document_index ] ) : '';
			$featured = isset( $group_document_featured[ $document_index ] ) && '1' === (string) $group_document_featured[ $document_index ] ? '1' : '';

			if ( '' === $title && '' === $url ) {
				continue;
			}

			$documents[] = array(
				'title'    => $title,
				'url'      => $url,
				'type'     => $type,
				'date'     => $date,
				'label'    => $label,
				'featured' => $featured,
			);
		}

		if ( '' === $group_title && empty( $documents ) ) {
			continue;
		}

		$groups[] = array(
			'title'         => $group_title,
			'year'          => $group_year,
			'category'      => $group_category,
			'description'   => $group_description,
			'visual_column' => $group_visual_column,
			'manual_order'  => $group_manual_order,
			'documents'     => $documents,
		);
	}

	$groups = sitio_cero_sanitize_plan_regulador_document_groups( $groups );

	if ( ! empty( $groups ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_document_groups', $groups );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_document_groups' );
	}

	$section_titles   = isset( $_POST['sitio_cero_plan_regulador_section_title'] ) && is_array( $_POST['sitio_cero_plan_regulador_section_title'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_section_title'] )
		: array();
	$section_contents = isset( $_POST['sitio_cero_plan_regulador_section_content'] ) && is_array( $_POST['sitio_cero_plan_regulador_section_content'] )
		? wp_unslash( $_POST['sitio_cero_plan_regulador_section_content'] )
		: array();

	$section_total = max( count( $section_titles ), count( $section_contents ) );
	$sections      = array();

	for ( $section_index = 0; $section_index < $section_total; $section_index++ ) {
		$section_title   = isset( $section_titles[ $section_index ] ) ? sanitize_text_field( (string) $section_titles[ $section_index ] ) : '';
		$section_content = isset( $section_contents[ $section_index ] )
			? sitio_cero_sanitize_direccion_html( (string) $section_contents[ $section_index ] )
			: '';

		if ( '' === $section_title && '' === trim( (string) wp_strip_all_tags( $section_content ) ) ) {
			continue;
		}

		$sections[] = array(
			'title'   => $section_title,
			'content' => $section_content,
		);
	}

	if ( ! empty( $sections ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_sections', $sections );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_sections' );
	}

	$custom_html = '';
	if ( isset( $_POST['sitio_cero_plan_regulador_custom_html'] ) ) {
		$custom_html = sitio_cero_sanitize_direccion_html( wp_unslash( $_POST['sitio_cero_plan_regulador_custom_html'] ) );
	}

	if ( '' !== $custom_html ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_custom_html', $custom_html );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_custom_html' );
	}

	$custom_css = '';
	if ( isset( $_POST['sitio_cero_plan_regulador_custom_css'] ) ) {
		$custom_css = wp_unslash( $_POST['sitio_cero_plan_regulador_custom_css'] );
		if ( ! current_user_can( 'unfiltered_html' ) ) {
			$custom_css = sanitize_textarea_field( $custom_css );
		}

		if ( function_exists( 'sitio_cero_sanitize_tramite_custom_css' ) ) {
			$custom_css = sitio_cero_sanitize_tramite_custom_css( $custom_css );
		} else {
			$custom_css = trim( (string) wp_kses( (string) $custom_css, array() ) );
		}
	}

	if ( '' !== $custom_css ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_plan_regulador_custom_css', $custom_css );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_plan_regulador_custom_css' );
	}
}
add_action( 'save_post_plan_regulador', 'sitio_cero_save_plan_regulador_meta' );

/**
 * Save the submitted Agenda y Canales fields after validating the editor request.
 *
 * @param int $post_id Agenda y Canales post ID.
 */
function sitio_cero_save_agenda_canal_meta( $post_id ) {
	if ( ! sitio_cero_validate_editor_request( __FUNCTION__, $post_id ) ) {
		return;
	}

	$is_active = isset( $_POST['sitio_cero_agenda_canal_active'] ) && '1' === sanitize_text_field( (string) wp_unslash( $_POST['sitio_cero_agenda_canal_active'] ) );
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_active', $is_active ? '1' : '0' );

	$block_title = isset( $_POST['sitio_cero_agenda_canal_block_title'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_agenda_canal_block_title'] ) )
		: '';
	if ( '' !== $block_title ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_block_title', $block_title );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_agenda_canal_block_title' );
	}

	$block_description = isset( $_POST['sitio_cero_agenda_canal_block_description'] )
		? sanitize_textarea_field( wp_unslash( $_POST['sitio_cero_agenda_canal_block_description'] ) )
		: '';
	if ( '' !== $block_description ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_block_description', $block_description );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_agenda_canal_block_description' );
	}

	$channels_raw = isset( $_POST['sitio_cero_agenda_canal_channels'] ) ? wp_unslash( $_POST['sitio_cero_agenda_canal_channels'] ) : array();
	if ( ! is_array( $channels_raw ) ) {
		$channels_raw = array();
	}
	$channels = sitio_cero_sanitize_agenda_channels_rows( $channels_raw );
	if ( ! empty( $channels ) ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_channels', $channels );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_agenda_canal_channels' );
	}

	$cta_label = isset( $_POST['sitio_cero_agenda_canal_cta_label'] )
		? sanitize_text_field( wp_unslash( $_POST['sitio_cero_agenda_canal_cta_label'] ) )
		: '';
	if ( '' !== $cta_label ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_cta_label', $cta_label );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_agenda_canal_cta_label' );
	}

	$cta_url = isset( $_POST['sitio_cero_agenda_canal_cta_url'] )
		? esc_url_raw( wp_unslash( $_POST['sitio_cero_agenda_canal_cta_url'] ) )
		: '';
	if ( '' !== $cta_url ) {
		sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_cta_url', $cta_url );
	} else {
		sitio_cero_delete_submitted_meta( $post_id, 'sitio_cero_agenda_canal_cta_url' );
	}

	$cta_target = isset( $_POST['sitio_cero_agenda_canal_cta_target'] )
		? sanitize_key( wp_unslash( $_POST['sitio_cero_agenda_canal_cta_target'] ) )
		: '_self';
	if ( '_blank' !== $cta_target ) {
		$cta_target = '_self';
	}
	sitio_cero_update_submitted_meta( $post_id, 'sitio_cero_agenda_canal_cta_target', $cta_target );
}
add_action( 'save_post_agenda_canal', 'sitio_cero_save_agenda_canal_meta' );
