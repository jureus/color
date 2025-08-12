<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

/**
 * @var string $itemClassList
 * @var bool $bBordered
 * @var bool $bFon
 */

$itemInnerClassList = ['file-type-parent file-type-parent--with-hover height-100 flexbox flexbox--align-center flexbox--justify-center'];
if ($bBordered || $bFon) {
	$itemInnerClassList[] = 'p-inline p-inline--24 p-block p-block--32';
}

$itemInnerClassList = TSolution\Utils::implodeClasses($itemInnerClassList);
?>

<?foreach ($arSection['ITEMS'] as $i => $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

	if (isset($arItem['PROPERTIES']['DOCUMENT']) && $arItem['PROPERTIES']['DOCUMENT']['VALUE']) {
		$arDocFile = TSolution::GetFileInfo($arItem['PROPERTIES']['DOCUMENT']['VALUE']);
		$docFileSize = $arDocFile['FILE_SIZE_FORMAT'];
		$docFileType = $arDocFile['TYPE'];
		$bDocImage = false;
		if ($docFileType == 'jpg' || $docFileType == 'jpeg' || $docFileType == 'bmp' || $docFileType == 'gif' || $docFileType == 'png') {
			$bDocImage = true;
		}
	}
	?>
	<div class="grid-list__item <?=$itemClassList;?>">
		<div id="<?=$this->GetEditAreaId($arItem['ID']);?>" class="ui-card <?=$itemInnerClassList;?>">
			<?if ($arDocFile):?>
				<div class="file-type button-rounded-x mb mb--32">
					<i class="file-type__icon file-type__icon--<?=$docFileType;?>"></i>
                    <div class="item-action__inner item-action__inner--sm file-type__icon-hover">
					    <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/documents_icons.svg#'.($bDocImage ? 'image-preview-18-16' : 'file-download-18-18'), 'file-type__icon-hover fill-dark-target fill-dark-light-block', ['WIDTH' => 18,'HEIGHT' => ($bDocImage ? 16 : 18)]);?>
                    </div>
				</div>
			<?endif;?>

			<div class="color-dark-target switcher-title lineclamp-2 centered color_dark "><?=$arItem['NAME'];?></div>

			<?if ($arDocFile):?>
				<div class="font_13 secondary-color"><?=$docFileSize;?></div>
			<?endif;?>

			<?if ($bDocImage):?>
				<a href="<?=$arDocFile['SRC'];?>" class="ui-card__link fancy" data-caption="<?=htmlspecialchars($docFileDescr);?>"></a>
			<?else:?>
				<a href="<?=$arDocFile['SRC'];?>" class="ui-card__link" title="<?=htmlspecialchars($docFileDescr);?>" target="_blank"></a>
			<?endif;?>
		</div>
	</div>
<?endforeach;?>
