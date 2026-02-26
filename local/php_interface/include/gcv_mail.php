<?php

namespace Gcv\Mail;

use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Bitrix\Sale;
use Bitrix\Main\Mail\Event as MailEvent;

class OrderMail
{
    private const ENABLE_AUTO_SEND = true; // на прод держим false до финала

    public const EVENT_NEW_ORDER       = 'GCV_SALE_NEW_ORDER';
    public const EVENT_STATUS_CHANGED  = 'GCV_SALE_STATUS_CHANGED';

    /**
     * Универсальный хук: работает и для "новый заказ", и для "смена статуса",
     * даже если OnSaleStatusOrder не вызывается на проекте.
     */
    public static function onSaleOrderSaved(\Bitrix\Main\Event $event): void
    {
        try {
            $params = $event->getParameters();

            /** @var Sale\Order|null $order */
            $order = $params['ENTITY'] ?? null;
            $isNew = (bool)($params['IS_NEW'] ?? false);

            if (!$order) {
                return;
            }

            if (!Loader::includeModule('sale')) {
                return;
            }

            $email = self::getOrderEmail($order);
            if (!$email) {
                return;
            }

            if (!self::ENABLE_AUTO_SEND) {
                return;
            }

            // 1) Новый заказ
            if ($isNew) {
                self::sendNewOrderEmail((int)$order->getId(), $email, false);
                return;
            }

            // 2) Изменение статуса (старое значение Bitrix кладёт в VALUES)
            $oldValues = (array)($params['VALUES'] ?? []);
            $oldStatus = trim((string)($oldValues['STATUS_ID'] ?? ''));
            $newStatus = trim((string)$order->getField('STATUS_ID'));

            if ($oldStatus === '' || $newStatus === '' || $oldStatus === $newStatus) {
                return;
            }

            // Статусы пока НЕ фильтруем — шлём на любой реальный переход
            self::sendStatusChangedEmail((int)$order->getId(), $email, $newStatus, false);
        } catch (\Throwable $e) {
            // @file_put_contents($_SERVER['DOCUMENT_ROOT'].'/local/log/gcv_mail_error.log', date('c')." onSaleOrderSaved: ".$e->getMessage()."\n", FILE_APPEND);
        }
    }

    public static function sendNewOrderEmail(int $orderId, string $toEmail, bool $forceToEmail = true): array
    {
        if ($orderId <= 0) {
            return ['ok' => false, 'message' => 'Укажи корректный ID заказа (>0)'];
        }

        if (!Loader::includeModule('sale')) {
            return ['ok' => false, 'message' => 'Модуль sale не подключен'];
        }

        $order = Sale\Order::load($orderId);
        if (!$order) {
            return ['ok' => false, 'message' => 'Заказ не найден: ' . $orderId];
        }

        // ВАЖНО: SITE_ID берём из заказа, а не из контекста (в админке часто получается "ru")
        $siteId = (string)$order->getSiteId();
        if ($siteId === '') {
            $siteId = 's1';
        }

        $orderEmail = self::getOrderEmail($order);
        $emailTo = $forceToEmail ? $toEmail : ($orderEmail ?: $toEmail);

        if (!filter_var($emailTo, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Некорректный email: ' . $emailTo];
        }

        $fields = self::buildFields($order, $emailTo);

        $result = MailEvent::send([
            'EVENT_NAME' => self::EVENT_NEW_ORDER,
            'LID'        => $siteId,
            'C_FIELDS'   => $fields,
        ]);

        $logLine = date('c') . ' EVENT=' . self::EVENT_NEW_ORDER .
            ' ORDER_ID=' . $orderId .
            ' EMAIL_TO=' . $emailTo .
            ' SITE_ID=' . $siteId .
            ' RESULT_TYPE=' . (is_object($result) ? get_class($result) : gettype($result));

        if (is_object($result) && method_exists($result, 'isSuccess')) {
            $logLine .= ' SUCCESS=' . ($result->isSuccess() ? 'Y' : 'N');
            if (!$result->isSuccess() && method_exists($result, 'getErrorMessages')) {
                $logLine .= ' ERRORS=' . implode('|', (array)$result->getErrorMessages());
            }
        }

        $logLine .= "\n";
        @file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/local/log/gcv_mail_test.log', $logLine, FILE_APPEND);

        if (is_object($result) && method_exists($result, 'isSuccess')) {
            if ($result->isSuccess()) {
                return ['ok' => true, 'message' => 'Отправлено (в очередь Bitrix)', 'fields' => $fields];
            }
            return ['ok' => false, 'message' => 'Ошибка отправки: ' . implode('; ', (array)$result->getErrorMessages()), 'fields' => $fields];
        }

        if ($result) {
            return ['ok' => true, 'message' => 'Отправлено (bool result)', 'fields' => $fields];
        }

        return ['ok' => false, 'message' => 'Не удалось отправить (unknown result)', 'fields' => $fields];
    }

    /**
     * Генерация HTML предпросмотра NEW ORDER:
     * берём HTML из почтового шаблона, подставляем макросы и сохраняем в /upload/mail_preview/.
     *
     * @return array{ok:bool,message:string,url?:string,path?:string,fields?:array}
     */
    public static function buildNewOrderHtmlPreview(int $orderId, string $toEmail): array
    {
        if ($orderId <= 0) {
            return ['ok' => false, 'message' => 'Укажи корректный ID заказа (>0)'];
        }

        if (!Loader::includeModule('sale')) {
            return ['ok' => false, 'message' => 'Модуль sale не подключен'];
        }

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Некорректный email: ' . $toEmail];
        }

        $order = Sale\Order::load($orderId);
        if (!$order) {
            return ['ok' => false, 'message' => 'Заказ не найден: ' . $orderId];
        }

        // ВАЖНО: SITE_ID берём из заказа
        $siteId = (string)$order->getSiteId();
        if ($siteId === '') {
            $siteId = 's1';
        }

        $fields = self::buildFields($order, $toEmail);

        $templateHtml = self::getMailTemplateMessageHtml(self::EVENT_NEW_ORDER, $siteId);
        if ($templateHtml === '') {
            return ['ok' => false, 'message' => 'Не найден HTML шаблон для события ' . self::EVENT_NEW_ORDER . ' и сайта ' . $siteId];
        }

        $rendered = self::renderTemplateByFields($templateHtml, $fields);

        $save = self::savePreviewHtml($rendered, self::EVENT_NEW_ORDER, $orderId);
        if (!$save['ok']) {
            return $save;
        }

        return [
            'ok' => true,
            'message' => 'HTML сохранён',
            'url' => $save['url'],
            'path' => $save['path'],
            'fields' => $fields,
        ];
    }


