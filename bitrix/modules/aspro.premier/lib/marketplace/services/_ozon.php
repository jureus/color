<?php
namespace Aspro\Premier\Marketplace\Services;

class Ozon extends Base {
    protected $baseApiUrl = 'https://api-seller.ozon.ru';

    protected $clientId = null;
    protected $apiKey = null;

    public function __construct($clientId, $apiKey)
    {
        $this->clientId = $clientId;
        $this->apiKey = $apiKey;

        parent::__construct();
    }

    public function getClientHttpHeader(): array
    {
        return [
            'Client-Id' => $this->clientId,
            'Api-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ];
    }

    public function checkAuth(): bool
    {
        return true;
    }
}