<?php

namespace Axi;

use Axi\Traits\Singleton;
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Application;
use Bitrix\Main\DB\Result;
use Bitrix\Main\Entity;
use CFile;
use CUserFieldEnum;
use CUserTypeEntity;

use function is_array;

use const CACHED_b_user_field;

class Highloadblock
{
	use Singleton;

	private static array $LAST_ERROR;

	/**
	 * Возвращает список элементов
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 * @param array $arFilter  - фильтры
	 * @param array $arOrder  - сортировка
	 * @param array $arSelect  - поля, по умолчанию все
	 * @param array $arMoreParams  Остальные параметры group|limit|offset|runtime|data_doubling
	 *
	 * @return array|bool
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getElementList(
		int $hlblockID,
		array $arFilter = [],
		array $arSelect = ['*'],
		array $arOrder = ["ID" => "ASC"],
		array $arMoreParams = []
	) {
		if (!$hlblockID) {
			return false;
		}
		$rsData = $this->getElementsResource($hlblockID, $arFilter, $arOrder, $arSelect, $arMoreParams);

		return $rsData->fetchAll();
	}

	/**
	 * Возвращает ресурс результата списка элеметнов
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 * @param array $arFilter  - фильтры
	 * @param array $arOrder  - сортировка
	 * @param array $arSelect  - поля, по умолчанию все
	 * @param array $arMoreParams  Остальные параметры group|limit|offset|runtime|data_doubling
	 *
	 * @return \Bitrix\Main\ORM\Query\Result
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getElementsResource(
		int $hlblockID,
		array $arFilter = [],
		array $arOrder = ["ID" => "ASC"],
		array $arSelect = ['*'],
		array $arMoreParams = []
	): Result {
		$entity   = $this->getEntityTable($hlblockID);
		$arParams = [];
		if ($arFilter) {
			$arParams['filter'] = $arFilter;
		}
		if ($arOrder) {
			$arParams['order'] = $arOrder;
		}
		if ($arSelect) {
			$arParams['select'] = $arSelect;
		}
		if ($arMoreParams) {
			foreach ($arMoreParams as $k => $arMoreParam) {
				if (!$arMoreParam) {
					continue;
				}
				$key            = mb_strtolower($k);
				$arParams[$key] = $arMoreParam;
			}
		}

		return $entity::getList($arParams);
	}

	/**
	 * Возвращает класс для работы с инфоблоком
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 *
	 * @return Entity\DataManager|bool
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getEntityTable(int $hlblockID)
	{
		if (!$hlblockID) {
			return false;
		}
		$hlblock = HL\HighloadBlockTable::getById($hlblockID)->fetch();
		if (!$hlblock) {
			return false;
		}
		$entity = HL\HighloadBlockTable::compileEntity($hlblock);

		return $entity->getDataClass();
	}

	/**
	 * Возвращает список HL таблиц
	 *
	 * @param array $arOrder  сортировка
	 * @param array $arFilter  фильтры
	 * @param array $arMoreParams  остальные параметры select|group|limit|offset|count_total|runtime|data_doubling
	 *
	 * @return array
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getList(array $arOrder = [], array $arFilter = [], array $arMoreParams = []): array
	{
		$arParams = [];
		if ($arOrder) {
			$arParams['order'] = $arOrder;
		}
		if ($arFilter) {
			$arParams['filter'] = $arFilter;
		}
		if ($arMoreParams) {
			foreach ($arMoreParams as $k => $arMoreParam) {
				$key            = mb_strtolower($k);
				$arParams[$key] = $arMoreParam;
			}
		}
		$rHlblock = HL\HighloadBlockTable::getList($arParams);

		return $rHlblock->fetchAll();
	}

	/**
	 * Возвращает общее кол-во строк
	 *
	 * @param int $hlblockID  Идентификатор таблицы HL
	 * @param array $arFilter  фильтры
	 * @param array $cache
	 *
	 * @return int
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 * @since 1.0.3
	 */
	public function getTotalCount(int $hlblockID, array $arFilter = [], array $cache = []): int
	{
		$entity = $this->getEntityTable($hlblockID);

		return $entity::getCount($arFilter, $cache);
	}

