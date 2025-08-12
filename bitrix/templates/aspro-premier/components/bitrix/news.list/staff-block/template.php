<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

TSolution\Extensions::init(['ui-card', 'ui-card.ratio']);

if (empty($arResult['SECTIONS'])) return;

$bCarousel = ($arParams['MOBILE_CAROUSEL'] && $arParams['MOBILE_CAROUSEL'] == 'Y');

$gridClass = ['grid-list', TSolution\Functions::getGridClassByCount(['768', '992'], $arParams['ELEMENTS_IN_ROW'] ?? '3'), 'mobile-scrolled mobile-offset mobile-scrolled--items-2'];
$gridClass = TSolution\Utils::implodeClasses($gridClass);
?>

<div class="line-block line-block--column line-block--gap line-block--gap-48">
	<?foreach ($arResult['SECTIONS'] as $SID => $arSection):?>
		<div class="width-100">
			<?if ($arParams['SHOW_SECTION_PREVIEW_DESCRIPTION'] == 'Y'):?>
				<?if ($arParams['SHOW_SECTION_NAME'] != 'N'):?>
					<?if (strlen($arSection['NAME'])):?>
						<h3><?=$arSection['NAME'];?></h3>
					<?endif;?>
				<?endif;?>

				<?if (strlen($arSection['DESCRIPTION']) && strpos($_SERVER['REQUEST_URI'], 'PAGEN') === false):?>
					<p>
						<?=$arSection['DESCRIPTION'];?>
					</p>
				<?endif;?>
			<?endif;?>
			<div class="ui-cards <?=$gridClass;?> mt mt--24 row-gap row-gap--40">
				<?foreach ($arSection['ITEMS'] as $i => $arItem):?>
					<?
					// edit/add/delete buttons for edit mode
					$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
					$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					// use detail link?
					$bDetailLink = $arParams['SHOW_DETAIL_LINK'] != 'N' && (!strlen($arItem['DETAIL_TEXT']) ? ($arParams['HIDE_LINK_WHEN_NO_DETAIL'] !== 'Y' && $arParams['HIDE_LINK_WHEN_NO_DETAIL'] != 1) : true);
					// preview image
					$bImage = strlen($arItem['FIELDS']['PREVIEW_PICTURE']['SRC']);
					$imageSrc = ($bImage ? $arItem['FIELDS']['PREVIEW_PICTURE']['SRC'] : SITE_TEMPLATE_PATH . '/images/svg/noimage_content.svg');

					$bShowMessButton = isset($arItem['DISPLAY_PROPERTIES']['SEND_MESSAGE_BUTTON']) && $arItem['DISPLAY_PROPERTIES']['SEND_MESSAGE_BUTTON']['VALUE_XML_ID'] == 'Y';

					// show active date period
					$bActiveDate = strlen($arItem['DISPLAY_PROPERTIES']['PERIOD']['VALUE']) || ($arItem['DISPLAY_ACTIVE_FROM'] && in_array('DATE_ACTIVE_FROM', $arParams['FIELD_CODE']));
					?>
					<div class="ui-card grid-list__item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
						<div class="ui-card__image ui-card__image--ratio-1 image-rounded-x">
							<?if ($imageSrc):?>
								<?
								$img = ($bImage ? CFile::ResizeImageGet($arItem['PREVIEW_PICTURE']['ID'], array('width' => 560, 'height' => 10000), BX_RESIZE_IMAGE_PROPORTIONAL_ALT, true) : array());
								$img['src'] = (strlen($img['src']) ? $img['src'] : SITE_TEMPLATE_PATH . '/images/svg/noimage_content.svg');
								?>
								<img src="<?=$img['src'];?>" class="ui-card__img img" alt="<?=($bImage ? $arItem['PREVIEW_PICTURE']['ALT'] : $arItem['NAME']);?>" title="<?=($bImage ? $arItem['PREVIEW_PICTURE']['TITLE'] : $arItem['NAME']);?>" loading="lazy" decoding="async" />
							<?endif;?>
						</div>

						<div class="ui-card__info mt mt--12">
							<?if ((isset($arItem['PROPERTIES']['POST']) && $arItem['PROPERTIES']['POST']) && (isset($arItem['PROPERTIES']['POST']['VALUE']) && $arItem['PROPERTIES']['POST']['VALUE'])):?>
								<div class="font_13 secondary-color"><?=$arItem['PROPERTIES']['POST']['VALUE'];?></div>
							<?endif;?>
							
							<?if (strlen($arItem['FIELDS']['NAME'])):?>
								<div class="ui-card__title fw-500 lineclamp-2 mt mt--4"><?=$arItem['NAME'];?></div>
							<?endif;?>
						</div>

						<?if ($bDetailLink):?>
							<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="ui-card__link"></a>
						<?endif;?>
					</div>
				<?endforeach;?>
			</div>
		</div>
	<?endforeach;?>
</div>