    /**
     * Генерация HTML предпросмотра STATUS CHANGED:
     *
     * @return array{ok:bool,message:string,url?:string,path?:string,fields?:array}
     */
    public static function buildStatusChangedHtmlPreview(int $orderId, string $toEmail, string $statusId): array
    {
        $statusId = trim($statusId);

        if ($orderId <= 0) {
            return ['ok' => false, 'message' => 'Укажи корректный ID заказа (>0)'];
        }

        if ($statusId === '') {
            return ['ok' => false, 'message' => 'Укажи STATUS_ID (например P или F)'];
        }

        if (!Loader::includeModule('sale')) {
            return ['ok' => false, 'message' => 'Модуль sale не подключен'];
        }

        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Некорректный email: ' . $toEmail];
        }

        $order = Sale\Order::load($orderId);
        if (!$order) {
            return ['ok' => false, 'message' => 'Заказ не найден: ' . $orderId];
        }

        // ВАЖНО: SITE_ID берём из заказа
        $siteId = (string)$order->getSiteId();
        if ($siteId === '') {
            $siteId = 's1';
        }

        $fields = self::buildStatusChangedFields($order, $toEmail, $statusId, new DateTime());

        $templateHtml = self::getMailTemplateMessageHtml(self::EVENT_STATUS_CHANGED, $siteId);
        if ($templateHtml === '') {
            return ['ok' => false, 'message' => 'Не найден HTML шаблон для события ' . self::EVENT_STATUS_CHANGED . ' и сайта ' . $siteId];
        }

        $rendered = self::renderTemplateByFields($templateHtml, $fields);

        $save = self::savePreviewHtml($rendered, self::EVENT_STATUS_CHANGED, $orderId);
        if (!$save['ok']) {
            return $save;
        }