	/**
	 * Get one element by ID
	 *
	 * @param int $hlblockID
	 * @param int $id
	 * @param array $arMoreParams
	 *
	 * @return array
	 * @return \Bitrix\Main\DB\Result
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getElementById(int $hlblockID, int $id, array $arMoreParams = []): array
	{
		if (!$hlblockID) {
			return [];
		}

		return $this->getElement($hlblockID, ['ID' => $id], [], $arMoreParams);
	}

	/**
	 * Get one element
	 *
	 * @param int $hlblockID
	 * @param array $arFilter
	 * @param array $arSelect
	 * @param array $arMoreParams
	 *
	 * @return array
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 */
	public function getElement(
		int $hlblockID,
		array $arFilter = [],
		array $arSelect = ['*'],
		array $arMoreParams = []
	): array {
		if (!$hlblockID) {
			return [];
		}

		return $this->getElementsResource($hlblockID, $arFilter, [], $arSelect, $arMoreParams)->fetch() ?: [];
	}

	/**
	 * Создает элемент в хайлоад инфоблоке
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 * @param array $arFields  - поля
	 *
	 * @return int
	 * @throws \Exception
	 */
	public function addElement(int $hlblockID, array $arFields = [])
	{
		if (!$hlblockID || !$arFields) {
			return false;
		}
		$entity = $this->getEntityTable($hlblockID);
		$result = $entity::add($arFields);
		if ($result->isSuccess()) {
			return $result->getId();
		} else {
			self::$LAST_ERROR = $result->getErrors();
		}

		return 0;
	}

	/**
	 * Удаляет элемент из хайлоад инфоблока
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 * @param int|null $ID  - идентификатор элемента
	 *
	 * @return bool
	 * @throws \Exception
	 */
	public function deleteElement(int $hlblockID, ?int $ID = null): bool
	{
		if (!$hlblockID || !$ID) {
			return false;
		}
		$entity = $this->getEntityTable($hlblockID);
		$result = $entity::delete($ID);
		if ($result->isSuccess()) {
			return true;
		} else {
			self::$LAST_ERROR = $result->getErrors();
		}

		return false;
	}

	/**
	 * Обновляет элемент хайлоад инфоблока
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 * @param int|null $ID  - идентификатор элемента
	 * @param array $arFields  - обновляемые поля
	 *
	 * @return bool
	 * @throws \Exception
	 */
	public function updateElement(int $hlblockID, ?int $ID = null, array $arFields = []): bool
	{
		if (!$hlblockID || !$ID || !$arFields) {
			return false;
		}
		$entity = $this->getEntityTable($hlblockID);
		$result = $entity::update($ID, $arFields);
		if ($result->isSuccess()) {
			return true;
		} else {
			self::$LAST_ERROR = $result->getErrors();
		}

		return false;
	}

	/**
	 * Возвращает значения поля
	 *
	 * @param string $fieldName  Название поля UF_NAME
	 * @param int|null $fieldID  Идентификатор значения
	 *
	 * @return bool|mixed
	 */
	public function getFieldValue(string $fieldName = '', ?int $fieldID = null)
	{
		$arResult = $this->getFieldValuesList(
			[],
			[
				'USER_FIELD_NAME' => $fieldName,
				'ID'              => $fieldID,
			]
		);
		if ($arResult[0]) {
			return $arResult[0];
		}

		return false;
	}

	/**
	 * Возвращает список всех значений с учетом фильтра и сортировки
	 *
	 * @param array $arSort  сортировка
	 * @param array $arFilter  Условия выборки
	 *
	 * @return array
	 */
	public function getFieldValuesList(array $arSort = ['SORT' => 'ASC'], array $arFilter = []): array
	{
		$oFieldEnum = new CUserFieldEnum();
		$rsValues   = $oFieldEnum->GetList($arSort, $arFilter);
		$arResult   = [];
		while ($value = $rsValues->Fetch()) {
			$arResult[] = $value;
		}

		return $arResult;
	}

	/**
	 * Возвращает все значения поля $fieldName
	 *
	 * @param string $fieldName  Название поля UF_NAME
	 * @param array $arSort  сортировка
	 *
	 * @return array
	 */
	public function getFieldValues(string $fieldName = '', array $arSort = ['SORT' => 'ASC']): array
	{
		return $this->getFieldValuesList($arSort, ['USER_FIELD_NAME' => $fieldName]);
	}

	/**
	 * Возвращает значение поля списка по его XML_ID
	 *
	 * @param string $fieldName  Название поля UF_NAME
	 * @param string $codeName  XML_ID значения списка
	 *
	 * @return bool|array
	 */
	public function getFieldValueByCode(string $fieldName = '', string $codeName = '')
	{
		$arResult = $this->getFieldValuesList([], ['USER_FIELD_NAME' => $fieldName, "XML_ID" => $codeName]);
		if ($arResult[0]) {
			return $arResult[0];
		}

		return false;
	}

