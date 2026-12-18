<?php

/**
 * The player's page, /points?system=cripay (loaded by the Gesior shop's points page, which has already checked the
 * CSRF token of a POST): the point packages with a pay button each, the status of an order, and the account's latest
 * orders. Pressing a button opens the package's Cripay payment and sends the player to its checkout.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

/**
 * @var bool $logged
 * @var OTS_Account $account_logged
 */

$cripay = cripay_myaac();
$cripaySettings = $cripay['settings'];
$cripayStore = $cripay['store'];
$cripayPage = getLink('points') . '?system=cripay';
$cripayHtml = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$cripayError = '';
if (!$cripayStore->installed()) {
    $cripayStore->install();
}

if ($logged && $cripaySettings['ready'] && strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $cripayResult = \Cripay\MyAAC\Purchase::start(
        $cripaySettings,
        $cripayStore,
        ['account_id' => (int) $account_logged->getId(), 'email' => (string) $account_logged->getEMail()],
        is_string($_POST['package'] ?? null) ? $_POST['package'] : '',
        ['site' => $cripay['site'], 'return' => $cripayPage . '&order={order}', 'back' => $cripayPage],
        time(),
        'cripay_myaac_log'
    );
    if ($cripayResult['ok']) {
        header('Location: ' . $cripayResult['url'], true, 303);
        exit;
    }
    $cripayErrors = [
        'package' => 'Choose one of the packages.',
        'rate_unavailable' => 'The exchange rate is not available right now. Try again in a few minutes.',
        'unsupported_currency' => 'This price cannot be paid in crypto. Contact the server team.',
        'unavailable' => 'Crypto payments are not available right now. Try again later.',
    ];
    $cripayError = $cripayErrors[$cripayResult['error']] ?? $cripayErrors['unavailable'];
}

echo '<h2>Pay with crypto</h2>';

if (!$logged) {
    echo '<p>Log in to buy points.</p>';

    return;
}

if (!$cripaySettings['ready'] || !$cripaySettings['packages']) {
    echo '<p>Crypto payments are not available right now.</p>';
    if (admin()) {
        echo '<p><b>Admin:</b> enable the module and enter the API key, the webhook secret and at least one package in Admin Panel → Settings → Cripay.</p>';
    }

    return;
}

if ($cripayError !== '') {
    echo '<div class="cripay-error" style="color:#b00020;margin-bottom:10px"><b>' . $cripayHtml($cripayError) . '</b></div>';
}

$cripayStatuses = [
    'open' => 'Waiting for your payment.',
    'pending' => 'A transfer arrived. The points are added when the full payment is confirmed.',
    'paid' => 'Paid. The points were added to your account.',
    'failed' => 'Not paid. You can buy the package again.',
];

$cripayOrderId = is_string($_GET['order'] ?? null) && preg_match('/^[1-9]\d{0,9}$/D', $_GET['order']) === 1 ? (int) $_GET['order'] : 0;
$cripayOrder = $cripayOrderId ? $cripayStore->order($cripayOrderId) : null;
if ($cripayOrder && $cripayOrder['account_id'] === (int) $account_logged->getId()) {
    echo '<div class="cripay-order" id="cripay-order" data-status="' . $cripayHtml($cripayOrder['status']) . '" style="margin-bottom:15px">';
    echo '<p><b>Order ' . $cripayOrder['id'] . ': ' . $cripayOrder['points'] . ' points for ' . $cripayHtml($cripayOrder['amount'] . ' ' . $cripayOrder['currency']) . '</b><br/>';
    echo $cripayHtml($cripayStatuses[$cripayOrder['status']] ?? $cripayOrder['status']) . '</p>';
    if (in_array($cripayOrder['status'], ['open', 'pending'], true)) {
        echo '<p><a href="' . $cripayHtml($cripayPage . '&order=' . $cripayOrder['id']) . '">Check again</a></p>';
    }
    echo '</div>';
}

echo '<p>Pick a package. You pay on Cripay\'s checkout with a crypto wallet or an exchange, and the points are added to your account when the payment is confirmed.</p>';
echo '<table class="myaac-table" id="cripay-packages" style="width:100%"><thead><tr><th>Points</th><th>Price</th><th></th></tr></thead><tbody>';
foreach ($cripaySettings['packages'] as $cripayIndex => $cripayPackage) {
    echo '<tr><td>' . $cripayPackage['points'] . ' points</td><td>' . $cripayHtml($cripayPackage['amount'] . ' ' . $cripayPackage['currency']) . '</td><td style="text-align:center">';
    echo '<form method="post" action="' . $cripayHtml($cripayPage) . '">';
    echo csrf(true);
    echo '<input type="hidden" name="package" value="' . $cripayIndex . '"/>';
    echo '<button type="submit" class="cripay-pay">Pay with crypto</button></form></td></tr>';
}
echo '</tbody></table>';

$cripayOrders = $cripayStore->orders(5, (int) $account_logged->getId());
if ($cripayOrders) {
    echo '<h3 style="margin-top:20px">Your latest crypto orders</h3><table class="myaac-table" id="cripay-orders" style="width:100%"><thead><tr><th>Order</th><th>Points</th><th>Price</th><th>Status</th></tr></thead><tbody>';
    foreach ($cripayOrders as $cripayRow) {
        echo '<tr><td><a href="' . $cripayHtml($cripayPage . '&order=' . $cripayRow['id']) . '">' . $cripayRow['id'] . '</a></td><td>' . $cripayRow['points'] . '</td><td>' . $cripayHtml($cripayRow['amount'] . ' ' . $cripayRow['currency']) . '</td><td>' . $cripayHtml(ucfirst($cripayRow['status'])) . '</td></tr>';
    }
    echo '</tbody></table>';
}
