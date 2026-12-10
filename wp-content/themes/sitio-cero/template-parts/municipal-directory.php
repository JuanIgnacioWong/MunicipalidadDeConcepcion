<?php
/**
 * Server-rendered cards, shared by all directory views.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$entries      = $args['entries'];
$presentation = $args['presentation'];
$total        = count( $entries );
$unclassified = __( 'Sin clasificar', 'sitio-cero' );
?>
<?php if ( ! $total ) : ?>
	<p><?php esc_html_e( 'Aún no hay direcciones publicadas.', 'sitio-cero' ); ?></p>
<?php else : ?>
	<div class="municipal-directory" data-view="cards" data-columns="<?php echo esc_attr( $presentation['columns'] ); ?>"
		data-index-label="<?php esc_attr_e( 'Ir a la letra', 'sitio-cero' ); ?>"
		data-one-label="<?php esc_attr_e( 'unidad', 'sitio-cero' ); ?>"
		data-many-label="<?php esc_attr_e( 'unidades', 'sitio-cero' ); ?>">
		<div class="municipal-directory__controls" data-controls hidden>
			<?php if ( $presentation['show_index'] || $presentation['show_topics'] ) : ?>
				<div class="municipal-directory__views" role="group" aria-label="<?php esc_attr_e( 'Vista del directorio', 'sitio-cero' ); ?>">
					<button type="button" data-directory-view="cards" aria-pressed="true"><?php echo esc_html( $presentation['cards_label'] ); ?></button>
					<?php if ( $presentation['show_index'] ) : ?>
						<button type="button" data-directory-view="index" aria-pressed="false"><?php echo esc_html( $presentation['index_label'] ); ?></button>
					<?php endif; ?>
					<?php if ( $presentation['show_topics'] ) : ?>
						<button type="button" data-directory-view="topics" aria-pressed="false"><?php echo esc_html( $presentation['topics_label'] ); ?></button>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<search class="municipal-directory__search" aria-label="<?php esc_attr_e( 'Directorio municipal', 'sitio-cero' ); ?>">
				<label for="municipal-directory-search"><?php esc_html_e( 'Buscar en el listado', 'sitio-cero' ); ?></label>
				<div class="municipal-directory__search-field">
					<input id="municipal-directory-search" type="search" placeholder="<?php echo esc_attr( $presentation['search_placeholder'] ); ?>">
					<button type="button" data-clear hidden><?php esc_html_e( 'Limpiar', 'sitio-cero' ); ?></button>
				</div>
			</search>
		</div>
		<p class="municipal-directory__count" role="status" aria-atomic="true" data-count>
			<?php
			/* translators: %s: number of municipal units. */
			echo esc_html( sprintf( _n( '%s unidad', '%s unidades', $total, 'sitio-cero' ), number_format_i18n( $total ) ) );
			?>
		</p>
		<div data-results>
			<ul class="municipal-directory__list" role="list">
				<?php foreach ( $entries as $entry ) : ?>
					<?php
					$name_parts  = preg_split( '/\s+/u', trim( $entry['name'] ), 2 );
					$topic_name  = $entry['topic'] ? $entry['topic']->name : $unclassified;
					$search_text = implode( ' ', array( $entry['name'], $entry['title'], $entry['description'], $topic_name, $entry['acronyms'], $entry['keywords'] ) );
					?>
					<li data-entry data-name="<?php echo esc_attr( $entry['name'] ); ?>"
						data-topic="<?php echo esc_attr( $entry['topic'] ? (string) $entry['topic']->term_id : '0' ); ?>"
						data-topic-name="<?php echo esc_attr( $topic_name ); ?>"
						data-acronyms="<?php echo esc_attr( $entry['acronyms'] ); ?>"
						data-search="<?php echo esc_attr( $search_text ); ?>">
						<div class="municipal-directory__card">
							<a href="<?php echo esc_url( $entry['url'] ); ?>" class="municipal-directory__name">
								<?php echo esc_html( $name_parts[0] ); ?>
								<?php if ( isset( $name_parts[1] ) ) : ?>
									<strong><?php echo esc_html( $name_parts[1] ); ?></strong>
								<?php endif; ?>
							</a>
							<?php if ( $entry['icon'] ) : ?>
								<span class="municipal-directory__icon" aria-hidden="true">
									<?php if ( isset( $entry['icon']['symbol'] ) ) : ?>
										<span class="municipal-directory__symbol"><?php echo esc_html( $entry['icon']['symbol'] ); ?></span>
									<?php else : ?>
										<img src="<?php echo esc_url( $entry['icon']['url'] ); ?>" width="54" height="54" alt="">
									<?php endif; ?>
								</span>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="municipal-directory__empty" data-empty hidden>
			<h2><?php esc_html_e( 'Sin coincidencias', 'sitio-cero' ); ?></h2>
			<button type="button" data-clear><?php esc_html_e( 'Mostrar todas las unidades', 'sitio-cero' ); ?></button>
		</div>
	</div>
<?php endif; ?>
