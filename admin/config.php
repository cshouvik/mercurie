<?php

require_once dirname(__DIR__) . '/config/site.php';
require_once dirname(__DIR__) . '/config/partners.php';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? null) == 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function app_env($key, $default = '')
{
    return site_env((string) $key, (string) $default);
}

function app_substr(string $value, int $start, ?int $length = null): string
{
    if (function_exists('mb_substr')) {
        return $length === null ? mb_substr($value, $start) : mb_substr($value, $start, $length);
    }
    return $length === null ? substr($value, $start) : substr($value, $start, $length);
}

define('ADMIN_USERNAME', app_env('ADMIN_USERNAME', 'admin'));
define('ADMIN_PASSWORD', app_env('ADMIN_PASSWORD', ''));
define('ADMIN_PASSWORD_HASH', app_env('ADMIN_PASSWORD_HASH', ''));
define('ADMIN_STORAGE_PATH', site_storage_dir() . '/leads.json');
define('ADMIN_LINKS_PATH', site_storage_dir() . '/links.json');
define('DEFAULT_WEBHOOK_URL', 'https://mercurielabs.pro/webhook');
define('META_PIXEL_ID', app_env('META_PIXEL_ID', site_config()['meta_pixel_id']));
define('META_CAPI_TOKEN', app_env('META_CAPI_TOKEN', ''));
define('META_TEST_EVENT_CODE', app_env('META_TEST_EVENT_CODE', ''));

function app_verify_admin_credentials(string $username, string $password): bool
{
    if (!hash_equals(ADMIN_USERNAME, $username)) {
        return false;
    }

    if (ADMIN_PASSWORD_HASH !== '') {
        return password_verify($password, ADMIN_PASSWORD_HASH);
    }

    if (ADMIN_PASSWORD !== '') {
        return hash_equals(ADMIN_PASSWORD, $password);
    }

    return false;
}

function app_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function app_verify_csrf_token(?string $token): bool
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    return is_string($token) && $sessionToken !== '' && hash_equals($sessionToken, $token);
}

function app_is_admin_logged_in()
{
    return ($_SESSION['admin_logged_in'] ?? false) === true && ($_SESSION['admin_user'] ?? '') === ADMIN_USERNAME;
}

function app_require_admin()
{
    if (!app_is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function app_get_webhook_url()
{
    return app_env('WEBHOOK_URL', app_env('ADMIN_WEBHOOK_URL', DEFAULT_WEBHOOK_URL));
}

function app_ensure_storage_dir(string $filePath): void
{
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function app_read_leads()
{
    app_ensure_storage_dir(ADMIN_STORAGE_PATH);
    if (!file_exists(ADMIN_STORAGE_PATH)) {
        file_put_contents(ADMIN_STORAGE_PATH, '[]', LOCK_EX);
    }

    $raw = file_get_contents(ADMIN_STORAGE_PATH);
    $records = json_decode($raw ?: '[]', true);

    return is_array($records) ? $records : [];
}

function app_save_lead($lead)
{
    app_ensure_storage_dir(ADMIN_STORAGE_PATH);
    $records = app_read_leads();
    $lead['id'] = $lead['id'] ?? (string) round(microtime(true) * 1000);
    $lead['created_at'] = $lead['created_at'] ?? date('c');
    $records[] = $lead;
    file_put_contents(ADMIN_STORAGE_PATH, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

    return $lead;
}

function app_delete_lead(string $id): bool
{
    $leadId = trim($id);
    if ($leadId === '') {
        return false;
    }

    $records = app_read_leads();
    $originalCount = count($records);

    $filtered = array_values(array_filter(
        $records,
        fn ($lead) => (string) ($lead['id'] ?? '') !== $leadId
    ));

    if (count($filtered) === $originalCount) {
        return false;
    }

    file_put_contents(ADMIN_STORAGE_PATH, json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
    return true;
}

function app_post_webhook($url, $payload)
{
    if (!$url || $url === DEFAULT_WEBHOOK_URL) {
        return ['ok' => false, 'message' => 'Webhook not configured'];
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $error) {
        return ['ok' => false, 'message' => $error ?: 'Webhook request failed'];
    }

    return ['ok' => $status >= 200 && $status < 300, 'status' => $status, 'body' => $response];
}

function app_send_meta_capi_lead(array $lead): array
{
    if (META_PIXEL_ID === '' || META_CAPI_TOKEN === '') {
        return ['ok' => false, 'skipped' => true, 'message' => 'Meta CAPI not configured'];
    }

    $email = strtolower(trim((string) ($lead['email'] ?? '')));
    $firstName = strtolower(trim((string) strtok((string) ($lead['name'] ?? ''), ' ')));
    $phone = preg_replace('/\D+/', '', (string) ($lead['phone'] ?? ''));
    $attrib = is_array($lead['attribution'] ?? null) ? $lead['attribution'] : [];

    $userData = array_filter([
        'em' => $email !== '' ? [hash('sha256', $email)] : null,
        'fn' => $firstName !== '' ? [hash('sha256', $firstName)] : null,
        'ph' => $phone !== '' ? [hash('sha256', $phone)] : null,
        'client_ip_address' => $lead['ip'] ?? null,
        'client_user_agent' => $lead['user_agent'] ?? null,
        'fbp' => !empty($attrib['fbp']) ? (string) $attrib['fbp'] : null,
        'fbc' => !empty($attrib['fbc']) ? (string) $attrib['fbc'] : null,
    ]);

    $eventPayload = [
        'data' => [
            [
                'event_name' => 'Lead',
                'event_time' => time(),
                'action_source' => 'website',
                'event_id' => (string) ($lead['event_id'] ?? $lead['id'] ?? ''),
                'event_source_url' => (string) ($attrib['landing_page'] ?? ''),
                'user_data' => $userData,
                'custom_data' => [
                    'content_name' => (string) ($lead['request_type'] ?? 'lead_submission'),
                    'content_category' => (string) ($lead['category'] ?? 'enquiry'),
                ],
            ],
        ],
    ];

    if (META_TEST_EVENT_CODE !== '') {
        $eventPayload['test_event_code'] = META_TEST_EVENT_CODE;
    }

    $endpoint = sprintf(
        'https://graph.facebook.com/v20.0/%s/events?access_token=%s',
        rawurlencode(META_PIXEL_ID),
        rawurlencode(META_CAPI_TOKEN)
    );

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($eventPayload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $error) {
        return ['ok' => false, 'message' => $error ?: 'Meta CAPI request failed'];
    }

    return ['ok' => $status >= 200 && $status < 300, 'status' => $status];
}
