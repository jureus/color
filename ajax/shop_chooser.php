<?php

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Page\Asset,
	Aspro\Premier\Components\RegionalityList;

define('STATISTIC_SKIP_ACTIVITY_CHECK', true);
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

include_once($_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/vendor/php/solution.php');

global $arTheme, $APPLICATION;

$APPLICATION->ShowAjaxHead();
?>
<span class="jqmClose top-close fill-grey-hover" onclick="window.b24form = false;"
      title="<?= Loc::getMessage('CLOSE_BLOCK'); ?>"><?= TSolution::showSpriteIconSvg(
		SITE_TEMPLATE_PATH . '/images/svg/header_icons.svg#close-14-14',
		'',
		['WIDTH' => 14, 'HEIGHT' => 14]
	); ?></span>
<div class="form popup popup--regions">
	<div class="wrap">
		<div class="form-header">
			<div class="text">
				<div class="title font_24 color_333 font_weight--500">Выберите магазин</div>
			</div>
		</div>

		<?php $APPLICATION->IncludeComponent("axi:shop.select", "", [], ["HIDE_ICONS" => "Y"]); ?>

	</div>
</div>
