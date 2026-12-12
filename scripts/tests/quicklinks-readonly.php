<?php
/**
 * Read-only WordPress checks. All metadata writes are intercepted in memory.
 * Run after loading wp-load.php; never creates fixture posts or users.
 */

defined( 'ABSPATH' ) || exit;

$checks = array();
$check = static function ( $name, $condition ) use ( &$checks ) {
    if ( ! $condition ) {
        throw new RuntimeException( $name );
    }
    $checks[] = $name;
};
$render = static function ( $data ) {
    ob_start();
    get_template_part( 'template-parts/participation/content', null, $data );
    return ob_get_clean();
};
$defaults = sitio_cero_get_default_participacion_ciudadana_meta();
$legacy = $defaults['hero']['actions'];
foreach ( $legacy as &$item ) {
    unset( $item['icon'] );
}
unset( $item );
$expected = array( 'folder', 'document', 'form', 'screen', 'globe' );
$check( 'legacy icons follow destinations', array_map( 'sitio_cero_get_participacion_link_icon', $legacy ) === $expected );
$check( 'reordering preserves legacy icons', array_map( 'sitio_cero_get_participacion_link_icon', array_reverse( $legacy ) ) === array_reverse( $expected ) );
$check( 'unknown destination uses a safe link icon', 'link' === sitio_cero_get_participacion_link_icon( array( 'url' => '/new/' ) ) );
$check( 'explicit icon wins', 'globe' === sitio_cero_get_participacion_link_icon( array( 'url' => '#online', 'icon' => 'globe' ) ) );
$clean = sitio_cero_collect_participacion_link_items( array( '<b>Safe</b>' ), array( 'javascript:alert(1)' ), array( 'bad' ), array( '<svg onload=alert(1)>' ) );
$check( 'normalization rejects script URL and icon markup', 'Safe' === $clean[0]['label'] && '' === $clean[0]['url'] && '' === $clean[0]['icon'] && '' === $clean[0]['target'] );
$schema = sitio_cero_field_contracts()['handlers']['sitio_cero_save_participacion_ciudadana_meta']['fields']['sitio_cero_pc_hero_action_icon']['schema'];
$nodes = 0;
$check( 'icon contract rejects an unlisted value', ! sitio_cero_contract_shape_is_valid( array( 'injected' ), $schema, $nodes ) );

$fixtures = array();
foreach ( array( 0, 1, 5, 8 ) as $count ) {
    $data = $defaults;
    $items = array();
    for ( $i = 0; $i < $count; ++$i ) {
        $item = $legacy[ $i % 5 ];
        if ( 7 === $i ) {
            $item['label'] = str_repeat( 'Título extenso con información municipal ', 8 );
        }
        $items[] = $item;
    }
    $data['hero']['actions'] = $items;
    $html = $render( $data );
    $dom = new DOMDocument();
    @$dom->loadHTML( '<?xml encoding="UTF-8">' . $html );
    $xpath = new DOMXPath( $dom );
    $check( 'catalogue ' . $count . ' renders without adding real content', $count === $xpath->query( '//section[@id="accesos"]//a' )->length );
    $check( 'catalogue ' . $count . ' has decorative SVG only in quick links', $count === $xpath->query( '//section[@id="accesos"]//span[@aria-hidden="true"]/svg' )->length );
    if ( 0 === $count ) {
        $check( 'empty catalogue hides the section', 0 === $xpath->query( '//section[@id="accesos"]' )->length );
    }
    $fixtures[ $count ] = $html;
}

$posts = get_posts( array( 'post_type' => 'participacion_c', 'posts_per_page' => 1, 'fields' => 'ids' ) );
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
$check( 'existing post and authorized role available', ! empty( $posts ) && ! empty( $admins ) );
$post_id = $posts[0];
$original_meta = get_post_meta( $post_id );
$original_post = $_POST;
$original_user = get_current_user_id();
$writes = array();
$intercept = static function ( $check, $object_id, $key, $value ) use ( &$writes ) {
    $writes[ $key ] = $value;
    return true;
};
add_filter( 'update_post_metadata', $intercept, PHP_INT_MAX, 4 );
add_filter( 'delete_post_metadata', $intercept, PHP_INT_MAX, 4 );
try {
    wp_set_current_user( (int) $admins[0] );
    $_POST = array(
        'sitio_cero_participacion_ciudadana_meta_nonce' => wp_create_nonce( 'sitio_cero_save_participacion_ciudadana_meta' ),
        'sitio_cero_pc_hero_actions_present' => '1',
        'sitio_cero_pc_hero_action_label' => array( 'Segundo', 'Primero' ),
        'sitio_cero_pc_hero_action_url' => array( '#online', '/first/?a=1&b=2#part' ),
        'sitio_cero_pc_hero_action_target' => array( '', '_blank' ),
        'sitio_cero_pc_hero_action_icon' => array( 'screen', 'folder' ),
    );
    sitio_cero_save_participacion_ciudadana_meta( $post_id );
    $saved = $writes['sitio_cero_pc_hero_actions'] ?? array();
    $check( 'real save handler preserves order, icon and fragment', count( $saved ) === 2 && 'Segundo' === $saved[0]['label'] && 'screen' === $saved[0]['icon'] && '/first/?a=1&b=2#part' === $saved[1]['url'] );
    $writes = array();
    $_POST['sitio_cero_pc_hero_action_icon'] = array( 'unlisted' );
    sitio_cero_save_participacion_ciudadana_meta( $post_id );
    $check( 'real save handler rejects invalid icon before writing', empty( $writes ) );
    $_POST['sitio_cero_pc_hero_action_icon'] = array();
    $_POST['sitio_cero_pc_hero_action_label'] = array();
    $_POST['sitio_cero_pc_hero_action_url'] = array();
    $_POST['sitio_cero_pc_hero_action_target'] = array();
    sitio_cero_save_participacion_ciudadana_meta( $post_id );
    $check( 'empty catalogue persists explicitly', isset( $writes['sitio_cero_pc_hero_actions'] ) && array() === $writes['sitio_cero_pc_hero_actions'] );
    $writes = array();
    $_POST['sitio_cero_participacion_ciudadana_meta_nonce'] = 'invalid';
    sitio_cero_save_participacion_ciudadana_meta( $post_id );
    $check( 'invalid nonce cannot save', empty( $writes ) );
    wp_set_current_user( 0 );
    $_POST['sitio_cero_participacion_ciudadana_meta_nonce'] = wp_create_nonce( 'sitio_cero_save_participacion_ciudadana_meta' );
    sitio_cero_save_participacion_ciudadana_meta( $post_id );
    $check( 'unauthenticated visitor cannot save', empty( $writes ) );
} finally {
    remove_filter( 'update_post_metadata', $intercept, PHP_INT_MAX );
    remove_filter( 'delete_post_metadata', $intercept, PHP_INT_MAX );
    $_POST = $original_post;
    wp_set_current_user( $original_user );
}
$check( 'original metadata untouched', $original_meta === get_post_meta( $post_id ) );

ob_start();
?>
<div data-pc-repeater><div data-pc-list>
<?php foreach ( $legacy as $item ) { sitio_cero_render_participacion_quicklink_row( $item ); } ?>
</div><button type="button" data-pc-add>Agregar acceso</button>
<template data-pc-template><?php sitio_cero_render_participacion_quicklink_row(); ?></template></div>
<?php
$editor = ob_get_clean();
echo wp_json_encode( array( 'status' => 'passed', 'checks' => $checks, 'fixtures' => $fixtures, 'editor' => $editor ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
