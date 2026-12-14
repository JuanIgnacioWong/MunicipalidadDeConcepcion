<?php
/**
 * Horizontal contact cards from the existing municipal council collection.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$directory_members = sitio_cero_prepare_council_members( $args['members'] );
$directory_title   = 'integrantes-concejo-' . get_the_ID();
$social_labels     = array(
	'facebook'  => __( 'Facebook', 'sitio-cero' ),
	'instagram' => __( 'Instagram', 'sitio-cero' ),
	'x'         => __( 'X', 'sitio-cero' ),
	'whatsapp'  => __( 'WhatsApp', 'sitio-cero' ),
);
?>
<section class="council-directory" aria-labelledby="<?php echo esc_attr( $directory_title ); ?>">
	<header class="council-directory__heading">
		<div>
			<span class="council-directory__accent" aria-hidden="true"></span>
			<h2 id="<?php echo esc_attr( $directory_title ); ?>"><?php esc_html_e( 'Integrantes del Concejo', 'sitio-cero' ); ?></h2>
		</div>
		<p class="council-directory__count">
			<strong><?php echo esc_html( number_format_i18n( count( $directory_members ) ) ); ?></strong>
			<span><?php echo esc_html( _n( 'integrante', 'integrantes', count( $directory_members ), 'sitio-cero' ) ); ?></span>
		</p>
	</header>
	<?php if ( $directory_members ) : ?>
		<ul class="council-directory__list" role="list">
			<?php foreach ( $directory_members as $index => $member ) : ?>
				<?php $member_title = $directory_title . '-miembro-' . $index; ?>
				<li>
					<article class="council-directory__card" aria-labelledby="<?php echo esc_attr( $member_title ); ?>">
						<figure class="council-directory__portrait">
							<?php if ( $member['portrait_confirmed'] ) : ?>
								<?php
								echo wp_get_attachment_image(
									$member['attachment_id'],
									'medium',
									false,
									array(
										'alt'     => $member['name'],
										'loading' => 'lazy',
										'sizes'   => '(max-width: 560px) 80px, 136px',
									)
								);
								?>
							<?php else : ?>
								<div class="council-directory__initials" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: council member name. */ __( 'Retrato de %s pendiente de confirmación', 'sitio-cero' ), $member['name'] ) ); ?>">
									<span><?php echo esc_html( $member['initials'] ); ?></span>
									<small><?php esc_html_e( 'Retrato por confirmar', 'sitio-cero' ); ?></small>
								</div>
							<?php endif; ?>
						</figure>
						<div class="council-directory__body">
							<h3 id="<?php echo esc_attr( $member_title ); ?>"><?php echo esc_html( $member['name'] ); ?></h3>
							<?php if ( '' !== $member['affiliation'] ) : ?>
								<p class="council-directory__party"><?php echo esc_html( $member['affiliation'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $member['email'] ) : ?>
								<a class="council-directory__email" href="<?php echo esc_url( 'mailto:' . $member['email'] ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: email recipient name. */ __( 'Enviar correo a %s', 'sitio-cero' ), $member['name'] ) ); ?>">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
									<span><?php echo esc_html( $member['email'] ); ?></span>
								</a>
							<?php else : ?>
								<p class="council-directory__party"><?php esc_html_e( 'Correo por confirmar', 'sitio-cero' ); ?></p>
							<?php endif; ?>
							<?php if ( $member['socials'] ) : ?>
								<ul class="council-directory__socials" role="list">
									<?php foreach ( $member['socials'] as $network => $url ) : ?>
										<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: social network, 2: council member name. */ __( '%1$s de %2$s (abre una pestaña nueva)', 'sitio-cero' ), $social_labels[ $network ], $member['name'] ) ); ?>"><?php echo esc_html( $social_labels[ $network ] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<p><?php esc_html_e( 'No hay integrantes publicados.', 'sitio-cero' ); ?></p>
	<?php endif; ?>
</section>
