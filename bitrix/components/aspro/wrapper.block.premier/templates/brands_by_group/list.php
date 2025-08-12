<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?if ($arItems):?>
	<?$nCountItems = count($arItems);?>
	<div class="brands-group-wrapper">
		<?
		$bManyGroups = $nCountItems > 1;
		$nLetterIndex = 0;
		?>
		<?foreach ($arItems as $letter => $arBrands):?>
			<?
			$nLetterIndex++;
			if (empty($arBrands['ITEMS'])) continue;
			?>
			<div class="brand__wrapper border-top<?=$nLetterIndex === $nCountItems ? ' border-bottom' : '';?>">
				<div class="brand__item">
					<div class="line-block line-block--flex-wrap line-block--align-normal line-block--gap line-block--gap-8">
						<div class="line-block__item brand__item-letter font_24 fw-500">
							<?=$letter;?>
						</div>
						<div class="line-block__item flex-1">
							<div class="brand__list column-gap column-gap--12 row-gap row-gap--24 font_15 mt mt--4">
								<?$limit = $bManyGroups ? 16 : PHP_INT_MAX;?>
								<?foreach ($arBrands['ITEMS'] as $key => $arItem):?>
									<?if ($key > ($limit - 2)) break // only 16 elements?>
									<div class="brand__list-item">
										<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="dark_link"><?=$arItem['NAME'];?></a>
									</div>
								<?endforeach;?>
								<?if (count($arBrands['ITEMS']) > $limit-1):?>
									<div class="brand__list-item">
										<span class="colored-link pointer filter-link" data-letter="<?=$arBrands['PREFIX'].$arBrands['CODE'];?>"><?=GetMessage('ALL_BRANDS_ON_LETTER', ['#LETTER#' => $letter]);?></span>
									</div>
								<?endif;?>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?endforeach;?>
	</div>
<?endif;?>