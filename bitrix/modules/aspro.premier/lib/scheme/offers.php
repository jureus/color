<?php

namespace Aspro\Premier\Scheme;

use Aspro\Functions\CAsproPremier as SolutionFunctions;

class Offers
{
    protected $skuProps = [];
    protected $item = [];
    protected $offers = [];
    protected $discount = '';

    protected $totalOffers = 0;
    protected $lowPrice = 0;
    protected $highPrice = 0;
    protected $currency = '';

    public function __construct(array $arOptions = [])
    {
        $arDefaultConfig = [
            'ITEM' => [],
            'DISCOUNT' => [],
        ];
        $arConfig = array_merge($arDefaultConfig, $arOptions);
        $this->item = $arConfig['ITEM'];
        $this->discount = $arConfig['DISCOUNT'] ? date('Y-m-d', MakeTimeStamp($arConfig['DISCOUNT'])) : '';

        if (!empty($this->item['SKU']['PROPS'])) {
            $this->skuProps = $this->item['SKU']['PROPS'];
        }

        if (!empty($this->item['SKU']['OFFERS'])) {
            $this->offers = $this->item['SKU']['OFFERS'];
        } elseif (!empty($this->item['OFFERS'])) {
            $this->offers = $this->item['OFFERS'];
        } else {
            $this->availability = $arConfig['AVAILABILITY'];
            $this->price = $arConfig['PRICE'];
        }
    }

    public function show(): void
    {
        if (!$this->offers) {
            return;
        }

        $this->prepareOptions();

        $schema = '<span itemprop="offers" itemscope itemtype="http://schema.org/AggregateOffer" style="display:none;">
                        <meta itemprop="offerCount" content="'.$this->totalOffers.'" />
                        <meta itemprop="lowPrice" content="'.$this->lowPrice.'" />
                        <meta itemprop="highPrice" content="'.$this->highPrice.'" />
                        <meta itemprop="priceCurrency" content="'.$this->currency.'" />
                        '.$this->getOffersListScheme().'
                    </span>';

        echo $schema;
    }

    public function getArraySchema(): array
    {
        $schema = [];
        if ($this->offers) {
            $this->prepareOptions();

            $schema = [
                '@type' => 'AggregateOffer',
                'offerCount' => $this->totalOffers,
                'lowPrice' => $this->lowPrice,
                'highPrice' => $this->highPrice,
                'priceCurrency' => $this->currency,
                'offers' => $this->getOffersListScheme(isArray: true),
            ];
        } else {
            $schema = [
                '@type' => 'Offer',
                'availability' => SolutionFunctions::showSchemaAvailabilityMeta($this->availability, true),
                'price' => $this->price['DISCOUNT_VALUE'],
                'priceCurrency' => $this->price['CURRENCY'],
            ];
        }

        if ($this->discount) {
            $schema['priceValidUntil'] = $this->discount;
        }

        return $schema;
    }

    protected function getOffersListScheme(bool $isArray = false): string|array
    {
        $schema = $isArray ? [] : '';

        $arSkuPropsKeys = array_keys($this->skuProps);
        foreach ($this->offers as $arOffer) {
            $price = $this->getOfferPrice($arOffer);
            $priceCurrency = $this->getOfferCurrency($arOffer);
            $availability = $this->getOfferAvailability($arOffer);
            $arCurrentOfferProps = [];

            foreach ($arOffer['TREE'] as $propID => $propValue) {
                if (!$propValue) {
                    continue;
                }

                $id = str_replace('PROP_', '', $propID);
                $skuKeyIndex = array_search($id, array_column($this->skuProps, 'ID'));
                $needleSkuPropValues = $this->skuProps[$arSkuPropsKeys[$skuKeyIndex]]['VALUES'];
                if ($needleSkuPropValues) {
                    $currentOfferPropValueIndex = array_search($propValue, array_column($needleSkuPropValues, 'ID'));
                    $arCurrentOfferProps[] = $this->skuProps[$arSkuPropsKeys[$skuKeyIndex]]['NAME'].':'.$needleSkuPropValues[$currentOfferPropValueIndex]['NAME'];
                }
            }

            $currentOfferListProps = implode('/', $arCurrentOfferProps);
            if ($isArray) {
                $schemaItem = [
                    '@type' => 'Offer',
                    'availability' => $availability,
                    'price' => $price,
                    'priceCurrency' => $priceCurrency,
                    'sku' => ($arOffer['PROPERTIES']['ARTICLE']['VALUE'] ?? '') ?: $this->item['PROPERTIES']['CML2_ARTICLE']['VALUE'] ?: '',
                    'url' => $arOffer['DETAIL_PAGE_URL'],
                ];

                if ($this->discount) {
                    $schemaItem['priceValidUntil'] = $this->discount;
                }

                $schema[] = $schemaItem;
            } else {
                $schema .= '<span itemprop="offers" itemscope itemtype="http://schema.org/Offer">
                            <meta itemprop="sku" content="'.$currentOfferListProps.'" />
                            <a href="'.$arOffer['DETAIL_PAGE_URL'].'" itemprop="url"></a>
                            <meta itemprop="price" content="'.$price.'" />
                            <meta itemprop="priceCurrency" content="'.$priceCurrency.'" />
                            <link itemprop="availability" href="'.$availability.'" />';

                if ($this->discount) {
                    $schema .= '<meta itemprop="priceValidUntil" content="'.$this->discount.'" />';
                }

                $schema .= '</span>';
            }
        }

        return $schema;
    }

    protected function prepareOptions(): void
    {
        $this->totalOffers = count((array) $this->offers);
        $this->setPrices();
    }

    protected function setPrices(): void
    {
        $this->lowPrice = $this->item['MIN_PRICE']['DISCOUNT_VALUE'] ?: $this->item['MIN_PRICE']['VALUE'];
        $this->highPrice = $this->item['MAX_PRICE']['DISCOUNT_VALUE'] ?: $this->item['MAX_PRICE']['VALUE'];
        $this->currency = $this->item['MIN_PRICE']['CURRENCY'] ?? '';
    }

    protected function getOfferPrice(array $arOffer = []): int
    {
        $price = $arOffer['MIN_PRICE']['DISCOUNT_VALUE'] ?: $arOffer['MIN_PRICE']['VALUE'] ?? 0;

        return (int) $price;
    }

    protected function getOfferCurrency(array $arOffer = []): string
    {
        $priceCurrency = $arOffer['MIN_PRICE']['CURRENCY'] ?? '';

        return $priceCurrency;
    }

    protected function getOfferAvailability(array $arOffer = []): string
    {
        $availability = ($arOffer['CAN_BUY'] ? 'InStock' : 'OutOfStock');

        return 'http://schema.org/'.$availability;
    }
}
