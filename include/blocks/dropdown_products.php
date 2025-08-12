<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ) die();?>

<?//options from \Aspro\Functions\CAsproPremier::showBlockHtml?>
<?
use CPremier as Solution;
$arOptions = (array)$arConfig['PARAMS'];
$arItems = $arConfig['PARAMS']['ITEMS'];
$type = $arConfig['PARAMS']['TYPE'];
?>

<div class="top-hover-product-wrap dropdown theme-root dropdown--relative dropdown-product-outer mt mt--8 outer-rounded-x">
	<div class="items_wrap cart dropdown-product overflow-block pt pt--8">
		
		<div class="items scrollbar dropdown-product__items">
			<? foreach ($arItems as $k => $arItem) :?>
				<div class="dropdown-product__item js-popup-block p-block p-block--16 p-inline p-inline--20">
					<div class="line-block line-block-gap line-block--gap line-block--gap-20 line-block--align-normal" data-item="<?=$arItem['JSON_DATA']?>">
						<div class="line-block__item">
							<div class="dropdown-product__item-image">
								<? if ($arItem["DETAIL_PAGE_URL"]) : ?><a href="<?= $arItem["DETAIL_PAGE_URL"] ?>" class="thumb flexbox"><? endif; ?>
								<? if ($arItem["IMAGE"]["src"]) { ?>
									<img src="<?= $arItem["IMAGE"]["src"] ?>" alt="<?= $arItem["NAME"]; ?>" title="<?= $arItem["NAME"]; ?>" />
								<? } else { ?>
									<img src="<?= SITE_TEMPLATE_PATH ?>/images/svg/noimage_product.svg" alt="<?= $arItem["NAME"] ?>" title="<?= $arItem["NAME"] ?>" width="72" height="72" />
								<? } ?>
								<? if ($arItem["DETAIL_PAGE_URL"]) : ?></a><? endif; ?>
							</div>
						</div>
						<div class="line-block__item flex-1 line-block line-block--gap line-block--gap-4 line-block--align-flex-start">
							<div class="dropdown-product__item-info flex-1 line-block__item height-100 line-block line-block--gap line-block--gap-0">									
								<div class="font_14 line-block__item dropdown-product__item-title lineclamp-3 ">
									<? if ($arItem["DETAIL_PAGE_URL"]) : ?><a class="dark_link" href="<?= $arItem["DETAIL_PAGE_URL"] ?>"><? endif; ?><?= $arItem["NAME"] ?><? if ($arItem["DETAIL_PAGE_URL"]) : ?></a><? endif; ?>
								</div>
							</div>
							<div class="line-block__item no-shrinked dropdown-product-action dropdown-product__item-remove pointer remove fill-dark-light-block " title="<?=GetMessage('T_BUTTON_REMOVE_ITEM')?>" data-action="<?=$type?>" >
								<?=Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH."/images/svg/header_icons.svg#remove", "remove wrapper", ['WIDTH' => 18,'HEIGHT' => 18]);?>
							</div>
						</div>
					</div>
				</div>
			<? endforeach; ?>
		</div>
	</div>

	<div class="foot dropdown-product-foot mr mr--20 ml ml--20 pt pt--20 pb pb--20 border-top">		
		<div class="buttons">
			<div class="wrap_button ">
				<a href="<?= $arConfig['PARAMS']['PATH_TO_ALL'] ?>" class="btn btn-default btn-lg btn-wide"><span><?= $arConfig['PARAMS']['TITLE_TO_ALL'] ?></span></a>
			</div>
		</div>
	</div>
</div>