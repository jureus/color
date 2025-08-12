<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

$bTab = isset($tabCode) && $tabCode === 'link_property_goods';
?>
<?//show goods block?>
<?if ($templateData['GOODS']['VALUE']):?>
	<?if (!isset($html_link_property_goods)):?>
		<?$GLOBALS['arrGoodsFilter'] = array('ID' => $templateData['GOODS']['VALUE']);?>
		<?
		$bCheckAjaxBlock = TSolution::checkRequestBlock("goods-list-inner");
		$isAjax = (TSolution::checkAjaxRequest() && $bCheckAjaxBlock) ? 'Y' : 'N';
		?>
		<?ob_start();?>
		<?TSolution\Functions::showBlockHtml([
			'FILE' => '/detail_linked_goods.php',
			'PARAMS' => array_merge(
				$arParams,
				array(
					'ORDER_VIEW' => $bOrderViewBasket,
					'CHECK_REQUEST_BLOCK' => $bCheckAjaxBlock,
					'IS_AJAX' => $isAjax,
				)
			)
		]);?>
		<?$html_link_property_goods = trim(ob_get_clean());?>
	<?endif;?>

	<?if ($html_link_property_goods && strpos($html_link_property_goods, 'error') === false):?>
		<?if (
			isset($_SERVER["HTTP_X_REQUESTED_WITH"]) &&
			strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == "xmlhttprequest" &&
			isset($_GET["ajax_get_filter"]) && $_GET["ajax_get_filter"] == "Y"
		) {
			$isAjaxFilter = "Y";
		}
		if (isset($isAjaxFilter) && $isAjaxFilter == "Y") {
			$isAjax = "N";
		}
		?>
		<?if ($bTab):?>
			<?if (!isset($bShow_goods)):?>
				<?$bShow_goods = true;?>
			<?else:?>
				<div class="tab-pane link_property_goods <?=(!($iTab++) ? ' active' : '')?>" id="link_property_goods">
					<div class="ajax-pagination-wrapper" data-class="goods-list-inner">
						<div class="inner_wrapper relative">
							<?if ($isAjax === 'Y') $APPLICATION->RestartBuffer();?>
							<?=$html_link_property_goods;?>
							<?if ($isAjax === 'Y') die();?>
						</div>
					</div>
				</div>
			<?endif;?>
		<?else:?>
			<div class="detail-block ordered-block link_property_goods" id="link_property_goods">
				<?TSolution\Template\Epilog\Blocks::showBlockTitle($arParams["~T_GOODS"]);?>

				<div class="ajax-pagination-wrapper" data-class="goods-list-inner">
					<div class="inner_wrapper relative">
						<?if ($isAjax === 'Y') $APPLICATION->RestartBuffer();?>
						<?=$html_link_property_goods;?>
						<?if ($isAjax === 'Y') die();?>
					</div>
				</div>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>