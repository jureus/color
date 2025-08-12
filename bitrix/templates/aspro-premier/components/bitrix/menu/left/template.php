<?if( !defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true ) die();?>
<?$this->setFrameMode(true);?>
<?use \Bitrix\Main\Localization\Loc;?>
<?
if(!function_exists("ShowSubItemsLeft")){
	function ShowSubItemsLeft($arItem, $bCatalog = false){
		$selectedKey = TSolution\Functions::checkSelected($arItem["CHILD"]);
		$filterSelect = $bCatalog &&  $selectedKey!== false && $arItem['CHILD'][$selectedKey]['CHILD'];
		?>
		<?if($arItem["CHILD"]):?>
			<?$noMoreSubMenuOnThisDepth = false;?>
			<div class="submenu-wrapper <?=$filterSelect ? 'submenu-wrapper--filtred' : ''?>">
				<ul class="submenu">
					<?foreach($arItem["CHILD"] as $arSubItem):?>
						<?
						$activeLink = $bCatalog && TSolution\Functions::CheckSelected($arSubItem["CHILD"])!== false;
						?>
						<?if(!$filterSelect || $arSubItem["SELECTED"]):?>
							<?$isSelectedParentInCatalog = ($arItem["SELECTED"] && $activeLink );?>
							<li class="<?=($arSubItem["SELECTED"] ? "active opened" : "")?><?=($arSubItem["CHILD"] ? " child" : "")?>">
								<span class="link-wrapper stroke-dark-light gap gap--4 stroke-dark-parent-all <?=($isSelectedParentInCatalog ? "arrow-left-icon" : "");?>">
									<?if($isSelectedParentInCatalog):?>
										<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#left-big', ' stroke-dark-target', ['WIDTH' => 16,'HEIGHT' => 16]);?>
									<?endif;?>
									<a href="<?=$arSubItem["LINK"]?>" class="dark_link sublink rounded-x <?=($arSubItem["CHILD"] && $arSubItem["SELECTED"] ? "font_15 sublink--child" : "font_14")?> <?=(!$activeLink && $arSubItem["SELECTED"] ? " link--active" : "")?> <?=($isSelectedParentInCatalog ? 'fw-500' : '');?>">
										<?=$arSubItem["TEXT"]?>
									</a>
								</span>
								<?if(!$noMoreSubMenuOnThisDepth):?>
									<?ShowSubItemsLeft($arSubItem, $bCatalog);?>
								<?endif;?>
							</li>
						<?endif;?>
						<?$noMoreSubMenuOnThisDepth = (boolean) TSolution::isChildsSelected($arSubItem["CHILD"]);?>
					<?endforeach;?>
				</ul>
			</div>
		<?endif;?>
		<?
	}
}
?>
<?if($arResult):?>
	<?$bCatalog = TSolution::IsCatalogPage();?>
	<aside class="sidebar">
		<?if ($bCatalog):?>
			<div class="slide-block">
				<div class="slide-block__head title-menu stroke-dark-parent-all gap gap--4 dropdown-select__title link-opacity-color link-opacity-color--hover stroke-dark-light fw-500 font_15 <?=($_COOKIE['MENU_CLOSED'] == 'Y' ? ' closed' : ' opened');?>" data-id="MENU">
					<?=Loc::getMessage('CATALOG_LINK');?>
					<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-big', 'stroke-dark-target dropdown-select__arrow-right ml ml--4', ['WIDTH' => 16,'HEIGHT' => 16]);?>
					<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#down-big', 'stroke-dark-target dropdown-select__arrow-down ml ml--4', ['WIDTH' => 16,'HEIGHT' => 16]);?>
				</div>
				<div class="slide-block__body" <?=($_COOKIE['MENU_CLOSED'] == 'Y' ? '' : 'style="display: block;"');?>>
			<?endif;?>
				
		<ul class="nav nav-list side-menu">
			<?
				$selectedKey = TSolution\Functions::checkSelected($arResult);
				$filterSelect = $bCatalog &&  $selectedKey!== false && $arResult[$selectedKey]['CHILD'];
			?>
			<?foreach($arResult as $arItem):?>
				<?
				$activeLink = $bCatalog && TSolution\Functions::CheckSelected($arItem["CHILD"])!== false;
				?>
				<?if( !$filterSelect || $arItem["SELECTED"] ):?>
					<?$isSelectedParentInCatalog = ($arItem["SELECTED"] && $activeLink );?>
					<li class="top-level <?=($arItem["SELECTED"] ? "opened active" : "")?> <?=($arItem["CHILD"] && !isset($arItem["NO_PARENT"]) ? "child" : "")?>">
						<span class="link-wrapper stroke-dark-light gap gap--4 stroke-dark-parent-all <?=($isSelectedParentInCatalog ? "arrow-left-icon" : "");?>">
							<?if( strpos($arItem["LINK"] ,'?logout=yes') !== false ){
								$arItem["LINK"].= '&'.bitrix_sessid_get();
							}?>
							<?if($isSelectedParentInCatalog):?>
								<?=\TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#left-big', ' stroke-dark-target', ['WIDTH' => 16,'HEIGHT' => 16]);?>
							<?endif;?>
							<a href="<?=$arItem["LINK"]?>" class="dark_link top-level-link font_15 rounded-x <?=($arItem["SELECTED"] && !$activeLink  ? " link--active" : "")?> link-with-flag <?=($isSelectedParentInCatalog ? 'fw-500' : '')?> <?=($arItem["SELECTED"] && $bCatalog ? 'sublink--child' : '')?>"> <?=(isset($arItem["PARAMS"]["BLOCK"]) && $arItem["PARAMS"]["BLOCK"] ? $arItem["PARAMS"]["BLOCK"] : "");?>
								<?=$arItem["TEXT"]?>
							</a>
						</span>
						<?ShowSubItemsLeft($arItem, $bCatalog);?>
					</li>
				<?endif;?>
			<?endforeach;?>
		</ul>
		<?if ($bCatalog):?>
			</div>
			</div>
		<?endif;?>
	</aside>
<?endif;?>