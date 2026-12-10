<?php
/**
 * Main hero of the municipal homepage.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$hero       = sitio_cero_get_hero_principal();
$sizes      = '(max-width: 760px) 100vw, (max-width: 1360px) 58vw, 790px';
$image      = '';
$credit     = $hero['credit'];
$credit_url = $hero['credit_url'];

if ( $hero['image_id'] ) {
	$image_attributes = array(
		'sizes'         => $sizes,
		'loading'       => 'eager',
		'fetchpriority' => 'high',
	);
	if ( '' !== $hero['image_alt'] ) {
		$image_attributes['alt'] = $hero['image_alt'];
	}
	$image = wp_get_attachment_image( $hero['image_id'], 'full', false, $image_attributes );
}

if ( ! $image ) {
	$image_base = get_theme_file_uri( '/assets/images/' );
	$alt        = __( 'Vista del centro de Concepción desde el surponiente', 'sitio-cero' );
	$credit     = __( 'Foto de WikiAlexCcp · CC0', 'sitio-cero' );
	$credit_url = 'https://commons.wikimedia.org/wiki/File:Centro_de_Concepci%C3%B3n_surponiente.png';
}
?>

<?php if ( SITIO_CERO_HERO_PRINCIPAL_ANCHOR !== $hero['anchor_id'] ) : ?>
	<span id="<?php echo esc_attr( SITIO_CERO_HERO_PRINCIPAL_ANCHOR ); ?>" class="screen-reader-text" aria-hidden="true"></span>
<?php endif; ?>
<section id="<?php echo esc_attr( $hero['anchor_id'] ); ?>" class="municipal-home__hero">
	<div class="container municipal-home__hero-inner">
		<div class="municipal-home__intro">
			<?php if ( '' !== $hero['eyebrow'] ) : ?>
				<p class="municipal-home__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h1><?php echo esc_html( $hero['title'] ); ?></h1>
			<?php
			get_template_part(
				'template-parts/site-search',
				null,
				array(
					'placement' => 'inline',
					'copy'      => array(
						'label'       => $hero['search_label'],
						'placeholder' => $hero['search_placeholder'],
						'submit'      => $hero['search_button'],
					),
				)
			);
			?>
		</div>

		<figure class="municipal-home__city">
			<?php if ( $image ) : ?>
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress renders the attachment markup. ?>
			<?php else : ?>
				<img
					src="<?php echo esc_url( $image_base . 'concepcion-panorama.webp' ); ?>"
					srcset="<?php echo esc_url( $image_base . 'concepcion-panorama-760.webp' ); ?> 760w, <?php echo esc_url( $image_base . 'concepcion-panorama.webp' ); ?> 1332w"
					sizes="<?php echo esc_attr( $sizes ); ?>"
					width="1332"
					height="453"
					alt="<?php echo esc_attr( $alt ); ?>"
					fetchpriority="high"
				>
			<?php endif; ?>
			<?php if ( '' !== $credit ) : ?>
				<figcaption>
					<?php if ( '' !== $credit_url ) : ?>
						<a href="<?php echo esc_url( $credit_url ); ?>"><?php echo esc_html( $credit ); ?></a>
					<?php else : ?>
						<span><?php echo esc_html( $credit ); ?></span>
					<?php endif; ?>
				</figcaption>
			<?php endif; ?>
		</figure>
	</div>
</section>
