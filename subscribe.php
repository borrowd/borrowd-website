<?php
// Newsletter signup handler: forwards an email address to EmailOctopus (API v2).
// Reads credentials from emailoctopus-config.php in the same directory,
// which returns ['api_key' => '...', 'list_id' => '...'].
// Responds with JSON: {"ok": bool, "message": string} and a matching HTTP status.

require_once __DIR__ . '/partials/i18n.php';

header('Content-Type: application/json');

function respond(int $status, bool $ok, string $message): void
{
    http_response_code($status);
    echo json_encode(['success' => $ok, 'error' => $ok ? null : $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, false, i18n_translate('Method not allowed.'));
}

$config = require __DIR__ . '/emailoctopus-config.php';

if (empty($config['api_key']) || empty($config['list_id'])) {
    error_log('subscribe.php: api_key or list_id missing from emailoctopus-config.php');
    respond(500, false, i18n_translate('Something went wrong. Please try again.'));
}

// Accept a regular form post (FormData) or a JSON body.
$email = $_POST['email_address'] ?? null;
if ($email === null) {
    $json = json_decode(file_get_contents('php://input'), true);
    $email = is_array($json) ? ($json['email_address'] ?? null) : null;
}
$email = trim((string) $email);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, false, i18n_translate('Please enter a valid email address.'));
}

$url = 'https://api.emailoctopus.com/lists/' . rawurlencode($config['list_id']) . '/contacts';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $config['api_key'],
        'Content-Type: application/json',
    ],
    CURLOPT_POSTFIELDS     => json_encode(['email_address' => $email]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
]);

$body   = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($body === false) {
    error_log('subscribe.php: cURL error: ' . curl_error($ch));
    respond(502, false, i18n_translate('Something went wrong. Please try again.'));
}

if ($status >= 200 && $status < 300) {
    respond(200, true, i18n_translate("Thanks! You're on the list."));
}

// Contact already on the list.
if ($status === 409) {
    respond(200, true, i18n_translate("You're already subscribed."));
}

// Anything else: log the API response so it shows in the PHP error log.
error_log('subscribe.php: EmailOctopus returned ' . $status . ': ' . $body);

if ($status === 422) {
    respond(422, false, i18n_translate('Please enter a valid email address.'));
}

respond(502, false, i18n_translate('Something went wrong. Please try again.'));
