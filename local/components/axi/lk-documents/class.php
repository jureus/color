<?php

use Axi\Iblock\Element;
use Bitrix\Main\UserTable;

\TSolution\Extensions::init(['docs', 'fancybox', 'ui-card']);

class UserFilesComponent extends CBitrixComponent
{
	public function onPrepareComponentParams($arParams): array
	{
		$arParams['CACHE_TIME'] = $arParams['CACHE_TIME'] ?? '360000';

		return parent::onPrepareComponentParams($arParams);
	}

	public function setData(): void
	{
		global $USER, $USER_FIELD_MANAGER;
		$userId = $USER->GetID();

		$arUser = UserTable::getList([
			'filter' => [
				'ID' => $userId
			],
			'select' => [
				'ID',
				'UF_BILL',
				'UF_ACTS'
			]
		])->fetch();

		if (!empty($arUser)) {
			$arUfFields                 = $USER_FIELD_MANAGER->GetUserFields("USER", $userId, LANGUAGE_ID);
			$this->arResult['SECTIONS'] = [];
			$arUfList                   = ['UF_BILL', 'UF_ACTS'];

			foreach ($arUfList as $ufCode) {
				if (!empty($arUser[$ufCode])) {
					$arFiles = $this->getFiles($arUser[$ufCode]);

					$arItems = [];
					foreach ($arFiles as $arFile) {
						$arItems[] = [
							'ID'         => $arFile['ID'],
							'NAME'       => $arFile['ORIGINAL_NAME'],
							'PROPERTIES' => [
								'DOCUMENT' => [
									'VALUE' => $arFile['ID']
								]
							]
						];
					}

					$this->arResult['SECTIONS'][] = [
						'NAME'  => $arUfFields[$ufCode]['EDIT_FORM_LABEL'] ?: $ufCode,
						'ITEMS' => $arItems,
					];
				}
			}
		}
	}

	private function getFiles($fileField): array
	{
		$arFiles = [];

		if (empty($fileField)) {
			return $arFiles;
		}

		if (!is_array($fileField)) {
			$fileField = [$fileField];
		}

		foreach ($fileField as $fileId) {
			$arFile = CFile::GetFileArray($fileId);
			if (!empty($arFile)) {
				$arFiles[] = $arFile;
			}
		}

		return $arFiles;
	}

	public function executeComponent(): void
	{
		if ($this->StartResultCache()) {
			$this->setData();
			$this->setResultCacheKeys([]);
			$this->includeComponentTemplate();
		}
	}
}