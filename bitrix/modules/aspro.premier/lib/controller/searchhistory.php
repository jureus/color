<?php

namespace Aspro\Premier\Controller;

use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

class SearchHistory extends \Bitrix\Main\Engine\Controller
{
    public function configureActions()
    {
        return [
            'getItems' => [
                'prefilters' => [],
            ],
            'removeItems' => [
                'prefilters' => [],
            ],
            'cleanItems' => [
                'prefilters' => [],
            ],
        ];
    }

    public function getItemsAction(): array
    {
        $arResult = [
            'userId' => 0,
            'items' => [],
        ];

        try {
            if (!check_bitrix_sessid()) {
                throw new \Exception(Loc::getMessage('INVALID_SESSION_ID'));
            }

            if (Loader::includeModule('aspro.smartsearch')) {
                $arResult['userId'] = \Aspro\SmartSearch\History::getInstance()->getUserId();
                $arResult['items'] = \Aspro\SmartSearch\History::getInstance()->getItems();
            }
        }
        catch (\Exception $e) {
            $this->addError(new Error($e->getMessage()));
        }

        return $arResult;
    }

    public function removeItemsAction(string $query): array
    {
        $arResult = [
            'userId' => 0,
            'items' => [],
        ];

        try {
            if (!check_bitrix_sessid()) {
                throw new \Exception(Loc::getMessage('INVALID_SESSION_ID'));
            }
    
            if (Loader::includeModule('aspro.smartsearch')) {
                \Aspro\SmartSearch\History::getInstance()->removeItems($query);
                $arResult['userId'] = \Aspro\SmartSearch\History::getInstance()->getUserId();
                $arResult['items'] = \Aspro\SmartSearch\History::getInstance()->getItems();
            }
        }
        catch (\Exception $e) {
            $this->addError(new Error($e->getMessage()));
        }

        return $arResult;
    }
 
    public function cleanItemsAction(): array
    {
        $arResult = [
            'userId' => 0,
            'items' => [],
        ];

        try {
            if (!check_bitrix_sessid()) {
                throw new \Exception(Loc::getMessage('INVALID_SESSION_ID'));
            }

            if (Loader::includeModule('aspro.smartsearch')) {
                \Aspro\SmartSearch\History::getInstance()->cleanItems();
                $arResult['userId'] = \Aspro\SmartSearch\History::getInstance()->getUserId();
                $arResult['items'] = \Aspro\SmartSearch\History::getInstance()->getItems();
            }
        }
        catch (\Exception $e) {
            $this->addError(new Error($e->getMessage()));
        }

        return $arResult;
    }
}
