<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = array(
	'NAME' => GetMessage('T_SPOF_NAME'),
	'DESCRIPTION' => GetMessage('T_SPOF_DESCRIPTION'),
	'ICON' => '/images/sale.personal.order.filter.gif',
	'CACHE_PATH' => 'Y',
	'SORT' => 1010,
	'PATH' => array(
		'ID' => 'aspro',
		'NAME' => GetMessage('T_SPOF_ASPRO'),
		'SORT' => 200,
	),
);
