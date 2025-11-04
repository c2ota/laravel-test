<?php

namespace App\Consts;

class StepMailConsts
{
	public const FILE_NAME_MAIL_TEMPLATE_1 = 'step_mail_template_1.json';
	public const FILE_NAME_MAIL_TEMPLATE_2 = 'step_mail_template_2.json';
	public const FILE_NAME_MAIL_TEMPLATE_3 = 'step_mail_template_3.json';
	public const FILE_NAME_MAIL_TEMPLATE_4 = 'step_mail_template_4.json';
	public const FILE_NAME_MAIL_TEMPLATE_5 = 'step_mail_template_5.json';
	public const FILE_NAME_MAIL_TEMPLATE_6 = 'step_mail_template_6.json';

	public const DIR_MAIL_TEMPLATE = 'step_mail_template';
	public const DIR_REGISTED_QUE = 'step_mail_registed';
	public const DIR_MAIL_OPENED = 'step_mail_opened';
	public const DIR_MAIL_TRACK = 'step_mail_track';
	public const DIR_EZINE_LOG = 'ezine_log';

	public const DIR_SEND_MAIL = 'send_mail';
	public const DIR_OPEN_MAIL = 'open_mail';

	public const DIR_EZINE_SEND = 'send';
	public const DIR_EZINE_OPEN = 'open';
	public const DIR_EZINE_CLICK = 'click';

	public const ERROR_MESSAGE_INVALID_URL = '無効なURLです。';
	public const ERROR_MESSAGE_INVALID_ID = '無効なIDです。';

	public const MAIL_TEMPLATE_NUMBER_MIN = 0;
	public const MAIL_TEMPLATE_NUMBER_MAX = 5;

	public const TRACK_OUTPUT_TYPE_SEND_MAIL = 1;
	public const TRACK_OUTPUT_TYPE_OPEN_MAIL = 2;


	public const URL_TERMS_OF_USE = 'https://jukusui.com/terms';
	public const URL_PRIVACY_POLICY = 'https://jukusui.com/privacy';
	public const URL_PROVIDER = 'https://www.c2inc.co.jp/';

	public const JOB_EXEC_RESERVE_EZINE = 1;
	public const JOB_EXEC_SEND_EZINE = 2;

	public const EZINE_TEST_SEND_CREATE = 1;
	public const EZINE_TEST_SEND_EDIT = 2;

	public const EZINE_SENDED_STATUS_RESERVED = 1;
	public const EZINE_SENDED_STATUS_SEND_NOW = 2;
	public const EZINE_SENDED_STATUS_SENDED = 3;

}
