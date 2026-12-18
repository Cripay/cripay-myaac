<?php

/**
 * Gesior shop filter (GESIOR_SHOP_ENABLED): /points?system=cripay loads the module's page.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

if (($args['system'] ?? '') !== 'cripay' || !setting('cripay.enabled')) {
    return;
}

$args['enabled']['cripay'] = true;
$args['file'] = PLUGINS . 'cripay/payments/cripay.php';