        return [
            'ok' => true,
            'message' => 'HTML сохранён',
            'url' => $save['url'],
            'path' => $save['path'],
            'fields' => $fields,
        ];
    }

    /**
     * Собираем все макросы под письмо NEW ORDER (эталон).
     */
    private static function buildFields(Sale\Order $order, string $emailTo): array
    {
        $serverName = (string)\Bitrix\Main\Config\Option::get('main', 'server_name', $_SERVER['SERVER_NAME'] ?? '');

        $siteId = self::getShopSiteId();
        $siteName = (string)\Bitrix\Main\Config\Option::get('main', 'site_name', 'Сайт');
        try {
            $rsSite = \CSite::GetByID($siteId);
            if ($arSite = $rsSite->Fetch()) {
                if (!empty($arSite['SITE_NAME'])) {
                    $siteName = (string)$arSite['SITE_NAME'];
                }
            }
        } catch (\Throwable $e) {
        }

        $orderId = (int)$order->getId();
        $accountNumber = (string)$order->getField('ACCOUNT_NUMBER');

        /** @var DateTime|null $dateInsert */
        $dateInsert = $order->getDateInsert();
        $orderDate = $dateInsert instanceof DateTime ? $dateInsert->toString() : date('d.m.Y H:i:s');

        $statusText = self::getOrderStatusText((string)$order->getField('STATUS_ID'));
        $paymentText = self::getPaymentStatusText($order);

        [$deliveryName, $pickupAddress] = self::getDeliveryAndPickup($order);

        $customerName = trim((string)$order->getField('USER_NAME'));
        $customerPhone = '';
        $props = $order->getPropertyCollection();
        if ($props) {
            $phoneProp = $props->getPhone();
            if ($phoneProp) {
                $customerPhone = (string)$phoneProp->getValue();
            }
            $payerName = $props->getPayerName();
            if ($payerName && !$customerName) {
                $customerName = (string)$payerName->getValue();
            }
        }
        if (!$customerName) {
            $customerName = 'Покупатель';
        }

        $totalSum = self::formatMoney((float)$order->getPrice(), (string)$order->getCurrency());

        $itemsTableHtml = self::buildItemsTableHtml($order);
        $itemsCardsHtml = self::buildItemsCardsHtml($order);
        $itemsCardsHtml = self::appendDeliveryRowToItemsCardsHtml($order, $itemsCardsHtml);
        $itemsTableHtml = self::appendDeliveryRowToItemsTableHtml($order, $itemsTableHtml);
        $deliveryBlockHtml = self::buildDeliveryBlockHtml($order);

        $followUrl = 'https://' . $serverName . '/personal/orders/';

        $pickupAddressForLine = trim((string)$pickupAddress);
        if ($pickupAddressForLine !== '') {
            $pickupAddressForLine = 'Адрес: <b>' . htmlspecialcharsbx($pickupAddressForLine) . '</b>';
        } else {
            $pickupAddressForLine = '';
        }

        // LOGO_HTML — единый источник, чтобы не плодить дубли в шаблонах
        $logoHtml = self::getLogoHtml();

        // SITE_URL — канонический, без "https://https://"
        $siteUrl = self::getCanonicalSiteUrl();

        return [
            'SITE_NAME'            => $siteName,
            'SERVER_NAME'          => $serverName,
            'SITE_URL'             => $siteUrl,
            'LOGO_HTML'            => $logoHtml,

            'EMAIL_TO'             => $emailTo,
            'SALE_EMAIL'           => (string)\Bitrix\Main\Config\Option::get('sale', 'order_email', ''),
            'BCC'                  => '',

            'ORDER_ID'             => (string)$orderId,
            'ORDER_ACCOUNT_NUMBER' => $accountNumber ?: (string)$orderId,
            'ORDER_DATE'           => $orderDate,

            'ORDER_STATUS'         => $statusText,
            'PAYMENT_STATUS'       => $paymentText,
            'DELIVERY_NAME'        => $deliveryName ?: 'Не указано',
            'PICKUP_ADDRESS'       => $pickupAddressForLine,

            'CUSTOMER_NAME'        => htmlspecialcharsbx($customerName),
            'CUSTOMER_FIRSTNAME'   => htmlspecialcharsbx(self::extractFirstName($customerName)),
            'CUSTOMER_PHONE'       => htmlspecialcharsbx($customerPhone),

            'TOTAL_SUM'                => $totalSum,
            'ITEMS_HTML'               => $itemsTableHtml,
            'ORDER_ITEMS_CARDS_HTML'   => $itemsCardsHtml,
            'DELIVERY_BLOCK_HTML'      => $deliveryBlockHtml,
            'FOLLOW_URL'               => $followUrl,

            'ORDER_URL'            => '',
        ];
    }

    /**
     * Поля для письма "Статус заказа изменён".
     */
    private static function buildStatusChangedFields(Sale\Order $order, string $emailTo, string $statusId, DateTime $changedAt): array
    {
        $serverName = (string)\Bitrix\Main\Config\Option::get('main', 'server_name', $_SERVER['SERVER_NAME'] ?? '');

        // ИСПРАВЛЕНИЕ: Берем сайт заказа и для подстановки в поля письма
        $siteId = (string)$order->getSiteId();
        if ($siteId === '') {
            $siteId = 's1';
        }

        $siteName = (string)\Bitrix\Main\Config\Option::get('main', 'site_name', 'Сайт');

        try {
            $rsSite = \CSite::GetByID($siteId);
            if ($arSite = $rsSite->Fetch()) {
                if (!empty($arSite['SITE_NAME'])) {
                    $siteName = (string)$arSite['SITE_NAME'];
                }
            }
        } catch (\Throwable $e) {
        }

        $orderId = (int)$order->getId();
        $accountNumber = (string)$order->getField('ACCOUNT_NUMBER');

        $statusId = trim($statusId);
        $statusName = $statusId;
        $statusDesc = '';

        // Название/описание статуса (sale)
        try {
            // ИСПРАВЛЕНИЕ: Безопасное получение LANGUAGE_ID. В кроне его нет.
            $langId = defined('LANGUAGE_ID') ? LANGUAGE_ID : 'ru';
            $row = \CSaleStatus::GetByID($statusId, $langId);
            if (is_array($row) && isset($row['NAME'])) {
                $statusName = (string)$row['NAME'];
                if (!empty($row['DESCRIPTION'])) {
                    $statusDesc = (string)$row['DESCRIPTION'];
                }
            }
        } catch (\Throwable $e) {
        }

        // LOGO_HTML — единый источник
        $logoHtml = self::getLogoHtml();

        // SITE_URL — канонический, чтобы не было https://https://...
        $siteUrl = self::getCanonicalSiteUrl();

        return [
            'SITE_NAME'            => $siteName,
            'SERVER_NAME'          => $serverName,
            'SITE_URL'             => $siteUrl,
            'LOGO_HTML'            => $logoHtml,
            'EMAIL_TO'             => $emailTo,
            'SALE_EMAIL'           => (string)\Bitrix\Main\Config\Option::get('sale', 'order_email', ''),
            'ORDER_ID'             => (string)$orderId,
            'ORDER_ACCOUNT_NUMBER' => $accountNumber ?: (string)$orderId,
            'STATUS_ID'            => $statusId,
            'STATUS_NAME'          => htmlspecialcharsbx($statusName),
            'STATUS_DESCRIPTION'   => htmlspecialcharsbx($statusDesc),
            'STATUS_CHANGED_AT'    => $changedAt->format('d.m.Y H:i:s'),
        ];
    }


    private static function extractFirstName(string $fullName): string
    {
        $fullName = trim($fullName);
        if ($fullName === '') {
            return 'Здравствуйте';
        }
        $parts = preg_split('/\s+/u', $fullName);
        $first = (string)($parts[0] ?? $fullName);
        return $first !== '' ? $first : $fullName;
    }

    private static function buildItemsTableHtml(Sale\Order $order): string
    {
        $basket = $order->getBasket();
        if (!$basket || $basket->isEmpty()) {
            return '<div style="font-family:Arial, Helvetica, sans-serif; font-size:13px; color:#6b7280;">Корзина пуста</div>';
        }

        $currency = (string)$order->getCurrency();
        $rows = '';

        foreach ($basket as $item) {
            /** @var Sale\BasketItem $item */
            $name = (string)$item->getField('NAME');
            $qty = (float)$item->getQuantity();
            $price = (float)$item->getPrice();
            $sum = (float)$item->getFinalPrice();

            $rows .=
                '<tr>' .
                '<td style="padding:10px 10px; border-bottom:1px solid #eef2f7; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827;">' .
                htmlspecialcharsbx($name) .
                '</td>' .
                '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827;">' .
                self::formatQty($qty) .
                '</td>' .
                '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827;">' .
                self::formatMoney($price, $currency) .
                '</td>' .
                '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; font-weight:700; color:#111827;">' .
                self::formatMoney($sum, $currency) .
                '</td>' .
                '</tr>';
        }

        return
            '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border:1px solid #eef2f7; border-radius:10px; overflow:hidden; border-collapse:separate;">' .
            '<tr style="background:#f9fafb;">' .
            '<th align="left" style="padding:10px 10px; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:16px; color:#6b7280; font-weight:700; border-bottom:1px solid #eef2f7;">Товар</th>' .
            '<th align="right" style="padding:10px 10px; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:16px; color:#6b7280; font-weight:700; border-bottom:1px solid #eef2f7; white-space:nowrap;">Кол-во</th>' .
            '<th align="right" style="padding:10px 10px; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:16px; color:#6b7280; font-weight:700; border-bottom:1px solid #eef2f7; white-space:nowrap;">Цена</th>' .
            '<th align="right" style="padding:10px 10px; font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:16px; color:#6b7280; font-weight:700; border-bottom:1px solid #eef2f7; white-space:nowrap;">Сумма</th>' .
            '</tr>' .
            $rows .
            '</table>';
    }

    private static function buildItemsCardsHtml(Sale\Order $order): string
    {
        $basket = $order->getBasket();
        if (!$basket || $basket->isEmpty()) {
            return '';
        }

        $currency = (string)$order->getCurrency();
        $rows = '';

        foreach ($basket as $item) {
            /** @var Sale\BasketItem $item */
            $name = (string)$item->getField('NAME');
            $qty = (float)$item->getQuantity();
            $price = (float)$item->getPrice();

            $productId = (int)$item->getProductId();
            $imgUrl = self::getProductImageUrl($productId);

            if ($imgUrl === '') {
                $imgUrl = 'data:image/gif;base64,R0lGODlhAQABAAAAACw='; // прозрачный пиксель
            }

            $right = self::formatQty($qty) . ' шт x ' . self::formatMoney($price, $currency);

            $rows .=
                '<tr>' .
                '<td style="padding:12px 0; border-bottom:1px solid #e8edf2;">' .
                '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">' .
                '<tr>' .
                '<td style="width:56px; vertical-align:top; padding-right:12px;">' .
                '<img src="' . htmlspecialcharsbx($imgUrl) . '" width="56" height="56" alt="" style="display:block; width:56px; height:56px; border-radius:10px; object-fit:cover; border:1px solid #eef2f7;">' .
                '</td>' .
                '<td style="vertical-align:top; font-family:Arial, Helvetica, sans-serif;">' .
                '<div style="font-size:13px; line-height:18px; color:#111827; font-weight:600;">' . htmlspecialcharsbx($name) . '</div>' .
                '</td>' .
                '<td align="right" style="vertical-align:top; font-family:Arial, Helvetica, sans-serif; white-space:nowrap; padding-left:10px;">' .
                '<div style="font-size:13px; line-height:18px; color:#111827; font-weight:600;">' . $right . '</div>' .
                '</td>' .
                '</tr>' .
                '</table>' .
                '</td>' .
                '</tr>';
        }

        return
            '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%;">' .
            $rows .
            '</table>';
    }

    /**
     * Возвращает цену доставки (если есть) и валюту.
     * Совместимо с разными версиями sale:
     * - пробуем поле PRICE_DELIVERY у отгрузки
     * - пробуем поле DELIVERY_PRICE (встречается в ряде сборок)
     * - если есть ShipmentCollection::getPriceDelivery() — используем его
     *
     * @return array{has:bool, price:float, currency:string}
     */
    private static function getDeliveryPriceInfo(Sale\Order $order): array
    {
        $currency = (string)$order->getCurrency();

        $shipments = $order->getShipmentCollection();
        if (!$shipments || $shipments->isEmpty()) {
            return ['has' => false, 'price' => 0.0, 'currency' => $currency];
        }

        // 1) Обычно цена доставки хранится в не системной отгрузке
        foreach ($shipments as $shipment) {
            /** @var Sale\Shipment $shipment */
            if ($shipment->isSystem()) {
                continue;
            }

            $price = 0.0;

            // Самый совместимый вариант — поле
            $v = $shipment->getField('PRICE_DELIVERY');
            if ($v !== null && $v !== '') {
                $price = (float)$v;
            } else {
                // fallback (на некоторых сборках встречается другое имя)
                $v2 = $shipment->getField('DELIVERY_PRICE');
                if ($v2 !== null && $v2 !== '') {
                    $price = (float)$v2;
                }
            }

            if ($price > 0.00001) {
                return ['has' => true, 'price' => $price, 'currency' => $currency];
            }

            // Если доставка бесплатная — строку не выводим (как у тебя задумано)
            return ['has' => false, 'price' => 0.0, 'currency' => $currency];
        }

        // 2) На части версий есть агрегированная цена доставки на коллекции
        if (method_exists($shipments, 'getPriceDelivery')) {
            $price = (float)$shipments->getPriceDelivery();
            if ($price > 0.00001) {
                return ['has' => true, 'price' => $price, 'currency' => $currency];
            }
        }

        return ['has' => false, 'price' => 0.0, 'currency' => $currency];
    }

    /**
     * Добавляет строку доставки в "карточный" список товаров (ORDER_ITEMS_CARDS_HTML).
     */
    private static function appendDeliveryRowToItemsCardsHtml(Sale\Order $order, string $itemsHtml): string
    {
        $info = self::getDeliveryPriceInfo($order);
        if (!$info['has']) {
            return $itemsHtml;
        }

        $deliveryPrice = self::formatMoney((float)$info['price'], (string)$info['currency']);

        // Без картинки — две колонки: название + цена
        $row =
            '<tr>' .
            '<td style="padding:12px 0; border-bottom:1px solid #e8edf2;">' .
            '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">' .
            '<tr>' .
            '<td style="vertical-align:top; font-family:Arial, Helvetica, sans-serif;">' .
            '<div style="font-size:13px; line-height:18px; color:#111827; font-weight:600;">Доставка</div>' .
            '</td>' .
            '<td align="right" style="vertical-align:top; font-family:Arial, Helvetica, sans-serif; white-space:nowrap; padding-left:10px;">' .
            '<div style="font-size:13px; line-height:18px; color:#111827; font-weight:600;">' . $deliveryPrice . '</div>' .
            '</td>' .
            '</tr>' .
            '</table>' .
            '</td>' .
            '</tr>';

        $itemsHtml = trim($itemsHtml);

        if ($itemsHtml === '') {
            return '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%;">' . $row . '</table>';
        }

        if (stripos($itemsHtml, '</table>') !== false) {
            return preg_replace('~</table>\s*$~i', $row . '</table>', $itemsHtml, 1) ?: ($itemsHtml . $row);
        }

        return $itemsHtml . $row;
    }

    /**
     * Добавляет строку доставки в табличный вариант (ITEMS_HTML).
     */
    private static function appendDeliveryRowToItemsTableHtml(Sale\Order $order, string $itemsHtml): string
    {
        $info = self::getDeliveryPriceInfo($order);
        if (!$info['has']) {
            return $itemsHtml;
        }

        $deliveryPrice = self::formatMoney((float)$info['price'], (string)$info['currency']);

        // Табличный формат: товар/кол-во/цена/сумма
        $row =
            '<tr>' .
            '<td style="padding:10px 10px; border-bottom:1px solid #eef2f7; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827; font-weight:600;">Доставка</td>' .
            '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827;">1</td>' .
            '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; color:#111827;">' . $deliveryPrice . '</td>' .
            '<td align="right" style="padding:10px 10px; border-bottom:1px solid #eef2f7; white-space:nowrap; font-family:Arial, Helvetica, sans-serif; font-size:13px; line-height:18px; font-weight:700; color:#111827;">' . $deliveryPrice . '</td>' .
            '</tr>';

        $itemsHtml = trim($itemsHtml);
        if ($itemsHtml === '') {
            return $itemsHtml;
        }

        // Вставим перед закрывающим </table>
        if (stripos($itemsHtml, '</table>') !== false) {
            return preg_replace('~</table>\s*$~i', $row . '</table>', $itemsHtml, 1) ?: ($itemsHtml . $row);
        }

        return $itemsHtml . $row;
    }

    private static function getProductImageUrl(int $productId): string
    {
        if ($productId <= 0) {
            return '';
        }

        if (!Loader::includeModule('iblock')) {
            return '';
        }

        $el = \CIBlockElement::GetByID($productId)->Fetch();
        if (!$el) {
            return '';
        }

        $fileId = 0;
        if (!empty($el['PREVIEW_PICTURE'])) {
            $fileId = (int)$el['PREVIEW_PICTURE'];
        } elseif (!empty($el['DETAIL_PICTURE'])) {
            $fileId = (int)$el['DETAIL_PICTURE'];
        }

        if ($fileId <= 0) {
            return '';
        }

        $resize = \CFile::ResizeImageGet(
            $fileId,
            ['width' => 100, 'height' => 100],
            BX_RESIZE_IMAGE_EXACT,
            true,
            [],
            false,
            80
        );

        if (empty($resize['src'])) {
            return '';
        }

        $src = (string)$resize['src'];
        $serverName = (string)\Bitrix\Main\Config\Option::get('main', 'server_name', $_SERVER['SERVER_NAME'] ?? '');
        if ($serverName === '') {
            return $src;
        }

        return 'https://' . $serverName . $src;
    }

    private static function buildDeliveryBlockHtml(Sale\Order $order): string
    {
        [$deliveryName, $pickupAddressRaw] = self::getDeliveryAndPickup($order);

        $deliveryName = trim((string)$deliveryName);

        if (mb_stripos($deliveryName, 'курьер') !== false) {
            $deliveryName = 'Курьерская доставка';
        }

        if ($deliveryName === '') {
            $deliveryName = 'Не указано';
        }

        $isPickup = (mb_stripos($deliveryName, 'самовывоз') !== false);

        if ($isPickup) {
            $address = self::normalizePickupAddress((string)$pickupAddressRaw);
            $addressLine = $address !== ''
                ? '<div style="font-size:12px; line-height:18px; color:#374151; margin-top:6px;">Адрес: ' . htmlspecialcharsbx($address) . '</div>'
                : '';
            $timeLine = '<div style="font-size:12px; line-height:18px; color:#374151; margin-top:2px;">Время работы: <b>' . htmlspecialcharsbx(self::getPickupWorktime($order)) . '</b></div>';
        } else {
            $address = self::getCourierAddressFromProps($order);
            $addressLine = $address !== ''
                ? '<div style="font-size:12px; line-height:18px; color:#374151; margin-top:6px;">Адрес доставки: <b>' . htmlspecialcharsbx($address) . '</b></div>'
                : '';

            $courierTime = self::getCourierTimeFromProps($order);
            $timeLine = $courierTime !== ''
                ? '<div style="font-size:12px; line-height:18px; color:#374151; margin-top:2px;">Время доставки: <b>' . htmlspecialcharsbx($courierTime) . '</b></div>'
                : '';
        }

        return
            '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f3f4f6; border-radius:12px;">' .
            '<tr>' .
            '<td style="padding:14px 14px; font-family:Arial, Helvetica, sans-serif;">' .
            '<div style="font-size:16px; line-height:18px; color:#111827; font-weight:700;">Способ получения: ' . htmlspecialcharsbx($deliveryName) . '</div>' .
            $addressLine .
            $timeLine .
            '</td>' .
            '</tr>' .
            '</table>';
    }

    private static function getPickupWorktime(Sale\Order $order): string
    {
        return '08:00 - 21:00, каждый день';
    }

    private static function getMailTemplateMessageHtml(string $eventName, string $siteId): string
    {
        $rs = \CEventMessage::GetList(
            $by = 'id',
            $order = 'desc',
            [
                'TYPE_ID' => $eventName,
                'ACTIVE'  => 'Y',
                'LID'     => $siteId,
            ]
        );

        while ($ar = $rs->Fetch()) {
            $bodyType = (string)($ar['BODY_TYPE'] ?? '');
            if (mb_strtolower($bodyType) !== 'html') {
                continue;
            }
            $message = (string)($ar['MESSAGE'] ?? '');
            if (trim($message) !== '') {
                return $message;
            }
        }

        $rs2 = \CEventMessage::GetList(
            $by2 = 'id',
            $order2 = 'desc',
            [
                'TYPE_ID' => $eventName,
                'ACTIVE'  => 'Y',
            ]
        );

        while ($ar2 = $rs2->Fetch()) {
            $bodyType = (string)($ar2['BODY_TYPE'] ?? '');
            if (mb_strtolower($bodyType) !== 'html') {
                continue;
            }
            $message = (string)($ar2['MESSAGE'] ?? '');
            if (trim($message) !== '') {
                return $message;
            }
        }

        return '';
    }

    private static function normalizePickupAddress(string $address): string
    {
        $address = trim($address);
        if ($address === '') {
            return '';
        }

        $address = preg_replace('/\bРоссия\b[, ]*/ui', '', $address);
        $address = preg_replace('/\b\d{6}\b[, ]*/u', '', $address);
        $address = preg_replace('/\bсклад\b[, ]*/ui', '', $address);

        $pos = mb_stripos($address, 'г ');
        if ($pos === false) {
            $pos = mb_stripos($address, 'г.');
        }
        if ($pos !== false) {
            $address = trim(mb_substr($address, $pos));
        }

        $address = preg_replace('/\s*,\s*/u', ', ', $address);
        $address = preg_replace('/\s{2,}/u', ' ', $address);
        $address = trim($address, " \t\n\r\0\x0B,");
        $address = preg_replace('/,\s*,/u', ',', $address);

        return $address;
    }

    private static function getCourierAddressFromProps(Sale\Order $order): string
    {
        $props = $order->getPropertyCollection();
        if (!$props) {
            return '';
        }

        $map = [
            'ADDRESS'   => '',
            'HOUSE'     => '',
            'FLAT'      => '',
            'FLOOR'     => '',
            'INTERCOM'  => '',
        ];

        foreach ($props as $p) {
            /** @var \Bitrix\Sale\PropertyValue $p */
            $code = strtoupper((string)$p->getField('CODE'));
            if (!array_key_exists($code, $map)) {
                continue;
            }
            $val = trim((string)$p->getValue());
            $map[$code] = $val;
        }

        $base = trim((string)$map['ADDRESS']);

        $base = preg_replace('/^Кемеровская область\s*-\s*Кузбасс,\s*/ui', '', $base);
        $base = preg_replace('/^Кемеровская область\s*,\s*/ui', '', $base);

        $base = preg_replace('/\s{2,}/u', ' ', $base);
        $base = trim($base, " \t\n\r\0\x0B,");
        $baseLower = mb_strtolower($base);

        $parts = [];
        if ($base !== '') {
            $parts[] = $base;
        }

        $house = trim((string)$map['HOUSE']);
        if ($house !== '') {
            $hasHouse =
                (mb_strpos($baseLower, 'д ' . mb_strtolower($house)) !== false) ||
                (mb_strpos($baseLower, 'дом ' . mb_strtolower($house)) !== false) ||
                preg_match('/\b' . preg_quote($house, '/') . '\b/u', $base) === 1;

            $baseHasNumber = preg_match('/\d/u', $base) === 1;

            if (!$hasHouse && !$baseHasNumber) {
                $parts[] = 'д ' . $house;
            }
        }

        $flat = trim((string)$map['FLAT']);
        if ($flat !== '') {
            $hasFlat =
                (mb_strpos($baseLower, 'кв ' . mb_strtolower($flat)) !== false) ||
                (mb_strpos($baseLower, 'квартира ' . mb_strtolower($flat)) !== false) ||
                preg_match('/\bкв\.?\s*' . preg_quote($flat, '/') . '\b/ui', $base) === 1;

            if (!$hasFlat) {
                $parts[] = 'кв ' . $flat;
            }
        }

        $floor = trim((string)$map['FLOOR']);
        if ($floor !== '') {
            $hasFloor =
                (mb_strpos($baseLower, 'эт ' . mb_strtolower($floor)) !== false) ||
                (mb_strpos($baseLower, 'этаж ' . mb_strtolower($floor)) !== false) ||
                preg_match('/\bэт\.?\s*' . preg_quote($floor, '/') . '\b/ui', $base) === 1;

            if (!$hasFloor) {
                $parts[] = 'эт ' . $floor;
            }
        }

        $intercom = trim((string)$map['INTERCOM']);
        if ($intercom !== '' && mb_strtoupper($intercom) !== 'N') {
            $hasIntercom = (mb_strpos($baseLower, 'домофон') !== false);
            if (!$hasIntercom) {
                $parts[] = 'домофон ' . $intercom;
            }
        }

        $address = implode(', ', $parts);
        $address = preg_replace('/\s*,\s*/u', ', ', $address);
        $address = preg_replace('/\s{2,}/u', ' ', $address);
        $address = trim($address, " \t\n\r\0\x0B,");
        $address = preg_replace('/,\s*,/u', ',', $address);

        return $address;
    }

    private static function getCourierTimeFromProps(Sale\Order $order): string
    {
        $props = $order->getPropertyCollection();
        if (!$props) {
            return '';
        }

        $date = '';
        $time = '';

        foreach ($props as $p) {
            /** @var \Bitrix\Sale\PropertyValue $p */
            $code = mb_strtolower((string)$p->getField('CODE'));
            $name = mb_strtolower((string)$p->getField('NAME'));
            $val  = trim((string)$p->getValue());

            if ($val === '') {
                continue;
            }

            if ($date === '' && (str_contains($code, 'delivery_date') || str_contains($code, 'date_delivery') || str_contains($name, 'дата доставки'))) {
                $date = $val;
                continue;
            }
            if ($time === '' && (str_contains($code, 'delivery_time') || str_contains($code, 'time_delivery') || str_contains($name, 'время доставки'))) {
                $time = $val;
                continue;
            }
        }

        $date = trim($date);
        $time = trim($time);

        if ($date !== '' && $time !== '') {
            return $date . ' ' . $time;
        }
        if ($date !== '') {
            return $date;
        }
        if ($time !== '') {
            return $time;
        }

        return '';
    }

    private static function renderTemplateByFields(string $template, array $fields): string
    {
        foreach ($fields as $k => $v) {
            $template = str_replace('#' . $k . '#', (string)$v, $template);
        }
        return $template;
    }

    private static function savePreviewHtml(string $html, string $eventName, int $orderId): array
    {
        $relDir = '/upload/mail_preview';
        $absDir = $_SERVER['DOCUMENT_ROOT'] . $relDir;

        if (!is_dir($absDir)) {
            if (!@mkdir($absDir, 0775, true) && !is_dir($absDir)) {
                return ['ok' => false, 'message' => 'Не удалось создать каталог: ' . $absDir];
            }
        }

        $ts = date('Ymd_His');
        $rand = bin2hex(random_bytes(4));

        $prefix = 'gcv_mail';
        if ($eventName === self::EVENT_NEW_ORDER) {
            $prefix = 'gcv_new_order';
        } elseif ($eventName === self::EVENT_STATUS_CHANGED) {
            $prefix = 'gcv_status_changed';
        }

        $fileName = $prefix . '_' . $orderId . '_' . $ts . '_' . $rand . '.html';

        $absPath = $absDir . '/' . $fileName;
        $relPath = $relDir . '/' . $fileName;

        $ok = @file_put_contents($absPath, $html);
        if ($ok === false) {
            return ['ok' => false, 'message' => 'Не удалось записать файл: ' . $absPath];
        }

        return [
            'ok' => true,
            'path' => $absPath,
            'url'  => $relPath,
        ];
    }

    private static function getOrderEmail(Sale\Order $order): string
    {
        $props = $order->getPropertyCollection();
        if ($props) {
            $emailProp = $props->getUserEmail();
            if ($emailProp) {
                $val = (string)$emailProp->getValue();
                if (filter_var($val, FILTER_VALIDATE_EMAIL)) {
                    return $val;
                }
            }
        }

        $userEmail = (string)$order->getField('USER_EMAIL');
        if (filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
            return $userEmail;
        }

        return '';
    }

    private static function getPaymentStatusText(Sale\Order $order): string
    {
        $payments = $order->getPaymentCollection();
        if (!$payments || $payments->isEmpty()) {
            return 'Не указано';
        }

        foreach ($payments as $payment) {
            /** @var Sale\Payment $payment */
            if ($payment->isInner()) {
                continue;
            }
            return $payment->isPaid() ? 'Оплачен' : 'Не оплачен';
        }

        $first = $payments->current();
        if ($first instanceof Sale\Payment) {
            return $first->isPaid() ? 'Оплачен' : 'Не оплачен';
        }

        return 'Не указано';
    }

    private static function getOrderStatusText(string $statusId): string
    {
        $statusId = trim($statusId);
        if ($statusId === '') {
            return 'Не указан';
        }

        $row = \CSaleStatus::GetByID($statusId, LANGUAGE_ID);
        if (is_array($row) && isset($row['NAME'])) {
            return (string)$row['NAME'];
        }

        return $statusId;
    }

    private static function getDeliveryAndPickup(Sale\Order $order): array
    {
        $deliveryName = '';
        $pickupAddress = '';

        $shipments = $order->getShipmentCollection();
        if (!$shipments || $shipments->isEmpty()) {
            return [$deliveryName, $pickupAddress];
        }

        $storeId = 0;

        foreach ($shipments as $shipment) {
            /** @var Sale\Shipment $shipment */
            if ($shipment->isSystem()) {
                continue;
            }

            $deliveryName = (string)$shipment->getDeliveryName();
            $storeId = (int)$shipment->getStoreId();

            if ($storeId > 0) {
                $pickupAddress = self::getStoreAddress($storeId);
            }

            break;
        }

        return [$deliveryName, $pickupAddress];
    }

    private static function getStoreAddress(int $storeId): string
    {
        if ($storeId <= 0) {
            return '';
        }

        if (!Loader::includeModule('catalog')) {
            return '';
        }

        $row = \Bitrix\Catalog\StoreTable::getRow([
            'filter' => ['=ID' => $storeId],
            'select' => ['ADDRESS'],
        ]);

        if (!$row) {
            return '';
        }

        return trim((string)($row['ADDRESS'] ?? ''));
    }

    private static function formatMoney(float $amount, string $currency): string
    {
        $amount = round($amount, 2);
        if (function_exists('CurrencyFormat')) {
            return (string)\CurrencyFormat($amount, $currency);
        }
        return number_format($amount, 2, '.', ' ') . ' ' . htmlspecialcharsbx($currency);
    }

    private static function formatQty(float $qty): string
    {
        if (abs($qty - round($qty)) < 0.00001) {
            return (string)(int)round($qty);
        }
        return rtrim(rtrim(number_format($qty, 3, '.', ''), '0'), '.');
    }

    private static function guessSiteId(): string
    {
        try {
            $context = Application::getInstance()->getContext();
            $siteId = (string)$context->getSite();
            if ($siteId !== '') {
                return $siteId;
            }
        } catch (\Throwable $e) {
        }

        return defined('SITE_ID') ? (string)SITE_ID : 's1';
    }

    /**
     * Канонический URL сайта: https://domain/
     * Гарантированно не вернёт "https://https://..."
     */
    private static function getCanonicalSiteUrl(): string
    {
        $domain = (string)\Bitrix\Main\Config\Option::get('main', 'server_name', $_SERVER['SERVER_NAME'] ?? '');
        $domain = trim($domain);

        if ($domain === '') {
            return 'https://localhost/';
        }

        $domain = preg_replace('#^https?://#i', '', $domain);
        $domain = rtrim($domain, '/');

        if ($domain === '') {
            return 'https://localhost/';
        }

        return 'https://' . $domain . '/';
    }

    /**
     * LOGO_HTML:
     * 1) пытаемся найти и вставить SVG (как inline), чтобы письма выглядели как на сайте
     * 2) если SVG не нашли — пробуем найти картинку
     * 3) если ничего нет — текстовый fallback
     */
    private static function getLogoHtml(): string
    {
        $siteUrl = self::getCanonicalSiteUrl();

        $svgPaths = [
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/aspro_premier/images/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/aspro_premier/images/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/newaxi/images/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/newaxi/img/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/.default/images/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/local/templates/.default/img/logo.svg',
            $_SERVER['DOCUMENT_ROOT'] . '/upload/logo.svg',
        ];

        foreach ($svgPaths as $p) {
            if (is_file($p) && is_readable($p)) {
                $svg = (string)@file_get_contents($p);
                $svg = trim($svg);
                if ($svg !== '' && stripos($svg, '<svg') !== false) {
                    // Приводим к display:block, чтобы не плясало в email-клиентах
                    return '<a href="' . htmlspecialcharsbx($siteUrl) . '" style="text-decoration:none; display:inline-block;">'
                        . '<span style="display:inline-block; vertical-align:middle;">' . $svg . '</span>'
                        . '</a>';
                }
            }
        }

        $imgRelCandidates = [
            '/local/templates/aspro_premier/images/logo.png',
            '/local/templates/aspro_premier/images/logo.svg',
            '/local/templates/newaxi/images/logo.png',
            '/local/templates/newaxi/img/logo.png',
            '/upload/logo.png',
            '/upload/logo.jpg',
            '/upload/logo.jpeg',
            '/upload/logo.webp',
        ];

        foreach ($imgRelCandidates as $rel) {
            $abs = $_SERVER['DOCUMENT_ROOT'] . $rel;
            if (is_file($abs)) {
                $src = $siteUrl !== '' ? rtrim($siteUrl, '/') . $rel : $rel;
                return '<a href="' . htmlspecialcharsbx($siteUrl) . '" style="text-decoration:none; display:inline-block;">'
                    . '<img src="' . htmlspecialcharsbx($src) . '" alt="ГЛАВЦВЕТТОРГ" style="display:block; height:40px; width:auto;">'
                    . '</a>';
            }
        }

        // fallback — текст (чтобы шаблон не ломался)
        return '<a href="' . htmlspecialcharsbx($siteUrl) . '" style="text-decoration:none; display:inline-block;">'
            . '<span style="font-family:Arial,Helvetica,sans-serif; font-size:18px; font-weight:800; color:#0F5132;">ГЛАВЦВЕТТОРГ</span>'
            . '</a>';
    }

    /**
     * Автоотправка при изменении статуса заказа.
     * Событие sale:OnSaleStatusOrder($orderId, $statusId)
     */
    public static function onSaleStatusOrder($orderId, $statusId): void
    {
        try {
            $orderId = (int)$orderId;
            $statusId = trim((string)$statusId);

            if ($orderId <= 0 || $statusId === '') {
                return;
            }

            if (!self::ENABLE_AUTO_SEND) {
                return;
            }

            if (!Loader::includeModule('sale')) {
                return;
            }

            $order = Sale\Order::load($orderId);
            if (!$order) {
                return;
            }

            $email = self::getOrderEmail($order);
            if (!$email) {
                return;
            }

            // ИСПРАВЛЕНИЕ: Мы убрали проверку $currentStatus === $statusId,
            // так как после load() статус всегда равен новому. Битрикс сам следит
            // за тем, чтобы событие OnSaleStatusOrder не дергалось впустую.

            self::sendStatusChangedEmail($orderId, $email, $statusId, false);
        } catch (\Throwable $e) {
            // @file_put_contents($_SERVER['DOCUMENT_ROOT'].'/local/log/gcv_mail_error.log', date('c')." onSaleStatusOrder: ".$e->getMessage()."\n", FILE_APPEND);
        }
    }

    /**
     * Постановка в очередь письма "Статус изменён"
     */
    public static function sendStatusChangedEmail(
        int $orderId,
        string $toEmail,
        string $statusId,
        bool $forceToEmail = true
    ): array {
        $statusId = trim($statusId);

        if ($orderId <= 0) {
            return ['ok' => false, 'message' => 'Укажи корректный ID заказа (>0)'];
        }

        if ($statusId === '') {
            return ['ok' => false, 'message' => 'Укажи STATUS_ID (например P или F)'];
        }

        if (!Loader::includeModule('sale')) {
            return ['ok' => false, 'message' => 'Модуль sale не подключен'];
        }

        $order = Sale\Order::load($orderId);
        if (!$order) {
            return ['ok' => false, 'message' => 'Заказ не найден: ' . $orderId];
        }

        // ИСПРАВЛЕНИЕ: Берем SITE_ID из заказа, чтобы почтовый шаблон отрабатывал безотказно
        $siteId = (string)$order->getSiteId();
        if ($siteId === '') {
            $siteId = 's1';
        }

        $orderEmail = self::getOrderEmail($order);
        $emailTo = $forceToEmail ? $toEmail : ($orderEmail ?: $toEmail);

        if (!filter_var($emailTo, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Некорректный email: ' . $emailTo];
        }

        $fields = self::buildStatusChangedFields($order, $emailTo, $statusId, new DateTime());

        $result = MailEvent::send([
            'EVENT_NAME' => self::EVENT_STATUS_CHANGED,
            'LID' => $siteId,
            'C_FIELDS' => $fields,
        ]);

        $logLine = date('c') . ' EVENT=' . self::EVENT_STATUS_CHANGED .
            ' ORDER_ID=' . $orderId .
            ' STATUS_ID=' . $statusId .
            ' EMAIL_TO=' . $emailTo .
            ' SITE_ID=' . $siteId .
            ' RESULT_TYPE=' . (is_object($result) ? get_class($result) : gettype($result));

        if (is_object($result) && method_exists($result, 'isSuccess')) {
            $logLine .= ' SUCCESS=' . ($result->isSuccess() ? 'Y' : 'N');
            if (!$result->isSuccess() && method_exists($result, 'getErrorMessages')) {
                $logLine .= ' ERRORS=' . implode('|', (array)$result->getErrorMessages());
            }
        }
        $logLine .= "\n";
        @file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/local/log/gcv_mail_test.log', $logLine, FILE_APPEND);

        if (is_object($result) && method_exists($result, 'isSuccess')) {
            if ($result->isSuccess()) {
                return ['ok' => true, 'message' => 'Отправлено (в очередь Bitrix)', 'fields' => $fields];
            }
            return [
                'ok' => false,
                'message' => 'Ошибка отправки: ' . implode('; ', (array)$result->getErrorMessages()),
                'fields' => $fields
            ];
        }

        return $result
            ? ['ok' => true, 'message' => 'Отправлено (bool result)', 'fields' => $fields]
            : ['ok' => false, 'message' => 'Не удалось отправить (unknown result)', 'fields' => $fields];
    }

    private static function getShopSiteId(): string
    {
        // На проекте сайт = s1
        return 's1';
    }

}