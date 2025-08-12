<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$countElements = $arParams['ELEMENT_IN_ROW'] ?? 3;
$gridClass = \TSolution\Functions::getGridClassByCount(['992', '1200'], $countElements);
$imageClass = $countElements > 2 ? 'skeleton-item--image' : 'skeleton-item--image-horizontal';
?>
<div class="grid-list <?=$gridClass?> mobile-scrolled mobile-scrolled--items-2 mobile-offset">
    <?foreach (range(1,$countElements) as $value):?>
        <div class="relative">
            <div class="skeleton-item <?=$imageClass?> image-rounded-x"></div>
            <div class="absolute-link flexbox mb mb--20 mi mi--20">
                <div class="skeleton-item skeleton-item--subtitle skeleton-item--white mt mt--auto rounded-x"></div>
                <div class="skeleton-item skeleton-item--title skeleton-item--white mt mt--8 rounded-x"></div>
            </div>
        </div>
    <?endforeach;?>
</div>