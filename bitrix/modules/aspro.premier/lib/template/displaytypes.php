<?

namespace Aspro\Premier\Template;

use Bitrix\Main\Localization\Loc;

use CPremier as Solution;

class DisplayTypes
{
	const TILE = 'tile';
	const TABLE = 'table';
	const LIST = 'list';
	const PRICE = 'price';

	const ITEMS = [self::TILE, self::TABLE, self::LIST, self::PRICE];
	const ELEMENTS_IN_ROW = [self::TILE => 3, self::TABLE => 4];

	private static $instance = null;
	
	private $aliases = [
		self::TILE => self::TABLE
	];
	private $conditionalVisibleClass = [
		self::TILE => self::TABLE,
		self::TABLE => self::TILE
	];

	protected string $current = self::TABLE;

	private function __construct()
	{
	}
	private function __wakeup()
	{
	}
	private function __clone()
	{
	}

	public static function getInstance(): DisplayTypes
	{
		if (!self::$instance) {
			self::$instance = new self;
		}
		return self::$instance;
	}

	public function setCurrent($type): void
	{
		if ($this->isValid($type)) {
			$this->current = $type;
		}
	}

	public function isValid($type): bool
	{
		return (in_array($type, self::ITEMS));
	}

	public function getCurrent(): string
	{
		return $this->current;
	}

	public function getCurrent4ParamsName(): string
	{
		return strtoupper($this->normalizeCurrent());
	}

	/*
	 * Get real name for block view: tile and table are same view
	 */
	public function normalizeCurrent(): string
	{
		$current = $this->current;

		if ($this->aliases[$current]) {
			$current = $this->aliases[$current];
		}

		return $current;
	}

	public function getElementsInRow(bool $bShowLeftBlock): int
	{
		$count = self::ELEMENTS_IN_ROW[$this->current] ?? 0;

		if (!$bShowLeftBlock) $count++;

		return $count;
	}

	public function getConditionalVisibleClass(string $displayType): string
	{
		if ($this->conditionalVisibleClass[$this->current] === $displayType) {
			return 'hide-991';
		}

		return '';
	}

	public static function getLang(string $displayType): string
	{
		return Loc::getMessage('DISPLAY_'.strtoupper($displayType));
	}
}
