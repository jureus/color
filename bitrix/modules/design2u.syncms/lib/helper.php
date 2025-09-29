<?php

namespace Design2u\Syncms;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Type\DateTime;
use Design2u\Syncms\Configurations\Orders as OrdersConfiguration;
use Design2u\Syncms\Services\Collection;

class Helper
{
    const MODULE_ID = "design2u.syncms";
    const MAIN_FORMAT_DATE = 'd_m_Y';
    const WEBHOOK_SETTING_NAME_PATTERN = '/hook_([a-z]*)_([A-Z]*)/';
    const DOWNLOAD_IMAGE_LINK_PATTERN = '/(https:\/\/)(.*)\/api\/remap\/1.2\/download\/(.{8}-.{4}-.{4}-.{4}-.{12})/';
    const TEST_VERSION_PATTERN = '/^8.*$/';
    const CODE_DEFAULT_DELIVERY = 'aprixdeliveryinservice';
    const PATTERN_MS_UUID = '/^([a-z0-9]{8}-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]{12})$/';

    public static $cache;

    public static function isUUID(string $testLine): bool
    {
        if (preg_match(self::PATTERN_MS_UUID, $testLine)) {
            return true;
        }

        return false;
    }

    public static function arraySimplifyForSelect($arWithReference): array
    {
        if (!empty($arWithReference)) {
            $listBinds = array_map(function ($id, $value) {
                return [
                    $id => $value
                ];
            }, $arWithReference['REFERENCE_ID'], $arWithReference['REFERENCE']);


            $formatResult = [];
            foreach ($listBinds as $arValue) {
                $formatResult[] = [
                    "code" => key($arValue),
                    "value" => current($arValue)
                ];
            }

            return $formatResult;
        }

        return [];
    }

    public static function getHitCache($key, $section, callable $action)
    {
        if (isset(self::$cache[$section][$key])) {
            return self::$cache[$section][$key];
        }

        self::$cache[$section][$key] = $action();

        return self::$cache[$section][$key];
    }

    public static function sanitizeRelatedValues(array $listRelatedValues): array
    {
        $listLeftValues = [];
        $listRightValues = [];

        return Collection::collect($listRelatedValues)
            ->filter(function ($arRelatedValues) use (&$listLeftValues, &$listRightValues) {
                if (empty($arRelatedValues["rightValue"]) || empty($arRelatedValues["leftValue"])) {
                    return false;
                }

                if (in_array($arRelatedValues["leftValue"], $listLeftValues)) {
                    return false;
                }

                if (in_array($arRelatedValues["rightValue"], $listRightValues)) {
                    return false;
                }

                $listLeftValues[] = $arRelatedValues["leftValue"];
                $listRightValues[] = $arRelatedValues["rightValue"];

                return true;
            })
            ->toArray();
    }

    public static function formatRelatedValuesForDB(array $list): array
    {
        if (empty($list)) {
            return [];
        }

        $formatList = array_map(function ($itemBinds) {
            return [
                'SITE' => $itemBinds['leftValue'],
                'MC' => $itemBinds['rightValue']
            ];
        }, array_filter($list));

        return array_filter($formatList);
    }

    public static function formatRelatedValuesForDBInvert($list): array
    {
        if (empty($list)) {
            return [];
        }

        $formatList = array_map(function ($itemBinds) {
            return [
                'MC' => $itemBinds['leftValue'],
                'SITE' => $itemBinds['rightValue']
            ];
        }, array_filter($list));

        return array_filter($formatList);
    }

    public static function formatByteSizeNumber($size): string
    {
        $i = 0;
        while (floor($size / 1024) > 0) {
            ++$i;
            $size /= 1024;
        }

        $size = str_replace('.', ',', round($size, 1));
        switch ($i) {
            case 0:
                return $size . ' B';
            case 1:
                return $size . ' KB';
            case 2:
                return $size . ' MB';
            case 3:
                return $size . ' GB';
            default:
                return $size . ' TB';
        }
    }

