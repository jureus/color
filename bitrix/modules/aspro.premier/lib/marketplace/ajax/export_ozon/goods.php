<?php

namespace Aspro\Premier\Marketplace\Ajax\Export_ozon;

use Aspro\Premier\Traits\Serialize;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;

class Goods extends Base
{
    private $limit = 15; // count items for getting from Ozon

    public const PROPS = [
        31 => 'BRAND',
        85 => 'BRAND',
        4191 => 'PREVIEW_TEXT',
    ];

    public function __construct(...$args)
    {
        parent::__construct(...$args);

        $this->entity = '\Aspro\Premier\Marketplace\Models\Ozon\GoodsTable';
    }

    public function checkTable()
    {
        if (!$this->entity::getEntity()->getConnection()->isTableExists($this->entity::getTableName())) {
            $err = $GLOBALS['DB']->RunSQLBatch($_SERVER['DOCUMENT_ROOT']."/bitrix/modules/aspro.premier/lib/marketplace/db/{$this->alias}/installGoods.sql");
            if ($err) {
                $GLOBALS['APPLICATION']->ThrowException(implode('', $err));
            }
        }
    }

    protected function html()
    {
        $url = htmlspecialcharsbx($this->request->getHeader('origin').$this->request->getRequestedPage());
        $postData = Json::encode($this->request->getPostList()->getValues());
        ?>
        <p class="errortext"><?= GetMessage('GET_PROPERTY_VALUES_WARNING'); ?></p>
        <div id="progress"><?= GetMessage('SET_ITEMS_TREE'); ?> <span id="progress_value">0</span></div>
        <script>
            ;
            (function requestData(step = 1, last_id = '') {
                const url = '<?= $url; ?>';
                const postData = <?= $postData; ?>

                // delete postData.action;

                $.ajax({
                    type: 'POST',
                    url: url,
                    dataType: 'json',
                    data: Object.assign({}, postData, {
                        action: 'getGoods',
                        last_id: last_id,
                        step: step,
                        type: '<?= $this->type; ?>',
                        controller: 'ozon'
                    }),
                    success: (data) => {
                        if (data.last_id) {
                            const $value = document.getElementById('progress_value');
                            $value.textContent = parseInt($value.textContent) + data.result.length;

                            requestData(++step, data.last_id);
                        } else {
                            setTimeout(() => {
                                top.BX.closeWait();
                                top.BX.WindowManager.Get().Close();

                                postData.stage = 'sections'; // for sync next stage

                                const obDetailWindow = new BX.CAdminDialog({
                                    'content_url': url + '?bxpublic=Y',
                                    'content_post': postData,
                                    'width': 500,
                                    'height': 500,
                                    'resizable': false
                                });
                                obDetailWindow.Show();
                            }, 1000)
                        }
                    }
                });
            })()
        </script>
<?php }

    protected function action()
    {
        if ($this->checkRequest($this->request)) {
            $GLOBALS['APPLICATION']->RestartBuffer();

            switch ($this->request->get('action')) {
                case 'getGoods':
                    echo Json::encode($this->addValues($this->request->get('last_id'), $this->request->get('step')));
                    break;
            }

            exit;
        }
    }

    public function addValues($last_id, $step = 1)
    {
        $arResult = $this->adapter->getServiceGoods($last_id, $this->limit);
        if ($arResult['last_id']) {
            $arInfo = $this->adapter->getServiceProductList([
                'product_id' => array_map(fn ($item) => $item['id'], $arResult['result']),
            ], $arResult['total']);

            $obParser = new \CTextParser();
            $arSetValues = [
                'CLIENT_ID' => $this->adapter->getServiceClientId(),
                'STEP' => $step,
                'VALUE' => array_map(function ($item) use ($arInfo, $obParser) {
                    $props = [];

                    $attributes = array_filter($item['attributes'], fn ($attr) => isset(self::PROPS[$attr['id']]));
                    foreach ($attributes as $attr) {
                        $valueInfo = current($attr['values']);
                        if ($valueInfo['dictionary_value_id']) {
                            $value = $this->adapter->getServiceProductAttributeValue([
                                'attribute_id' => $attr['id'],
                                'description_category_id' => $item['description_category_id'],
                                'limit' => 1,
                                'last_value_id' => $valueInfo['dictionary_value_id'] - 1,
                                'type_id' => $arInfo[$item['id']]['type_id'],
                            ]);
                        } else {
                            $value = $obParser->html_cut($valueInfo['value'], 1000);
                        }
                        $props[self::PROPS[$attr['id']]] = $value;
                    }

                    $images = $item['images'];
                    if ($item['primary_image']) {
                        array_unshift($images, $item['primary_image']);
                    }

                    return array_merge([
                        'id' => $item['id'],
                        'sku' => $item['sku'],
                        'category_id' => $item['category_id'],
                        'description_category_id' => $item['description_category_id'],
                        'name' => $item['name'],
                        'offer_id' => $item['offer_id'],
                        'width' => $item['width'],
                        'height' => $item['height'],
                        'depth' => $item['depth'],
                        'weight' => $item['weight'],
                        'weight_unit' => $item['weight_unit'],
                        'dimension_unit' => $item['dimension_unit'],
                        'images' => $images,
                        'props' => $props,
                    ], $arInfo[$item['id']]);
                }, $arResult['result']),
            ];

            $this->setValues($arSetValues);
        }

        return $arResult;
    }

    protected function summary()
    {
        $cnt = array_reduce($this->getValues()->getAll(), fn ($acc, $item) => $acc + count(Serialize::unserialize($item['VALUE'])));

        $this->summary->add(Loc::getMessage('GET_ITEMS_OZON', ['#CNT#' => $cnt]));
        $this->summary->add(Loc::getMessage('IMPORTED_ITEMS_OZON'));
    }
}
