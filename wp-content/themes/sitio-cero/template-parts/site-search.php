<?php
/**
 * Advanced public search, displayed inline or in the header.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$inline      = 'inline' === ( $args['placement'] ?? '' );
$input_id    = $inline ? 'municipal-home-search' : 'site-header-search-input';
$copy        = $inline ? ( $args['copy'] ?? array() ) : array();
$label       = $copy['label'] ?? ( $inline ? __( 'Busca trámites, servicios o noticias.', 'sitio-cero' ) : __( 'Buscar en el sitio', 'sitio-cero' ) );
$placeholder = $copy['placeholder'] ?? ( $inline ? __( 'Ej. permiso de circulación', 'sitio-cero' ) : __( 'Buscar noticias, direcciones, avisos...', 'sitio-cero' ) );
$submit      = $copy['submit'] ?? __( 'Buscar', 'sitio-cero' );
?>
<search
	class="<?php echo $inline ? 'municipal-home__search-shell' : 'site-header-search-shell'; ?>"
	aria-label="<?php echo esc_attr( $inline ? __( 'Buscador de la portada', 'sitio-cero' ) : __( 'Buscador de la cabecera', 'sitio-cero' ) ); ?>"
	data-site-search
	data-search-endpoint="<?php echo esc_url( rest_url( 'wp/v2/search' ) ); ?>"
	data-search-types="<?php echo esc_attr( implode( ',', sitio_cero_search_post_types() ) ); ?>"
>
	<?php if ( ! $inline ) : ?>
		<button
			class="site-header-search-btn"
			type="button"
			aria-expanded="false"
			aria-controls="site-header-search-panel"
			aria-label="<?php esc_attr_e( 'Abrir buscador', 'sitio-cero' ); ?>"
			data-search-trigger
		>
			<span class="material-symbols-rounded site-header-search-btn__icon" aria-hidden="true">search</span>
			<span class="site-header-search-btn__label"><?php esc_html_e( 'Buscar', 'sitio-cero' ); ?></span>
		</button>
		<div class="site-header-search-panel" id="site-header-search-panel" data-search-panel inert>
	<?php endif; ?>

	<form
		class="<?php echo $inline ? 'municipal-home__search' : 'site-header-search-form'; ?>"
		action="<?php echo esc_url( home_url( '/' ) ); ?>"
		method="get"
		aria-labelledby="<?php echo esc_attr( $input_id . '-label' ); ?>"
		data-search-form
	>
		<label class="<?php echo $inline ? 'municipal-home__search-label' : 'site-header-search-form__label'; ?>" id="<?php echo esc_attr( $input_id . '-label' ); ?>" for="<?php echo esc_attr( $input_id ); ?>">
			<?php echo esc_html( $label ); ?>
		</label>
		<div class="<?php echo $inline ? 'municipal-home__search-row' : 'site-header-search-form__row'; ?>">
			<input
				id="<?php echo esc_attr( $input_id ); ?>"
				class="<?php echo $inline ? 'municipal-home__search-input' : 'site-header-search-form__input'; ?>"
				type="search"
				name="s"
				enterkeyhint="search"
				autocomplete="off"
				maxlength="160"
				placeholder="<?php echo esc_attr( $placeholder ); ?>"
				data-search-input
				required
			>
			<input type="hidden" name="mostrar_google" value="1">
			<button class="<?php echo $inline ? 'municipal-home__search-submit' : 'site-header-search-form__submit'; ?>" type="submit">
				<?php if ( $inline ) : ?>
					<span class="material-symbols-rounded" aria-hidden="true">search</span>
				<?php endif; ?>
			<?php echo esc_html( $submit ); ?>
			</button>
		</div>
	</form>

	<div class="site-header-search-suggest" data-search-suggestions-panel hidden>
		<p class="site-header-search-suggest__title" id="<?php echo esc_attr( $input_id . '-suggestions-label' ); ?>"><?php esc_html_e( 'Búsquedas recomendadas', 'sitio-cero' ); ?></p>
		<ul class="site-header-search-suggest__list" aria-labelledby="<?php echo esc_attr( $input_id . '-suggestions-label' ); ?>" data-search-suggestions></ul>
	</div>

	<?php if ( ! $inline ) : ?>
		</div>
	<?php endif; ?>
</search>
