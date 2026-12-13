<?php
/**
 * Public content for the Participación Ciudadana CPT.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$hero      = $args['hero'];
$audiences = wpautop( sitio_cero_sanitize_direccion_html( $args['audiencias']['body'] ) );
$sections  = array(
	'audiencias' => sitio_cero_get_participacion_public_links( $args['audiencias']['links'] ),
	'kit'        => sitio_cero_get_participacion_public_links( $args['kit']['items'] ),
	'online'     => sitio_cero_get_participacion_public_links( $args['online']['items'] ),
);

$resources       = array();
$section_targets = array(
	'#audiencias' => '' !== trim( $audiences ) || ! empty( $sections['audiencias'] ),
	'#kit'        => ! empty( $sections['kit'] ),
	'#online'     => ! empty( $sections['online'] ),
	'#recursos'   => false,
	'#mecanismos' => false,
	'#ccosoc'     => false,
);
$used_ids        = array( 'content', 'participation-index-title', 'accesos', 'audiencias', 'kit', 'online', 'recursos', 'recursos-titulo' );

foreach ( $args['recursos']['items'] as $item ) {
	if ( ! is_array( $item ) ) {
		continue;
	}

	$content = sitio_cero_sanitize_direccion_html( $item['content'] ?? '' );
	if ( '' === trim( $content ) ) {
		continue;
	}

	$resource_title = sanitize_text_field( $item['title'] ?? '' );
	$anchor         = is_string( $item['anchor'] ?? null ) ? $item['anchor'] : '';
	$anchor_id      = rawurldecode( sanitize_title( $anchor ) );
	if ( '' !== $anchor_id && ! in_array( $anchor_id, $used_ids, true ) ) {
		$used_ids[]                          = $anchor_id;
		$section_targets[ '#' . $anchor_id ] = true;
	} else {
		$anchor_id = '';
	}

	$resources[] = array(
		'title'   => $resource_title,
		'anchor'  => $anchor_id,
		'content' => $content,
	);
}
$section_targets['#recursos'] = ! empty( $resources );

$has_destination = static function ( $link ) use ( $section_targets ) {
	return $section_targets[ rawurldecode( $link['url'] ) ] ?? true;
};
$index           = array_filter( sitio_cero_get_participacion_public_links( $args['subnav'] ), $has_destination );
$actions         = array_filter( sitio_cero_get_participacion_public_links( $hero['actions'] ), $has_destination );
?>
<header class="municipal-home__hero participation-hero">
	<div class="container municipal-home__hero-inner">
		<div class="municipal-home__intro participation-hero__intro">
			<p class="municipal-home__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
			<h1><?php echo esc_html( $hero['title'] ); ?></h1>
			<p class="participation-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
			<?php if ( $index ) : ?>
				<nav class="participation-index" aria-labelledby="participation-index-title">
					<h2 id="participation-index-title"><?php esc_html_e( 'En esta página', 'sitio-cero' ); ?></h2>
					<?php
					get_template_part(
						'template-parts/participation/links',
						null,
						array(
							'items' => $index,
							'index' => true,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>
		<figure class="municipal-home__city">
			<img
				src="https://assets.tvu.cl/2022/04/conce-850x500.jpeg"
				width="850"
				height="500"
				alt="<?php esc_attr_e( 'Vista panorámica del centro de Concepción', 'sitio-cero' ); ?>"
				loading="eager"
				fetchpriority="high"
			>
			<figcaption>
				<a href="https://assets.tvu.cl/2022/04/conce-850x500.jpeg"><?php esc_html_e( 'Fuente: TVU', 'sitio-cero' ); ?></a>
			</figcaption>
		</figure>
	</div>
</header>

<?php if ( $actions ) : ?>
	<section id="accesos" class="municipal-home__section">
		<div class="container">
			<header class="municipal-home__heading">
				<h2><?php esc_html_e( 'Accesos directos', 'sitio-cero' ); ?></h2>
			</header>
			<?php get_template_part( 'template-parts/participation/links', null, array( 'items' => $actions ) ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $section_targets['#audiencias'] ) : ?>
	<section id="audiencias" class="municipal-home__section municipal-home__section--tinted">
		<div class="container">
			<header class="municipal-home__heading participation-section-heading">
				<p><?php echo esc_html( $args['audiencias']['kicker'] ); ?></p>
				<h2><?php echo esc_html( $args['audiencias']['title'] ); ?></h2>
			</header>
			<div class="participation-audiences<?php echo $audiences && $sections['audiencias'] ? ' participation-audiences--split' : ''; ?>">
				<?php if ( $audiences ) : ?>
					<div class="participation-prose">
						<?php echo $audiences; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized editorial HTML above. ?>
					</div>
				<?php endif; ?>
				<?php if ( $sections['audiencias'] ) : ?>
					<div class="participation-document-panel">
						<h3><?php esc_html_e( 'Actas y documentos', 'sitio-cero' ); ?></h3>
						<?php get_template_part( 'template-parts/participation/links', null, array( 'items' => $sections['audiencias'] ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php foreach ( array( 'kit', 'online' ) as $key ) : ?>
	<?php if ( $section_targets[ '#' . $key ] ) : ?>
		<section id="<?php echo esc_attr( $key ); ?>" class="municipal-home__section<?php echo 'online' === $key ? ' municipal-home__section--tinted' : ''; ?>">
			<div class="container">
				<header class="municipal-home__heading participation-section-heading">
					<p><?php echo esc_html( $args[ $key ]['kicker'] ); ?></p>
					<h2><?php echo esc_html( $args[ $key ]['title'] ); ?></h2>
				</header>
				<?php get_template_part( 'template-parts/participation/links', null, array( 'items' => $sections[ $key ] ) ); ?>
			</div>
		</section>
	<?php endif; ?>
<?php endforeach; ?>

<?php if ( $resources ) : ?>
	<section id="recursos" class="municipal-home__section" aria-labelledby="recursos-titulo">
		<div class="container">
			<header class="municipal-home__heading participation-section-heading">
				<p><?php echo esc_html( $args['recursos']['kicker'] ); ?></p>
				<h2 id="recursos-titulo"><?php echo esc_html( $args['recursos']['title'] ); ?></h2>
			</header>
			<div class="participation-resources">
				<?php foreach ( $resources as $resource ) : ?>
					<?php
					$resource_html = new WP_HTML_Tag_Processor( do_shortcode( $resource['content'] ) );
					while ( $resource_html->next_tag(
						array(
							'tag_name'   => 'UL',
							'class_name' => 'pc-list',
						)
					) ) {
						$resource_html->set_attribute( 'role', 'list' );
					}
					?>
					<details class="participation-resource"
						<?php if ( '' !== $resource['anchor'] ) : ?>
							id="<?php echo esc_attr( $resource['anchor'] ); ?>"
						<?php endif; ?>
					>
						<summary>
							<span><?php echo '' !== $resource['title'] ? esc_html( $resource['title'] ) : esc_html__( 'Ver recurso', 'sitio-cero' ); ?></span>
							<span class="participation-resource__marker" aria-hidden="true"></span>
						</summary>
						<div class="participation-resource__body participation-prose">
							<?php echo $resource_html->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized editorial HTML and registered shortcode output. ?>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
