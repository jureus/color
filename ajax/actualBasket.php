<?
use Bitrix\Main\Loader,
	TSolution\Itemaction\Basket,
	TSolution\Itemaction\Compare,
	TSolution\Itemaction\Favorite,
	TSolution\Itemaction\Subscribe,
	TSolution\Itemaction\Service;

include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	die();
}

if(
	!Loader::includeModule('sale') ||
	!Loader::includeModule('catalog') ||
	!Loader::includeModule('iblock') ||
	!Loader::includeModule(VENDOR_MODULE_ID)
) {
	die();
}

$arBasketItems = Basket::getItems();
?>
<script type="text/javascript">
var arAsproCounters = <?=CUtil::PhpToJSObject([
	'BASKET' => [
		'ITEMS' => $arBasketItems['BASKET'],
		'COUNT' => Service::getCount() + Basket::getCount(),
		'TITLE' => Basket::getTitle(),
	],
	'DELAY' => [
		'ITEMS' => $arBasketItems['DELAY'],
		'COUNT' => count($arBasketItems['DELAY']),
	],
	'NOT_AVAILABLE' => [
		'ITEMS' => $arBasketItems['NOT_AVAILABLE'],
		'COUNT' => count($arBasketItems['NOT_AVAILABLE']),
	],
	'COMPARE' => [
		'ITEMS' => Compare::getItems(),
		'COUNT' => Compare::getCount(),
		'TITLE' => Compare::getTitle(),
	],
	'FAVORITE' => [
		'ITEMS' => Favorite::getItems(),
		'COUNT' => Favorite::getCount(),
		'TITLE' => Favorite::getTitle(),
	],
	'SUBSCRIBE' => [
		'ITEMS' => Subscribe::getItems(),
		'COUNT' => Subscribe::getCount(),
		'TITLE' => Subscribe::getTitle(),
	],
	'SERVICE' => [
		'ITEMS' => Service::getItems(),
		'COUNT' => Service::getCount(),
		'TITLE' => Service::getTitle(),
	],
], false, true);?>;

if (typeof window.JItemAction === 'function') {
	JItemActionBasket.markBadges();
	JItemActionBasket.markItems();

	JItemActionCompare.markBadges();
	JItemActionCompare.markItems();

	JItemActionFavorite.markBadges();
	JItemActionFavorite.markItems();

	JItemActionSubscribe.markItems();
	
	JItemActionService.markItems();
}

if(typeof obSolutionPredictions === 'object'){
	obSolutionPredictions.updateAll();
}
</script>