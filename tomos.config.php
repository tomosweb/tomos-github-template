<?php

$githubRepository = getenv('GITHUB_REPOSITORY');
if (!is_string($githubRepository) || !preg_match('/^([A-Za-z0-9_.-]+)\/([A-Za-z0-9_.-]+)$/D', $githubRepository, $matches)) {
    throw new RuntimeException('GITHUB_REPOSITORY must be set to owner/repository.');
}

$owner = strtolower($matches[1]);
$repository = strtolower($matches[2]);
$siteName = getenv('TOMOS_SITE_NAME');
if (!is_string($siteName) || trim($siteName) === '') {
    $siteName = $repository;
}

$siteLanguage = 'ja';
$siteLanguageFile = __DIR__ . '/.tomos-site-language';
if (is_file($siteLanguageFile) && !is_link($siteLanguageFile)) {
    $candidateLanguage = trim((string) file_get_contents($siteLanguageFile));
    if (strlen($candidateLanguage) <= 35 && preg_match('/\A[A-Za-z]{2,8}(?:-[A-Za-z0-9]{1,8}){0,7}\z/D', $candidateLanguage) === 1) {
        $parts = explode('-', $candidateLanguage);
        $parts[0] = strtolower($parts[0]);
        for ($index = 1; $index < count($parts); $index++) {
            $parts[$index] = strlen($parts[$index]) === 4 && ctype_alpha($parts[$index])
                ? ucfirst(strtolower($parts[$index]))
                : ((strlen($parts[$index]) === 2 || strlen($parts[$index]) === 3) ? strtoupper($parts[$index]) : strtolower($parts[$index]));
        }
        $siteLanguage = implode('-', $parts);
    }
}

$basePath = $repository === $owner . '.github.io' ? '' : '/' . $repository;
$siteUrl = 'https://' . $owner . '.github.io';
$customDomainFile = __DIR__ . '/CNAME';
if (is_file($customDomainFile)) {
    $customDomain = trim((string) file_get_contents($customDomainFile));
    if (!preg_match('/\A(?=.{1,253}\z)(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,63}\z/D', $customDomain)) {
        throw new RuntimeException('Invalid custom domain in CNAME.');
    }
    $siteUrl = 'https://' . strtolower($customDomain);
    $basePath = '';
}
$tomosRoot = getenv('TOMOS_ROOT');
if (!is_string($tomosRoot) || trim($tomosRoot) === '') {
    throw new RuntimeException('TOMOS_ROOT must point to the pinned Tomos checkout.');
}

return [
    'site' => [
        'name' => $siteName,
        'description' => '',
        'url' => $siteUrl,
        'base_path' => $basePath,
        'language' => $siteLanguage,
    ],
    'theme' => [
        'name' => 'tomos-minimal',
    ],
    'paths' => [
        'content_dir' => __DIR__ . '/content',
        'cache_dir' => __DIR__ . '/.tomos-cache',
        'theme_dir' => rtrim($tomosRoot, DIRECTORY_SEPARATOR) . '/themes',
    ],
    'features' => [
        'search' => true,
        'tags' => true,
        'rss' => true,
        'sitemap' => true,
    ],
];
