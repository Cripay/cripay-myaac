<?php

/**
 * Cripay's webhook endpoint: /payments-notify/cripay (or /index.php/payments-notify/cripay without friendly URLs).
 * Paste this address in the Cripay console → Developers → Webhooks. See src/Webhook.php for what it does.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

require_once PLUGINS . 'gesior-shop-system/src/Shop.php';
if (is_file(PLUGINS . 'gesior-shop-system/config.php')) {
    require_once PLUGINS . 'gesior-shop-system/config.php';
}

$cripay = cripay_myaac();
if (!$cripay['store']->installed()) {
    $cripay['store']->install();
}
[$cripayStatus, $cripayBody] = \Cripay\MyAAC\Webhook::handle(
    (string) file_get_contents('php://input'),
    $_SERVER,
    $cripay['settings'],
    $cripay['store'],
    $cripay['site'],
    \Cripay\MyAAC\Config::pointsColumn(Shop::getDonationType()),
    time(),
    'cripay_myaac_log'
);

while (ob_get_level() > 0) {
    ob_end_clean();
}
http_response_code($cripayStatus);
header('Content-Type: text/plain; charset=utf-8');
echo $cripayBody;
exit;
