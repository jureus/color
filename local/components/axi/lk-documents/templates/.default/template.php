<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @global CMain $APPLICATION
 * @var array $arResult
 * @var array $arParams
 * @var CBitrixComponent $component
 */

if (!$arResult['SECTIONS']) {
	return;
}

$listClasses     = [];
$listClasses[]   = 'grid-list--items grid-list--items-2-from-768 grid-list--items-3-from-1200 grid-list--gap-12';
$itemClassList   = ['fill-dark-parent-all shadow-hovered shadow-no-border-hovered outer-rounded-x'];
$itemClassList[] = 'bordered';

$listClasses   = TSolution\Utils::implodeClasses($listClasses);
$itemClassList = TSolution\Utils::implodeClasses($itemClassList);
?>
<div class="doc-list-inner doc-list-inner--view-block grid-list grid-list--items gap--48">
	<?php foreach ($arResult['SECTIONS'] as $arSection): ?>
		<div class="doc-list-inner__section">
			<?php if ($arSection['NAME']): ?>
				<div class="doc-list-inner__section-content mb mb--24">
					<?php if (strlen($arSection['NAME'])): ?>
						<div class="doc-list-inner__section-title switcher-title font_24 color_dark mb mb--16">
							<?= $arSection['NAME']; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="doc-list-inner__list grid-list grid-list--rounded <?= $listClasses; ?>">
				<?php
				$itemInnerClassList   = ['file-type-parent file-type-parent--with-hover height-100 flexbox flexbox--align-center flexbox--justify-center'];
				$itemInnerClassList[] = 'p-inline p-inline--24 p-block p-block--32';
				$itemInnerClassList   = TSolution\Utils::implodeClasses($itemInnerClassList);
				?>

				<?php foreach ($arSection['ITEMS'] as $i => $arItem): ?>
					<?php
					if (isset($arItem['PROPERTIES']['DOCUMENT']) && $arItem['PROPERTIES']['DOCUMENT']['VALUE']) {
						$arDocFile   = TSolution::GetFileInfo($arItem['PROPERTIES']['DOCUMENT']['VALUE']);
						$docFileSize = $arDocFile['FILE_SIZE_FORMAT'];
						$docFileType = $arDocFile['TYPE'];
						$bDocImage   = false;
						if ($docFileType == 'jpg' || $docFileType == 'jpeg' || $docFileType == 'bmp' || $docFileType == 'gif' || $docFileType == 'png' || $docFileType == 'pdf') {
							$bDocImage = true;
						}
					}
					?>
					<div class="grid-list__item <?= $itemClassList; ?>">
						<div class="ui-card <?= $itemInnerClassList; ?>">
							<?php if (!empty($arDocFile)): ?>
								<div class="file-type button-rounded-x mb mb--32">
									<i class="file-type__icon file-type__icon--<?= $docFileType; ?>"></i>
									<div class="item-action__inner item-action__inner--sm file-type__icon-hover">
										<?= TSolution::showSpriteIconSvg(
											SITE_TEMPLATE_PATH . '/images/svg/documents_icons.svg#' . ($bDocImage ? 'image-preview-18-16' : 'file-download-18-18'),
											'fill-dark-target fill-dark-light-block',
											['WIDTH' => 18, 'HEIGHT' => ($bDocImage ? 16 : 18)]
										); ?>
									</div>
								</div>
							<?php endif; ?>

							<div class="color-dark-target switcher-title lineclamp-2 centered color_dark"><?= $arItem['NAME']; ?></div>

							<?php if ($arDocFile): ?>
								<div class="font_13 secondary-color"><?= $docFileSize; ?></div>
							<?php endif; ?>

							<?php if ($bDocImage): ?>
								<a href="<?= $arDocFile['SRC']; ?>" class="ui-card__link fancy"
								   data-caption="<?= htmlspecialchars($docFileDescr); ?>"></a>
							<?php else: ?>
								<a href="<?= $arDocFile['SRC']; ?>" class="ui-card__link"
								   title="<?= htmlspecialchars($docFileDescr); ?>" target="_blank"></a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>

