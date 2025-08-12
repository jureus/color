<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$this->setFrameMode(true);

if ($arResult['ITEMS']) {
	foreach($arResult['ITEMS'] as $i => $arItem) {
		if (!is_array($arItem['FIELDS']['PREVIEW_PICTURE'])) {
			unset($arResult['ITEMS'][$i]);
		}
	}
} else {
	return;
}

$bNarrow = $arParams['WIDE'] != 'Y';
$bItemsOffset = $arParams['ITEMS_OFFSET'] != 'N';
$bBordered = $arParams['BORDERED'] != 'N';
$bFon = $arParams['FON'] == 'Y';

$bShowTitle = $arParams['TITLE'] && $arParams['FRONT_PAGE'] && $arParams['SHOW_TITLE'];
$bShowTitleLink = $arParams['RIGHT_TITLE'] && $arParams['RIGHT_LINK'];

$bShowImage = in_array('PREVIEW_PICTURE', $arParams['FIELD_CODE']);
$bShowBigImage = in_array('BG_IMAGE', $arParams['PROPERTY_CODE']);

$bHasNav = (strpos($arResult["NAV_STRING"], 'more_text_ajax') !== false);
$bMobileScrolled = $arParams['MOBILE_SCROLLED'] === true || $arParams['MOBILE_SCROLLED'] === 'Y';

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

/* grid class */
$gridClass = ['grid-list'];
if ($arParams['ELEMENTS_IN_ROW']) {
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['768', '992', '1200'], $arParams['ELEMENTS_IN_ROW']);
} else {
	$gridClass[] = 'grid-list--items-5-from-1200 grid-list--items-3-from-768';
}
if (
	!isset($arParams['MOBILE_SCROLLED'])
	|| isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED']
) {
	$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
} else {
	$gridClass[] = 'grid-list--normal';
}
/* */

/* item class */
$itemClassList = [
	"brands-list-big-img__item brands-list-big-img__item--items-{$arParams['ELEMENTS_IN_ROW']}", 
	"ui-card ui-card--image-scale height-100 flexbox flexbox--justify-end outer-rounded-x",
	"shadow-hovered shadow-no-border-hovered shadow-no-border-hovered--with-picture",
];
if ($bBordered) {
	$itemClassList[] = 'bordered';
}
if ($bFon) {
	$itemClassList[] = 'grey-bg-fixed';
} else {
	$itemClassList[] = 'white-bg-fixed';
}
/* */

/* image class */
$imageClassList = ['brands-list-big-img__image ui-card__image'];
if (!$bBordered && !$bFon) {
	$imageClassList[] = 'image-rounded-x';
}
/* */

$gridClass = TSolution\Utils::implodeClasses($gridClass);
$itemClassList = TSolution\Utils::implodeClasses($itemClassList);
$imageClassList = TSolution\Utils::implodeClasses($imageClassList);
$maxwidthClasses = TSolution\Utils::implodeClasses($maxwidthClasses);
?>
<?if (!$arParams['IS_AJAX']):?>
<div class="brands-list-big-img">
	<?=TSolution\Functions::showTitleBlock([
		'PATH' => 'brands-list-big-img',
		'PARAMS' => $arParams,
	]);?>

	<?if ($maxwidthClasses):?>
		<div class="<?=$maxwidthClasses;?>">
	<?endif;?>

		<div class="<?=$gridClass;?>">
<?endif;?>
	
			<?foreach ($arResult['ITEMS'] as $arItem):?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

				$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' 
					&& (
						!strlen($arItem['DETAIL_TEXT']) 
							? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) 
							: true
					);

				// brand image
				$bImage = (isset($arItem['FIELDS']['PREVIEW_PICTURE']) && $arItem['PREVIEW_PICTURE']['SRC']);
				$nImageID = ($bImage ? (is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['ID'] : $arItem['FIELDS']['PREVIEW_PICTURE']) : "");
				$arImage = ($bImage ? CFile::ResizeImageGet($nImageID, array('width' => 96, 'height' => 40), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true) : []);
				$imageSrc = ($bImage ? $arImage['src'] : '');

				// big image
				$nBgImageID = !empty($arItem['PROPERTIES']['BG_IMAGE']['VALUE']) 
					? $arItem['PROPERTIES']['BG_IMAGE']['VALUE'] 
					: null;
				$bgImageSrc = ($nBgImageID ? CFile::getPath($nBgImageID) : '');
				?>

				<div class="grid-list__item relative" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<div class="<?=$itemClassList;?>">
						<?if ($bDetailLink):?>
							<a class="ui-card__link" href="<?=$arItem['DETAIL_PAGE_URL'];?>"></a>
						<?endif;?>
						
						<?if ($bgImageSrc):?>
							<div class="<?=$imageClassList;?>">
								<img src="<?=$bgImageSrc;?>" class="ui-card__img img" alt="" title="" loading="lazy" decoding="async">
							</div>
						<?endif;?>
						
						<?if ($imageSrc):?>
							<div class="line-block line-block--gap line-block--justify-center">
								<div class="p-block p-block--32">
									<div class="brands-list__image-wrapper">
										<img class="brands-list__image img" src="<?=$imageSrc;?>" alt="<?=$imageAlt;?>" title="<?=$imageTitle;?>" loading="lazy" decoding="async">
									</div>
								</div>
							</div>
						<?endif;?>
					</div>
				</div>
			<?endforeach;?>

			<?if ($arParams['IS_AJAX']):?>
				<div class="bottom_nav_wrapper nav-compact">
					<div class="bottom_nav" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".brands-list-big-img" data-append=".grid-list">
						<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
							<?=$arResult['NAV_STRING'];?>
						<?endif;?>
					</div>
				</div>
			<?endif;?>

			<?if ($bMobileScrolled && $arParams['DISPLAY_BOTTOM_PAGER'] == 'Y'):?>
				<div class="bottom_nav mobile_slider <?=($bHasNav ? '' : ' hidden-nav');?>"
					 data-parent=".brands-list-big-img"
					 data-append=".grid-list" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?>>
					<?if ($bHasNav):?>
						<?=$arResult['NAV_STRING'];?>
					<?endif;?>
				</div>
			<?endif;?>

	<?if (!$arParams['IS_AJAX']):?>
		</div>
	<?endif;?>

		<?if ($arParams['DISPLAY_BOTTOM_PAGER']):?>
			<?if ($arParams['IS_AJAX']):?>
			<div class="wrap_nav bottom_nav_wrapper">
			<?endif;?>
				<div class="bottom_nav_wrapper nav-compact">
					<div class="bottom_nav<?=$bMobileScrolled ? ' hide-600' : '';?>" <?=($arParams['IS_AJAX'] ? "style='display: none; '" : "");?> data-parent=".brands-list-big-img" data-append=".grid-list">
						<?=$arResult['NAV_STRING'];?>
					</div>
				</div>
			<?if ($arParams['IS_AJAX']):?>
			</div>
			<?endif;?>
		<?endif;?>

<?if (!$arParams['IS_AJAX']):?>
	<?if ($maxwidthClasses):?>
		</div>
	<?endif;?>
</div>
<?endif;?>