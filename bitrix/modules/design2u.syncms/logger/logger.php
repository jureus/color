<?php

namespace Design2u\Syncms\Logger;

use Bitrix\Main\Diag\FileLogger;
use Bitrix\Main\Diag\LogFormatterInterface;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Web\Json;

abstract class Logger
{
    const PATH_TO_DIR = '/upload/design2u.syncms/log';
    const NAME_DIR_JSON = 'json';
    const MAX_SIZE_LOG = 40000000;
    const PATTERN_FILE_NAME_SIMPLE_LOG = '/^([a-z]*)_log_([0-9]{2})_([0-9]{2})_([0-9]{4})\.log$/';
    const PATTERN_FILE_NAME_DETAIL_LOG = '/^([a-z]*)_log_([0-9]{2})_([0-9]{2})_([0-9]{4})_detail\.log$/';
    const DEFAULT_CHUNK_REED = 15;

    private $log;
    private $entityDir;
    private $rootDir;
    private $isWriteToDetailLog;
    private $dateLine;

    public function __construct(LogFormatterInterface $logFormatter, $rootDir, $nameEntityDir, $isWriteToDetailLog)
    {
        $this->entityDir = $nameEntityDir;
        $this->rootDir = $rootDir;
        $this->isWriteToDetailLog = $isWriteToDetailLog;
        $resultCheckDirectory =$this->checkOrRestoreDirectory();
        if ($resultCheckDirectory) {
            $this->dateLine = (new DateTime())->format('d_m_Y');
            $this->pathMainLog = $rootDir . self::PATH_TO_DIR . "/{$nameEntityDir}/{$nameEntityDir}_log_{$this->dateLine}.log";
            $this->pathDetailLog = $rootDir . self::PATH_TO_DIR . "/{$nameEntityDir}/{$nameEntityDir}_log_{$this->dateLine}_detail.log";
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

    public static function clearLogsByDate($daysAgo, $rootDir, $codeEntity)
    {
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

        foreach ($arDataTest as $arFilesWithCondition) {
            $pattern = $arFilesWithCondition['pattern'];

            array_walk($arFilesWithCondition['files'], function ($path) use ($pattern, $daysAgo) {
                $arPath = explode('/', $path);
                $fileName = $arPath[count($arPath) - 1];
                $arMatches = [];
                preg_match($pattern, $fileName, $arMatches);
                if (isset($arMatches[1]) && !empty($arMatches[1])) {

                    $dateTimeCurrentFile = new DateTime($arMatches[1], "d_m_Y");
                    $dateCompare = (new DateTime())->add("-{$daysAgo}D");
                    $diffTime = $dateCompare->getDiff($dateTimeCurrentFile);

                    if ($diffTime->invert) {
                        unlink($path);
                    }
                }
            });
        }
    }
}