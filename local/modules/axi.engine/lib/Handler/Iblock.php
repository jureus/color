<?php

namespace Axi\Handler;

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
}