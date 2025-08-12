<?
namespace Aspro\Premier\Components;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\Config\Option,
	Bitrix\Main\Web\Json,
	Bitrix\Main\SystemException,
	CPremier as Solution;

if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Loc::loadMessages(__FILE__);

class CatalogViewedPremier extends \CBitrixComponent {
	const KEY_ACTIVE_FROM = 0;
	const KEY_IMAGE_ID = 1;
	const KEY_IBLOCK_ID = 2;

	public function onPrepareComponentParams($arParams) {
        if (isset($arParams['CUSTOM_SITE_ID'])) {
			$this->setSiteId($arParams['CUSTOM_SITE_ID']);
		}

		if (isset($arParams['CUSTOM_LANGUAGE_ID'])) {
			$this->setLanguageId($arParams['CUSTOM_LANGUAGE_ID']);
		}

        $arParams['SHOW_MEASURE'] = Solution::GetBackParametrsValues(SITE_ID)['SHOW_MEASURE'];

        return $arParams;
    }

	public function executeComponent() {
		$this->setFrameMode(true);

		$cntMax = $this->getMaxCount();
		$cntDays = $this->getDaysCount();
		$timeStart = $this->getStartTime();
		$timeDie = $this->getDieTime();

		$this->arResult = [
            'ERROR' => '',
			'ITEMS' => [],
			'CONFIG' => [
				'COUNT_MAX' => $cntMax,
				'COUNT_DAYS' => $cntDays,
				'TIME_START' => $timeStart,
				'TIME_DIE' => $timeDie,
			],
			'LAST_ACTIVE_FROM' => 0,
        ];

		$arItems =& $this->arResult['ITEMS'];

		try {
			$this->includeModules();

			$arItems = $this->getItems();

			if ($arItems) {
				// slice
				$arItems = array_slice($arItems, 0, $cntMax);

				// time of last viewed
				$this->arResult['LAST_ACTIVE_FROM'] = $arItems[count($arItems) - 1]['ACTIVE_FROM'];
			}
		}
		catch (SystemException $e) {
			$this->arResult['ERROR'] = $e->getMessage();
		}

		$this->includeComponentTemplate();

		return $this->arResult;
	}

	protected function getMaxCount() :int {
		return Option::get('sale', 'viewed_count', 10);
	}

	protected function getDaysCount() :int {
		return Option::get('sale', 'viewed_time', 5);
	}

	protected function getStartTime() :int {
		static $time;

		if (!isset($time)) {
			$time = microtime(true);
		}

		return $time * 1000;
	}

	protected function getDieTime() :int {
		return $this->getStartTime() - $this->getDaysCount() * 86400000;
	}

	protected function getCookieName() :string {
		return strtoupper(Solution::solutionName).'_VIEWED_ITEMS_'.$this->getSiteId();
	}

	protected function getCookieValue() :array {
		$arValue = [];
		$cookieName = $this->getCookieName();

		try {
			if (
				isset($_COOKIE[$cookieName]) &&
				strlen($_COOKIE[$cookieName])
			) {
				$arValue = Json::decode($_COOKIE[$cookieName]);
			}
		}
		catch (SystemException $e) {
			$arValue = [];
		}

		return $arValue;
	}

	protected function getItems() :array {
		$arItems = $this->getCookieValue();

		if ($arItems) {
			$timeDie = $this->getDieTime();

			foreach ($arItems as $productId => $arItem) {
				// delete old items
				if ($arItem[self::KEY_ACTIVE_FROM] < $timeDie) {
					unset($arItems[$productId]);
					continue;
				}

				// get image
				$arImage = array();
				if ($imageId = ($arItem[self::KEY_IMAGE_ID] ?? false)) {
					$arImage = \CFile::ResizeImageGet($imageId, array('width' => 192, 'height' => 192), BX_RESIZE_IMAGE_PROPORTIONAL, true);
				}

				// make item array
				$arItems[$productId] = [
					'ID' => $productId, // need for bonus system
					'PRODUCT_ID' => $productId,
					'IBLOCK_ID' => $arItem[self::KEY_IBLOCK_ID],
					'ACTIVE_FROM' => $arItem[self::KEY_ACTIVE_FROM],
					'PICTURE' => array(
						'ID' => $imageId,
						'SRC' => $arImage ? $arImage['src'] : SITE_TEMPLATE_PATH.'/images/svg/noimage_product.svg',
						'ALT' => $arImage ? (strlen($arImage['DESCRIPTION']) ? $arImage['DESCRIPTION'] : (strlen($arImage['ALT']) ? $arImage['ALT'] : false)) : false,
						'TITLE' => $arImage ? (strlen($arImage['DESCRIPTION']) ? $arImage['DESCRIPTION'] : (strlen($arImage['TITLE']) ? $arImage['TITLE'] : false)) : false,
					),
				];
			}

			// sort by ACTIVE_FROM order DESC
			uasort ($arItems, function($a, $b) {
				return $b['ACTIVE_FROM'] <=> $a['ACTIVE_FROM'];
			});

			$arItems = array_values($arItems);
		}

		return $arItems;
	}

	protected function includeModules() {
        if (!Loader::includeModule(Solution::moduleID)) {
            throw new SystemException(Loc::getMessage('CV_C_ERROR_MODULE_NOT_INSTALLED'));
        }

		\CJSCore::Init('ls');
    }
}
