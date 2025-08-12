<?php

/**
 * @var $param_id - parameter code
 * @var $arGadgetParam - parameter settings
 */

use Aspro\Analyticsorder\Filter;
use Aspro\Analyticsorder\Widget;

?>

<?php
$oFilter = new CAdminFilter(
    'tbl_sale_order_'.Widget::normalizeId($gdid).'_filter',
    $arGadgetParam['VALUES']
);

$oFilter->SetDefaultRows($arGadgetParam['DEFAULT']);
$oFilter->Begin();
?>

<?$inputs = new Filter\General([
    'fields' => $arGadgetParam['VALUES'],
    'values' => $arGadgetParam['VALUE'] ?? [],
]); ?>

<?$inputs->show(); ?>

<?php
$oFilter->Buttons();
$oFilter->End();
?>
