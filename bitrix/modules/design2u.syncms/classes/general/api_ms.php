<?

use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\MS\HttpClient as CustomHttpClient;
use Design2u\Syncms\Logger\ImageLogger;
use Design2u\Syncms\Logger\ProductLogger;
use Design2u\Syncms\Logger\OrderLogger;
use Design2u\Syncms\Logger\DiscountLogger;
use Design2u\Syncms\Logger\VariantLogger;
use Design2u\Syncms\Logger\BundleLogger;
use Design2u\Syncms\Logger\QuantityLogger;
use Bitrix\Main\Localization\Loc;

class ApiMS
{
    public static function httpGet($url, $type_log = 'ORDER', $direction = 'SITE_MS', $count_repeat = 0)
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $imageLogger = new ImageLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $variantLogger = new VariantLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $productLogger = new ProductLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $orderLogger = new OrderLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $discountLogger = new DiscountLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $bundleLogger = new BundleLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
        $quantityLogger = new QuantityLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);

        $streamTimeout = intval(Option::get(Helper::MODULE_ID, "stream_timeout", 120));

        if (stripos($url, CustomHttpClient::API_DOMAIN) !== 0) {
            $url = CustomHttpClient::BASE_PART_URL . '/' . $url;
        }

        $httpClient = new HttpClient();
        $httpClient
            ->setHeader('Content-Type', 'application/json', true)
            ->setAuthorization(COption::GetOptionString("design2u.syncms", "aprixit_login"), COption::GetOptionString("design2u.syncms", "aprixit_pass"))
            ->setCompress(true)
            ->setStreamTimeout($streamTimeout)
        ;

        $httpResponse = $httpClient->get($url);
        if (empty($httpResponse) || !Helper::isJsonValid($httpResponse)) {

            return $httpResponse;
        }

        $result = Json::decode($httpResponse);
        if (!empty($result['errors'])) {
            foreach ($result['errors'] as $er) {
                if (CAprixitHelp::CheckStrCharset($er['error']) == Loc::getMessage('ERROR_MS_COUNT_REQUESTS') && $count_repeat < 3) {
                    sleep(1);
                    $result = self::httpGet($url, $type_log, $direction, $count_repeat + 1);
                } else {
                    CAprixitHelp::ShowAdminError(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']), "ERROR_MS");
                    if ($type_log == 'PRODUCT') {
                        $productLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'ORDER') {
                        $orderLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'DISC') {
                        $discountLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'BUNDLE') {
                        $bundleLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'QUANTITY') {
                        $quantityLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'IMAGES') {
                        $imageLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    } else if ($type_log == 'MODIFICATION') {
                        $variantLogger->info(Loc::getMessage($direction) . Loc::getMessage('LOG_ERROR_MS') . CAprixitHelp::CheckStrCharset($er['error']) . ' GET - ' . $url);
                    }
                }
            }
        }

        return $result;
    }
}

?>