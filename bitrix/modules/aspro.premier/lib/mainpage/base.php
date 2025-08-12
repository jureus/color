<?php

namespace Aspro\Premier\Mainpage;

use CPremier as Solution;

abstract class Base
{
    const BLOCK_PREFIX = '';

    protected static $instance = null;

    protected string $indexType;
    protected array $order = [];

    protected function __construct()
    {
        $this->setIndexType();
        $this->setOrder();
    }

    public static function getInstance()
    {
        if (!static::$instance){
            static::$instance = new static();
        }

        return static::$instance;
    }

    public function getOrder(): array
    {
        return $this->order;
    }

    public function getIndexType(): string
    {
        return $this->indexType;
    }

    public function getPageType(string $type): string
    {
        return $type;
    }

    public function getFilePath(): string
    {
        return $this->getBaseFilePath().'_'.$this->getIndexType().'.php';
    }

    public function getIndexOptionsOrder(): array
    {
        $options = Solution::getFrontParametrValue('SORT_ORDER_'.static::BLOCK_PREFIX.'INDEX_TYPE_'.$this->getIndexType());

        return explode(',', $options);
    }

    public function getBlockName(string $name): string
    {
        return static::BLOCK_PREFIX.$name;
    }

    public function getThemeBlockOptions(string $name): array
    {
        return $this->getThemeIndexOptions()[$this->getBlockName($name)];
    }

    protected function setOrder()
    {
        $indexType = $this->getIndexType();
        $indexOptions = $this->getIndexOptions();

        if (isset($indexOptions['SUB_PARAMS'][$indexType])) {
            $this->order = $this->getIndexOptionsOrder();
            if ($this->order) {
                $arDiff = array_diff(
                    array_keys($indexOptions['SUB_PARAMS'][$indexType]),
                    $this->order
                );
                if ($arDiff) {
                    $this->order += $arDiff;
                }
            } else {
                $this->order = array_keys($indexOptions['SUB_PARAMS'][$indexType]);
            }
        }

        // event for manipulation arMainPageOrder
        foreach (GetModuleEvents(Solution::moduleID, 'OnAsproShowPageType', true) as $arEvent) {
            ExecuteModuleEventEx($arEvent, [$GLOBALS['arTheme'], &$this->order]);
        }
    }

    protected function setIndexType()
    {
        $this->indexType = Solution::getFrontParametrValue(static::BLOCK_PREFIX.'INDEX_TYPE');
    }

    protected function checkThemeOptions()
    {
        if (!$GLOBALS['arTheme']) {
            $GLOBALS['arTheme'] = $GLOBALS['APPLICATION']->IncludeComponent('aspro:theme.premier', '', [], false, ['HIDE_ICONS' => 'Y']);
        }
    }

    private function __wakeup()
    {
    }

    private function __clone()
    {
    }

    abstract protected function getBaseFilePath(): string;

    abstract protected function getIndexOptions(): array;

    abstract public function getThemeIndexOptions(): array;

}
