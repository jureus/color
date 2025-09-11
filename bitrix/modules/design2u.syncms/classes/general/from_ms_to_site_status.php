<?


// ini_set('error_reporting', E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);



use Bitrix\Main\Web\HttpClient;
use Bitrix\Iblock\ElementTable;

CModule::IncludeModule("sale");

class CSyncStatusOrder{

  private $httpClientFolder;
  private $ordersMS; 
  private $mas_statuses; 
  private $minute_last;
  private $login;
  private $pass;


  private $offers_props_site;

  function CSyncStatusOrder($login, $pass, $mas_statuses, $minute_last) {
    $this->login = $login;
    $this->pass = $pass;
    $this->auth();
    $this->ordersMS = array();
    $this->mas_statuses = array_flip($mas_statuses);
    $this->minute_last = $minute_last;
  }

  private function auth() {
    $this->httpClientFolder = new HttpClient(); 
    $this->httpClientFolder->setHeader('Content-Type', 'application/json', true); 
    $this->httpClientFolder->setAuthorization($this->login, $this->pass);

  }

  public function StartSynk() {

    $keys_orders = array_keys($this->ordersMS);

    $db_sales = CSaleOrder::GetList(array("DATE_INSERT" => "ASC"), array("ID" => $keys_orders));
    while ($ar_sales = $db_sales->Fetch())
    {
      if($ar_sales['STATUS_ID'] == $this->ordersMS[$ar_sales['ID']]){
        unset($this->ordersMS[$ar_sales['ID']]);
      }
    }
    foreach ($this->ordersMS as $keyOrder => $status) {
      if(!empty($status)){
        if(CSaleOrder::StatusOrder($keyOrder, $status)){
          CAprixitHelp::SetLogOrderStatuses(GetMessage('LOG_STATUS_Z_ONE') . $keyOrder . GetMessage('LOG_STATUS_Z_TWO') . $status . ']');
        }else{
          CAprixitHelp::SetLogOrderStatuses(GetMessage('LOG_ERROR_STATUS') . $keyOrder);
        }
        
      }else{
        CAprixitHelp::SetLogOrderStatuses(GetMessage('LOG_STATUS_NET_ONE') . $keyOrder . GetMessage('LOG_STATUS_NET_TWO'));
      }
    }

  }

  private function httpGet($url) {

        $result = json_decode($this->httpClientFolder->get($url), true);
        if(!empty($result['errors'])){
            foreach ($result['errors'] as $er) {
                CAprixitHelp::SetLogOrderStatuses(GetMessage('LOG_ERROR_MS') . AprixitSyncProps::CheckStrCharset($er['error']));
            }
        }
        return $result;
  }

  public function GetOrdersMS() {
    $date_last = date('Y-m-d%20H:i:s', mktime(date("H"), date("i")-intval($this->minute_last), date("s"), date("m")  , date("d"), date("Y")));
    $tempOrders = $this->httpGet('https://online.moysklad.ru/api/remap/1.1/entity/customerorder?filter=updated%3E' . $date_last); //json_decode($this->httpClientFolder->get('https://online.moysklad.ru/api/remap/1.1/entity/customerorder?filter=updated%3E' . $date_last), true);
    $tempOrders = $tempOrders['rows'];

    
    foreach ($tempOrders as $order) {

      $this->httpClientFolder = new HttpClient(); 
      $this->httpClientFolder->setHeader('Content-Type', 'application/json', true); 
      $this->httpClientFolder->setAuthorization($this->login, $this->pass);
      $status = $this->httpGet($order['state']['meta']['href']); //json_decode($this->httpClientFolder->get($order['state']['meta']['href']), true);
      $status_code = '';
      if(!empty($this->mas_statuses[$status['id']])){
        $status_code = $this->mas_statuses[$status['id']];
      }
      
      $this->ordersMS[$order['externalCode']] = $status_code;
    }

  }

}



?>
