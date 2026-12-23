<?php
/**
 * Render the single direccion municipal template.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<main id="content" class="site-main dm-single municipal-redesign dm-redesign">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<?php
			$post_id = get_the_ID();

			$director_label = get_post_meta( $post_id, 'sitio_cero_direccion_director_label', true );
			$director_label = is_string( $director_label ) ? trim( $director_label ) : '';
			if ( '' === $director_label ) {
				$director_label = __( 'Director o directora', 'sitio-cero' );
			}

			$director    = get_post_meta( $post_id, 'sitio_cero_direccion_director', true );
			$profesion   = get_post_meta( $post_id, 'sitio_cero_direccion_profesion', true );
			$telefonos   = get_post_meta( $post_id, 'sitio_cero_direccion_telefonos', true );
			$email       = get_post_meta( $post_id, 'sitio_cero_direccion_email', true );
			$direccion   = get_post_meta( $post_id, 'sitio_cero_direccion_direccion', true );
			$mapa_url    = get_post_meta( $post_id, 'sitio_cero_direccion_mapa_url', true );
			$custom_html = get_post_meta( $post_id, 'sitio_cero_direccion_custom_html', true );

			if ( ! is_string( $director ) ) {
				$director = '';
			}
			if ( ! is_string( $profesion ) ) {
				$profesion = '';
			}
			if ( ! is_array( $telefonos ) ) {
				$telefonos = array();
			}
			if ( ! is_string( $email ) ) {
				$email = '';
			}
			if ( ! is_string( $direccion ) ) {
				$direccion = '';
			}
			if ( ! is_string( $mapa_url ) ) {
				$mapa_url = '';
			}
			if ( ! is_string( $custom_html ) ) {
				$custom_html = '';
			}

			$telefonos     = array_values( array_filter( $telefonos, static fn( $phone ) => is_string( $phone ) && '' !== trim( $phone ) ) );
			$map_src       = '';
			$clean_map_url = esc_url_raw( $mapa_url, array( 'http', 'https' ) );
			if ( ! preg_match( '#^https?://#i', $clean_map_url ) ) {
				$clean_map_url = '';
			}
			if ( '' !== $clean_map_url ) {
				$map_src = $clean_map_url;
			} elseif ( '' !== trim( $direccion ) ) {
				$map_src = 'https://www.google.com/maps?q=' . rawurlencode( $direccion ) . '&output=embed';
			}
			$map_link = '';
			if ( '' !== $clean_map_url ) {
				$map_link = $clean_map_url;
			} elseif ( '' !== trim( $direccion ) ) {
				$map_link = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $direccion );
			}

			if ( preg_match( '/!2d(-?[0-9.]+)!3d(-?[0-9.]+)/', $clean_map_url, $coordinates ) && abs( (float) $coordinates[1] ) <= 180 && abs( (float) $coordinates[2] ) <= 90 ) {
				$map_link = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $coordinates[2] . ',' . $coordinates[1] );
			}

			$recursos_titulo = get_post_meta( $post_id, 'sitio_cero_direccion_recursos_titulo', true );
			$resource_blocks = function_exists( 'sitio_cero_get_direccion_resource_blocks' )
			? sitio_cero_get_direccion_resource_blocks( $post_id )
			: array();
			$sections        = function_exists( 'sitio_cero_get_direccion_sections' )
			? sitio_cero_get_direccion_sections( $post_id )
			: array();

			if ( ! is_string( $recursos_titulo ) ) {
				$recursos_titulo = '';
			}

			$allowed_html = function_exists( 'sitio_cero_get_direccion_allowed_html' )
			? sitio_cero_get_direccion_allowed_html()
			: wp_kses_allowed_html( 'post' );

			if ( empty( $resource_blocks ) ) {
				$legacy_documentos_raw    = get_post_meta( $post_id, 'sitio_cero_direccion_documentos', true );
				$legacy_archivos_raw      = get_post_meta( $post_id, 'sitio_cero_direccion_archivos', true );
				$legacy_documentos_titulo = get_post_meta( $post_id, 'sitio_cero_direccion_documentos_titulo', true );
				$legacy_archivos_titulo   = get_post_meta( $post_id, 'sitio_cero_direccion_archivos_titulo', true );
				$legacy_documentos_html   = get_post_meta( $post_id, 'sitio_cero_direccion_documentos_html', true );
				$legacy_archivos_html     = get_post_meta( $post_id, 'sitio_cero_direccion_archivos_html', true );

				if ( ! is_string( $legacy_documentos_raw ) ) {
					$legacy_documentos_raw = '';
				}
				if ( ! is_string( $legacy_archivos_raw ) ) {
					$legacy_archivos_raw = '';
				}
				if ( ! is_string( $legacy_documentos_titulo ) ) {
					$legacy_documentos_titulo = '';
				}
				if ( ! is_string( $legacy_archivos_titulo ) ) {
					$legacy_archivos_titulo = '';
				}
				if ( ! is_string( $legacy_documentos_html ) ) {
					$legacy_documentos_html = '';
				}
				if ( ! is_string( $legacy_archivos_html ) ) {
					$legacy_archivos_html = '';
				}

				if ( '' !== trim( $legacy_documentos_raw ) || '' !== trim( $legacy_documentos_titulo ) || '' !== trim( (string) wp_strip_all_tags( $legacy_documentos_html ) ) ) {
					$resource_blocks[] = array(
						'type'  => 'documentos',
						'title' => '' !== trim( $legacy_documentos_titulo ) ? $legacy_documentos_titulo : __( 'Documentos', 'sitio-cero' ),
						'html'  => $legacy_documentos_html,
						'links' => $legacy_documentos_raw,
					);
				}

				if ( '' !== trim( $legacy_archivos_raw ) || '' !== trim( $legacy_archivos_titulo ) || '' !== trim( (string) wp_strip_all_tags( $legacy_archivos_html ) ) ) {
					$resource_blocks[] = array(
						'type'  => 'archivos',
						'title' => '' !== trim( $legacy_archivos_titulo ) ? $legacy_archivos_titulo : __( 'Archivos', 'sitio-cero' ),
						'html'  => $legacy_archivos_html,
						'links' => $legacy_archivos_raw,
					);
				}
			}

			$resource_blocks_view = array();
			foreach ( $resource_blocks as $resource_block ) {
				if ( ! is_array( $resource_block ) ) {
					continue;
				}

				$block_type = isset( $resource_block['type'] ) ? sanitize_key( (string) $resource_block['type'] ) : 'documentos';
				if ( ! in_array( $block_type, array( 'documentos', 'archivos' ), true ) ) {
					$block_type = 'documentos';
				}

				$block_title = isset( $resource_block['title'] ) ? sanitize_text_field( (string) $resource_block['title'] ) : '';
				if ( '' === $block_title ) {
					$block_title = 'archivos' === $block_type
					? __( 'Archivos', 'sitio-cero' )
					: __( 'Documentos', 'sitio-cero' );
				}

				$block_html_raw = isset( $resource_block['html'] ) ? (string) $resource_block['html'] : '';
				$block_html     = '';
				if ( '' !== trim( $block_html_raw ) ) {
					$block_html = wp_kses( $block_html_raw, $allowed_html );
				}

				$block_links_raw = isset( $resource_block['links'] ) ? (string) $resource_block['links'] : '';
				$block_items     = function_exists( 'sitio_cero_parse_aviso_links_textarea' )
				? sitio_cero_parse_aviso_links_textarea( $block_links_raw )
				: array();


				$resource_blocks_view[] = array(
					'type'  => $block_type,
					'title' => $block_title,
					'html'  => $block_html,
					'items' => $block_items,
				);
			}

			$custom_html_output = '';
			if ( '' !== trim( $custom_html ) ) {
				$custom_html_output = do_shortcode( wp_kses( $custom_html, $allowed_html ) );
			}

			$sections_view        = array();
			$used_section_ids     = array( 'descripcion', 'organizacion', 'recursos', 'extra' );
			$valid_section_styles = array( 'paper', 'soft', 'dark' );
			$valid_button_styles  = array( 'pill', 'card', 'card-dark' );

			foreach ( $sections as $section_index => $section ) {
				if ( ! is_array( $section ) ) {
					continue;
				}

				$section_title           = isset( $section['title'] ) ? sanitize_text_field( (string) $section['title'] ) : '';
				$is_subdirection_section = 'subdirecciones' === sanitize_title( $section_title ) || 'subdirecciones' === sanitize_title( (string) ( $section['anchor'] ?? '' ) );
				$section_kicker          = isset( $section['kicker'] ) ? sanitize_text_field( (string) $section['kicker'] ) : '';
				$section_content_raw     = isset( $section['content'] ) ? (string) $section['content'] : '';
				$section_content         = '';
				if ( '' !== trim( $section_content_raw ) ) {
					$section_content = do_shortcode( wp_kses( $section_content_raw, $allowed_html ) );
				}

				$section_style = isset( $section['style'] ) ? sanitize_key( (string) $section['style'] ) : '';
				if ( ! in_array( $section_style, $valid_section_styles, true ) ) {
					$section_style = '';
				}

				$section_buttons_style = isset( $section['buttons_style'] ) ? sanitize_key( (string) $section['buttons_style'] ) : '';
				if ( ! in_array( $section_buttons_style, $valid_button_styles, true ) ) {
					$section_buttons_style = 'pill';
				}

				$section_buttons = array();
				if ( isset( $section['buttons'] ) && is_array( $section['buttons'] ) ) {
					foreach ( $section['buttons'] as $button ) {
						if ( ! is_array( $button ) ) {
							continue;
						}
						$button_label  = isset( $button['label'] ) ? sanitize_text_field( (string) $button['label'] ) : '';
						$button_url    = isset( $button['url'] ) ? esc_url( (string) $button['url'] ) : '';
						$button_target = isset( $button['target'] ) && '_blank' === $button['target'] ? '_blank' : '';

						if ( '' === $button_label || ( '' === $button_url && ! $is_subdirection_section ) ) {
							continue;
						}

						$section_buttons[] = array(
							'label'  => $button_label,
							'url'    => $button_url,
							'target' => $button_target,
						);
					}
				}

				$section_accordions = array();
				if ( isset( $section['accordions'] ) && is_array( $section['accordions'] ) ) {
					foreach ( $section['accordions'] as $accordion ) {
						if ( ! is_array( $accordion ) ) {
							continue;
						}
						$accordion_title       = isset( $accordion['title'] ) ? sanitize_text_field( (string) $accordion['title'] ) : '';
						$accordion_content_raw = isset( $accordion['content'] ) ? (string) $accordion['content'] : '';
						$accordion_content     = '';
						if ( '' !== trim( $accordion_content_raw ) ) {
							$accordion_content = do_shortcode( wp_kses( $accordion_content_raw, $allowed_html ) );
						}

						if ( '' === $accordion_title && '' === trim( $accordion_content ) ) {
							continue;
						}

						$section_accordions[] = array(
							'title'   => $accordion_title,
							'content' => $accordion_content,
						);
					}
				}

				$section_subtabs = array();
				if ( isset( $section['subtabs'] ) && is_array( $section['subtabs'] ) ) {
					foreach ( $section['subtabs'] as $subtab ) {
						if ( ! is_array( $subtab ) ) {
							continue;
						}
						$subtab_title       = isset( $subtab['title'] ) ? sanitize_text_field( (string) $subtab['title'] ) : '';
						$subtab_content_raw = isset( $subtab['content'] ) ? (string) $subtab['content'] : '';
						$subtab_content     = '';
						if ( '' !== trim( $subtab_content_raw ) ) {
							$subtab_content = do_shortcode( wp_kses( $subtab_content_raw, $allowed_html ) );
						}

						if ( '' === $subtab_title && '' === trim( $subtab_content ) ) {
							continue;
						}

						$section_subtabs[] = array(
							'title'   => $subtab_title,
							'content' => $subtab_content,
						);
					}
				}

				if (
				'' === $section_title
				&& '' === $section_kicker
				&& '' === trim( $section_content )
				&& empty( $section_buttons )
				&& empty( $section_accordions )
				&& empty( $section_subtabs )
				) {
					continue;
				}

				if ( '' === $section_title ) {
					$section_title = sprintf( /* translators: %d: section number. */ __( 'Sección %d', 'sitio-cero' ), $section_index + 1 );
				}

				$section_anchor = isset( $section['anchor'] ) ? sanitize_title( ltrim( (string) $section['anchor'], '#' ) ) : '';
				if ( '' === $section_anchor ) {
					$section_anchor = sanitize_title( $section_title );
				}
				if ( '' === $section_anchor ) {
					$section_anchor = 'seccion-' . ( $section_index + 1 );
				}

				$base_anchor = $section_anchor;
				$suffix      = 2;
				while ( in_array( $section_anchor, $used_section_ids, true ) ) {
					$section_anchor = $base_anchor . '-' . $suffix;
					$suffix++;
				}
				$used_section_ids[] = $section_anchor;

				$sections_view[] = array(
					'id'              => $section_anchor,
					'is_subdirection' => $is_subdirection_section,
					'title'           => $section_title,
					'kicker'          => $section_kicker,
					'content'         => $section_content,
					'style'           => $section_style,
					'buttons_style'   => $section_buttons_style,
					'buttons'         => $section_buttons,
					'accordions'      => $section_accordions,
					'subtabs'         => $section_subtabs,
				);
			}

			$has_sections        = ! empty( $sections_view );
			$subdirection_target = '';
			foreach ( $sections_view as $section_item ) {
				if ( $section_item['is_subdirection'] ) {
					$subdirection_target = $section_item['id'];
					break;
				}
			}


			$description_html = apply_filters( 'the_content', get_the_content() );
			$editorial_html   = $description_html . $custom_html_output;
			foreach ( $sections_view as $section_item ) {
				$editorial_html .= $section_item['content'];
				foreach ( array_merge( $section_item['accordions'], $section_item['subtabs'] ) as $item ) {
					$editorial_html .= $item['content'];
				}
			}
			$editorial_tags = new WP_HTML_Tag_Processor( $editorial_html );
			while ( $editorial_tags->next_tag() ) {
				$editorial_id = $editorial_tags->get_attribute( 'id' );
				if ( is_string( $editorial_id ) && '' !== $editorial_id ) {
					$used_section_ids[] = $editorial_id;
				}
			}

			$has_content   = '' !== trim( (string) get_the_content() ) || '' !== trim( $custom_html_output );
			$has_org_data  = '' !== trim( $director ) || '' !== trim( $profesion ) || ! empty( $telefonos ) || '' !== trim( $email ) || '' !== trim( $direccion );
			$has_map       = '' !== $map_src;
			$has_resources = ! empty( $resource_blocks_view );
			$has_custom    = '' !== $custom_html_output;
			?>

		<article id="direccion-municipal-<?php the_ID(); ?>" <?php post_class( 'dm-page pc-page' ); ?>>
			<?php
			get_template_part(
				'template-parts/participation/hero',
				null,
				array(
					'hero' => array(
						'eyebrow' => __( 'Direcciones municipales', 'sitio-cero' ),
						'title'   => get_the_title(),
						'lead'    => '',
					),
				)
			);
			?>
			<nav class="pc-subnav dm-subnav" aria-label="<?php esc_attr_e( 'Navegación de la dirección', 'sitio-cero' ); ?>">
				<div class="pc-subnav__inner">
					<?php if ( $has_content ) : ?>
						<a class="pc-subnav__link" href="#descripcion"><?php esc_html_e( 'Descripción', 'sitio-cero' ); ?></a>
					<?php endif; ?>
					<?php if ( $has_org_data || $has_map ) : ?>
						<a class="pc-subnav__link" href="#organizacion"><?php esc_html_e( 'Organización', 'sitio-cero' ); ?></a>
					<?php endif; ?>
					<?php if ( $has_resources ) : ?>
						<a class="pc-subnav__link" href="#recursos"><?php esc_html_e( 'Documentos y archivos', 'sitio-cero' ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $subdirection_target ) : ?>
						<a class="pc-subnav__link" href="#<?php echo esc_attr( $subdirection_target ); ?>"><?php esc_html_e( 'Subdirecciones', 'sitio-cero' ); ?></a>
					<?php endif; ?>
				</div>
			</nav>

					<?php if ( $has_content ) : ?>
				<section id="descripcion" class="pc-section pc-section--paper">
					<div class="pc-section__inner">
						<header class="pc-section__header">
							<p class="pc-kicker"><?php esc_html_e( 'Perfil', 'sitio-cero' ); ?></p>
							<h2><?php esc_html_e( 'Descripción general', 'sitio-cero' ); ?></h2>
						</header>
						<div class="pc-flow content-body dm-content">
							<?php echo $description_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Existing WordPress content rendered with the standard content filters. ?>
							<?php if ( $has_custom ) : ?>
								<div id="extra" class="dm-extra">
									<h3><?php esc_html_e( 'Información adicional', 'sitio-cero' ); ?></h3>
									<?php echo $custom_html_output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized editorial HTML and registered shortcode output. ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</section>
			<?php endif; ?>

					<?php if ( $has_org_data || $has_map ) : ?>
				<section id="organizacion" class="pc-section pc-section--soft">
					<div class="pc-section__inner">
						<header class="pc-section__header">
							<p class="pc-kicker"><?php esc_html_e( 'Organización', 'sitio-cero' ); ?></p>
							<h2><?php esc_html_e( 'Equipo y contacto', 'sitio-cero' ); ?></h2>
						</header>
						<div class="pc-columns dm-columns">
							<div class="dm-org">
								<ul class="dm-org__list">
									<?php if ( '' !== trim( $director ) ) : ?>
										<li class="dm-org__item dm-org__item--director">
											<span class="dm-org__label dm-org__label--director"><?php echo esc_html( $director_label ); ?></span>
											<span class="dm-org__value dm-org__director"><?php echo esc_html( $director ); ?></span>
										</li>
									<?php endif; ?>

									<?php if ( '' !== trim( $profesion ) ) : ?>
										<li class="dm-org__item dm-org__item--profession">
											<span class="dm-org__label"><?php esc_html_e( 'Profesión', 'sitio-cero' ); ?></span>
											<span class="dm-org__value dm-org__profession"><?php echo esc_html( $profesion ); ?></span>
										</li>
									<?php endif; ?>

									<?php if ( ! empty( $telefonos ) ) : ?>
										<li class="dm-org__item dm-org__item--phones">
											<span class="dm-org__label"><?php esc_html_e( 'Teléfonos', 'sitio-cero' ); ?></span>
											<span class="dm-org__value dm-org__phones">
												<?php foreach ( $telefonos as $telefono ) : ?>
													<?php
													$phone_text = sanitize_text_field( (string) $telefono );
													if ( '' === trim( $phone_text ) ) {
														continue;
													}
													$phone_href = preg_replace( '/[^0-9+]/', '', $phone_text );
													?>
													<?php if ( preg_match( '/[0-9]/', (string) $phone_href ) ) : ?>
														<a class="dm-org__phone" href="tel:<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $phone_text ); ?></a>
													<?php else : ?>
														<span class="dm-org__phone"><?php echo esc_html( $phone_text ); ?></span>
													<?php endif; ?>
												<?php endforeach; ?>

											</span>
										</li>
									<?php endif; ?>

									<?php if ( '' !== trim( $email ) ) : ?>
										<li class="dm-org__item dm-org__item--email">
											<span class="dm-org__label"><?php esc_html_e( 'Correo electrónico', 'sitio-cero' ); ?></span>
											<span class="dm-org__value dm-org__email">
											<?php if ( is_email( $email ) ) : ?>
												<a class="dm-link" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $email ); ?>
											<?php endif; ?>
										</span>
										</li>
									<?php endif; ?>

									<?php if ( '' !== trim( $direccion ) ) : ?>
										<li class="dm-org__item dm-org__item--address">
											<span class="dm-org__label"><?php esc_html_e( 'Dirección', 'sitio-cero' ); ?></span>
											<span class="dm-org__value dm-org__address"><?php echo esc_html( $direccion ); ?></span>
										</li>
									<?php endif; ?>
								</ul>
							</div>

							<div id="mapa" class="dm-map">
								<h3 class="dm-map__title"><?php esc_html_e( 'Mapa', 'sitio-cero' ); ?></h3>
								<?php if ( $has_map ) : ?>
									<iframe class="dm-map__iframe" src="<?php echo esc_url( $map_src ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s: municipal direction name. */ __( 'Ubicación de %s', 'sitio-cero' ), get_the_title() ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
									<a class="dm-directions-link" href="<?php echo esc_url( $map_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Cómo llegar', 'sitio-cero' ); ?></a>
								<?php else : ?>
									<p class="dm-map__empty"><?php esc_html_e( 'Agrega una direccion o URL de mapa para mostrar la georeferencia.', 'sitio-cero' ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>

					<?php if ( $has_resources ) : ?>
				<section id="recursos" class="pc-section pc-section--paper">
					<div class="pc-section__inner">
						<header class="pc-section__header">
							<p class="pc-kicker"><?php esc_html_e( 'Recursos', 'sitio-cero' ); ?></p>
							<h2><?php echo esc_html( '' !== trim( $recursos_titulo ) ? $recursos_titulo : __( 'Documentos y archivos', 'sitio-cero' ) ); ?></h2>
						</header>
						<?php
						get_template_part(
							'template-parts/direccion/resources',
							null,
							array(
								'blocks'   => $resource_blocks_view,
								'used_ids' => array_merge( $used_section_ids, array( 'content', 'mapa' ) ),
							)
						);
						?>
					</div>
				</section>
			<?php endif; ?>

					<?php if ( $has_sections ) : ?>
						<?php foreach ( $sections_view as $section_item ) : ?>
							<?php
							if ( ! is_array( $section_item ) ) {
								continue;
							}

							$section_id            = isset( $section_item['id'] ) ? (string) $section_item['id'] : '';
							$section_title         = isset( $section_item['title'] ) ? (string) $section_item['title'] : '';
							$section_kicker        = isset( $section_item['kicker'] ) ? (string) $section_item['kicker'] : '';
							$section_content       = isset( $section_item['content'] ) ? (string) $section_item['content'] : '';
							$section_style         = isset( $section_item['style'] ) ? (string) $section_item['style'] : '';
							$section_buttons_style = isset( $section_item['buttons_style'] ) ? (string) $section_item['buttons_style'] : 'pill';
							$section_buttons       = isset( $section_item['buttons'] ) && is_array( $section_item['buttons'] ) ? $section_item['buttons'] : array();
							$section_accordions    = isset( $section_item['accordions'] ) && is_array( $section_item['accordions'] ) ? $section_item['accordions'] : array();
							$section_subtabs       = isset( $section_item['subtabs'] ) && is_array( $section_item['subtabs'] ) ? $section_item['subtabs'] : array();

							if ( '' === $section_id ) {
								continue;
							}

							$section_is_subdirection = ! empty( $section_item['is_subdirection'] );
							$section_class           = 'pc-section' . ( $section_is_subdirection ? ' dm-subdirections' : '' );
							if ( '' !== $section_style ) {
								$section_class .= ' pc-section--' . $section_style;
							}
							?>
					<section id="<?php echo esc_attr( $section_id ); ?>" class="<?php echo esc_attr( $section_class ); ?>">
						<div class="pc-section__inner">
							<?php if ( '' !== $section_kicker || '' !== $section_title ) : ?>
								<header class="pc-section__header">
									<?php if ( '' !== $section_kicker ) : ?>
										<p class="pc-kicker"><?php echo esc_html( $section_kicker ); ?></p>
									<?php endif; ?>
									<?php if ( '' !== $section_title ) : ?>
										<h2><?php echo esc_html( $section_title ); ?></h2>
									<?php endif; ?>
								</header>
							<?php endif; ?>

							<?php if ( '' !== trim( $section_content ) ) : ?>
								<div class="pc-flow content-body dm-content">
									<?php echo $section_content; ?>
								</div>
							<?php endif; ?>

							<?php if ( $section_is_subdirection && $section_buttons ) : ?>
								<ul class="dm-subdirectory" role="list">
									<?php foreach ( $section_buttons as $button ) : ?>
										<li>
											<?php if ( '' !== $button['url'] && '#' !== $button['url'] ) : ?>
												<a href="<?php echo esc_url( $button['url'] ); ?>"<?php echo '_blank' === $button['target'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $button['label'] ); ?></a>
											<?php else : ?>
												<span><?php echo esc_html( $button['label'] ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( ! $section_is_subdirection && ! empty( $section_buttons ) ) : ?>
								<?php
								$valid_button_styles = array( 'pill', 'card', 'card-dark' );
								if ( ! in_array( $section_buttons_style, $valid_button_styles, true ) ) {
									$section_buttons_style = 'pill';
								}

								$buttons_wrapper = 'pc-hero__actions dm-section-buttons dm-section-buttons--' . $section_buttons_style;
								$button_class    = 'pc-card';
								if ( 'card' === $section_buttons_style ) {
									$buttons_wrapper = 'pc-grid dm-section-buttons dm-section-buttons--' . $section_buttons_style;
									$button_class    = 'pc-pill';
								} elseif ( 'card-dark' === $section_buttons_style ) {
									$buttons_wrapper = 'pc-grid dm-section-buttons dm-section-buttons--' . $section_buttons_style;
									$button_class    = 'pc-card pc-card--dark';
								}
								?>
								<div class="<?php echo esc_attr( $buttons_wrapper ); ?>" aria-label="<?php esc_attr_e( 'Botones de la sección', 'sitio-cero' ); ?>">
									<?php foreach ( $section_buttons as $button ) : ?>
										<?php
										if ( ! is_array( $button ) ) {
											continue;
										}
										$button_label  = isset( $button['label'] ) ? sanitize_text_field( (string) $button['label'] ) : '';
										$button_url    = isset( $button['url'] ) ? esc_url( (string) $button['url'] ) : '';
										$button_target = isset( $button['target'] ) && '_blank' === $button['target'] ? '_blank' : '';
										if ( '' === $button_label || '' === $button_url ) {
											continue;
										}
										?>
										<a class="<?php echo esc_attr( $button_class ); ?>" href="<?php echo esc_url( $button_url ); ?>"<?php echo '' !== $button_target ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $button_label ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $section_accordions ) ) : ?>
								<div class="direccion-municipal-accordion-wrap">
									<div class="direccion-municipal-accordion">
										<?php foreach ( $section_accordions as $accordion_index => $accordion ) : ?>
											<?php
											if ( ! is_array( $accordion ) ) {
												continue;
											}
											$accordion_title   = isset( $accordion['title'] ) ? sanitize_text_field( (string) $accordion['title'] ) : '';
											$accordion_content = isset( $accordion['content'] ) ? (string) $accordion['content'] : '';
											if ( '' === $accordion_title ) {
												continue;
											}
											$is_open = 0 === $accordion_index;
											?>
											<details class="direccion-municipal-accordion__item"<?php echo $is_open ? ' open' : ''; ?>>
												<summary class="direccion-municipal-accordion__toggle">
													<span><?php echo esc_html( $accordion_title ); ?></span>
													<span class="material-symbols-rounded direccion-municipal-accordion__icon" aria-hidden="true">expand_more</span>
												</summary>
												<div class="direccion-municipal-accordion__panel pc-flow">
													<?php echo $accordion_content; ?>
												</div>
											</details>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $section_subtabs ) ) : ?>
								<?php $subtab_group = wp_unique_id( 'direccion-subtabs-' ); ?>
								<div class="direccion-municipal-subtabs">
									<div class="elementor-accordion">
										<?php foreach ( $section_subtabs as $subtab ) : ?>
											<?php
											if ( ! is_array( $subtab ) ) {
												continue;
											}
											$subtab_title   = isset( $subtab['title'] ) ? sanitize_text_field( (string) $subtab['title'] ) : '';
											$subtab_content = isset( $subtab['content'] ) ? (string) $subtab['content'] : '';
											if ( '' === $subtab_title ) {
												continue;
											}
											?>
											<details class="elementor-accordion-item" name="<?php echo esc_attr( $subtab_group ); ?>">
												<summary class="elementor-tab-title">
													<span class="elementor-accordion-title"><?php echo esc_html( $subtab_title ); ?></span>
													<span class="elementor-accordion-icon elementor-accordion-icon-right" aria-hidden="true">
														<span class="elementor-accordion-icon-closed">+</span>
														<span class="elementor-accordion-icon-opened">-</span>
													</span>
												</summary>
												<div class="elementor-tab-content">
													<?php echo $subtab_content; ?>
												</div>
											</details>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</section>
				<?php endforeach; ?>
			<?php endif; ?>
		</article>
			<?php endwhile; else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>

<?php
get_footer();
