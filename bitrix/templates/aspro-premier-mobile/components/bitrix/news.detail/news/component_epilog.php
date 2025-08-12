<?
use \Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

Loc::loadMessages(__FILE__);
global $APPLICATION;

$arExtensions = ['ui-card', 'ui-card.ratio', 'fancybox', 'detail', 'stickers'];

if($arParams["USE_SHARE"] || $arParams["USE_RSS"]) {
	$arExtensions[] = 'item_action';
	$arExtensions[] = 'share';
}

if ($templateData['BANNER_CHAR_PHOTOS']) {
	$arExtensions[] = 'banner_char';
	$arExtensions[] = 'hint';
	
	if ($templateData['BANNER_CHAR_PHOTOS'] === 'slider'){
		$arExtensions[] = 'swiper';
	}
}

if ($templateData['MAP']) {
	$arExtensions[] = 'map';
}

if($templateData["USE_COUNTDOWN"]){
	$arExtensions[] = 'countdown';
}

// can order?
$bOrderViewBasket = $templateData["ORDER"];

// use tabs?
if($arParams['USE_DETAIL_TABS'] === 'Y'){
	$bUseDetailTabs = true;
}
else{
	$bUseDetailTabs = false;
}

// blocks order
if (
  !$bUseDetailTabs &&
  array_key_exists('DETAIL_BLOCKS_ALL_ORDER', $arParams) &&
  $arParams["DETAIL_BLOCKS_ALL_ORDER"]
) {
  $arBlockOrder = explode(",", $arParams["DETAIL_BLOCKS_ALL_ORDER"]);
} else {
  $arBlockOrder = explode(",", $arParams["DETAIL_BLOCKS_ORDER"]);
  $arTabOrder = explode(",", $arParams["DETAIL_BLOCKS_TAB_ORDER"]);
}

\TSolution\Banner\Transparency::setHeaderClasses($templateData);
\TSolution\Functions::replaceListParams($arParams, ['PROPERTY_CODE' => 'PROPERTY_CODE']);
\TSolution\Extensions::init($arExtensions);
?>
<div class="services-detail__bottom-info flexbox gap gap--48">
	<?$arEpilogBlocks = new TSolution\Template\Epilog\Blocks([
		'BEFORE_ORDERED' => ['phototags'],
		'TABS' => $arTabOrder ?? [],
		'ORDERED' => $arBlockOrder,
		'AFTER_ORDERED' => ['tags'],
	], __DIR__);?>

	<?foreach ($arEpilogBlocks->beforeOrdered as $path) {
		include_once $path;
	}?>

	<?foreach ($arEpilogBlocks->ordered as $path) {
		include_once $path;
	}?>
	
	<?foreach ($arEpilogBlocks->afterOrdered as $path) {
		include_once $path;
	}?>
</div>
<?if($templateData["USE_COUNTDOWN"]):?>
    <script>typeof initCountdown === 'function' && initCountdown()</script>
<?endif;?>