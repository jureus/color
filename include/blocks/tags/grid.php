<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();

// options from TSolution\Functions:showBlockHtml
$arOptions = $arConfig['PARAMS'];
?>

<div class="grid-list grid-list--items grid-list--items-2-from-601">
	<?foreach ($arConfig['ITEMS'] as $arPhoto):?>
		<div class="grid-list__item outer-rounded-x">
			<div class="flexbox">
				<img src="<?=$arPhoto['DETAIL']['SRC']?>" 
					class="img-responsive inline lazy outer-rounded-x"  
					title="<?=$arPhoto['TITLE']?>" 
					alt="<?=$arPhoto['ALT']?>" 

					<?if ($arOptions['USE_PHOTOTAGS']):?>
						data-photoid="<?=$arPhoto['DETAIL']['ID']?>" 
						data-field="<?=$arOptions['FIELD_ID'];?>"
					<?endif;?>
				/>
			</div>
		</div>
	<?endforeach;?>
</div>