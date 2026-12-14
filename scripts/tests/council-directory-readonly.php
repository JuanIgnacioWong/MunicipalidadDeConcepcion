<?php
/**
 * Read-only checks after loading wp-load.php. No fixture posts or media are made.
 * Writes from the existing save handler are intercepted in memory.
 */

defined('ABSPATH') || exit;

$checks = array();
$check = static function ($name, $condition) use (&$checks) {
    if (!$condition) {
        throw new RuntimeException($name);
    }
    $checks[] = $name;
};
$council = get_page_by_path('concejo-municipal', OBJECT, 'municipalidad');
$check('existing council page is published', $council instanceof WP_Post && 'publish' === $council->post_status);
$before = get_post_meta($council->ID);
$raw = get_post_meta($council->ID, 'sitio_cero_municipalidad_concejo_members', true);
$data = sitio_cero_prepare_council_members($raw);
$check('existing named collection is preserved', count($data) === count(array_filter($raw, static fn($m) => !empty($m['name']))));
foreach ($data as $index => $member) {
    $full = $member['name'] . ('' !== $member['affiliation'] ? ' (' . $member['affiliation'] . ')' : '');
    $check('name, affiliation and email retained at ' . $index, $full === $raw[$index]['name'] && $member['email'] === $raw[$index]['email']);
}
$check('surname initials retain approved placeholders', 'OR' === sitio_cero_council_initials('Oscar Iván Ramírez Romero') && 'ER' === sitio_cero_council_initials('Eric Alexis Riquelme Sanhueza'));
$check('unrelated service rejected', '' === sitio_cero_council_social_url('x', 'https://www.google.cl'));
$check('script URL rejected', '' === sitio_cero_council_social_url('x', 'javascript:alert(1)'));
$check('deceptive host rejected', '' === sitio_cero_council_social_url('x', 'https://x.com.evil.invalid/name'));
$check('credential URL rejected', '' === sitio_cero_council_social_url('x', 'https://user:pass@x.com/name'));
$check('service root rejected', '' === sitio_cero_council_social_url('x', 'https://x.com/'));
$check('profile URL retained', 'https://x.com/usuario' === sitio_cero_council_social_url('x', 'https://x.com/usuario'));
$check('empty collection supported', array() === sitio_cero_prepare_council_members(null));
$fixture = sitio_cero_prepare_council_members(array(array('name' => '  '), array('name' => 'Persona Apellido (A)', 'email' => 'invalid email')));
$check('blank rows omitted and invalid email hidden', 1 === count($fixture) && '' === $fixture[0]['email'] && !$fixture[0]['portrait_confirmed']);
$image = $raw[0]['image_url'];
$duplicate = sitio_cero_prepare_council_members(array(array('name' => 'Primera Persona', 'image_url' => $image), array('name' => 'Segunda Persona', 'image_url' => $image)));
$check('duplicate portraits never identify different people', !$duplicate[0]['portrait_confirmed'] && !$duplicate[1]['portrait_confirmed']);

$old_post = $GLOBALS['post'] ?? null;
$GLOBALS['post'] = $council;
$render = static function ($members) {
    ob_start();
    get_template_part('template-parts/municipalidad/council-directory', null, array('members' => $members));
    return ob_get_clean();
};
try {
    $html = $render($raw);
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    $xpath = new DOMXPath($dom);
    $check('one list item per prepared record', count($data) === $xpath->query('//ul[contains(@class,"council-directory__list")]/li')->length);
    $check('count and rendered list share their source', (string)count($data) === trim($xpath->query('//p[@class="council-directory__count"]/strong')->item(0)->textContent));
    $check('mail links are accessible and complete', count($data) === $xpath->query('//a[starts-with(@href,"mailto:") and @aria-label]')->length);
    $check('responsive portrait markup uses dimensions', count(array_filter($data, static fn($m) => $m['portrait_confirmed'])) === $xpath->query('//figure/img[@width and @height and @srcset and @sizes and @alt]')->length);
    $unsafe = $render(array(array('name' => 'Persona <img src=x onerror=alert(1)> (A)', 'x' => 'javascript:alert(1)', 'email' => 'not-email')));
    $check('unsafe source markup is never emitted', !str_contains($unsafe, 'onerror') && !str_contains($unsafe, 'javascript:') && !str_contains($unsafe, 'mailto:'));
    $empty = $render(array());
    $check('empty list has a truthful zero count', str_contains($empty, '<strong>0</strong>') && !str_contains($empty, '<li>'));
    ob_start();
    sitio_cero_render_municipalidad_concejo_metabox($council);
    $form = ob_get_clean();
    foreach (array('name', 'email', 'image', 'facebook', 'instagram', 'x', 'whatsapp') as $field) {
        $check('editor retains ' . $field, str_contains($form, 'name="sitio_cero_municipalidad_concejo_member_' . $field . '[]"'));
    }
    $check('editor retains media picker', str_contains($form, 'sitio-cero-media-picker'));
} finally {
    $GLOBALS['post'] = $old_post;
}

$original_user = get_current_user_id();
$original_post = $_POST;
$admins = get_users(array('role' => 'administrator', 'number' => 1, 'fields' => 'ID'));
$check('existing authorized role available', !empty($admins));
$writes = array();
$intercept = static function ($check, $id, $key, $value = null) use (&$writes, $council) {
    if ((int)$id === (int)$council->ID) {
        $writes[$key] = $value;
        return true;
    }
    return $check;
};
add_filter('update_post_metadata', $intercept, PHP_INT_MAX, 4);
add_filter('delete_post_metadata', $intercept, PHP_INT_MAX, 4);
try {
    wp_set_current_user((int)$admins[0]);
    $_POST = array(
        'sitio_cero_municipalidad_bio_meta_nonce' => wp_create_nonce('sitio_cero_save_municipalidad_bio_meta'),
        'sitio_cero_concejo_fields_present' => '1',
        'sitio_cero_municipalidad_concejo_members_present' => '1',
        'sitio_cero_municipalidad_concejo_enabled' => '1',
    );
    $reordered = array_reverse($raw);
    foreach (array('name' => 'name', 'email' => 'email', 'image' => 'image_url', 'facebook' => 'facebook', 'instagram' => 'instagram', 'x' => 'x', 'whatsapp' => 'whatsapp') as $field => $key) {
        $_POST['sitio_cero_municipalidad_concejo_member_' . $field] = array_column($reordered, $key);
    }
    sitio_cero_save_municipalidad_bio_meta($council->ID);
    $saved = $writes['sitio_cero_municipalidad_concejo_members'] ?? array();
    $check('existing save handler preserves reordered names, affiliations and photos', array_column($saved, 'name') === array_column($reordered, 'name') && array_column($saved, 'image_url') === array_column($reordered, 'image_url'));
    $check('council submission does not write biography', !array_key_exists('sitio_cero_municipalidad_bio_text', $writes));
    $writes = array();
    $_POST['sitio_cero_municipalidad_bio_meta_nonce'] = 'invalid';
    sitio_cero_save_municipalidad_bio_meta($council->ID);
    $check('invalid nonce cannot save', array() === $writes);
} finally {
    remove_filter('update_post_metadata', $intercept, PHP_INT_MAX);
    remove_filter('delete_post_metadata', $intercept, PHP_INT_MAX);
    wp_set_current_user($original_user);
    $_POST = $original_post;
}
$check('stored council metadata unchanged throughout', $before === get_post_meta($council->ID));
echo wp_json_encode(array('status' => 'passed', 'checks' => $checks), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
