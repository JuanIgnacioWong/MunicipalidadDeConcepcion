<?php
/**
 * Content shared by Hero Municipal slides and cards.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$item     = $args['item'];
$variant  = $args['variant'];
$position = $args['position'] ?? '';
$is_slide = 'slide' === $variant;
$class    = $is_slide ? 'hero-municipal__slide' : 'hero-municipal__card hero-municipal__card--' . $variant;
$image    = '';
if ( $item['image_id'] ) {
	$image = wp_get_attachment_image(
		$item['image_id'],
		$is_slide ? '1536x1536' : 'large',
		false,
		array(
			'class'    => 'hero-municipal__image',
			'decoding' => 'async',
			'loading'  => 'lazy',
			'sizes'    => $is_slide ? '(max-width: 1138px) 90vw, 58vw' : '(max-width: 729px) 90vw, (max-width: 1138px) 45vw, 17vw',
		)
	);
}
?>

<article class="<?php echo esc_attr( $class ); ?>"
	<?php if ( $position ) : ?>
		role="group" aria-roledescription="<?php esc_attr_e( 'diapositiva', 'sitio-cero' ); ?>" aria-label="<?php echo esc_attr( $position ); ?>"
	<?php endif; ?>
>
	<?php if ( $image ) : ?>
		<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by wp_get_attachment_image(). ?>
	<?php elseif ( $is_slide ) : ?>
		<img class="hero-municipal__image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama-760.webp' ) ); ?> 760w, <?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama.webp' ) ); ?> 1332w" sizes="(max-width: 1138px) 90vw, 58vw" width="1332" height="453" alt="" loading="lazy" decoding="async">
	<?php endif; ?>

	<div class="hero-municipal__copy">
		<?php if ( 'right' === $variant && ! $image ) : ?>
			<span class="hero-municipal__service-icon material-symbols-rounded" aria-hidden="true">support_agent</span>
		<?php endif; ?>
		<?php if ( $item['kicker'] ) : ?>
			<p class="hero-municipal__kicker"><?php echo esc_html( $item['kicker'] ); ?></p>
		<?php endif; ?>
		<h3><?php echo esc_html( $item['title'] ); ?></h3>
		<?php if ( $item['description'] ) : ?>
			<p class="hero-municipal__description"><?php echo esc_html( $item['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( $item['cta_label'] && $item['url'] ) : ?>
			<a class="hero-municipal__cta" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['cta_label'] ); ?> <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
		<?php endif; ?>
	</div>
</article>
