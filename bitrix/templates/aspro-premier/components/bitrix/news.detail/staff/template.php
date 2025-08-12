<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}

$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

$templateData = array_filter([
	'GOODS' => TSolution\Functions::getCrossLinkedItems($arResult, array('LINK_GOODS', 'LINK_GOODS_FILTER')),
	'ARTICLES' => [
		'IBLOCK_ID' => $arResult['DISPLAY_PROPERTIES']['LINK_BLOG']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['DISPLAY_PROPERTIES']['LINK_BLOG']['VALUE'],
	],
	'NEWS' => [
		'IBLOCK_ID' => $arResult['DISPLAY_PROPERTIES']['LINK_NEWS']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['DISPLAY_PROPERTIES']['LINK_NEWS']['VALUE'],
	],
	'PROJECTS' => [
		'IBLOCK_ID' => $arResult['DISPLAY_PROPERTIES']['LINK_PROJECTS']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['DISPLAY_PROPERTIES']['LINK_PROJECTS']['VALUE'],
	],
	'REVIEWS' => [
		'IBLOCK_ID' => $arResult['DISPLAY_PROPERTIES']['LINK_REVIEWS']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['DISPLAY_PROPERTIES']['LINK_REVIEWS']['VALUE'],
	],
	'SERVICES' => [
		'IBLOCK_ID' => $arResult['DISPLAY_PROPERTIES']['LINK_SERVICES']['LINK_IBLOCK_ID'],
		'VALUE' => $arResult['DISPLAY_PROPERTIES']['LINK_SERVICES']['VALUE'],
	],
]);
?>

<div class="team-profile">
	<div class="team-profile__body line-block line-block--align-normal line-block--gap line-block--gap-12">
		<?if ($arResult['IMAGE']):?>
			<div class="team-profile__image image-rounded-x relative ratio-1 overflow-block line-block--self-start">
				<img src="<?=$arResult['IMAGE']['PREVIEW_SRC'];?>" decoding="async" loading="lazy" class="team-profile__img absolute fit-image" alt="<?=htmlspecialchars($arResult['IMAGE']['TITLE']);?>" title="<?=htmlspecialchars($arResult['IMAGE']['TITLE']);?>">
			</div>
		<?endif;?>

		<div class="team-profile__info border-top border-bottom p-block p-block--32 p-inline p-inline--24">
			<?if ($arResult['PROPERTIES']['POST']['VALUE']):?>
				<div class="team-profile__position">
					<div class="font_13 secondary-color lineclamp-2"><?=Loc::getMessage('STAFF_DETAIL__LABEL__POST');?></div>
					<div class="font_20 fw-500 color_dark mt mt--4 lineclamp-2"><?=$arResult['PROPERTIES']['POST']['VALUE'];?></div>
				</div>
			<?endif;?>

			<?if ($arResult['CONTACT_PROPERTIES']):?>
				<div class="team-profile__contacts line-block line-block--align-normal line-block--col-gap line-block--col-gap-40 line-block--row-gap line-block--row-gap-8 line-block--flex-wrap">
					<?foreach ($arResult['CONTACT_PROPERTIES'] as $property):?>
						<div class="team-profile__contact-item line-block line-block--column line-block--gap line-block--gap-4 line-block--align-flex-start">
							<div class="font_13 secondary-color">	<?=$property['NAME'];?></div>
							<?if ($property['TYPE'] == 'LINK'):?>
								<a rel="nofollow" href="<?=$property['HREF'];?>" class="dark_link"><?=$property['VALUE'];?></a>
							<?else:?>
								<?=$property['VALUE'];?>
							<?endif;?>
						</div>
					<?endforeach;?>
				</div>
			<?endif;?>

			<?if ($arResult['SOCIAL_PROPERTIES']):?>
				<div class="staff-detail__property staff-list-inner__property--socials line-block__item">
					<div class="staff-detail__property-value social">
						<ul class="social__items flexbox flexbox--row flexbox--wrap gap gap--12 m m--0">
							<?foreach ($arResult['SOCIAL_PROPERTIES'] as $social):?>
								<li class="social__item hover_blink <?=$social['CODE'];?>">
									<a class="social__link fill-theme-hover banner-light-icon-fill" href="<?=$social['VALUE'];?>" rel="nofollow" target="_blank"></a>
								</li>
							<?endforeach;?>
						</ul>
					</div>
				</div>
			<?endif;?>

			<div class="team-profile__call-to-action">
				<?if (isset($arResult['PROPERTIES']['SEND_MESSAGE_BUTTON']) && $arResult['PROPERTIES']['SEND_MESSAGE_BUTTON']['VALUE_XML_ID'] == 'Y'):?>
					<div>
						<button type="button" class="btn btn-secondary-black btn-lg animate-load"
							data-event="jqm"
							data-name="staff"
							data-autoload-staff="<?=TSolution::formatJsName($arResult['NAME']);?>"
							data-autoload-staff_email_hidden="<?=($arResult['PROPERTIES']['EMAIL']['VALUE'] ?? false) ? TSolution::formatJsName($arResult['PROPERTIES']['EMAIL']['VALUE']) : '';?>"
							data-param-id="<?=TSolution::getFormID("callstaff");?>"
						><?=Loc::getMessage('STAFF_DETAIL__BTN__FEEDBACK');?></button>
					</div>
				<?endif;?>
			</div>
		</div>
	</div>
</div>

<?if ($arResult['FIELDS']['PREVIEW_TEXT'] || $arResult['FIELDS']['DETAIL_TEXT']):?>
	<div class="team-profile__detail-text mt mt--48">
		<?$text = $arResult['FIELDS']['DETAIL_TEXT'] ?: $arResult['FIELDS']['PREVIEW_TEXT'];?>
		<?=$text;?>
	</div>
<?endif;?>

<?// files?>
<?$templateData['DOCUMENTS'] = boolval($arResult['DOCUMENTS']);?>
<?if ($templateData['DOCUMENTS']):?>
	<?$this->SetViewTarget('PRODUCT_FILES_INFO');?>
		<?TSolution\Functions::showBlockHtml([
			'FILE' => '/documents.php',
			'PARAMS' => [
				'ITEMS' => $arResult['DOCUMENTS']
			],
		]);?>
	<?$this->EndViewTarget();?>
<?endif;?>