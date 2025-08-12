<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
$APPLICATION->SetTitle("Оплата заказа");

\Bitrix\Main\Loader::includeModule('aspro.premier');

if (CPremier::GetFrontParametrValue('ORDER_VIEW') !== 'Y')
	LocalRedirect(SITE_DIR);

if (!CPremier::isSaleMode()) {
	$url = CPremier::GetFrontParametrValue('ORDER_PAGE_URL', SITE_ID, SITE_DIR);
	LocalRedirect($url);
}
?><?$APPLICATION->IncludeComponent(
	"bitrix:sale.order.payment",
	"",
	Array(
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");?>