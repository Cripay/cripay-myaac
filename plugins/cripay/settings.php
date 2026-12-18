<?php

/**
 * The module's settings: Admin Panel → Settings → Cripay. Read with setting('cripay.<field>').
 *
 * @license MIT
 */

return [
	'name' => 'Cripay',
	'key' => 'cripay',
	'settings' => [
		[
			'type' => 'section',
			'title' => 'Cripay: crypto payments for points',
		],
		'enabled' => [
			'name' => 'Enable Cripay',
			'type' => 'boolean',
			'desc' => 'Shows "Pay with crypto" on the points page of the Gesior shop.',
			'default' => false,
		],
		'api_key' => [
			'name' => 'API key',
			'type' => 'password',
			'desc' => 'Your secret key from the Cripay console → Developers: cpr_test_… while you test, cpr_live_… to take real payments.',
			'default' => '',
		],
		'webhook_secret' => [
			'name' => 'Webhook secret',
			'type' => 'password',
			'desc' => 'The signing secret (whsec_…) of the webhook endpoint you add in the Cripay console → Developers → Webhooks. The address to paste there is on Admin Panel → Cripay → Orders.',
			'default' => '',
		],
		'currency' => [
			'name' => 'Currency',
			'type' => 'text',
			'desc' => 'The currency of the package prices, as a three-letter code: USD, EUR, BRL…',
			'default' => 'USD',
		],
		'packages' => [
			'name' => 'Point packages',
			'type' => 'textarea',
			'desc' => 'One package per line, as "price = points". For example "5.00 = 500" sells 500 points for 5.00.',
			'default' => "5.00 = 500\n10.00 = 1100\n25.00 = 3000",
		],
		'accepted_assets' => [
			'name' => 'Accepted coins',
			'type' => 'text',
			'desc' => 'Optional, comma-separated, for example "USDT, USDC". Empty accepts every coin your Cripay account accepts.',
			'default' => '',
		],
		'accepted_chains' => [
			'name' => 'Accepted networks',
			'type' => 'text',
			'desc' => 'Optional, comma-separated network ids, for example "tron, polygon". Empty accepts every network your Cripay account accepts.',
			'default' => '',
		],
		'payment_window' => [
			'name' => 'Payment window (minutes)',
			'type' => 'number',
			'min' => 5,
			'max' => 2880,
			'desc' => 'How long the player has to send the payment.',
			'default' => 60,
		],
		'api_url' => [
			'name' => 'API URL',
			'type' => 'text',
			'desc' => 'Leave empty. Only for testing against another Cripay API.',
			'default' => '',
		],
	],
];
