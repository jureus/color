<?php

namespace Axi\B24;

use Axi\App;

class Task extends Rest
{
	/**
	 * @param array $arFields  ['TITLE', 'DESCRIPTION', 'RESPONSIBLE_ID', 'DEADLINE', 'CREATED_BY', 'UF_TASK_WEBDAV_FILES']
	 *
	 * @return array
	 * @throws \Exception
	 */
	public static function add(array $arFields): array
	{
		if (!App::isProd() || empty($arFields['RESPONSIBLE_ID'])) {
			$arFields['RESPONSIBLE_ID'] = self::getResponsible('task');
		}

		$arData = [
			'fields' => $arFields
		];

		return self::query('tasks.task.add', $arData);
	}
}