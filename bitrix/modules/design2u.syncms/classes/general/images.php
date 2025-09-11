<?

use Bitrix\Main\Config\Option;
use Design2u\Syncms\Helper;
use Design2u\Syncms\Logger\ImageLogger;
use Bitrix\Main\Localization\Loc;
use Design2u\Syncms\MS\Endpoints\Product;
use Design2u\Syncms\Services\Collection;
use Design2u\Syncms\Services\MSEmitter;
use Design2u\Syncms\Site\Options;
use Bitrix\Main\Loader;

Loader::includeModule("iblock");
Loader::includeModule("catalog");

class CSyncImages
{
    const PATH_TEMP_IMAGE_DIRECTORY = "/upload/design2u.syncms/img_second/";
    const SIZE_SECTIONS_PATH_NAME_CHUNKS = 20;

    public $login;
    public $pass;
    private $productsMS;
    private $iblock_id;
    private $offers_iblock_id;
    private $id_active_prop;
    private $is_prev_pict;
    private $is_detail_pict;
    private $prop_id_mass_img;
    private $prop_id_mass_img_offer;
    private $prop_id_mass_img_first_pict;
    private $prop_id_mass_img_offer_first_pict;
    private $imagesLogger;
    private string $rootDirectory;
    private MSEmitter $msEmitter;
    private array $listFoldersForUpload;
    private mixed $metaStepSynchronization;
    private int $sectionChunkNumber;
    private string $statusProductSynch;

    function __construct()
    {
        $this->rootDirectory = Helper::clearRootPath($_SERVER['DOCUMENT_ROOT']);
        $this->msEmitter = new MSEmitter($this->rootDirectory . self::PATH_TEMP_IMAGE_DIRECTORY);
        $this->login = COption::GetOptionString("design2u.syncms", "aprixit_login");
        $this->pass = COption::GetOptionString("design2u.syncms", "aprixit_pass");

        $this->productsMS = [];
        $this->iblock_id = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_id_iblock_prod');

        $arCatalog = CCatalogSku::GetInfoByIBlock($this->iblock_id);
        $this->offers_iblock_id = $arCatalog['IBLOCK_ID'];

        $name_act_prop = COption::GetOptionString("design2u.syncms", "aprixit_sync_name_active_prop");
        if ($name_act_prop == 'notsetdubl') {
            $name_act_prop = 'notset';
        }
        $this->id_active_prop = $name_act_prop;
        $this->listFoldersForUpload = Options::getListSettingsByOptionName('aprixit_sync_prod_folders_ms');
        $this->is_prev_pict = COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_upl_pic_anons");
        $this->is_detail_pict = COption::GetOptionInt("design2u.syncms", "aprixit_sync_prod_upl_pic_det");
        if ($this->is_prev_pict || $this->is_detail_pict) {
            $this->prop_id_mass_img = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_prod_prop_pict');
            $this->prop_id_mass_img_offer = COption::GetOptionInt('design2u.syncms', 'aprixit_sync_offer_prop_pict');

            if (substr($this->prop_id_mass_img, 0, 5) == '11111') {
                $this->prop_id_mass_img = substr($this->prop_id_mass_img, 5);
                $this->prop_id_mass_img_first_pict = true;
            } else {
                $this->prop_id_mass_img_first_pict = false;
            }

            if (substr($this->prop_id_mass_img_offer, 0, 5) == '11111') {
                $this->prop_id_mass_img_offer = substr($this->prop_id_mass_img_offer, 5);
                $this->prop_id_mass_img_offer_first_pict = true;
            } else {
                $this->prop_id_mass_img_offer_first_pict = false;
            }
        }

        $isCollectDetailLogs = Option::get(Helper::MODULE_ID, 'isCollectDetailLogs', 0);
        $this->imagesLogger = new ImageLogger($_SERVER['DOCUMENT_ROOT'], !!$isCollectDetailLogs);
    }

    private function ClearPictureFolder()
    {
        $files = glob(IMG_DIR_SECOND . '*');
        foreach ($files as $file) {
            if (is_file($file))
                unlink($file);
        }
    }

    public function constructChunkProductFilter(): array
    {
        $baseFilterParams = [];

        if ($this->id_active_prop == 'archived') {
            $baseFilterParams['archived'] = [
                'true',
                'false'
            ];
        }

        $arReturn = [];
        if (!empty($this->listFoldersForUpload)) {
            foreach (array_chunk($this->listFoldersForUpload, self::SIZE_SECTIONS_PATH_NAME_CHUNKS) as $chunkSectionCode) {
                $arReturn[] = array_merge($baseFilterParams, [
                    'pathName' => Collection::collect($chunkSectionCode)->map(function ($pathNameMS) {
                        return $pathNameMS;
                    })->toArray()
                ]);
            }
        }

        if (empty($arReturn)) {
            $arReturn[] = $baseFilterParams;
        }

        return $arReturn;
    }

