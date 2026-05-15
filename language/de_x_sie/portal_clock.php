<?php
/**
*
* @package Portal Clock v1.0.0 for Board3 Portal
* @copyright (c) 2022 - 2026 Mike-on-Tour
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
$lang = array_merge($lang, [
	// Module
	'MOT_PORTALCLOCK'							=> 'Bahnhofsuhr',

	// Activation error messges
	'MOT_PORTALCLOCK_EXT_NOT_ENABLE_ERROR'		=> 'Die Erweiterung „%1$s“ kann nicht aktiviert werden. Prüfen Sie die Voraussetzungen, die für die Erweiterung notwendig sind.',
	'MOT_PORTALCLOCK_NO_PORTAL_ERROR'			=> 'Bahnhofsuhr kann nicht aktiviert werden, weil das Portal nicht aktiv ist',
	'MOT_PORTALCLOCK_PHPBB_VERSION_ERROR'		=> 'Minimum ist phpBB %1$s, aber kleiner als „%2$s“',
	'MOT_PORTALCLOCK_PHP_VERSION_ERROR'			=> 'Minimum PHP-Version ist „%1$s“, aber kleiner als „%2$s“',

	//ACP
	'ACP_MOT_PORTALCLOCK_SETTINGS'				=> 'Einstellungen für die Bahnhofsuhr',
	'ACP_MOT_PORTALCLOCK_SETTINGS_EXP'			=> 'Hier können Sie die Einstellungen für das Modul zur Anzeige einer Bahnhofsuhr ändern.',
	'ACP_MOT_PORTALCLOCK_BODY'					=> 'Uhrengehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_EXP'				=> 'Hier können Sie ein Uhrengehäuse auswählen.',
	'ACP_MOT_PORTALCLOCK_DIAL'					=> 'Ziffernblatt',
	'ACP_MOT_PORTALCLOCK_DIAL_EXP'				=> 'Hier können Sie ein Ziffernblatt auswählen.',
	'ACP_MOT_PORTALCLOCK_HOURHAND'				=> 'Stundenzeiger',
	'ACP_MOT_PORTALCLOCK_HOURHAND_EXP'			=> 'Hier können Sie einen Stundenzeiger auswählen.',
	'ACP_MOT_PORTALCLOCK_MINHAND'				=> 'Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_EXP'			=> 'Hier können Sie einen Minutenzeiger auswählen.',
	'ACP_MOT_PORTALCLOCK_SECHAND'				=> 'Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_EXP'			=> 'Hier können Sie einen Sekundenzeiger auswählen.',
	'ACP_MOT_PORTALCLOCK_BOSS'					=> 'Zeigerabdeckung',
	'ACP_MOT_PORTALCLOCK_BOSS_EXP'				=> 'Hier können Sie eine Zeigerabdeckung auswählen.',
	'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR'		=> 'Verhalten des Minutenzeigers',
	'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR_EXP'	=> 'Hier können Sie das Verhalten des Minutenzeigers auswählen.',
	'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR'		=> 'Verhalten des Sekundenzeigers',
	'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR_EXP'	=> 'Hier können Sie das Verhalten des Sekundenzeigers auswählen.',

	// Clock body variables
	'ACP_MOT_PORTALCLOCK_BODY_NONE'				=> 'Kein Gehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_SMALL_WHITE'		=> 'Weißes randloses Gehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_ROUND'			=> 'Rundes Gehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_ROUND_GREEN'		=> 'Rundes grünes Gehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_SQUARE'			=> 'Quadratisches Gehäuse',
	'ACP_MOT_PORTALCLOCK_BODY_VIENNA'			=> 'Wiener Gehäuse',

	// Clock dial variables
	'ACP_MOT_PORTALCLOCK_DIAL_NONE'				=> 'Kein Ziffernblatt',
	'ACP_MOT_PORTALCLOCK_DIAL_HOUR_STROKE'		=> 'Stundenstriche',
	'ACP_MOT_PORTALCLOCK_DIAL_GERMAN_STROKE'	=> 'Stunden- und Minutenstriche, Deutschland',
	'ACP_MOT_PORTALCLOCK_DIAL_AUSTRIA_STROKE'	=> 'Stunden- und Minutenstriche, Österreich',
	'ACP_MOT_PORTALCLOCK_DIAL_SWISS_STROKE'		=> 'Stunden- und Minutenstriche, Schweiz',
	'ACP_MOT_PORTALCLOCK_DIAL_VIENNA_STROKE'	=> 'Wiener Stunden- und Minutenstriche',

	//Hour hand variables
	'ACP_MOT_PORTALCLOCK_HOURHAND_POINTED'		=> 'Spitzer Stundenzeiger',
	'ACP_MOT_PORTALCLOCK_HOURHAND_BAR'			=> 'Rechteckiger Stundenzeiger',
	'ACP_MOT_PORTALCLOCK_HOURHAND_SWISS'		=> 'Schweizer Stundenzeiger',
	'ACP_MOT_PORTALCLOCK_HOURHAND_VIENNA'		=> 'Wiener Stundenzeiger',

	//Minute hand variables
	'ACP_MOT_PORTALCLOCK_MINHAND_POINTED'		=> 'Spitzer Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_BAR'			=> 'Rechteckiger Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_SWISS'			=> 'Schweizer Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_VIENNA'		=> 'Wiener Minutenzeiger',

	//Second hand variables
	'ACP_MOT_PORTALCLOCK_SECHAND_NONE'			=> 'Kein Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_BAR'			=> 'Rechteckiger Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_HOLE'			=> 'Sekundenzeiger mit Loch',
	'ACP_MOT_PORTALCLOCK_SECHAND_NEWHOLE'		=> 'Sekundenzeiger mit größerem Loch',
	'ACP_MOT_PORTALCLOCK_SECHAND_SWISS'			=> 'Schweizer Sekundenzeiger',

	//Boss variables
	'ACP_MOT_PORTALCLOCK_BOSS_NONE'				=> 'Keine Zeigerabdeckung',
	'ACP_MOT_PORTALCLOCK_BOSS_BLACK'			=> 'Schwarze Zeigerabdeckung',
	'ACP_MOT_PORTALCLOCK_BOSS_RED'				=> 'Rote Zeigerabdeckung',
	'ACP_MOT_PORTALCLOCK_BOSS_VIENNA'			=> 'Wiener Zeigerabdeckung',

	// Minute hand behavior
	'ACP_MOT_PORTALCLOCK_MINHAND_CREEP'			=> 'Kriechender Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_BOUNCE'		=> 'Springender Minutenzeiger',
	'ACP_MOT_PORTALCLOCK_MINHAND_ELASTIC'		=> 'Elastisch springender Minutenzeiger',

	// Second hand behavior
	'ACP_MOT_PORTALCLOCK_SECHAND_CREEP'			=> 'Kriechender Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_BOUNCE'		=> 'Springender Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_ELASTIC'		=> 'Elastisch springender Sekundenzeiger',
	'ACP_MOT_PORTALCLOCK_SECHAND_OVERHASTY'		=> 'Vorauseilender Sekundenzeiger',
]);
