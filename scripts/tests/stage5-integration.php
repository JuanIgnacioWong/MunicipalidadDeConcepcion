<?php
/** Read-only checks in the disposable stage-5 stack; no original database writes. */
if ('cli' !== PHP_SAPI || 'isolated' !== getenv('SITIO_CERO_TEST_ENVIRONMENT') || !is_file('/tmp/concepcion-stage5-isolated.marker') || !preg_match('/^concepcion-stage5-[a-z0-9-]+-db:3306$/', (string) getenv('WORDPRESS_DB_HOST'))) {
    exit(1);
}
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/class-wp-screen.php';
require_once ABSPATH . 'wp-admin/includes/screen.php';
$checks = array();
function stage5_check($value, $label) {
    global $checks;
    if (!$value) { throw new RuntimeException($label); }
    $checks[] = array('test' => $label, 'passed' => true);
}
try {
    $original_locale = get_locale();
    stage5_check(switch_to_locale('en_US'), 'switch_locale_through_wordpress');
    stage5_check(__('Volver arriba', 'sitio-cero') === 'Back to top', 'php_translation_loaded');
    stage5_check(sprintf(_n('%s resultado', '%s resultados', 2, 'sitio-cero'), 2) === '2 results', 'php_plural_translation_loaded');
    set_current_screen('post');
    get_current_screen()->post_type = 'concurso_publico';
    sitio_cero_enqueue_concurso_publico_admin_assets('post.php');
    sitio_cero_prepare_asset_translations();
    $scripts = wp_scripts();
    $script = $scripts->registered['sitio-cero-admin-concursos-publicos'];
    stage5_check(in_array('wp-i18n', $script->deps, true) && in_array('wp-escape-html', $script->deps, true), 'javascript_dependencies_registered');
    $translations = load_script_textdomain('sitio-cero-admin-concursos-publicos', 'sitio-cero', SITIO_CERO_CONTENT_PATH . '/languages');
    stage5_check(is_string($translations) && str_contains($translations, 'Select document'), 'javascript_catalog_resolved_by_wordpress');
    restore_previous_locale();
    stage5_check(get_locale() === $original_locale, 'locale_restored_without_configuration_change');
    foreach (array('municipalidad', 'agenda_canal', 'noticia') as $type) {
        wp_dequeue_style('sitio-cero-admin-content');
        wp_dequeue_style('sitio-cero-admin-seo-widget');
        wp_dequeue_script('sitio-cero-admin-agenda-canal');
        get_current_screen()->post_type = $type;
        sitio_cero_enqueue_extracted_admin_assets('post.php');
        stage5_check(wp_style_is('sitio-cero-admin-content', 'enqueued') === in_array($type, array('municipalidad', 'agenda_canal'), true), 'scoped_extracted_style:' . $type);
        stage5_check(wp_script_is('sitio-cero-admin-agenda-canal', 'enqueued') === ($type === 'agenda_canal'), 'scoped_agenda_script:' . $type);
        stage5_check(!wp_style_is('sitio-cero-admin-seo-widget', 'enqueued'), 'dashboard_style_excluded_from_editor:' . $type);
    }
    sitio_cero_enqueue_extracted_admin_assets('index.php');
    stage5_check(wp_style_is('sitio-cero-admin-seo-widget', 'enqueued'), 'seo_widget_style_on_dashboard');
    stage5_check(function_exists('sitio_cero_get_participacion_ciudadana_content') && function_exists('sitio_cero_sanitize_css_shorthand'), 'legacy_extension_functions_preserved');
    stage5_check(sitio_cero_sanitize_css_shorthand('10px 20px') === '10px 20px', 'legacy_shorthand_contract_preserved');
    ob_start();
    $post = get_posts(array('post_type' => 'agenda_canal', 'posts_per_page' => 1))[0];
    sitio_cero_render_agenda_canal_metabox($post);
    $html = ob_get_clean();
    stage5_check(!str_contains($html, '<script') && !str_contains($html, 'style='), 'agenda_static_assets_extracted');
    stage5_check(str_contains($html, 'sitio_cero_agenda_canal_meta_nonce'), 'agenda_nonce_preserved');
    echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    echo json_encode(array('status' => 'failed', 'test' => $error->getMessage(), 'passed_checks' => count($checks)), JSON_THROW_ON_ERROR);
    exit(1);
}