	/**
	 * Создает таблицу для HighloadBlock
	 *
	 * @param string $nameHLBlock  - название HL-блока, должно начинаться с заглавной буквы и состоять только из латинских букв и цифр
	 * @param string $tableName  - название таблицы для HL-блока, должно состоять только из строчных латинских букв, цифр и знака подчеркивания
	 *
	 * @return bool|int - id HL-блока
	 * @throws \Bitrix\Main\SystemException
	 */
	public function create(string $nameHLBlock, string $tableName)
	{
		$result = HL\HighloadBlockTable::add(
			[
				'TABLE_NAME' => $tableName,
				'NAME'       => $nameHLBlock,
			]
		);
		$id     = false;
		if (!$result->isSuccess()) {
			$msg = $result->getErrorMessages();
			if ($msg) {
				$msg = implode(PHP_EOL, $msg);
			}
			self::$LAST_ERROR = $msg;
		} else {
			$id = $result->getId();
		}

		return $id;
	}

	/**
	 * Добавляет поле в HighloadBlock
	 *
	 * @param int $hlblockID  - идентификатор HighloadBlock
	 * @param array $arFields  - поля, подробности https://dev.1c-bitrix.ru/learning/course/?COURSE_ID=43&LESSON_ID=3496
	 *
	 * @return int
	 * @throws $LAST_ERROR
	 */
	public function addField(int $hlblockID, array $arFields): int
	{
		global $APPLICATION;
		$oUserTypeEntity = new CUserTypeEntity();
		if (empty($arFields['ENTITY_ID'])) {
			$arFields['ENTITY_ID'] = 'HLBLOCK_' . $hlblockID;
		}
		$id = $oUserTypeEntity->Add($arFields);
		if (!$id) {
			self::$LAST_ERROR = [$APPLICATION->GetException()];
		}

		return $id;
	}

	/**
	 * Возвращает поля таблица
	 *
	 * @param int $hlblockID  - идентификатор таблицы HL
	 *
	 * @return \Bitrix\Main\ORM\Fields\Field[]|bool
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 * @since 1.0.2
	 */
	public function getFields(int $hlblockID)
	{
		if (!$hlblockID) {
			return false;
		}
		$hlblock = HL\HighloadBlockTable::getById($hlblockID)->fetch();
		if (!$hlblock) {
			return false;
		}
		$entity = HL\HighloadBlockTable::compileEntity($hlblock);

		return $entity->getFields();
	}

	/**
	 * Удаляет HighloadBlock по $hlblockID
	 *
	 * @param int $hlblockID  - идентификатор HighloadBlock
	 *
	 * @return \Bitrix\Main\DB\Result|Entity\DeleteResult
	 * @throws \Exception
	 */
	public function deleteHighloadBlock(int $hlblockID)
	{
		return HL\HighloadBlockTable::delete($hlblockID);
	}

	/**
	 * Удаляет поля из хайлоадблока
	 *
	 * @param int $hlblockID  Идентификатор таблицы HL
	 * @param array $kFields  Массив полей к удалению
	 *
	 * @return bool
	 * @throws \Bitrix\Main\ArgumentException
	 * @throws \Bitrix\Main\Db\SqlQueryException
	 * @throws \Bitrix\Main\ObjectPropertyException
	 * @throws \Bitrix\Main\SystemException
	 * @since 1.0.3
	 * @example \Axi\Highloadblock::getInstance()
	 *     ->removeFields(
	 *          10,
	 *          ['UF_FIELD_1', 'UF_FIELD_2']
	 *      );
	 */
	public function removeFields(int $hlblockID, array $kFields): bool
	{
		global $USER_FIELD_MANAGER;
		if (!$hlblockID) {
			return false;
		}

		// get old data
		$hlblock = HL\HighloadBlockTable::getById($hlblockID)->fetch();

		$fileFields = [];
		$fields     = $USER_FIELD_MANAGER->getUserFields(HL\HighloadBlockTable::compileEntityId($hlblockID));
		foreach ($fields as $name => $field) {
			if (!in_array($name, $kFields)) {
				continue;
			}
			if ($field['USER_TYPE']['BASE_TYPE'] === 'file') {
				$fileFields[] = $name;
			}
		}

		// delete files
		if (!empty($fileFields)) {
			$oldEntity = HL\HighloadBlockTable::compileEntity($hlblock);

			$query = new Entity\Query($oldEntity);

			// select file ids
			$query->setSelect($fileFields);

			// if they are not empty
			$filter = ['LOGIC' => 'OR'];

			foreach ($fileFields as $file_field) {
				$filter['!' . $file_field] = false;
			}

			$query->setFilter($filter);

			// go
			$iterator = $query->exec();

			while ($row = $iterator->fetch()) {
				foreach ($fileFields as $file_field) {
					if (!empty($row[$file_field])) {
						if (is_array($row[$file_field])) {
							foreach ($row[$file_field] as $value) {
								CFile::delete($value);
							}
						} else {
							CFile::delete($row[$file_field]);
						}
					}
				}
			}
			unset($row, $iterator);
		}

		$connection = Application::getConnection();

		foreach ($fields as $name => $field) {
			if (!in_array($name, $kFields)) {
				continue;
			}
			// delete from uf registry
			if ($field['USER_TYPE']['BASE_TYPE'] === 'enum') {
				$enumField = new CUserFieldEnum();
				$enumField->DeleteFieldEnum($field['ID']);
			}

			$connection->query("DELETE FROM b_user_field_lang WHERE USER_FIELD_ID = " . $field['ID']);
			$connection->query("DELETE FROM b_user_field WHERE ID = " . $field['ID']);

			// if multiple - drop utm table
			if ($field['MULTIPLE'] == 'Y') {
				$utmTableName = HL\HighloadBlockTable::getMultipleValueTableName($hlblock, $field);
				$connection->dropTable($utmTableName);
			}
		}

		// clear uf cache
		$managedCache = Application::getInstance()->getManagedCache();
		if (CACHED_b_user_field) {
			$managedCache->cleanDir("b_user_field");
		}

		return true;
	}

