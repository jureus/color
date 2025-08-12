<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

global $arTheme, $bigBannersIndexClass; // global array for order blocks

$mainpage = Aspro\Premier\Mainpage\Desktop::getInstance();
$arMainPageOrder = $mainpage->getOrder();

if ($arMainPageOrder && is_array($arMainPageOrder)) {
    $bActiveTheme = ($arTheme['THEME_SWITCHER']['VALUE'] == 'Y');
    $indexType = $mainpage->getIndexType();
    $indexPageOptions = $arTheme['INDEX_TYPE']['SUB_PARAMS'][$indexType];

    foreach ($arMainPageOrder as $key => $optionCode) {
        $bShowBlock = ($bActiveTheme || ($indexPageOptions[$optionCode]['VALUE'] != 'N'));
        $bBlockIndexClass = ($indexPageOptions[$optionCode]['VALUE'] == 'Y' ? '' : 'hidden');

        if ($optionCode === 'BIG_BANNER_INDEX') {
            $bigBannersIndexClass = $bBlockIndexClass;
        }

        $currentBlockOptions = $indexPageOptions[$optionCode]['INDEX_BLOCK_OPTIONS'];
        $indexBlockClasses = TSolution::getIndexBlockClasses($currentBlockOptions);

        $strTemplateName = $arTheme['TEMPLATE_PARAMS'][$indexType][$indexType.'_'.$optionCode.'_TEMPLATE']['VALUE'];
        $subtype = strtolower($optionCode);

        $bAjaxBlock = ($currentBlockOptions['AJAX']['ENABLE'] === 'Y' && $currentBlockOptions['AJAX']['FILE_PATH']);
        $ajaxPath = $bAjaxBlock ? str_replace('//', '/', SITE_DIR.$currentBlockOptions['AJAX']['FILE_PATH'].'/'.$subtype.'/'.$strTemplateName.'.php') : '';

        if ($bShowBlock) {
            $orderIndex = ++$key;
            ?>
            <div class="drag-block container <?=$optionCode;?> <?=$bBlockIndexClass;?>"
                data-class="<?=$subtype;?>_drag"
                data-order="<?=$orderIndex;?>"
                style="--order-index: <?=$orderIndex;?>"
                >
                <div class="<?=$indexBlockClasses;?> " <?=$ajaxPath ? 'data-file="'.$ajaxPath.'"' : '';?>>
                    <?=TSolution::ShowPageType('mainpage', $subtype, $strTemplateName, true);?>
                </div>
            </div>
            <?php
        }
    }
}
