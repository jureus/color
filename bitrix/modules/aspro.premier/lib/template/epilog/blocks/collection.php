<?php

namespace Aspro\Premier\Template\Epilog\Blocks;

use Aspro\Premier\Product\Blocks as CustomBlocks;
use CPremier as Solution;

class Collection implements \Iterator, \ArrayAccess, \Countable
{
    public const EPILOG_BLOCKS_FOLDER_NAME = 'epilog_blocks';

    public const BLOCKS_ALIAS = [
        'link_goods' => 'link_brands_goods',
        'link_sections' => 'link_brands_sections',
        'list_goods' => 'link_landings_goods',
        'goods' => 'link_property_goods',
    ];

    public array $errors = [];
    protected string $templatePath;
    private array $_blocks = [];
    private ?CustomBlocks $customBlocks = null;

    public function __construct(array $arBlocks, string $templatePath, ?CustomBlocks $customBlocks = null)
    {
        $this->templatePath = $templatePath;
        $this->customBlocks = $customBlocks;
        $this->filter($arBlocks);
    }

    protected function filter(array $arBlocks)
    {
        $arIndexedBlocks = [];
        foreach ($arBlocks as $block) {
            $block = static::BLOCKS_ALIAS[$block] ?? $block;
            $blockPath = '/'.static::EPILOG_BLOCKS_FOLDER_NAME.'/'.$block.'.php';

            $absolutePath = '';

            $absolutePath = $this->getMobileBlockPath($blockPath);
            if (!$absolutePath) {
                $absolutePath = $this->getDesktopBlockPath($blockPath);
            }
            if (!$absolutePath && $this->customBlocks) {
                $absolutePath = $this->getCustomBlockPath($block);
            }

            if ($absolutePath) {
                $arIndexedBlocks[$block] = $absolutePath;
            } else {
                if (!$this->errors['NO_BLOCKS_FOUND']) {
                    $this->errors['NO_BLOCKS_FOUND'] = [];
                }

                $this->errors['NO_BLOCKS_FOUND'][] = $block;
            }
        }

        $this->_blocks = array_diff($arIndexedBlocks, ['']);
    }

    protected function getMobileBlockPath(string $block): string
    {
        if (!Solution::isMobileTemplate()) {
            return '';
        }

        $modulePath = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/'.Solution::moduleID.'/view/mobile'.$block;

        return match (true) {
            file_exists($modulePath) => $modulePath,
            default => '',
        };
    }

    protected function getDesktopBlockPath(string $block): string
    {
        $modulePath = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/'.Solution::moduleID.'/view'.$block;
        $includePath = $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include'.$block;
        $templatePath = $this->templatePath.$block;

        return match (true) {
            file_exists($templatePath) => $templatePath,
            file_exists($includePath) => $includePath,
            file_exists($modulePath) => $modulePath,
            default => '',
        };
    }

    protected function getCustomBlockPath(string $block): string
    {
        if (CustomBlocks::checkContent($this->customBlocks->items, $block)) {
            $wrapperFile = ($this->customBlocks->items[$block]['is_tab']) ? 'custom_tabs.php' : 'custom_blocks.php';

            $modulePath = $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/'.Solution::moduleID.'/view/'.static::EPILOG_BLOCKS_FOLDER_NAME.'/'.$wrapperFile;
            $includePath = $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/blocks/'.static::EPILOG_BLOCKS_FOLDER_NAME.'/'.$wrapperFile;


            return match (true) {
                file_exists($includePath) => $includePath,
                file_exists($modulePath) => $modulePath,
                default => '',
            };
        }
        return '';
    }

    protected function __wakeup()
    {
    }

    protected function __clone()
    {
    }

    /** Iterator */
    public function current()
    {
        return current($this->_blocks);
    }

    public function key(): string|int|null
    {
        return key($this->_blocks);
    }

    public function next(): void
    {
        next($this->_blocks);
    }

    public function rewind(): void
    {
        reset($this->_blocks);
    }

    public function valid(): bool
    {
        return $this->key() !== null;
    }

    /* ArrayAccess */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->_blocks[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->_blocks[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        is_null($offset) ? $this->_blocks[] = $value : $this->_blocks[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->_blocks[$offset]);
    }

    /* Countable */
    public function count(): int
    {
        return count($this->_blocks);
    }
}
