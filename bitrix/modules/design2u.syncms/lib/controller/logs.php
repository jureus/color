<?php

namespace Design2u\Syncms\Controller;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\BundleLogger;
use Design2u\Syncms\Logger\DiscountLogger;
use Design2u\Syncms\Logger\ImageLogger;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Logger\LoggerFactory;
use Design2u\Syncms\Logger\LogReader;
use Design2u\Syncms\Logger\OrderLogger;
use Design2u\Syncms\Logger\ProductLogger;
use Design2u\Syncms\Logger\QuantityLogger;
use Design2u\Syncms\Logger\SectionLogger;
use Design2u\Syncms\Logger\VariantLogger;

class Logs extends Controller
{
    use HasSettingsLogger;

    public function getListTypeLogs()
    {
        return [
            [
                'code' => 'products',
                'value' => Loc::getMessage("SYNC_ENTITY_PRODUCTS_TITLE_SELECT"),
            ],
            [
                'code' => 'sections',
                'value' => Loc::getMessage("SYNC_ENTITY_SECTIONS_TITLE_SELECT"),
            ],
            [
                'code' => 'bundles',
                'value' => Loc::getMessage("SYNC_ENTITY_BUNDLES_TITLE_SELECT"),
            ],
            [
                'code' => 'variants',
                'value' => Loc::getMessage("SYNC_ENTITY_MODIFICATIONS_TITLE_SELECT"),
            ],
            [
                'code' => 'quantity',
                'value' => Loc::getMessage("SYNC_ENTITY_QUANTITIES_TITLE_SELECT"),
            ],
            [
                'code' => 'images',
                'value' => Loc::getMessage("SYNC_ENTITY_IMAGES_TITLE_SELECT"),
            ],
            [
                'code' => 'orders',
                'value' => Loc::getMessage("SYNC_ENTITY_ORDERS_TITLE_SELECT"),
            ],
            [
                'code' => 'discounts',
                'value' => Loc::getMessage("SYNC_ENTITY_DISCOUNTS_TITLE_SELECT"),
            ],
            [
                'code' => 'settings',
                'value' => Loc::getMessage("SYNC_ENTITY_SETTINGS_TITLE_SELECT"),
            ]
        ];
    }

    public function getLogSettings(): array
    {
        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $logSaveCountDay = Option::get(Helper::MODULE_ID, 'logSaveCountDay', "5");
        $mainLogSaveCountDay = Option::get(Helper::MODULE_ID, 'mainLogSaveCountDay', "10");
        $maxSizeLogsInGB = Option::get(Helper::MODULE_ID, "maxSizeLogsInGB", "5");

        return [
            "isCollectDetailLogs" => $isCollectDetailLogs,
            "logSaveCountDay" => $logSaveCountDay,
            "mainLogSaveCountDay" => $mainLogSaveCountDay,
            "maxSizeLogsInGB" => $maxSizeLogsInGB
        ];
    }

    public function getLogByParamsAction(array $params): array
    {
        $typeLog = $params['typeLog'];
        $isDetail = !!intval($params['isDetail']);
        $page = (intval($params['page']) > 0 ? $params['page'] : 1);
        $date = $params['date'];

        $preloadInfo = $this->getCommonInfo($typeLog, $isDetail);

        return array_merge(
            ["params" => $params],
            ["detail" => $isDetail],
            $this->getLogSettings(),
            $preloadInfo,
            $this->getLogAppByParams($typeLog, $preloadInfo['listLogFiles'], $date, $page, $isDetail)
        );
    }

    public function getCommonInfo($typeLog, $isDetailMode): array
    {
        $listSelectItems = $this->getListTypeLogs();
        $formatListFiles = [];
        $firstLogDate = '';
        $lastLogDate = '';

        if ($typeLog) {
            $listAllFilesLogByEntity = glob(Helper::clearRootPath($_SERVER['DOCUMENT_ROOT']) . Logger::PATH_TO_DIR . '/' . $typeLog . '/*');

            $patternFiles = $isDetailMode ? Logger::PATTERN_FILE_NAME_DETAIL_LOG : Logger::PATTERN_FILE_NAME_SIMPLE_LOG;
            foreach ($listAllFilesLogByEntity as $pathToFileLog) {
                $arMatch = [];
                if (preg_match($patternFiles, basename($pathToFileLog), $arMatch)) {
                    [2 => $day, 3 => $month, 4 => $year] = $arMatch;
                    $formatListFiles[] = [
                        'date' => "$day.$month.$year",
                        'path' => $pathToFileLog
                    ];
                }
            }

            if (!empty($formatListFiles)) {
                usort($formatListFiles, function ($firstItem, $secondItem) {
                    $firstDate = strtotime($firstItem["date"]);
                    $secondDate = strtotime($secondItem["date"]);

                    return $firstDate - $secondDate;
                });

                $firstLogDate = $formatListFiles[0]['date'];
                $lastLogDate = $formatListFiles[count($formatListFiles) - 1]['date'];
            }
        }

        return [
            "pattern" => $patternFiles,
            "idDetail" => $isDetailMode,
            "listSelectItems" => $listSelectItems,
            "listLogFiles" => $formatListFiles,
            "firstDate" => $firstLogDate,
            "lastDate" => $lastLogDate,
        ];
    }

