<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}

// show tabs block
$countTab = 0;
$arUnset = [];
foreach ($arEpilogBlocks->tabs as $tabCode => $path) {
    include $path;
    $bShowVar = 'bShow_'.$tabCode;

    if (isset($$bShowVar) && $$bShowVar) {
        ++$countTab;
    } else {
        $arUnset[] = $tabCode;
    }
}

foreach ($arUnset as $code) {
    unset($arEpilogBlocks->tabs[$code]);
}
?>
<?if ($countTab):?>
    <div class="detail-block ordered-block tabs-block">
        <?if ($countTab > 1):?>
            <div class="tabs tabs--in-section tabs-history arrow_scroll">
                <ul class="nav nav-tabs">
                    <?$iTab = 0; ?>
                    <?foreach ($arEpilogBlocks->tabs as $tabCode => $path):?>
						<?$upperTabCode = mb_strtoupper($tabCode);
						$tabClassList = [''];
						if (!($iTab++)) {
							$tabClassList[] = 'active';
						}
						if ($tabCode === 'char' && !$templateData['VISIBLE_PROPS_BLOCK']) {
							$tabClassList[] = 'hidden';
						}
						$tabClassList = TSolution\Utils::implodeClasses($tabClassList);
						?>
						<li class="<?!($iTab++) ? 'active' : '';?><?=$tabClassList?>"><a href="#<?=$tabCode; ?>" data-toggle="tab"><?=$arParams['~T_'.$upperTabCode] ?? $customBlocks->items[$tabCode]['name'] ?: $tabCode; ?></a></li>
					<?endforeach;?>
                </ul>
            </div>
        <?endif; ?>
        <div class="tab-content<?= $iTab < 2 ? ' not_tabs' : ''; ?>">
            <?$iTab = 0; ?>
            <?foreach ($arEpilogBlocks->tabs as $tabCode => $path):?>
                <?include $path; ?>
            <?endforeach; ?>
        </div>
    </div>
<?endif; ?>
