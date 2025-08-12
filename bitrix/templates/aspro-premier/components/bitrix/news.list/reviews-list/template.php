<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

$this->setFrameMode(true);

if (empty($arResult['ITEMS'])) return;

$arParams['VIEW_TYPE'] = $arParams['VIEW_TYPE'] ?: 'type_1';
$templateData['ITEMS'] = true;
$templateData['TEMPLATE_FOLDER'] = $this->__folder;

$bNarrow = $arParams['WIDE'] != 'Y';
$bItemsOffset = $arParams['ITEMS_OFFSET'] != 'N';
$bBordered = $arParams['BORDERED'] != 'N';
$bFon = $arParams['FON'] == 'Y';

$bShowTitle = $arParams['TITLE'] && $arParams['FRONT_PAGE'] && $arParams['SHOW_TITLE'];
$bShowTitleLink = $arParams['RIGHT_TITLE'] && $arParams['RIGHT_LINK'];

$bShowRating = in_array('RATING', $arParams['PROPERTY_CODE']);
$bHaveMore = count($arResult['ITEMS']) > $arParams['ELEMENTS_IN_ROW'];
$bTopNav = (!$arParams['TITLE_CENTER'] && $arParams['SHOW_TITLE']) && $arParams['NARROW'];
$arParams['SHOW_NEXT'] = $arParams['SHOW_NEXT'] && $bHaveMore;

/* more button class */
$moreButtonClassList = ['btn--no-btn-appearance dark_link font_15 fw-500 animate-load link-opacity-color link-opacity-color--hover'];
if ($arParams['MORE_BTN_CLASS']) {
	$moreButtonClassList[] = $arParams['MORE_BTN_CLASS'];
}
/* */

/* slider container class */
$sliderClassList = ['swiper slider-solution pb--24 mobile-offset appear-block swipeignore'];
if ($arParams['SHOW_NEXT'] === 'Y') {
	$sliderClassList[] = 'overflow-visible';
}
/* */

/* maxwidth class */
$maxwidthClasses = [];
if ($arParams['MAXWIDTH_WRAP'] !== 'N') {
	if ($bNarrow) {
		$maxwidthClasses[] = 'maxwidth-theme';
	} else if ($bItemsOffset) {
		$maxwidthClasses[] = 'maxwidth-theme maxwidth-theme--no-maxwidth';
	}
}
/* */

/* slide class */
$slideClassList = ["swiper-slide outer-rounded-x review review--items-{$arParams['ELEMENTS_IN_ROW']}"];
if ($bBordered) {
	$slideClassList[] = 'bordered';
}
if ($bFon) {
	$slideClassList[] = 'grey-bg';
} else {
	$slideClassList[] = 'white-bg';
}
/* */

$maxwidthClasses = TSolution\Utils::implodeClasses($maxwidthClasses);
$moreButtonClassList = TSolution\Utils::implodeClasses($moreButtonClassList);

$countSlides = count($arResult['ITEMS']);
$arOptions = [
	'init' => false,
	'keyboard' => true,
	'lazy' => false,
	'preloadImages' => false,
	'rewind' => true,
	'freeMode' => [
		'enabled' => true, 
		'momentum' => true,
		'sticky' => true,
	],
	'slidesPerView' => 'auto',
];
?>
<div class="reviews-list">
	<?=TSolution\Functions::showTitleBlock([
		'PATH' => 'reviews-list',
		'PARAMS' => $arParams,
	]);?>

	<?if ($maxwidthClasses):?>
		<div class="<?=$maxwidthClasses;?>">
	<?endif;?>
	
		<div class="relative swiper-nav-offset">
			<?include "types/{$arParams['VIEW_TYPE']}.php";?>

			<?/* navigation */?>
			<?if ($countSlides > 1):?>
				<?TSolution\Functions::showBlockHtml([
					'FILE' => 'ui/slider-navigation.php',
					'PARAMS' => [
						'CLASSES' => 'slider-nav--shadow',
					],
				]);?>
			<?endif;?>
			<?/** */?>
		</div>
	<?if ($maxwidthClasses):?>
		</div>
	<?endif;?>
</div>