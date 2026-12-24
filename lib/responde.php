<?php
/**
 * Delivery to Responde, the inbox where enquiries are read and answered.
 *
 * Server to server only: the business key stays in the private config file and
 * no Origin header is sent (Responde refuses browser calls).
 */

declare(strict_types=1);

const RESPONDE_TIMEOUT  = 8;                  // seconds per attempt
const RESPONDE_RETRY_ON = [0, 408, 429];      // plus every 5xx

/**
 * True when URL, business id and key are present and well formed. The path must
 * be /api/public/v1: /api/v1 answers 401 to every key and looks like a bad key.
 */
function responde_configured(): bool
{
    $url  = parse_url(rtrim((string) cfg('RESPONDE_URL'), '/'));
    $host = strtolower((string) ($url['host'] ?? ''));
    $safe = ($url['scheme'] ?? '') === 'https' || in_array($host, ['127.0.0.1', 'localhost'], true);

    return is_array($url) && $host !== '' && $safe
        && ($url['path'] ?? '') === '/api/public/v1'
        && preg_match('/^[A-Za-z0-9_-]{1,100}$/', (string) cfg('RESPONDE_BUSINESS_ID')) === 1
        && cfg('RESPONDE_API_KEY') !== null
        && function_exists('curl_init');
}

/**
 * The Responde body for one lead from enviar.php. The qualifying answers have no
 * field of their own there, so they follow the visitor's text in the message.
 */
function responde_body(array $payload): array
{
    $labels = [
        'necesita' => 'Necesita', 'servicio' => 'Servicio', 'urgencia' => 'Para cuándo',
        'inmueble' => 'Inmueble', 'ciudad' => 'Ciudad', 'empresa' => 'Barrio',
        'resultado_herramienta' => 'Resultado de la calculadora',
    ];
    $lines = [];
    foreach ($labels as $key => $label) {
        if (!empty($payload['fields'][$key])) {
            $lines[] = $label . ': ' . $payload['fields'][$key];
        }
    }
    foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $key) {
        if (!empty($payload[$key])) {
            $lines[] = $key . ': ' . $payload[$key];
        }
    }

    /* The answers go first in the budget: a very long message is cut, they are not. */
    $facts   = mb_substr(implode("\n", $lines), 0, 1400);
    $message = trim(mb_substr((string) ($payload['message'] ?? ''), 0, 3490 - mb_strlen($facts)) . "\n\n" . $facts);

    /* A path outside this site never reaches the inbox as a clickable link. */
    $pageUrl = mb_substr((string) ($payload['page_url'] ?? ''), 0, 500);
    if (!str_starts_with($pageUrl, url('/'))) {
        $pageUrl = url('/');
    }

    return array_filter([
        'name'    => mb_substr((string) ($payload['name'] ?? ''), 0, 120),
        'phone'   => mb_substr((string) ($payload['phone'] ?? ''), 0, 40),
        'email'   => mb_strlen((string) ($payload['email'] ?? '')) <= 200 ? ($payload['email'] ?? '') : '',
        'source'  => (string) site('domain'),
        'pageUrl' => $pageUrl,
        'message' => $message,
        'tags'    => ['web'],
    ], static fn ($value) => $value !== '' && $value !== null);
}

/**
 * One enquiry, one key. The form's key is mixed with the body, so a retry of the
 * same enquiry replays, and a corrected one is not refused as a reused key.
 */
function responde_key(string $formKey, array $body): string
{
    return 'electricidad-' . substr(hash('sha256', $formKey . '|' . serialize($body)), 0, 48);
}

/**
 * Sends the lead, with one retry on a network error, 408, 429 or 5xx.
 *
 * $test uses Responde's test mode: every check runs and nothing is stored. It is
 * used by deploy/responde-check.php only, never by the public form.
 *
 * @return array{ok:bool,status:int,error:string} never contains the key or the lead
 */
function responde_send(array $body, string $key, bool $test = false): array
{
    if (!responde_configured()) {
        return ['ok' => false, 'status' => 0, 'error' => 'not-configured'];
    }

    $endpoint = rtrim((string) cfg('RESPONDE_URL'), '/')
              . '/businesses/' . rawurlencode((string) cfg('RESPONDE_BUSINESS_ID')) . '/leads';
    $headers  = [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . cfg('RESPONDE_API_KEY'),
        'Idempotency-Key: ' . $key,
    ];
    if ($test) {
        $headers[] = 'X-Responde-Test: 1';
    }

    $status = 0;
    $data   = null;
    for ($attempt = 1; $attempt <= 2; $attempt++) {
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => RESPONDE_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
        ]);
        $response = curl_exec($ch);
        $status   = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $data = is_string($response) ? json_decode($response, true) : null;

        if (!in_array($status, RESPONDE_RETRY_ON, true) && $status < 500) {
            break;
        }
        if ($attempt === 1) {
            usleep(400000);
        }
    }

    /* 201 must name the stored contact: a proxy page or a test answer is not a delivery. */
    $ok = $test
        ? $status === 200 && ($data['test'] ?? null) === true
        : $status === 201 && !empty($data['contactId']);

    $error = is_array($data) && is_string($data['error'] ?? null)
        ? (preg_replace('/[^a-z0-9_]/', '', $data['error']) ?? '')
        : '';

    return ['ok' => $ok, 'status' => $status, 'error' => $ok ? '' : $error];
}