	/**
	 * Создаст хайлоад блок, если блок с таким наименованием был создан, вернет его ID
	 *
	 * @param string $nameHLBlock Наименование блока
	 * @param string $tableName Имя таблицы
	 * @param array $arFields Массив полей, подробности https://dev.1c-bitrix.ru/learning/course/?COURSE_ID=43&LESSON_ID=3496
	 *
	 * @return ID хайлоад блока или false, в случае неудачи
	 *
	 * @example \Axi\Highloadblock::getInstance()
	 *     ->getHLBlock(
	 *          'MyHLBLock',
	 *          'my_hl_block'
	 *          [
     *            [
	 *              'NAME' => 'DATE',
	 *              'TYPE' => 'datetime',
	 *            ],
	 *            [
	 *              'NAME' => 'URL',
	 *              'TYPE' => 'string',
	 *              'LABEL' => [
	 *                'ru' => 'URL',
	 *                'en' => 'URL'
	 *              ],
	 *            ],
	 *          ]
	 *      );
	 */
	public function getHLBlock(string $nameHLBlock, string $tableName, array $arFields)
	{

		$hlBlock = $this->getList([], ['NAME' => $nameHLBlock]);
		if (!$hlBlock) {
			$id = $this->create($nameHLBlock, $tableName);
			if (!$id) {
				return false;
			}

			foreach ($arFields as $arField) {
				if (empty($arField['NAME'])) {
					continue;
				}
				if (mb_str_starts_with($arField['NAME'], 'UF_')) {
					$arField['NAME'] = mb_substr($arField['NAME'], 3);
				}
				if (empty($arField['LABEL']['ru'])) {
					$arField['LABEL']['ru'] = $arField['NAME'];
				}
				if (empty($arField['LABEL']['en'])) {
					$arField['LABEL']['en'] = $arField['NAME'];
				}
				if (empty($arField['TYPE'])) {
					$arField['TYPE'] = 'string';
				}
				if (!is_array($arField['HELP'])) {
					$arField['HELP'] = [
						'ru' => '',
						'en' => ''
					];
				};
				if (!is_array($arField['ERROR'])) {
					$arField['ERROR'] = [
						'ru' => 'Нправильно заполнено поле ' . $arField['LABEL']['ru'],
						'en' => 'ERROR ' . $arField['LABEL']['en']
					];
				};
				$arAddField = [
					'FIELD_NAME'        => 'UF_' . $arField['NAME'],
					'USER_TYPE_ID'      => $arField['TYPE'],
					'MANDATORY'         => 'Y',
					"EDIT_FORM_LABEL"   => $arField['LABEL'],
					"LIST_COLUMN_LABEL" => $arField['LABEL'],
					"LIST_FILTER_LABEL" => $arField['LABEL'],
					"ERROR_MESSAGE"     => $arField['ERROR'],
					"HELP_MESSAGE"      => $arField['HELP']
				];
				$this->addField($id, $arAddField);
			}
		} else {
			$id = $hlBlock[0]['ID'];
		}
		return $id;
	}
}
