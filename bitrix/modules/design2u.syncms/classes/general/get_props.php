<?

use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\Localization\Loc;

class AprixitSyncProps
{
    public static function GetProdFormat(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_webhooks_prod")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_update_prod_flag"));
    }

    public static function GetPayFormat(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_pay_to_ms")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_pay_to_site"));
    }

    public static function GetDemandFormat(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_demand_to_ms")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_demand_to_site"));
    }

    public static function GetPayAddUpdDel(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_pay_add")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_pay_upd")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_pay_del"));
    }

    public static function GetDemandAddUpdDel(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_demand_add")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_demand_upd")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_demand_del"));
    }

    public static function GetQuantFormat(): string
    {
        return strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_quant_sync")) . strval(COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_sklad"));
    }

    public static function CheckStartWebhookProducts(): bool
    {
        $str_result = self::GetProdFormat() . self::GetQuantFormat();

        return $str_result != "0000";
    }

    public static function GetRazd()
    {
        if (CModule::IncludeModule('iblock')) {

            $rsSection = CIBlockSection::GetTreeList(array('IBLOCK_ID' => COption::GetOptionInt("design2u.syncms", "aprixit_sync_id_iblock_prod")), array('ID', 'NAME', 'DEPTH_LEVEL'));
            $mas_razd = array();

            CIBlock::GetFields(COption::GetOptionInt("design2u.syncms", "aprixit_sync_id_iblock_prod"));

            while ($arSection = $rsSection->Fetch()) {
                $mas_razd['REFERENCE'][] = str_pad("", $arSection['DEPTH_LEVEL'], ".", STR_PAD_LEFT) . $arSection['NAME'];
                $mas_razd['REFERENCE_ID'][] = $arSection['ID'];
            }
            return $mas_razd;
        }
    }

    public static function GetOfferProps()
    {
        if (CModule::IncludeModule('iblock') && CModule::IncludeModule('catalog')) {
            $offers_iblock_id = CCatalog::GetByID(COption::GetOptionInt("design2u.syncms", "aprixit_sync_id_iblock_prod"));
            $offers_iblock_id = $offers_iblock_id['OFFERS_IBLOCK_ID'];

            $res = PropertyTable::getList(array('filter' => array("IBLOCK_ID" => $offers_iblock_id, "PROPERTY_TYPE" => array('L', 'S', 'E'), "!CODE" => "CML2_LINK")))->fetchAll();
            $mas_prop = array();
            foreach ($res as $prop) {
                if ($prop['PROPERTY_TYPE'] == 'S' && !empty($prop['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                    $type = Loc::getMessage("PROP_TYPE_A");
                } else if ($prop['PROPERTY_TYPE'] == 'S') {
                    $type = Loc::getMessage("PROP_TYPE_S");
                } else if ($prop['PROPERTY_TYPE'] == 'L') {
                    $type = Loc::getMessage("PROP_TYPE_L");
                } else if ($prop['PROPERTY_TYPE'] == 'E') {
                    if (empty($prop['LINK_IBLOCK_ID'])) {
                        continue;
                    }
                    $type = Loc::getMessage("PROP_TYPE_E");
                }
                $mas_prop['REFERENCE'][] = $prop["NAME"] . $type;
                $mas_prop['REFERENCE_ID'][] = $prop["ID"];
            }

            return $mas_prop;
        }
    }

    public static function GetProdProps()
    {
        if (CModule::IncludeModule('iblock') && CModule::IncludeModule('catalog')) {

            $iblock = COption::GetOptionInt("design2u.syncms", "aprixit_sync_id_iblock_prod");
            $res = PropertyTable::getList(array('filter' => array("IBLOCK_ID" => $iblock, "PROPERTY_TYPE" => array('L', 'S', 'E', 'F', 'N'))))->fetchAll();
            $mas_prop = array();
            foreach ($res as $prop) {
                if ($prop['PROPERTY_TYPE'] == 'S' && !empty($prop['USER_TYPE_SETTINGS_LIST']['TABLE_NAME'])) {
                    $type = Loc::getMessage("PROP_TYPE_A");
                } else if ($prop['PROPERTY_TYPE'] == 'S') {
                    $type = Loc::getMessage("PROP_TYPE_S");
                } else if ($prop['PROPERTY_TYPE'] == 'L') {
                    $type = Loc::getMessage("PROP_TYPE_L");
                } else if ($prop['PROPERTY_TYPE'] == 'F') {
                    $type = Loc::getMessage("PROP_TYPE_F");
                } else if ($prop['PROPERTY_TYPE'] == 'N') {
                    $type = Loc::getMessage("PROP_TYPE_N");
                } else if ($prop['PROPERTY_TYPE'] == 'E') {
                    if (empty($prop['LINK_IBLOCK_ID'])) {
                        continue;
                    }
                    $type = Loc::getMessage("PROP_TYPE_E");
                }
                $mas_prop['REFERENCE'][] = $prop["NAME"] . $type;
                $mas_prop['REFERENCE_ID'][] = $prop["ID"];
            }

            //add standart fields WIDTH LENGTH HEIGHT
            $mas_prop['REFERENCE'][] = Loc::getMessage("PROP_WIDTH");
            $mas_prop['REFERENCE_ID'][] = "standart-aprix-field-WIDTH";
            $mas_prop['REFERENCE'][] = Loc::getMessage("PROP_HEIGHT");
            $mas_prop['REFERENCE_ID'][] = "standart-aprix-field-HEIGHT";
            $mas_prop['REFERENCE'][] = Loc::getMessage("PROP_LENGTH");
            $mas_prop['REFERENCE_ID'][] = "standart-aprix-field-LENGTH";
            $mas_prop['REFERENCE'][] = Loc::getMessage("PROP_WEIGHT");
            $mas_prop['REFERENCE_ID'][] = "standart-aprix-field-WEIGHT";

            return $mas_prop;
        }
    }

    public static function GetOrderGroupsMS(): array
    {
        $res_query = ApiMS::httpGet('entity/group');
        $mas_props = array();
        if (is_array($res_query['rows']) || is_object($res_query['rows'])) {
            foreach ($res_query['rows'] as $row) {
                $id = explode('/', $row['meta']['href']);
                $mas_props['REFERENCE'][] = CAprixitHelp::CheckStrCharset($row['name']);
                $mas_props['REFERENCE_ID'][] = end($id);
            }
        }

        return $mas_props;
    }

    public static function GetOrderPropsSite($filter = array())
    {
        if (CModule::IncludeModule('sale')) {

            $mas_prop = array();
            $db_props = CSaleOrderProps::GetList(array("SORT" => "ASC"), $filter, false, false, array("ID", "NAME", "CODE", "TYPE"));
            while ($props = $db_props->Fetch()) {
                $type_prop = Loc::getMessage("PROP_" . $props["TYPE"]);
                if (!empty($type_prop)) {
                    $mas_prop['REFERENCE'][] = '[' . $props["ID"] . ']' . $props["NAME"] . " " . $type_prop;

                    $mas_prop['REFERENCE_ID'][] = $props["CODE"];
                }
            }

            return $mas_prop;
        }
    }

    public static function GetFieldsKontragents($type_kontragent): array
    {
        $mass = array(
            'legal' => array(
                'REFERENCE' => array(Loc::getMessage('MAIN_NAME'), Loc::getMessage('LEGALTITLE'), Loc::getMessage('LEGALADDRESS_LEGAL'), Loc::getMessage('INN'), Loc::getMessage('KPP'), Loc::getMessage('OGRN'), Loc::getMessage('OKPO')),
                'REFERENCE_ID' => array('name', 'legalTitle', 'legalAddress', 'inn', 'kpp', 'ogrn', 'okpo'),
            ),
            'entrepreneur' => array(
                'REFERENCE' => array(Loc::getMessage('LEGALADDRESS_ENTREPRENEUR'), Loc::getMessage('INN'), Loc::getMessage('OKPO'), Loc::getMessage('OGRNIP'), Loc::getMessage('CERTIFICATENUMBER'), Loc::getMessage('LEGALLASTNAME'), Loc::getMessage('LEGALFIRSTNAME'), Loc::getMessage('LEGALMIDDLENAME')),
                'REFERENCE_ID' => array('legalAddress', 'inn', 'okpo', 'ogrnip', 'certificateNumber', 'legalLastName', 'legalFirstName', 'legalMiddleName'),
            ),
            'individual' => array(
                'REFERENCE' => array(Loc::getMessage('INN'), Loc::getMessage('LEGALLASTNAME'), Loc::getMessage('LEGALFIRSTNAME'), Loc::getMessage('LEGALMIDDLENAME'), Loc::getMessage('LEGALADDRESS_INDIVIDUAL')),
                'REFERENCE_ID' => array('inn', 'legalLastName', 'legalFirstName', 'legalMiddleName', 'legalAddress'),
            ),
        );

        return $mass[$type_kontragent];
    }

    public static function GetTypeKontragents(): array
    {
        return array(
            'REFERENCE' => array(Loc::getMessage('LEGAL'), Loc::getMessage('INDIVIDUAL'), Loc::getMessage('ENTERPRENEUR')),
            'REFERENCE_ID' => array('legal', 'individual', 'entrepreneur'),
        );
    }

    public static function GetOrderStatus()
    {
        if (CModule::IncludeModule('sale')) {
            $statuses_db = CSaleStatus::GetList(array(), array("LID" => "ru"), array('ID', 'NAME'), false, array('ID', 'NAME'));
            $mas_prop = array();
            while ($status = $statuses_db->Fetch()) {
                $mas_prop['REFERENCE'][] = $status["NAME"];
                $mas_prop['REFERENCE_ID'][] = $status["ID"];
            }
            return $mas_prop;
        }
    }

    public static function GetUserGroups(): array
    {
        $rsGroups = CGroup::GetList($by = "c_sort", $order = "asc", array());
        $mas_groups = array();
        while ($group = $rsGroups->Fetch()) {
            $mas_groups['REFERENCE'][] = $group['NAME'];
            $mas_groups['REFERENCE_ID'][] = $group['ID'];
        }

        return $mas_groups;
    }

    public static function GetUserTypes(): array
    {
        $db_ptype = CSalePersonType::GetList(array("SORT" => "ASC"));
        $mas_types = array();
        while ($ptype = $db_ptype->Fetch()) {
            $mas_types['REFERENCE'][] = $ptype['NAME'] . '(' . implode(', ', $ptype['LIDS']) . ')';
            $mas_types['REFERENCE_ID'][] = $ptype['ID'];
        }

        return $mas_types;
    }

    public static function SetIntervalDisc($interval): void
    {
        CAgent::Update(COption::GetOptionInt("design2u.syncms", "aprixit_agent_disc"), array('AGENT_INTERVAL' => intval($interval) * 60));
    }

    public static function GetIntervalDisc()
    {
        $result_db = CAgent::GetById(COption::GetOptionInt("design2u.syncms", "aprixit_agent_disc"));
        if ($result = $result_db->Fetch()) {
            return round(intval($result['AGENT_INTERVAL']) / 60);
        }
    }
}
?>