    public function getLogAppByParams($typeLog, $listLogFiles, $date, $page, $isDetailMode = false): array
    {
        $findFileLog = array_values(array_filter($listLogFiles, function ($arFileLog) use ($date) {
            return $arFileLog['date'] == $date;
        }));

        $textLines = [];
        $isEndFile = true;

        if (!empty($findFileLog)) {
            $logReader = new LogReader(
                $findFileLog[0]['path'],
                Logger::DEFAULT_CHUNK_REED
            );

            $logReader->setPage($page);
            $textLines = $logReader->processStrings();
            $isEndFile = $logReader->getIsEndLog();
        }

        return [
            "fileLog" => $findFileLog[0]['path'],
            "linkDownloadFile" => str_replace(Helper::clearRootPath($_SERVER['DOCUMENT_ROOT']), '', $findFileLog[0]['path']),
            "textLines" => $textLines,
            "isEndRead" => $isEndFile,
        ];
    }

    public function getNextContentAction(array $params): array
    {
        $logReader = new LogReader($params['file'], 6);
        $logReader->setPage($params['page']);

        return [
            "textLines" => $logReader->processStrings(),
            "isEndRead" => $logReader->getIsEndLog()
        ];
    }

    public function saveSettingsLogsAction(array $params): array
    {
        Option::set(Helper::MODULE_ID, "isCollectDetailLogs", intval($params['isDetailLogsEnabled']) ?? 0);
        Option::set(Helper::MODULE_ID, "logSaveCountDay", (intval($params['countDaysSave']) > 0 ? intval($params['countDaysSave']) : 5));
        Option::set(Helper::MODULE_ID, "mainLogSaveCountDay", (intval($params['countDaysSaveMainLogs']) > 0 ? intval($params['countDaysSaveMainLogs']) : 10));
        Option::set(Helper::MODULE_ID, "maxSizeLogsInGB", (floatval($params['maxSizeLogsInGB']) > 0 ? floatval($params['maxSizeLogsInGB']) : 5));

        $this->infoSettingsLogWithUser("SAVE_LOGS_MAIN_SETTINGS");

        return $this->getLogSettings();
    }

    public function processLogFilesByFilter(array $params, callable $handler)
    {
        $arFilterLogs = [];

        switch ($params['typeFilter']) {
            case 'all':
                break;
            case 'byDate':
                if (!$params['firstDate']) {

                    return false;
                }
                $arFilterLogs['firstDate'] = $params['firstDate'];
                break;
            case 'byInterval':
                if (!$params['firstDate'] || !$params['lastDate']) {

                    return false;
                }
                $arFilterLogs = [
                    'firstDate' => $params['firstDate'],
                    'lastDate' => $params['lastDate']
                ];
                break;
        }

        if ($params['entity'] && ($params['entity'] != 'all')) {
            $listLoggers[$params['entity']] = LoggerFactory::createFromEntity(
                $params['entity'],
                $_SERVER['DOCUMENT_ROOT']
            );
        } else {
            $listLoggers = [
                "products" => new ProductLogger($_SERVER['DOCUMENT_ROOT']),
                "orders" => new OrderLogger($_SERVER['DOCUMENT_ROOT']),
                "sections" => new SectionLogger($_SERVER['DOCUMENT_ROOT']),
                "bundles" => new BundleLogger($_SERVER['DOCUMENT_ROOT']),
                "variants" => new VariantLogger($_SERVER['DOCUMENT_ROOT']),
                "discounts" => new DiscountLogger($_SERVER['DOCUMENT_ROOT']),
                "images" => new ImageLogger($_SERVER['DOCUMENT_ROOT']),
                "quantity" => new QuantityLogger($_SERVER['DOCUMENT_ROOT']),
            ];
        }

        if (isset($params['typeLog'])) {
            switch ($params['typeLog']) {
                case "simple":
                    $arFilterLogs['isDetail'] = false;
                    break;
                case "detail":
                    $arFilterLogs['isSimple'] = false;
                    break;
            }
        }

        /** @var Logger $logger */
        foreach ($listLoggers as $code => $logger) {
            if (!empty($arFilterLogs)) {
                $logger->setFilterLogList($arFilterLogs);
            }

            $logger->calculateLogFiles();

            $handler($logger, $code);
        }

        return true;
    }

    public function getFilterLogManagerAction(array $params): array
    {
        $arResult = [];
        $processResult = $this->processLogFilesByFilter($params, function (Logger $logger, $codeEntity) use (&$arResult) {
            $arResult[$codeEntity] = $logger->getInfoLogs();
        });

        return [
            'action' => $processResult ? 'render' : 'skip',
            'logsSummary' => $arResult
        ];
    }

    public function dropLogsAction(array $params): array
    {
        $this->processLogFilesByFilter($params, function (Logger $logger) use (&$arResult) {
            $listFiles = $logger->getListFiles();
            foreach ($listFiles as $dropFile) {
                unlink($dropFile);
            }
        });

        unset($params['entity']);
        unset($params['typeLog']);

        $arResult = [];
        $processResult = $this->processLogFilesByFilter($params, function (Logger $logger, $codeEntity) use (&$arResult) {
            $arResult[$codeEntity] = $logger->getInfoLogs();
        });

        $this->infoSettingsLogWithUser("DROP_LOG_FILES_BY_PARAMS", [
            "#ENTITY#" => $params["entity"],
            "#TYPE_LOG#" => $params["typeLog"],
            "#TYPE_FILTER#" => $params["typeFilter"],
            "#FIRST_DATE#" => $params["firstDate"],
            "#LAST_DATE#" => $params["lastDate"],
        ]);

        return [
            'action' => $processResult ? 'render' : 'skip',
            'logsSummary' => $arResult
        ];
    }

    public function configureActions()
    {
        return [
            "saveSettingsLogs" => [],
            "getNextContent" => [],
            "getLogByParams" => [],
            "getFilterLogManager" => [],
            "dropLogsAction" => []
        ];
    }
}