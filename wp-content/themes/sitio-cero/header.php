<?php
/**
 * Render the header template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$is_municipal_home = is_front_page();
$is_participation  = is_singular( 'participacion_c' );
$use_redesign      = $is_municipal_home || $is_participation;
$page_classes      = $use_redesign ? array( 'municipal-redesign' ) : array();
if ( $is_municipal_home ) {
	$page_classes[] = 'municipal-home-page';
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class( $page_classes ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Saltar al contenido', 'sitio-cero' ); ?></a>

<div class="site-topbar">
	<div class="container topbar__inner">
		<?php
		$topbar_items       = function_exists( 'sitio_cero_get_topbar_items' ) ? sitio_cero_get_topbar_items() : array();
		$topbar_left_items  = array();
		$topbar_right_items = array();

		if ( ! empty( $topbar_items ) ) {
			foreach ( $topbar_items as $topbar_item ) {
				if ( ! is_array( $topbar_item ) ) {
					continue;
				}

				$item_type = isset( $topbar_item['type'] ) ? (string) $topbar_item['type'] : 'info';
				if ( 'info' === $item_type ) {
					$topbar_left_items[] = $topbar_item;
					continue;
				}

				$topbar_right_items[] = $topbar_item;
			}
		}
		?>

		<?php if ( empty( $topbar_items ) ) : ?>
			<p class="topbar__item"><strong><?php esc_html_e( 'Fono central:', 'sitio-cero' ); ?></strong> +56 2 3386 8000</p>
			<p class="topbar__item"><strong><?php esc_html_e( 'Emergencias:', 'sitio-cero' ); ?></strong> 1414</p>
			<div class="topbar__right">
				<a class="topbar__cta topbar__cta--sai" href="https://www.portaltransparencia.cl/PortalPdT/ingreso-sai-v2" target="_blank" rel="noopener noreferrer">
					<span class="material-symbols-rounded topbar__cta-icon" aria-hidden="true">info</span>
					<span class="topbar__cta-text">
						<span><?php esc_html_e( 'Solicitud de información', 'sitio-cero' ); ?></span>
						<span class="topbar__cta-sub"><?php esc_html_e( 'Ley de Transparencia', 'sitio-cero' ); ?></span>
					</span>
				</a>
				<a class="topbar__cta topbar__cta--ta" href="https://www.portaltransparencia.cl/PortalPdT/directorio-de-organismos-regulados" target="_blank" rel="noopener noreferrer">
					<span class="material-symbols-rounded topbar__cta-icon" aria-hidden="true">folder_open</span>
					<span class="topbar__cta-text">
						<span><?php esc_html_e( 'Transparencia activa', 'sitio-cero' ); ?></span>
						<span class="topbar__cta-sub"><?php esc_html_e( 'Ley de Transparencia', 'sitio-cero' ); ?></span>
					</span>
				</a>
				<a class="topbar__link" href="<?php echo esc_url( home_url( '/#canales' ) ); ?>"><?php esc_html_e( 'Canales de atención', 'sitio-cero' ); ?></a>
			</div>
		<?php else : ?>
			<?php foreach ( $topbar_left_items as $topbar_item ) : ?>
				<?php
				$item_title    = isset( $topbar_item['title'] ) ? (string) $topbar_item['title'] : '';
				$item_subtitle = isset( $topbar_item['subtitle'] ) ? (string) $topbar_item['subtitle'] : '';
				?>
				<p class="topbar__item">
					<?php
					if ( '' !== trim( $item_title ) ) :
						?>
						<strong><?php echo esc_html( $item_title ); ?>:</strong><?php endif; ?>
					<?php
					if ( '' !== trim( $item_subtitle ) ) :
						?>
						<?php echo esc_html( $item_subtitle ); ?><?php endif; ?>
				</p>
			<?php endforeach; ?>

			<?php if ( ! empty( $topbar_right_items ) ) : ?>
				<div class="topbar__right">
					<?php foreach ( $topbar_right_items as $topbar_item ) : ?>
						<?php
						$item_type     = isset( $topbar_item['type'] ) ? (string) $topbar_item['type'] : 'link';
						$item_title    = isset( $topbar_item['title'] ) ? (string) $topbar_item['title'] : '';
						$item_subtitle = isset( $topbar_item['subtitle'] ) ? (string) $topbar_item['subtitle'] : '';
						$item_url      = isset( $topbar_item['url'] ) ? (string) $topbar_item['url'] : '';
						if ( '' === trim( $item_url ) ) {
							$item_url = '#';
						}
						$item_icon         = isset( $topbar_item['icon'] ) ? (string) $topbar_item['icon'] : '';
						$item_target_blank = ! empty( $topbar_item['target_blank'] );
						$item_target_attr  = $item_target_blank ? ' target="_blank" rel="noopener noreferrer"' : '';
						?>

						<?php if ( 'cta' === $item_type ) : ?>
							<a class="topbar__cta" href="<?php echo esc_url( $item_url ); ?>"<?php echo $item_target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php if ( '' !== trim( $item_icon ) ) : ?>
									<span class="material-symbols-rounded topbar__cta-icon" aria-hidden="true"><?php echo esc_html( $item_icon ); ?></span>
								<?php endif; ?>
								<span class="topbar__cta-text">
									<span><?php echo esc_html( $item_title ); ?></span>
									<?php if ( '' !== trim( $item_subtitle ) ) : ?>
										<span class="topbar__cta-sub"><?php echo esc_html( $item_subtitle ); ?></span>
									<?php endif; ?>
								</span>
							</a>
						<?php else : ?>
							<a class="topbar__link" href="<?php echo esc_url( $item_url ); ?>"<?php echo $item_target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $item_title ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</div>

<?php
if ( ! $is_participation && function_exists( 'sitio_cero_render_breadcrumbs' ) ) {
	sitio_cero_render_breadcrumbs();
}
?>

<?php if ( ! $use_redesign ) : ?>
	<div class="site-brandbar">
		<div class="container site-brandbar__inner">
			<?php get_template_part( 'template-parts/brand-logo' ); ?>
		</div>
	</div>
<?php endif; ?>

<header class="site-header">
	<div class="container site-header__inner">
		<?php if ( $use_redesign ) : ?>
			<?php get_template_part( 'template-parts/brand-logo' ); ?>
		<?php endif; ?>
		<button
			class="nav-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="menu-principal"
			hidden
		>
			<?php esc_html_e( 'Menú', 'sitio-cero' ); ?>
		</button>

		<?php
		/* translators: %s: parent menu item. */
		$submenu_label = __( 'Opciones de %s', 'sitio-cero' );
		?>
		<nav id="menu-principal" class="site-nav" aria-label="<?php esc_attr_e( 'Menú principal', 'sitio-cero' ); ?>" data-submenu-label="<?php echo esc_attr( $submenu_label ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'depth'          => 2,
					'fallback_cb'    => 'sitio_cero_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="site-header-edge-tools">
			<?php get_template_part( 'template-parts/site-search' ); ?>
			<a class="site-header-edge-btn" href="tel:*4110" aria-label="<?php esc_attr_e( 'Emergencias *4110', 'sitio-cero' ); ?>">
				<span class="site-header-edge-btn__phone">*4110</span>
				<span class="site-header-edge-btn__text"><?php esc_html_e( 'Emergencias', 'sitio-cero' ); ?></span>
			</a>
		</div>
	</div>
</header>
