<?

class CAprixitPropsDB
{
	public static function GetOfferProps()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_offer_props`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['PROP_ID']] = $row['PROP_MS_ID'];
		}

		return $props;
	}

	public static function GetSkladsMSSelected(){
		global $DB;
		$sklads = array();
		$sklads_db = $DB->Query("SELECT * FROM `aprixit_settings_sklands_ms`");
		while ($row = $sklads_db->Fetch())
		{
			$sklads[] = $row['SKLAD_ID'];
		}

		return $sklads;
	}

	public static function SetSkladsMSSelected($sklads)
	{
		global $DB;
		$str_prop = array();
		foreach ($sklads as $sklad) {
			$str_sklad[] = "('".$sklad."')";
		}
		$str_sklad = implode(", ", $str_sklad);
		$DB->Query("DELETE FROM aprixit_settings_sklands_ms");
		$strSql = "
				INSERT INTO aprixit_settings_sklands_ms
					( SKLAD_ID ) values ".$str_sklad."
				";
		$DB->Query($strSql);
	}

	public static function ClearSkladsMSSelected(){
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_sklands_ms");
	}

	public static function GetTempWebhooks(){
		global $DB;
		$webhooks = array();
		$webhooks_db = $DB->Query("SELECT * FROM `aprixit_temp_webhooks`");
		while ($row = $webhooks_db->Fetch())
		{
			$webhooks[] = $row['HOOK_ID'];
		}

		return $webhooks;
	}

	public static function SetTempWebhooks($webhook)
	{
		$webhook = end(explode('/', $webhook));
		global $DB;
		$strSql = "
				INSERT INTO aprixit_temp_webhooks
					( HOOK_ID ) values ('".$webhook."')
				";
		$DB->Query($strSql);
	}

	public static function ClearTempWebhook($webhook){
		$webhook = end(explode('/', $webhook));
		global $DB;
		$DB->Query("DELETE FROM `aprixit_temp_webhooks` WHERE HOOK_ID='".$webhook."'");
	}

	public static function CheckMaxCountWebhooks(){
		return count(CAprixitPropsDB::GetTempWebhooks()) < COption::GetOptionInt("design2u.syncms", "aprixit_sync_count_worked_webhooks");
	}

	public static function CheckMultipleWebhooks($requestWebhookEvents){
		$check_webhooks = COption::GetOptionInt("design2u.syncms", "aprixit_sync_check_multiple_webhooks");
		return (count($requestWebhookEvents) == 1 && !$check_webhooks) || $check_webhooks;
	}

	public static function ClearAllWebhook(){
		global $DB;
		$DB->Query("DELETE FROM `aprixit_temp_webhooks`");
		return "CAprixitPropsDB::ClearAllWebhook();";
	}

	public static function GetPrices()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_prices`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['PRICE_ID']] = $row['PRICE_MS_ID'];
		}

		return $props;
	}

	public static function GetProdProps()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_gt_props`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['PROP_ID']] = $row['PROP_MS_ID'];
		}

		return $props;
	}

	public static function SetOfferProps($props)
	{
		global $DB;
		$props = CAprixitPropsDB::ClearDubls($props);
		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "(".$prop['SITE'].", '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_offer_props");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_offer_props
						( PROP_ID,PROP_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function SetPrices($prices)
	{
		global $DB;
		$prices = CAprixitPropsDB::ClearDubls($prices);
		$str_pice = array();
		foreach ($prices as $price) {
			$str_pice[] = "(".$price['SITE'].", '".$price['MC']."')";
		}
		$str_pice = implode(", ", $str_pice);
		$DB->Query("DELETE FROM aprixit_settings_prices");
		$strSql = "
				INSERT INTO aprixit_settings_prices
					( PRICE_ID,PRICE_MS_ID) values ".$str_pice."
				";
		$DB->Query($strSql);
	}

	public static function SetProdProps($propsprod)
	{
		global $DB;
		$propsprod = CAprixitPropsDB::ClearDubls($propsprod);
		$str_pice = array();
		foreach ($propsprod as $propprod) {
			$str_propprod[] = "('".$propprod['SITE']."', '".$propprod['MC']."')";
		}
		$str_propprod = implode(", ", $str_propprod);
		$DB->Query("DELETE FROM aprixit_settings_gt_props");
		if(!empty($propsprod)){
			$strSql = "
					INSERT INTO aprixit_settings_gt_props
						( PROP_ID,PROP_MS_ID) values ".$str_propprod."
					";
			$DB->Query($strSql);
		}
	}
	
	public static function ClearDubls($props)
	{
		foreach ($props as $key => $value) {
			$check = false;
			if(!empty($value["SITE"]) && !empty($value["MC"])){
				foreach ($props as $key2 => $value2) {
					if( ($value["SITE"] == $value2["SITE"] || $value["MC"] == $value2["MC"]) && $check){
						unset($props[$key2]);
					}else if(!$check && ($value["SITE"] == $value2["SITE"] || $value["MC"] == $value2["MC"]) ){
						$check = true;
					}
				}
			}else{
				unset($props[$key]);
			}
		}
		return $props;
	}

	public static function SetOrderProps($props)
	{
		
		foreach ($props as $key => $value) {
			if(empty($value["SITE"]) || empty($value["MC"])){
				unset($props[$key]);
			}
		}

		global $DB;
		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "('".$prop['TYPE_PERSON']."', '".$prop['SITE']."', '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_type_payments_props");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_type_payments_props
						( TYPE_PAYMENT_ID, PROP_SITE_ID, PROP_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function GetOrderProps()
	{

		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_type_payments_props`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['TYPE_PAYMENT_ID']][$row['PROP_MS_ID']] = $row['PROP_SITE_ID'];
		}

		return $props;
	}

	public static function SetKontrAgentProps($props)
	{
		
		foreach ($props as $key => $value) {
			if(empty($value["SITE"]) || empty($value["MC"])){
				unset($props[$key]);
			}
		}

		global $DB;
		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "('".$prop['TYPE_PERSON']."', '".$prop['SITE']."', '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_order_kontragents_props");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_order_kontragents_props
						( TYPE_PAYMENT_ID, PROP_SITE_ORDER_ID, FIELD_KONTRAGENT_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function GetKontrAgentProps()
	{

		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_order_kontragents_props`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['TYPE_PAYMENT_ID']][$row['FIELD_KONTRAGENT_MS_ID']] = $row['PROP_SITE_ORDER_ID'];
		}

		return $props;
	}

	public static function SetOrderLocation($props)
	{

		global $DB;
		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "('".$prop['SITE']."', '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_order_location");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_order_location
						( PROP_CODE,PROP_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function GetOrderLocation()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_order_location`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['PROP_CODE']] = $row['PROP_MS_ID'];
		}

		return $props;
	}

	public static function ClearOrderLocation()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_order_location");
	}

	public static function SetOrderStatusSecond($props)
	{
		global $DB;
		$props = CAprixitPropsDB::ClearDubls($props);
		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "('".$prop['SITE']."', '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_order_statuses");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_order_statuses
						( STATUS_SITE,STATUS_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function SetTypePayments($type_payments)
	{
		global $DB;
		$str_prop = array();
		foreach ($type_payments as $type_payment) {
			$str_type_payment[] = "('".$type_payment['SITE']."', '".$type_payment['MC']."')";
		}
		$str_type_payment = implode(", ", $str_type_payment);
		$DB->Query("DELETE FROM aprixit_settings_type_payments");
		if(!empty($type_payments)){
			$strSql = "
					INSERT INTO aprixit_settings_type_payments
						( TYPE_KONTRAGENT,TYPE_PAYMENT) values ".$str_type_payment."
					";
			$DB->Query($strSql);
		}
	}

	public static function GetTypePayments()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_type_payments`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['TYPE_KONTRAGENT']] = $row['TYPE_PAYMENT'];
		}

		return $props;
	}

	public static function SetDemandStatus($props)
	{

		global $DB;
		$props = CAprixitPropsDB::ClearDubls($props);

		$str_prop = array();
		foreach ($props as $prop) {
			$str_prop[] = "('".$prop['SITE']."', '".$prop['MC']."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_demand_statuses");
		if(!empty($props)){
			$strSql = "
					INSERT INTO aprixit_settings_demand_statuses
						( STATUS_SITE,STATUS_MS_ID) values ".$str_prop."
					";
			$DB->Query($strSql);
		}
	}

	public static function GetDemandStatus()
	{
		global $DB;
		$props = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_demand_statuses`");
		while ($row = $props_db->Fetch())
		{
			$props[$row['STATUS_SITE']] = $row['STATUS_MS_ID'];
		}

		return $props;
	}

	public static function SetUserAddGroup($groups)
	{
		global $DB;
		$str_prop = array();
		foreach ($groups as $group) {
			$str_prop[] = "('".$group."')";
		}
		$str_prop = implode(", ", $str_prop);
		$DB->Query("DELETE FROM aprixit_settings_order_user_add_group");
		$strSql = "
				INSERT INTO aprixit_settings_order_user_add_group
					( GROUP_ID ) values ".$str_prop."
				";
		$DB->Query($strSql);
	}

	public static function GetUserAddGroup()
	{
		global $DB;
		$groups = array();
		$props_db = $DB->Query("SELECT * FROM `aprixit_settings_order_user_add_group`");
		while ($row = $props_db->Fetch())
		{
			$groups[] = $row['GROUP_ID'];
		}

		return $groups;
	}

	public static function ClearUserAddGroup()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_order_user_add_group");
	}

	public static function ClearOrderStatusSecond()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_order_statuses");
	}

	public static function ClearTypePayments()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_type_payments");
	}

	public static function ClearDemandStatus()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_demand_statuses");
	}

	public static function ClearOfferProps()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_offer_props");
	}

	public static function ClearPrices()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_prices");
	}

	public static function ClearProdProps()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_gt_props");
	}

	public static function ClearOrderProps()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_type_payments_props");
	}

	public static function ClearKontrAgentProps()
	{
		global $DB;
		$DB->Query("DELETE FROM aprixit_settings_order_kontragents_props");
	}
}

?>