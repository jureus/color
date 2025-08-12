<?php

namespace Axi;

use Bitrix\Main\Security\Random;

class Message
{
	private static function createCode($code)
	{
		while (!empty($_SESSION['AXI_MESSAGE'][$code])) {
			$code = Random::getString(8);
		}

		return $code;
	}

	public static function set($message, $code = "LAST"): void
	{
		$code = self::createCode($code);

		$_SESSION['AXI_MESSAGE'][$code] = base64_encode($message);
	}

	public static function get($code = "LAST"): bool|string
	{
		$message = base64_decode($_SESSION['AXI_MESSAGE'][$code]);
		unset($_SESSION['AXI_MESSAGE'][$code]);

		return $message;
	}

	/**
	 * В базовом случае вызвать в footer.php шаблона сайта
	 *
	 * @return void
	 */
	public static function showAll(): void
	{
		if (empty($_SESSION['AXI_MESSAGE'])) {
			return;
		}

		foreach (array_keys($_SESSION['AXI_MESSAGE']) as $key) {
			self::show(self::get($key));
		}
	}

	/**
	 * Подключить расширение, прежде чем использовать
	 * \Bitrix\Main\UI\Extension::load("ui.notification");
	 *
	 * @param string $message
	 *
	 * @return void
	 */
	public static function show(string $message): void
	{
		echo <<<MSG
<script>
	BX.UI.Notification.Center.notify({
		content: '{$message}'
	});
</script>
MSG;
	}

	public static function cleanEvents(): void
	{
		$connection = \Bitrix\Main\Application::getConnection();

		$strSql = "DELETE FROM b_event";
		$connection->query($strSql);

		$strSql = "DELETE FROM b_event_attachment "
		          . " WHERE IS_FILE_COPIED='N'"
		          . " AND NOT EXISTS(SELECT e.ID FROM b_event e WHERE e.ID=EVENT_ID)";
		$connection->query($strSql);

		$rows = \Bitrix\Main\Mail\Internal\EventAttachmentTable::getList([
			'select' => ['EVENT_ID', 'FILE_ID'],
			'filter' => [
				'=IS_FILE_COPIED' => 'Y',
				'=EVENT.ID'       => null,
			],
		])->fetchAll();
		foreach ($rows as $row) {
			\CFile::Delete($row['FILE_ID']);
			$strSql = "DELETE FROM b_event_attachment "
			          . " WHERE EVENT_ID=" . intval($row['EVENT_ID'])
			          . " AND FILE_ID=" . intval($row['FILE_ID']);
			$connection->query($strSql);
		}
	}
}
