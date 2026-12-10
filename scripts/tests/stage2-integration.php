<?php
/** Destructive fixtures are permitted only inside the disposable test stack. */
if ('cli' !== PHP_SAPI || 'isolated' !== getenv('SITIO_CERO_TEST_ENVIRONMENT') || !is_file('/tmp/concepcion-stage2-isolated.marker') || !preg_match('/^concepcion-stage[23]-[a-z0-9-]+-db:3306$/', (string) getenv('WORDPRESS_DB_HOST'))) {
    fwrite(STDERR, "This test requires the disposable stage-2 environment.\n");
    exit(1);
}
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = array();
require '/var/www/html/wp-load.php';
wp_set_current_user(1);
$checks = array();

function stage2_check($condition, $label) {
    global $checks;
    if (!$condition) {
        throw new RuntimeException($label);
    }
    $checks[] = array('test' => $label, 'passed' => true);
}

function stage2_content_hash() {
    global $wpdb;
    $out = array();
    foreach (array('posts', 'postmeta', 'users', 'usermeta', 'terms', 'term_taxonomy', 'term_relationships', 'termmeta', 'comments', 'commentmeta') as $suffix) {
        $table = $wpdb->{$suffix};
        $rows = $wpdb->get_results("SELECT * FROM {$table}", ARRAY_A);
        $rows = array_map('serialize', $rows);
        sort($rows);
        $out[$suffix] = hash('sha256', serialize($rows));
    }
    return $out;
}

function stage2_meta($id) {
    $meta = get_post_meta($id);
    ksort($meta);
    return $meta;
}

function stage2_fixture($type) {
    $_POST = array();
    $source = get_posts(array('post_type' => $type, 'post_status' => array_keys(get_post_stati()), 'posts_per_page' => 1, 'fields' => 'ids'));
    $id = wp_insert_post(array('post_type' => $type, 'post_status' => 'draft', 'post_title' => 'Fixture de conservación etapa 2', 'post_author' => 1), true);
    if (is_wp_error($id)) {
        throw new RuntimeException('fixture_creation_failed');
    }
    if ($source) {
        foreach (array_keys(get_post_meta($source[0])) as $key) {
            update_post_meta($id, $key, wp_slash(get_post_meta($source[0], $key, true)));
        }
    }
    update_post_meta($id, '_stage2_keep', 'conservar');
    return $id;
}

function stage2_empty_type($type) {
    $_POST = array();
    $ids = get_posts(array('post_type' => $type, 'post_status' => array_keys(get_post_stati()), 'posts_per_page' => -1, 'fields' => 'ids'));
    foreach ($ids as $id) {
        wp_delete_post($id, true);
    }
    wp_cache_flush();
}

function stage2_type_rows($type) {
    $posts = get_posts(array('post_type' => $type, 'post_status' => array_keys(get_post_stati()), 'posts_per_page' => -1, 'orderby' => 'ID', 'order' => 'ASC'));
    $out = array();
    foreach ($posts as $post) {
        $out[$post->ID] = array($post->to_array(), stage2_meta($post->ID));
    }
    return $out;
}

