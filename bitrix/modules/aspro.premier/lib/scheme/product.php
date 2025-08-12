<?php

namespace Aspro\Premier\Scheme;

use Aspro\Premier\Product\Prices;

class Product
{
    protected array $additionalProperty = [];
    protected array $offers = [];
    protected array $brand = [];

    protected string $category;
    protected string $name;
    protected string $url;
    protected string $description = '';
    protected string $image = '';
    protected string $sku = '';
    protected string $status = '';

    public function __construct(
        protected array $result,
        protected Prices $prices,
        protected array $props = [],
        protected array $options = [],
    ) {
        $this->setSchema();
    }

    public function getArraySchema(): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->name,
            'url' => $this->url,
            'description' => $this->description,
        ];

        if ($this->category) {
            $schema['category'] = $this->category;
        }

        if ($this->sku) {
            $schema['sku'] = $this->sku;
        }

        if ($this->image) {
            $schema['image'] = $this->image;
        }

        if ($this->brand) {
            $schema['brand'] = $this->brand;
        }

        if ($this->additionalProperty) {
            $schema['additionalProperty'] = $this->additionalProperty;
        }

        if ($this->offers) {
            $schema['offers'] = $this->offers;
        }

        return $schema;
    }

    protected function setSchema()
    {
        $this->setAdditionalProperty();
        $this->setBrand();
        $this->setDescription();
        $this->setImage();
        $this->setOffers();
        $this->setProps();
    }

    protected function setProps()
    {
        $this->category = $this->result['CATEGORY_PATH'];
        $this->description = htmlspecialcharsbx(strip_tags($this->result['NAME']));
        $this->name = htmlspecialcharsbx(strip_tags($this->result['NAME']));
        $this->url = $this->result['DETAIL_PAGE_URL'];

        if ($this->props['SKU']) {
            $this->sku = $this->props['SKU'];
        }

        if ($this->props['STATUS']) {
            $this->status = $this->props['STATUS'];
        }
    }

    protected function setDescription()
    {
        if (strlen(strip_tags($this->result['PREVIEW_TEXT']))) {
            $this->description = strip_tags($this->result['PREVIEW_TEXT']);
        } elseif (strlen(strip_tags($this->result['DETAIL_TEXT']))) {
            $this->description = strip_tags($this->result['DETAIL_TEXT']);
        }

        $this->description = (new \CTextParser())->html_cut($this->description, '500');
    }

    protected function setAdditionalProperty()
    {
        $itemProps = $this->result['CHARACTERISTICS'] ?: $this->result['PROPS'];
        if ($itemProps) {
            $this->addProperties($itemProps);
        }

        $offerProps = $this->result['OFFER_PROP'];
        if ($offerProps) {
            $this->addProperties($offerProps);
        }
    }

    protected function addProperties(array $props)
    {
        foreach ($props as $prop) {
            $this->additionalProperty[] = [
                '@type' => 'PropertyValue',
                'name' => $prop['NAME'],
                'value' => implode(', ', array_map(fn ($value) => trim(strip_tags($value)), (array) $prop['VALUE'])),
            ];
        }
    }

    protected function setImage()
    {
        if ($this->result['GALLERY']) {
            $arFirstPhoto = reset($this->result['GALLERY']);
            $urlFirstPhoto = $arFirstPhoto['BIG']['src'] ? $arFirstPhoto['BIG']['src'] : $arFirstPhoto['SRC'];

            $this->image = $urlFirstPhoto;
        }
    }

    protected function setOffers()
    {
        $arPricesSchemaConfig = [
            'ITEM' => $this->result,
            'DISCOUNT' => $this->props['PRICE_VALID_UNTIL'] ?? '',
        ];
        if (!$this->result['OFFERS']) {
            $arPricesSchemaConfig['AVAILABILITY'] = $this->status;
            $arPricesSchemaConfig['PRICE'] = $this->prices->currentPrice;
        }

        $schemeOffers = new Offers($arPricesSchemaConfig);
        $this->offers = $schemeOffers->getArraySchema();
    }

    protected function setBrand()
    {
        if ($this->options['SHOW_BRAND']) {
            $this->brand = [
                '@type' => 'Brand',
                'name' => $this->result['BRAND_ITEM']['NAME'] ?? '',
                'image' => $this->result['BRAND_ITEM']['IMAGE']['src'] ?? '',
            ];
        }
    }
}
