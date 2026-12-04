<?php
declare(strict_types=1);

/**
 * Load key=value pairs from project .env file if present (without overriding real server env vars).
 */
function site_load_env(string $envPath): void
{
    static $loaded = false;
    if ($loaded || !is_file($envPath)) {
        $loaded = true;
        return;
    }
    $loaded = true;

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0 || strpos($trimmed, '=') === false) {
            continue;
        }
        [$name, $value] = explode('=', $trimmed, 2);
        $name = trim($name);
        $value = trim($value);
        if ($name === '') {
            continue;
        }
        if (
            (substr($value, 0, 1) === '"' && substr($value, -1) === '"')
            || (substr($value, 0, 1) === "'" && substr($value, -1) === "'")
        ) {
            $value = substr($value, 1, -1);
        }
        if (getenv($name) === false) {
            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
        }
    }
}

function site_env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value !== false && $value !== '' ? (string) $value : $default;
}

define('SITE_ROOT', dirname(__DIR__));
site_load_env(SITE_ROOT . '/.env');

function site_config(): array
{
    return [
        'name' => 'Mercurie',
        'operator' => 'DRCS Ventures',
        'location' => 'Bangalore, India',
        'email' => 'drcsventures@gmail.com',
        'url' => rtrim(site_env('SITE_URL', 'https://mercurielabs.pro'), '/'),
        'meta_pixel_id' => site_env('META_PIXEL_ID', '1118551980964543'),
        'ga4_measurement_id' => site_env('GA4_MEASUREMENT_ID', ''),
        'google_ads_id' => site_env('GOOGLE_ADS_ID', ''),
        'google_ads_lead_label' => site_env('GOOGLE_ADS_LEAD_LABEL', ''),
        'google_ads_checkout_label' => site_env('GOOGLE_ADS_CHECKOUT_LABEL', ''),
        'require_consent_banner' => false,
    ];
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function site_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }

    if (PHP_SAPI === 'cli') {
        $basePath = '';
        return $basePath;
    }

    $realRoot = realpath(SITE_ROOT);
    $docRootRaw = (string) ($_SERVER['DOCUMENT_ROOT'] ?? '');
    $realDocRoot = $docRootRaw !== '' ? realpath($docRootRaw) : false;

    if ($realRoot !== false && $realDocRoot !== false) {
        $normRoot = str_replace('\\', '/', rtrim($realRoot, '/\\'));
        $normDoc = str_replace('\\', '/', rtrim($realDocRoot, '/\\'));
        if ($normRoot === $normDoc) {
            $basePath = '';
            return $basePath;
        }
        if (strpos($normRoot, $normDoc . '/') === 0) {
            $basePath = substr($normRoot, strlen($normDoc));
            return $basePath;
        }
    }

    $scriptFilename = (string) ($_SERVER['SCRIPT_FILENAME'] ?? '');
    $realScript = $scriptFilename !== '' ? realpath($scriptFilename) : false;
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));

    if ($realRoot !== false && $realScript !== false && $scriptName !== '') {
        $normRoot = str_replace('\\', '/', rtrim($realRoot, '/\\'));
        $normScript = str_replace('\\', '/', $realScript);
        if (strpos($normScript, $normRoot . '/') === 0) {
            $relScript = substr($normScript, strlen($normRoot));
            if ($relScript !== '' && substr($scriptName, -strlen($relScript)) === $relScript) {
                $prefix = substr($scriptName, 0, -strlen($relScript));
                $basePath = rtrim($prefix, '/');
                return $basePath;
            }
        }
    }

    $basePath = '';
    return $basePath;
}

function site_url(string $path = '/'): string
{
    if ($path === '') {
        $path = '/';
    }

    if (
        $path[0] === '#'
        || preg_match('#^(?:[a-z][a-z0-9+.-]*:|//)#i', $path) === 1
    ) {
        return $path;
    }

    $normalized = '/' . ltrim($path, '/');
    $basePath = site_base_path();
    if ($basePath !== '' && ($normalized === $basePath || strpos($normalized, $basePath . '/') === 0)) {
        return $normalized;
    }

    return $basePath . $normalized;
}

function site_page_url(string $page = '', string $fragment = ''): string
{
    $cleanPage = trim($page, "/ \t\n\r\0\x0B");
    $url = ($cleanPage === '' || $cleanPage === 'home' || $cleanPage === 'index')
        ? site_url('/')
        : site_url('/?page=' . rawurlencode($cleanPage));

    if ($fragment !== '') {
        $url .= '#' . ltrim($fragment, '#');
    }

    return $url;
}

function site_asset(string $relativePath): string
{
    $clean = '/' . ltrim($relativePath, '/');
    $fullPath = SITE_ROOT . $clean;
    $url = site_url($clean);
    if (is_file($fullPath)) {
        return $url . '?v=' . filemtime($fullPath);
    }
    return $url;
}

function site_storage_dir(): string
{
    $configured = rtrim(site_env('ADMIN_STORAGE_DIR', ''), '/');
    if ($configured !== '') {
        return $configured;
    }
    return SITE_ROOT . '/admin/storage';
}
