<?php
/**
 * Mayor profile using the existing municipal biography fields and featured image.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$profile_parts = sitio_cero_split_mayor_profile_content( $args['content'] );
$profile_name  = trim( $args['name'] );
$profile_role  = trim( $args['role'] );
$message_title = trim( $args['title'] );
$message_id    = 'mensaje-alcalde-' . get_the_ID();
$name_id       = 'nombre-alcalde-' . get_the_ID();
$has_message   = '' !== trim( $profile_parts['message'] );

if ( '' === $profile_name ) {
	$profile_name = get_the_title();
}

if ( '' === $message_title || 'Mensaje del alcalde' === $message_title ) {
	$message_title = __( 'Mensaje Alcalde', 'sitio-cero' );
}

$portrait_alt = trim( (string) get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) );
if ( '' === $portrait_alt ) {
	/* translators: %s: name of the municipal authority. */
	$portrait_alt = sprintf( __( 'Retrato institucional de %s', 'sitio-cero' ), $profile_name );
}
?>
<section class="mayor-profile" aria-labelledby="<?php echo esc_attr( $name_id ); ?>">
	<div class="mayor-profile__band">
		<div class="mayor-profile__identity">
			<h2 id="<?php echo esc_attr( $name_id ); ?>"><?php echo esc_html( $profile_name ); ?></h2>
			<?php if ( '' !== $profile_role ) : ?>
				<p class="mayor-profile__role"><?php echo esc_html( $profile_role ); ?></p>
			<?php endif; ?>
			<?php if ( $has_message ) : ?>
				<a class="mayor-profile__jump" href="#<?php echo esc_attr( $message_id ); ?>">
					<?php esc_html_e( 'Ir al mensaje del alcalde', 'sitio-cero' ); ?>
					<span aria-hidden="true">↓</span>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="mayor-profile__portrait">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'class'   => 'mayor-profile__image',
					'alt'     => $portrait_alt,
					'loading' => 'eager',
					'sizes'   => '(min-width: 1024px) 336px, (min-width: 600px) 288px, calc(100vw - 64px)',
				)
			);
			?>
		</figure>
	<?php endif; ?>
	<?php if ( '' !== trim( $profile_parts['biography'] ) ) : ?>
		<div class="mayor-profile__biography">
			<h3><?php esc_html_e( 'Biografía', 'sitio-cero' ); ?></h3>
			<div class="mayor-profile__prose">
				<?php echo wp_kses_post( $profile_parts['biography'] ); ?>
			</div>
		</div>
	<?php endif; ?>
	<?php if ( $has_message ) : ?>
		<section class="mayor-profile__message" id="<?php echo esc_attr( $message_id ); ?>" aria-labelledby="<?php echo esc_attr( $message_id . '-titulo' ); ?>" tabindex="-1">
			<h3 id="<?php echo esc_attr( $message_id . '-titulo' ); ?>"><?php echo esc_html( $message_title ); ?></h3>
			<div class="mayor-profile__prose mayor-profile__message-copy">
				<?php if ( ! preg_match( '/^\s*<blockquote\b/i', $profile_parts['message'] ) ) : ?>
					<blockquote><?php echo wp_kses_post( $profile_parts['message'] ); ?></blockquote>
				<?php else : ?>
					<?php echo wp_kses_post( $profile_parts['message'] ); ?>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</section>
