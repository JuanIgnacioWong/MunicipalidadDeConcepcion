<?php
/**
 * Presentation of the existing municipal council collection.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Validate a configured social URL against the selected service.
 *
 * @param string $network Social field key.
 * @param mixed  $value   Configured URL or WhatsApp number.
 * @return string Safe service URL, or an empty string.
 */
function sitio_cero_council_social_url( $network, $value ) {
	$hosts = array(
		'facebook'  => array( 'facebook.com', 'www.facebook.com', 'm.facebook.com', 'fb.com' ),
		'instagram' => array( 'instagram.com', 'www.instagram.com' ),
		'x'         => array( 'x.com', 'www.x.com', 'twitter.com', 'www.twitter.com', 'mobile.twitter.com' ),
		'whatsapp'  => array( 'wa.me', 'api.whatsapp.com', 'web.whatsapp.com' ),
	);
	if ( ! isset( $hosts[ $network ] ) || ! is_string( $value ) ) {
		return '';
	}
	if ( 'whatsapp' === $network && function_exists( 'sitio_cero_normalize_whatsapp_url' ) ) {
		$value = sitio_cero_normalize_whatsapp_url( $value );
	}
	$url   = esc_url_raw( trim( $value ), array( 'http', 'https' ) );
	$parts = wp_parse_url( $url );
	if ( ! is_array( $parts ) || ! isset( $parts['scheme'], $parts['host'], $parts['path'] ) ) {
		return '';
	}
	if ( ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) || ! in_array( strtolower( $parts['host'] ), $hosts[ $network ], true ) ) {
		return '';
	}
	if ( isset( $parts['user'] ) || isset( $parts['pass'] ) || '' === trim( $parts['path'], '/' ) ) {
		return '';
	}
	return $url;
}

/**
 * Derive initials from the given name and first surname when available.
 *
 * @param string $name Name without the affiliation suffix.
 * @return string One or two initials.
 */
function sitio_cero_council_initials( $name ) {
	$words = preg_split( '/\s+/u', trim( $name ), -1, PREG_SPLIT_NO_EMPTY );
	$words = array_values( array_filter( $words, static fn( $word ) => ! in_array( strtolower( $word ), array( 'de', 'del', 'la', 'las', 'los', 'y' ), true ) ) );
	$count = count( $words );
	if ( 0 === $count ) {
		return '';
	}
	$selected = array( $words[0] );
	if ( 1 < $count ) {
		$selected[] = $words[ 3 <= $count ? $count - 2 : 1 ];
	}
	$initials = '';
	foreach ( $selected as $word ) {
		if ( preg_match( '/^./u', $word, $letter ) ) {
			$initials .= $letter[0];
		}
	}
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $initials, 'UTF-8' ) : strtoupper( $initials );
}

/**
 * Prepare named records without modifying or reordering their stored values.
 *
 * A shared attachment is ambiguous, so every affected card uses initials until
 * the editor assigns a distinct portrait from the Media Library.
 *
 * @param mixed $members Existing municipal council metadata.
 * @return array List of normalized presentation records.
 */
function sitio_cero_prepare_council_members( $members ) {
	$prepared = array();
	$images   = array();
	if ( ! is_array( $members ) ) {
		return $prepared;
	}
	foreach ( $members as $member ) {
		if ( ! is_array( $member ) || ! isset( $member['name'] ) || ! is_string( $member['name'] ) ) {
			continue;
		}
		$name = trim( sanitize_text_field( $member['name'] ) );
		if ( '' === $name || 'Nombre por definir' === $name ) {
			continue;
		}
		$affiliation = '';
		if ( preg_match( '/^(.+?)\s*\(([^()]+)\)\s*$/u', $name, $match ) ) {
			$name        = trim( $match[1] );
			$affiliation = trim( $match[2] );
		}
		$email = isset( $member['email'] ) && is_string( $member['email'] ) ? trim( $member['email'] ) : '';
		$image = isset( $member['image_url'] ) && is_string( $member['image_url'] ) ? esc_url_raw( $member['image_url'] ) : '';
		$id    = '' !== $image ? attachment_url_to_postid( $image ) : 0;
		$id    = $id && wp_attachment_is_image( $id ) ? $id : 0;
		if ( $id ) {
			$images[ $id ] = ( $images[ $id ] ?? 0 ) + 1;
		}
		$socials = array();
		foreach ( array( 'facebook', 'instagram', 'x', 'whatsapp' ) as $network ) {
			$url = sitio_cero_council_social_url( $network, $member[ $network ] ?? '' );
			if ( '' !== $url ) {
				$socials[ $network ] = $url;
			}
		}
		$prepared[] = array(
			'name'               => $name,
			'affiliation'        => $affiliation,
			'email'              => is_email( $email ) ? $email : '',
			'attachment_id'      => $id,
			'initials'           => sitio_cero_council_initials( $name ),
			'socials'            => $socials,
			'portrait_confirmed' => false,
		);
	}
	foreach ( $prepared as &$member ) {
		$id                           = $member['attachment_id'];
		$member['portrait_confirmed'] = $id && 1 === $images[ $id ];
	}
	unset( $member );
	return $prepared;
}
