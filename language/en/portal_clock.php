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
	'MOT_PORTALCLOCK'							=> 'Station clock',

	// Activation error messges
	'MOT_PORTALCLOCK_EXT_NOT_ENABLE_ERROR'		=> 'The extension „%1$s“ can not be enabled. Please check whether the necessary requirements for this extension are satisfied.',
	'MOT_PORTALCLOCK_NO_PORTAL_ERROR'			=> 'You need to install and activate „Board3 Portal“ prior to activating this extension',
	'MOT_PORTALCLOCK_PHPBB_VERSION_ERROR'		=> 'Minimum version of phpBB required is „%1$s“ but less than „%2$s“',
	'MOT_PORTALCLOCK_PHP_VERSION_ERROR'			=> 'Minimum version of PHP is „%1$s“ but less than „%2$s“',

	//ACP
	'ACP_MOT_PORTALCLOCK_SETTINGS'				=> 'Settings for members without user-group and warnings',
	'ACP_MOT_PORTALCLOCK_SETTINGS_EXP'			=> 'This is where you customize your module for displaying a station clock.',
	'ACP_MOT_PORTALCLOCK_BODY'					=> 'Clock body',
	'ACP_MOT_PORTALCLOCK_BODY_EXP'				=> 'Please select a clock body.',
	'ACP_MOT_PORTALCLOCK_DIAL'					=> 'Clock dial',
	'ACP_MOT_PORTALCLOCK_DIAL_EXP'				=> 'Please select a clock dial.',
	'ACP_MOT_PORTALCLOCK_HOURHAND'				=> 'Hour hand',
	'ACP_MOT_PORTALCLOCK_HOURHAND_EXP'			=> 'Please select a hour hand.',
	'ACP_MOT_PORTALCLOCK_MINHAND'				=> 'Minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_EXP'			=> 'Please select a minute hand.',
	'ACP_MOT_PORTALCLOCK_SECHAND'				=> 'Second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_EXP'			=> 'Please select a second hand.',
	'ACP_MOT_PORTALCLOCK_BOSS'					=> 'Clock boss',
	'ACP_MOT_PORTALCLOCK_BOSS_EXP'				=> 'Please select a clock boss.',
	'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR'		=> 'Minute hand behavior',
	'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR_EXP'	=> 'Please select a behavior for the minute hand.',
	'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR'		=> 'Second hand behavior',
	'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR_EXP'	=> 'Please select a behavior for the second hand.',

	// Clock body variables
	'ACP_MOT_PORTALCLOCK_BODY_NONE'				=> 'No body',
	'ACP_MOT_PORTALCLOCK_BODY_SMALL_WHITE'		=> 'Small white body',
	'ACP_MOT_PORTALCLOCK_BODY_ROUND'			=> 'Round body',
	'ACP_MOT_PORTALCLOCK_BODY_ROUND_GREEN'		=> 'Round green body',
	'ACP_MOT_PORTALCLOCK_BODY_SQUARE'			=> 'Square body',
	'ACP_MOT_PORTALCLOCK_BODY_VIENNA'			=> 'Vienna body',

	// Clock dial variables
	'ACP_MOT_PORTALCLOCK_DIAL_NONE'				=> 'No dial',
	'ACP_MOT_PORTALCLOCK_DIAL_HOUR_STROKE'		=> 'Hour strokes',
	'ACP_MOT_PORTALCLOCK_DIAL_GERMAN_STROKE'	=> 'German hour and minute strokes',
	'ACP_MOT_PORTALCLOCK_DIAL_AUSTRIA_STROKE'	=> 'Austrian hour and minute strokes',
	'ACP_MOT_PORTALCLOCK_DIAL_SWISS_STROKE'		=> 'Swiss hour and minute strokes',
	'ACP_MOT_PORTALCLOCK_DIAL_VIENNA_STROKE'	=> 'Vienna hour and minute strokes',

	//Hour hand variables
	'ACP_MOT_PORTALCLOCK_HOURHAND_POINTED'		=> 'Pointed hour hand',
	'ACP_MOT_PORTALCLOCK_HOURHAND_BAR'			=> 'Bar hour hand',
	'ACP_MOT_PORTALCLOCK_HOURHAND_SWISS'		=> 'Swiss hour hand',
	'ACP_MOT_PORTALCLOCK_HOURHAND_VIENNA'		=> 'Vienna hour hand',

	//Minute hand variables
	'ACP_MOT_PORTALCLOCK_MINHAND_POINTED'		=> 'Pointed minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_BAR'			=> 'Bar minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_SWISS'			=> 'Swiss minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_VIENNA'		=> 'Vienna minute hand',

	//Second hand variables
	'ACP_MOT_PORTALCLOCK_SECHAND_NONE'			=> 'No second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_BAR'			=> 'Bar second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_HOLE'			=> 'Second hand with hole',
	'ACP_MOT_PORTALCLOCK_SECHAND_NEWHOLE'		=> 'Second hand with bigger hole',
	'ACP_MOT_PORTALCLOCK_SECHAND_SWISS'			=> 'Swiss second hand',

	//Boss variables
	'ACP_MOT_PORTALCLOCK_BOSS_NONE'				=> 'No boss',
	'ACP_MOT_PORTALCLOCK_BOSS_BLACK'			=> 'Black boss',
	'ACP_MOT_PORTALCLOCK_BOSS_RED'				=> 'Red boss',
	'ACP_MOT_PORTALCLOCK_BOSS_VIENNA'			=> 'Vienna boss',

	// Minute hand behavior
	'ACP_MOT_PORTALCLOCK_MINHAND_CREEP'			=> 'Creeping minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_BOUNCE'		=> 'Bouncing minute hand',
	'ACP_MOT_PORTALCLOCK_MINHAND_ELASTIC'		=> 'Elastically bouncing minute hand',

	// Second hand behavior
	'ACP_MOT_PORTALCLOCK_SECHAND_CREEP'			=> 'Creeping second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_BOUNCE'		=> 'Bouncing second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_ELASTIC'		=> 'Elastically bouncing second hand',
	'ACP_MOT_PORTALCLOCK_SECHAND_OVERHASTY'		=> 'Overhasty second hand',
]);
