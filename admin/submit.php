<?php
require __DIR__ . '/config.php';

function submit_wants_json(): bool
{
    $contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    $requestedWith = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));

    if (strpos($contentType, 'application/json') !== false) {
        return true;
    }
    if (strpos($accept, 'application/json') !== false) {
        return true;
    }
    if ($requestedWith === 'xmlhttprequest' || $requestedWith === 'fetch') {
        return true;
    }

    return strpos($accept, 'text/html') === false;
}

function submit_send_response(int $statusCode, array $payload, string $fallbackFragment = '', string $redirectUrl = ''): void
{
    if (submit_wants_json()) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }

    if (!empty($payload['ok']) && $redirectUrl !== '') {
        header('Location: ' . $redirectUrl, true, 303);
        exit;
    }

    $referer = trim((string) ($_SERVER['HTTP_REFERER'] ?? ''));
    $parsedReferer = $referer !== '' ? parse_url($referer) : false;
    $refererScheme = is_array($parsedReferer) ? strtolower((string) ($parsedReferer['scheme'] ?? '')) : '';
    $refererHost = is_array($parsedReferer) ? strtolower((string) ($parsedReferer['host'] ?? '')) : '';
    $refererPort = is_array($parsedReferer) && isset($parsedReferer['port']) ? ':' . $parsedReferer['port'] : '';
    $refererAuthority = $refererHost . $refererPort;
    $currentHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $isSameHost = in_array($refererScheme, ['http', 'https'], true)
        && $currentHost !== ''
        && ($refererAuthority === $currentHost || $refererHost === $currentHost);

    if (!empty($payload['ok']) && $isSameHost) {
        $baseUrl = strtok($referer, '#');
        $sep = strpos($baseUrl, '?') === false ? '?' : '&';
        $target = $baseUrl . $sep . 'submitted=1&bonus_unlocked=1' . $fallbackFragment;
        header('Location: ' . $target, true, 303);
        exit;
    }

    http_response_code($statusCode);
    header('Content-Type: text/html; charset=UTF-8');
    $ok = !empty($payload['ok']);
    $title = $ok ? 'Request Confirmed' : 'Submission Error';
    $message = htmlspecialchars((string) ($payload['message'] ?? ($ok ? 'Lead captured successfully.' : 'Something went wrong.')), ENT_QUOTES, 'UTF-8');
    $backHref = $isSameHost ? htmlspecialchars($referer, ENT_QUOTES, 'UTF-8') : htmlspecialchars(site_url('/'), ENT_QUOTES, 'UTF-8');

    echo "<!DOCTYPE html><html lang=\"en\"><head><meta charset=\"UTF-8\"><meta name=\"viewport\" content=\"width=device-width,initial-scale=1\"><title>{$title}</title></head>"
        . "<body style=\"font-family:Inter,system-ui,sans-serif;background:#f8fafc;color:#0f172a;display:flex;min-height:100vh;align-items:center;justify-content:center;padding:24px;\">"
        . "<div style=\"max-width:460px;width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px;text-align:center;\">"
        . "<h1 style=\"margin:0 0 10px;font-size:22px;\">{$title}</h1>"
        . "<p style=\"margin:0 0 20px;color:#475569;line-height:1.5;\">{$message}</p>"
        . "<a href=\"{$backHref}\" style=\"display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:10px 18px;border-radius:10px;\">Return to page</a>"
        . "</div></body></html>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    submit_send_response(405, ['ok' => false, 'message' => 'Method not allowed']);
}

$rawInput = file_get_contents('php://input');
$payload = [];

if (!empty($rawInput)) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $payload = $decoded;
    }
}

if (empty($payload)) {
    $payload = $_POST;
}

$honeypot = trim((string) ($payload['website_hp'] ?? $payload['_gotcha'] ?? ''));
if ($honeypot !== '') {
    submit_send_response(200, [
        'ok' => true,
        'saved' => false,
        'message' => 'Lead captured successfully.',
    ]);
}

$name = app_substr(trim((string) ($payload['name'] ?? '')), 0, 120);
$email = app_substr(trim((string) ($payload['email'] ?? '')), 0, 190);
$company = app_substr(trim((string) ($payload['company'] ?? '')), 0, 255);
$phone = app_substr(trim((string) ($payload['phone'] ?? '')), 0, 40);
$message = app_substr(trim((string) ($payload['message'] ?? '')), 0, 1000);
$source = app_substr(trim((string) ($payload['source'] ?? 'unknown')), 0, 100);
$category = app_substr(trim((string) ($payload['category'] ?? 'enquiry')), 0, 80);
$requestType = app_substr(trim((string) ($payload['request_type'] ?? 'lead_submission')), 0, 80);
$services = $payload['service'] ?? [];
if (!is_array($services)) {
    $services = $services ? [$services] : [];
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    submit_send_response(422, ['ok' => false, 'message' => 'A valid email is required.']);
}

if ($name === '') {
    $localPart = strstr($email, '@', true);
    $name = $localPart !== false && $localPart !== '' ? ucfirst(str_replace(['.', '_', '-'], ' ', $localPart)) : 'New Lead';
}

$attribFields = [
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_content',
    'utm_term',
    'gclid',
    'wbraid',
    'gbraid',
    'fbclid',
    'ttclid',
    'ref',
    'fbp',
    'fbc',
    'landing_page',
    'referrer',
];

$attribution = [];
foreach ($attribFields as $field) {
    if (isset($payload[$field]) && is_string($payload[$field])) {
        $val = app_substr(trim($payload[$field]), 0, 500);
        if ($val !== '') {
            $attribution[$field] = $val;
        }
    }
}

$eventId = app_substr(trim((string) ($payload['event_id'] ?? '')), 0, 100);

$lead = [
    'name' => $name,
    'email' => $email,
    'company' => $company,
    'phone' => $phone,
    'message' => $message,
    'services' => $services,
    'source' => $source,
    'category' => $category,
    'request_type' => $requestType,
    'event_id' => $eventId,
    'attribution' => $attribution,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
];

$saved = app_save_lead($lead);
$webhookUrl = app_get_webhook_url();
$webhookResult = app_post_webhook($webhookUrl, $saved);
$capiResult = app_send_meta_capi_lead($saved);

$fragment = strpos($source, 'bonus') !== false ? '#bonus' : '';
$redirectUrl = site_partner_redirect_for_source($source);
submit_send_response(200, [
    'ok' => true,
    'saved' => true,
    'message' => 'Lead captured successfully.',
    'lead_id' => $saved['id'] ?? null,
    'event_id' => $eventId !== '' ? $eventId : ($saved['id'] ?? null),
    'webhook_ok' => (bool) ($webhookResult['ok'] ?? false),
    'capi_ok' => (bool) ($capiResult['ok'] ?? false),
], $fragment, $redirectUrl);
