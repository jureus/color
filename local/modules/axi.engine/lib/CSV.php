<?php

namespace Axi;

use Bitrix\Main\Application;

class CSV
{
	private string $name;
	private int $iColumns = 0;
	private array $arRows = [];

	public function __construct($name = '', $suffix = '')
	{
		if (empty($suffix)) {
			$suffix = date("d-m-Y-H-i-s");
		}
		if (empty($name)) {
			$name = 'file';
		}
		$sName = "{$name}--{$suffix}.csv";

		$this->name = $sName;
	}

	public function addRow(array $arRow): void
	{
		if ($this->iColumns === 0) {
			$this->iColumns = count($arRow);
		} elseif ($this->iColumns != count($arRow)) {
			$iRows = count($this->arRows) + 1;
			throw new \Exception("AXI CSV: количество колонок не совпадает. Строка - {$iRows}");
		}

		$this->arRows[] = $arRow;
	}

	public function getRows(): array
	{
		return $this->arRows;
	}

	public function getCSV(bool $to1251 = false): string
	{
		$sCSV = '';
		foreach ($this->arRows as $arRow) {
			$arRow = array_map(['\Axi\CSV', 'prepareString'], $arRow);
			$sCSV  .= implode(';', $arRow);
			$sCSV  .= "\n";
		}

		if ($to1251) {
			$sCSV = \Bitrix\Main\Text\Encoding::convertEncoding($sCSV, "utf-8", "windows-1251");
		}

		return $sCSV;
	}

	public function download(): void
	{
		while (ob_get_level()) {
			ob_end_clean();
		}

		header('Content-Type: application/csv');
		header("Content-Disposition: attachment; filename={$this->name}");
		header('Pragma: no-cache');

		echo $this->getCSV(true);

		Application::getInstance()->terminate();
	}

	public static function prepareString($s): string
	{
		if (empty($s)) {
			return '-';
		}
		if (!is_string($s)) {
			return $s;
		}

		$s = str_replace(';', '', $s);
		$s = preg_replace('/\s+/', ' ', $s);
		$s = html_entity_decode($s);
		$s = trim($s);

		return $s;
	}
}
