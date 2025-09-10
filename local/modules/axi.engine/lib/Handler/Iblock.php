<?php

namespace Axi\Handler;

use Axi\Fields;
use CIBlockElement;
use CIBlockProperty;
use Axi\Highloadblock;
use Axi\Models\Catalog;

class Iblock
{
	public static function OnBeforeIBlockElementAdd(&$arFields)
	{
		return self::ProductOnBeforeAddAndUpdate($arFields);
	}

	public static function OnBeforeIBlockElementUpdate(&$arFields)
	{
		return self::ProductOnBeforeAddAndUpdate($arFields);
	}

	private static function ProductOnBeforeAddAndUpdate(&$arFields)
	{
		$iblockId  = $arFields["IBLOCK_ID"];
		$elementId = $arFields["ID"];

		if ($iblockId == Catalog::CATALOG_OFFER_IBLOCK_ID && !empty($elementId)) {
			$obProps     = CIBlockElement::GetProperty(
				$iblockId,
				$elementId,
				[],
				["CODE" => "COLOR"]
			);
			$sOfferColor = false;
			if ($arProp = $obProps->Fetch()) {
				$sOfferColor = $arProp["VALUE"];
			}

			if (!empty($sOfferColor)) {
				$arProperty = CIBlockProperty::GetList(
					[],
					[
						"IBLOCK_ID" => $iblockId,
						"CODE"      => "COLOR_REF"
					]
				)->Fetch();

				if (!empty($arProperty) && $arProperty['USER_TYPE'] === 'directory') {
					$highloadblock = Highloadblock::getInstance();

					$arFilter    = ['=UF_NAME' => $sOfferColor];
					$arSelect    = ['UF_XML_ID'];
					$arHlElement = $highloadblock->getElement(
						Catalog::CATALOG_COLOR_REFERENCE_HLBLOCK_ID,
						$arFilter,
						$arSelect
					);

					if (!empty($arHlElement['UF_XML_ID'])) {
						$arFields['PROPERTY_VALUES']['COLOR_REF'] = $arHlElement['UF_XML_ID'];
					} else {
						return false;
					}
				}
			}
		}

		return true;
	}

	public static function OnBeforeIBlockSectionUpdate(array &$arFields): void
	{
		if ($arFields['IBLOCK_ID'] != Catalog::CATALOG_IBLOCK_ID) {
			return;
		}

		$arRenameMap = [
			'01. Срезанные цветы'    => 'Срезанные цветы',
			'02. Горшечные растения' => 'Горшечные растения',
			'05. Букеты по акции'    => 'Букеты',
			'12. Мягкие игрушки'     => 'Мягкие игрушки',
			'13. Открытки'           => 'Открытки',
		];

		if (!empty($arFields['NAME']) && !empty($arRenameMap[$arFields['NAME']])) {
			$arFields['CODE'] = Fields::translit($arRenameMap[$arFields['NAME']]);
			$arFields['NAME'] = $arRenameMap[$arFields['NAME']];
		}
	}
}