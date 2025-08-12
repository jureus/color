<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

global $arTheme, $bigBannersIndexClass; // global array for order blocks

$mainpage = Aspro\Premier\Mainpage\Mobile::getInstance();
$arMainPageOrder = $mainpage->getOrder();

if ($arMainPageOrder && is_array($arMainPageOrder)) {
    $bActiveTheme = TSolution::getFrontParametrValue('THEME_SWITCHER') === 'Y';
    $indexType = $mainpage->getIndexType();
    $indexPageOptions = $arTheme['SHOW_MOBILE_INDEX_TYPE']['DEPENDENT_PARAMS']['MOBILE_INDEX_TYPE']['SUB_PARAMS'][$indexType];

    foreach ($arMainPageOrder as $key => $optionCode) {
        $bShowBlock = ($bActiveTheme || ($indexPageOptions[$optionCode]['VALUE'] != 'N'));
        $bBlockIndexClass = ($indexPageOptions[$optionCode]['VALUE'] == 'Y' ? '' : 'hidden');

        if ($optionCode === 'MOBILE_BIG_BANNER_INDEX') {
            $bigBannersIndexClass = $bBlockIndexClass;
        }

        $currentBlockOptions = $indexPageOptions[$optionCode]['INDEX_BLOCK_OPTIONS'];
        $indexBlockClasses = TSolution::getIndexBlockClasses($currentBlockOptions);

        $strTemplateName = $arTheme['TEMPLATE_PARAMS'][$indexType][$indexType.'_'.$optionCode.'_TEMPLATE']['VALUE'];
        $subtype = strtolower($optionCode);
        $subtypeRealFolder = str_replace('mobile_', '', $subtype);

        $bAjaxBlock = ($currentBlockOptions['AJAX']['ENABLE'] === 'Y' && $currentBlockOptions['AJAX']['FILE_PATH']);
        $ajaxPath = $bAjaxBlock ? str_replace('//', '/', SITE_DIR.$currentBlockOptions['AJAX']['FILE_PATH'].'/'.$subtypeRealFolder.'/'.$strTemplateName.'.php') : '';

        if ($bShowBlock) {
            $orderIndex = ++$key;
            ?>
            <div class="drag-block container <?=$optionCode;?> <?=$bBlockIndexClass;?>"
                data-class="<?=$subtypeRealFolder;?>_drag"
                data-order="<?=$orderIndex;?>"
                style="--order-index: <?=$orderIndex;?>"
                >
                <div class="<?=$indexBlockClasses;?> index-block--mobile" <?=$ajaxPath ? 'data-file="'.$ajaxPath.'"' : '';?>>
                    <?=TSolution::ShowPageType('mainpage', $subtypeRealFolder, $strTemplateName, true);?>
                </div>
            </div>
            <?php
        }
    }
}
