<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var string $headerBlockType
 * @var bool $bShowHeaderBlock
 * @var bool $bUseMixLink
 */

$arExtensions = [];
?>
<?if ($bShowHeaderBlock && $arParams['USE_FILTER'] !== 'N'):?>
	<?
	$bShowYears = in_array($headerBlockType, ['years_links', 'years_mix']);
	$bFilterSectionTab = $headerBlockType === 'sections_mix';
	$bFilterSectionLink = $headerBlockType === 'sections_links';
	$bShowSections = $bFilterSectionTab || $bFilterSectionLink;
	$type = ($bUseMixLink && !$arSection ? 'tab' : 'link')?>

	<?if ($bShowYears):?>
		<?// show years?>
		<?
		if (
			$arYears = TSolution\Functions::getItemsYear([
				'FILTER' => $arItemFilter,
				'PARAMS' => $arParams
			])
		) {
			$arExtensions[] = 'tabs';

			$bHasYear = (isset($_GET['year']) && (int)$_GET['year']);
			$year = ($bHasYear ? (int)$_GET['year'] : 0);?>

			<?TSolution\Functions::showBlockHtml([
				'FILE' => '/filter/years_'.($bUseMixLink && !$bHasYear ? 'tab' : 'link').'.php',
				'PARAMS' => [
					'HAS_YEAR' => $bHasYear,
					'ITEMS' => $arYears,
					'YEAR' => $year,
					'ALL_ITEMS_LANG' => 'ALL_TIME',
				],
			])?>
			
			<?if ($bHasYear) {
				$GLOBALS[$arParams["FILTER_NAME"]][] = array(
					">=DATE_ACTIVE_FROM" => ConvertDateTime("01.01.".$year, FORMAT_DATE, ''),
					"<DATE_ACTIVE_FROM" => ConvertDateTime("01.01.".($year + 1), FORMAT_DATE, ''),
				);
			}?>
		<?}?>
	<?elseif (
		$bShowSections &&
		(
			(!$arSection && (!$bShowLeftBlock || ($bShowLeftBlock && $bFilterSectionTab))) ||
			($arSection && !$bShowLeftBlock)
		)
	):?>
		<?// show sections?>
		<?
		$arFilter = [
			'IBLOCK_ID' => $arParams['IBLOCK_ID'],
			'ACTIVE' => 'Y',
			'DEPTH_LEVEL' => 1
		];
		$arSelect = array('ID', 'SORT', 'IBLOCK_ID', 'NAME', 'SECTION_PAGE_URL');
		$arParentSections = TSolution\Cache::CIBLockSection_GetList(
			array(
				'NAME' => 'ASC',
				'SORT' => 'ASC',
				'CACHE' => array(
					'TAG' => TSolution\Cache::GetIBlockCacheTag($arParams['IBLOCK_ID']),
					'MULTI' => 'Y'
				)
			),
			$arFilter,
			false,
			$arSelect
		);
		?>
	
		<?if (count($arParentSections) > 1):?>
			<?$arExtensions[] = 'tabs';?>
			<?TSolution\Functions::showBlockHtml([
				'FILE' => "/filter/sections_{$type}.php",
				'PARAMS' => [
					'ITEMS' => $arParentSections,
					'ALL_ITEMS_LANG' => 'ALL_SECTIONS_PROJECT',
					'BASE_URL' => $arParams['SEF_FOLDER'],
					'SECTION' => $arSection ?: []
				],
			])?>
		<?endif;?>
	<?endif;?>
	<?if ($bUseMixLink && !$bHasYear && !$arSection):?>
		<?
		$arExtensions[] = 'mixitup';
		$arParams['NEWS_COUNT'] = 9999;
		?>
	<?elseif ($type == 'link'):?>
		<?$arExtensions[] = 'link_scroll';?>
	<?endif;?>
<?endif;?>
<?
if ($arExtensions) {
	TSolution\Extensions::init($arExtensions);
}
?>