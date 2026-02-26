<?php

use Bitrix\Main\Loader;
use Bitrix\Main\EventManager;

@include_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/wsrubi.smtp/classes/general/wsrubismtp.php");
\Bitrix\Main\Loader::includeModule("axi.engine");

/**
 * Подключаем реализацию почтовых событий
 */
$gcvMailFile = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/gcv_mail.php';
if (is_file($gcvMailFile)) {
    require_once $gcvMailFile;
} else {
    // Файл не найден — ничего не делаем, чтобы не ломать сайт
    // Можно включить лог при желании:
    // @file_put_contents($_SERVER['DOCUMENT_ROOT'].'/local/log/gcv_mail_init.log', date('c')." gcv_mail.php not found\n", FILE_APPEND);
}

/**
 * Подписки на события sale
 */
if (Loader::includeModule('sale')) {
    $em = EventManager::getInstance();

    // 1) Новый заказ (у тебя в обработчике стоит проверка IS_NEW=Y)
    $em->addEventHandler(
        'sale',
        'OnSaleOrderSaved',
        ['\\Gcv\\Mail\\OrderMail', 'onSaleOrderSaved']
    );

    // 2) Изменение статуса заказа (без фильтра статусов)
    // Событие: sale:OnSaleStatusOrder
    // Передаёт: ($orderId, $statusId)
    $em->addEventHandler(
        'sale',
        'OnSaleStatusOrder',
        ['\\Gcv\\Mail\\OrderMail', 'onSaleStatusOrder']
    );
}