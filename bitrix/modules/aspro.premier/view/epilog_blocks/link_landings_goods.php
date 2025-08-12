<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?>

<?//show news block?>
<?if (
	$templateData['FILTER_URL']
	|| $templateData['SECTIONS']
	|| (
		isset($templateData['GOODS'])
		&& !empty($templateData['GOODS']['VALUE'])
	)
):?>
	<?
	$catalogIBlockID = $arParams['CATALOG_IBLOCK_ID'] ?? TSolution::GetFrontParametrValue('CATALOG_IBLOCK_ID');
	$filterName = 'arFilterCatalog';
	$filterDir = 'landings';
	?>
	<?include_once("catalog/{$filterDir}/filter.php");?>

	<?
	$arFilter = [
		'IBLOCK_ID' => $catalogIBlockID,
		'ACTIVE' => 'Y'
	];
	if ($templateData['SECTIONS']) {
		$arFilter['SECTION_ID'] = $templateData['SECTIONS'];
		$arFilter['INCLUDE_SUBSECTIONS'] = 'Y';
	} elseif (
		!$templateData['FILTER_URL']
		&& isset($templateData['GOODS'])
		&& !empty($templateData['GOODS']['VALUE'])
	) {
		$arFilter['ID'] = $templateData['GOODS']['VALUE'];
	}
	$iCountElement = TSolution\Cache::CIblockElement_GetList(
		[
			'CACHE' => [
				'TAG' => TSolution\Cache::GetIBlockCacheTag($catalogIBlockID),
				'MULTI' => 'N'
			]
		],
		array_merge($arFilter, $GLOBALS[$filterName]),
		[]
	);
	?>

	<?if ($iCountElement):?>
		<?$GLOBALS[$filterName.'ITEMS'] = array_merge($arFilter, $GLOBALS[$filterName]);?>

		<div class="detail-block ordered-block list_items link_landings_goods" id="link_landings_goods">
			<?$isAjax = (\TSolution::checkAjaxRequest() ? 'Y' : 'N');?>
			<?TSolution\Template\Epilog\Blocks::showBlockTitle($templateData['H3_GOODS'] ?? $arParams['T_GOODS']);?>

			<?if ($isAjax == "N"):?>
				<?
				$frame = new \Bitrix\Main\Composite\BufferArea('catalog-elements-landing-block');
				$frame->begin();
				$frame->setAnimation(true);
				?>
			<?endif;?>

			<?

			include_once("catalog/sort.php");

			switch ($display) {
				case 'price':
					$arParams['DISPLAY'] = 'catalog_table';
					break;
				case 'table':
				case 'title':
					$arParams['DISPLAY'] = 'catalog_block';
					break;
				case 'list':
					$arParams['DISPLAY'] = 'catalog_list';
					break;
			}

			$linerow = TSolution\Template\DisplayTypes::getInstance()->getElementsInRow($APPLICATION->GetProperty('MENU') === 'Y');
			?>

			<?if ($isAjax == "Y"):?>
				<?$APPLICATION->RestartBuffer();?>
			<?endif;?>

			<?if ($isAjax == "N"):?>
				<div class="ajax_load <?=$display;?>-view">
			<?endif;?>

				<?\TSolution\Functions::showBlockHtml([
					'FILE' => '/detail_linked_goods.php',
					'PARAMS' => array_merge(
						$arParams,
						array(
							'OPT_BUY' => $arParams['OPT_BUY'],
							'FILTER_NAME' => $filterName.'ITEMS',
							'IS_AJAX' => $isAjax,
							'LINE_TO_ROW' => $linerow,
							'ELEMENT_IN_ROW' => $linerow,
							"ELEMENT_SORT_FIELD" => $arAvailableSort[$sortKey]["SORT"],
							"ELEMENT_SORT_ORDER" => strtoupper($order),
							"SHOW_PROPS_TABLE" => strtolower(\TSolution::GetFrontParametrValue('SHOW_TABLE_PROPS')),
							"ITEM_HOVER_SHADOW" => true,
							"IS_CATALOG" => true,
						)
					)
				]);?>

			<?if ($isAjax == "N"):?>
				</div>
				<?$frame->end();?>
			<?else:?>
				<?die();?>
			<?endif;?>
		</div>
	<?endif;?>
<?endif;?>
