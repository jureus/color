<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<div class="filter-compact-block">
	<div class="bx_filter bx_filter_vertical">
		<div class="smartfilter scrollbar-filter__container">
			<?TSolution\Functions::showBlockHtml([
				'FILE' => 'filter/partials/filter_header.php',
				'PARAMS' => [
					'TITLE' => '',
					'TITLE_CLASS' => 'scrollbar-filter__title',
				],
			]);?>

			<div class="bx_filter_parameters">
				<div class="scrollbar-filter__content"></div>
			</div>
		</div>
	</div>
</div>