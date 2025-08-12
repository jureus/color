<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader,
	Bitrix\Main\ModuleManager;

global $APPLICATION;

$APPLICATION->AddViewContent('right_block_class', 'catalog_page ');
$APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH.'/css/animation/animate.min.css');
$APPLICATION->AddHeadScript(SITE_TEMPLATE_PATH.'/js/jquery.history.js');

$bShowLeftBlock = (TSolution::getFrontParametrValue('LEFT_BLOCK_SERVICES_DETAIL') === 'Y' && !defined('ERROR_404'));
$APPLICATION->SetPageProperty('MENU', ($bShowLeftBlock ? 'Y' : 'N' ));

// cart
$bOrderViewBasket = TSolution::getFrontParametrValue('ORDER_VIEW') === 'Y';

if($arSection){
	$arInherite = TSolution::getSectionInheritedUF(array(
		'sectionId' => $arSection['ID'],
		'iblockId' => $arSection['IBLOCK_ID'],
		'select' => array(
			'UF_ELEMENT_DETAIL',
			'UF_OFFERS_TYPE',
			'UF_GALLERY_SIZE',
		),
		'filter' => array(
			'GLOBAL_ACTIVE' => 'Y', 
		),
		'enums' => array(
			'UF_ELEMENT_DETAIL',
			'UF_OFFERS_TYPE',
			'UF_GALLERY_SIZE',
		),
	));
}

TSolution::CheckComponentTemplatePageBlocksParams($arParams, __DIR__);

$this->SetViewTarget('more_text_title');
if ($arParams['USE_SHARE'] === 'Y' && $arElement) {
	TSolution\Extensions::init('share');
	TSolution\Functions::showHeadingIcons([
		'CONTENT' => TSolution\Functions::showShareBlock(
			array(
				'INNER_CLASS' => ' item-action__inner item-action__inner--sm',
				'CLASS' => 'top',
				'RETURN' => true,
			)
		)
	]);
}
$this->endViewTarget();

$arParams['OID'] = 0;
if ($oidParam = TSolution::GetFrontParametrValue('CATALOG_OID')) {
	$context=\Bitrix\Main\Context::getCurrent();
	$request=$context->getRequest();
	if ($oid = $request->getQuery($oidParam)) {
		$arParams['OID'] = $oid;
	}
}

$sViewElementTemplate = TSolution\Functions::getValueWithSection([
	'CODE' => 'SERVICES_PAGE_DETAIL',
	'SECTION_VALUE' => $arInherite['UF_ELEMENT_DETAIL'],
	'CUSTOM_VALUE' => $arParams['ELEMENT_TYPE_VIEW'] === 'FROM_MODULE' 
		? TSolution::getFrontParametrValue('SERVICES_PAGE_DETAIL') 
		: $arParams['ELEMENT_TYPE_VIEW'],
]);

TSolution::AddMeta(
	array(
		'og:description' => $arElement['PREVIEW_TEXT'],
		'og:image' => (($arElement['PREVIEW_PICTURE'] || $arElement['DETAIL_PICTURE']) ? CFile::GetPath(($arElement['PREVIEW_PICTURE'] ? $arElement['PREVIEW_PICTURE'] : $arElement['DETAIL_PICTURE'])) : false),
	)
);
?>

<?if($arParams['AJAX_MODE'] == 'Y' && strpos($_SERVER['REQUEST_URI'], 'bxajaxid') !== false):?>
	<script type="text/javascript">
		setStatusButton();
	</script>
<?endif;?>

<div class="detail detail-maxwidth js-popup-block <?=($templateName = $component->{'__template'}->{'__name'})?>" itemscope itemtype="http://schema.org/Service">
	<?@include_once('page_blocks/'.$sViewElementTemplate.'.php');?>

	<?
	if ($arElement['IBLOCK_SECTION_ID']){
		$arSection = TSolution\Cache::CIBlockSection_GetList(array('CACHE' => array('TAG' => TSolution\Cache::GetIBlockCacheTag($arElement['IBLOCK_ID']), 'MULTI' => 'N')), array('ID' => $arElement['IBLOCK_SECTION_ID'], 'ACTIVE' => 'Y'), false, array('ID', 'NAME', 'SECTION_PAGE_URL'));
	}
	?>
	<div class="bottom-links-block">
		<?// back url?>
		<?TSolution\Functions::showBackUrl([
			'URL' => ((isset($arSection) && $arSection) ? $arSection['SECTION_PAGE_URL'] : $arResult['FOLDER'].$arResult['URL_TEMPLATES']['news']),
			'TEXT' => ($arParams['T_PREV_LINK'] ? $arParams['T_PREV_LINK'] : GetMessage('BACK_LINK')),
		]);
		?>
	</div>
</div>