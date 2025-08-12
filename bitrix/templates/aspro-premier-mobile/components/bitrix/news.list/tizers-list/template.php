<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

$this->setFrameMode(true);

if ($arResult['ITEMS']) {
	$templateData['ITEMS'] = true;
	$templateData['VIEW_TYPE'] = $arParams['VIEW_TYPE'];
	$templateData['TEMPLATE_FOLDER'] = $this->__folder;

	$bMaxWidthWrap = empty($arParams['MAXWIDTH_WRAP']) || $arParams['MAXWIDTH_WRAP'] !== 'N';
	$bMobileScrolled = empty($arParams['MOBILE_SCROLLED']) || $arParams['MOBILE_SCROLLED'] != false;
	?>
	<div class="tizers-list">
		<?if ($bMaxWidthWrap):?>
			<div class="maxwidth-theme">
		<?endif;?>

		<?
		// check that current value of type is available in result_modifier.php
		include 'types/'.$arParams['VIEW_TYPE'].'.php';
		?>
	
		<?if ($bMaxWidthWrap):?>
			</div>
		<?endif;?>
	</div>
	<?
}
