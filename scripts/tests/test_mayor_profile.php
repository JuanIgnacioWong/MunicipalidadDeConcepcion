<?php
/** Read-only checks for preserving the municipal editorial HTML when splitting it. */

define('ABSPATH', __DIR__);
require __DIR__ . '/../../wp-content/themes/sitio-cero/inc/mayor-profile.php';

$cases = array(
    'existing quotation' => array('<p>Biografía íntegra.</p><p>“Mensaje.</p><p>Continúa”.</p>', '<p>Biografía íntegra.</p>'),
    'explicit quotation' => array('<p>Trayectoria.</p><blockquote><p>Mensaje.</p></blockquote>', '<p>Trayectoria.</p>'),
    'inline emphasis' => array('<p>Trayectoria.</p><p><strong>“Mensaje”.</strong></p>', '<p>Trayectoria.</p>'),
    'encoded opening quote' => array('<p>Trayectoria.</p><p>&ldquo;Mensaje.</p>', '<p>Trayectoria.</p>'),
    'nested quote stays intact' => array('<div><p>“Cita en biografía”.</p></div><p>Texto.</p>', '<div><p>“Cita en biografía”.</p></div><p>Texto.</p>'),
    'unquoted biography' => array('<p>Texto editorial sin separador.</p>', '<p>Texto editorial sin separador.</p>'),
    'message only' => array('<p>«Mensaje completo».</p>', ''),
    'empty editorial field' => array('', ''),
);

foreach ($cases as $label => $case) {
    $parts = sitio_cero_split_mayor_profile_content($case[0]);
    if ($parts['biography'] !== $case[1] || $parts['biography'] . $parts['message'] !== $case[0]) {
        fwrite(STDERR, "FAIL: $label\n");
        exit(1);
    }
}

echo 'PASS: ' . count($cases) . " lossless editorial content cases.\n";
