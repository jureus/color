<?
namespace Aspro\Phototags\Components;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\Web\Json,
	Bitrix\Main\SystemException,
	Bitrix\Main\UI\Extension,
	Aspro\Phototags\General,
	Aspro\Phototags\ORM\TagsTable;


if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
Loc::loadMessages(__FILE__);

class Item extends \CBitrixComponent {
	const moduleId = 'aspro.phototags';

	public $arIblock;
	public $arProperty;
	public $arElement;
	public $arValue;
	public $arPhotos;
	public $arTags;
	public $arProducts;
	public $arAvailableFields;
	public $arSelectedFields;

	protected $action;
    protected $isAction;

	public function onPrepareComponentParams($arParams) {
		if (isset($arParams['CUSTOM_SITE_ID'])) {
			$this->setSiteId($arParams['CUSTOM_SITE_ID']);
		}

		if (isset($arParams['CUSTOM_LANGUAGE_ID'])) {
			$this->setLanguageId($arParams['CUSTOM_LANGUAGE_ID']);
		}

		$arParams['COMPONENT_TEMPLATE'] = $this->getTemplateName();		
		$arParams['PARENT_COMPONENT'] = false;
		if ($this->__parent) {
			$arParams['PARENT_COMPONENT'] = $this->__parent->__name;
			$arParams['PARENT_COMPONENT_TEMPLATE'] = $this->__parent->__template->__name;
			$arParams['PARENT_COMPONENT_PAGE'] = $this->__parent->__template->__page;
		}

		$arParams['IBLOCK_ID'] = isset($arParams['IBLOCK_ID']) ? intval(trim($arParams['IBLOCK_ID'])) : 0;
		$arParams['PROPERTY_ID'] = isset($arParams['PROPERTY_ID']) ? intval(trim($arParams['PROPERTY_ID'])) : 0;
		$arParams['ELEMENT_ID'] = isset($arParams['ELEMENT_ID']) ? intval(trim($arParams['ELEMENT_ID'])) : 0;

		return $arParams;
	}

	public function executeComponent() {
		$this->setFrameMode(true);

		if ($this->request->isPost()) {
            $this->action = $this->request['action'];
        }

		$this->isAction = (bool) strlen($this->action);

		try {
			$this->includeModules();

			if (
                $this->action &&
                method_exists($this, $actionMethod = $this->getActionMethod())
            ) {
                $this->$actionMethod();
            }
			else {
				$this->checkParams();
	
				$signer = new \Bitrix\Main\Security\Sign\Signer;
				$signedParams = $signer->sign(base64_encode(serialize($this->arParams)), str_replace(':', '.', $this->getName()));
	
				$iblockId = $this->arParams['IBLOCK_ID'];
				$propertyId = $this->arParams['PROPERTY_ID'];
				$elementId = $this->arParams['ELEMENT_ID'];
	
				$this->mkIblock();
				$this->mkProperty();
				$this->mkFields();
				$this->mkElement();
				$this->mkValue();
				$this->mkPhotos();
				$this->mkTags();
	
				$this->arResult = [
					'RAND' => \Bitrix\Main\Security\Random::getString(6),
					'IBLOCK' => $this->arIblock,
					'PROPERTY' => $this->arProperty,
					'ELEMENT' => $this->arElement,
					'PHOTOS' => $this->arPhotos,
					'TAGS' => $this->arTags,
					'PRODUCTS' => $this->arProducts,
					'AVAILABLE_FIELDS' => $this->arAvailableFields,
					'SELECTED_FIELDS' => $this->arSelectedFields,
					'COORDS_PRECISION' => TagsTable::COORDS_PRECISION,
					'SIGNED_PARAMS' => $signedParams,
				];

				$this->includeComponentTemplate();
            }
		}
		catch (SystemException $e) {
			Extension::load('ui.alerts');
			?>
			<div class="ui-alert ui-alert-danger">
				<span class="ui-alert-message"><strong><?=Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR')?>.</strong> <?=$e->getMessage()?></span>
			</div>
			<?
		}

		return $this->arResult;
	}

	protected function getActionMethod() {
        return $this->action ? $this->action.'Action' : '';
    }

	public function getTagsContentAction() {
		$ids = $this->request->get('ids');
		$ids = Json::decode(urldecode($ids));
		$ids = is_array($ids) ? $ids : [];

		$arOffersIds = [];
		$arProductsIds = $this->getTagsProductsIds($ids);

		if (
			$arProductsIds &&
			Loader::includeModule('catalog')
		) {
			$arOffersProducts = \CCatalogSKU::getProductList($arProductsIds);
			if ($arOffersProducts) {
				foreach ($arOffersProducts as $offerId => $arOfferProduct) {
					$arOffersIds[] = $offerId;
					$arProductsIds[] = $arOfferProduct['ID'];
				}
			}
		}
		
		if ($arProductsIds) {
			$this->arResult = [
				'PRODUCTS_IDS' => $arProductsIds,
				'OFFERS_IDS' => $arOffersIds,
				'LANGUAGE_ID' => $this->getLanguageId(),
				'SITE_ID' => $this->getSiteId(),
			];
	
			$this->includeComponentTemplate('goods');
		}
    }

