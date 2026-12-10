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

<section id="noticias" class="municipal-home__section municipal-home__section--tinted">
	<div class="container">
		<div class="municipal-home__heading">
			<h2><?php esc_html_e( 'Noticias de Concepción', 'sitio-cero' ); ?></h2>
			<?php if ( $news_archive_url ) : ?>
				<a class="municipal-home__text-link" href="<?php echo esc_url( $news_archive_url ); ?>"><?php esc_html_e( 'Todas las noticias', 'sitio-cero' ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>

		<?php if ( $latest_news->have_posts() ) : ?>
			<div class="municipal-home__news">
				<?php while ( $latest_news->have_posts() ) : ?>
					<?php $latest_news->the_post(); ?>
					<article class="municipal-news">
						<a class="municipal-news__link" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php
								the_post_thumbnail(
									'medium_large',
									array(
										'class'   => 'municipal-news__image',
										'alt'     => '',
										'loading' => 'lazy',
										'sizes'   => '(max-width: 550px) 92vw, (max-width: 925px) 46vw, 400px',
									)
								);
								?>
							<?php endif; ?>
							<div class="municipal-news__body">
								<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F, Y' ) ); ?></time>
								<h3><?php the_title(); ?></h3>
								<span class="municipal-news__arrow" aria-hidden="true">↗</span>
							</div>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aún no hay noticias publicadas.', 'sitio-cero' ); ?></p>
		<?php endif; ?>
	</div>
</section>
