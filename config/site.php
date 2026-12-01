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

function site_asset(string $relativePath): string
{
    $clean = '/' . ltrim($relativePath, '/');
    $fullPath = SITE_ROOT . $clean;
    if (is_file($fullPath)) {
        return $clean . '?v=' . filemtime($fullPath);
    }
    return $clean;
}

function site_storage_dir(): string
{
    $configured = rtrim(site_env('ADMIN_STORAGE_DIR', ''), '/');
    if ($configured !== '') {
        return $configured;
    }
    return SITE_ROOT . '/admin/storage';
}
