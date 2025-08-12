<?
use \Bitrix\Main\Localization\Loc,
Aspro\Premier\Utils;

if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

$this->setFrameMode(true);
?>
<?if($arResult['ITEMS']):?>
	<?

    $bItemsTypeAlbums = $arParams['ITEMS_TYPE'] != 'PHOTOS';
	$bMobileScrolledItems = (
		!isset($arParams['MOBILE_SCROLLED']) ||
		(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
	);

    $bMaxWidthWrap = (
        !isset($arParams['MAXWIDTH_WRAP']) ||
        (isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
    );
	$elementsInRow = $arParams['ELEMENTS_IN_ROW'] ?? 4;

	$gridClass = ['grid-list'];
	$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $elementsInRow);

	$itemClass = ['ui-card grid-list__item ui-card--image-scale color-dark-parent-all outer-rounded-x'];

	if ($bMobileScrolledItems) {
		$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
	} else {
		$gridClass[] = 'grid-list--normal';
	}

	$imageClass = ['ui-card__image'];
	$infoClass = ['ui-card__info flexbox flexbox--direction-row flexbox--justify-between flexbox--align-end z-index-1 width-100 absolute'];
    if ($elementsInRow == 2) {
		$fontClass = 'font_24';
		$imageClass[] = 'ui-card__image--ratio-1-21';
		$infoClass[] = 'p p--32';
	} elseif ($elementsInRow == 3) {
		$fontClass = 'font_20';
		$imageClass[] = 'ui-card__image--ratio-1';
		$infoClass[] = 'p p--24';
	} elseif ($elementsInRow == 4) {
		$fontClass = 'font_18';
		$imageClass[] = 'ui-card__image--ratio-0-787';
		$infoClass[] = 'p p--24';
	}

    $gridClass = implode(' ', $gridClass);
	$itemClass = implode(' ', $itemClass);
	$infoClass = implode(' ', $infoClass);
	$imageClass = implode(' ', $imageClass);
	?>

	<?if (!$arParams['IS_AJAX']):?>
		<div class="gallery-list gallery-list--items-offset <?=$templateName;?>-template">

			<?=TSolution\Functions::showTitleBlock([
			    'PATH' => 'gallery-list',
			    'PARAMS' => $arParams,
			]);?>
			<?if($bMaxWidthWrap):?>
				<div class="maxwidth-theme">
			<?endif;?>
        <div class="ui-cards <?=$gridClass?>">
	<?endif;?>
	<?$counter = 1;

    foreach($arResult['ITEMS'] as $i => $arItem):?>
        <?if($bItemsTypeAlbums) {
           $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
           $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
        }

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
                <?if($bItemsTypeAlbums):?>
                    <div class="ui-card__album">
                        <a class="ui-card__link cover cover--full" href="<?=$detailUrl;?>">
                            <?if($imageSrc):?>
                                <div class="<?=$imageClass?>">
                                    <img src="<?=$imageSrc;?>" class="ui-card__img img shine" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
                                </div>
                            <?endif;?>
                            <div class="<?=$infoClass?>">
                                <div class="flexbox">
                                    <div class="font_13 color_light color_light--opacity lineclamp-2 mb mb--8"><?=Aspro\Functions\CAsproPremier::declOfNum(
                                        count($arPhotos),
                                        [
                                            Loc::getMessage('PHOTOS_COUNT_1'),
                                            Loc::getMessage('PHOTOS_COUNT_2'),
                                            Loc::getMessage('PHOTOS_COUNT_5'),
                                        ]
                                    );?>
                                    </div>
                                    <div class="<?=$fontClass?> color_light fw-500 lineclamp-4">
									    <span><?=$arItem['NAME']; ?></span>
								    </div>
                                </div>
                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', 'arrow white-stroke mb mb--4', ['WIDTH' => 6, 'HEIGHT' => 12]); ?>
						    </div>
                        </a>
                    </div>
				<?endif;?>
				<?if(!$bItemsTypeAlbums):?>
                    <div class="ui-card__photo">
                        <?if($imageSrc):?>
                        <div class="<?=$imageClass?>">
                        <a class="detail-gallery-big__link popup_link fancy fancy-thumbs cover cover--full height-100 width-100 d-block" href="<?=$imageSrc;?>" data-fancybox="gallery_fast_view">
                            <img src="<?=$imageSrc;?>" class="ui-card__img img shine" alt="<?=($arItem['PREVIEW_PICTURE']['ALT'] ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($arItem['PREVIEW_PICTURE']['TITLE'] ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" />
                            </a>
                        </div>
					    <?endif;?>
                        <a class="linecamp-2 link" href="<?=$detailUrl; ?>">
                        <div class="<?=$infoClass?> gap gap--36">
							<div class="font_16 font_14--to-600">
                                <span class="ui-card__title color_light fw-500 lineclamp-4"><?=Loc::getMessage('ALBUM_LINK', ['#NAME#' => $arItem['NAME']]);?></span>
                            </div>
                            <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', 'arrow white-stroke mb mb--4 svg-icon', ['WIDTH' => 6, 'HEIGHT' => 12]);?>
						</div>
                        </a>
                    </div>
				<?endif; ?>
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
