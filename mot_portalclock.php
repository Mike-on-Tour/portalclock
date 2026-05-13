<?php
/**
*
* @package Board3 Portal v2.1.x
* @copyright (c) 2022 Mike-on-Tour
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

namespace mot\portalclock;

/**
* @package check_users
* @copyright (c) 2011 - 2019 Mike-on-Tour
*/
class mot_portalclock extends \board3\portal\modules\module_base
{
	/**
	* Allowed columns: Just sum up your options (Exp: left + right = 10)
	* top		1
	* left		2
	* center	4
	* right	8
	* bottom	16
	*/
	public $columns = 10;

	/**
	* Default modulename
	*/
	public $name = 'MOT_PORTALCLOCK';

	/**
	* Default module-image:
	* file must be in "{T_THEME_PATH}/images/portal/"
	*/
	public $image_src = 'portal_clock.png';

	/**
	* module-language file
	* file must be in "language/{$user->lang}/mods/portal/"
	*/
	public $language = [
		'vendor'	=>	'mot/portalclock',
		'file'		=>	'portal_clock',
	];

	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\language\language $language */
	protected $lang;

	/** @var \phpbb\request\request */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \ext\board3\portal\includes\modules_helper */
	protected $modules_helper;

	public function __construct(\phpbb\auth\auth $auth, \phpbb\config\config $config, \phpbb\db\driver\driver_interface $db, \phpbb\language\language $lang,
								\phpbb\request\request $request, \phpbb\template\template $template, \phpbb\user $user, $modules_helper)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->db = $db;
		$this->lang = $lang;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->modules_helper = $modules_helper;
	}


	/**
	* {@inheritdoc}
	*/
	public function get_template_side($module_id)
	{
		$this->template->assign_vars([
			'ACP_MOT_PORTALCLOCK_BODY'				=> $this->config['mot_portalclock_body'],
			'ACP_MOT_PORTALCLOCK_DIAL'				=> $this->config['mot_portalclock_dial'],
			'ACP_MOT_PORTALCLOCK_HOURHAND'			=> $this->config['mot_portalclock_hourhand'],
			'ACP_MOT_PORTALCLOCK_MINHAND'			=> $this->config['mot_portalclock_minutehand'],
			'ACP_MOT_PORTALCLOCK_SECHAND'			=> $this->config['mot_portalclock_secondhand'],
			'ACP_MOT_PORTALCLOCK_BOSS'				=> $this->config['mot_portalclock_boss'],
			'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR'	=> $this->config['mot_portalclock_minutehand_behavior'],
			'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR'	=> $this->config['mot_portalclock_secondhand_behavior'],
		]);
		return '@mot_portalclock/mot_portalclock_side.html';
	}

	/**
	* {@inheritdoc}
	*/
	public function get_template_acp($module_id)
	{
		return [
			'title'	=> 'ACP_MOT_PORTALCLOCK_SETTINGS',
			'vars'	=> [
				'legend1'					=> 'ACP_MOT_PORTALCLOCK_SETTINGS_EXP',
				'acp_mot_portalclock_body'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_BODY',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_BODY_EXP',
					'method'	=> 'create_body_select_box',
					'submit'	=> 'store_selected_body',
				],
				'acp_mot_portalclock_dial'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_DIAL',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_DIAL_EXP',
					'method'	=> 'create_dial_select_box',
					'submit'	=> 'store_selected_dial',
				],
				'acp_mot_portalclock_hourhand'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_HOURHAND',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_HOURHAND_EXP',
					'method'	=> 'create_hourhand_select_box',
					'submit'	=> 'store_selected_hourhand',
				],
				'acp_mot_portalclock_minutehand'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_MINHAND',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_MINHAND_EXP',
					'method'	=> 'create_minutehand_select_box',
					'submit'	=> 'store_selected_minutehand',
				],
				'acp_mot_portalclock_secondhand'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_SECHAND',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_SECHAND_EXP',
					'method'	=> 'create_secondhand_select_box',
					'submit'	=> 'store_selected_secondhand',
				],
				'acp_mot_portalclock_boss'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_BOSS',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_BOSS_EXP',
					'method'	=> 'create_boss_select_box',
					'submit'	=> 'store_selected_boss',
				],
				'acp_mot_portalclock_minutehand_behavior'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_MINHAND_BEHAVIOR_EXP',
					'method'	=> 'create_minutehand_behavior_select_box',
					'submit'	=> 'store_selected_minutehand_behavior',
				],
				'acp_mot_portalclock_secondhand_behavior'	=> [
					'lang'		=> 'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR',
					'validate'	=> 'int',
					'type'		=> 'custom',
					'explain'	=> 'ACP_MOT_PORTALCLOCK_SECHAND_BEHAVIOR_EXP',
					'method'	=> 'create_secondhand_behavior_select_box',
					'submit'	=> 'store_selected_secondhand_behavior',
				],
			],
		];
	}

	/**
	* {@inheritdoc}
	*/
	public function install($module_id)
	{
		$this->config->set('mot_portalclock_body', 0);
		$this->config->set('mot_portalclock_dial', 2);
		$this->config->set('mot_portalclock_hourhand', 1);
		$this->config->set('mot_portalclock_minutehand', 1);
		$this->config->set('mot_portalclock_secondhand', 1);
		$this->config->set('mot_portalclock_boss', 0);
		$this->config->set('mot_portalclock_minutehand_behavior', 2);
		$this->config->set('mot_portalclock_secondhand_behavior', 2);
		return true;
	}

	/**
	* {@inheritdoc}
	*/
	public function uninstall($module_id, $db)
	{
		$this->config->delete('mot_portalclock_body');
		$this->config->delete('mot_portalclock_dial');
		$this->config->delete('mot_portalclock_hourhand');
		$this->config->delete('mot_portalclock_minutehand');
		$this->config->delete('mot_portalclock_secondhand');
		$this->config->delete('mot_portalclock_boss');
		$this->config->delete('mot_portalclock_minutehand_behavior');
		$this->config->delete('mot_portalclock_secondhand_behavior');
		return true;
	}

	public function create_body_select_box()
	{
		$clock_body = [
			['value' => 0, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_NONE')],
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_SMALL_WHITE')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_ROUND')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_ROUND_GREEN')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_SQUARE')],
			['value' => 5, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BODY_VIENNA')],
		];

		$body = $this->config['mot_portalclock_body'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_body', $clock_body, [$body]);
	}

	public function store_selected_body($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_body', $value);
	}


	public function create_dial_select_box()
	{
		$clock_dial = [
			['value' => 0, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_NONE')],
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_HOUR_STROKE')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_GERMAN_STROKE')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_AUSTRIA_STROKE')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_SWISS_STROKE')],
			['value' => 5, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_DIAL_VIENNA_STROKE')],
		];

		$dial = $this->config['mot_portalclock_dial'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_dial', $clock_dial, [$dial]);
	}

	public function store_selected_dial($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_dial', $value);
	}


	public function create_hourhand_select_box()
	{
		$hour_hand = [
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_HOURHAND_POINTED')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_HOURHAND_BAR')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_HOURHAND_SWISS')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_HOURHAND_VIENNA')],
		];

		$hourhand = $this->config['mot_portalclock_hourhand'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_hourhand', $hour_hand, [$hourhand]);
	}

	public function store_selected_hourhand($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_hourhand', $value);
	}


	public function create_minutehand_select_box()
	{
		$minute_hand = [
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_POINTED')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_BAR')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_SWISS')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_VIENNA')],
		];

		$minutehand = $this->config['mot_portalclock_minutehand'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_minutehand', $minute_hand, [$minutehand]);
	}

	public function store_selected_minutehand($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_minutehand', $value);
	}


	public function create_secondhand_select_box()
	{
		$second_hand = [
			['value' => 0, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_NONE')],
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_BAR')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_HOLE')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_NEWHOLE')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_SWISS')],
		];

		$secondhand = $this->config['mot_portalclock_secondhand'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_secondhand', $second_hand, [$secondhand]);
	}

	public function store_selected_secondhand($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_secondhand', $value);
	}


	public function create_boss_select_box()
	{
		$boss_vars = [
			['value' => 0, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BOSS_NONE')],
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BOSS_BLACK')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BOSS_RED')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_BOSS_VIENNA')],
		];

		$boss = $this->config['mot_portalclock_boss'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_boss', $boss_vars, [$boss]);
	}

	public function store_selected_boss($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_boss', $value);
	}


	public function create_minutehand_behavior_select_box()
	{
		$minutehand_behavior_vars = [
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_CREEP')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_BOUNCE')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_MINHAND_ELASTIC')],
		];

		$minutehand_behavior = $this->config['mot_portalclock_minutehand_behavior'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_minutehand_behavior', $minutehand_behavior_vars, [$minutehand_behavior]);
	}

	public function store_selected_minutehand_behavior($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_minutehand_behavior', $value);
	}


	public function create_secondhand_behavior_select_box()
	{
		$secondhand_behavior_vars = [
			['value' => 1, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_CREEP')],
			['value' => 2, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_BOUNCE')],
			['value' => 3, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_ELASTIC')],
			['value' => 4, 'title' => $this->lang->lang('ACP_MOT_PORTALCLOCK_SECHAND_OVERHASTY')],
		];

		$secondhand_behavior = $this->config['mot_portalclock_secondhand_behavior'];
		return $this->modules_helper->generate_select_box('acp_mot_portalclock_secondhand_behavior', $secondhand_behavior_vars, [$secondhand_behavior]);
	}

	public function store_selected_secondhand_behavior($key, $module_id)
	{
		$value = $this->request->variable($key, 0);
		$this->config->set('mot_portalclock_secondhand_behavior', $value);
	}
}
