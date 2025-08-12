<?
use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arTemplateParameters = [
  'VIEW_TYPE' => [
    'TYPE' => 'LIST',
    'NAME' => Loc::getMessage('T_VIEW_TYPE'),
    'VALUES' => [
      'STATIC' => Loc::getMessage('T_VIEW_STATIC'),
      'ABSOLUTE' => Loc::getMessage('T_VIEW_ABSOLUTE'),
    ],
    'DEFAULT' => 'ABSOLUTE',
  ],
  'MORE_BUTTON_TEXT' => [
    'TYPE' => 'STRING',
    'NAME' => Loc::getMessage('T_MORE_BUTTON_TEXT'),
    'DEFAULT' => Loc::getMessage('MORE_BUTTON_TEXT_DEFAULT'),
  ],
];
?>
