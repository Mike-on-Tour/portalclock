<?php
/**
*
* @package Board3 Portal v2.1.x
* @packageportalclock v. 0.1.0
* @copyright (c) 2022 Mike-on-Tour
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/
namespace mot\portalclock;

class ext extends \phpbb\extension\base
{
	protected $error_message = [];
	protected $phpbb_min_ver = '3.2.3';
	protected $phpbb_below_ver = '3.4.0@dev';
	protected $php_min_ver = '7.2.0';

	public function is_enableable()
	{
		// Set the language element depending on the phpBB version (3.1.x uses the $user->lang object)
		if (phpbb_version_compare(PHPBB_VERSION, '3.2.0', '<'))
		{
			$language = $this->container->get('user');
			$language->add_lang_ext('mot/portalclock', 'portal_clock');
		}
		else
		{
			$language = $this->container->get('language');
			$language->add_lang('portal_clock', 'mot/portalclock');
		}
		$ext_name = $language->lang('MOT_PORTALCLOCK');

		// Check whether board3 portal is installed
		if (!$this->container->get('ext.manager')->is_enabled('board3/portal'))
		{
			$this->error_message[] = $language->lang('MOT_PORTALCLOCK_NO_PORTAL_ERROR');
			// Insert general message at the beginning
			array_unshift($this->error_message, $language->lang('MOT_PORTALCLOCK_EXT_NOT_ENABLE_ERROR', $ext_name));
			$this->error_message = implode('<br>', $this->error_message);
			if (phpbb_version_compare(PHPBB_VERSION, '3.3.0', '<'))
			{
				trigger_error($this->error_message, E_USER_WARNING);
			}
			return $this->error_message;
		}

		// Check requirements
		if (!$this->phpbb_requirement())
		{
			$this->error_message[] = $language->lang('MOT_PORTALCLOCK_PHPBB_VERSION_ERROR', $this->phpbb_min_ver, $this->phpbb_below_ver);
		}

		if (!$this->php_requirement())
		{
			$this->error_message[] = $language->lang('MOT_PORTALCLOCK_PHP_VERSION_ERROR', $this->php_min_ver);
		}

		if (!empty($this->error_message))
		{
			// Insert general message at the beginning
			array_unshift($this->error_message, $language->lang('MOT_PORTALCLOCK_EXT_NOT_ENABLE_ERROR', $ext_name));
			// phpBB versions before 3.3.0 must use 'trigger_error'
			if (phpbb_version_compare(PHPBB_VERSION, '3.3.0', '<'))
			{
				$this->error_message = implode('<br>', $this->error_message);
				trigger_error($this->error_message, E_USER_WARNING);
			}
		}
		return empty($this->error_message) ? true : $this->error_message;
	}

	protected function phpbb_requirement()
	{
		return (phpbb_version_compare(PHPBB_VERSION, $this->phpbb_min_ver, '>=') && phpbb_version_compare(PHPBB_VERSION, $this->phpbb_below_ver, '<'));
	}

	protected function php_requirement()
	{
		return phpbb_version_compare(PHP_VERSION, $this->php_min_ver, '>');
	}

	private function get_adm_back_link()
	{
		return adm_back_link(append_sid('index.' . $this->container->getParameter('core.php_ext'), 'i=acp_extensions&amp;mode=main'));
	}
}
