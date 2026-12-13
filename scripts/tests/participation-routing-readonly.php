<?php
/**
 * Read-only checks for the exact participation route after loading wp-load.php.
 * An optional $baseline array records the state before installing the fix.
 */

defined( 'ABSPATH' ) || exit;

$checks = array();
$check = static function ( $name, $condition ) use ( &$checks ) {
    if ( ! $condition ) {
        throw new RuntimeException( $name );
    }
    $checks[] = $name;
};
global $wpdb, $wp_rewrite;
$raw = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", 'rewrite_rules' ) );
$rules = maybe_unserialize( $raw );
$landing = sitio_cero_get_participacion_landing_post();
$check( 'published landing is available', $landing instanceof WP_Post );
$short = home_url( user_trailingslashit( 'participacion-ciudadana', 'single' ) );
$check( 'published permalink uses the short URL', get_permalink( $landing ) === $short );
$check( 'native canonical matches the short URL', wp_get_canonical_url( $landing ) === $short );
$effective = sitio_cero_participacion_landing_rules( $rules );
$key = 'participacion-ciudadana/?$';
$check( 'only the exact landing rule is prepended', array_key_first( $effective ) === $key && $effective[$key] === 'index.php?post_type=participacion_c&p=' . $landing->ID );
$unchanged = $effective;
$original = $rules;
unset( $unchanged[$key], $original[$key] );
$check( 'all other rules and their order are identical', $original === $unchanged );
$check( 'rule insertion is idempotent', sitio_cero_participacion_landing_rules( $effective ) === $effective );
$check( 'missing stored rules retain WordPress regeneration behavior', false === sitio_cero_participacion_landing_rules( false ) );
$legacy = home_url( '/participacion-ciudadana/participacion-ciudadana/' );
$check( 'legacy URL redirects to the short URL', sitio_cero_participacion_legacy_redirect_url( 'participacion-ciudadana/participacion-ciudadana' ) === $short );
$check( 'tracking query is retained', sitio_cero_participacion_legacy_redirect_url( 'participacion-ciudadana/participacion-ciudadana/', 'utm_source=prueba&ref=a%20b' ) === $short . '?utm_source=prueba&ref=a%20b' );
foreach ( array( 'participacion-ciudadana', 'participacion-ciudadana/otra', 'noticias', 'participacion-ciudadana/participacion-ciudadana/feed' ) as $request ) {
    $check( 'no legacy redirect for ' . $request, '' === sitio_cero_participacion_legacy_redirect_url( $request ) );
}
$sample = clone $landing;
$sample->post_name = 'otra-entrada';
$check( 'other participation entry retains its URL', $legacy === sitio_cero_participacion_landing_link( $legacy, $sample, false ) );
$sample->post_type = 'page';
$sample->post_name = 'participacion-ciudadana';
$check( 'other post type retains its URL', $legacy === sitio_cero_participacion_landing_link( $legacy, $sample, false ) );
$check( 'editor placeholder is not rewritten', $legacy === sitio_cero_participacion_landing_link( $legacy, $landing, true ) );

$endpoints = array( 'embed' => get_post_embed_url( $landing ), 'feed' => get_post_comments_feed_link( $landing->ID ), 'atom' => get_post_comments_feed_link( $landing->ID, 'atom' ) );
remove_filter( 'post_type_link', 'sitio_cero_participacion_landing_link', 10 );
try {
    $check( 'native embed path is retained', get_post_embed_url( $landing ) === $endpoints['embed'] );
    $check( 'native comments-feed path is retained', get_post_comments_feed_link( $landing->ID ) === $endpoints['feed'] );
    $check( 'native Atom-feed path is retained', get_post_comments_feed_link( $landing->ID, 'atom' ) === $endpoints['atom'] );
} finally {
    add_filter( 'post_type_link', 'sitio_cero_participacion_landing_link', 10, 3 );
}
$other_feed = $short . 'feed/feed/';
$check( 'a feed belonging to another participation slug is untouched', sitio_cero_participacion_comments_feed_link( $other_feed ) === $other_feed );
$other_embed = $short . 'otra-entrada/embed/';
$sample->post_type = 'participacion_c';
$sample->post_name = 'otra-entrada';
$check( 'another participation embed is untouched', sitio_cero_participacion_embed_link( $other_embed, $sample ) === $other_embed );

add_filter( 'option_permalink_structure', '__return_empty_string' );
try {
    $check( 'plain permalink mode keeps native routing', null === sitio_cero_get_participacion_landing_post() && $rules === sitio_cero_participacion_landing_rules( $rules ) );
} finally {
    remove_filter( 'option_permalink_structure', '__return_empty_string' );
}

$collision = static function ( $posts, $query ) {
    return 'participacion-ciudadana' === $query->get( 'name' ) && array( 'page', 'post' ) === $query->get( 'post_type' ) ? array( 999999 ) : $posts;
};
add_filter( 'posts_pre_query', $collision, 10, 2 );
try {
    $check( 'a conflicting published page or post keeps its route', null === sitio_cero_get_participacion_landing_post() && $rules === sitio_cero_participacion_landing_rules( $rules ) && $legacy === sitio_cero_participacion_landing_link( $legacy, $landing, false ) );
} finally {
    remove_filter( 'posts_pre_query', $collision, 10 );
}

$links_checked = 0;
if ( isset( $baseline ) && is_array( $baseline ) ) {
    $check( 'saved rewrite option unchanged', $baseline['rules_sha256'] === hash( 'sha256', (string) $raw ) );
    $check( 'global permalink setting unchanged', $baseline['permalink_structure'] === get_option( 'permalink_structure' ) );
    $check( 'all post-type permalink structures unchanged', $baseline['permastructs'] === $wp_rewrite->extra_permastructs );
    $check( 'landing record is unchanged', $baseline['post_144'] === get_object_vars( get_post( $baseline['post_144']['ID'] ) ) );
    $check( 'landing metadata is unchanged', $baseline['meta_144'] === get_post_meta( $baseline['post_144']['ID'] ) );
    foreach ( $baseline['posts'] as $item ) {
        if ( $item['id'] !== $landing->ID ) {
            $check( 'permalink retained for post ' . $item['id'], $item['url'] === get_permalink( $item['id'] ) );
            ++$links_checked;
        }
    }
    foreach ( $baseline['archives'] as $type => $url ) {
        $check( 'archive retained for ' . $type, $url === get_post_type_archive_link( $type ) );
    }
}

echo wp_json_encode( array( 'status' => 'passed', 'landing_id' => $landing->ID, 'canonical' => $short, 'other_links_checked' => $links_checked, 'checks' => $checks ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
