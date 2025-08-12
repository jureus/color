<?php

namespace Aspro\Premier\Marketplace\Services;

use Aspro\Premier\Marketplace\Request;

class Wildberries extends Base
{
    protected $baseApiUrl = 'https://content-api.wildberries.ru';
    protected $mpApiUrl = 'https://marketplace-api.wildberries.ru';
    protected $priceApiUrl = 'https://discounts-prices-api.wildberries.ru';

    protected $cacheBasedir = 'mp-wildberries';

    protected $token;

    private $httpPriceClient;
    private $originHttpClient;

    public function __construct($token)
    {
        $this->token = $token;

        parent::__construct();

        $this->httpPriceClient = new Request($this->priceApiUrl);
        $this->httpMPClient = new Request($this->mpApiUrl);
        $this->originHttpClient = $this->getClient();
    }

    public function getClientHttpHeader(): array
    {
        return [
            'Authorization' => $this->token,
            'Content-Type' => 'application/json',
        ];
    }

    public function checkAuth(): bool
    {
        return true;
    }

    /**
     * Create a card.
     *
     * @return array|false
     */
    public function cardsCreate(array $cards)
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/content/v2/cards/upload', $cards);

        return !$result['error'];
    }

    /**
     * Update a card.
     *
     * @return array|bool
     */
    public function cardsUpdate(array $cards)
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/content/v2/cards/update', $cards);

        return !$result['error'];
    }

    public function getCardListByVendorCode($vendorCode): array
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/content/v2/get/cards/list', [
            'settings' => [
                'cursor' => [
                    'limit' => 100,
                ],
                'filter' => [
                    'textSearch' => $vendorCode,
                ],
            ],
        ]);

        return $result['cards'] ?? [];
    }

    /**
     * Get a list barcodes.
     */
    public function getBarcodes(int $quantity): array
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/content/v2/barcodes', [
            'count' => $quantity,
        ]);

        return $result['data'] ?? [];
    }

    /**
     * Get a list of objects with errors.
     */
    public function getErrorCardList(): array
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_GET, '/content/v2/cards/error/list', []);

        return $result['data'] ?? [];
    }

    /**
     *  Search for a subsections by pattern.
     *
     * @param string $pattern Search text
     * @param string $offset
     */
    public function getObjectList(string $pattern, int $offset = 0): array
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_GET, '/content/v2/object/all', [
            'name' => $pattern,
            'offset' => $offset,
        ], true);

        return $result['data'] ?? [];
    }

    /**
     * Getting a section properties.
     */
    public function getObjectTranslated(string $sectionId): array
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_GET, '/content/v2/object/charcs/'.$sectionId, [], true);

        return $result['data'] ?? [];
    }

    /**
     * Returns a list of supplier's products with their balances.
     *
     * @param array $params
     *                      [
     *                      'search' => 'string',
     *                      'skip' => 'string', (required)
     *                      'take' => 'string', (required)
     *                      'sort' => 'string',
     *                      'order' => 'string',
     *                      ]
     */
    public function getStocks(array $params = []): array
    {
        $this->setClient($this->httpMPClient);

        $result = $this->sendRequest(Request::HTTP_METHOD_GET, '/api/v2/stocks', $params);

        $this->setClient($this->originHttpClient);

        return $result['stocks'] ?? [];
    }

    /**
     * Get list of supplier's warehouses.
     */
    public function getWarehouses(): array
    {
        $this->setClient($this->httpMPClient);

        $result = $this->sendRequest(Request::HTTP_METHOD_GET, '/api/v3/warehouses', [], true, 3600);

        $this->setClient($this->originHttpClient);

        return $result && is_array($result) ? $result : [];
    }

    public function updateStockByWarehouseId($warehouseId, array $stocks)
    {
        $this->setClient($this->httpMPClient);

        $result = $this->sendRequest(Request::HTTP_METHOD_PUT, '/api/v3/stocks/'.$warehouseId, [
            'stocks' => [$stocks],
        ]);

        $this->setClient($this->originHttpClient);

        return (bool) $result;
    }

    /**
     * Loading prices. You can upload no more than 1000 items at a time.
     *
     * @param array $prices
     *                      [
     *                      [
     *                      "nmId" => 1234567, (int)
     *                      "price" => 1000    (int)
     *                      ],
     *                      ...
     *                      ]
     *
     * @return void
     */
    public function updatePrices(array $prices)
    {
        $this->setClient($this->httpPriceClient);

        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/api/v2/upload/task', [
            'data' => $prices,
        ]);

        $this->setClient($this->originHttpClient);

        return $result['uploadId'] ?? null;
    }

    public function uploadMedia($nmId, array $media)
    {
        $result = $this->sendRequest(Request::HTTP_METHOD_POST, '/content/v3/media/save', [
            'nmId' => (int) $nmId,
            'data' => $media,
        ]);

        return $result['uploadId'] ?? null;
    }

    protected function sendRequest(string $method, $url, $payload = [], $useCache = false, $cacheTime = 3600)
    {
        $queryResult = parent::sendRequest($method, $url, $payload, $useCache, $cacheTime);

        if (isset($queryResult['error']) && $queryResult['error'] || $queryResult['errors']) {
            if ($queryResult['errors']) {
                $this->addError(implode(', ', $queryResult['errors']));
            } else {
                $this->addError($queryResult['errorText'] ?? $queryResult['error']['message'] ?? 'Undefined error text');
                if (is_array($queryResult['additionalErrors'])) {
                    foreach ($queryResult['additionalErrors'] as $keyError => $valueError) {
                        $this->addError($keyError.': '.$valueError);
                    }
                }
            }
        }

        if (isset($queryResult['status']) && (int) $queryResult['status'] !== 200) {
            $this->addError($queryResult['statusText'].' '.$queryResult['status'].': '.$queryResult['detail']);
        }

        return $queryResult;
    }
}