    public static function getListDatesByParams(string $firstDate, $lastDate = false): array
    {
        $arDates = [];

        if (!$lastDate) {
            $lastDate = $firstDate;
        }

        $firstDate = new DateTime($firstDate, self::MAIN_FORMAT_DATE);

        $lastDate = new DateTime($lastDate, self::MAIN_FORMAT_DATE);

        $diffInterval = $firstDate->getDiff($lastDate);

        if (!$diffInterval->days) {
            $arDates[] = $firstDate->format(self::MAIN_FORMAT_DATE);
        } else {
            $beginDate = $diffInterval->invert ? $lastDate : $firstDate;
            $endDate = $diffInterval->invert ? $firstDate : $lastDate;

            $diffDays = $beginDate->getDiff($endDate)->days;
            $arDates[] = $beginDate->format(self::MAIN_FORMAT_DATE);
            for ($i = 0; $i < $diffDays; $i++) {
                $arDates[] = $beginDate->add('1D')->format(self::MAIN_FORMAT_DATE);
            }
        }

        return $arDates;
    }

    public static function clearRootPath($rootPath): string
    {
        if (substr($rootPath, -1) == '/') {

            return substr($rootPath, 0, -1);
        }

        return $rootPath;
    }

    public static function getLinuxUser(): string
    {
        if (function_exists('exec')) {
            return trim(exec("whoami"));
        }

        return false;
    }

    public static function getPhpVersion(): string
    {
        return trim(phpversion());
    }

    public static function checkAndCorrectEncoding($str)
    {
        if (mb_strtoupper(LANG_CHARSET) == 'UTF-8' || empty($str)) {

            return $str;
        }

        return mb_convert_encoding($str, 'windows-1251', 'UTF-8');
    }

    public static function isJsonValid($string): bool
    {
        return ((is_string($string) && (is_object(json_decode($string)) || is_array(json_decode($string))))) ? true : false;
    }

    public static function constructNameCounterparty($siteFields, $arSettings = []): string
    {
        $arReturnString = [];
        if ($siteFields['LAST_NAME']) {
            $arReturnString[] = $siteFields['LAST_NAME'];
        }

        if ($siteFields['NAME']) {
            $arReturnString[] = $siteFields['NAME'];
        }

        if (empty($arReturnString)) {
            $arReturnString[] = $siteFields['LOGIN'];
        }

        return implode(' ', $arReturnString);
    }

    public static function getServerName(): string
    {
        return Context::getCurrent()->getServer()->getServerName() ?? SITE_SERVER_NAME;
    }

    public static function getSiteProtocol(): string
    {
        return 'http' . (Context::getCurrent()->getRequest()->isHttps() ? 's' : '') . '://';
    }

    public static function getCalculateSiteDomain(): string
    {
        return self::getSiteProtocol() . self::getServerName();
    }

    public static function getFullDomainByPriority(): string
    {
        return Option::get(self::MODULE_ID, "webhookSiteDomain", self::getCalculateSiteDomain());
    }

    public static function getCurrentPageByParams(int $limit, int $size, int $offset): int
    {
        if ($limit == 0) {
            return 1;
        }

        $currentPage = floor($offset / $limit) + 1;

        $totalPages = ceil($size / $limit);

        if ($currentPage > $totalPages) {
            return $totalPages;
        }

        return $currentPage;
    }

    public static function getClearHrefWithoutQueryByFullHref(string  $fullHref): string
    {
        $arHref = explode("?", $fullHref);

        return count($arHref) > 1 ? $arHref[0] : $fullHref;
    }

    public static function extractIDFromPersonalHref(string $href): string
    {
        $parts = parse_url($href);
        $base_url = $parts['path'];
        $arPath = explode('/', $base_url);

        return $arPath[count($arPath) - 1];
    }

