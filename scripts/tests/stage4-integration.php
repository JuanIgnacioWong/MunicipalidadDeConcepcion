<?php
/** Run only in a disposable stage-4 environment; creates disposable fixtures. */
if ('cli' !== PHP_SAPI || 'isolated' !== getenv('SITIO_CERO_TEST_ENVIRONMENT') || !is_file('/tmp/concepcion-stage4-isolated.marker') || !preg_match('/^concepcion-stage4-[a-z0-9-]+-db:3306$/', (string) getenv('WORDPRESS_DB_HOST'))) {
    fwrite(STDERR, "Disposable stage-4 environment required.\n");
    exit(1);
}
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
$checks = array();
function stage4_check($condition, $label) {
    global $checks;
    if (!$condition) { throw new RuntimeException($label); }
    $checks[] = array('test' => $label, 'passed' => true);
}
function stage4_search($value, $page = 1) {
    $query = new WP_Query();
    $GLOBALS['wp_the_query'] = $query;
    $query->query(array('s' => $value, 'paged' => $page));
    return $query;
}
try {
    set_error_handler(static function ($severity, $message, $file, $line) {
        if ($severity & (E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE)) {
            throw new ErrorException($message, 0, $severity, $file, $line);
        }
        return false;
    });
    wp_set_current_user(1);
    $prefix = 'stagefour' . strtolower(wp_generate_password(12, false));
    $ids = array();
    for ($i = 0; $i < 137; $i++) {
        $ids[] = wp_insert_post(array('post_type' => 'noticia', 'post_status' => 'publish', 'post_title' => $prefix . ' Concepción cultura ' . $i, 'post_content' => 'Prueba aislada de búsqueda y paginación.'));
    }
    $hidden = wp_insert_post(array('post_type' => 'noticia', 'post_status' => 'draft', 'post_title' => $prefix));
    $protected = wp_insert_post(array('post_type' => 'noticia', 'post_status' => 'publish', 'post_password' => wp_generate_password(), 'post_title' => $prefix));
    wp_set_current_user(0);
    $query = stage4_search($prefix);
    stage4_check(137 === (int) $query->found_posts, 'search_total_exceeds_previous_120_limit');
    $all = array();
    for ($page = 1; $page <= $query->max_num_pages; $page++) {
        $part = stage4_search($prefix, $page);
        stage4_check(count($part->posts) <= 10, 'bounded_search_page:' . $page);
        $all = array_merge($all, wp_list_pluck($part->posts, 'ID'));
    }
    stage4_check(count($all) === 137 && count(array_unique($all)) === 137, 'every_search_result_reachable_once');
    stage4_check(!in_array($hidden, $all) && !in_array($protected, $all), 'draft_and_password_content_not_exposed');
     $accented = stage4_search($prefix . ' Concepción');
    $plain = stage4_search($prefix . ' Concepcion');
    stage4_check($accented->found_posts >= 137 && !array_diff(wp_list_pluck($accented->posts, 'ID'), $ids), 'accented_search_prioritizes_all_terms');
    stage4_check($accented->found_posts === $plain->found_posts && wp_list_pluck($accented->posts, 'ID') === wp_list_pluck($plain->posts, 'ID'), 'unaccented_search_same_order_and_total');
    foreach (array('', '  ', 'wp-admin wp-content', array('unexpected')) as $value) {
        stage4_check(0 === (int) stage4_search($value)->found_posts, 'empty_or_malformed_search_has_no_results:' . count($checks));
    }
    $input = sitio_cero_search_input(str_repeat('á', 180));
    stage4_check(mb_strlen($input['display']) === 160, 'search_unicode_length_bound');
    $input = sitio_cero_search_input('uno dos tres cuatro cinco seis siete ocho nueve diez');
    stage4_check(count($input['tokens']) === 8, 'search_token_bound');
    stage4_check(count(sitio_cero_search_input('uno uno uno')['tokens']) === 1, 'search_deduplicates_terms');
    $payload = stage4_search("' OR 1=1 --");
    $payload->request = $wpdb->remove_placeholder_escape($payload->request);
    stage4_check(str_contains($payload->request, "LIKE '%or%'") && !str_contains($payload->request, 'OR 1=1') && '' === $wpdb->last_error, 'search_sql_payload_is_plain_text');
    $args = apply_filters('rest_post_search_query', array('s' => str_repeat('cultura ', 100)), new WP_REST_Request('GET'));
    stage4_check(strlen($args['s']) <= 160, 'header_rest_autocomplete_is_bounded');
    $args = apply_filters('rest_post_search_query', array('s' => 'wp-admin'), new WP_REST_Request('GET'));
    stage4_check(array(0) === $args['post__in'], 'blocked_autocomplete_does_not_return_all_posts');
    foreach (array('lamina_hero' => 'prueba_pagina', 'aviso' => 'avisos_pagina', 'aviso_grilla' => 'grilla_pagina') as $type => $key) {
        $fixtures = array();
        $per_page = 'aviso_grilla' === $type ? 8 : 20;
        wp_set_current_user(1);
        for ($i = 0; $i < 43; $i++) {
            $fixtures[] = wp_insert_post(array('post_type' => $type, 'post_status' => 'publish', 'post_title' => $prefix . $i));
        }
        $found = array();
        $_GET[$key] = '1';
        $query = sitio_cero_collection_query($type, $key, $per_page);
        for ($page = 1; $page <= $query->max_num_pages; $page++) {
            $_GET[$key] = (string) $page;
            $part = sitio_cero_collection_query($type, $key, $per_page);
            stage4_check($part->post_count <= $per_page, 'bounded_collection:' . $type . ':' . $page);
            $found = array_merge($found, wp_list_pluck($part->posts, 'ID'));
        }
        stage4_check(!array_diff($fixtures, $found), 'all_collection_records_reachable:' . $type);
        stage4_check(count($found) === count(array_unique($found)), 'stable_collection_pagination:' . $type);
        $_GET[$key] = array('malformed');
        stage4_check(1 === sitio_cero_collection_page($key), 'malformed_page_falls_back:' . $type);
        $_GET[$key] = '999999999999';
        $part = sitio_cero_collection_query($type, $key, $per_page);
        stage4_check((int) $part->get('paged') === (int) $part->max_num_pages && $part->post_count > 0, 'stale_page_clamps_to_last:' . $type);
        unset($_GET[$key]);
    }
    wp_set_current_user(1);
    $states = array(null, '', 'activo', 'inactivo', 'INACTIVO', 'unexpected');
    $expected = array('activo' => array(), 'inactivo' => array());
    foreach ($states as $state) {
        $id = wp_insert_post(array('post_type' => 'concurso_publico', 'post_status' => 'publish', 'post_title' => $prefix));
        // Legacy values intentionally bypass field sanitation, only in this disposable database.
        if (null !== $state) { $wpdb->insert($wpdb->postmeta, array('post_id' => $id, 'meta_key' => 'sitio_cero_concurso_estado', 'meta_value' => $state)); }
        clean_post_cache($id);
        $expected[sitio_cero_get_concurso_publico_estado($id)][] = $id;
    }
    foreach ($expected as $state => $fixtures) {
        $key = 'concursos_' . $state;
        $query = sitio_cero_collection_query('concurso_publico', $key, 10, array('sitio_cero_concurso_state' => $state));
        $found = array();
        for ($page = 1; $page <= $query->max_num_pages; $page++) {
            $_GET[$key] = (string) $page;
            $part = sitio_cero_collection_query('concurso_publico', $key, 10, array('sitio_cero_concurso_state' => $state));
            stage4_check($part->post_count <= 10, 'bounded_concurso:' . $state . ':' . $page);
            foreach ($part->posts as $post) {
                stage4_check(sitio_cero_get_concurso_publico_estado($post->ID) === $state, 'concurso_state_matches_getter:' . $post->ID);
            }
            $found = array_merge($found, wp_list_pluck($part->posts, 'ID'));
        }
        stage4_check(!array_diff($fixtures, $found), 'legacy_and_missing_state_records_reachable:' . $state);
        unset($_GET[$key]);
    }
    sitio_cero_clear_seo_dashboard_report_cache();
    $report = sitio_cero_get_seo_dashboard_report();
    $generation = sitio_cero_seo_report_generation();
    $before = $wpdb->num_queries;
    stage4_check($report === sitio_cero_get_seo_dashboard_report(), 'seo_hot_cache_same_report');
    stage4_check($wpdb->num_queries - $before <= 1, 'seo_hot_cache_only_generation_read');
    $id = $ids[0];
    update_post_meta($id, '_stage4_unrelated', 'unrelated');
    stage4_check($generation === sitio_cero_seo_report_generation() && false !== get_transient('sitio_cero_seo_dashboard_report_v2'), 'unrelated_meta_preserves_seo_cache');
    wp_update_post(array('ID' => $id, 'menu_order' => 15));
    stage4_check($generation === sitio_cero_seo_report_generation(), 'ordering_preserves_seo_cache');
    wp_update_post(array('ID' => $hidden, 'post_title' => 'Draft title changed'));
    stage4_check($generation === sitio_cero_seo_report_generation(), 'draft_edit_preserves_seo_cache');
    update_post_meta($id, 'sitio_cero_seo_description', str_repeat('Descripción correcta. ', 5));
    stage4_check($generation !== sitio_cero_seo_report_generation() && false === get_transient('sitio_cero_seo_dashboard_report_v2'), 'seo_description_invalidates_report');
    $report = sitio_cero_get_seo_dashboard_report();
    $generation = sitio_cero_seo_report_generation();
    wp_update_post(array('ID' => $id, 'post_content' => str_repeat('contenido ', 140)));
    stage4_check($generation !== sitio_cero_seo_report_generation(), 'published_content_invalidates_report');
    $next = sitio_cero_get_seo_dashboard_report();
    stage4_check($next['thin_content'] === $report['thin_content'] - 1, 'content_edit_updates_seo_summary');
    $generation = sitio_cero_seo_report_generation();
    wp_update_post(array('ID' => $id, 'post_status' => 'draft'));
    stage4_check($generation !== sitio_cero_seo_report_generation(), 'unpublish_invalidates_report');
    $next = sitio_cero_get_seo_dashboard_report();
    stage4_check($next['total'] === $report['total'] - 1, 'unpublish_updates_total');
    $generation = sitio_cero_seo_report_generation();
    wp_delete_post($ids[1], true);
    stage4_check($generation !== sitio_cero_seo_report_generation(), 'delete_published_invalidates_report');
    delete_transient('sitio_cero_public_dashicons_v1');
    update_post_meta($ids[2], '_stage4_icon', 'dashicons-admin-home');
    stage4_check(sitio_cero_public_uses_dashicons(), 'editorial_dashicon_enqueues_its_font');
    delete_post_meta($ids[2], '_stage4_icon');
    stage4_check(false === get_transient('sitio_cero_public_dashicons_v1'), 'icon_edit_invalidates_asset_cache');
    echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    echo json_encode(array('status' => 'failed', 'failed_test' => $error->getMessage(), 'file' => basename($error->getFile()), 'line' => $error->getLine(), 'passed_checks' => count($checks)), JSON_THROW_ON_ERROR);
    exit(1);
}
