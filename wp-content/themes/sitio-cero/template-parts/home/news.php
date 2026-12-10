<?php
/**
 * Latest municipal news on the front page.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$news_archive_url = get_post_type_archive_link( 'noticia' );
$news_category    = get_term_by( 'slug', 'noticias', 'categoria_noticia' );
$news_args        = array(
	'post_type'           => 'noticia',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'orderby'             => array(
		'date' => 'DESC',
		'ID'   => 'DESC',
	),
);

if ( $news_category instanceof WP_Term ) {
	$news_category_link = get_term_link( $news_category );
	if ( ! is_wp_error( $news_category_link ) ) {
		$news_archive_url = $news_category_link;
	}
	// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Keep the three homepage cards in the same category as their archive link.
	$news_args['tax_query'] = array(
		array(
			'taxonomy' => 'categoria_noticia',
			'field'    => 'term_id',
			'terms'    => $news_category->term_id,
		),
	);
}

$latest_news = new WP_Query( $news_args );
?>

<div class="municipal-home__section--tinted">
	<section id="noticias" class="news-editorial" aria-labelledby="noticias-editorial-title">
		<div class="news-editorial__layout">
			<header class="municipal-home__heading news-editorial__header">
				<h2 id="noticias-editorial-title" class="news-editorial__heading"><span><?php esc_html_e( 'Noticias', 'sitio-cero' ); ?></span> <span><?php esc_html_e( 'Concepción', 'sitio-cero' ); ?></span></h2>
				<?php if ( $news_archive_url ) : ?>
					<a class="news-editorial__pill news-editorial__view-all" href="<?php echo esc_url( $news_archive_url ); ?>"><?php esc_html_e( 'Ver todas', 'sitio-cero' ); ?></a>
				<?php endif; ?>
			</header>

			<?php if ( $latest_news->have_posts() ) : ?>
				<?php
				$multiple_news = $latest_news->post_count > 1;
				$image_sizes   = '(max-width: 639px) 90vw, (max-width: 1013px) 44vw, 23vw';
				?>
				<div class="news-editorial__carousel"
					<?php if ( $multiple_news ) : ?>
						role="region" aria-roledescription="<?php esc_attr_e( 'carrusel', 'sitio-cero' ); ?>" aria-label="<?php esc_attr_e( 'Últimas noticias municipales', 'sitio-cero' ); ?>" data-editorial-news
					<?php endif; ?>
				>
					<div id="noticias-editorial-list" class="news-editorial__track"
						<?php if ( $multiple_news ) : ?>
							role="group" aria-label="<?php esc_attr_e( 'Desplazamiento de noticias', 'sitio-cero' ); ?>" tabindex="0"
						<?php endif; ?>
					>
						<?php while ( $latest_news->have_posts() ) : ?>
							<?php
							$latest_news->the_post();
							$article_title = wp_strip_all_tags( get_the_title() );
							$title_id      = 'noticias-editorial-' . get_the_ID();
							$permalink     = esc_url( get_permalink() );
							$image         = get_the_post_thumbnail(
								get_the_ID(),
								'medium_large',
								array(
									'class'    => 'news-editorial__image',
									'loading'  => 'lazy',
									'decoding' => 'async',
									'sizes'    => $image_sizes,
								)
							);
							?>
							<article class="news-editorial__card" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
								<?php if ( $image ) : ?>
									<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_the_post_thumbnail(). ?>
								<?php else : ?>
									<img class="news-editorial__image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama-760.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama-760.webp' ) ); ?> 760w, <?php echo esc_url( get_theme_file_uri( '/assets/images/concepcion-panorama.webp' ) ); ?> 1332w" sizes="<?php echo esc_attr( $image_sizes ); ?>" width="1332" height="453" alt="" loading="lazy" decoding="async">
								<?php endif; ?>
								<time class="news-editorial__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
								<h3 class="news-editorial__title" id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $article_title ); ?></h3>
								<?php if ( $permalink ) : ?>
									<?php
									/* translators: %s: News publication title. */
									$cta_label = sprintf( __( 'Leer más sobre %s', 'sitio-cero' ), $article_title );
									?>
									<a class="news-editorial__pill news-editorial__cta" href="<?php echo $permalink; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before the conditional. ?>" aria-label="<?php echo esc_attr( $cta_label ); ?>"><?php esc_html_e( 'Leer más', 'sitio-cero' ); ?></a>
								<?php endif; ?>
							</article>
						<?php endwhile; ?>
					</div>
					<?php if ( $multiple_news ) : ?>
						<div class="news-editorial__controls" role="group" aria-label="<?php esc_attr_e( 'Navegación de noticias', 'sitio-cero' ); ?>" hidden>
							<button type="button" data-news-editorial-step="-1" aria-controls="noticias-editorial-list" aria-label="<?php esc_attr_e( 'Noticia anterior', 'sitio-cero' ); ?>">
								<span class="material-symbols-rounded" aria-hidden="true">chevron_left</span>
							</button>
							<button type="button" data-news-editorial-step="1" aria-controls="noticias-editorial-list" aria-label="<?php esc_attr_e( 'Siguiente noticia', 'sitio-cero' ); ?>">
								<span class="material-symbols-rounded" aria-hidden="true">chevron_right</span>
							</button>
						</div>
						<p class="screen-reader-text" role="status" data-news-editorial-status></p>
					<?php endif; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Aún no hay noticias publicadas.', 'sitio-cero' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</div>
