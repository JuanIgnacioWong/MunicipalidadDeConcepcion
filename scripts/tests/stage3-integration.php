<?php
/** Security fixtures: execute exclusively in the disposable stage-3 stack. */
if ('cli' !== PHP_SAPI || 'isolated' !== getenv('SITIO_CERO_TEST_ENVIRONMENT') || !is_file('/tmp/concepcion-stage3-isolated.marker') || !preg_match('/^concepcion-stage3-[a-z0-9-]+-db:3306$/', (string) getenv('WORDPRESS_DB_HOST'))) {
    fwrite(STDERR, "This test requires the disposable stage-3 environment.\n");
    exit(1);
}
$_SERVER['HTTP_HOST'] = 'localhost:8080';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = array();
require '/var/www/html/wp-load.php';
wp_set_current_user(1);
$checks = array();
set_error_handler(static function ($severity, $message, $file, $line) {
    if ($severity & (E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE)) {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }
    return false;
});

function stage3_check($condition, $label) {
    global $checks;
    if (!$condition) {
        throw new RuntimeException($label);
    }
    $checks[] = array('test' => $label, 'passed' => true);
}

function stage3_post($type, $author = 1, $status = 'draft') {
    $_POST = array();
    $id = wp_insert_post(wp_slash(array('post_type' => $type, 'post_status' => $status, 'post_title' => 'Prueba de integridad ' . wp_generate_password(8, false), 'post_content' => 'Texto con apóstrofe y C:\\ruta\\archivo', 'post_author' => $author)), true);
    if (is_wp_error($id) || !$id) {
        throw new RuntimeException('fixture_post_failed');
    }
    update_post_meta($id, '_stage3_keep', 'conservar');
    return $id;
}

function stage3_meta($id) {
    $meta = get_post_meta($id);
    ksort($meta);
    return $meta;
}

function stage3_types() {
    return array('topbar_item', 'footer_columna', 'participacion_c', 'municipalidad', 'canal_ciudadano', 'evento_municipal', 'direccion_municipal', 'noticia', 'aviso', 'aviso_grilla', 'concurso_publico', 'lamina_hero', 'plan_regulador', 'agenda_canal');
}

function stage3_users() {
    $users = get_option('_stage3_fixture_users');
    if (is_array($users)) {
        return $users;
    }
    $users = array();
    foreach (array('administrator', 'editor', 'author', 'contributor', 'subscriber') as $role) {
        $id = wp_insert_user(array('user_login' => 'stage3-' . $role . '-' . wp_generate_password(8, false), 'user_pass' => wp_generate_password(40), 'role' => $role));
        if (is_wp_error($id)) {
            throw new RuntimeException('fixture_user_failed');
        }
        $users[$role] = $id;
    }
    update_option('_stage3_fixture_users', $users, false);
    return $users;
}

function stage3_cookie($id) {
    $expires = time() + 1800;
    $token = WP_Session_Tokens::get_instance($id)->create($expires);
    $pairs = array();
    foreach (array(AUTH_COOKIE => 'auth', LOGGED_IN_COOKIE => 'logged_in', SECURE_AUTH_COOKIE => 'secure_auth') as $name => $scheme) {
        $cookie = wp_generate_auth_cookie($id, $expires, $scheme, $token);
        $pairs[] = $name . '=' . $cookie;
        $_COOKIE[$name] = $cookie;
    }
    return implode('; ', $pairs);
}

