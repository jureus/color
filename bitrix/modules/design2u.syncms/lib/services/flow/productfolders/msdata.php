<?php

namespace Design2u\Syncms\Services\Flow\ProductFolders;

use Design2u\Syncms\Services\Flow\Interfaces\DataSourceInterface;

class MSData implements DataSourceInterface
{
    private array $listSections;
    private array $arMSSection = [];
    private string $hrefMSProductFolder = '';

    public function setListSections(array $listSections)
    {
        $this->listSections = $listSections;

        return $this;
    }

    public function getListSections(): array
    {
        return $this->listSections;
    }

    public function setMSSection($arMSSection): self
    {
        $this->arMSSection = $arMSSection;

        return $this;
    }

    public function getMSSection(): array
    {
        return $this->arMSSection;
    }

    public function setHrefMSProductFolder($hrefMSProductFolder): self
    {
        $this->hrefMSProductFolder = $hrefMSProductFolder;

        return $this;
    }

    public function getHrefMSProductFolder(): string
    {
        return $this->hrefMSProductFolder;
    }
}