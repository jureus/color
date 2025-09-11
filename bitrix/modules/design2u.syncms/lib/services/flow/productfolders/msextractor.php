<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Logger\Logger;
use Design2u\Syncms\MS\Endpoints\ProductFolder;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;
use Design2u\Syncms\Services\Flow\Interfaces\ExtractorInterface;
use Design2u\Syncms\Services\Flow\Interfaces\SettingsInterface;
use Design2u\Syncms\Services\Flow\Traits\HasLogger;
use Design2u\Syncms\Services\Flow\Traits\HasSettings;

class MSExtractor implements ExtractorInterface
{
    use HasLogger, HasSettings;

    private string $msHrefProductFolder = '';

    public function setMSHrefProductFolder($msHrefProductFolder): self
    {
        $this->msHrefProductFolder = $msHrefProductFolder;

        return $this;
    }

    public function extractDataMSByHref(string $msHrefProductFolder, Settings $settings): MSData
    {
        $msSection = new MSData();

        $responseMSSection = ProductFolder::createByDefaultConnection()
            ->setExpand("productFolder")
            ->setFullPath($msHrefProductFolder)
            ->jsonGet()
            ->getResponse();

        $msSection
            ->setMSSection($responseMSSection);

        $msSection->setHrefMSProductFolder($msHrefProductFolder);

        return $msSection;
    }

    public function extractAllByFilter($arFilter, Settings $settings): MSData
    {
        $msSections = new MSData();

        $listAllSections = ProductFolder::createByDefaultConnection()
            ->getAllEntitiesByFilter($arFilter, $settings->getStepSyncSections());

        $msSections->setListSections($listAllSections);

        return $msSections;
    }

    private function isFirstLevelSection(array $msSection): bool
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();
        if (empty($settings->getListFoldersToUpload())) {
            return empty($msSection['productFolder']);
        }

        if ($settings->getModeProcessingSections() == 'onlyNested') {
            return in_array($msSection['pathName'], $settings->getListFoldersToUpload());
        }

        $isFind = false;
        foreach ($settings->getListFoldersToUpload() as $optionNameMSFolder) {
            if (str_contains($optionNameMSFolder, '/')) {
                $arPathNameSettingsTitle = explode("/", $optionNameMSFolder);
                $cleanTitleSettingsFolderName = $arPathNameSettingsTitle[count($arPathNameSettingsTitle) - 1];
                array_pop($arPathNameSettingsTitle);
                $prevPathName = implode("/", $arPathNameSettingsTitle);
            } else {
                $cleanTitleSettingsFolderName = $optionNameMSFolder;
                $prevPathName = "";
            }

            if ($msSection['name'] == $cleanTitleSettingsFolderName && $msSection['pathName'] == $prevPathName) {
                $isFind = true;
                break;
            }
        }

        return $isFind;
    }

    public function getExtractData(): DataSourceInterface
    {
        /** @var Settings $settings */
        $settings = $this->getSettings();

        if (!empty($this->msHrefProductFolder)) {

            return $this->extractDataMSByHref($this->msHrefProductFolder, $settings);
        } else {
            $msSections = new MSData();

            $arFilter = [
                "archived" => "false"
            ];

            $msProductFolder = ProductFolder::createByDefaultConnection()
                ->setLimit($settings->getStepSyncSections())
                ->setFilter($arFilter);

            $listAllSections = $msProductFolder
                ->getAllEntities();

            if (!empty($settings->getListFoldersToUpload())) {
                $formatListFolders = [];
                $mas_fold = [];
                foreach ($listAllSections as $key_f => $folder) {
                    if ($this->isFirstLevelSection($folder)) {
                        $temp_mass = [
                            'href' => $folder['meta']['href']
                        ];
                        $formatListFolders[] = $folder;
                        $mas_fold[0][$folder['externalCode']] = $temp_mass;
                        unset($listAllSections[$key_f]);
                    }
                }

                $key_to_folder = 0;
                while (!empty($listAllSections)) {
                    $isFindFolder = false;
                    foreach ($mas_fold[$key_to_folder] as $folder) {
                        foreach ($listAllSections as $key_all => $fold_from_all) {
                            if ($folder['href'] == $fold_from_all['productFolder']['meta']['href']) {
                                $temp_mass = [
                                    'href' => $fold_from_all['meta']['href']
                                ];
                                $formatListFolders[] = $fold_from_all;
                                $mas_fold[$key_to_folder + 1][$fold_from_all['externalCode']] = $temp_mass;
                                unset($listAllSections[$key_all]);
                                $isFindFolder = true;
                            }
                        }
                    }
                    $key_to_folder++;

                    if (!$isFindFolder) {
                        break;
                    }
                }

                $listAllSections = $formatListFolders;
            }

            $msSections->setListSections($listAllSections);

            return $msSections;
        }
    }

    public function setSourceData(DataSourceInterface $dataSource): ExtractorInterface
    {
        return $this;
    }
}