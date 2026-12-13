<?php
/**
 * Exact landing route for Participación Ciudadana; all other routes are retained.
 *
 * @package Sitio_Cero_Content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Locate the published landing entry without changing its slug or type.
 *
 * @return WP_Post|null Landing entry, or null when unavailable or conflicting.
 */
function sitio_cero_get_participacion_landing_post() {
	if ( ! get_option( 'permalink_structure' ) ) {
		return null;
	}

	$post = get_page_by_path( 'participacion-ciudadana', OBJECT, 'participacion_c' );
	if ( ! $post || ! is_post_publicly_viewable( $post ) ) {
		return null;
	}

	$conflicts = get_posts(
		array(
			'post_type'      => array( 'page', 'post' ),
			'post_status'    => 'publish',
			'post_parent'    => 0,
			'name'           => 'participacion-ciudadana',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	return $conflicts ? null : $post;
}

/**
 * Prepend one exact route while preserving every existing rule and its order.
 *
 * The option filter supports installed sites without flushing their saved rules.
 * The generation filter retains the route after a future explicit flush.
 *
 * @param array|false $rules Existing rewrite rules.
 * @return array|false Rules with only the landing route added.
 */
function sitio_cero_participacion_landing_rules( $rules ) {
	if ( ! is_array( $rules ) ) {
		return $rules;
	}

	$post = sitio_cero_get_participacion_landing_post();
	if ( ! $post ) {
		return $rules;
	}

	return array( 'participacion-ciudadana/?$' => 'index.php?post_type=participacion_c&p=' . $post->ID ) + $rules;
}
add_filter( 'option_rewrite_rules', 'sitio_cero_participacion_landing_rules' );
add_filter( 'rewrite_rules_array', 'sitio_cero_participacion_landing_rules' );

/**
 * Generate the short permalink for this entry only, including native canonicals.
 *
 * @param string  $url       Existing permalink.
 * @param WP_Post $post      Entry being linked.
 * @param bool    $leavename Whether the editor needs a slug placeholder.
 * @return string Permalink.
 */
function sitio_cero_participacion_landing_link( $url, $post, $leavename ) {
	if ( $leavename || 'participacion_c' !== $post->post_type || 'participacion-ciudadana' !== $post->post_name ) {
		return $url;
	}

	$landing = sitio_cero_get_participacion_landing_post();
	if ( ! $landing || $landing->ID !== $post->ID ) {
		return $url;
	}

	return home_url( user_trailingslashit( 'participacion-ciudadana', 'single' ) );
}
add_filter( 'post_type_link', 'sitio_cero_participacion_landing_link', 10, 3 );

/**
 * Read the original post-type permalink structure for technical endpoints.
 *
 * @param WP_Post $post Landing entry.
 * @return string Original permalink, or an empty string without a structure.
 */
function sitio_cero_participacion_legacy_permalink( $post ) {
	global $wp_rewrite;
	$structure = $wp_rewrite->get_extra_permastruct( 'participacion_c' );
	return $structure ? home_url( user_trailingslashit( str_replace( '%participacion_c%', $post->post_name, $structure ), 'single' ) ) : '';
}

/**
 * Keep the existing embed endpoint instead of creating a conflicting new path.
 *
 * @param string  $url  Generated embed URL.
 * @param WP_Post $post Embedded entry.
 * @return string Embed URL.
 */
function sitio_cero_participacion_embed_link( $url, $post ) {
	if ( 'participacion_c' !== $post->post_type || 'participacion-ciudadana' !== $post->post_name ) {
		return $url;
	}
	$landing = sitio_cero_get_participacion_landing_post();
	$short   = get_permalink( $post );
	$legacy  = sitio_cero_participacion_legacy_permalink( $post );
	return $landing && $landing->ID === $post->ID && $legacy && str_starts_with( $url, $short )
		? $legacy . substr( $url, strlen( $short ) ) : $url;
}
add_filter( 'post_embed_url', 'sitio_cero_participacion_embed_link', 10, 2 );

/**
 * Keep native comment-feed links on their original endpoint paths.
 *
 * @param string $url Generated comments-feed URL.
 * @return string Comments-feed URL.
 */
function sitio_cero_participacion_comments_feed_link( $url ) {
	$post = sitio_cero_get_participacion_landing_post();
	if ( ! $post ) {
		return $url;
	}
	$short = trailingslashit( get_permalink( $post ) );
	if ( ! str_starts_with( $url, $short ) || ! preg_match( '~^feed(?:/(?:rdf|rss|rss2|atom))?/?$~D', substr( $url, strlen( $short ) ) ) ) {
		return $url;
	}
	$legacy = sitio_cero_participacion_legacy_permalink( $post );
	return $legacy ? trailingslashit( $legacy ) . substr( $url, strlen( $short ) ) : $url;
}
add_filter( 'post_comments_feed_link', 'sitio_cero_participacion_comments_feed_link' );

/**
 * Calculate the one supported legacy redirect, retaining the query string.
 *
 * @param string $request Relative request path, as parsed by WordPress.
 * @param string $query   Optional query string.
 * @return string Redirect URL, or an empty string for any other request.
 */
function sitio_cero_participacion_legacy_redirect_url( $request, $query = '' ) {
	$post = sitio_cero_get_participacion_landing_post();
	if ( ! $post ) {
		return '';
	}
	$legacy = sitio_cero_participacion_legacy_permalink( $post );
	$path   = trim( substr( $legacy, strlen( trailingslashit( home_url() ) ) ), '/' );
	if ( '' === $path || trim( $request, '/' ) !== $path ) {
		return '';
	}

	$url = home_url( user_trailingslashit( 'participacion-ciudadana', 'single' ) );
	return esc_url_raw( $url . ( '' !== $query ? '?' . $query : '' ) );
}

/**
 * Redirect legacy GET/HEAD requests while leaving previews and endpoints intact.
 */
function sitio_cero_redirect_participacion_legacy_url() {
	if ( ! is_singular( 'participacion_c' ) || is_preview() || is_feed() || is_embed() || is_trackback() ) {
		return;
	}

	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	if ( ! in_array( $method, array( 'get', 'head' ), true ) ) {
		return;
	}

	$post = sitio_cero_get_participacion_landing_post();
	if ( ! $post || get_queried_object_id() !== $post->ID ) {
		return;
	}

	global $wp;
	$request = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$query   = wp_parse_url( $request, PHP_URL_QUERY );
	$url     = sitio_cero_participacion_legacy_redirect_url( $wp->request, is_string( $query ) ? $query : '' );
	if ( $url && wp_safe_redirect( $url, 301 ) ) {
		exit;
	}
}
add_action( 'template_redirect', 'sitio_cero_redirect_participacion_legacy_url', 1 );
