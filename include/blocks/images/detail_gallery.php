<?
//options from \Aspro\Functions\CAsproPremier::showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>
<div class="gallery-big <?=$arOptions['CONTAINER_CLASS'];?> gap gap--x" 
	data-additional_items='<?=$arOptions['DATA_ITEMS'];?>' 
	<?=$arOptions['DATA_BREAKPOINTS'];?>
>
		<?foreach($arOptions['ITEMS'] as $arPhoto):?>
				<div class="ui-card ui-card--image-scale item fancy-plus grid-list__item <?=$arOptions['ITEM_CLASS'];?>">
						<a href="<?=$arPhoto['src']?>" 
							class="ui-card__image ui-card__image--ratio-1 image-rounded-x flexbox" 
							target="_blank" 
							title="<?=$arPhoto['title']?>"
							<?if ($arOptions['ID']):?>
								rel="reviews-gallery_<?=$arOptions['ID']?>"
							<?endif;?>
						>
								<img src="<?=$arPhoto['preview']?>" class="ui-card__img img" title="<?=$arPhoto['title']?>" alt="<?=$arPhoto['alt']?>" data-id="<?=$arPhoto['id'];?>" />
						</a>
				</div>
		<?endforeach;?>
</div>