<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$countElements = $arParams['ELEMENT_IN_ROW'] ?? 3;
$gridClass = \TSolution\Functions::getGridClassByCount(['992', '1200'], $countElements);
$imageClass = $countElements > 2 ? 'skeleton-item--image' : 'skeleton-item--image-horizontal';
?>
<div class="grid-list <?=$gridClass?> mobile-scrolled mobile-scrolled--items-2 mobile-offset">
    <?foreach (range(1,$countElements) as $value):?>
        <div class="">
            <div class="skeleton-item <?=$imageClass?> image-rounded-x"></div>
            <div class="skeleton-item skeleton-item--subtitle mt mt--16 rounded-x"></div>
            <div class="skeleton-item skeleton-item--title mt mt--6 rounded-x"></div>
        </div>
    <?endforeach;?>
</div>