	protected function includeModules() {
		if (!Loader::includeModule(static::moduleId)) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_MODULE_NOT_INSTALLED'));
		}
	}

	protected function checkParams() {
		if (!$this->arParams['IBLOCK_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_PARAM_IBLOCK_ID'));
		}

		if (!$this->arParams['PROPERTY_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_PARAM_PROPERTY_ID'));
		}

		if (!$this->arParams['ELEMENT_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_PARAM_ELEMENT_ID'));
		}
	}

	protected function mkIblock() {
		$this->arIblock = \CIBlock::GetByID($this->arParams['IBLOCK_ID'])->Fetch();

		if (!$this->arIblock) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_IBLOCK'));
		}

		return $this->arIblock;
	}

	protected function mkProperty() {
		$this->arProperty = General::getProperty($this->arParams['PROPERTY_ID']);

		if (!$this->arProperty) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_PROPERTY'));
		}

		return $this->arProperty;
	}

	protected function mkFields() {
		$this->arAvailableFields = $this->arSelectedFields = [];

		if (
			$this->arIblock &&
			$this->arIblock['ID'] > 0
		) {
			$this->arAvailableFields = General::getIblockElementAvailableFields($this->arIblock['ID']);
		}

		if (
			$this->arProperty &&
			$this->arProperty['ID'] > 0
		) {
			$this->arSelectedFields = General::getIblockPropertySelectedFields($this->arProperty['ID']);
		}
	}

	protected function mkElement() {
		$dbRes = \CIBlockElement::GetList(
			[],
			[
				'ID' => $this->arParams['ELEMENT_ID'],
				'IBLOCK_ID' => $this->arParams['IBLOCK_ID'],
			],
			false,
			false,
			[
				'ID',
				'NAME',
				'IBLOCK_ID',
				'PROPERTY_'.$this->arProperty['ID'],
			]
		);
		$this->arElement = $dbRes->Fetch();

		if (!$this->arElement) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_ITEM_ERROR_BAD_ELEMENT'));
		}

		return $this->arElement;
	}

	protected function mkValue() {
		$this->arValue = [];

		if (
			$this->arElement &&
			array_key_exists('PROPERTY_'.$this->arProperty['ID'].'_VALUE', $this->arElement)
		) {
			try {
				$this->arValue = Json::decode($this->arElement['PROPERTY_'.$this->arProperty['ID'].'_VALUE']);
			}
			catch (SystemException $e) {
				$this->arValue = [];
			}

			unset($this->arElement['PROPERTY_'.$this->arProperty['ID'].'_VALUE']);
		}

		return $this->arValue;
	}

	protected function mkPhotos() {
		$this->arPhotos = [];

		if ($this->arElement) {
			$arPhotos = General::getIblockElementPhotos($this->arElement['IBLOCK_ID'], $this->arElement['ID']);
			foreach ($arPhotos as $field => $arFieldPhotos) {
				if (in_array($field, $this->arSelectedFields)) {
					$arFieldPhotos = (array) $arFieldPhotos;
					$cntFieldPhotos = count($arFieldPhotos);
					foreach ($arFieldPhotos as $i => $photoId) {
						$this->arPhotos[$photoId] = [
							'ID' => $photoId,
							'SRC' => \CFile::getPath($photoId),
							'FIELD' => $field,
							'INDEX' => $i,
							'MAX_INDEX' => $cntFieldPhotos,
							'TAGS' => [],
						];
					}
				}
			}
		}

		return $this->arPhotos;
	}

	protected function mkTags() {
		$this->arTags = $this->arProducts = [];

		if ($this->arElement) {
			$arProductsIds = [];

			$arXmlIds = [];
			if (
				$this->arValue &&
				is_array($this->arValue)
			) {
				foreach ($this->arValue as $field => $arFieldXmlIds) {
					if (in_array($field, $this->arSelectedFields)) {
						foreach ($arFieldXmlIds as $xmlId) {
							if ($xmlId) {
								$arXmlIds[] = $xmlId;
							}
						}
					}
				}

				$arXmlIds = array_unique($arXmlIds);
			}

			$iterator = TagsTable::getList([
				'filter' => array(
					'=ELEMENT_ID' => $this->arElement['ID'],
					'=XML_ID' => $arXmlIds,
				),
				'select' => [
					'ID',
					'XML_ID',
					'ELEMENT_ID',
					'FILE_ID',
					'X',
					'Y',
					'PRODUCT_ID',
					'TITLE',
				],
			]);
			while ($tag = $iterator->fetch()) {
				$this->arTags[$tag['ID']] = $tag;

				if ($this->arPhotos && $this->arPhotos[$tag['FILE_ID']]) {
					$this->arPhotos[$tag['FILE_ID']]['TAGS'][] = $tag['ID'];
				}

				if ($tag['PRODUCT_ID']) {
					$productId = intval($tag['PRODUCT_ID']);
					if ($productId > 0) {
						$arProductsIds[] = $tag['PRODUCT_ID'];
					}
				}
			}

			$arProductsIds = array_unique($arProductsIds);

			if ($arProductsIds) {
				$dbRes = \CIBlockElement::GetList(
					[],
					[
						'ID' => $arProductsIds,
					],
					false,
					false,
					[
						'ID',
						'NAME',
						'IBLOCK_ID',
					]
				);
				while ($arProduct = $dbRes->Fetch()) {
					$this->arProducts[$arProduct['ID']] = $arProduct;
				}
			}
		}

		return $this->arTags;
	}

	protected function getTagsProductsIds(array $ids) :array {
		$arProductsIds = [];
		foreach ($ids as $id) {
			$id = intval($id);
			if ($id > 0) {
				$tag = TagsTable::getByPrimary($id)->fetchObject();
				if ($tag) {
					$arProductsIds[] = $tag->getProductId();
				}
			}
		}

		return $arProductsIds;
	}
}