<?php

namespace Aspro\Premier\Template\Epilog;

use Aspro\Premier\Product\Blocks as CustomBlocks;
use Aspro\Premier\Utils;
use CPremier as Solution;

class Blocks
{
    protected $excludedBlocks;

    public Blocks\Collection $beforeOrdered;
    public Blocks\Collection $afterOrdered;
    public Blocks\Collection $ordered;
    public Blocks\Collection $tabs;

    public function __construct(array $arBlocks = [], string $templatePath = '', ?CustomBlocks $customBlocks = null)
    {
        $excludedBlocks = $arBlocks['EXCLUDED'] ?: [];
        $ordered = $arBlocks['ORDERED'] ?: [];
        $tabs = $arBlocks['TABS'] ?: [];
        $afterOrdered = $arBlocks['AFTER_ORDERED'] ?: [];
        $beforeOrdered = $arBlocks['BEFORE_ORDERED'] ?: [];

        foreach (GetModuleEvents(Solution::moduleID, 'onBeforeAsproEpilogBlocks', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [&$afterOrdered, &$beforeOrdered, &$excludedBlocks, $templatePath]);
        }

        $tabs = array_diff($tabs, $afterOrdered, $beforeOrdered, $excludedBlocks);
        $this->tabs = new Blocks\Collection($tabs, $templatePath, $customBlocks);

        $ordered = array_diff($ordered, $tabs, $afterOrdered, $beforeOrdered, $excludedBlocks);
        $this->ordered = new Blocks\Collection($ordered, $templatePath, $customBlocks);

        $this->afterOrdered = new Blocks\Collection($afterOrdered, $templatePath, $customBlocks);
        $this->beforeOrdered = new Blocks\Collection($beforeOrdered, $templatePath, $customBlocks);

        foreach (GetModuleEvents(Solution::moduleID, 'onAfterAsproEpilogBlocks', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$this, $templatePath]);
        }
    }

    public static function showBlockTitle(?string $title = '', string $suffix = '', string $class = '')
    {
        if (!$title) {
            return;
        }

        $titleClass = ['switcher-title mb mb--24'];
        if ($class) {
            $titleClass[] = $class;
        }
        $titleClass = Utils::implodeClasses($titleClass);

        echo "<h3 class='".$titleClass."'>".$title.$suffix.'</h3>';
    }
}
