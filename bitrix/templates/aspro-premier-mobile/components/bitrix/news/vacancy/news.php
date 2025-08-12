<?

use Bitrix\Main\Localization\Loc;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);

$arItemFilter = TSolution::GetIBlockAllElementsFilter($arParams);
$itemsCnt = TSolution\Cache::CIblockElement_GetList(
	[
		"CACHE" => [
			"TAG" => TSolution\Cache::GetIBlockCacheTag($arParams["IBLOCK_ID"])
		]
	], 
	$arItemFilter, 
	[]
);

$arExtensions = [];
?>

<?$this->SetViewTarget('more_text_title');?>
	<?if ($arParams['USE_RSS'] !== 'N'):?>
		<?TSolution\Functions::showHeadingIcons([
			'CONTENT' => TSolution\Functions::ShowRSSIcon([
				'INNER_CLASS' => 'item-action__inner item-action__inner--sm',
				'URL' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['rss'],
				'RETURN' => true,
			]),
		])?>
	<?endif;?>
<?$this->EndViewTarget();?>

<div class="flexbox gap gap--48">
	<?/* intro text */?>
	<?ob_start();?>
		<?$APPLICATION->IncludeComponent('bitrix:main.include', '', [
			'AREA_FILE_SHOW' => 'page',
			'AREA_FILE_SUFFIX' => 'inc',
			'EDIT_TEMPLATE' => ''
		]);?>
	<?$html = ob_get_clean();?>
	<?if (trim($html)):?>
		<div class="text_before_items"><?=$html;?></div>
	<?endif;?>
	<?/* */?>

	<?/* iblock picture */?>
	<?$pictureID = CIBlock::getArrayByID($arParams['IBLOCK_ID'], 'PICTURE');?>
	<?if ($pictureID && ($pictureSrc = CFile::GetPath($pictureID))):?>
		<div class="ui-card">
			<div class="ui-card__image ui-card__image--ratio-vacancy">
				<img src="<?=$pictureSrc;?>" class="ui-card__img img image-rounded-x" alt="" title="" loading="lazy" decoding="async" >
			</div>
		</div>
		<?$arExtensions[] = 'ui-card';?>
	<?endif;?>
	<?/* */?>
	
	<?/* top vacancy block */?>
	<?if ($arParams["SHOW_TOP_VACANCY_BLOCK"] === "Y"):?>
		<?$bCallbackForm = $arParams['FORM'] === 'Y'?>
		<?ob_start();?>
			<?$APPLICATION->IncludeFile(
				SITE_DIR."include/vacancy_page/contact_title.php",
				[],
				[
					"MODE" => "text", 
					"NAME" => Loc::getMessage('CONTACT_TITLE'), 
					"TEMPLATE" => "include_area.php", 
				]
			);?>
		<?$htmlTitle = trim(ob_get_clean());?>

		<?ob_start();?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/vacancy_page/contact_person.php", [], [
				"MODE" => "text", 
				"NAME" => Loc::getMessage('CONTACT_PERSON'), 
				"TEMPLATE" => "include_area.php", 
			]);?>
		<?$htmlPerson = trim(ob_get_clean());?>

		<?ob_start();?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/vacancy_page/contact_phone.php", [], [
				"MODE" => "text", 
				"NAME" => Loc::getMessage('CONTACT_PHONE'), 
				"TEMPLATE" => "include_area.php", 
			]);?>
		<?$htmlPhone = trim(ob_get_clean());?>

		<?ob_start();?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/vacancy_page/contact_email.php", [], [
				"MODE" => "text", 
				"NAME" => Loc::getMessage('CONTACT_EMAIL'), 
				"TEMPLATE" => "include_area.php", 
			]);?>
		<?$htmlEmail = trim(ob_get_clean());?>
		
		<?if ($htmlTitle || $htmlPerson || $htmlPhone || $htmlEmail || $bCallbackForm):?>
			<div class="reviews-info p p--32  bordered outer-rounded-x">
				<div class="reviews-info__top">
					<div class="reviews-info__line line-block line-block--align-flex-start line-block--justify-between line-block--gap line-block--gap-32">
						<div class="reviews-info__col">
							<div class="line-block line-block--align-flex-start line-block--column line-block--gap line-block--gap-32">
								<?if ($htmlTitle):?>
									<div class="font_18 fw-500 switcher-title"><?=$htmlTitle;?></div>
								<?endif;?>
								
								<div class="line-block line-block--col-gap line-block--col-gap-48 line-block--row-gap line-block--row-gap-12 line-block--flex-wrap">
									<?if ($htmlPerson):?>
										<div class="line-block line-block--align-flex-start line-block--column line-block--gap line-block--gap-4">
											<div class="font_13 secondary-color"><?=GetMessage('CONTACT_PERSON');?></div>
											<div class="font_15 color_dark"><?=$htmlPerson;?></div>
										</div>
									<?endif;?>
									
									<?if ($htmlPhone):?>
										<div class="line-block line-block--align-flex-start line-block--column line-block--gap line-block--gap-4">
											<div class="font_13 secondary-color"><?=GetMessage('CONTACT_PHONE');?></div>
											<div class="font_15"><?=$htmlPhone;?></div>
										</div>
									<?endif;?>
									
									<?if ($htmlEmail):?>
										<div class="line-block line-block--align-flex-start line-block--column line-block--gap line-block--gap-4">
											<div class="font_13 secondary-color"><?=GetMessage('CONTACT_EMAIL');?></div>
											<div class="font_15"><?=$htmlEmail;?></div>
										</div>
									<?endif;?>
								</div>
							</div>
						</div>

						<?if ($bCallbackForm):?>
							<div class="reviews-info__col">
								<div class="reviews-info__btn-wrapper order-info-btns">
									<div>
										<button class="btn btn-default btn-lg animate-load" 
											data-event="jqm" 
											data-name="resume" 
											data-param-id="<?=$arParams["FORM_ID"] ?: TSolution::getFormID(TSolution::partnerName.'_'.TSolution::solutionName.'_resume');?>"
										><?=$arParams["FORM_BUTTON_TITLE"] ?: GetMessage('FORM_BUTTON_TITLE');?></button>
									</div>
								</div>
							</div>
						<?endif;?>
					</div>
				</div>
			</div>
		<?endif;?>
	<?endif;?>
	<?/* */?>

	<?/* preview info */?>
	<?if ($arParams['SHOW_SECTION_PREVIEW_DESCRIPTION'] === 'Y'):?>
		<?ob_start();?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/vacancy_page/contact_detail.php", [], [ 
				"MODE" => "text", 
				"NAME" => Loc::getMessage('CONTACT_DETAIL'), 
				"TEMPLATE" => "include_area.php", 
			]);?>
		<?$htmlDetail = trim(ob_get_clean());?>
		<?if ($htmlDetail):?>
			<div class="no-margin-p"><?=$htmlDetail;?></div>
		<?endif;?>
	<?endif;?>
	<?/* */?>

	<?/* sections */?>
	<?if (!$itemsCnt):?>
		<div class="alert alert-warning"><?=GetMessage("SECTION_EMPTY");?></div>
	<?else:?>
		<?$isAjax = (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == "xmlhttprequest") 
			|| strtolower($_REQUEST['ajax']) == 'y';?>
		<?if ($isAjax) $APPLICATION->RestartBuffer();?>

		<?/* section elements */?>
		<?$sViewElementsTemplate = $arParams["SECTION_ELEMENTS_TYPE_VIEW"];?>
		<?@include_once('page_blocks/'.$sViewElementsTemplate.'.php');?>
		<?/* */?>

		<?if ($isAjax) die();?>
	<?endif;?>
	<?/* */?>
</div>

<?if ($arExtensions) TSolution\Extensions::init($arExtensions);?>