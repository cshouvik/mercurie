<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/partners.php';

$page = strtolower(trim((string) ($_GET['page'] ?? 'refnow')));
$productSlug = strtolower(trim((string) ($_GET['product'] ?? '')));

$storagePath = site_storage_dir() . '/links.json';
$targetUrl = '';

$extractUrl = static function (array $products, string $wantedSlug): string {
    foreach ($products as $productName => $links) {
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $productName)), '-');
        if ($slug === $wantedSlug && is_array($links)) {
            foreach ($links as $url) {
                $candidate = trim((string) $url);
                if ($candidate !== '' && stripos($candidate, 'example.com') === false) {
                    return $candidate;
                }
            }
        }
    }
    return '';
};

if (is_file($storagePath)) {
    $raw = file_get_contents($storagePath);
    $savedPages = json_decode($raw ?: '{}', true);

    if (is_array($savedPages) && isset($savedPages[$page]['products']) && is_array($savedPages[$page]['products'])) {
        $targetUrl = $extractUrl($savedPages[$page]['products'], $productSlug);
    }
}

if ($targetUrl === '') {
    $partner = site_find_partner($page);
    if ($partner !== null && !empty($partner['products']) && is_array($partner['products'])) {
        $targetUrl = $extractUrl($partner['products'], $productSlug);
    }
}

$parsed = $targetUrl !== '' ? parse_url($targetUrl) : false;
$scheme = is_array($parsed) ? strtolower((string) ($parsed['scheme'] ?? '')) : '';

if (!in_array($scheme, ['http', 'https'], true)) {
    header('Location: ' . site_url('/'), true, 302);
    exit;
}

$passthroughKeys = ['tid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'gbraid', 'wbraid'];
$extraQuery = [];
foreach ($passthroughKeys as $key) {
    if (isset($_GET[$key]) && is_string($_GET[$key]) && $_GET[$key] !== '') {
        $rawVal = trim($_GET[$key]);
        $extraQuery[$key] = function_exists('mb_substr') ? mb_substr($rawVal, 0, 200) : substr($rawVal, 0, 200);
    }
}

if ($extraQuery !== []) {
    $separator = strpos($targetUrl, '?') === false ? '?' : '&';
    $targetUrl .= $separator . http_build_query($extraQuery);
}

header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Robots-Tag: noindex, nofollow', true);
header('Location: ' . $targetUrl, true, 302);
exit;
