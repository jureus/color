<?php
/**
 * Aspro:Premier module thematics
 * @copyright 2024 Aspro
 */

IncludeModuleLangFile(__FILE__);
$moduleClass = 'CPremier';

// initialize module parametrs list and default values
$moduleClass::$arThematicsList = array(
	'UNIVERSAL' => array(
		'SALE' => true,
		'CODE' => 'UNIVERSAL',
		'TITLE' => GetMessage('THEMATIC_UNIVERSAL_TITLE'),
		'DESCRIPTION' => GetMessage('THEMATIC_UNIVERSAL_DESCRIPTION'),
		'PREVIEW_PICTURE' => '/bitrix/images/aspro.premier/themes/thematic_preview_universal.png',
		'URL' => 'https://premier-demo.ru/',
		'OPTIONS' => array(
		),
		'PRESETS' => array(
			'DEFAULT' => 894,
			'LIST' => array(
				0 => 894,
				1 => 271,
				2 => 550,
				3 => 256,
				4 => 802,
				5 => 944,
				6 => 654,
				7 => 892,
			),
		),
	),
);