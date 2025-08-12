<?php

namespace Aspro\Premier\Controller;

use Aspro\Premier\Stories as SolutionStories;
use Bitrix\Main\Component\ParameterSigner;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use CPremier as Solution;
use CPremierCache as SolutionCache;
use CPremierCondition as SolutionCondition;

class Stories extends \Bitrix\Main\Engine\Controller
{
    public function configureActions()
    {
        return [
            'show' => [
                'prefilters' => [],
            ],
            'getItems' => [
                'prefilters' => [],
            ],
        ];
    }

    public function showAction(int $id, string $params): ?array
    {
        if (!check_bitrix_sessid()) {
            $this->addError(new Error(Loc::getMessage('INVALID_SESSION_ID')));
        }

        if (!$id) {
            $this->addError(new Error(Loc::getMessage('INVALID_SECTION_ID')));
        }

        $signer = new ParameterSigner();
        $arParams = $signer->unsignParameters('stories', $params);

        if (!$arParams['IBLOCK_ID']) {
            $this->addError(new Error(Loc::getMessage('INVALID_IBLOCK_ID')));
        }

        if ($this->getErrors()) {
            return null;
        }

        \Bitrix\Main\Loader::includeModule('iblock');

        $arSections = SolutionStories::getStoriesSections([
            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
            'SORT_DATA' => $arParams['STORIES_SORT'],
        ]);

        if (!$arSections) {
            $this->addError(new Error(Loc::getMessage('STROIES_NOT_FOUND')));
        }

        if ($this->getErrors()) {
            return null;
        }

        return $arSections;
    }

    public function getItemsAction(int $id, string $params): ?string
    {
        $signer = new ParameterSigner();
        $arParams = $signer->unsignParameters('stories', $params);

        if (!check_bitrix_sessid()) {
            $this->addError(new Error(Loc::getMessage('INVALID_SESSION_ID')));
        }

        if (!$arParams['IBLOCK_ID']) {
            $this->addError(new Error(Loc::getMessage('INVALID_SESSION_ID')));
        }

        if ($this->getErrors()) {
            return null;
        }

        $content = SolutionStories::getPopoverContent(
            static::getStoryItemsFilter($id, (int) $arParams['IBLOCK_ID']),
            $arParams['ITEMS_PARAMS'] ?? []
        );
        if (empty($content)) {
            $this->addError(new Error(Loc::getMessage('STORIES_NOT_FOUND')));

            return null;
        }

        return $content;
    }

    protected static function getStoryItemsFilter(int $id, int $iblockID): array
    {
        $item = SolutionCache::CIBlockElement_GetList(
            [
                'CACHE' => [
                    'TAG' => SolutionCache::GetIBlockCacheTag($iblockID),
                ],
            ],
            [
                'ID' => $id,
                'IBLOCK_ID' => $iblockID,
            ],
            false,
            false,
            ['ID', 'PROPERTY_LINK_GOODS', 'PROPERTY_LINK_GOODS_FILTER']
        );
        $item = reset($item);

        if ($item['PROPERTY_LINK_GOODS_FILTER_VALUE']) {
            if ($customFilter = Json::decode(htmlspecialchars_decode($item['PROPERTY_LINK_GOODS_FILTER_VALUE']))) {
                try {
                    $cond = new SolutionCondition();
                    $filter = $cond->parseCondition($customFilter, []);

                    if (!empty($filter)) {
                        $arCatalogID = static::getItemsIDByFilter($filter, Solution::getFrontParametrValue('CATALOG_IBLOCK_ID'));
                        $arOffersFilter = array_filter($filter, fn ($key) => $key === 'ID', ARRAY_FILTER_USE_KEY);
                        $arOfferID = !empty($arOffersFilter) ? static::getItemsIDByFilter($arOffersFilter, Solution::getFrontParametrValue('CATALOG_SKU_IBLOCK_ID')) : [];

                        $arFilter = [];

                        if ($arCatalogID) {
                            $arFilter['ID'] = $arCatalogID;
                        }

                        if ($arOfferID) {
                            if ($arOffersProducts = \CCatalogSKU::getProductList($arOfferID)) {
                                if (!$arFilter['ID']) {
                                    $arFilter['ID'] = [];
                                }

                                $arFilter['OFFERS_ID'] = [];

                                foreach ($arOffersProducts as $offerId => $arOfferProduct) {
                                    $arFilter['OFFERS_ID'][] = $offerId;
                                    $arFilter['ID'][] = $arOfferProduct['ID'];
                                }
                            }
                        }

                        return $arFilter;
                    }
                } catch (\Bitrix\Main\SystemException $exception) {
                    return [];
                }
            }
        }

        if ($item['PROPERTY_LINK_GOODS_VALUE']) {
            return ['ID' => (array) $item['PROPERTY_LINK_GOODS_VALUE']];
        }

        return [];
    }

    protected static function getItemsIDByFilter(array $filter, int $iblockID): array
    {
        $rsElements = SolutionCache::CIBlockElement_GetList(
            [
                'CACHE' => [
                    'TAG' => SolutionCache::GetIBlockCacheTag($iblockID),
                    'GROUP' => ['ID'],
                    'MULTI' => 'N',
                ],
            ],
            array_merge(
                [
                    'IBLOCK_ID' => $iblockID,
                    'ACTIVE' => 'Y',
                ],
                $filter
            ),
            false,
            false,
            ['ID']
        );

        if ($rsElements) {
            return array_column($rsElements, 'ID');
        }

        return [];
    }
}
