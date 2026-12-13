<?php
/**
 * Topic directory for the Participación Ciudadana document library.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$resources = $args['resources'];
$used_ids  = array_fill_keys( $args['used_ids'], true );

$reserve_id = static function ( $base ) use ( &$used_ids ) {
	$id = $base;
	for ( $suffix = 2; isset( $used_ids[ $id ] ); ++$suffix ) {
		$id = $base . '-' . $suffix;
	}
	$used_ids[ $id ] = true;
	return $id;
};

// Reserve saved anchors first, so an automatically generated ID cannot replace one.
$index_id = $reserve_id( 'recursos-temas' );
foreach ( $resources as $key => $resource ) {
	if ( '' === $resource['anchor'] ) {
		$slug                        = rawurldecode( sanitize_title( $resource['title'], 'tema' ) );
		$resources[ $key ]['anchor'] = $reserve_id( 'recursos-' . $slug );
	}
}
?>
<div class="participation-resource-directory">
	<nav class="participation-resource-directory__index" aria-labelledby="<?php echo esc_attr( $index_id ); ?>">
		<h3 id="<?php echo esc_attr( $index_id ); ?>" tabindex="-1"><?php esc_html_e( 'Temas', 'sitio-cero' ); ?></h3>
		<ul role="list">
			<?php foreach ( $resources as $resource ) : ?>
				<li>
					<a href="#<?php echo esc_attr( rawurlencode( $resource['anchor'] ) ); ?>">
						<?php echo esc_html( $resource['title'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<div class="participation-resource-directory__panels">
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
			<section id="<?php echo esc_attr( $resource['anchor'] ); ?>" class="participation-resource" aria-label="<?php echo esc_attr( $resource['title'] ); ?>">
				<header class="participation-resource__heading">
					<h3 tabindex="-1"><?php echo esc_html( $resource['title'] ); ?></h3>
				</header>
				<div class="participation-resource__body participation-prose">
					<?php echo $resource_html->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized editorial HTML and registered shortcode output. ?>
				</div>
				<a class="participation-resource__back" href="#<?php echo esc_attr( $index_id ); ?>">
					<?php esc_html_e( 'Volver a los temas', 'sitio-cero' ); ?>
				</a>
			</section>
		<?php endforeach; ?>
	</div>
</div>
