<?php

namespace Design2u\Syncms\Services\WebhookHandlers;

use Bitrix\Main\Localization\Loc;
use CSyncProducts;
use Design2u\Syncms\Configurations\Sections;
use Design2u\Syncms\Exceptions\SkipProcessException;

class ProductFolder extends AbstractHandler implements EntityHandler
{
    private CSyncProducts $syncProductProcess;
    private Sections $sectionsConfiguration;

    public function __construct(string $entity, string $href, string $action)
    {
        $this->sectionsConfiguration = new Sections();
        parent::__construct($entity, $href, $action);
        $this->syncProductProcess = new CSyncProducts([], false);
    }

    public function createHandler(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        if (!empty($this->sectionsConfiguration->getSectionIDForProducts())) {
            throw (new SkipProcessException())->setReason(Loc::getMessage("SKIP_PROCESS_BY_REASON_SYNCH_TO_ONE_SECTION"));
        }

        $this
            ->syncProductProcess
            ->SetProductFolder($this->href);

        return true;
    }

    public function updateHandler(): bool
    {
        if (!$this->catalogSettings->getIsSyncGeneralCatalog()) {
            throw (new SkipProcessException())->setReason('Catalog synchronization is disabled.');
        }

        if (!empty($this->sectionsConfiguration->getSectionIDForProducts())) {
            throw (new SkipProcessException())->setReason(Loc::getMessage("SKIP_PROCESS_BY_REASON_SYNCH_TO_ONE_SECTION"));
        }

        $this
            ->syncProductProcess
            ->SetProductFolder($this->href);

        return true;
    }
}