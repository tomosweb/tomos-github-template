<?php

declare(strict_types=1);

$configSource = dirname(__DIR__) . '/tomos.config.php';
$root = sys_get_temp_dir() . '/tomos-site-language-' . bin2hex(random_bytes(6));
if (!mkdir($root, 0700, true) || !copy($configSource, $root . '/tomos.config.php')) {
    throw new RuntimeException('Could not create language config fixture.');
}
putenv('GITHUB_REPOSITORY=tomosweb/example-site');
putenv('TOMOS_ROOT=/tmp/tomos-core');
try {
    $config = require $root . '/tomos.config.php';
    if (($config['site']['language'] ?? null) !== 'ja') throw new RuntimeException('Default language is not ja.');
    file_put_contents($root . '/.tomos-site-language', "en-US\n");
    $config = require $root . '/tomos.config.php';
    if (($config['site']['language'] ?? null) !== 'en-US') throw new RuntimeException('Configured language was not normalized.');
    file_put_contents($root . '/.tomos-site-language', "<script>\n");
    $config = require $root . '/tomos.config.php';
    if (($config['site']['language'] ?? null) !== 'ja') throw new RuntimeException('Invalid language did not fall back to ja.');
    unlink($root . '/.tomos-site-language');
    symlink('/etc/passwd', $root . '/.tomos-site-language');
    $config = require $root . '/tomos.config.php';
    if (($config['site']['language'] ?? null) !== 'ja') throw new RuntimeException('Symlink language file was trusted.');
} finally {
    @unlink($root . '/.tomos-site-language');
    @unlink($root . '/tomos.config.php');
    @rmdir($root);
}
echo "site_language_config_check: OK\n";
