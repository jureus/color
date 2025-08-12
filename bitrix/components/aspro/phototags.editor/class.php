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

class Editor extends \CBitrixComponent {
	const moduleId = 'aspro.phototags';

	public $arIblock;
	public $arProperty;
	public $arElement;
	public $arValue;
	public $arPhotos;
	public $arTags;
	public $arProducts;
	public $arPresets;
	public $arAvailableFields;
	public $arSelectedFields;

	public function onPrepareComponentParams($arParams) {
		if (isset($arParams['CUSTOM_SITE_ID'])) {
			$this->setSiteId($arParams['CUSTOM_SITE_ID']);
		}

		if (isset($arParams['CUSTOM_LANGUAGE_ID'])) {
			$this->setLanguageId($arParams['CUSTOM_LANGUAGE_ID']);
		}

		$arParams['IBLOCK_ID'] = isset($arParams['IBLOCK_ID']) ? intval(trim($arParams['IBLOCK_ID'])) : 0;
		$arParams['PROPERTY_ID'] = isset($arParams['PROPERTY_ID']) ? intval(trim($arParams['PROPERTY_ID'])) : 0;
		$arParams['ELEMENT_ID'] = isset($arParams['ELEMENT_ID']) ? intval(trim($arParams['ELEMENT_ID'])) : 0;

		return $arParams;
	}

	public function executeComponent() {
		$this->setFrameMode(true);

		try {
			$this->includeModules();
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
			$this->mkPresets();

			$this->arResult = [
				'RAND' => \Bitrix\Main\Security\Random::getString(6),
				'IBLOCK' => $this->arIblock,
				'PROPERTY' => $this->arProperty,
				'ELEMENT' => $this->arElement,
				'PHOTOS' => $this->arPhotos,
				'TAGS' => $this->arTags,
				'PRODUCTS' => $this->arProducts,
				'PRESETS' => $this->arPresets,
				'AVAILABLE_FIELDS' => $this->arAvailableFields,
				'SELECTED_FIELDS' => $this->arSelectedFields,
				'COORDS_PRECISION' => TagsTable::COORDS_PRECISION,
				'SIGNED_PARAMS' => $signedParams,
			];

			$this->includeComponentTemplate();
		}
		catch (SystemException $e) {
			Extension::load('ui.alerts');
			?>
			<div class="ui-alert ui-alert-danger">
				<span class="ui-alert-message"><strong><?=Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR')?>.</strong> <?=$e->getMessage()?></span>
			</div>
			<?
		}

		return $this->arResult;
	}

	protected function includeModules() {
		if (!Loader::includeModule(static::moduleId)) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_MODULE_NOT_INSTALLED'));
		}
	}

	protected function checkParams() {
		if (!$this->arParams['IBLOCK_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_PARAM_IBLOCK_ID'));
		}

		if (!$this->arParams['PROPERTY_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_PARAM_PROPERTY_ID'));
		}

		if (!$this->arParams['ELEMENT_ID']) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_PARAM_ELEMENT_ID'));
		}
	}

	protected function mkIblock() {
		$this->arIblock = \CIBlock::GetByID($this->arParams['IBLOCK_ID'])->Fetch();

		if (!$this->arIblock) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_IBLOCK'));
		}

		return $this->arIblock;
	}

	protected function mkProperty() {
		$this->arProperty = General::getProperty($this->arParams['PROPERTY_ID']);

		if (!$this->arProperty) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_PROPERTY'));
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
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_ELEMENT'));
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

	protected function mkPresets() {
		$searchPresetCode = empty($this->arIblock['CODE']) ? '' : $this->arIblock['CODE'];

		$this->arPresets = [];

		// event for manipulation arMainPageOrder
		foreach (GetModuleEvents(static::moduleId, 'OnMkPresets', true) as $arEvent) {
			ExecuteModuleEventEx($arEvent, [&$this->arPresets]);
		}

		$this->arPresets = (array) $this->arPresets;

		if ($searchPresetCode) {
			$arTmp = $this->arPresets;
	
			foreach ($this->arPresets as $i => &$arItem) {
				if (is_array($arItem) && $arItem) {
					if (isset($arItem['VALUES']) && is_array($arItem['VALUES'])) {
						foreach ($arItem['VALUES'] as $y => &$arSubItem) {
							if (strpos($i.'_'.$y, $this->arIblock['CODE']) === false) {
								unset($arItem['VALUES'][$y]);
							}
						}
						unset($arSubItem);
	
						if (!$arItem['VALUES']) {
							unset($this->arPresets[$i]);
						}
	
						continue;
					}
				}
	
				unset($this->arPresets[$i]);
			}
			unset($arItem);
	
			if (!$this->arPresets) {
				$this->arPresets = $arTmp;
			}
		}

		$this->arPresets = array_merge(
			[
				'default' => [
					'TITLE' => Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_PRESET_DEFAULT'),
					'OPTIONS' => [
						'swiper-max-width' => '1464',
						'swiper-max-height' => '744',
						'swiper-slide-image-ratio' => 'auto',
						'swiper-slide-image-fit' => 'contain',
						'swiper-slides-per-view' => '1',
						'swiper-space-between' => '12',
					],
				]
			],
			$this->arPresets
		);

		return $this->arPresets;
	}
}