    public function getImagesMS(string $nextHref, int $sectionChunkNumber = 0)
    {
        $this->ClearPictureFolder();

        $productMSClient = Product::createByDefaultConnection();

        if (!empty($nextHref)) {
            $productMSClient->setFullPath($nextHref);
            $arChunksFilter = $this->constructChunkProductFilter();
        } else {
            $productMSClient->setLimit(COUNT_STEP_IMAGES);
            $arChunksFilter = $this->constructChunkProductFilter();

            if (isset($arChunksFilter[$sectionChunkNumber])) {
                foreach ($arChunksFilter[$sectionChunkNumber] as $codeFilterField => $valueFilterField) {
                    $productMSClient->setFilter([
                        $codeFilterField => $valueFilterField
                    ], $codeFilterField == 'pathName' ? "~=" : false);
                }
            }
        }

        $msResponse = $productMSClient->jsonGet();
        $tempProducts = $msResponse->getResponse();

        $this->metaStepSynchronization = $tempProducts["meta"];
        $this->sectionChunkNumber = !empty($tempProducts["meta"]["nextHref"]) ? $sectionChunkNumber : ($sectionChunkNumber + 1);

        if (empty($tempProducts["meta"]["nextHref"]) && !isset($arChunksFilter[$sectionChunkNumber + 1])) {
            $this->statusProductSynch = "end";
        } else {
            $this->statusProductSynch = "process";
        }

        foreach ($tempProducts['rows'] as $temp_prod) {
            if ($this->is_prev_pict || $this->is_detail_pict) {
                if ($temp_prod['images']['meta']['size'] > 0) {

                    $temp_img_mass = ApiMS::httpGet($temp_prod['images']['meta']['href'], 'IMAGES', 'MS_SITE');

                    if (!is_array($temp_img_mass)) {
                        $this->imagesLogger->info("Error MS" . $temp_img_mass);
                        continue;
                    }

                    $mass_img = $this->msEmitter->downloadAndGetImage($temp_img_mass['rows'][0]['meta']['downloadHref']);

                    if (!empty($this->prop_id_mass_img)) {

                        if (!$this->prop_id_mass_img_first_pict) {
                            unset($temp_img_mass['rows'][0]);
                        }

                        $mass_prop_img = [$this->prop_id_mass_img => []];
                        foreach ($temp_img_mass['rows'] as $temp_img_ms) {
                            $temp_img_gen = $this->msEmitter->downloadAndGetImage($temp_img_ms['meta']['downloadHref']);
                            if ($temp_img_gen != false && substr($temp_img_gen['name'], -1) != '.') {
                                $mass_prop_img[$this->prop_id_mass_img][] = ["VALUE" => $temp_img_gen, "DESCRIPTION" => $temp_img_gen['name']];
                                $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR_SECOND . $temp_img_gen['name'];
                            }
                        }
                    }

                    if (!empty($mass_prop_img)) {
                        $this->productsMS[$temp_prod['externalCode']]['SET_PICTURES'] = $mass_prop_img;
                    }

                    if ($mass_img != false && substr($mass_img['name'], -1) != '.') {
                        if ($this->is_prev_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = $mass_img;
                        }
                        if ($this->is_detail_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = $mass_img;
                        }
                    } else {
                        //temp, can del
                        $res_el_temp = CIBlockElement::GetList([], ["IBLOCK_ID" => $this->iblock_id, "XML_ID" => $temp_prod['externalCode']], false, ["nPageSize" => 1], ["ID"]);
                        $id_err_el = "";
                        if ($ob = $res_el_temp->GetNext()) {
                            $id_err_el = "ID - " . $ob['ID'] . ' ';
                        }

                        $this->imagesLogger->info(Loc::getMessage("LOG_ERROR_RAZSH") . $id_err_el . $temp_prod['name']);
                    }

                    if (!empty($mass_img['name'])) {
                        $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR_SECOND . $mass_img['name'];
                    }

                } else {
                    if ($this->is_prev_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = ['del' => 'Y'];
                    }
                    if ($this->is_detail_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = ['del' => 'Y'];
                    }
                }
                if (intval($temp_prod['variantsCount']) > 0) {
                    $this->GetModificationImg($temp_prod['id']);
                }
            }
        }

        $this->GetSiteData();
        $this->CheckFiles();
    }