try {
    if (isset($argv[1]) && 'prepare-visits' === $argv[1]) {
        global $wpdb;
        $options = $wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'sitio_cero_%'");
        $removed = array();
        foreach ($options as $key) {
            if (preg_match('/seed|normaliz|migrat|rewrite_flushed/', $key)) {
                delete_option($key);
                $removed[] = $key;
            }
        }
        echo json_encode(array('removed_legacy_markers' => $removed, 'content_hash' => stage2_content_hash()), JSON_THROW_ON_ERROR);
        exit;
    }

    $operations = sitio_cero_content_operations();
    $before = stage2_content_hash();
    foreach ($operations as $operation) {
        stage2_check(false === has_action('init', $operation[1]), 'no_public_hook:' . $operation[1]);
        call_user_func($operation[1]);
    }
    foreach (array('sitio_cero_normalize_topbar_items_spelling', 'sitio_cero_migrate_participacion_ciudadana_title', 'sitio_cero_migrate_participacion_ciudadana_slug', 'sitio_cero_normalize_demo_noticias', 'sitio_cero_flush_municipalidad_rewrite_rules_once', 'sitio_cero_flush_eventos_rewrite_rules_once', 'sitio_cero_flush_plan_regulador_rewrite_rules_once') as $callback) {
        stage2_check(false === has_action('init', $callback), 'retired_hook:' . $callback);
        call_user_func($callback);
    }
    stage2_check($before === stage2_content_hash(), 'direct_legacy_calls_do_not_mutate_content');
    wp_set_current_user(0);
    stage2_check(is_wp_error(sitio_cero_run_content_operation('topbar')), 'anonymous_cannot_install');
    wp_set_current_user(1);
    stage2_check(is_wp_error(sitio_cero_run_content_operation('not_registered')), 'operation_allowlist');

    $cases = array(
        array('topbar_item', 'sitio_cero_save_topbar_item_meta', 'sitio_cero_topbar_item_meta_nonce', 'sitio_cero_save_topbar_item_meta', 'sitio_cero_topbar_item_subtitle', 'Actualizado'),
        array('participacion_c', 'sitio_cero_save_participacion_ciudadana_meta', 'sitio_cero_participacion_ciudadana_meta_nonce', 'sitio_cero_save_participacion_ciudadana_meta', 'sitio_cero_pc_hero_title', 'Actualizado'),
        array('municipalidad', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_title', 'Actualizado'),
        array('municipalidad', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_signer_name', 'Firmante actualizado'),
        array('canal_ciudadano', 'sitio_cero_save_canal_ciudadano_meta', 'sitio_cero_canal_ciudadano_meta_nonce', 'sitio_cero_save_canal_ciudadano_meta', 'sitio_cero_canal_button_label', 'Actualizado'),
        array('evento_municipal', 'sitio_cero_save_evento_municipal_meta', 'sitio_cero_evento_municipal_meta_nonce', 'sitio_cero_save_evento_municipal_meta', 'sitio_cero_evento_lugar', 'Lugar actualizado'),
        array('direccion_municipal', 'sitio_cero_save_direccion_municipal_meta', 'sitio_cero_direccion_municipal_meta_nonce', 'sitio_cero_save_direccion_municipal_meta', 'sitio_cero_direccion_director', 'Dirección actualizada'),
        array('noticia', 'sitio_cero_save_noticia_gallery_meta', 'sitio_cero_noticia_gallery_nonce', 'sitio_cero_save_noticia_gallery_meta', 'sitio_cero_noticia_gallery_ids', array()),
        array('aviso', 'sitio_cero_save_aviso_meta', 'sitio_cero_aviso_meta_nonce', 'sitio_cero_save_aviso_meta', 'sitio_cero_aviso_parrafos', 'Párrafo actualizado'),
        array('aviso_grilla', 'sitio_cero_save_aviso_grilla_meta', 'sitio_cero_aviso_grilla_meta_nonce', 'sitio_cero_save_aviso_grilla_meta', 'sitio_cero_aviso_grilla_target_url', 'https://example.org/actualizado'),
        array('concurso_publico', 'sitio_cero_save_concurso_publico_meta', 'sitio_cero_concurso_publico_meta_nonce', 'sitio_cero_save_concurso_publico_meta', 'sitio_cero_concurso_estado', 'inactivo'),
        array('lamina_hero', 'sitio_cero_save_lamina_meta', 'sitio_cero_lamina_meta_nonce', 'sitio_cero_save_lamina_meta', 'sitio_cero_hero_cta_text', 'Actualizado'),
        array('page', 'sitio_cero_save_seo_meta', 'sitio_cero_seo_meta_nonce', 'sitio_cero_save_seo_meta', 'sitio_cero_seo_title', 'Actualizado'),
        array('plan_regulador', 'sitio_cero_save_plan_regulador_meta', 'sitio_cero_plan_regulador_meta_nonce', 'sitio_cero_save_plan_regulador_meta', 'sitio_cero_plan_regulador_subtitulo', 'Actualizado'),
        array('agenda_canal', 'sitio_cero_save_agenda_canal_meta', 'sitio_cero_agenda_canal_meta_nonce', 'sitio_cero_save_agenda_canal_meta', 'sitio_cero_agenda_canal_block_title', 'Actualizado'),
    );
    $autosave = isset($argv[1]) && 'autosave' === $argv[1];
    if ($autosave) {
        define('DOING_AUTOSAVE', true);
    }
    $subscriber = wp_insert_user(array('user_login' => 'stage2-subscriber-' . wp_generate_password(8, false), 'user_pass' => wp_generate_password(32), 'role' => 'subscriber'));
    wp_set_current_user($subscriber);
    stage2_check(is_wp_error(sitio_cero_run_content_operation('topbar')), 'subscriber_cannot_install');
    wp_set_current_user(1);
    foreach ($cases as $case) {
        list($type, $callback, $nonce_name, $action, $field, $value) = $case;
        wp_set_current_user(1);
        $id = stage2_fixture($type);
        $before = stage2_meta($id);
        $_POST = wp_slash(array($nonce_name => wp_create_nonce($action), $field => $value));
        $callback($id);
        if ($autosave) {
            stage2_check($before === stage2_meta($id), 'autosave_preserves:' . $callback . ':' . $field);
            continue;
        }
        $after = stage2_meta($id);
        $without_before = $before;
        $without_after = $after;
        unset($without_before[$field], $without_after[$field]);
        stage2_check($without_before === $without_after, 'partial_save_preserves_other_fields:' . $callback . ':' . $field);
        if ('sitio_cero_noticia_gallery_ids' !== $field) {
            stage2_check(get_post_meta($id, $field, true) === $value, 'submitted_field_saved:' . $field);
        }
        $_POST = array($nonce_name => wp_create_nonce($action));
        $before = stage2_meta($id);
        $callback($id);
        stage2_check($before === stage2_meta($id), 'nonce_only_preserves:' . $callback . ':' . $field);
        $_POST = wp_slash(array($nonce_name => 'invalid', $field => $value));
        $callback($id);
        stage2_check($before === stage2_meta($id), 'invalid_nonce_preserves:' . $callback . ':' . $field);
        wp_set_current_user($subscriber);
        $_POST = wp_slash(array($nonce_name => wp_create_nonce($action), $field => $value));
        $callback($id);
        stage2_check($before === stage2_meta($id), 'missing_permission_preserves:' . $callback . ':' . $field);
        wp_set_current_user(1);
        $_POST = array();
        $revision = wp_insert_post(array('post_type' => 'revision', 'post_parent' => $id, 'post_status' => 'inherit', 'post_title' => 'Revisión de prueba'), true);
        stage2_check(!is_wp_error($revision), 'revision_fixture:' . $field);
        update_post_meta($revision, '_stage2_keep', 'conservar');
        $revision_before = stage2_meta($revision);
        $_POST = wp_slash(array($nonce_name => wp_create_nonce($action), $field => $value));
        $callback($revision);
        stage2_check($revision_before === stage2_meta($revision), 'revision_is_not_saved_as_parent:' . $field);
        $_POST = array();
    }
    if ($autosave) {
        echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
        exit;
    }

    $checkboxes = array(
        array('topbar_item', 'sitio_cero_save_topbar_item_meta', 'sitio_cero_topbar_item_meta_nonce', 'sitio_cero_save_topbar_item_meta', 'sitio_cero_topbar_item_target_blank', 'sitio_cero_topbar_fields_present'),
        array('municipalidad', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_enabled', 'sitio_cero_bio_fields_present'),
        array('municipalidad', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_bio_meta_nonce', 'sitio_cero_save_municipalidad_bio_meta', 'sitio_cero_municipalidad_concejo_enabled', 'sitio_cero_concejo_fields_present'),
        array('canal_ciudadano', 'sitio_cero_save_canal_ciudadano_meta', 'sitio_cero_canal_ciudadano_meta_nonce', 'sitio_cero_save_canal_ciudadano_meta', 'sitio_cero_canal_visible', 'sitio_cero_canal_fields_present'),
        array('agenda_canal', 'sitio_cero_save_agenda_canal_meta', 'sitio_cero_agenda_canal_meta_nonce', 'sitio_cero_save_agenda_canal_meta', 'sitio_cero_agenda_canal_active', 'sitio_cero_agenda_fields_present'),
    );
    foreach ($checkboxes as $case) {
        list($type, $callback, $nonce_name, $action, $key, $marker) = $case;
        $id = stage2_fixture($type);
        update_post_meta($id, $key, '1');
        $_POST = array($nonce_name => wp_create_nonce($action), $marker => '1');
        $callback($id);
        stage2_check('0' === get_post_meta($id, $key, true), 'unchecked_saved_as_zero:' . $key);
    }
    $_POST = array();
    $id = stage2_fixture('topbar_item');
    $text = "Comité O'Higgins \\ Área 1";
    $_POST = wp_slash(array('sitio_cero_topbar_item_meta_nonce' => wp_create_nonce('sitio_cero_save_topbar_item_meta'), 'sitio_cero_topbar_item_subtitle' => $text));
    sitio_cero_save_topbar_item_meta($id);
    stage2_check($text === get_post_meta($id, 'sitio_cero_topbar_item_subtitle', true), 'quotes_and_backslashes_are_preserved');
    $_POST = array();
    $id = stage2_fixture('municipalidad');
    update_post_meta($id, 'sitio_cero_municipalidad_bio_enabled', '1');
    update_post_meta($id, 'sitio_cero_municipalidad_bio_title', 'Biografía que se debe conservar');
    $_POST = array(
        'sitio_cero_municipalidad_bio_meta_nonce' => wp_create_nonce('sitio_cero_save_municipalidad_bio_meta'),
        'sitio_cero_concejo_fields_present' => '1',
        'sitio_cero_municipalidad_concejo_member_name' => array('Nombre actualizado'),
        'sitio_cero_municipalidad_concejo_member_email' => array('persona@example.org'),
        'sitio_cero_municipalidad_concejo_member_image' => array(''),
        'sitio_cero_municipalidad_concejo_member_facebook' => array(''),
        'sitio_cero_municipalidad_concejo_member_instagram' => array(''),
        'sitio_cero_municipalidad_concejo_member_x' => array(''),
        'sitio_cero_municipalidad_concejo_member_whatsapp' => array(''),
    );
    sitio_cero_save_municipalidad_bio_meta($id);
    stage2_check('Biografía que se debe conservar' === get_post_meta($id, 'sitio_cero_municipalidad_bio_title', true) && '1' === get_post_meta($id, 'sitio_cero_municipalidad_bio_enabled', true), 'concejo_submission_preserves_absent_biography');
    stage2_check('Nombre actualizado' === get_post_meta($id, 'sitio_cero_municipalidad_concejo_members', true)[0]['name'], 'concejo_members_can_still_be_saved');
    $_POST = array();
    $menu = wp_create_nav_menu('Stage 2 fixture');
    $item = wp_update_nav_menu_item($menu, 0, array('menu-item-title' => 'Prueba', 'menu-item-url' => home_url('/'), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom'));
    update_post_meta($item, '_sitio_cero_menu_icon', 'google:apartment');
    wp_update_nav_menu_item($menu, $item, array('menu-item-title' => 'Prueba actualizada', 'menu-item-url' => home_url('/'), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom'));
    stage2_check('google:apartment' === get_post_meta($item, '_sitio_cero_menu_icon', true), 'programmatic_menu_update_preserves_icon');
    $_POST = array('menu-item-sitio-cero-icon-custom' => array($item + 10000 => 'different'));
    sitio_cero_save_menu_item_icon_field($menu, $item);
    stage2_check('google:apartment' === get_post_meta($item, '_sitio_cero_menu_icon', true), 'other_menu_item_fields_preserve_icon');
    $_POST = array('menu-item-sitio-cero-icon-custom' => array($item => ''), 'menu-item-sitio-cero-icon-google' => array($item => ''));
    $_POST['update-nav-menu-nonce'] = wp_create_nonce('update-nav_menu');
    sitio_cero_save_menu_item_icon_field($menu, $item);
    stage2_check(!metadata_exists('post', $item, '_sitio_cero_menu_icon'), 'explicit_empty_icon_is_removed');

    stage2_empty_type('agenda_canal');
    stage2_check(!empty(sitio_cero_get_agenda_channels_block_data()['channels']), 'channels_fallback_only_when_unconfigured');
    $id = stage2_fixture('agenda_canal');
    $_POST = array();
    wp_update_post(array('ID' => $id, 'post_status' => 'publish'));
    update_post_meta($id, 'sitio_cero_agenda_canal_active', '0');
    stage2_check(false === sitio_cero_get_agenda_channels_block_data()['enabled'], 'disabled_channels_block_stays_disabled');
    update_post_meta($id, 'sitio_cero_agenda_canal_active', '1');
    update_post_meta($id, 'sitio_cero_agenda_canal_channels', array(array('title' => 'Oculto', 'visible' => false)));
    stage2_check(array() === sitio_cero_get_agenda_channels_block_data()['channels'], 'all_hidden_channels_do_not_restore_defaults');
    $_POST = array('sitio_cero_agenda_canal_meta_nonce' => wp_create_nonce('sitio_cero_save_agenda_canal_meta'), 'sitio_cero_agenda_canal_channels_present' => '1');
    sitio_cero_save_agenda_canal_meta($id);
    stage2_check(metadata_exists('post', $id, 'sitio_cero_agenda_canal_channels') && array() === get_post_meta($id, 'sitio_cero_agenda_canal_channels', true), 'removed_channel_rows_persist_as_empty_collection');
    ob_start();
    sitio_cero_render_agenda_canal_metabox(get_post($id));
    $html = ob_get_clean();
    stage2_check(false === strpos($html, 'class="sitio-cero-agenda-canal-row"'), 'empty_channels_admin_does_not_repopulate');

    $_POST = array();
    $before = stage2_content_hash();
    foreach (array('topbar','footer','participacion','municipalidad','canal','eventos','direcciones','noticias','avisos','grilla','laminas','plan','agenda','menu_principal','menu_direcciones','menu_temas','menu_tramites','menu_grilla') as $operation) {
        delete_option('_sitio_cero_setup_' . $operation);
        $result = sitio_cero_run_content_operation($operation);
        stage2_check(!is_wp_error($result) && !empty($result['preserved']), 'existing_content_preserved:' . $operation);
    }
    stage2_check($before === stage2_content_hash(), 'all_existing_content_unchanged_after_explicit_checks');

    stage2_empty_type('topbar_item');
    delete_option('_sitio_cero_setup_topbar');
    delete_option('sitio_cero_topbar_items_seeded_version');
    $result = sitio_cero_run_content_operation('topbar');
    $rows = stage2_type_rows('topbar_item');
    stage2_check(!is_wp_error($result) && 5 === count($rows), 'missing_examples_created_once');
    stage2_check(array('draft') === array_values(array_unique(array_map(static function($row) { return $row[0]['post_status']; }, $rows))), 'new_examples_are_drafts');
    sitio_cero_run_content_operation('topbar');
    stage2_check($rows === stage2_type_rows('topbar_item'), 'repeated_installation_is_idempotent');

    stage2_empty_type('topbar_item');
    delete_option('_sitio_cero_setup_topbar');
    delete_option('sitio_cero_topbar_items_seeded_version');
    $metadata_failure = static function($check, $object_id, $key) {
        return 'sitio_cero_topbar_item_url' === $key ? false : $check;
    };
    add_filter('update_post_metadata', $metadata_failure, 10, 3);
    $result = sitio_cero_run_content_operation('topbar');
    remove_filter('update_post_metadata', $metadata_failure, 10);
    stage2_check(is_wp_error($result) && array() === stage2_type_rows('topbar_item'), 'failed_empty_metadata_write_rolls_back_entire_example');
    stage2_check(false === get_option('sitio_cero_topbar_items_seeded_version'), 'metadata_failure_has_no_success_marker');
    stage2_check(!is_wp_error(sitio_cero_run_content_operation('topbar')) && 5 === count(stage2_type_rows('topbar_item')), 'metadata_failure_can_be_retried');

    delete_option('_sitio_cero_setup_eventos');
    add_option('_sitio_cero_setup_lock', time(), '', false);
    $before = stage2_content_hash();
    $result = sitio_cero_run_content_operation('eventos');
    stage2_check(is_wp_error($result) && 'operation_busy' === $result->get_error_code() && $before === stage2_content_hash(), 'concurrent_operation_is_blocked_without_writes');
    delete_option('_sitio_cero_setup_lock');

    stage2_empty_type('footer_columna');
    delete_option('_sitio_cero_setup_footer');
    delete_option('sitio_cero_default_footer_columns_seeded_version');
    $attempt = 0;
    $failure = static function($data) use (&$attempt) {
        if ('footer_columna' === $data['post_type'] && 2 === ++$attempt) {
            throw new RuntimeException('controlled_test_failure');
        }
        return $data;
    };
    add_filter('wp_insert_post_data', $failure);
    $result = sitio_cero_run_content_operation('footer');
    remove_filter('wp_insert_post_data', $failure);
    stage2_check(is_wp_error($result) && array() === stage2_type_rows('footer_columna'), 'failed_installation_rolls_back_partial_posts');
    stage2_check(false === get_option('sitio_cero_default_footer_columns_seeded_version'), 'failed_installation_has_no_success_marker');
    stage2_check('failed' === get_option('_sitio_cero_setup_footer')['status'], 'failed_operation_is_recorded_as_failed');
    $result = sitio_cero_run_content_operation('footer');
    stage2_check(!is_wp_error($result) && 4 === count(stage2_type_rows('footer_columna')), 'failed_installation_can_be_retried_without_duplicates');

    foreach (sitio_cero_content_operations() as $operation_key => $definition) {
        $type = $definition[2];
        if (!$type || in_array($operation_key, array('topbar', 'footer'), true)) {
            continue;
        }
        stage2_empty_type($type);
        delete_option('_sitio_cero_setup_' . $operation_key);
        $result = sitio_cero_run_content_operation($operation_key);
        $rows = stage2_type_rows($type);
        stage2_check(!is_wp_error($result) && count($rows) > 0, 'fresh_installation:' . $operation_key);
        stage2_check(array('draft') === array_values(array_unique(array_map(static function($row) { return $row[0]['post_status']; }, $rows))), 'fresh_examples_are_drafts:' . $operation_key);
        sitio_cero_run_content_operation($operation_key);
        stage2_check($rows === stage2_type_rows($type), 'fresh_installation_repeat_is_idempotent:' . $operation_key);
    }

    foreach (array('menu_principal', 'menu_temas', 'menu_tramites', 'menu_grilla') as $operation_key) {
        $definition = sitio_cero_content_operations()[$operation_key];
        $location = $definition[3];
        $locations = get_theme_mod('nav_menu_locations', array());
        unset($locations[$location]);
        set_theme_mod('nav_menu_locations', $locations);
        foreach (wp_get_nav_menus() as $menu) {
            wp_delete_nav_menu($menu->term_id);
        }
        delete_option('_sitio_cero_setup_' . $operation_key);
        $result = sitio_cero_run_content_operation($operation_key);
        $menu_id = (int) (get_theme_mod('nav_menu_locations', array())[$location] ?? 0);
        $items = $menu_id ? wp_get_nav_menu_items($menu_id) : array();
        stage2_check(!is_wp_error($result) && count($items) > 0, 'new_menu_created_and_assigned:' . $operation_key);
        $before = stage2_content_hash();
        sitio_cero_run_content_operation($operation_key);
        stage2_check($before === stage2_content_hash(), 'new_menu_repeat_is_idempotent:' . $operation_key);
        $locations = get_theme_mod('nav_menu_locations', array());
        unset($locations[$location]);
        set_theme_mod('nav_menu_locations', $locations);
        delete_option('_sitio_cero_setup_' . $operation_key);
        $result = sitio_cero_run_content_operation($operation_key);
        stage2_check(!is_wp_error($result) && $menu_id === (int) get_theme_mod('nav_menu_locations', array())[$location] && $before === stage2_content_hash(), 'reuse_existing_named_menu_without_changing_items:' . $operation_key);
    }

    $locations = get_theme_mod('nav_menu_locations', array());
    unset($locations['primary']);
    set_theme_mod('nav_menu_locations', $locations);
    delete_option('_sitio_cero_setup_menu_direcciones');
    $before = stage2_content_hash();
    $result = sitio_cero_run_content_operation('menu_direcciones');
    stage2_check(is_wp_error($result) && $before === stage2_content_hash(), 'missing_primary_menu_is_not_falsely_completed');

    $_POST = array();
    $before = stage2_content_hash();
    delete_option('_sitio_cero_setup_migrar_participacion');
    $result = sitio_cero_run_content_operation('migrar_participacion');
    stage2_check(!is_wp_error($result) && $before === stage2_content_hash(), 'migration_without_legacy_records_is_successful_without_content_changes');
    // The retired identifier exceeds WordPress's 20-character column. Simulate
    // a legacy customized schema only in this disposable database.
    global $wpdb;
    if (false === $wpdb->query("ALTER TABLE {$wpdb->posts} MODIFY post_type varchar(32) NOT NULL DEFAULT 'post'")) {
        throw new RuntimeException('legacy_schema_fixture_failed');
    }
    // Forget metadata cached before the simulated legacy schema change.
    $column_cache = new ReflectionProperty('wpdb', 'col_meta');
    $column_cache->setValue($wpdb, array());
    $legacy = wp_insert_post(array('post_type' => 'page', 'post_status' => 'draft', 'post_title' => 'Título editorial propio', 'post_name' => 'ruta-editorial-propia', 'post_content' => 'Contenido conservado'), true);
    if (is_wp_error($legacy) || !$legacy || false === $wpdb->query($wpdb->prepare("UPDATE {$wpdb->posts} SET post_type = %s WHERE ID = %d", 'participacion_ciudadana', $legacy))) {
        throw new RuntimeException('legacy_fixture_failed');
    }
    clean_post_cache($legacy);
    update_post_meta($legacy, '_stage2_legacy', 'dato conservado');
    $before = get_post($legacy)->to_array();
    $before_meta = stage2_meta($legacy);
    delete_option('_sitio_cero_setup_migrar_participacion');
    $result = sitio_cero_run_content_operation('migrar_participacion');
    $after = get_post($legacy)->to_array();
    stage2_check(!is_wp_error($result) && 'participacion_c' === $after['post_type'], 'explicit_legacy_post_type_migration');
    unset($before['post_type'], $after['post_type']);
    stage2_check($before === $after && $before_meta === stage2_meta($legacy), 'migration_preserves_titles_routes_content_and_metadata');
    $before = stage2_content_hash();
    sitio_cero_run_content_operation('migrar_participacion');
    stage2_check($before === stage2_content_hash(), 'legacy_migration_repeat_is_idempotent');
    delete_option('_sitio_cero_setup_rutas');
    $result = sitio_cero_run_content_operation('rutas');
    stage2_check(!is_wp_error($result) && is_array(get_option('rewrite_rules')) && $before === stage2_content_hash(), 'explicit_rewrite_refresh_preserves_content');

    $_GET['setup_error'] = '<script>unexpected()</script>';
    require_once ABSPATH . 'wp-admin/includes/template.php';
    ob_start();
    sitio_cero_content_setup_page();
    $html = ob_get_clean();
    stage2_check(false === strpos($html, 'unexpected()'), 'administrative_errors_use_allowlisted_messages');
    unset($_GET['setup_error']);

    echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    echo json_encode(array('status' => 'failed', 'failed_test' => $error->getMessage(), 'passed_checks' => count($checks)), JSON_THROW_ON_ERROR);
    exit(1);
}
