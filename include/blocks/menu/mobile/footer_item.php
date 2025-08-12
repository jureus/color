<?
use Bitrix\Main\Localization\Loc;
use CPremier as Solution;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<?if ($arOptions['WRAPPER']):?>
<div class="<?=$arOptions['WRAPPER']?>">
<?endif;?>

    <?if ($arOptions['TITLE']):?>
        <div class="<?=$arOptions['TITLE_CLASS'];?>">
            <?=$arOptions['TITLE']?>
        </div>
    <?endif?>

    <div <?=$arOptions['CLASS'] ? 'class="'.$arOptions['CLASS'].'"' : '';?>>
        <?if ($arOptions['SVG_NAME'] && $arOptions['SHOW_SVG']):?>
            <span class="icon-block__icon icon-block__icon--top banner-light-icon-fill menu-light-icon-fill">
                <?=$arOptions['ICON'];?>
            </span>
        <?endif;?>

        <div
        <?=$arOptions['CONTENT_WRAPPER_CLASS'] ? ' class="'.$arOptions['CONTENT_WRAPPER_CLASS'].'"' : '';?>
        >
            <?=$arOptions['CONTENT'];?>
        </div>
    </div>

<?if ($arOptions['WRAPPER']):?>
</div>
<?endif;?>