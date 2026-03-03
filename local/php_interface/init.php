<?php

use Bitrix\Main\Loader;
use Bitrix\Main\EventManager;
use Bitrix\Sale;
use Bitrix\Main\Diag\Debug;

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

Loader::includeModule('main');
Loader::includeModule('sale');

final class GcvEmailFallback
{
    public static function getBaseDomain(): string
    {
        $host = (string)($_SERVER['SERVER_NAME'] ?? $_SERVER['HTTP_HOST'] ?? '');
        $host = preg_replace('~:\d+$~', '', $host);
        $host = strtolower(trim($host));

        $parts = array_values(array_filter(explode('.', $host)));
        if (count($parts) >= 2) {
            return $parts[count($parts) - 2] . '.' . $parts[count($parts) - 1];
        }

        return $host ?: 'example.com';
    }

    public static function buildEmail(string $phoneOrAny): string
    {
        $digits = preg_replace('~\D+~', '', $phoneOrAny);
        $digits = is_string($digits) ? $digits : '';

        if (strlen($digits) >= 6) {
            $local = 'noemail-' . $digits; // буквы + цифры
        } else {
            $local = 'noemail-order-' . bin2hex(random_bytes(6)) . '-' . time();
        }

        if (strlen($local) > 64) {
            $local = substr($local, 0, 64);
        }

        return $local . '@' . self::getBaseDomain();
    }

    public static function isValidEmail(string $email): bool
    {
        return (bool)preg_match('~^[^@\s]+@[^@\s]+\.[^@\s]+$~', $email);
    }
}

final class GcvUserEmailAutofill
{
    public static function onBeforeUserRegister(array &$arFields): bool
    {
        self::normalize($arFields);
        return true;
    }

    public static function onBeforeUserAdd(array &$arFields): bool
    {
        self::normalize($arFields);
        return true;
    }

    private static function normalize(array &$arFields): void
    {
        try {
            $email = trim((string)($arFields['EMAIL'] ?? ''));

            if (!GcvEmailFallback::isValidEmail($email)) {
                $phone = (string)($arFields['PERSONAL_PHONE'] ?? $arFields['WORK_PHONE'] ?? '');
                $arFields['EMAIL'] = GcvEmailFallback::buildEmail($phone);
            }

            $arFields['LOGIN'] = (string)$arFields['EMAIL'];
        } catch (\Throwable $e) {
            Debug::writeToFile($e->getMessage(), "GcvUserEmailAutofill", "/bitrix/logs/gcv_user_email_autofill.log");
        }
    }
}

final class GcvOrderEmailAutofill
{
    public static function onSaleOrderBeforeSaved(\Bitrix\Main\Event $event): void
    {
        try {
            $order = $event->getParameter("ENTITY");
            if (!$order instanceof Sale\Order) {
                return;
            }

            $props = $order->getPropertyCollection();
            if (!$props) {
                return;
            }

            $emailProp = $props->getUserEmail();
            if (!$emailProp) {
                return;
            }

            $email = trim((string)$emailProp->getValue());
            if (GcvEmailFallback::isValidEmail($email)) {
                return;
            }

            $phoneProp = $props->getPhone();
            $phone = $phoneProp ? (string)$phoneProp->getValue() : '';
            $emailProp->setValue(GcvEmailFallback::buildEmail($phone));
        } catch (\Throwable $e) {
            Debug::writeToFile($e->getMessage(), "GcvOrderEmailAutofill", "/bitrix/logs/gcv_order_email_autofill.log");
        }
    }
}

AddEventHandler('main', 'OnBeforeUserRegister', [GcvUserEmailAutofill::class, 'onBeforeUserRegister']);
AddEventHandler('main', 'OnBeforeUserAdd', [GcvUserEmailAutofill::class, 'onBeforeUserAdd']);

EventManager::getInstance()->addEventHandler(
    'sale',
    'OnSaleOrderBeforeSaved',
    [GcvOrderEmailAutofill::class, 'onSaleOrderBeforeSaved']
);