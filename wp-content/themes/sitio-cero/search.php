<?php
/**
 * Render the search template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
$input                   = sitio_cero_search_input( get_search_query( false ) );
$search_term             = $input['display'];
$search_tokens           = $input['tokens'];
$sanitized_search_term   = $input['query'];
$search_normalized_clean = $sanitized_search_term;
$results_query           = $wp_query;
$total_internal_results  = (int) $results_query->found_posts;
$paged                   = max( 1, (int) get_query_var( 'paged' ) );
$total_pages             = max( 1, (int) $results_query->max_num_pages );
$site_host               = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
if ( ! is_string( $site_host ) || '' === trim( $site_host ) ) {
	$site_host = '';
}

$google_base_query = '' !== $sanitized_search_term ? $sanitized_search_term : $search_term;
if ( $site_host !== '' ) {
	$google_base_query .= ' site:' . $site_host;
}

$google_maps_query       = '' !== $sanitized_search_term ? $sanitized_search_term : $search_term;
$google_web_url          = 'https://www.google.com/search?q=' . rawurlencode( $google_base_query );
$google_news_url         = 'https://www.google.com/search?tbm=nws&q=' . rawurlencode( $google_base_query );
$google_images_url       = 'https://www.google.com/search?tbm=isch&q=' . rawurlencode( $google_base_query );
$google_maps_url         = 'https://www.google.com/maps/search/' . rawurlencode( $google_maps_query );
$related_news_categories = array();
$related_taxonomies      = array();

if ( '' !== $sanitized_search_term ) {
	$public_taxonomies = get_taxonomies( array( 'public' => true ), 'objects' );
	if ( is_array( $public_taxonomies ) ) {
		foreach ( $public_taxonomies as $taxonomy => $taxonomy_object ) {
			if ( ! is_string( $taxonomy ) || '' === $taxonomy || ! ( $taxonomy_object instanceof WP_Taxonomy ) ) {
				continue;
			}

			$terms_lookup_values = array( $sanitized_search_term );
			foreach ( $search_tokens as $token ) {
				if ( strlen( $token ) < 2 ) {
					continue;
				}
				$terms_lookup_values[] = $token;
			}
			$terms_lookup_values = array_values( array_unique( array_filter( array_map( 'trim', $terms_lookup_values ) ) ) );

			$terms              = get_terms(
				array(
					'taxonomy'                 => $taxonomy,
					'hide_empty'               => false,
					'number'                   => 18,
					'sitio_cero_search_tokens' => $search_tokens,
				)
			);
			$taxonomy_terms_map = is_wp_error( $terms ) ? array() : $terms;

			foreach ( $taxonomy_terms_map as $term ) {
				if ( ! $term instanceof WP_Term ) {
					continue;
				}

				$term_name_normalized = remove_accents( (string) $term->name );
				$term_slug_normalized = remove_accents( (string) $term->slug );
				if ( function_exists( 'mb_strtolower' ) ) {
					$term_name_normalized = mb_strtolower( $term_name_normalized, 'UTF-8' );
					$term_slug_normalized = mb_strtolower( $term_slug_normalized, 'UTF-8' );
				} else {
					$term_name_normalized = strtolower( $term_name_normalized );
					$term_slug_normalized = strtolower( $term_slug_normalized );
				}

				$score = 0;
				if ( '' !== $search_normalized_clean && false !== strpos( $term_name_normalized, $search_normalized_clean ) ) {
					$score += 140;
				}
				if ( '' !== $search_normalized_clean && false !== strpos( $term_slug_normalized, $search_normalized_clean ) ) {
					$score += 130;
				}

				foreach ( $search_tokens as $token ) {
					if ( '' === $token ) {
						continue;
					}

					if ( false !== strpos( $term_name_normalized, $token ) ) {
						$score += 35;
					} elseif ( false !== strpos( $term_slug_normalized, $token ) ) {
						$score += 30;
					}
				}

				if ( false !== strpos( $search_normalized_clean, 'noticia' ) && 'categoria_noticia' === $taxonomy && 'noticias' === $term->slug ) {
					$score += 210;
				}

				if ( $score <= 0 ) {
					continue;
				}

				$term_link = get_term_link( $term );
				if ( is_wp_error( $term_link ) ) {
					continue;
				}

				$term_key       = $taxonomy . '|' . (string) $term->term_id;
				$taxonomy_label = isset( $taxonomy_object->labels->singular_name )
					? (string) $taxonomy_object->labels->singular_name
					: (string) $taxonomy_object->label;

				$candidate = array(
					'name'           => (string) $term->name,
					'url'            => (string) $term_link,
					'count'          => (int) $term->count,
					'score'          => (int) $score,
					'taxonomy_label' => $taxonomy_label,
					'taxonomy'       => $taxonomy,
				);

				if ( ! isset( $related_taxonomies[ $term_key ] ) || $candidate['score'] > (int) $related_taxonomies[ $term_key ]['score'] ) {
					$related_taxonomies[ $term_key ] = $candidate;
				}
			}
		}
	}
}

if ( ! empty( $related_taxonomies ) ) {
	$related_news_categories = array_values( $related_taxonomies );
	usort(
		$related_news_categories,
		static function ( $left, $right ) {
			$left_score  = isset( $left['score'] ) ? (int) $left['score'] : 0;
			$right_score = isset( $right['score'] ) ? (int) $right['score'] : 0;

			if ( $left_score === $right_score ) {
				$left_name  = isset( $left['name'] ) ? (string) $left['name'] : '';
				$right_name = isset( $right['name'] ) ? (string) $right['name'] : '';
				return strcmp( $left_name, $right_name );
			}

			return $right_score <=> $left_score;
		}
	);

	$related_news_categories = array_slice( $related_news_categories, 0, 10 );
}
?>

<main id="content" class="site-main section container search-results-page">
	<header class="section__header search-results-page__header">
		<h1><?php esc_html_e( 'Resultados de búsqueda', 'sitio-cero' ); ?></h1>
		<?php if ( '' !== $search_term ) : ?>
			<p class="search-results-page__query">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Consulta: "%s"', 'sitio-cero' ),
					esc_html( $search_term )
				);
				?>
			</p>
		<?php endif; ?>
	</header>

	<div class="search-results-page__layout">
		<section class="search-results-page__internal">
			<h2><?php esc_html_e( 'Resultados en el sitio', 'sitio-cero' ); ?></h2>
			<p class="search-results-page__total"><?php printf( esc_html( /* translators: %s: formatted result count. */ _n( '%s resultado', '%s resultados', $total_internal_results, 'sitio-cero' ) ), esc_html( number_format_i18n( $total_internal_results ) ) ); ?></p>

			<?php if ( ! empty( $related_news_categories ) ) : ?>
				<div class="search-results-page__taxonomy">
					<h3><?php esc_html_e( 'Categorías relacionadas', 'sitio-cero' ); ?></h3>
					<ul class="search-results-page__taxonomy-list">
						<?php foreach ( $related_news_categories as $related_category ) : ?>
							<li class="search-results-page__taxonomy-item">
								<a class="search-results-page__taxonomy-link" href="<?php echo esc_url( (string) $related_category['url'] ); ?>">
									<span class="search-results-page__taxonomy-name"><?php echo esc_html( (string) $related_category['name'] ); ?></span>
									<?php if ( ! empty( $related_category['taxonomy_label'] ) ) : ?>
										<span class="search-results-page__taxonomy-type"><?php echo esc_html( (string) $related_category['taxonomy_label'] ); ?></span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $results_query instanceof WP_Query && $results_query->have_posts() ) : ?>
				<div class="posts-grid search-results-page__grid">
					<?php
					while ( $results_query->have_posts() ) :
						$results_query->the_post();
						?>
						<?php $result_permalink = get_permalink(); ?>
						<article <?php post_class( 'post-card news-card' ); ?>>
							<a class="news-card__media" href="<?php echo esc_url( $result_permalink ); ?>" aria-label="<?php the_title_attribute(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php
									the_post_thumbnail(
										'medium_large',
										array(
											'class'   => 'news-card__image',
											'loading' => 'lazy',
										)
									);
									?>
								<?php else : ?>
									<span class="news-card__image news-card__image--placeholder"><?php esc_html_e( 'Sin imagen', 'sitio-cero' ); ?></span>
								<?php endif; ?>
							</a>
							<div class="news-card__body">
								<p class="news-card__meta">
									<?php
									$post_type_object = get_post_type_object( get_post_type() );
									echo esc_html( $post_type_object instanceof WP_Post_Type ? $post_type_object->labels->singular_name : __( 'Contenido', 'sitio-cero' ) );
									?>
								</p>
								<h3 class="news-card__title"><a href="<?php echo esc_url( $result_permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
								<a class="news-card__link post-card__link" href="<?php echo esc_url( $result_permalink ); ?>"><?php esc_html_e( 'Ver resultado', 'sitio-cero' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<div class="search-results-page__pagination">
					<?php
					$pagination = paginate_links(
						array(
							'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
							'format'    => '?paged=%#%',
							'current'   => $paged,
							'total'     => max( 1, $total_pages ),
							'mid_size'  => 1,
							'prev_text' => __( 'Anterior', 'sitio-cero' ),
							'next_text' => __( 'Siguiente', 'sitio-cero' ),
							'type'      => 'list',
							'add_args'  => array(
								's'              => $search_term,
								'mostrar_google' => isset( $_GET['mostrar_google'] ) && is_string( $_GET['mostrar_google'] ) ? sanitize_text_field( wp_unslash( $_GET['mostrar_google'] ) ) : '',
							),
						)
					);
					if ( is_string( $pagination ) && '' !== trim( $pagination ) ) {
						echo wp_kses_post( $pagination );
					}
					?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<div class="search-results-page__empty">
					<p><?php esc_html_e( 'No encontramos resultados internos para esta búsqueda.', 'sitio-cero' ); ?></p>
				</div>
			<?php endif; ?>
		</section>

		<aside class="search-results-page__google">
			<h2><?php esc_html_e( 'Resultados en Google', 'sitio-cero' ); ?></h2>
			<p><?php esc_html_e( 'Puedes complementar la búsqueda con Google para encontrar más referencias relacionadas.', 'sitio-cero' ); ?></p>

			<a class="button search-results-page__google-main-link" href="<?php echo esc_url( $google_web_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Abrir resultados web en Google', 'sitio-cero' ); ?>
			</a>

			<ul class="search-results-page__google-links">
				<li><a href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver noticias en Google', 'sitio-cero' ); ?></a></li>
				<li><a href="<?php echo esc_url( $google_images_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver imágenes en Google', 'sitio-cero' ); ?></a></li>
				<li><a href="<?php echo esc_url( $google_maps_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ver ubicaciones en Google Maps', 'sitio-cero' ); ?></a></li>
			</ul>
		</aside>
	</div>
</main>

<?php
get_footer();
