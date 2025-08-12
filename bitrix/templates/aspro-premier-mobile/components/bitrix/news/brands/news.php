<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
$this->setFrameMode(true);

$sViewElementsTemplate = 'FROM_MODULE' == $arParams['SECTION_ELEMENTS_TYPE_VIEW']
    ? TSolution::getFrontParametrValue('BRANDS_PAGE')
    : $arParams['SECTION_ELEMENTS_TYPE_VIEW'];
$bViewWithGroups = false !== strpos($sViewElementsTemplate, 'with_group');
?>

<?$this->SetViewTarget('more_text_title'); ?>
	<?// rss?>
	<?if ('N' !== $arParams['USE_RSS']) { ?>
		<?TSolution\Functions::showHeadingIcons([
		    'CONTENT' => TSolution\Functions::ShowRSSIcon(
		        [
		            'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
		            'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
		            'RETURN' => true,
		        ]
		    )]); ?>
			<?$arExtensions[] = 'item_action'; ?>
			<?TSolution\Extensions::init($arExtensions); ?>
	<?}?>
<?$this->endViewTarget(); ?>

<?ob_start(); ?>
	<?$APPLICATION->IncludeComponent(
	    'bitrix:main.include',
	    '',
	    [
	        'AREA_FILE_SHOW' => 'page',
	        'AREA_FILE_SUFFIX' => 'inc',
	        'EDIT_TEMPLATE' => '',
	    ]
	); ?>
<?$html = trim(ob_get_clean()); ?>
<?if ($html) { ?>
	<div class="text_before_items mb mb--48">
		<?php echo $html; ?>
	</div>
<?}?>

<?if (!$bViewWithGroups) { ?>
	<?php
	$arItemFilter = TSolution::GetIBlockAllElementsFilter($arParams);
    $itemsCnt = TSolution\Cache::CIblockElement_GetList(['CACHE' => ['TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID'])]], $arItemFilter, []);
    ?>
	<?if (!$itemsCnt) { ?>
		<div class="alert alert-warning"><?php echo GetMessage('SECTION_EMPTY'); ?></div>
	<?} else { ?>
		<?TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__); ?>

    <?if (TSolution::checkAjaxRequest()) { ?>
      <?$APPLICATION->RestartBuffer(); ?>
    <?}?>

    <?// section elements?>
		<?if (strlen($arParams['FILTER_NAME'])) { ?>
			<?$GLOBALS[$arParams['FILTER_NAME']] = array_merge((array) $GLOBALS[$arParams['FILTER_NAME']], $arItemFilter); ?>
		<?} else { ?>
			<?$arParams['FILTER_NAME'] = 'arrFilter'; ?>
			<?$GLOBALS[$arParams['FILTER_NAME']] = $arItemFilter; ?>
		<?}?>

		<?@include_once 'page_blocks/'.$sViewElementsTemplate.'.php'; ?>

    <?if (TSolution::checkAjaxRequest()) { ?>
      <?exit; ?>
    <?}?>
	<?}?>
<?} else { ?>
	<?@include_once 'page_blocks/'.$sViewElementsTemplate.'.php'; ?>
<?}?>
