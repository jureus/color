<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Localization\Loc,
	Aspro\Premier\Functions\ExtComponentParameter;

ExtComponentParameter::init(__DIR__, []);

/* check for custom option */
if (isset($_REQUEST['src_path'])) {
	$_SESSION['src_path_component'] = $_REQUEST['src_path'];
}

ExtComponentParameter::addSelectParameter('FON', [
  'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
  'VALUES' => [
    'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
    'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
  ],
  'DEFAULT' => 'N',
  'SORT' => 999
]);

ExtComponentParameter::addSelectParameter('BORDERED', [
  'PARENT' => ExtComponentParameter::PARENT_GROUP_ADDITIONAL,
  'VALUES' => [
    'Y' => Loc::getMessage('ASPRO__SELECT_PARAM__YES'),
    'N' => Loc::getMessage('ASPRO__SELECT_PARAM__NO'),
  ],
  'DEFAULT' => 'Y',
  'SORT' => 999
]);

$arTemplateParameters = array();

ExtComponentParameter::appendTo($arTemplateParameters);