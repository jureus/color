<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

// options from TSolution\Functions::showBlockHtml
$arOptions = $arConfig['PARAMS'];
$arPhones = $arOptions['PHONES'];

if (!$arPhones) return;
?>
<div class="contact-property__label font_13 secondary-color">
	<?=$arOptions['LABEL']?>
</div>

<div <?=strlen($arOptions['WRAPPER_CLASS_LIST']) ? 'class="'.$arOptions['WRAPPER_CLASS_LIST'].'"' : '';?>>
	<?foreach ($arPhones as $arItem):?>
		<div class="contact-property__value font_15<?=$arItem['WRAPPER_CLASS_LIST']?>" itemprop="telephone">
			<a class="dark_link" href="<?=$arItem['HREF']?>"<?=(strlen($arItem['DESCRIPTION']) ? ' title="'.htmlspecialcharsbx($arItem['DESCRIPTION']).'"' : '')?>><?=$arItem['PHONE']?></a>
		</div>
	<?endforeach;?>
</div>