<?php
/**
 * Fixed SVG artwork; editable values only select an allowed identifier.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$icon = is_string( $args['icon'] ?? null ) ? $args['icon'] : 'link';
?>
<span class="participation-quicklinks__icon" aria-hidden="true">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
		<?php if ( 'folder' === $icon ) : ?>
			<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10H3Z"/><path d="M3 10h18"/>
		<?php elseif ( 'document' === $icon ) : ?>
			<path d="M14 3H5v18h14V8Z"/><path d="M14 3v5h5M8 12h8M8 16h8"/>
		<?php elseif ( 'form' === $icon ) : ?>
			<path d="M5 3h14v18H5Z"/><path d="m8 12 3 3 5-6M8 6h4"/>
		<?php elseif ( 'screen' === $icon ) : ?>
			<rect x="3" y="4" width="18" height="13" rx="1.5"/><path d="M12 17v4M8 21h8"/>
		<?php elseif ( 'globe' === $icon ) : ?>
			<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>
		<?php else : ?>
			<path d="m10 13 4-4M8 16l-1 1a3.5 3.5 0 0 1-5-5l4-4a3.5 3.5 0 0 1 5 0m2 0 1-1a3.5 3.5 0 0 1 5 5l-4 4a3.5 3.5 0 0 1-5 0"/>
		<?php endif; ?>
	</svg>
</span>
