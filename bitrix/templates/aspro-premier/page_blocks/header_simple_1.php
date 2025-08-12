<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
include($_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/settings.php');

global $arTheme;

$headerHeight = '76px';
?>

<header class="header header_simple header_simple_1<?=$bIncludeRegionsList ? ' header--with_regions' : '';?> <?=TSolution::ShowPageProps('HEADER_COLOR_CLASS')?>">
	<div class="header__inner header__inner--paddings p-block p-block--28 header__inner--bordered">
		<div class="maxwidth-theme<?=!$bNarrowHeader ? ' maxwidth-theme--no-maxwidth' : '';?> relative">
			<div class="line-block line-block--justify-between line-block--gap line-block--gap-32 flex-1">
				<?if ($bIncludeRegionsList):?>
					<?//regions?>
					<div class="line-block__item icon-block--with_icon">
						<?
						$arRegionsParams = array();
						if($bAjax) {
							$arRegionsParams['POPUP'] = 'N';
						}
						TSolution::ShowListRegions($arRegionsParams);?>
					</div>
				<?endif;?>

				<?/* logo */?>
				<div class="line-block__item line-block line-block--column line-block--gap">
					<div class="logo <?=htmlspecialcharsbx($logoClass);?> line-block__item no-shrinked">
						<?TSolution::ShowBufferedLogo();?>
					</div>
				</div>
				<?/** */?>

				<?//show phone and callback?>
				<?
				$blockOptions = array(
					'PARAM_NAME' => 'HEADER_TOGGLE_PHONE',
					'BLOCK_TYPE' => 'PHONE',
					'IS_AJAX' => $bAjax,
					'AJAX_BLOCK' => $ajaxBlock,
					'VISIBLE' => $bShowPhone && $bPhone,
					'WRAPPER' => 'line-block__item no-shrinked',
					'CALLBACK' => false,
				);
				?>
				<?=\TSolution\Functions::showHeaderBlock($blockOptions);?>
			</div>
		</div>

		<?if(
			$bAjax &&
			(
				preg_match('/^HEADER_/', $ajaxBlock) &&
				!preg_match('/^HEADER_FIXED_/', $ajaxBlock)
			)
		) {
			$APPLICATION->restartBuffer();
			die();
		}?>
	</div>
</header>
<?
\TSolution::$arCssVariables['--header-height'] = $headerHeight;
?>
