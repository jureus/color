<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\Configurations\Products as MSCatalogSettings;
use Design2u\Syncms\Exceptions\SkipProcessException;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\Logger\LoggerFactory;
use Design2u\Syncms\MS\MSResponseException;

abstract class AbstractHandler
{
    protected string $entity;
    protected string $href;
    protected string $action;
    protected Logger $logger;
    protected MSCatalogSettings $catalogSettings;

    public function __construct(string $entity, string $href, string $action)
    {
        $this->entity = $entity;
        $this->href = $href;
        $this->action = $action;
        $isCollectDetailLog = (bool)Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->logger = LoggerFactory::createFromEntity($entity, Application::getDocumentRoot())->setIsWriteToDetailLog($isCollectDetailLog);
        $this->catalogSettings = new MSCatalogSettings();
    }

    public function handle(): bool
    {
        $GLOBALS['MS_WEBHOOK'] = true;

        $this->logger->info(Loc::getMessage("BEGIN_WEBHOOK_PATTERN", [
            '#ACTION#' => Loc::getMessage("ACTION_LANG_CREATE"),
            '#ENTITY#' => Loc::getMessage("TITLE_LANG_" . strtoupper($this->entity)),
            '#PATH#' => $this->href
        ]));

        $result = false;
        try {
            switch ($this->action) {
                case "CREATE":
                    $result = $this->createHandler();
                    break;
                case "UPDATE":
                    $result = $this->updateHandler();
                    break;
                case "DELETE":
                    $result = $this->deleteHandler();
                    break;
            }
        } catch (SkipProcessException $skipException) {
            $result = true;
            $this->logger->info(Loc::getMessage("SKIP_PROCESS_TITLE", [
                "#REASON#" => $skipException->getReason()
            ]));
        } catch (\Throwable $exception) {
            if (
                get_class($exception) == MSResponseException::class &&
                str_starts_with($exception->getRequestUrl(), $this->href) &&
                $exception->getStatusResponse() == 404
            ) {
                $result = true;
            }

            $this->logger->info(Loc::getMessage("ERROR_WEBHOOK_PROCESS", [
                "#ENTITY#" => $this->entity,
                "#PATH#"  => $this->href,
                "#MESSAGE#" => $exception->getMessage()
            ]));
            $this->logger->infoDetail(Loc::getMessage('ERROR_WEBHOOK_SOURCE') . $exception->getFile() . ': ' . $exception->getLine());
            $this->logger->infoDetail(Loc::getMessage('ERROR_WEBHOOK_BACKTRACE') . $exception->getTraceAsString());
        }

        $this->logger->info(Loc::getMessage("END_WEBHOOK_PATTERN", [
            '#ACTION#' => Loc::getMessage("ACTION_LANG_UPDATE"),
            '#ENTITY#' => Loc::getMessage("TITLE_LANG_" . strtoupper($this->entity)),
            '#PATH#' => $this->href
        ]));

        return $result;
    }

    public function deleteHandler(): bool
    {
        return true;
    }
}