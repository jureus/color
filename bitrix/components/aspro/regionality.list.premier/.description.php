<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
 
$arComponentDescription = array(
	'NAME' => GetMessage('T_ASPRO_REGIONALITY_LIST_NAME'),
	'DESCRIPTION' => GetMessage('T_ASPRO_REGIONALITY_LIST_DESCRIPTION'),
	'ICON' => '/images/news-list.gif',
	'CACHE_PATH' => 'Y',
	'SORT' => 65,
	'PATH' => array(
		'ID' => 'aspro',
		'NAME' => GetMessage('ASPRO'),
		'SORT' => 1,
	),
	'COMPLEX' => 'N'
);
