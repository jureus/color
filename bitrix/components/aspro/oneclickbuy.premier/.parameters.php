<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if(
	CModule::IncludeModule("iblock") && 
	CModule::IncludeModule("sale") && 
	CModule::IncludeModule("catalog") && 
	CModule::IncludeModule("currency")
) {
	$siteId = $_REQUEST["src_site"] ?? $_REQUEST["site"] ?? "";

	$arOrderFields = array(
		"FIO" => GetMessage('FIELD_OPTION_USER_NAME'),
		"PHONE" => GetMessage('FIELD_OPTION_PHONE'),
		"EMAIL" => GetMessage('FIELD_OPTION_EMAIL'),
	);

	$arPersonTypes = array();
	$res = CSalePersonType::GetList(
		array('SORT' => 'ASC'), 
		array('LID'=> $siteId)
	);
	while ($arRes = $res->Fetch()) {
		$arPersonTypes[$arRes['ID']] = '['.$arRes['ID'].'] '.$arRes['NAME'];
	}

	$arDeliveries = array('0' => GetMessage('NOT_SET'));
	$res = CSaleDelivery::GetList(
		array('SORT' => 'ASC'),
		array('ACTIVE' => 'Y', 'LID' => $siteId),
		false,
		false,
		array('ID', 'NAME')
	);
	while ($arRes = $res->Fetch()) {
		$arDeliveries[$arRes["ID"]] = '['. $arRes["ID"].'] '.$arRes["NAME"];
	}

	$arPayments = array('0' => GetMessage('NOT_SET'));
	$res = CSalePaySystem::GetList(
		array('SORT' => 'ASC'),
		array('ACTIVE' => 'Y', 'LID' => $siteId),
		false,
		false,
		array('ID', 'NAME')
	);
	while ($arRes = $res->Fetch()) {
		$arPayments[$arRes["ID"]] = '['.$arRes["ID"].'] '.$arRes["NAME"];
	}

	$arCurrencies = array();
	$res = CCurrency::GetList(
		($b = 'sort'),
		($o = 'asc')
	);
	while ($arRes = $res->Fetch()) {
		$arCurrencies[$arRes['CURRENCY']] = '['.$arRes['CURRENCY'].'] '.$arRes['FULL_NAME'];
	}
	$default_currency = COption::GetOptionString('sale', 'default_currency', 'RUB');

	$arPrices = array();
	$res = CCatalogGroup::GetList(
		array('SORT'=>'ASC')
	);
	while ($arRes = $res->Fetch()) {
		$arPrices[$arRes['ID']] = '['.$arRes['ID'].'] '.$arRes['NAME'].($arRes['BASE'] == 'Y' ? ' '.GetMessage('BASE_PRICE') : '');
	}

	$arComponentParameters = array(
		"GROUPS" => array(),
		"PARAMETERS" => array(
			"IBLOCK_ID" => Array(
				"PARENT" => "BASE",
				"NAME" => GetMessage("PARAMETER_IBLOCK_ID"),
				"TYPE" => "STRING",
				"DEFAULT" => '={$_REQUEST["IBLOCK_ID"]}',
				"REFRESH" => "Y",
			),
			"ELEMENT_ID" => array(
				"PARENT" => "BASE",
				"NAME" => GetMessage("PARAMETER_ELEMENT_ID"),
				"TYPE" => "STRING",
				"DEFAULT" => '={$_REQUEST["ELEMENT_ID"]}',
			),
			"ELEMENT_QUANTITY" => array(
				"PARENT" => "BASE",
				"NAME" => GetMessage("PARAMETER_ELEMENT_QUANTITY"),
				"TYPE" => "STRING",
				"DEFAULT" => '={$_REQUEST["ELEMENT_QUANTITY"]}',
			),
			"SEF_FOLDER" => array(
				"PARENT" => "BASE",
				"NAME" => GetMessage("PARAMETER_SEF_FOLDER"),
				"TYPE" => "STRING",
				"DEFAULT" => '/catalog/',
			),
			"OPTIONS_FROM_MODULE" => array(
				"PARENT" => "BASE",
				"NAME" => GetMessage("PARAMETER_OPTIONS_FROM_MODULE"),
				"TYPE" => "CHECKBOX",
				"DEFAULT" => "Y",
				"REFRESH" => "Y",
			),
		),
	);

	if ($arCurrentValues['OPTIONS_FROM_MODULE'] == 'N') {
		$arComponentParameters["PARAMETERS"] = array_merge(
			$arComponentParameters["PARAMETERS"],
			[
				"SHOW_LICENCE" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_SHOW_LICENCE"),
					"TYPE" => "CHECKBOX",
					"DEFAULT" => "Y",
				),
				"SHOW_OFFER" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_SHOW_OFFER"),
					"TYPE" => "CHECKBOX",
					"DEFAULT" => "N",
				),
				"SHOW_DELIVERY_NOTE" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_SHOW_DELIVERY_NOTE"),
					"TYPE" => "CHECKBOX",
					"DEFAULT" => "N",
				),
				"PROPERTIES" => Array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_PROPERTIES"),
					"TYPE" => "LIST",
					"VALUES" => $arOrderFields,
					"DEFAULT" => array('FIO', 'PHONE', 'EMAIL', 'COMMENT'),
					"MULTIPLE" => "Y",
				),
				"REQUIRED" => Array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_REQUIRED"),
					"TYPE" => "LIST",
					"VALUES" => $arOrderFields,
					"MULTIPLE" => "Y",
					"DEFAULT" => array('FIO', 'PHONE'),
				),
				"DEFAULT_PERSON_TYPE" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_DEFAULT_PERSON_TYPE"),
					"TYPE" => "LIST",
					"VALUES" => $arPersonTypes,
					"MULTIPLE" => "N",
					"DEFAULT" => $arPersonTypes ? reset(array_keys($arPersonTypes)) : "",
				),
				"DEFAULT_DELIVERY" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_DEFAULT_DELIVERY"),
					"TYPE" => "LIST",
					"MULTIPLE" => "N",
					"VALUES" => $arDeliveries,
				),
				"DEFAULT_PAYMENT" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_DEFAULT_PAYMENT"),
					"TYPE" => "LIST",
					"MULTIPLE" => "N",
					"VALUES" => $arPayments,
				),
				"DEFAULT_CURRENCY" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_DEFAULT_CURRENCY"),
					"TYPE" => "LIST",
					"VALUES" => $arCurrencies,
					"MULTIPLE" => "N",
					"DEFAULT" => $default_currency,
				),
				"PRICE_ID" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_PRICE_ID"),
					"TYPE" => "LIST",
					"VALUES" => $arPrices,
					"MULTIPLE" => "N",
					"DEFAULT" => $arPrices ? reset(array_keys($arPrices)) : "",
				),
				"USE_SKU" => array(
					"PARENT" => "BASE",
					"NAME" => GetMessage("PARAMETER_USE_SKU"),
					"TYPE" => "CHECKBOX",
					"DEFAULT" => "N",
					"REFRESH" => "Y",
					"SORT" => 10,
				),
			]
		);
	}

	if ($arCurrentValues['USE_SKU'] == 'Y') {
		$arSKUProps = array();

		$arOffersIBlock = CIBlockPriceTools::GetOffersIBlock($arCurrentValues["IBLOCK_ID"]);
		if (is_array($arOffersIBlock)) {
			$res = CIBlockProperty::GetList(
				array('SORT'=>'ASC', 'NAME'=>'ASC'),
				array('ACTIVE'=>'Y', 'IBLOCK_ID' => $arOffersIBlock['OFFERS_IBLOCK_ID'])
			);
			while ($arRes = $res->Fetch()) {
				if ($arRes['CODE'] != 'CML2_LINK' || $arRes["PROPERTY_TYPE"] != "F") {
					$arSKUProps[$arRes['CODE']] = '[' . $arRes['CODE'] . ']' . $arRes['NAME'];
				}
			}
		}

		$arComponentParameters["PARAMETERS"]["SKU_PROPERTIES_CODES"] = array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("PARAMETER_SKU_PROPERTIES_CODES"),
			"TYPE" => "LIST",
			"VALUES" => $arSKUProps,
			"MULTIPLE" => "Y",
			"SORT" => 20,
		);

		$arComponentParameters["PARAMETERS"]["SKU_COUNT"] = array(
			"PARENT" => "BASE",
			"NAME" => GetMessage("PARAMETER_SKU_COUNT"),
			"DEFAULT" => "10",
			"SORT" => 30,
		);
	}
}
