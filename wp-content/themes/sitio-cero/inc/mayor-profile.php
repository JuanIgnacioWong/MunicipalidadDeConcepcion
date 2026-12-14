<?php
/**
 * Presentation helpers for the mayor's existing editorial content.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Separate the biography from the opening quotation without changing stored text.
 *
 * The existing editor keeps a single HTML field. An explicit blockquote or the
 * first paragraph beginning with an opening quote marks the mayor's message.
 * Unrecognized content stays intact in the biography rather than being omitted.
 *
 * @param string $html Formatted editorial HTML; escape on output.
 * @return array{biography: string, message: string} Original HTML sections.
 */
function sitio_cero_split_mayor_profile_content( $html ) {
	$parts = array(
		'biography' => $html,
		'message'   => '',
	);

	// Only split complete top-level elements; nested markup must remain intact.
	$tokens = preg_split( '/(<\/?(?:p|div|section|article|ul|ol|li|blockquote|h[1-6])\b[^>]*>)/i', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_OFFSET_CAPTURE );
	$depth  = 0;
	foreach ( $tokens as $token ) {
		$markup = $token[0];
		if ( ! preg_match( '/^<(\/)?(p|div|section|article|ul|ol|li|blockquote|h[1-6])\b/i', $markup, $tag ) ) {
			continue;
		}
		if ( ! empty( $tag[1] ) ) {
			$depth = max( 0, $depth - 1 );
			continue;
		}

		$remainder = substr( $html, $token[1] + strlen( $markup ) );
		$is_quote  = 'blockquote' === strtolower( $tag[2] );
		if ( 'p' === strtolower( $tag[2] ) ) {
			$is_quote = 1 === preg_match( '/^\s*(?:<(?:strong|em|b|i|span|a)\b[^>]*>\s*)*(?:[“«"]|&(?:ldquo|laquo|quot);|&#(?:8220|171|34);|&#x(?:201c|ab|22);)/iu', $remainder );
		}
		if ( 0 === $depth && $is_quote ) {
			$parts['biography'] = substr( $html, 0, $token[1] );
			$parts['message']   = substr( $html, $token[1] );
			break;
		}
		++$depth;
	}

	return $parts;
}
