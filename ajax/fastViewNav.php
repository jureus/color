<?
include_once('const.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

if (!include_once($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/vendor/php/solution.php')) {
	die();
}

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();
$post = $request->getPostList();

$action = isset($post['action']) ? trim($post['action']) : 'prev';
$elementId = isset($post['element']) ? intval($post['element']) : false;
$iblockId = isset($post['iblock']) ? intval($post['iblock']) : false;
$sectionId = isset($post['section']) ? intval($post['section']) : false;
?>
<?if(
	$elementId > 0 &&
	strlen($action) &&
	\Bitrix\Main\Loader::includeModule(VENDOR_MODULE_ID)
):?>
	<?
	$arFilter = array();
	$filter = isset($_REQUEST['filter']) ? trim($_REQUEST['filter']) : '{}';
	if($filter){
		$arFilter = \Bitrix\Main\Web\Json::decode($filter);
	}
	
	if(
		$sectionId &&
		(
			!$arFilter ||
			(
				!$arFilter['SECTION_ID'] &&
				!$arFilter['SECTION_CODE']
			)
		)		
	){
		$arFilter['SECTION_ID'] = $sectionId;
	}

	if ($arFilter['SECTION_ID'] && strlen($arFilter['SECTION_CODE'])) {
		unset($arFilter['SECTION_CODE']);
	}
	
	$arFilter['INCLUDE_SUBSECTIONS'] = 'Y';
	$arFilter['ACTIVE'] = 'Y';
	$arFilter['GLOBAL_ACTIVE'] = 'Y';

	if(
		!isset($arFilter['IBLOCK_ID']) &&
		$iblockId
	){
		$arFilter['IBLOCK_ID'] = $iblockId;
	}

	$arOrder = array();
	$sort = isset($post['sort']) ? trim($post['sort']) : '{}';
	if($sort) {
		$sort = \Bitrix\Main\Web\Json::decode($sort);
		$arOrder = $sort;
	}
	$arOrder['CACHE'] = array('TAG' => TSolution\Cache::GetIBlockCacheTag($iblockId));

	$arNewItem = array();
	$arItems = TSolution\Cache::CIBlockElement_GetList($arOrder, $arFilter, false, false, array('DETAIL_PAGE_URL'));

	foreach($arItems as $i => $arItem){
		if($arItem['ID'] == $elementId){
			if($action === 'next'){
				if(isset($arItems[$i + 1])){
					$arNewItem = &$arItems[$i + 1];
				}
				else{
					$arNewItem = &$arItems[0];
				}
			}
			else{
				if(isset($arItems[$i - 1])){
					$arNewItem = &$arItems[$i - 1];
				}
				else{
					$arNewItem = &$arItems[count($arItems) - 1];
				}
			}

			break;
		}
	}

	if (is_array($arNewItem['DETAIL_PAGE_URL'])) {
		$arNewItem['DETAIL_PAGE_URL'] = isset($arNewItem['DETAIL_PAGE_URL'][$sectionId])
			? $arNewItem['DETAIL_PAGE_URL'][$sectionId]
			: (isset($arNewItem['IBLOCK_SECTION_ID_SELECTED']) && $arNewItem['IBLOCK_SECTION_ID_SELECTED'] 
				? $arNewItem['DETAIL_PAGE_URL'][$arNewItem['IBLOCK_SECTION_ID_SELECTED']] 
				: reset($arNewItem['DETAIL_PAGE_URL']));
	}

	$_GET['id'] = $_REQUEST['id'] = $arNewItem['ID'];
	$_GET['iblock_id'] = $_REQUEST['iblock_id'] = $arNewItem['IBLOCK_ID'];
	$_GET['item_href'] = $_REQUEST['item_href'] = $arNewItem['DETAIL_PAGE_URL'];

	include('fast_view.php');
	?>
<?endif;?>