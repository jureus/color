<?
namespace Aspro\Premier\Marketplace\Ozon;

use Aspro\Premier\Marketplace\IService as IMPService,
    Aspro\Premier\Marketplace\Base as MarketplaceBase,
    Aspro\Premier\Marketplace\Ozon\Connector as OzonConnector;


class Base extends MarketplaceBase{
    const API_URL = 'https://seller.ozon.ru/';
    private $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }
    public function getService():IMPService
    {
        return new OzonConnector($this->token);
    }
}