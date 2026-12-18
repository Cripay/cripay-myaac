<?php

/**
 * Gesior shop filter (GESIOR_SHOP_GATEWAYS): the Cripay box on the points page, next to the shop's other methods.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

if (!setting('cripay.enabled')) {
    return;
}

$cripayLink = htmlspecialchars(getLink('points') . '?system=cripay', ENT_QUOTES);
$cripayLogo = htmlspecialchars(BASE_URL . 'plugins/cripay/images/cripay.png', ENT_QUOTES);
$args['gateways'][] = <<<HTML
<div class="floating-box" id="cripay-gateway">
	<div class="floating-logo-box">
		<a href="{$cripayLink}" title="Pay with crypto"><img class="floating-logo" src="{$cripayLogo}" width="50" height="50" alt="Cripay" border="0" /></a><br/>
	</div>
	<div class="info-box">
		Crypto: stablecoins and Bitcoin.<br/>
		<a href="{$cripayLink}"><b>Pay with crypto</b></a>
	</div>
</div>
HTML;
