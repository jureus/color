<?php

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arExtensions = ['docs', 'fancybox'];

\TSolution\Functions::replaceListParams($arParams, ['PROPERTY_CODE' => 'PROPERTY_CODE']);
?>

<?\TSolution\Extensions::init($arExtensions);?>
<div class="staff-epilog flexbox gap gap--40 mt mt--40">
	<?$arBlockOrder = explode(",", $arParams['DETAIL_BLOCKS_ORDER']);?>
	<?$arEpilogBlocks = new TSolution\Template\Epilog\Blocks([
		'ORDERED' => $arBlockOrder,
	], __DIR__);?>

	<?foreach ($arEpilogBlocks->ordered as $path) {
		include_once $path;
	}?>
</div>