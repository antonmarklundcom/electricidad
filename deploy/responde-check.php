<?php
/**
 * Proves the Responde connection from the server without creating a lead.
 *
 *     php deploy/responde-check.php
 *
 * Uses Responde's test mode (X-Responde-Test): the key, the business and the
 * body are checked for real, nothing is stored and nobody is notified. The call
 * does reach the live business, so get the owner's yes first. Prints no secrets.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/lib/bootstrap.php';

$yes = static fn (bool $value): string => $value ? 'yes' : 'NO';
echo 'private folder writable: ', $yes(private_dir() !== null && is_writable(private_dir())), "\n";
echo 'Responde configured:     ', $yes(responde_configured()), "\n";
echo 'form open:               ', $yes(contact_ready()), "\n";
echo 'phone numbers hidden:    ', $yes(form_only()), "\n";

if (!responde_configured()) {
    exit(1);
}

$body   = responde_body([
    'name'     => 'Prueba factory-test',
    'phone'    => '0981000999',
    'message'  => 'Prueba de conexión en modo de prueba.',
    'page_url' => url('/contacto/'),
]);
$result = responde_send($body, 'factory-test-' . site('domain') . '-' . gmdate('Ymd'), true);

echo 'test-mode lead:          ', $result['ok'] ? 'accepted' : 'REFUSED',
    ' (HTTP ', $result['status'], $result['error'] !== '' ? ', ' . $result['error'] : '', ")\n";
if ($result['status'] === 201) {
    echo "Responde ignored test mode: a real lead was created. Remove it in Responde.\n";
}

exit($result['ok'] ? 0 : 1);
