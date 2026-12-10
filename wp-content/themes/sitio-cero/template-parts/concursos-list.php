<?php
/**
 * Shared states, queries and presentation for both public entry points.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
foreach ( array(
	'activo'   => __( 'Concursos Públicos Activos', 'sitio-cero' ),
	'inactivo' => __( 'Concursos Públicos Inactivos', 'sitio-cero' ),
) as $state => $title ) :
	$key    = 'concursos_' . $state;
	$anchor = 'concursos-' . $state . 's';
	$query  = sitio_cero_collection_query( 'concurso_publico', $key, 10, array( 'sitio_cero_concurso_state' => $state ) );
	?>
	<section class="pc-section <?php echo 'activo' === $state ? 'pc-section--soft' : 'pc-section--paper'; ?>" id="<?php echo esc_attr( $anchor ); ?>">
		<div class="pc-section__inner">
			<header class="pc-section__header">
				<p class="pc-kicker"><?php esc_html_e( 'Concursos', 'sitio-cero' ); ?></p>
				<h2><?php echo esc_html( $title ); ?></h2>
			</header>
			<?php
			sitio_cero_render_concursos_publicos_accordion( $query->posts );
			sitio_cero_collection_pagination( $query, $key, $anchor, $title );
			?>
		</div>
	</section>
<?php endforeach; ?>