    private function CheckFiles()
    {
        foreach ($this->productsMS as $external_prod => $prod) {
            if (empty($prod['SITE_DATA']['ID'])) {
                continue;
            }
            if (!empty($prod['FIELDS_SET']['PREVIEW_PICTURE']) && !empty($prod['FIELDS_SET']['PREVIEW_PICTURE']['tmp_name'])) {
                if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($prod['SITE_DATA']['PREVIEW_PICTURE'])) == md5_file($prod['FIELDS_SET']['PREVIEW_PICTURE']['tmp_name'])) {
                    unset($this->productsMS[$external_prod]['FIELDS_SET']['PREVIEW_PICTURE']);
                }
            }
            if (!empty($prod['FIELDS_SET']['DETAIL_PICTURE']) && !empty($prod['FIELDS_SET']['DETAIL_PICTURE']['tmp_name'])) {
                if (md5_file($_SERVER["DOCUMENT_ROOT"] . CFile::GetPath($prod['SITE_DATA']['DETAIL_PICTURE'])) == md5_file($prod['FIELDS_SET']['DETAIL_PICTURE']['tmp_name'])) {
                    unset($this->productsMS[$external_prod]['FIELDS_SET']['DETAIL_PICTURE']);
                }
            }
            //for multiple img prop
            if (!empty($this->prop_id_mass_img)) {
                if ($prod['IBLOCK_ID'] == $this->iblock_id) {
                    $prop_img = $this->prop_id_mass_img;
                } else if ($prod['IBLOCK_ID'] == $this->offers_iblock_id) {
                    $prop_img = $this->prop_id_mass_img_offer;
                }
                $res = CIBlockElement::GetProperty($prod['IBLOCK_ID'], $prod['SITE_DATA']['ID'], ["sort" => "asc"], ["ID" => $prop_img]);
                $must_upd_picts = false;
                $key_num = 0;
                while ($ob = $res->GetNext()) {
                    if (!empty($ob['VALUE']) &&
                        !empty($prod['SET_PICTURES'][$prop_img][$key_num]['VALUE']['tmp_name'])
                    ) {
                        if (md5_file($_SERVER['DOCUMENT_ROOT'] . CFile::GetPath($ob['VALUE'])) != md5_file($prod['SET_PICTURES'][$prop_img][$key_num]['VALUE']['tmp_name'])) {
                            $must_upd_picts = true;
                            break;
                        }
                        $key_num++;
                    } elseif (empty($prod['SET_PICTURES'][$prop_img][$key_num]['VALUE']['tmp_name'])) {
                        $must_upd_picts = false;
                    } else {
                        $must_upd_picts = true;
                    }
                }
                if (!empty($prod['SET_PICTURES'][$prop_img][$key_num++])) {
                    $must_upd_picts = true;
                }
                if (!$must_upd_picts) {
                    unset($this->productsMS[$external_prod]['SET_PICTURES']);
                }
            }
        }
    }

    private function GetSiteData()
    {
        $iblocks = [$this->iblock_id];
        if ($this->offers_iblock_id) {
            $iblocks[] = $this->offers_iblock_id;
        }

        $db_res = CIBlockElement::GetList(
            ["ID" => "DESC"],
            ["EXTERNAL_ID" => array_keys($this->productsMS), "IBLOCK_ID" => $iblocks],
            false,
            false,
            ['ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'EXTERNAL_ID']
        );

        while ($ar_res = $db_res->Fetch()) {
            $this->productsMS[$ar_res['EXTERNAL_ID']]['SITE_DATA']['ID'] = $ar_res['ID'];
            $this->productsMS[$ar_res['EXTERNAL_ID']]['SITE_DATA']['PREVIEW_PICTURE'] = $ar_res['PREVIEW_PICTURE'];
            $this->productsMS[$ar_res['EXTERNAL_ID']]['SITE_DATA']['DETAIL_PICTURE'] = $ar_res['DETAIL_PICTURE'];
            $this->productsMS[$ar_res['EXTERNAL_ID']]['IBLOCK_ID'] = $ar_res['IBLOCK_ID'];
        }
    }

    private function GetModificationImg($id_prod)
    {
        $modifications = ApiMS::httpGet('entity/variant?limit=1000&filter=productid=' . $id_prod . ";archived=true;archived=false;", 'IMAGES', 'MS_SITE');
        if (!empty($modifications['rows'])) {
            foreach ($modifications['rows'] as $temp_prod) {
                if ($temp_prod['images']['meta']['size'] > 0) {
                    $temp_img_mass = ApiMS::httpGet($temp_prod['images']['meta']['href'], 'IMAGES', 'MS_SITE');
                    $mass_img = $this->msEmitter->downloadAndGetImage($temp_img_mass['rows'][0]['meta']['downloadHref']);

                    if (!empty($this->prop_id_mass_img_offer)) {

                        if (!$this->prop_id_mass_img_offer_first_pict) {
                            unset($temp_img_mass['rows'][0]);
                        }

                        $mass_prop_img = [$this->prop_id_mass_img_offer => []];
                        foreach ($temp_img_mass['rows'] as $temp_img_ms) {
                            $temp_img_gen = $this->msEmitter->downloadAndGetImage($temp_img_ms['meta']['downloadHref']);
                            if ($temp_img_gen != false && substr($temp_img_gen['name'], -1) != '.') {
                                $mass_prop_img[$this->prop_id_mass_img_offer][] = ["VALUE" => $temp_img_gen, "DESCRIPTION" => $temp_img_gen['name']];
                                $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR_SECOND . $temp_img_gen['name'];
                            }
                        }
                    }
                    if (!empty($mass_prop_img)) {
                        $this->productsMS[$temp_prod['externalCode']]['SET_PICTURES'] = $mass_prop_img;
                    }

                    if ($mass_img != false && substr($mass_img['name'], -1) != '.') {
                        if ($this->is_prev_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = $mass_img;
                        }
                        if ($this->is_detail_pict) {
                            $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = $mass_img;
                        }
                    } else {
                        //temp, can del
                        $res_el_temp = CIBlockElement::GetList([], ["IBLOCK_ID" => $this->iblock_id, "XML_ID" => $temp_prod['externalCode']], false, ["nPageSize" => 1], ["ID"]);
                        $id_err_el = "";
                        if ($ob = $res_el_temp->GetNext()) {
                            $id_err_el = "ID - " . $ob['ID'] . ' ';
                        }
                        $this->imagesLogger->info(Loc::getMessage("LOG_ERROR_RAZSH") . $id_err_el . $temp_prod['name']);
                    }
                    if (!empty($mass_img['name'])) {
                        $this->productsMS[$temp_prod['externalCode']]['del_imgs'][] = IMG_DIR_SECOND . $mass_img['name'];
                    }
                } else {
                    if ($this->is_prev_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['PREVIEW_PICTURE'] = ['del' => 'Y'];
                    }
                    if ($this->is_detail_pict) {
                        $this->productsMS[$temp_prod['externalCode']]['FIELDS_SET']['DETAIL_PICTURE'] = ['del' => 'Y'];
                    }
                }
            }
        }
    }

    public function StartSync()
    {
        $num_setted = 0;

        foreach ($this->productsMS as $product) {
            if (!empty($product['SITE_DATA']['ID'])) {

                if (!empty($product['FIELDS_SET'])) {
                    $el = new CIBlockElement;
                    if ($el->Update($product['SITE_DATA']['ID'], $product['FIELDS_SET']) == false) {
                        $this->imagesLogger->info(Loc::getMessage('LOG_ERROR_IMG') . $el->LAST_ERROR . ' ID - ' . $product['SITE_DATA']['ID']);
                    } else {
                        $this->imagesLogger->infoDetail(Loc::getMessage('LOG_OK_IMG') . ' ID - ' . $product['SITE_DATA']['ID'], [], [basename(__FILE__), __LINE__]);
                        $num_setted++;
                    }
                }

                if (!empty($product['SET_PICTURES'])) {
                    if ($product['IBLOCK_ID'] == $this->iblock_id) {
                        $prop_img = $this->prop_id_mass_img;
                    } else if ($product['IBLOCK_ID'] == $this->offers_iblock_id) {
                        $prop_img = $this->prop_id_mass_img_offer;
                    }

                    if (is_array($product['SET_PICTURES'][$prop_img]) && empty($product['SET_PICTURES'][$prop_img])) {
                        $product['SET_PICTURES'][$prop_img] = ["VALUE" => "", "DESCRIPTION" => ""];
                    }
                    CIBlockElement::SetPropertyValuesEx($product['SITE_DATA']['ID'], $product['IBLOCK_ID'], $product['SET_PICTURES']);
                }
            }

            foreach ($product['del_imgs'] as $del_img) {
                if (!empty($del_img)) {
                    unlink($del_img);
                }
            }
        }

        $this->imagesLogger->info(Loc::getMessage('LOG_RESULT_IMG', ["#COUNT#" => $num_setted]));
    }

    public function getMetaStepSynchronization(): mixed
    {
        return $this->metaStepSynchronization;
    }

    public function getSectionChunkNumber(): int
    {
        return $this->sectionChunkNumber;
    }

    public function getStatusProductSynch(): string
    {
        return $this->statusProductSynch;
    }
}


?>