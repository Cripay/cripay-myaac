<?php

/**
 * Runs when the plugin is installed: creates the module's tables.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

require_once __DIR__ . '/bootstrap.php';

global $db;

$cripayStore = new \Cripay\MyAAC\Store($db, TABLE_PREFIX);
$cripayStore->install();
if (function_exists('success')) {
    success('Cripay: set the API key, the webhook secret and the point packages in Admin Panel → Settings → Cripay.');
}
