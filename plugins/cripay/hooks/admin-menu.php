<?php

/**
 * Admin Panel menu (ADMIN_MENU): the Cripay orders page.
 *
 * @license MIT
 */

defined('MYAAC') or die('Direct access not allowed!');

global $menus;

$menus[] = [
	'name' => 'Cripay', 'icon' => 'coins', 'order' => 112, 'link' => [
		['name' => 'Orders', 'link' => 'cripay', 'icon' => 'list', 'order' => 10],
	],
];
