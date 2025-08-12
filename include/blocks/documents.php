<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// $arOptions from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$gridClass = TSolution\Functions::getGridClassByCount(['768', '992', '1200'], 4);
?>
<div class="grid-list <?=$gridClass;?> mobile-scrolled mobile-offset mobile-scrolled--items-2">
	<?foreach ((array)$arOptions['ITEMS'] as $arItem):?>
		<?
		$arDocFile = TSolution::GetFileInfo($arItem);
		$docFileDescr = $arDocFile['DESCRIPTION'];
		$docFileSize = $arDocFile['FILE_SIZE_FORMAT'];
		$docFileType = $arDocFile['TYPE'];
		$bDocImage = false;
		if ($docFileType == 'jpg' || $docFileType == 'jpeg' || $docFileType == 'bmp' || $docFileType == 'gif' || $docFileType == 'png') {
			$bDocImage = true;
		}
		?>
		<div class="grid-list__item fill-dark-parent-all bordered shadow-hovered shadow-no-border-hovered outer-rounded-x">
			<div class="file-type-parent file-type-parent--with-hover height-100 p-inline p-inline--24 p-block p-block--32 flexbox flexbox--align-center flexbox--justify-center relative ">
				<?if ($arDocFile):?>
					<div class="file-type mb mb--32 button-rounded-x">
						<i class="file-type__icon file-type__icon--<?=$docFileType;?>"></i>
						<div class="item-action__inner item-action__inner--sm file-type__icon-hover">
							<?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/documents_icons.svg#'.($bDocImage ? 'image-preview-18-16' : 'file-download-18-18'), 'fill-dark-target fill-dark-light-block', ['WIDTH' => 18,'HEIGHT' => ($bDocImage ? 16 : 18)]);?>
						</div>
					</div>
				<?endif;?>

				<div class="color-dark-target switcher-title lineclamp-2 centered"><?=$docFileDescr;?></div>
				<?if ($arDocFile):?>
					<div class="font_13 secondary-color"><?=$docFileSize;?></div>
				<?endif;?>

				<?if ($bDocImage):?>
					<a href="<?=$arDocFile['SRC'];?>" class="absolute-link fancy" data-caption="<?=htmlspecialchars($docFileDescr);?>"></a>
				<?else:?>
					<a href="<?=$arDocFile['SRC'];?>" class="absolute-link" title="<?=htmlspecialchars($docFileDescr);?>" target="_blank"></a>
				<?endif;?>
			</div>
		</div>
	<?endforeach;?>
</div>
