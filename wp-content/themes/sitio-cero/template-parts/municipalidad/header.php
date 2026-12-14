<?php
/**
 * Shared municipal title band, including the Alcaldía and Concejo treatment.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$hero_class = 'municipalidad-page__hero';
if ( $args['institutional'] ) {
	$hero_class .= ' municipalidad-page__hero--institutional';
}
if ( $args['long_title'] ) {
	$hero_class .= ' municipalidad-page__hero--long-title';
}
?>
<section class="<?php echo esc_attr( $hero_class ); ?>">
	<div class="municipalidad-page__hero-inner">
		<p class="municipalidad-page__eyebrow"><?php echo esc_html( $args['institutional'] ? __( 'Municipalidad de Concepción', 'sitio-cero' ) : __( 'Municipalidad', 'sitio-cero' ) ); ?></p>
		<h1><?php echo esc_html( $args['title'] ); ?></h1>
	</div>
</section>
