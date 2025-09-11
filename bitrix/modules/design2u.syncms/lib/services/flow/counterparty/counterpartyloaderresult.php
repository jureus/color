<?php

namespace Design2u\Syncms\Services\Flow\Counterparty;

use Design2u\Syncms\Services\Flow\Interfaces\ETLResultInterface;

class CounterpartyLoaderResult implements ETLResultInterface
{
    private array $mainResult = [];
    private string $synchAction;
    private string $synchError = "";
    private array $msResult = [];
    private array $siteResult = [];

    public function getResult(): array
    {
        return $this->mainResult;
    }

    public function setMainResult($createResult): self
    {
        $this->mainResult = $createResult;

        return $this;
    }

    public function getSynchAction(): string
    {
        return $this->synchAction;
    }

    public function setSynchAction(string $synchAction): self
    {
        $this->synchAction = $synchAction;

        return $this;
    }

    public function setSynchError(mixed $errorLine): self
    {
        $this->synchError = $errorLine;

        return $this;
    }

    public function getSynchError(): string
    {
        return $this->synchError;
    }

    public function setMSResult(array $msResult): self
    {
        $this->msResult = $msResult;

        return $this;
    }

    public function setSiteResult(array $siteResult): self
    {
        $this->siteResult = $siteResult;

        return $this;
    }

    public function getMSResult(): array
    {
        return $this->msResult;
    }

    public function getSiteResult(): array
    {
        return $this->siteResult;
    }
}