function stage3_media() {
    $uploads = wp_upload_dir();
    $directory = $uploads['basedir'] . '/stage3-fixtures';
    wp_mkdir_p($directory);
    // A fixed 1-pixel PNG fixture; no executable or encoded application payload.
    $png = hex2bin('89504e470d0a1a0a0000000d49484452000000010000000108060000001f15c4890000000b49444154789c636000020000050001a5f645400000000049454e44ae426082');
    $files = array('image.png' => array('image/png', $png), 'document.pdf' => array('application/pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF\n"), 'forged.pdf' => array('application/pdf', "<?php echo 'not a document';"), 'wrong.jpg' => array('image/jpeg', $png));
    $ids = array();
    foreach ($files as $name => $data) {
        $path = $directory . '/' . $name;
        file_put_contents($path, $data[1]);
        $ids[$name] = wp_insert_attachment(array('post_title' => 'Stage 3 ' . $name, 'post_status' => 'inherit', 'post_mime_type' => $data[0], 'post_author' => 1), $path);
    }
    return $ids;
}

try {
    $mode = $argv[1] ?? 'full';
    if ('switch-theme' === $mode) {
        $alternate = '';
        foreach (wp_get_themes() as $slug => $theme) {
            if ('sitio-cero' !== $slug && !$theme->errors()) {
                $alternate = $slug;
                break;
            }
        }
        if (!$alternate) {
            throw new RuntimeException('alternate_theme_not_available');
        }
        switch_theme($alternate);
        echo json_encode(array('status' => 'passed', 'alternate_theme' => $alternate), JSON_THROW_ON_ERROR);
        exit;
    }
    if ('check-alternate-theme' === $mode) {
        foreach (stage3_types() as $type) {
            stage3_check(post_type_exists($type), 'content_type_survives_theme_change:' . $type);
        }
        stage3_check(taxonomy_exists('categoria_noticia'), 'taxonomy_survives_theme_change');
        stage3_check(!function_exists('sitio_cero_setup'), 'original_theme_not_loaded');
        stage3_check(count(get_registered_meta_keys('post', 'direccion_municipal')) > 10, 'metadata_survives_theme_change');
        switch_theme('sitio-cero');
        echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
        exit;
    }
    $contracts = sitio_cero_field_contracts();
    $users = stage3_users();
    if ('http-fixtures' === $mode) {
        $out = array();
        foreach ($users as $role => $user_id) {
            wp_set_current_user($user_id);
            $topbar = array(stage3_post('topbar_item', $user_id), stage3_post('topbar_item', $user_id));
            $laminas = array(stage3_post('lamina_hero', $user_id), stage3_post('lamina_hero', $user_id));
            update_post_meta($laminas[0], 'sitio_cero_hero_cta_text', wp_slash("O'Higgins C:\\ruta\\archivo"));
            $news = stage3_post('noticia', $user_id);
            $cookie = stage3_cookie($user_id);
            $out[$role] = array('user_id' => $user_id, 'cookie' => $cookie, 'topbar' => $topbar, 'laminas' => $laminas, 'noticia' => $news, 'topbar_nonce' => wp_create_nonce('sitio_cero_topbar_sort'), 'lamina_nonce' => wp_create_nonce('sitio_cero_lamina_sort'), 'clone_nonce' => wp_create_nonce('sitio_cero_clone_lamina_' . $laminas[0]), 'rest_nonce' => wp_create_nonce('wp_rest'));
        }
        wp_set_current_user(1);
        $escaped = stage3_post('noticia', 1, 'publish');
        global $wpdb;
        $wpdb->update($wpdb->posts, array('post_title' => 'Texto <img src="invalid" onerror="stage3Unexpected()">'), array('ID' => $escaped));
        clean_post_cache($escaped);
        $out['_escape_path'] = wp_parse_url(get_permalink($escaped), PHP_URL_PATH);
        echo json_encode($out, JSON_THROW_ON_ERROR);
        exit;
    }

    foreach (stage3_types() as $type) {
        stage3_check(post_type_exists($type), 'registered_content_type:' . $type);
        stage3_check(str_contains((new ReflectionFunction('sitio_cero_register_noticia_post_type'))->getFileName(), '/mu-plugins/sitio-cero-content/'), 'content_model_owned_by_plugin:' . $type);
    }
    $media = stage3_media();
    stage3_check(sitio_cero_attachment_can_be_associated($media['image.png'], 'image'), 'real_image_accepted');
    stage3_check(sitio_cero_attachment_can_be_associated($media['document.pdf'], 'document'), 'real_pdf_accepted');
    stage3_check(!sitio_cero_attachment_can_be_associated($media['forged.pdf'], 'document'), 'fake_pdf_rejected_by_actual_mime');
    stage3_check(!sitio_cero_attachment_can_be_associated($media['wrong.jpg'], 'image'), 'image_mime_mismatch_rejected');
    stage3_check(!sitio_cero_attachment_can_be_associated(999999999, 'image'), 'nonexistent_media_rejected');
    stage3_check(!sitio_cero_attachment_can_be_associated(stage3_post('post'), 'image'), 'post_cannot_be_associated_as_media');
    $private_parent = stage3_post('post', 1, 'private');
    $private_image = wp_insert_attachment(array('post_title' => 'Imagen de contenido privado', 'post_status' => 'inherit', 'post_mime_type' => 'image/png', 'post_author' => 1), get_attached_file($media['image.png']), $private_parent);
    wp_set_current_user($users['author']);
    stage3_check(!sitio_cero_attachment_can_be_associated($private_image, 'image'), 'other_private_attachment_cannot_be_associated');
    wp_set_current_user($users['subscriber']);
    stage3_check(!sitio_cero_attachment_can_be_associated($media['image.png'], 'image'), 'media_association_requires_upload_capability');
    wp_set_current_user(1);

    foreach ($contracts['handlers'] as $callback => $handler) {
        if ('nav_menu_item' === $handler['post_type']) {
            continue;
        }
        $type = '*seo' === $handler['post_type'] ? 'post' : $handler['post_type'];
        $id = stage3_post($type);
        foreach ($handler['fields'] as $field => $definition) {
            $_POST = wp_slash(array($handler['nonce'] => wp_create_nonce($handler['nonce_action']), $field => in_array($definition['schema']['kind'], array('list', 'map', 'object'), true) ? 'incorrect scalar' : array('unexpected' => array('nested'))));
            $before = stage3_meta($id);
            $callback($id);
            stage3_check($before === stage3_meta($id), 'invalid_shape_preserves:' . $callback . ':' . $field);
        }
        $_POST = wp_slash(array($handler['nonce'] => wp_create_nonce($handler['nonce_action'])));
        foreach ($handler['fields'] as $field => $definition) {
            if (isset($definition['schema']['choices']) && !str_ends_with($field, '_present')) {
                $_POST[$field] = 'not-a-permitted-choice';
                break;
            }
        }
        $before = stage3_meta($id);
        $callback($id);
        stage3_check($before === stage3_meta($id), 'manipulated_choices_preserve:' . $callback);
    }

    foreach ($contracts['metadata'] as $key => $contract) {
        $type = '*seo' === $contract['post_types'][0] ? 'post' : $contract['post_types'][0];
        $registered = get_registered_meta_keys('post', $type);
        stage3_check(isset($registered[$key]) && $registered[$key]['type'] === $contract['type'] && false === $registered[$key]['show_in_rest'] && is_callable($registered[$key]['sanitize_callback']) && is_callable($registered[$key]['auth_callback']), 'typed_private_metadata:' . $key);
    }

    global $wpdb;
    foreach ($wpdb->get_col("SELECT meta_value FROM {$wpdb->postmeta} WHERE meta_key LIKE '%custom_css' AND meta_value <> ''") as $existing_css) {
        stage3_check($existing_css === sitio_cero_filter_scoped_css($existing_css), 'existing_editorial_css_preserved');
    }
    $valid_css = array('color:#123456; line-height:1.5;', '{{selector}} p{color:red;}', '{{selector}} h2, {{selector}} h3{margin-bottom:1rem;}', '@media (max-width:800px){ {{selector}} p{font-size:1rem;} }');
    foreach ($valid_css as $css) {
        stage3_check($css === sitio_cero_filter_scoped_css($css), 'valid_scoped_css:' . $css);
    }
    foreach (array('body{display:none}', '{{selector}} + body{color:red}', '{{selector}} p{color:red;} body{display:none}', '@import "https://untrusted.test/a.css";', '{{selector}} p{background:url(https://untrusted.test/x)}', 'color:expression(alert(1))', '</style><script>alert(1)</script>', '{{selector}} p{color:red', '{{selector}} p{background:u\\72l(x)}') as $css) {
        stage3_check('' === sitio_cero_filter_scoped_css($css), 'unsafe_css_rejected:' . $css);
    }
    $youtube = '<iframe src="https://www.youtube.com/embed/abc_123" title="Vídeo"></iframe>';
    stage3_check(str_contains(sitio_cero_sanitize_direccion_html($youtube), 'src="https://www.youtube.com/embed/abc_123"'), 'approved_video_preserved');
    foreach (array('https://www.youtube.com.evil.test/embed/abc', 'https://untrusted.test/embed/abc', 'http://www.youtube.com/embed/abc', 'https://name:secret@www.youtube.com/embed/abc', 'javascript:alert(1)') as $url) {
        $html = sitio_cero_sanitize_direccion_html('<iframe src="' . $url . '" srcdoc="bad" onload="alert(1)"></iframe>');
        stage3_check(!str_contains($html, 'src=') && !str_contains($html, 'srcdoc=') && !str_contains($html, 'onload='), 'unapproved_frame_blocked:' . wp_parse_url($url, PHP_URL_HOST));
    }
    $html = sitio_cero_sanitize_direccion_html('<p onclick="alert(1)">Texto <strong>legítimo</strong><script>alert(1)</script><a href="javascript:alert(1)">Enlace</a></p>');
    stage3_check(str_contains($html, '<strong>legítimo</strong>') && !str_contains($html, '<script') && !str_contains($html, 'onclick=') && !str_contains($html, 'javascript:'), 'allowed_html_preserved_executable_content_filtered');

    foreach ($users as $role => $user_id) {
        foreach ($contracts['handlers'] as $callback => $handler) {
            if ('nav_menu_item' === $handler['post_type']) {
                continue;
            }
            $type = '*seo' === $handler['post_type'] ? 'post' : $handler['post_type'];
            foreach (array('own', 'other') as $ownership) {
                foreach (array('draft', 'publish') as $status) {
                    wp_set_current_user(1);
                    $id = stage3_post($type, 'own' === $ownership ? $user_id : 1, $status);
                    $key = '';
                    foreach ($handler['fields'] as $field => $definition) {
                        if (isset($contracts['metadata'][$field]) && in_array($definition['schema']['kind'], array('text', 'textarea', 'url', 'enum', 'flag', 'date', 'time', 'email', 'gallery_input'), true)) {
                            $key = $field;
                            $schema = $definition['schema'];
                            break;
                        }
                    }
                    if (!$key) {
                        throw new RuntimeException('missing_role_test_field:' . $callback);
                    }
                    $choices = $schema['choices'] ?? array();
                    $value = 'gallery_input' === $schema['kind'] ? (string) $media['image.png'] : ('url' === $schema['kind'] ? 'https://example.org/stage3' : ('date' === $schema['kind'] ? '2026-11-16' : ('time' === $schema['kind'] ? '14:30' : ('email' === $schema['kind'] ? 'test@example.org' : ($choices ? end($choices) : 'Stage 3 updated')))));
                    wp_set_current_user($user_id);
                    $_POST = wp_slash(array($handler['nonce'] => wp_create_nonce($handler['nonce_action']), $key => $value));
                    $before = stage3_meta($id);
                    $callback($id);
                    $expected = in_array($role, array('administrator', 'editor'), true) || ('own' === $ownership && ('author' === $role || ('contributor' === $role && 'draft' === $status)));
                    if ('gallery_input' === $schema['kind'] && 'contributor' === $role) {
                        $expected = false;
                    }
                    stage3_check(($before !== stage3_meta($id)) === $expected, 'role_save:' . $role . ':' . $ownership . ':' . $status . ':' . $callback);
                }
            }
        }
    }

    $auth_posts = array();
    wp_set_current_user(1);
    foreach ($contracts['metadata'] as $key => $contract) {
        $type = '*seo' === $contract['post_types'][0] ? 'post' : $contract['post_types'][0];
        foreach ($users as $role => $user_id) {
            if (!isset($auth_posts[$role][$type])) {
                $auth_posts[$role][$type] = stage3_post($type, $user_id);
            }
            $id = $auth_posts[$role][$type];
            $expected = 'subscriber' !== $role;
            if ('nav_menu_item' === $type || str_ends_with($key, '_custom_css') || str_starts_with($key, '_sitio_cero_')) {
                $expected = 'administrator' === $role;
            } elseif (in_array($key, array('sitio_cero_noticia_gallery_ids', 'sitio_cero_concurso_documentos'), true)) {
                $expected = in_array($role, array('administrator', 'editor', 'author'), true);
            }
            stage3_check(user_can($user_id, 'edit_post_meta', $id, $key) === $expected, 'registered_metadata_role:' . $role . ':' . $key);
        }
    }

    wp_set_current_user(1);
    $menu = wp_create_nav_menu('Stage 3 permissions');
    $item = wp_update_nav_menu_item($menu, 0, array('menu-item-title' => 'Prueba', 'menu-item-type' => 'custom', 'menu-item-url' => home_url('/'), 'menu-item-status' => 'publish'));
    foreach ($users as $role => $user_id) {
        wp_set_current_user(1);
        update_post_meta($item, '_sitio_cero_menu_icon', 'google:apartment');
        wp_set_current_user($user_id);
        $_POST = array('update-nav-menu-nonce' => wp_create_nonce('update-nav_menu'), 'menu-item-sitio-cero-icon-custom' => array($item => 'dashicons dashicons-admin-site'));
        sitio_cero_save_menu_item_icon_field($menu, $item);
        stage3_check(('google:apartment' !== get_post_meta($item, '_sitio_cero_menu_icon', true)) === ('administrator' === $role), 'menu_role:' . $role);
    }
    wp_set_current_user(1);
    $before = stage3_meta($item);
    $_POST = array('menu-item-sitio-cero-icon-custom' => array($item => 'invalid without nonce'));
    sitio_cero_save_menu_item_icon_field($menu, $item);
    stage3_check($before === stage3_meta($item), 'menu_nonce_required');

    foreach ($users as $role => $user_id) {
        wp_set_current_user(1);
        $id = stage3_post('plan_regulador', $user_id);
        $old = '{{selector}} p{color:#111111;}';
        update_post_meta($id, 'sitio_cero_plan_regulador_custom_css', $old);
        wp_set_current_user($user_id);
        $_POST = array('sitio_cero_plan_regulador_meta_nonce' => wp_create_nonce('sitio_cero_save_plan_regulador_meta'), 'sitio_cero_plan_regulador_custom_css' => '{{selector}} p{color:#222222;}');
        sitio_cero_save_plan_regulador_meta($id);
        stage3_check(('administrator' === $role ? '{{selector}} p{color:#222222;}' : $old) === get_post_meta($id, 'sitio_cero_plan_regulador_custom_css', true), 'css_role:' . $role);
    }
    wp_set_current_user(1);
    $_POST = array();
    $direction = stage3_post('direccion_municipal');
    $_POST = wp_slash(array(
        'sitio_cero_direccion_municipal_meta_nonce' => wp_create_nonce('sitio_cero_save_direccion_municipal_meta'),
        'sitio_cero_direccion_director' => "O'Higgins C:\\ruta\\archivo",
        'sitio_cero_direccion_telefonos' => array('+56 41 123 4567'),
        'sitio_cero_direccion_resource_block_title' => array('Documentos'),
        'sitio_cero_direccion_resource_block_type' => array('documentos'),
        'sitio_cero_direccion_resource_block_html' => array('<p><strong>Información</strong></p>'),
        'sitio_cero_direccion_resource_block_links' => array('Documento | https://example.org/document.pdf'),
        'sitio_cero_direccion_section_title' => array('Unidad'),
        'sitio_cero_direccion_section_style' => array('paper'),
        'sitio_cero_direccion_section_buttons_style' => array('card'),
        'sitio_cero_direccion_section_content' => array('<p>Contenido de la unidad</p>'),
        'sitio_cero_direccion_section_button_label' => array(array('Consultar')),
        'sitio_cero_direccion_section_button_url' => array(array('https://example.org/consulta')),
        'sitio_cero_direccion_section_button_target' => array(array('_blank')),
        'sitio_cero_direccion_section_accordion_title' => array(array('Detalle')),
        'sitio_cero_direccion_section_accordion_content' => array(array('<p>Información adicional</p>')),
        'sitio_cero_direccion_section_subtab_title' => array(array('Pestaña')),
        'sitio_cero_direccion_section_subtab_content' => array(array('<p>Contenido de pestaña</p>')),
    ));
    sitio_cero_save_direccion_municipal_meta($direction);
    $sections = get_post_meta($direction, 'sitio_cero_direccion_sections', true);
    $resources = get_post_meta($direction, 'sitio_cero_direccion_resource_blocks', true);
    stage3_check("O'Higgins C:\\ruta\\archivo" === get_post_meta($direction, 'sitio_cero_direccion_director', true), 'valid_direction_text_preserves_slashes');
    stage3_check('Documentos' === ($resources[0]['title'] ?? ''), 'valid_resource_block_saved');
    stage3_check('_blank' === ($sections[0]['buttons'][0]['target'] ?? '') && 'Detalle' === ($sections[0]['accordions'][0]['title'] ?? '') && 'Pestaña' === ($sections[0]['subtabs'][0]['title'] ?? ''), 'valid_nested_direction_fields_saved');
    $_POST = array();
    $array_revision = wp_save_post_revision($direction);
    stage3_check(is_int($array_revision) && $array_revision > 0, 'structured_metadata_revision_created');
    $changed_sections = $sections;
    $changed_sections[0]['title'] = 'Cambio de sección';
    update_post_meta($direction, 'sitio_cero_direccion_sections', wp_slash($changed_sections));
    wp_save_post_revision($direction);
    wp_restore_post_revision($array_revision);
    stage3_check($sections === get_post_meta($direction, 'sitio_cero_direccion_sections', true), 'structured_metadata_restored_by_revision');
    $plan = stage3_post('plan_regulador');
    $_POST = array(
        'sitio_cero_plan_regulador_meta_nonce' => wp_create_nonce('sitio_cero_save_plan_regulador_meta'),
        'sitio_cero_plan_regulador_group_title' => array('Modificación'),
        'sitio_cero_plan_regulador_group_category' => array('modificacion'),
        'sitio_cero_plan_regulador_group_visual_column' => array('left'),
        'sitio_cero_plan_regulador_group_manual_order' => array('3'),
        'sitio_cero_plan_regulador_document_title' => array(array('Resolución')),
        'sitio_cero_plan_regulador_document_url' => array(array('https://example.org/resolucion.pdf')),
        'sitio_cero_plan_regulador_document_type' => array(array('resolucion')),
        'sitio_cero_plan_regulador_document_featured' => array(array('1')),
    );
    sitio_cero_save_plan_regulador_meta($plan);
    $groups = get_post_meta($plan, 'sitio_cero_plan_regulador_document_groups', true);
    stage3_check('left' === ($groups[0]['visual_column'] ?? '') && 'resolucion' === ($groups[0]['documents'][0]['type'] ?? '') && '1' === ($groups[0]['documents'][0]['featured'] ?? ''), 'valid_nested_plan_fields_saved');
    $_POST = array();
    $revision_post = stage3_post('noticia');
    update_post_meta($revision_post, 'sitio_cero_seo_title', 'Antes de la revisión');
    $revision = wp_save_post_revision($revision_post);
    stage3_check(is_int($revision) && $revision > 0, 'metadata_revision_created');
    update_post_meta($revision_post, 'sitio_cero_seo_title', 'Después de la revisión');
    wp_save_post_revision($revision_post);
    wp_restore_post_revision($revision);
    stage3_check('Antes de la revisión' === get_post_meta($revision_post, 'sitio_cero_seo_title', true), 'registered_metadata_restored_by_revision');

    echo json_encode(array('status' => 'passed', 'checks' => $checks), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    while (ob_get_level()) {
        ob_end_clean();
    }
    echo json_encode(array('status' => 'failed', 'failed_test' => $error->getMessage(), 'file' => basename($error->getFile()), 'line' => $error->getLine(), 'passed_checks' => count($checks)), JSON_THROW_ON_ERROR);
    exit(1);
}
