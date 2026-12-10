<?php
/**
 * Municipal activities and contact channels.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$events        = sitio_cero_get_home_eventos( 3 );
$event_archive = get_post_type_archive_link( 'evento_municipal' );
$channels      = $args['channels'] ?? sitio_cero_get_agenda_channels_block_data();
$show_channels = ! isset( $channels['enabled'] ) || $channels['enabled'];
?>

<section id="agenda" class="municipal-home__section municipal-home__section--tinted" aria-labelledby="municipal-home-agenda-heading">
	<div class="container">
		<div class="municipal-home__heading">
			<h2 id="municipal-home-agenda-heading"><?php esc_html_e( 'Agenda municipal', 'sitio-cero' ); ?></h2>
			<?php if ( $event_archive ) : ?>
				<a class="municipal-home__text-link" href="<?php echo esc_url( $event_archive ); ?>"><?php esc_html_e( 'Todos los eventos', 'sitio-cero' ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
		<?php if ( $events ) : ?>
			<ul class="municipal-home__events" role="list">
				<?php foreach ( $events as $event ) : ?>
					<?php
					$event_id    = $event->ID;
					$event_title = wp_strip_all_tags( get_the_title( $event_id ) );
					$date        = sitio_cero_get_evento_fecha( $event_id );
					$date_parts  = explode( ' ', sitio_cero_format_evento_fecha( $date ), 2 );
					$time        = sitio_cero_get_evento_hora( $event_id );
					$place       = trim( (string) get_post_meta( $event_id, 'sitio_cero_evento_lugar', true ) );
					$map_url     = esc_url_raw( (string) get_post_meta( $event_id, 'sitio_cero_evento_mapa_url', true ), array( 'http', 'https' ) );
					$thumbnail   = get_post_thumbnail_id( $event_id );
					$image_meta  = $thumbnail ? wp_get_attachment_metadata( $thumbnail ) : false;
					$portrait    = isset( $image_meta['width'], $image_meta['height'] ) && $image_meta['width'] <= $image_meta['height'];
					$image       = $thumbnail ? wp_get_attachment_image(
						$thumbnail,
						'medium_large',
						false,
						array(
							'class'    => 'municipal-home__event-image' . ( $portrait ? ' municipal-home__event-image--contain' : '' ),
							'loading'  => 'lazy',
							'decoding' => 'async',
							'sizes'    => '(max-width: 604px) 90vw, (max-width: 1031px) 44vw, 29vw',
						)
					) : '';
					?>
					<li>
						<div class="municipal-home__event-media">
							<?php if ( $image ) : ?>
								<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by wp_get_attachment_image(). ?>
							<?php else : ?>
								<span class="municipal-home__event-placeholder material-symbols-rounded" aria-hidden="true">event</span>
							<?php endif; ?>
							<?php if ( count( $date_parts ) === 2 ) : ?>
								<time class="municipal-home__event-date" datetime="<?php echo esc_attr( $date ); ?>">
									<span class="municipal-home__event-day"><?php echo esc_html( $date_parts[0] ); ?></span>
									<span class="municipal-home__event-month"><?php echo esc_html( $date_parts[1] ); ?></span>
								</time>
							<?php endif; ?>
						</div>
						<div class="municipal-home__event-body">
							<h3><a href="<?php echo esc_url( get_permalink( $event_id ) ); ?>"><?php echo esc_html( $event_title ); ?></a></h3>
							<?php if ( $time || $place ) : ?>
								<div class="municipal-home__event-meta">
									<?php if ( $time ) : ?>
										<div class="municipal-home__event-meta-row">
											<span class="material-symbols-rounded" aria-hidden="true">schedule</span>
											<span>
												<?php
												/* translators: %s: Event start time. */
												echo esc_html( sprintf( __( '%s hrs', 'sitio-cero' ), $time ) );
												?>
											</span>
										</div>
									<?php endif; ?>
									<?php if ( $place ) : ?>
										<div class="municipal-home__event-meta-row">
											<span class="material-symbols-rounded" aria-hidden="true">location_on</span>
											<span><?php echo esc_html( $place ); ?></span>
										</div>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<?php if ( $map_url && wp_parse_url( $map_url, PHP_URL_HOST ) ) : ?>
								<?php
								/* translators: %s: Municipal event title. */
								$map_label = sprintf( __( 'Ver ubicación del evento %s', 'sitio-cero' ), $event_title );
								?>
								<div class="municipal-home__event-footer">
									<a class="municipal-home__text-link municipal-home__event-map" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $map_label ); ?>">
										<?php esc_html_e( 'Ver ubicación del evento', 'sitio-cero' ); ?>
										<span class="material-symbols-rounded" aria-hidden="true">chevron_right</span>
									</a>
								</div>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p><?php esc_html_e( 'Por ahora no hay actividades programadas.', 'sitio-cero' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $show_channels ) : ?>
	<?php
	$contact_links = array_filter(
		$channels['channels'] ?? array(),
		static function ( $item ) {
			return ! empty( $item['title'] ) || ! empty( $item['description'] );
		}
	);
	$cta_url       = esc_url_raw( $channels['cta']['url'] ?? '' );
	$cta_label     = $channels['cta']['label'] ?? '';
	$has_cta       = $cta_url && '#' !== $cta_url && '' !== $cta_label;

	if ( __( 'Ingresar a Atención al Vecino', 'sitio-cero' ) === $cta_label ) {
		$cta_label = __( 'Ingresar a la plataforma', 'sitio-cero' );
	}
	?>
	<section id="canales" class="municipal-home__section municipal-home__contact" aria-labelledby="municipal-home-channels-heading">
		<div class="container">
			<div class="municipal-home__heading">
				<h2 id="municipal-home-channels-heading"><?php echo esc_html( $channels['title'] ?? __( 'Canales de atención', 'sitio-cero' ) ); ?></h2>
			</div>
			<?php if ( ! empty( $channels['description'] ) ) : ?>
				<p class="municipal-home__contact-intro"><?php echo esc_html( $channels['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( $has_cta || $contact_links ) : ?>
				<div class="municipal-home__contact-layout">
					<?php if ( $has_cta ) : ?>
						<a class="municipal-home__contact-cta" href="<?php echo esc_url( $cta_url ); ?>"
							aria-labelledby="municipal-home-contact-title municipal-home-contact-action"
							<?php if ( '_blank' === ( $channels['cta']['target'] ?? '' ) ) : ?>
								target="_blank" rel="noopener noreferrer"
							<?php endif; ?>
						>
							<span class="material-symbols-rounded municipal-home__contact-icon" aria-hidden="true">support_agent</span>
							<div class="municipal-home__contact-copy">
								<h3 id="municipal-home-contact-title"><?php esc_html_e( 'Atención al Vecino', 'sitio-cero' ); ?></h3>
								<p><?php esc_html_e( 'Accede a nuestra plataforma de atención ciudadana.', 'sitio-cero' ); ?></p>
								<span class="municipal-home__contact-action" id="municipal-home-contact-action">
									<?php echo esc_html( $cta_label ); ?>
									<span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span>
								</span>
							</div>
						</a>
					<?php endif; ?>

					<?php if ( $contact_links ) : ?>
						<ul class="municipal-home__channels" role="list">
							<?php foreach ( $contact_links as $item ) : ?>
								<?php
								$url      = esc_url_raw( $item['url'] ?? '' );
								$has_link = $url && '#' !== $url;
								?>
								<li>
									<?php if ( $has_link ) : ?>
										<a class="municipal-home__channel" href="<?php echo esc_url( $url ); ?>"
											<?php if ( '_blank' === ( $item['target'] ?? '' ) ) : ?>
												target="_blank" rel="noopener noreferrer"
											<?php endif; ?>
										>
									<?php else : ?>
										<div class="municipal-home__channel">
									<?php endif; ?>
										<?php if ( ! empty( $item['icon'] ) ) : ?>
											<span class="material-symbols-rounded municipal-home__channel-icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
										<?php endif; ?>
										<div>
											<?php if ( ! empty( $item['title'] ) ) : ?>
												<strong><?php echo esc_html( $item['title'] ); ?></strong>
											<?php endif; ?>
											<?php if ( ! empty( $item['description'] ) ) : ?>
												<p><?php echo esc_html( $item['description'] ); ?></p>
											<?php endif; ?>
										</div>
									<?php if ( $has_link ) : ?>
											<span class="material-symbols-rounded municipal-home__channel-arrow" aria-hidden="true">chevron_right</span>
										</a>
									<?php else : ?>
										</div>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
