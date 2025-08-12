<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentDescription = array(
	'NAME' => GetMessage('T_CV_NAME'),
	'DESCRIPTION' => GetMessage('T_CV_DESCRIPTION'),
	'ICON' => '/images/catalog.viewed.gif',
	'CACHE_PATH' => 'Y',
	'SORT'	=> 55,
	'PATH' => array (
		'ID'	=> 'aspro',
		'NAME'	=> GetMessage('T_CV_ASPRO'),
		'SORT' => 1,
	),
);
?>