<?php
/**
 * Municipal logo shared by the front page and the interior header.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$brand_logo = sitio_cero_get_brand_logo_data();
?>
<a class="brand-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Municipalidad de Concepción, inicio', 'sitio-cero' ); ?>">
	<img
		class="brand-logo-image<?php echo ! empty( $brand_logo['is_default'] ) ? ' brand-logo-image--municipal' : ''; ?>"
		src="<?php echo esc_url( $brand_logo['url'] ); ?>"
		alt="<?php esc_attr_e( 'Municipalidad de Concepción', 'sitio-cero' ); ?>"
		width="<?php echo esc_attr( (string) $brand_logo['width'] ); ?>"
		height="<?php echo esc_attr( (string) $brand_logo['height'] ); ?>"
		loading="eager"
		decoding="async"
	>
</a>
