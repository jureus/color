<?

namespace Design2u\Syncms\MS;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\HttpClient as BitrixHttpClient;
use Bitrix\Main\Web\Json;
use Design2u\Syncms\Helper;

abstract class HttpClient
{
    const API_DOMAIN = 'https://api.moysklad.ru';
    const BASE_PART_URL = 'https://api.moysklad.ru/api/remap/1.2';
    const SUCCESS_STATUS = 200;
    const PATTERN_PERSONAL_LINK = '/^.+\/([a-z0-9]{8}-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]{4}-[a-z0-9]{12})$/';

    protected $httpClient;
    protected $methodRequest;
    protected $jsonBody;
    protected $arQuery = [];
    protected $arFilter = [];
    protected $response;
    protected $workPathUrl;
    protected MSConnect $msConnect;
    protected $personalPartHref = '';
    protected array $expand = [];
    protected $fullPath;
    protected bool $isThrowException = true;
    protected array $listAllowedHttpStatusRanges = ["200"];
    protected bool $isRawHttpResponse = false;

    public function __construct(MSConnect $msConnect)
    {
        $this->jsonBody = [];
        $this->msConnect = $msConnect;
    }

    public static function createByDefaultConnection()
    {
        $msConnect = new MSConnect([
            'login' => Option::get(Helper::MODULE_ID, 'aprixit_login'),
            'password' => Option::get(Helper::MODULE_ID, 'aprixit_pass'),
        ]);

        return new static($msConnect);
    }

    public function setHeader($name, $value, $isReplace = true): self
    {
        $this->msConnect->setHeader($name, $value, $isReplace);

        return $this;
    }

    public function disableRedirect(): self
    {
        $this->msConnect->setRedirect(false);

        return $this;
    }

    public function enabledRedirect(): self
    {
        $this->msConnect->setRedirect(true);

        return $this;
    }

    public function dropFilter(): self
    {
        if (isset($this->arQuery['filter'])) {
            unset($this->arQuery['filter']);
        }

        return $this;
    }

    public function setFilter($arFilter, $logic = false, $isReplaceFilter = false): self
    {
        if (!empty($arFilter)) {
            $arFilterQuery = [];
            $lineLogic = $logic ? $logic : '=';
            foreach ($arFilter as $code => $values) {
                if (is_array($values)) {
                    $arFilterQuery = array_merge($arFilterQuery, array_map(function ($value) use ($code, $lineLogic) {
                        return $code . $lineLogic . $value;
                    }, $values));
                } else {
                    $arFilterQuery[] = $code . $lineLogic . $values;
                }
            }

            if (!$isReplaceFilter) {
                $this->arQuery['filter'] = (!empty($this->arQuery['filter']) ? array_merge($this->arQuery['filter'], $arFilterQuery) : $arFilterQuery);
            } else {
                $this->arQuery['filter'] = $arFilterQuery;
            }
        }

        return $this;
    }

    public function setSearch($searchLine): self
    {
        $this->arQuery['search'] = $searchLine;

        return $this;
    }

    public function setExpand($expand, $isOverwrite = false): static
    {
        if ($isOverwrite) {
            $this->expand = [];
        }

        if (is_array($expand)) {
            $this->expand = array_unique(array_merge($this->expand, $expand));
        } else {
            $this->expand[] = $expand;
        }

        return $this;
    }

    public function constructExpand(): static
    {
        if (!empty($this->expand)) {
            $this->arQuery['expand'] = implode(',', $this->expand);
        }

        return $this;
    }

    public function setFullPath($fullPath): static
    {
        $this->fullPath = $fullPath;

        return $this;
    }

    public function setLimit($limit): static
    {
        $this->arQuery['limit'] = $limit;

        return $this;
    }

    public function setGroupBy(string $groupBy): static
    {
        $this->arQuery['groupBy'] = $groupBy;

        return $this;
    }

    public function setOrder(array $arOrders): static
    {
        if (!empty($arOrders)) {
            $formatOrders = [];
            foreach ($arOrders as $codeField => $direction) {
                $formatOrders[] = $codeField . "," . $direction;
            }
            $this->setQueryParam('order', implode(";", $formatOrders));
        }

        return $this;
    }

    public function setOffset($offset): static
    {
        $this->arQuery[] = "offset={$offset}";

        return $this;
    }

    public function getQuery()
    {
        return $this->arQuery;
    }

    public function setDisabledWebhook(): self
    {
        $this
            ->msConnect
            ->setHeader("X-Lognex-WebHook-Disable", true);

        return $this;
    }

    public function setDisabledWebhookByPrefix(string $prefix): self
    {
        $this
            ->msConnect
            ->setHeader("X-Lognex-WebHook-DisableByPrefix", $prefix);

        return $this;
    }

    public function setBodyField($nameField, $valueField): static
    {
        $this->jsonBody[$nameField] = $valueField;

        return $this;
    }

    public function setAllBodyFields($arBody): static
    {
        $this->jsonBody = $arBody;

        return $this;
    }

