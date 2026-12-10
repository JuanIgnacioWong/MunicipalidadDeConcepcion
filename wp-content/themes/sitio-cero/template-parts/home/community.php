<?php
/**
 * Municipal information quick links.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$community_menu = wp_nav_menu(
	array(
		'theme_location' => 'hero_info',
		'container'      => false,
		'menu_id'        => 'menu-quiero-informacion-de',
		'menu_class'     => 'municipal-home__community-chips',
		'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
		'depth'          => 1,
		'fallback_cb'    => false,
		'walker'         => new Sitio_Cero_Hero_Info_Menu_Walker(),
		'echo'           => false,
	)
);

if ( ! $community_menu ) {
	return;
}
?>

<nav id="comunidad" class="municipal-home__community-panel" aria-labelledby="municipal-home-community-heading" tabindex="-1">
	<h3 id="municipal-home-community-heading"><?php esc_html_e( 'Accesos rápidos para la comunidad', 'sitio-cero' ); ?></h3>

	<div class="municipal-home__community-group">
		<h4 id="municipal-home-information"><?php esc_html_e( 'Información municipal', 'sitio-cero' ); ?></h4>
		<?php echo $community_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup produced by wp_nav_menu. ?>
	</div>
</nav>
