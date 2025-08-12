<?
namespace Aspro\Premier\Itemaction;

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader,
	Bitrix\Main\Config\Option,
	Bitrix\Main\SystemException,
	CPremier as Solution,
	CPremierCache as SolutionCache;

Loc::loadMessages(__FILE__);

class Subscribe extends Base {
	use Trait\User,
		Trait\Site,
		Trait\Element;

	protected static $siteId = '';
	protected static $bModified = true;
	protected static $userId = false;

	public static function getOffersIDFromItems(&$arItems) {
		$arResult = [];
		if ($arItems) {
			$arElements = SolutionCache::CIBlockElement_GetList(
				[
					'CACHE' => [
						'GROUP' => ['ID'],
						'TIME' => 0,
					]
				],
				[
					'ID' => $arItems,
				],
				false, 
				false, 
				[
					'ID',
					'IBLOCK_ID',
					'PROPERTY_CML2_LINK',
				]
			);

			foreach ($arElements as $key => $arItem) {
				if ($arItem['PROPERTY_CML2_LINK_VALUE']) {
					$arResult[] = $key;
					unset($arItems[$key]);
					$arItems[] = $arItem['PROPERTY_CML2_LINK_VALUE'];
				}
			}
		}
		
		return $arResult;
	}

	public static function getItems(): array {
		static $result;

		if (static::$bModified) {
			$result = [];

			if(
				Loader::includeModule('catalog') &&
				class_exists('\Bitrix\Catalog\Product\SubscribeManager')
			) {
				if (!is_array($_SESSION['SUBSCRIBE_PRODUCT'])) {
					$_SESSION['SUBSCRIBE_PRODUCT'] = [];
				}
		
				if (!is_array($_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'])) {
					$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'] = [];
				}

				$userId = static::getUserId();

				if (
					$userId || 
					$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID']
				) {
					$resultObject = \Bitrix\Catalog\SubscribeTable::getList(
						array(
							'select' => array(
								'ID',
								'ITEM_ID',
							),
							'filter' => [
								'USER_ID' => $userId,
								'=SITE_ID' => static::getSiteId(),
								array(
									'LOGIC' => 'OR',
									array('=DATE_TO' => false),
									array('>DATE_TO' => date($GLOBALS['DB']->dateFormatToPHP(\CLang::getDateFormat('FULL')), time()))
								),
							],
						)
					);
					while ($arItem = $resultObject->fetch()) {
						$result[$arItem['ID']] = intval($arItem['ITEM_ID']);
					}

					if(
						!$userId &&
						$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID']
					){
						foreach ($result as $id => $key) {
							if (!$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'][$key]) {
								unset($result[$id]);
							}	
						}
					}
				}
			}

			static::$bModified = false;
		}

		return $result;
	}

	public static function addItem(int $id) {
		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_ITEM'));
		}

		if (!Loader::includeModule('catalog')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_MODULE_CATALOG'));
		}

		if (!class_exists('\Bitrix\Catalog\Product\SubscribeManager')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_MANAGER_CLASS'));
		}

		if (!is_array($_SESSION['SUBSCRIBE_PRODUCT'])) {
			$_SESSION['SUBSCRIBE_PRODUCT'] = [];
		}

		if (!is_array($_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'])) {
			$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'] = [];
		}
		
		$userId = static::getUserId();
		if (!$userId) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_NEED_AUTH'));
		}

		$subscribeManager = new \Bitrix\Catalog\Product\SubscribeManager;
		$contactTypes = $subscribeManager->contactTypes;
		$contactTypeId = key($contactTypes);

		$userContact = trim($contactTypeId == \Bitrix\Catalog\SubscribeTable::CONTACT_TYPE_EMAIL ? $GLOBALS['USER']->getEmail() : '');
		if(!$userContact) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_CONTACT_EMAIL'));
		}

		$subscribeId = $subscribeManager->addSubscribe([
			'USER_CONTACT' => $userContact,
			'ITEM_ID' => $id,
			'SITE_ID' => static::getSiteId(),
			'CONTACT_TYPE' => $contactTypeId,
			'USER_ID' => $userId,
		]);

		static::$bModified = true;
	}

	public static function removeItem(int $id) {
		if ($id <= 0) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_ITEM_ID'));
		}

		$arItem = static::getElement($id);
		if (!$arItem) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_ITEM'));
		}

		if (!Loader::includeModule('catalog')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_MODULE_CATALOG'));
		}

		if (!class_exists('\Bitrix\Catalog\Product\SubscribeManager')) {
			throw new SystemException(Loc::getMessage('ITEMACTION_SUBSCRIBE_ERROR_MANAGER_CLASS'));
		}

		if (!is_array($_SESSION['SUBSCRIBE_PRODUCT'])) {
			$_SESSION['SUBSCRIBE_PRODUCT'] = [];
		}

		if (!is_array($_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'])) {
			$_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'] = [];
		}

		$userId = static::getUserId();

		if ($userId) {
			$items = static::getItems();
			if ($subscribeId = array_search($id, $items)) {
				$subscribeManager = new \Bitrix\Catalog\Product\SubscribeManager;
				$subscribeManager->deleteManySubscriptions([$subscribeId], $id);
			}
		} else {
			$resultObject = \Bitrix\Catalog\SubscribeTable::getList(
				array(
					'select' => array(
						'ID',
						'ITEM_ID',
					),
					'filter' => [
						'=SITE_ID' => static::getSiteId(),
						'ITEM_ID' => $id,
						'USER_CONTACT' => $_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'][$id],
						array(
							'LOGIC' => 'OR',
							array('=DATE_TO' => false),
							array('>DATE_TO' => date($GLOBALS['DB']->dateFormatToPHP(\CLang::getDateFormat('FULL')), time()))
						),
					],
				)
			);
			if ($arItem = $resultObject->Fetch()) {
				\Bitrix\Catalog\SubscribeTable::delete($arItem['ID']);
				unset($_SESSION['SUBSCRIBE_PRODUCT']['LIST_PRODUCT_ID'][$id]);
			}
		}

		static::$bModified = true;
	}

	public static function getTitle(): string {
		return Loc::getMessage('ITEMACTION_SUBSCRIBE_TITLE');
	}
}