    public static function getCodeEntityFromHref(string $href): string
    {
        $parts = parse_url($href);
        $base_url = $parts['path'];

        $pattern = '/entity\/(\w+)/';
        preg_match($pattern, $base_url, $matches);

        return isset($matches[1]) ? $matches[1] : "";
    }

    public static function isAllowedStatusResponse(int $status, array $listRangeStates): bool
    {
        foreach ($listRangeStates as $stateRange) {
            if ($status >= $stateRange && $status < $stateRange + 100) {
                return true;
            }
        }

        return false;
    }

    public static function checkOrderFromDate($order_date): bool
    {
        $setting_date = Option::get(self::MODULE_ID, "aprixit_sync_order_from_date");
        if (!empty($setting_date)) {
            global $DB;
            $diffResult = $DB->CompareDates($order_date, $setting_date);

            return $diffResult >= 0;
        }

        return true;
    }

    public static function transliterate($line, $filler = "_"): string
    {
        return \CUtil::translit($line, "ru", [
            "replace_space" => $filler,
            "replace_other" => $filler
        ]);
    }

    public static function getClearListSectionsByListSectionsPathName(array $sections): array
    {
        $filtered = [];

        foreach ($sections as $section) {
            $isRoot = true;
            foreach ($filtered as $existing) {
                if (strpos($section, $existing . '/') === 0) {
                    $isRoot = false;
                    break;
                }
            }

            if ($isRoot) {
                $filtered = array_filter($filtered, function($item) use ($section) {
                    return strpos($item, $section . '/') !== 0;
                });

                $filtered[] = $section;
            }
        }

        return array_values($filtered);
    }

    public static function constructFlatSectionsToTree(&$listSections, &$arTreeSection): void
    {
        $listExtCodesToDelete = [];
        foreach ($listSections as $extCodeSection => $arSection) {

            if (empty($arSection['productFolder'])) {
                $arTreeSection[] = [
                    'id' => $arSection['id'],
                    'text' => $arSection['text'],
                    "path" => $arSection['path'],
                    'children' => []
                ];
                $listExtCodesToDelete[] = $extCodeSection;
            } else {
                $result = self::walkRecursive($arTreeSection, $arSection['productFolder']['id'], [
                    'id' => $arSection['id'],
                    'text' => $arSection['text'],
                    "path" => $arSection['path'],
                    'children' => []
                ]);

                if ($result) {
                    $listExtCodesToDelete[] = $arSection['id'];
                }
            }
        }

        foreach ($listExtCodesToDelete as $extCodeToDelete) {
            unset($listSections[$extCodeToDelete]);
        }

        if (!empty($listSections)) {
            self::constructFlatSectionsToTree($listSections, $arTreeSection);
        }
    }

    public static function walkRecursive(array &$treeSections, $idNeed, $arInsert): bool
    {
        foreach ($treeSections as &$arSection) {
            if ($idNeed == $arSection['id']) {
                $arSection['children'][] = $arInsert;

                return true;
            }

            if (!empty($arSection['children'])) {
                $resultWalk = self::walkRecursive($arSection['children'], $idNeed, $arInsert);

                if ($resultWalk) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param string $fullExtCode
     * @return array{productXML?: string, skuXML?: string}
     */
    public static function checkAndSplitBasketProductExtCodes(string $fullExtCode): array
    {
        $arResult = [];
        if (empty($fullExtCode)) {
            return [];
        }

        if (!str_contains($fullExtCode, "#")) {
            $arResult['productXML'] = $fullExtCode;
        } else {
            $arExtCodes = explode('#', $fullExtCode);
            $arResult['productXML'] = $arExtCodes[0];
            $arResult['skuXML'] = $arExtCodes[1];
        }

        return $arResult;
    }

    public static function isOrderSyncByDateCreate($order_date): bool
    {
        $setting_date = (new OrdersConfiguration())->getOrdersExportStartDate();
        if (!empty($setting_date)) {
            global $DB;
            $res = $DB->CompareDates($order_date, $setting_date);

            return ($res == 1 || $res == 0);
        }

        return true;
    }
}