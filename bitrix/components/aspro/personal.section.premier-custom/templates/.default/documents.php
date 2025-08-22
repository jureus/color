<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$APPLICATION->SetTitle('Документы');
$APPLICATION->AddChainItem('Документы');
?>
<div class="personal__wrapper">
	<?php $APPLICATION->IncludeComponent(
		'axi:lk-documents',
		'',
		[],
		null,
		['HIDE_ICONS' => 'Y']
	); ?>
</div>