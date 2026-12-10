<?php
/**
 * Municipal activities and contact channels.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$events        = sitio_cero_get_home_eventos( 3 );
$event_archive = get_post_type_archive_link( 'evento_municipal' );
$channels      = sitio_cero_get_agenda_channels_block_data();
$show_channels = ! isset( $channels['enabled'] ) || $channels['enabled'];
?>

<section id="agenda" class="municipal-home__section municipal-home__section--tinted">
	<div class="container">
		<div class="municipal-home__heading">
			<h2><?php esc_html_e( 'Agenda municipal', 'sitio-cero' ); ?></h2>
			<?php if ( $event_archive ) : ?>
				<a class="municipal-home__text-link" href="<?php echo esc_url( $event_archive ); ?>"><?php esc_html_e( 'Todos los eventos', 'sitio-cero' ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
		<?php if ( $events ) : ?>
			<ul class="municipal-home__events">
				<?php foreach ( $events as $event ) : ?>
					<?php
					$event_id = $event->ID;
					$date     = sitio_cero_get_evento_badge_fecha( $event_id );
					if ( '' === $date ) {
						$date = get_the_date( 'd M', $event_id );
					}
					$time    = sitio_cero_get_evento_hora( $event_id );
					$place   = (string) get_post_meta( $event_id, 'sitio_cero_evento_lugar', true );
					$map_url = (string) get_post_meta( $event_id, 'sitio_cero_evento_mapa_url', true );
					$details = implode( ' · ', array_filter( array( $place, $time ? $time . ' hrs' : '' ) ) );
					?>
					<li>
						<span class="municipal-home__event-date"><?php echo esc_html( $date ); ?></span>
						<div>
							<h3><a href="<?php echo esc_url( get_permalink( $event_id ) ); ?>"><?php echo esc_html( get_the_title( $event_id ) ); ?></a></h3>
							<?php if ( $details ) : ?>
								<p><?php echo esc_html( $details ); ?></p>
							<?php endif; ?>
							<?php if ( $map_url ) : ?>
								<a class="municipal-home__text-link" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver mapa', 'sitio-cero' ); ?></a>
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
	<section id="canales" class="municipal-home__section municipal-home__contact">
		<div class="container">
			<div class="municipal-home__heading">
				<h2><?php echo esc_html( $channels['title'] ?? __( 'Canales de atención', 'sitio-cero' ) ); ?></h2>
			</div>
			<?php if ( ! empty( $channels['description'] ) ) : ?>
				<p><?php echo esc_html( $channels['description'] ); ?></p>
			<?php endif; ?>
			<ul class="municipal-home__channels">
				<?php foreach ( $channels['channels'] ?? array() as $item ) : ?>
					<?php if ( empty( $item['title'] ) && empty( $item['description'] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<li>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a class="municipal-home__channel" href="<?php echo esc_url( $item['url'] ); ?>"
							<?php
							if ( '_blank' === ( $item['target'] ?? '' ) ) :
								?>
								target="_blank" rel="noopener noreferrer"<?php endif; ?>>
						<?php else : ?>
							<div class="municipal-home__channel">
						<?php endif; ?>
						<?php if ( ! empty( $item['icon'] ) ) : ?>
							<span class="material-symbols-rounded" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
						<?php endif; ?>
						<div>
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<?php endif; ?>
							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p><?php echo esc_html( $item['description'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							</a>
						<?php else : ?>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( ! empty( $channels['cta']['label'] ) && ! empty( $channels['cta']['url'] ) ) : ?>
				<a class="municipal-home__contact-cta" href="<?php echo esc_url( $channels['cta']['url'] ); ?>"
				<?php
				if ( '_blank' === ( $channels['cta']['target'] ?? '' ) ) :
					?>
					target="_blank" rel="noopener noreferrer"<?php endif; ?>>
					<?php echo esc_html( $channels['cta']['label'] ); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
