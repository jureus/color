<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Site\Options;

class Settings implements SettingsInterface
{
    private int $iblockID;
    private int $stepSyncSections;
    private array $listFoldersToUpload;
    private string $modeProcessingSections;

    public function __construct()
    {
        $this->iblockID = (int)Option::get(Helper::MODULE_ID, 'aprixit_sync_id_iblock_prod', 0);
        $this->stepSyncSections = (int)Option::get(Helper::MODULE_ID, 'aprixit_sync_folder_steps', 500);
        $this->listFoldersToUpload = Options::getListSettingsByOptionName('aprixit_sync_prod_folders_ms');
        if (!empty($this->listFoldersToUpload)) {
            $this->listFoldersToUpload = Helper::getClearListSectionsByListSectionsPathName($this->listFoldersToUpload);
        }
        $this->modeProcessingSections = Option::get(Helper::MODULE_ID, "modeProcessingSections", "onlyNested");
    }

    public function getIblockID(): int
    {
        return $this->iblockID;
    }

    public function getStepSyncSections(): int
    {
        return $this->stepSyncSections;
    }

    public function getListFoldersToUpload(): array
    {
        return $this->listFoldersToUpload;
    }

    public function getModeProcessingSections(): string
    {
        return $this->modeProcessingSections;
    }
}