<?php

namespace Design2u\Syncms\Logger;

use Bitrix\Main\DB\Exception;
use Bitrix\Main\Diag\FileLogger;
use Bitrix\Main\Diag\LogFormatterInterface;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Helper;

abstract class Logger
{
    const PATH_TO_DIR = '/upload/design2u.syncms/log';
    const NAME_DIR_JSON = 'json';
    const MAX_SIZE_LOG = 40000000;
    const PATTERN_FILE_NAME_SIMPLE_LOG = '/^([a-z]*)_log_([0-9]{2})_([0-9]{2})_([0-9]{4})\.log$/';
    const PATTERN_NAME_SIMPLE_LOG = '/^#ENTITY#_log_#DATE_PLACEHOLDER#\.log$/';
    const PATTERN_FILE_NAME_DETAIL_LOG = '/^([a-z]*)_log_([0-9]{2})_([0-9]{2})_([0-9]{4})_detail\.log$/';
    const PATTERN_NAME_DETAIL_LOG = '/^#ENTITY#_log_#DATE_PLACEHOLDER#_detail\.log$/';
    const PATTERN_JSON_DIR_ASSETS_LOG = '/^#ENTITY#_log_#DATE_PLACEHOLDER#_detail\.log$/';
    const DEFAULT_CHUNK_REED = 15;

    private $log;
    private $entityDir;
    private $rootDir;
    private $isWriteToDetailLog;
    private $dateLine;
    protected $filter = [
        "isSimple" => true,
        "isDetail" => true,
    ];
    private $listFiles;

    public function __construct(LogFormatterInterface $logFormatter, $rootDir, $nameEntityDir, $isWriteToDetailLog)
    {
        $this->entityDir = $nameEntityDir;
        $this->rootDir = Helper::clearRootPath($rootDir);
        $this->isWriteToDetailLog = $isWriteToDetailLog;
        $resultCheckDirectory =$this->checkOrRestoreDirectory();
        if ($resultCheckDirectory) {
            $this->dateLine = (new DateTime())->format('d_m_Y');
            $this->pathMainLog = $this->rootDir . self::PATH_TO_DIR . "/{$nameEntityDir}/{$nameEntityDir}_log_{$this->dateLine}.log";
            $this->pathDetailLog = $this->rootDir . self::PATH_TO_DIR . "/{$nameEntityDir}/{$nameEntityDir}_log_{$this->dateLine}_detail.log";
            $this->log = new FileLogger($this->pathMainLog, self::MAX_SIZE_LOG);
            $this->log->setFormatter($logFormatter);
            $this->detailLog = new FileLogger($this->pathDetailLog, self::MAX_SIZE_LOG);
            $this->detailLog->setFormatter($logFormatter);
        }
    }
    
    public function info($message, $context = [])
    {
        $this->log->info($this->convertToString($message), $context);
        $this->infoDetail($message, $context);
    }

    public function convertToString($message)
    {
        if (is_string($message)) {

            return $message;
        }

        if (is_array($message)) {

            return Json::encode($message);
        }

        return print_r($message, true);
    }

    public function infoSmart($data, $message, $source = [])
    {
        if ($this->isWriteToDetailLog) {
            $fileName = uniqid() . "_" . $this->dateLine . ".json";
            $fullPath = $this->rootDir . self::PATH_TO_DIR . '/' . $this->entityDir . '/' . self::NAME_DIR_JSON . "/" . $fileName;
            $sitePath = self::PATH_TO_DIR . '/' . $this->entityDir . '/' . self::NAME_DIR_JSON . "/" . $fileName;
            $contentLine = is_array($data) ? Json::encode($data) : $data;
            file_put_contents($fullPath, $contentLine);
            $titleLinkDownload = Loc::getMessage('TITLE_LINK_MORE');
            $this->infoDetail("{message}: <a target=\"_blank\" href=\"{path}\">{title}</a>", ["message" => $message, "path" => $sitePath, "title" => $titleLinkDownload], $source);
        }
    }

    public function infoDetail($message, $context = [], $source = [])
    {
        if ($this->isWriteToDetailLog) {
            $additionalSuffix = !empty($source) ? ' (' . implode(': ', $source) . ')' : '';
            $this->detailLog->info($this->convertToString($message) . $additionalSuffix, $context);
        }
    }

    public function checkOrRestoreDirectory()
    {
        $fullPath = self::PATH_TO_DIR . '/' . $this->entityDir;
        if ($this->isWriteToDetailLog) {
            $fullPath .= '/' . self::NAME_DIR_JSON;
        }
        $arPathDir = array_diff(explode("/", $fullPath), [""]);
        $linePath = '/';
        foreach ($arPathDir as $dirName) {
            $linePath .= $dirName;
            if (!file_exists($this->rootDir . $linePath)) {
                mkdir($this->rootDir . $linePath);
            }
            $linePath .= "/";
        }
        
        return file_exists($this->rootDir . $fullPath);
    }