    public function jsonGet(): self
    {
        $this->sendRequest('GET', static::ENDPOINT_PART_URL);

        return $this;
    }

    public function jsonPost(): self
    {
        return $this->sendRequest('POST', static::ENDPOINT_PART_URL, $this->jsonBody);
    }

    public function jsonPut(): self
    {
        return $this->sendRequest( 'PUT', static::ENDPOINT_PART_URL, $this->jsonBody);
    }

    public function jsonDelete(): self
    {
        return $this->sendRequest( 'DELETE', static::ENDPOINT_PART_URL);
    }

    public function jsonGetMetadata()
    {
        $this->sendRequest('GET', static::ENDPOINT_METADATA_PART_URL);

        return $this;
    }

    /*public function setQueryParams($code, $value)
    {
        $this->arQuery[] = "{$code}={$value}";

        return $this;
    }*/

    public function setQueryParam($code, $value): self
    {
        $this->arQuery[$code] = $value;

        return $this;
    }

    public function constructQuery(): string
    {
        $arFinalQueryLine = [];
        if (!empty($this->arQuery)) {
            foreach ($this->arQuery as $keySection => $section) {
                if (is_array($section)) {
                    $arFinalQueryLine[] = $keySection . '=' . urlencode(implode(';', $section));
                } else {
                    $arFinalQueryLine[] = $keySection . '=' . urlencode($section);
                }
            }

            return implode('&', $arFinalQueryLine);
        }

        return '';
    }

    public function setPersonalPartHref(string $part): static
    {
        $this->personalPartHref = $part;

        return $this;
    }

    private function sendRequest($method, $partUrl, $arBody = false)
    {
        $url = self::BASE_PART_URL . $partUrl;

        if (!empty($this->personalPartHref)) {
            $url .= '/' . $this->personalPartHref;
        }

        if ($this->fullPath) {
            $url = $this->fullPath;
        }

        $this->constructExpand();

        if (!empty($this->arQuery)) {
            $url .= "?" . $this->constructQuery();
        }

        $this
            ->setHeader('Content-Type', 'application/json')
            ->setHeader('Accept-Encoding', 'gzip');

        $this->send($method, $url, $arBody);

        return $this;
    }

    public function send($method, $url, $arBody)
    {
        $response = $this->msConnect->simpleQuery($method, $url, $arBody);

        if ($this->checkStatusForException($response['status'])) {
            throw new MSResponseException($response['status'], $response['response'], $url, 888);
        }

        if ($this->isRawHttpResponse) {
            $this->response = $response['response'];
        } else {
            $this->response = trim($response['response']) ?  Json::decode($response['response']) : trim($response['response']);
        }
    }

    public function simpleSend($method, $url, $body = false)
    {
        $this->setHeader('Accept-Encoding', 'gzip');

        if ($body) {
            $this->response = $this->msConnect->simpleQuery($method, $url, $body);
        } else {
            $this->response = $this->msConnect->simpleQuery($method, $url);
        }

        return $this;
    }

    public function getResponse()
    {
        return $this->response;
    }

    public function getResponseField($nameField)
    {
        return $this->response[$nameField];
    }

    public function getBody(): array
    {
        return $this->jsonBody;
    }

    public function getMsConnect(): MSConnect
    {
        return $this->msConnect;
    }

    public function addOne($arFields)
    {
        if (empty($arFields)) {
            throw new \Exception("Empty fields");
        }

        return $this
            ->setAllBodyFields($arFields)
            ->jsonPost()
            ->getResponse()
        ;
    }

    public function getPersonalPartHref(): string
    {
        return $this->personalPartHref;
    }

    public function getResponseHeaders()
    {
        return $this->msConnect->getResponseHeaders();
    }

    public function getResponseHeader($nameHeader)
    {
        return $this->getResponseHeaders()->get($nameHeader);
    }

    public function download($href, $pathToUpload)
    {
        return $this->msConnect->downloadFile($href, $pathToUpload);
    }

    public function enabledThrowableException(): self
    {
        $this->isThrowException = true;

        return $this;
    }

    public function disabledThrowableException(): self
    {
        $this->isThrowException = false;

        return $this;
    }

    public function addNewStatusRange(int $range): self
    {
        if (!in_array($range, $this->listAllowedHttpStatusRanges)) {
            $this->listAllowedHttpStatusRanges[] = $range;
        }

        return $this;
    }

    public function isAllowedStatusResponse(int $status): bool
    {
        foreach ($this->listAllowedHttpStatusRanges as $stateRange) {
            if ($status >= $stateRange && $status < $stateRange + 100) {
                return true;
            }
        }

        return false;
    }

    public function checkStatusForException($status): bool
    {
        if (!$this->isThrowException) {
            return false;
        }

        return !$this->isAllowedStatusResponse($status);
    }

    public function enabledRawHttpResponse(): self
    {
        $this->isRawHttpResponse = true;

        return $this;
    }
}