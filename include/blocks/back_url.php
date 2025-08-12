<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();?>
<?//$arOptions from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<a class="back-url no-decoration stroke-dark-light-block" href="<?=$arOptions["URL"]?>">
    <span class="back-url-icon">
        <?=\TSolution::showSpriteIconSvg( SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#left-16-17', ' arrow-all__item-arrow', ['WIDTH' => 16, 'HEIGHT' => 17]);?>
    </span>
    <span class="back-url-text font_14"><?=$arOptions['TEXT']?></span>
</a>