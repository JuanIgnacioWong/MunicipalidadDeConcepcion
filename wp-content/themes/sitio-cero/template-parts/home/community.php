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
		'menu'           => $args['hero_info'],
		'container'      => false,
		'menu_id'        => 'menu-quiero-informacion-de',
		'menu_class'     => 'municipal-home__community-chips',
		'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list" aria-labelledby="municipal-home-information">%3$s</ul>',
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

<nav id="comunidad" class="municipal-home__community-panel" aria-label="<?php echo esc_attr( $args['community_nav_label'] ); ?>" tabindex="-1">
	<div class="municipal-home__community-group">
		<p class="municipal-home__community-label" id="municipal-home-information"><?php echo esc_html( $args['community_label'] ); ?></p>
		<?php echo $community_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup produced by wp_nav_menu. ?>
	</div>
</nav>
