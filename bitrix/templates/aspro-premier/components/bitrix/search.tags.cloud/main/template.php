<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);

$templateData = [
	'SEARCH' => !empty($arResult["SEARCH"]),
];

if (!$templateData['SEARCH']) return;
?>
<noindex>
	<div class="search-tags-cloud">
		<div class="tags">
			<div class="line-block line-block--gap line-block--gap-8 line-block--flex-wrap">
				<?foreach ($arResult["SEARCH"] as $key => $res):?>
					<div class="line-block__item">
						<a href="<?=$res["URL"]?>" rel="nofollow" class="bordered chip<?=$arParams['SIZE'] ? ' chip--'.$arParams['SIZE'] : '';?> chip--transparent">
							<span class="chip__label font_14">
								<?=$res["NAME"];?>
							</span>
						</a>
					</div>
				<?endforeach;?>
			</div>
		</div>
	</div>
</noindex>