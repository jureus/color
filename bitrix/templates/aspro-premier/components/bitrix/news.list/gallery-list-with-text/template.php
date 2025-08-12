<?
use \Bitrix\Main\Localization\Loc,
Aspro\Premier\Utils;

if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

$this->setFrameMode(true);
?>
<?if($arResult['ITEMS']):?>
	<?
	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) ||
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);

    $bMaxWidthWrap = (
        !isset($arParams['MAXWIDTH_WRAP']) ||
        (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
    );

	$elementsInRow = $arParams['ELEMENTS_IN_ROW'] ?? 4;

	$gridClass = ['grid-list row-gap row-gap--48'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $elementsInRow);

	$itemClass = ['ui-card grid-list__item ui-card--image-scale'];
	$imageClass = ['ui-card__image outer-rounded-x'];
	$infoClass = ['ui-card__info flexbox flexbox--direction-column color-dark-parent-all flexbox--align-start mt mt--12 gap--8'];

    if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

    if ($elementsInRow == 2) {
		$fontClass = 'font_18';
	} elseif ($elementsInRow == 3) {
		$fontClass = 'font_18';
	} elseif ($elementsInRow == 4) {
		$fontClass = 'font_16';
	}

    $gridClass = implode(' ', $gridClass);
	$itemClass = implode(' ', $itemClass);
	$infoClass = implode(' ', $infoClass);
	$imageClass = implode(' ', $imageClass);
	?>

	<?if (!$arParams['IS_AJAX']):?>
		<div class="gallery-list gallery-list--items-offset <?=$templateName;?>-template">
			<?=TSolution\Functions::showTitleBlock([
			    'PATH' => $arParams['INCLUDE_FILE'] ?: 'gallery-list',
			    'PARAMS' => $arParams,
			]);?>
            <?if($bMaxWidthWrap):?>
				<div class="maxwidth-theme">
			<?endif;?>
            <div class="ui-cards <?=$gridClass?>">
	<?endif;?>
	<?$counter = 1;

    foreach($arResult['ITEMS'] as $i => $arItem):?>
        <?$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), ['CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')]);

        // detail url
        $detailUrl = $arItem['DETAIL_PAGE_URL'];

        // photos
        $arPhotos = (array_key_exists('PHOTOS', (array) $arItem['PROPERTIES']) && $arItem['PROPERTIES']['PHOTOS']['VALUE']) ? (array) $arItem['PROPERTIES']['PHOTOS']['VALUE'] : (array) $arItem['PROPERTY_PHOTOS_VALUE'];

        // preview image
        $nImageID = is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['ID'] : $arItem['FIELDS']['PREVIEW_PICTURE'];
        if (!$nImageID && $arPhotos) {
            $nImageID = reset($arPhotos);
        }

        $imageSrc = ($nImageID ? CFile::getPath($nImageID) : SITE_TEMPLATE_PATH.'/images/noimage.png');
        $imageDescrPhoto = is_array($arItem['FIELDS']['PREVIEW_PICTURE']) ? $arItem['FIELDS']['PREVIEW_PICTURE']['DESCRIPTION'] : '';
        $imageDescrAlbum = $arItem['PROPERTIES']['PHOTOS']['DESCRIPTION'][0];?>
			<div class="<?=$itemClass?>" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <a class="dark_link flexbox height-100" href="<?=$detailUrl;?>">
                    <?if($imageSrc):?>
                        <div class="<?=$imageClass?>">
                            <img src="<?=$imageSrc;?>" class="ui-card__img img shine" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
                        </div>
                    <?endif;?>
                    <div class="<?=$infoClass?>">
                        <div class="font_13 lineclamp-2 mb mb--8"><?=Aspro\Functions\CAsproPremier::declOfNum(
                            count($arPhotos),
                            [
                                Loc::getMessage('PHOTOS_COUNT_1'),
                                Loc::getMessage('PHOTOS_COUNT_2'),
                                Loc::getMessage('PHOTOS_COUNT_5'),
                            ]
                            );?>
                        </div>
                        <div class="<?=$fontClass?> dark_link color-dark-target fw-500 lineclamp-4">
				            <span><?=$arItem['NAME']; ?></span>
			            </div>
		            </div>
                </a>
			</div>
		<?++$counter;?>
    <?endforeach;?>

	<?if ($bMobileScrolledItems):?>
		<?if($arParams['IS_AJAX']):?>
			<div class="wrap_nav bottom_nav_wrapper">
			    <script>initCountdown();</script>
		<?endif;?>

        <?$bHasNav = (strpos($arResult['NAV_STRING'], 'more_text_ajax') !== false); ?>
		    <div class="bottom_nav mobile_slider <?= $bHasNav ? '' : ' hidden-nav'; ?>" data-parent=".gallery-list" data-append=".grid-list" <?= $arParams['IS_AJAX'] ? "style='display: none; '" : ''; ?>>
				<?if ($bHasNav):?>
					<?=$arResult['NAV_STRING']; ?>
				<?endif; ?>
			</div>

		<?if($arParams['IS_AJAX']):?>
			</div>
		<?endif; ?>
	<?endif; ?>

	<?if (!$arParams['IS_AJAX']):?>
		</div>
	<?endif; ?>

	<?// bottom pagination?>
	<?if($arParams['IS_AJAX']):?>
		<div class="wrap_nav bottom_nav_wrapper">
	<?endif; ?>

	<div class="bottom_nav_wrapper nav-compact">
		<div class="bottom_nav <?= $bMobileScrolledItems ? 'hide-600' : ''; ?>" <?= $arParams['IS_AJAX'] ? "style='display: none; '" : ''; ?> data-parent=".gallery-list" data-append=".grid-list">
			<?if($arParams['DISPLAY_BOTTOM_PAGER']):?>
				<?=$arResult['NAV_STRING']; ?>
			<?endif; ?>
		</div>
	</div>

	<?if($arParams['IS_AJAX']):?>
		</div>
	<?endif; ?>

	<?if (!$arParams['IS_AJAX']):?>
        <?if($bMaxWidthWrap):?>
			</div>
		<?endif;?>
		</div>
	<?endif;?>
<?endif;?>
