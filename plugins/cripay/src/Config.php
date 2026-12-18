<?php

/**
 * The module's settings (Admin Panel → Settings → Cripay), read and checked.
 *
 * @license MIT
 */

namespace Cripay\MyAAC;

use Cripay\MyAAC\Core\Api;
use Cripay\MyAAC\Core\Checkout;
use Cripay\MyAAC\Core\Money;

final class Config
{
    public const PANEL = 'myaac';
    public const VERSION = '1.0.0';

    /** The most points one package may add. */
    public const MAX_POINTS = 10000000;

    /**
     * Reads the settings.
     *
     * @param callable $setting Returns a setting's value by its field name (MyAAC's setting('cripay.<field>')).
     * @return array{enabled: bool, key: string, secret: string, mode: string, currency: string, packages: array,
     *               invalid: array, assets: array, chains: array, window: int, api_url: string, ready: bool}
     */
    public static function read(callable $setting): array
    {
        $text = static function (string $field) use ($setting): string {
            $value = $setting($field);

            return is_scalar($value) ? trim((string) $value) : '';
        };
        $key = $text('api_key');
        $secret = $text('webhook_secret');
        $currency = strtoupper($text('currency'));
        $currency = preg_match('/^[A-Z]{3}$/D', $currency) === 1 ? $currency : 'USD';
        [$packages, $invalid] = self::packages($text('packages'), $currency);
        $enabled = (bool) $setting('enabled');
        $mode = Api::keyMode($key);

        return [
            'enabled' => $enabled,
            'key' => $key,
            'secret' => $secret,
            'mode' => $mode,
            'currency' => $currency,
            'packages' => $packages,
            'invalid' => $invalid,
            'assets' => Checkout::listSetting($text('accepted_assets'), true),
            'chains' => Checkout::listSetting($text('accepted_chains'), false),
            'window' => Checkout::window($setting('payment_window')),
            'api_url' => $text('api_url'),
            'ready' => $enabled && $mode !== '' && Api::isWebhookSecret($secret),
        ];
    }

    /**
     * The point packages, one per line as "<price> = <points>", for example "5.00 = 500".
     *
     * @return array{0: array, 1: array} The packages (`amount`, `points`, `currency`), in the order written, and the
     *                                   lines that are not a package.
     */
    public static function packages(string $lines, string $currency): array
    {
        $packages = [];
        $invalid = [];
        foreach (preg_split('/\R/', $lines) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (preg_match('/^(\d{1,9}(?:\.\d{1,2})?)\s*=\s*(\d{1,9})$/D', $line, $m) !== 1) {
                $invalid[] = $line;
                continue;
            }
            $amount = Money::normalize($m[1]);
            $points = (int) $m[2];
            if ($amount === null || Money::compare($amount, '0') !== 1 || $points < 1 || $points > self::MAX_POINTS) {
                $invalid[] = $line;
                continue;
            }
            $packages[] = ['amount' => number_format((float) $amount, 2, '.', ''), 'points' => $points, 'currency' => $currency];
        }

        return [$packages, $invalid];
    }

    /**
     * This installation, as written in the payments it opens: the host (and port and path) of the site's address.
     *
     * @param string $baseUrl MyAAC's BASE_URL.
     */
    public static function site(string $baseUrl): string
    {
        $parts = parse_url($baseUrl);
        $host = strtolower((string) ($parts['host'] ?? ''));
        if ($host === '') {
            return 'myaac';
        }
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = rtrim((string) ($parts['path'] ?? ''), '/');

        return $host . $port . $path;
    }

    /**
     * The account column the Gesior shop keeps points in (Shop::getDonationType()), when it is one points may be
     * added to.
     */
    public static function pointsColumn(string $donationType): ?string
    {
        return in_array($donationType, Store::POINT_COLUMNS, true) ? $donationType : null;
    }

    /** The API client for the settings' key. */
    public static function api(array $settings): Api
    {
        return new Api($settings['key'], $settings['api_url'], 'Cripay-MyAAC/' . self::VERSION . ' PHP/' . PHP_VERSION);
    }
}