    public static function clearLogsByDate($mainLogsDaysAgo, $detailLogsDaysAgo, $rootDir, $codeEntity)
    {
        $rootDir = Helper::clearRootPath($rootDir);

        $arDataTest = [
            'logs' => [
                'files' => glob($rootDir . self::PATH_TO_DIR . "/" . $codeEntity . "/*.log", GLOB_BRACE),
                'pattern' => '/' . $codeEntity . '_log_([0-9]{1,2}_[0-9]{1,2}_[0-9]{4})\.log/'
            ],
            'detail_logs' => [
                'files' => glob($rootDir . self::PATH_TO_DIR . "/" . $codeEntity . "/*.log", GLOB_BRACE),
                'pattern' => '/' . $codeEntity . '_log_([0-9]{1,2}_[0-9]{1,2}_[0-9]{4})_detail\.log/'
            ],
            'responses' => [
                'files' => glob($rootDir . self::PATH_TO_DIR . "/" . $codeEntity . "/json/*.json", GLOB_BRACE),
                'pattern' => '/[0-9a-z]{13}_([0-9]{1,2}_[0-9]{1,2}_[0-9]{4})\.json/'
            ]
        ];

        $arDaysByType = [
            "logs" => $mainLogsDaysAgo,
            "detail_logs" => $detailLogsDaysAgo,
            "responses" => $detailLogsDaysAgo,
        ];

        foreach ($arDataTest as $codeTypeFile => $arFilesWithCondition) {
            $pattern = $arFilesWithCondition['pattern'];

            array_walk($arFilesWithCondition['files'], function ($path) use ($pattern, $codeTypeFile, $arDaysByType) {
                $arPath = explode('/', $path);
                $fileName = $arPath[count($arPath) - 1];
                $arMatches = [];
                preg_match($pattern, $fileName, $arMatches);
                if (isset($arMatches[1]) && !empty($arMatches[1])) {

                    $dateTimeCurrentFile = new DateTime($arMatches[1], "d_m_Y");
                    $dateCompare = (new DateTime())->add("-$arDaysByType[$codeTypeFile]D");
                    $diffTime = $dateCompare->getDiff($dateTimeCurrentFile);

                    if ($diffTime->invert) {
                        unlink($path);
                    }
                }
            });
        }
    }

    public function setFilterLogList(array $filterParams)
    {
        if (isset($filterParams['isSimple'])) {
            $this->filter['isSimple'] = $filterParams['isSimple'];
        }

        if (isset($filterParams['isDetail'])) {
            $this->filter['isDetail'] = $filterParams['isDetail'];
        }

        if (isset($filterParams['firstDate']) && isset($filterParams['lastDate'])) {
            $this->filter['dates'] = Helper::getListDatesByParams($filterParams['firstDate'], $filterParams['lastDate']);
        } elseif (isset($filterParams['firstDate'])) {
            $this->filter['dates'] = Helper::getListDatesByParams($filterParams['firstDate']);
        }

        return $this;
    }

    public function getFilter(): array
    {
        return $this->filter;
    }

    public function calculateLogFiles()
    {
        $arResult = [];
        $entityFolder = $this->rootDir . self::PATH_TO_DIR . '/' . static::CODE_ENTITY . '/';

        if (!empty($this->filter)) {
            if ($this->filter['isDetail']) {
                $arResult['detailLog'] = $entityFolder . static::CODE_ENTITY . "_log_#DATE_LOG#_detail.log";
                $arResult['detailJsonLog'] =  $entityFolder . "json/*#DATE_LOG#.json";
            }

            if ($this->filter['isSimple']) {
                $arResult['simpleLog'] = $entityFolder . static::CODE_ENTITY . "_log_#DATE_LOG#.log";
            }

            if (isset($this->filter['dates']) && !empty($this->filter['dates'])) {
                foreach ($arResult as &$patternPath) {
                    $patternPath = array_map(function ($date) use ($patternPath) {
                        return str_replace("#DATE_LOG#", $date, $patternPath);
                    }, $this->filter['dates']);
                }
            } else {
                foreach ($arResult as &$patternPath) {
                    $patternPath = [
                        str_replace("#DATE_LOG#", "??_??_????", $patternPath)
                    ];
                }
            }
        }

        $this->listFiles = glob("{" . implode(
                ',',
                array_merge(
                    $arResult['detailLog'] ?? [],
                    $arResult['detailJsonLog'] ?? [],
                    $arResult['simpleLog'] ?? []
                )
            ) . '}', GLOB_BRACE);

        return $this;
    }

    public function getInfoLogs(): array
    {
        $arSizes = [
            'detail' => 0,
            'simple' => 0
        ];

        if (!empty($this->listFiles)) {
            foreach ($this->listFiles as $filePath) {
                if (preg_match('/\/json\//', $filePath) || preg_match('/_detail.log$/', $filePath)) {
                    $arSizes['detail'] += filesize($filePath);
                } else {
                    $arSizes['simple'] += filesize($filePath);
                }
            }
        }

        return $arSizes;
    }

    public function getListFiles()
    {
        return $this->listFiles;
    }


    public function setIsWriteToDetailLog($isWriteToDetailLog): self
    {
        $this->isWriteToDetailLog = $isWriteToDetailLog;

        return $this;
    }
}