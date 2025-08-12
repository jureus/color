<?php

namespace Aspro\Premier\Marketplace\Maps;

use Aspro\Premier\Marketplace\Traits\Summary;
use Aspro\Premier\Marketplace\Adapters\Ozon as Adapter;

class Ozon extends Base
{
    use Summary;

    const GROUP_SECTIONS = 'sections';
    const GROUP_STORES = 'stores';

    /** @var array Данные из файла */
    protected $mapPropsValuesStructure = [];

    /** @var Adapter|null  */
    protected $adapter = null;

    public function __construct($iblockId, Adapter $adapter = null)
    {
        $this->adapter = $adapter ? : new Adapter();

        parent::__construct($iblockId);
    }

    /**
     * Привести структуру свойств значений для сохранения
     *
     * @param array $data Массив сопоставлений по значениям свойства
     * @return void
     */
    public function addPropValues(array $data): bool
    {
        if ($data) {
            if ($properties = $this->adapter->getServiceCategoryProperties($data['category'], $data['typeId'])) {
                if ($properties[$data['property']]) {
                    $this->property = $data['property'];
                    $this->values = array_filter($data['values']);

                    if ($this->values) {
                        $this->mapToSave = [$this->property => $this->values];
                    }
                    return true;
                }
            }
        }
        return false;
    }
    
    public function getFileContents($filePath)
    {
        if (!\Bitrix\Main\IO\File::isFileExists($filePath)) {
            return [];
        }

        $fileContent = \Bitrix\Main\IO\File::getFileContents($filePath);
        $contentArray = \Bitrix\Main\Web\Json::decode($fileContent);

        return $contentArray;
    }
    
    public function getPropValuesFilePath()
    {
        $filePath = $this->getFilePath();
        $filePath = str_replace('.json', '_prop_values.json', $filePath);

        return $filePath;
    }

    /**
     * Сохранить значения свойств
     */
    public function saveValuesMap()
    {
        $filePath = $this->getPropValuesFilePath();
        $contentArray = $this->getFileContents($filePath);

        if ($contentArray) {
            if ($this->values) {
                $contentArray[$this->property] = $this->values;
            } else {
                unset($contentArray[$this->property]);
            }
        } elseif ($this->mapToSave) {
            $contentArray = $this->mapToSave;
        }

        \Bitrix\Main\IO\File::putFileContents($filePath, \Bitrix\Main\Web\Json::encode($contentArray));
    }
        
    /**
     * Привести структуру данные для сохранения
     *
     * @param array $dataSections Массив сопоставлений по разделам и свойствам
     * @param array $dataStores Массив сопоставлений по складам
     * @return void
     */
    public function setPostData(array $dataSections, array $dataStores = []): bool
    {
        $bxProperties = $this->getAllProperties();

        $dataSections = \Bitrix\Main\Text\Encoding::convertEncoding($dataSections, LANG_CHARSET, 'UTF-8');

        $result = [];

        foreach ($dataSections as $postDataSection) {
            $wbSection = $this->getSectionProperties($postDataSection['WB_SECTION'], $postDataSection['WB_SECTION_TYPE_ID'], true);

            if (!$wbSection) {
                $this->addError('Save error, please try again');
                return false;
            }

            $result[self::GROUP_SECTIONS][$postDataSection['BX_SECTION']] = [
                'object' => $postDataSection['WB_SECTION'],
                'type_id' => $postDataSection['WB_SECTION_TYPE_ID'],
                'properties' => [],
            ];

            foreach ($postDataSection['PROPERTIES'] as $postProperty) {
                $wbMapProperty = $wbSection[$postProperty['WB_PROPERTY']];

                if (!$wbMapProperty) {
                    continue;
                }

                $result[self::GROUP_SECTIONS][$postDataSection['BX_SECTION']]['properties'][$postProperty['WB_PROPERTY']] = array_merge($wbMapProperty, [
                    'wb_property_code' => $postProperty['WB_PROPERTY'],
                    'bx_property_code' => $postProperty['BX_PROPERTY'],
                    'bx_sku_property_code' => $postProperty['BX_SKU_PROPERTY'],
                    'bx_property_label' => $bxProperties[$postProperty['BX_PROPERTY']]['NAME'] ?? '',
                    'default_value' => $postProperty['DEFAULT_VALUE'] ?? null,
                ]);
            }
        }

        if($dataStores) {
            foreach ($dataStores as $postStore) {
                if(!$postStore['BX_STORE_ID'] || !$postStore['WB_STORE_ID']) {
                    continue;
                }

                $result[self::GROUP_STORES][$postStore['BX_STORE_ID']] = [
                    'bx_store_id' =>  $postStore['BX_STORE_ID'],
                    'wb_store_id' => $postStore['WB_STORE_ID']
                ];
            }
        }

        $this->mapToSave = $result;

        return true;
    }

