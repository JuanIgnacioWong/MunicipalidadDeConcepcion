<?php
/**
 * Structured links for the section index, services and documents.
 *
 * @package Sitio_Cero
 */

defined( 'ABSPATH' ) || exit;

$is_index     = ! empty( $args['index'] );
$is_quicklink = ! empty( $args['quicklinks'] );
$file_formats = array(
	'pdf'  => 'PDF',
	'doc'  => 'DOC',
	'docx' => 'DOCX',
	'xls'  => 'XLS',
	'xlsx' => 'XLSX',
	'zip'  => 'ZIP',
);
?>
<ul class="participation-links<?php echo $is_index ? ' participation-links--index' : ''; ?>" role="list">
	<?php foreach ( $args['items'] as $item ) : ?>
		<?php
		$file_path = (string) wp_parse_url( $item['url'], PHP_URL_PATH );
		$extension = strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) );
		$format    = $is_index ? '' : ( $file_formats[ $extension ] ?? '' );
		?>
		<li>
			<a class="participation-link" href="<?php echo esc_url( $item['url'] ); ?>"
				<?php if ( $item['new_tab'] ) : ?>
					target="_blank" rel="noopener"
				<?php endif; ?>
			>
				<?php if ( $is_quicklink ) : ?>
					<?php get_template_part( 'template-parts/participation/icon', null, array( 'icon' => $args['icon'] ?? $item['icon'] ?? 'link' ) ); ?>
				<?php endif; ?>
				<span class="participation-link__text">
					<?php echo esc_html( $item['label'] ); ?>
					<?php if ( $format ) : ?>
						<span class="participation-link__format"><?php echo esc_html( $format ); ?></span>
					<?php endif; ?>
					<?php if ( $item['new_tab'] ) : ?>
						<span class="screen-reader-text"><?php esc_html_e( '(se abre en otra pestaña)', 'sitio-cero' ); ?></span>
					<?php endif; ?>
				</span>
				<?php if ( ! $is_index && ! $is_quicklink ) : ?>
					<span class="participation-link__direction" aria-hidden="true">→</span>
				<?php endif; ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
