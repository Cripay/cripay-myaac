<?php

/**
 * Loaded on every request (autoload "init"): the module's classes and one helper for the pages.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

require_once __DIR__ . '/bootstrap.php';

if (!function_exists('cripay_myaac')) {
    /**
     * The module's settings and tables, and this installation's site.
     *
     * @return array{settings: array, store: \Cripay\MyAAC\Store, site: string}
     */
    function cripay_myaac(): array
    {
        global $db;

        return [
            'settings' => \Cripay\MyAAC\Config::read(static function (string $field) {
                return setting('cripay.' . $field);
            }),
            'store' => new \Cripay\MyAAC\Store($db, TABLE_PREFIX),
            'site' => \Cripay\MyAAC\Config::site(BASE_URL),
        ];
    }

    /** Writes a line to MyAAC's system/logs/cripay.log. */
    function cripay_myaac_log(string $line): void
    {
        log_append('cripay.log', $line);
    }
}
