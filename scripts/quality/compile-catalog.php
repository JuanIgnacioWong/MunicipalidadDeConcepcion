<?php
/** Build runtime catalogs from the versioned dictionary, without bootstrapping WordPress. */
if ('cli' !== PHP_SAPI || 4 !== $argc) {
    exit(1);
}
// Gettext 4 is pinned through WP-CLI; its legacy cast emits a PHP 8.5-only deprecation.
// Runtime/source lint remains on E_ALL; suppress this dependency notice only for this build.
error_reporting(E_ALL & ~E_DEPRECATED);
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$translations = Gettext\Translations::fromPoFile($argv[1]);
$dictionary = json_decode(file_get_contents($argv[2]), true, 32, JSON_THROW_ON_ERROR);
$translations->setLanguage('en_US');
$translations->setPluralForms(2, '(n != 1)');
$translations->setHeader('PO-Revision-Date', '2026-11-17 00:00+0000');
$translations->setHeader('Last-Translator', 'Project interface catalog');
$translations->setHeader('Language-Team', 'Project interface catalog');
$translated = 0;
foreach ($translations as $translation) {
    $original = $translation->getOriginal();
    if (!array_key_exists($original, $dictionary)) {
        continue;
    }
    $value = $dictionary[$original];
    $translation->setTranslation(is_array($value) ? $value[0] : $value);
    if (is_array($value)) {
        $translation->setPluralTranslations(array_slice($value, 1));
    }
    $translated++;
}
$translations->toPoFile($argv[3] . '.po');
$translations->toMoFile($argv[3] . '.mo');
echo json_encode(array('catalog_entries' => count($translations), 'translated' => $translated), JSON_THROW_ON_ERROR);
