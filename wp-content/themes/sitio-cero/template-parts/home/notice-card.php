<?php
/**
 * An image banner or a text notice, using the existing WordPress fields.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$notice       = $args['notice'];
$grid_item    = 'aviso_grilla' === $notice->post_type;
$notice_id    = $notice->ID;
$notice_title = wp_strip_all_tags( get_the_title( $notice ) );
$notice_title = '' !== $notice_title ? $notice_title : __( 'Aviso municipal', 'sitio-cero' );
$excerpt      = post_password_required( $notice ) ? '' : wp_strip_all_tags( $notice->post_excerpt, true );
$url          = $grid_item ? sitio_cero_get_aviso_grilla_target_url( $notice_id ) : get_permalink( $notice );
$url          = esc_url( $url );
$linked       = '' !== $url && '#' !== $url;
$thumbnail_id = get_post_thumbnail_id( $notice );
$alt          = trim( wp_strip_all_tags( (string) get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ) ) );
$sizes        = '(min-width: 1707px) 18vw, (min-width: 1209px) 23vw, (min-width: 907px) 30vw, (min-width: 658px) 45vw, 90vw';
$image        = '';
$image_url    = '';
$alternate    = '';

// The health notice uses its published excerpt in the approved text layout.
$prefer_text = '' !== $excerpt && 'aviso-jornada-especial-de-salud-preventiva-comunal' === $notice->post_name;
if ( ! $prefer_text ) {
	$image = wp_get_attachment_image(
		$thumbnail_id,
		'large',
		false,
		array(
			'class'    => 'notices-carousel__image',
			'alt'      => $alt ? $alt : $notice_title,
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => $sizes,
		)
	);
	if ( ! $image ) {
		$image_url = $grid_item ? sitio_cero_get_aviso_grilla_image_url( $notice_id ) : sitio_cero_get_aviso_image_url( $notice_id );
	}
	if ( $grid_item ) {
		$primary   = $image ? wp_get_attachment_image_url( $thumbnail_id, 'large' ) : $image_url;
		$alternate = sitio_cero_get_aviso_grilla_hover_image_url( $notice_id );
		if ( ! $primary ) {
			$image_url = $alternate;
			$alternate = '';
		} elseif ( $alternate === $primary ) {
			$alternate = '';
		}
	}
}
$has_image      = $image || $image_url;
$card_class     = $has_image ? 'notices-carousel__card--image' : 'notices-carousel__card--text';
$description    = implode( ' ', array_unique( array_filter( array( $alt !== $notice_title ? $alt : '', $excerpt ) ) ) );
$description_id = 'aviso-descripcion-' . $notice_id;
?>

<article class="notices-carousel__card <?php echo esc_attr( $card_class ); ?>">
	<?php if ( $args['is_grid_anchor'] ) : ?>
		<span id="avisos-grilla" class="notices-carousel__grid-anchor" aria-hidden="true"></span>
	<?php endif; ?>

	<?php if ( $linked ) : ?>
		<a class="notices-carousel__surface" href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before checking whether the URL is usable. ?>" aria-label="<?php echo esc_attr( $notice_title ); ?>"
			<?php if ( $has_image && $description ) : ?>
				aria-describedby="<?php echo esc_attr( $description_id ); ?>"
			<?php endif; ?>
		>
	<?php else : ?>
		<div class="notices-carousel__surface">
	<?php endif; ?>

	<?php if ( $has_image ) : ?>
		<div class="notices-carousel__media">
			<?php if ( $image ) : ?>
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by wp_get_attachment_image(). ?>
			<?php else : ?>
				<img class="notices-carousel__image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $notice_title ); ?>" loading="lazy" decoding="async">
			<?php endif; ?>
			<?php if ( $alternate ) : ?>
				<img class="notices-carousel__image notices-carousel__image--alternate" src="<?php echo esc_url( $alternate ); ?>" alt="" aria-hidden="true" loading="lazy" decoding="async">
			<?php endif; ?>
		</div>
		<?php if ( $description ) : ?>
			<span class="screen-reader-text" id="<?php echo esc_attr( $description_id ); ?>"><?php echo esc_html( $description ); ?></span>
		<?php endif; ?>
	<?php else : ?>
		<h3 class="notices-carousel__title"><?php echo esc_html( $notice_title ); ?></h3>
		<?php if ( $excerpt ) : ?>
			<p class="notices-carousel__description"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
		<?php if ( $linked ) : ?>
			<span class="notices-carousel__cta" aria-hidden="true">
				<?php esc_html_e( 'Ver más', 'sitio-cero' ); ?>
				<span class="material-symbols-rounded">arrow_forward</span>
			</span>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $linked ) : ?>
		</a>
	<?php else : ?>
		</div>
	<?php endif; ?>
</article>
