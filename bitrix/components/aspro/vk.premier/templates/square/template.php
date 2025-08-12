<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var CBitrixComponentTemplate $this */
/** @var array $arParams */
/** @var array $arResult */
/** @global CDatabase $DB */

$this->setFrameMode(true);

if (empty($arResult['ITEMS'])) return;

$sGroupLink = 'https://vk.com/'.$arResult['GROUP']['screen_name'];
$arParams['RIGHT_LINK'] = $sGroupLink;
$arParams["SHOW_TITLE"] = ($arParams["SHOW_TITLE"] === "Y");
$bShowTitle = $arParams['TITLE'] && $arParams['SHOW_TITLE'];

$bWide = $arParams['WIDE'] === 'Y';
$bOffset = $arParams['OFFSET'] === 'Y';

$bMobileScrolledItems = (
	!isset($arParams['MOBILE_SCROLLED']) || 
	(isset($arParams['MOBILE_SCROLLED']) && $arParams['MOBILE_SCROLLED'])
);

$bMaxWidthWrap = (
		!isset($arParams['MAXWIDTH_WRAP']) ||
		(isset($arParams['MAXWIDTH_WRAP']) && $arParams['MAXWIDTH_WRAP'] !== "N")
);

$count1200 = $arParams['ELEMENTS_ROW'];
$count992 = $arParams['ELEMENTS_ROW'] > 1 ? $arParams['ELEMENTS_ROW'] - 1 : $arParams['ELEMENTS_ROW'];
$count768 = $arParams['ELEMENTS_ROW'] > 1 ? $arParams['ELEMENTS_ROW'] - 1 : $arParams['ELEMENTS_ROW'];
$count601 = 2;

$gridClass = ['ui-cards grid-list grid-list--fill-bg grid-items-'.$arParams['ELEMENTS_ROW']];
$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_ROW']);

if ($bMobileScrolledItems) {
	$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
} else {
	$gridClass[] = 'grid-list--normal';
}

$itemWrapperClasses = ['socials__item ui-card width-100 no-shrinked ui-card--image-scale no-decoration'];

/* maxwidth wrapper classes */
$maxwidthClassList = [];
if ($bMaxWidthWrap) {
	if (!$bWide || $bOffset) {
		$itemWrapperClasses[] = 'image-rounded-x';
		$maxwidthClassList[] = 'maxwidth-theme';
	
		if ($bWide) {
			$maxwidthClassList[] = 'maxwidth-theme--no-maxwidth';
		}
	} else {
		$gridClass[] = 'gap';
	}
}
/* */

$gridClass = TSolution\Utils::implodeClasses($gridClass);
$itemWrapperClasses = TSolution\Utils::implodeClasses($itemWrapperClasses);
$maxwidthClassList = TSolution\Utils::implodeClasses($maxwidthClassList);
?>
<?if (!$arParams['IS_AJAX']):?>
	<div class="socials <?=$blockClasses?> <?=$templateName?>-template" style="--template__images__svg__social_mainpage:url(<?=SITE_TEMPLATE_PATH?>/images/svg/social/social_mainpage.svg)">
		<?$obParser = new CTextParser;?>
		<?=\TSolution\Functions::showTitleBlock([
			'PATH' => 'vk-list',
			'PARAMS' => $arParams,
			'VISIBLE' => !$bShowLeftBlock,
			'TITLE_PREFIX' => '<div class="social__items mr mr--12"><div class="social__item vkontakte"><div class="social__link flexbox"></div></div></div>',
		]);?>
		<?if ($maxwidthClassList):?>
			<div class="<?=$maxwidthClassList;?>">
		<?endif;?>
				<div class="<?=$gridClass?>">
<?endif;?>
					<?foreach($arResult['ITEMS'] as $arItem):?>
						<?
						$arItem['permalink'] = $sGroupLink.'?w=wall'.$arItem['owner_id']."_".$arItem['id'];
						$arItem['LINK'] = '';
						$attachmentType = '';

						if (isset($arItem['attachments']) && count($arItem['attachments'])) {
							$arItem['attachments'] = array_filter($arItem['attachments'], fn ($attachment) => in_array($attachment['type'], ['video', 'photo']));
							$attachmentType = $arItem['attachments'][0]['type'];

							switch ($attachmentType) {
								case "photo":
									$maxWidth = 0;
									foreach($arItem['attachments'][0]['photo']['sizes'] as $key => $arImagePamrasSize) {
										if($arImagePamrasSize['width'] > $maxWidth){
											$maxWidth = $arImagePamrasSize['width'];
											$arItem['LINK'] = $arItem['attachments'][0]['photo']['sizes'][$key]['url'];
										}
									}
									break;
								case "video":
									$maxWidth = 0;
									foreach($arItem['attachments'][0]['video']['image'] as $key => $arVideoPamrasSize) {
										if($arVideoPamrasSize['width'] > $maxWidth) {
											$maxWidth = $arVideoPamrasSize['width'];
											$arItem['LINK'] = $arItem['attachments'][0]['video']['image'][$key]['url'];
										}
									}
									break;
							}
						}
						$bImage = !empty($arItem['LINK']) ?? false;
						
						$itemClassList = [$itemWrapperClasses];
						$imageSrc = '';
						if ($bImage) {
							$imageSrc = $arItem['LINK'];
						} else {
							$itemClassList[] = 'bordered p p--16';
						}

						$itemClassList = TSolution\Utils::implodeClasses($itemClassList);
						?>
						<div class="grid-list__item">
							<div class="<?=$itemClassList;?>">
								<a class="ui-card__link" href="<?=$arItem['permalink'];?>" target="_blank" rel="nofollow"></a>
		
								<?if ($imageSrc):?>
									<?$arItem['text'] = trim(strip_tags($obParser->html_cut($arItem['text'], $arResult['TEXT_LENGTH']) ?? ''));?>
									<div class="ui-card__image ui-card__image--ratio-1">
										<img src="<?=$imageSrc;?>" class="ui-card__img img" alt="" title="" loading="lazy" decoding="async">
									</div>
								<?else:?>
									<div class="socials__item-text font_16 lineclamp lineclamp-12"><?=$arItem['text'];?></div>
								<?endif;?>
								
								<?if ($attachmentType === 'video'):?>
									<span class="video-block-duration font_13 mt mt--12 ml ml--12"><?=FormatDate('H:i:s', mktime(0, 0, $arItem['attachments'][0]['video']['duration']));?></span>
									<div class="video-block video-block--cover">
										<div class="video-block__play video-block__play--circle ml ml--12 mb mb--12"></div>
									</div>
								<?endif;?>
							</div>
						</div>
					<?endforeach;?>
	<?if (!$arParams['IS_AJAX']):?>
		<?if ($maxwidthClassList):?>
			</div>
		<?endif;?>
		</div>
	<?endif;?>
<?if (!$arParams['IS_AJAX']):?>
	</div>
<?endif;?>