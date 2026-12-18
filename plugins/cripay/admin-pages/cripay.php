<?php

/**
 * Admin Panel → Cripay → Orders: the webhook address to paste in the Cripay console, whether the module is ready,
 * and the latest orders with their payment and notes.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');
$title = 'Cripay';

require_once PLUGINS . 'gesior-shop-system/src/Shop.php';
if (is_file(PLUGINS . 'gesior-shop-system/config.php')) {
    require_once PLUGINS . 'gesior-shop-system/config.php';
}

$cripay = cripay_myaac();
$cripaySettings = $cripay['settings'];
if (!$cripay['store']->installed()) {
    $cripay['store']->install();
}
$cripayHtml = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$cripayProblems = [];
if (!$cripaySettings['enabled']) {
    $cripayProblems[] = 'The module is off.';
}
if ($cripaySettings['mode'] === '') {
    $cripayProblems[] = 'The API key is missing or is not a Cripay secret key (cpr_test_… or cpr_live_…).';
}
if (!\Cripay\MyAAC\Core\Api::isWebhookSecret($cripaySettings['secret'])) {
    $cripayProblems[] = 'The webhook secret is missing or is not one (whsec_…).';
}
if (!$cripaySettings['packages']) {
    $cripayProblems[] = 'There are no point packages.';
}
foreach ($cripaySettings['invalid'] as $cripayLine) {
    $cripayProblems[] = 'This package line is not "price = points" and is left out: ' . $cripayLine;
}
if (\Cripay\MyAAC\Config::pointsColumn(Shop::getDonationType()) === null) {
    $cripayProblems[] = 'The shop keeps points in a column the module cannot add to: ' . Shop::getDonationType() . '.';
}

echo '<div class="box"><div class="box-body">';
echo '<p><b>Webhook URL</b> (Cripay console → Developers → Webhooks): <code id="cripay-webhook-url">' . $cripayHtml(getLink('payments-notify/cripay')) . '</code></p>';
echo '<p><b>Mode:</b> ' . $cripayHtml($cripaySettings['mode'] ?: 'none') . '. <b>Site:</b> ' . $cripayHtml($cripay['site']) . '. Settings: Admin Panel → Settings → Cripay.</p>';
if ($cripayProblems) {
    echo '<ul id="cripay-problems">';
    foreach ($cripayProblems as $cripayProblem) {
        echo '<li>' . $cripayHtml($cripayProblem) . '</li>';
    }
    echo '</ul>';
} else {
    echo '<p id="cripay-ready">Ready: players see "Pay with crypto" on the points page.</p>';
}
echo '</div></div>';

echo '<div class="box"><div class="box-body"><table class="table table-striped" id="cripay-admin-orders"><thead><tr><th>Order</th><th>Account</th><th>Points</th><th>Price</th><th>Status</th><th>Cripay payment</th><th>Note</th><th>Updated</th></tr></thead><tbody>';
foreach ($cripay['store']->orders(100) as $cripayRow) {
    echo '<tr><td>' . $cripayRow['id'] . '</td><td>' . $cripayRow['account_id'] . '</td><td>' . $cripayRow['points'] . '</td><td>' . $cripayHtml($cripayRow['amount'] . ' ' . $cripayRow['currency']) . '</td><td>' . $cripayHtml($cripayRow['status']) . '</td><td>' . $cripayHtml($cripayRow['payment_id']) . '</td><td>' . $cripayHtml($cripayRow['note']) . '</td><td>' . gmdate('Y-m-d H:i', $cripayRow['updated_at']) . ' UTC</td></tr>';
}
echo '</tbody></table></div></div>';