    /**
     * Получить массив данных сопоставлений по значениям свойства
     *
     * @return array
     */
    public function getValuesStructure($propId): array
    {
        if (!$map = $this->getPropsValuesStructure()) {
            return [];
        }

        $result = $map[$propId] ?: [];

        return $result;
    }

    /**
     * Получить данные структуры из файла
     *
     * @return array
     */
    public function getPropsValuesStructure(): array
    {
        if ($this->mapPropsValuesStructure) {
            return $this->mapPropsValuesStructure;
        }

        $this->mapPropsValuesStructure = $this->getFileContents($this->getPropValuesFilePath()) ?? [];

        return $this->mapPropsValuesStructure;
    }
    
    /**
     * Получить массив данных сопоставлений по разделам и свойствам
     *
     * @param boolean $encoding Нужно кодировать в кодировку сайта
     * @param string $byKey Helper. Символьный код поля которое будет выступать в качестве ключа
     * @return array
     */
    public function getValues(bool $encoding = false, string $byKey = null): array
    {
        $map = $this->getMapStructure();

        if (!isset($map[self::GROUP_SECTIONS]) || !$map[self::GROUP_SECTIONS]) {
            return [];
        }

        $result = [];
        foreach ($map[self::GROUP_SECTIONS] as $sectionId => $value) {

            if (!isset($value['type_id']) || !$value['type_id']) {
                return [];
            }

            $result[$sectionId] = [
                'BX_SECTION' => (int)$sectionId,
                'WB_SECTION' => $value['object'],
                'WB_SECTION_TYPE_ID' => $value['type_id'],
                'PROPERTIES' => [],
            ];

            $properties = [];
            foreach ($value['properties'] as $property) {
                $resultValue = [
                    'BX_PROPERTY' => $property['bx_property_code'],
                    'BX_SKU_PROPERTY' => $property['bx_sku_property_code'],
                    'WB_PROPERTY' => $property['code'] ?? $property['type'],
                    'DEFAULT_VALUE' => $property['default_value'],
                ];

                $resultKey = $byKey && $resultValue[$byKey] ? $resultValue[$byKey] : null;

                if ($resultKey) {
                    $properties[$resultKey] = $resultValue;
                } else {
                    $properties[] = $resultValue;
                }
            }

            $result[$sectionId]['PROPERTIES'] = $properties;
        }

        if ($encoding) {
            return \Bitrix\Main\Text\Encoding::convertEncoding($result, 'UTF-8', LANG_CHARSET);
        }

        return $result;
    }

    /**
     * Получить массив данных сопоставлений по складам
     *
     * @param string $byKey Helper. Символьный код поля которое будет выступать в качестве ключа
     * @return array
     */
    public function getStoreValues(string $byKey = 'BX_STORE_ID'): array
    {
        $map = $this->getMapStructure();

        if(!isset($map[self::GROUP_STORES]) || !$map[self::GROUP_STORES]) {
            return  [];
        }

        $result = [];
        foreach ($map[self::GROUP_STORES] as $bxStoreId => $value) {
            $resultValue = [
                'BX_STORE_ID' => (int)$value['bx_store_id'],
                'WB_STORE_ID' => (int)$value['wb_store_id'],
            ];

            $resultKey = $byKey && $resultValue[$byKey] ? $resultValue[$byKey] : null;

            $result[$resultKey] = $resultValue;
        }

        return  $result;
    }

    protected function getSectionProperties(string $categoryId, string $typeId): array
    {
        return $this->adapter->getServiceCategoryProperties($categoryId, $typeId);
    }
}