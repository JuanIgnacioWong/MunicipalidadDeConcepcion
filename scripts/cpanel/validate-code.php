<?php
/** Read-only preflight: validate the content plugin manifest without loading it. */
if ('cli' !== PHP_SAPI || !in_array($argc, array(2, 3), true)) {
    exit(1);
}
try {
    if (PHP_VERSION_ID < 80200) {
        throw new RuntimeException('unsupported_php');
    }
    $repository = realpath($argv[1]);
    if (false === $repository) {
        throw new RuntimeException('missing_repository');
    }
    $core = $repository . '/wp-content/mu-plugins/sitio-cero-content';
    if (!is_file($core . '/config/fields.json') || is_link($core . '/config/fields.json')) {
        throw new RuntimeException('missing_contract');
    }
    $configuration = json_decode(file_get_contents($core . '/config/fields.json'), true, 64, JSON_THROW_ON_ERROR);
    if (!is_array($configuration['modules'] ?? null) || !$configuration['modules'] || !is_array($configuration['handlers'] ?? null) || !is_array($configuration['metadata'] ?? null)) {
        throw new RuntimeException('invalid_contract');
    }
    foreach ($configuration['modules'] as $module) {
        if (!is_string($module) || !preg_match('#^(?:model|admin)/[a-z-]+$#D', $module) || !is_file($core . '/' . $module . '.php') || is_link($core . '/' . $module . '.php')) {
            throw new RuntimeException('missing_module');
        }
    }
    if (3 === $argc) {
        $version_file = rtrim($argv[2], '/') . '/wp-includes/version.php';
        if (!is_file($version_file) || !preg_match('/\$wp_version\s*=\s*[\'"]([^\'"]+)[\'"]\s*;/', file_get_contents($version_file), $version) || version_compare($version[1], '6.4', '<')) {
            throw new RuntimeException('unsupported_wordpress');
        }
    }
} catch (Throwable $error) {
    $message = array('unsupported_php' => 'PHP CLI 8.2 or later is required.', 'unsupported_wordpress' => 'The destination must have a verifiable WordPress version of 6.4 or later.');
    fwrite(STDERR, 'ERROR: ' . ($message[$error->getMessage()] ?? 'The project-owned content plugin is incomplete or its manifest is invalid.') . "\n");
    exit(1);
}
