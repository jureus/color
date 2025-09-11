<?php

namespace Design2u\Syncms\Logger;

class LogReader
{
    private string $pathToFile;
    private int $chunkSize;
    private int $page = 1;
    private bool $isEndLog = false;

    public function __construct(string $fileName, int $chunkSize, string $dir = '')
    {
        $this->pathToFile = $dir . $fileName;
        $this->countLines = $this->getCountLines();
        $this->chunkSize = $chunkSize;
    }

    public function setPage(int $page)
    {
        $this->page = $page;
    }

    public function linesGenerator()
    {
        $fr = fopen($this->pathToFile, "r");
        while (!feof($fr)) {
            yield ftell($fr) => trim(fgets($fr));
        }
    }

    public function getCountLines(): int
    {
        $counter = 0;
        foreach ($this->linesGenerator() as $line) {
            $counter++;
        }

        return $counter;
    }

    public function processStrings(): array
    {
        $count = 1;
        $startLine = $this->countLines - ($this->chunkSize * $this->page);
        $endLine = $startLine + $this->chunkSize;

        $listLines = [];
        foreach ($this->linesGenerator() as $tell => $line) {
            if (!empty(trim($line)) && ($count >= $startLine) && ($count < $endLine)) {
                $listLines[] = $line;
                if (!$tell) {
                    $this->isEndLog = true;
                }
            }

            $count++;
        }

        return array_reverse($listLines);
    }

    public function getIsEndLog(): bool
    {
        return $this->isEndLog;
    }

    public function getPathToFile(): string
    {
        return $this->pathToFile;
    }
}