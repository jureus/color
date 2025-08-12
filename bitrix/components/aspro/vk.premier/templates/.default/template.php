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
$bBordered = ($arParams["BORDERED"] === 'Y');
$bFon = $arParams['FON'] === 'Y';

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

$gridClass = ['grid-list grid-items-'.$arParams['ELEMENTS_ROW']];
$gridClass[] = \TSolution\Functions::getGridClassByCount(['992', '1200'], $arParams['ELEMENTS_ROW']);

if ($bMobileScrolledItems) {
	$gridClass[] = 'mobile-scrolled mobile-scrolled--items-2 mobile-offset';
} else {
	$gridClass[] = 'grid-list--normal';
}

$itemClasses = ['ui-card ui-card--image-scale outer-rounded-x height-100 shadow-hovered shadow-no-border-hovered flexbox flex-auto'];

if ($bBordered) {
	$itemClasses[] = "bordered";
}
if ($bFon) {
	$itemClasses[] = 'grey-bg';
} else {
	$itemClasses[] = 'white-bg';
}
if ($bBordered || $bFon) {
	$itemClasses[] = 'outer-rounded-x';
}

$gridClass = TSolution\Utils::implodeClasses($gridClass);
$itemClasses = TSolution\Utils::implodeClasses($itemClasses);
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
		<?if($bMaxWidthWrap):?>
			<div class="maxwidth-theme">
		<?endif;?>
				<div class="<?=$gridClass?>">
<?endif;?>
					<?foreach($arResult['ITEMS'] as $arItem):?>
						<?
							$arItem['permalink'] = $sGroupLink.'?w=wall'.$arItem['owner_id']."_".$arItem['id'];
							$arItem['LINK'] = '';
							if (isset($arItem['attachments']) && count($arItem['attachments'])) {
								$arItem['attachments'] = array_filter($arItem['attachments'], function($attachment){
									return in_array($attachment['type'], ['video', 'photo']);
								});

								switch ($arItem['attachments'][0]['type']) {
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
							$bImage = !empty($arItem['LINK']) ?? "";
						?>
						<div class="grid-list__item">
							<div class="vk-item <?=$itemClasses;?>">
								<a class="ui-card__link" href="<?=htmlspecialcharsbx($arItem['permalink']);?>" target="_blank" rel="nofollow"></a>
								<div class="p-inline p-inline--24 pt pt--24 pb pb--20">
									<span class="socials__autor line-block line-block--gap line-block--gap-12">
										<?
										$ownerName = '';
										$ownerImage = '';
										if (!empty($arResult['GROUP'])) {
											$ownerName = $arResult['GROUP']['name'] ?? '';
											$ownerImage = $arResult['GROUP']['photo_50'] ?? '';
										}
										?>
										<?if ($ownerImage):?>
											<div class="socials-author__logo">
												<img src="<?=htmlspecialcharsbx($ownerImage);?>" class="img rounded" alt="<?=htmlspecialcharsbx($ownerName);?>" title="<?=htmlspecialcharsbx($ownerName);?>" loading="lazy" decoding="async" width="32" height="32">
											</div>
										<?endif;?>

										<div class="flexbox">
											<?if ($ownerName):?>
												<div class="author-socials__name font_13 fw-500 flexbox flexbox--direction-row flexbox--align-center gap gap--4">
													<span class="lineclamp-2"><?=htmlspecialcharsbx($ownerName);?></span>
												</div>
											<?endif;?>

											<span class="font_12 secondary-color"><?=FormatDate('d F Y', $arItem['date'], 'SHORT');?></span>
										</div>
									</span>
								</div>

								<?if($arItem['text']):?>
									<div class="p-inline p-inline--24 pb pb--24 font_14 font_normal">
										<div class="<?= $bImage ? "lineclamp-3" : "lineclamp-12";?>">
											<?=($obParser->html_cut($arItem['text'], $arResult['TEXT_LENGTH']));?>
										</div>
									</div>
								<?endif;?>

								<?if($bImage):?>
									<div class="vk-item__image ui-card__image--ratio-16-9 ui-card__image mt mt--auto">
										<img class="ui-card__img img<?=!$bBordered && !$bFon ? ' image-rounded-x' : '';?>" src="<?=htmlspecialcharsbx($arItem['LINK'])?>" alt="">
									</div>
								<?endif;?>
							</div>
						</div>
					<?endforeach;?>
	<?if (!$arParams['IS_AJAX']):?>
		<?if($bMaxWidthWrap):?>
			</div>
		<?endif;?>
		</div>
	<?endif;?>
<?if (!$arParams['IS_AJAX']):?>
	</div>
<?endif;?>
