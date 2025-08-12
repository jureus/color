<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use Bitrix\Main\Localization\Loc;
global $USER;

$arrowParent = TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right', 'icon-block__icon icon-block__icon--sm down menu-arrow fill-dark-target fill-dark-light-block', ['WIDTH' => 4, 'HEIGHT' => 5]);
$arrowPointer = TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right-pointer', 'stroke-dark-target arrow-parent__item-arrow', ['WIDTH' => 12, 'HEIGHT' => 10]);

ob_start();
	TSolution\Functions::showBlockHtml(['FILE' => 'menu/mobile/partials/button_prev.php']);
$buttonBack = trim(ob_get_clean());
?>
<?if($arResult):?>
	<?
	$bParent = $arResult && $USER->IsAuthorized();
	?>
	<div class="mobilemenu__menu mobilemenu__menu--cabinet">
		<ul class="mobilemenu__menu-list">
			<li class="mobilemenu__menu-item mobilemenu__menu-item--with-icon mobilemenu__menu-item--parent<?=(TSolution::isPersonalPage() ? ' mobilemenu__menu-item--selected' : '')?>">
				<div class="link-wrapper">
					<?$link = TSolution::GetFrontParametrValue('PERSONAL_PAGE_URL', SITE_ID);?>
					<a class="no-decoration fill-dark-light-block" href="<?=$link;?>" title="<?=Loc::getMessage('MY_CABINET')?>">
						<?= $USER->IsAuthorized() 
							? TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#log-in', 'wrapper cabinet mobilemenu__menu-item-svg fill-dark-target', ['WIDTH' => 18, 'HEIGHT' => 18])
							: TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/header_icons.svg#log-out', 'wrapper cabinet mobilemenu__menu-item-svg fill-dark-target', ['WIDTH' => 18, 'HEIGHT' => 18])
						?>
						<span class="icon-block__content">
							<span class="font_15"><?=Loc::getMessage('MY_CABINET');?></span>
							<?=$bParent ? $arrowParent : '';?>
						</span>
						<?if ($bParent):?>
							<span class="toggle_block"></span>
						<?endif;?>
					</a>
				</div>
				<?if($bParent):?>
					<ul class="mobilemenu__menu-dropdown dropdown line-block--gap-0">
						<?=$buttonBack;?>
						
						<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
							<div class="link-wrapper">
								<a class="mobilemenu__item-link no-decoration flexbox pt pt--8 mb mb--16 stroke-dark-parent-all stroke-dark-light mobilemenu__menu-parent-link" href="<?=$link;?>">
									<span class="line-block line-block--gap line-block--gap-16">
										<span class="font_18 fw-500"><?=Loc::getMessage('MY_CABINET');?></span>
										<?=$arrowPointer;?>
									</span>
								</a>
							</div>
						</li>
						<?foreach($arResult as $arItem):?>
							<?$bShowChilds = $arParams['MAX_LEVEL'] > 1;?>
							<?$bParent = $arItem['CHILD'] && $bShowChilds;?>
							<li class="mobilemenu__menu-item<?=($arItem['SELECTED'] ? ' mobilemenu__menu-item--selected' : '')?><?=($bParent ? ' mobilemenu__menu-item--parent' : '')?>">
								<div class="link-wrapper fill-dark-parent-all">
									<?
									if (strpos($arItem["LINK"] ,'?logout=yes') !== false ) {
										$arItem["LINK"].= '&'.bitrix_sessid_get();
									}
									?>
									<a class="no-decoration" href="<?=$arItem["LINK"];?>" title="<?=htmlspecialcharsbx($arItem["TEXT"])?>">
										<span class="font_15"><?=$arItem['TEXT'];?></span>
										<?=$bParent ? $arrowParent : '';?>
									</a>
									<?if($bParent):?>
										<span class="toggle_block"></span>
									<?endif;?>
								</div>
								<?if($bParent):?>
									<ul class="mobilemenu__menu-dropdown dropdown">
										<?=$buttonBack;?>

										<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
											<div class="link-wrapper">
												<a class="mobilemenu__item-link no-decoration flexbox pt pt--8 mb mb--16 stroke-dark-parent-all stroke-dark-light mobilemenu__menu-parent-link" href="<?=$arItem['LINK'];?>">
													<span class="line-block line-block--gap line-block--gap-16">
														<span class="font_18 fw-500"><?=$arItem['TEXT'];?></span>
														<?=$arrowPointer;?>
													</span>
												</a>
											</div>
										</li>
										
										<?foreach($arItem['CHILD'] as $arSubItem):?>
											<?$bShowChilds = $arParams['MAX_LEVEL'] > 2;?>
											<?$bParent = $arSubItem['CHILD'] && $bShowChilds;?>
											<li class="mobilemenu__menu-item<?=($arSubItem['SELECTED'] ? ' mobilemenu__menu-item--selected' : '')?><?=($bParent ? ' mobilemenu__menu-item--parent' : '')?>">
												<div class="link-wrapper stroke-dark-parent-all animate-arrow-hover color-dark-parent-all">
													<a class="no-decoration color-dark-target" href="<?=$arSubItem["LINK"];?>" title="<?=htmlspecialcharsbx($arSubItem["TEXT"])?>">
														<span class="font_15"><?=$arSubItem['TEXT'];?></span>
														<?=$bParent ? $arrowParent : '';?>
													</a>
													<?if($bParent):?>
														<span class="toggle_block"></span>
													<?endif;?>
												</div>
												<?if($bParent):?>
													<ul class="mobilemenu__menu-dropdown dropdown">
														<?=$buttonBack;?>
														
														<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
															<div class="link-wrapper">
																<a class="mobilemenu__item-link no-decoration flexbox pt pt--8 mb mb--16 stroke-dark-parent-all stroke-dark-light mobilemenu__menu-parent-link" href="<?=$arSubItem['LINK'];?>">
																	<span class="line-block line-block--gap line-block--gap-16">
																		<span class="font_18 fw-500"><?=$arSubItem['TEXT'];?></span>
																		<?=$arrowPointer;?>
																	</span>
																</a>
															</div>
														</li>

														<?foreach($arSubItem["CHILD"] as $arSubSubItem):?>
															<?$bShowChilds = $arParams['MAX_LEVEL'] > 3;?>
															<?$bParent = $arSubSubItem['CHILD'] && $bShowChilds;?>
															<li class="mobilemenu__menu-item<?=($arSubSubItem['SELECTED'] ? ' mobilemenu__menu-item--selected' : '')?><?=($bParent ? ' mobilemenu__menu-item--parent' : '')?>">
																<div class="link-wrapper stroke-dark-parent-all color-dark-parent-all">
																	<a class="no-decoration color-dark-target" href="<?=$arSubSubItem["LINK"];?>" title="<?=htmlspecialcharsbx($arSubSubItem["TEXT"])?>">
																		<span class="font_15"><?=$arSubSubItem['TEXT'];?></span>
																		<?=$bParent ? $arrowParent : '';?>
																	</a>
																	<?if($bParent):?>
																		<span class="toggle_block"></span>
																	<?endif;?>
																</div>

																<?if($bParent):?>
																	<ul class="mobilemenu__menu-dropdown dropdown">
																		<?=$buttonBack;?>
														
																		<li class="mobilemenu__menu-item mobilemenu__menu-item--title">
																			<div class="link-wrapper">
																				<a class="mobilemenu__item-link no-decoration flexbox pt pt--8 mb mb--16 stroke-dark-parent-all stroke-dark-light mobilemenu__menu-parent-link" href="<?=$arSubSubItem['LINK'];?>">
																					<span class="line-block line-block--gap line-block--gap-16">
																						<span class="font_18 fw-500"><?=$arSubSubItem['TEXT'];?></span>
																						<?=$arrowPointer;?>
																					</span>
																				</a>
																			</div>
																		</li>

																		<?foreach($arSubSubItem["CHILD"] as $arSubSubSubItem):?>
																			<li class="mobilemenu__menu-item<?=($arSubSubSubItem['SELECTED'] ? ' mobilemenu__menu-item--selected' : '')?>">
																				<div class="link-wrapper stroke-dark-parent-all">
																					<a class="no-decoration" href="<?=$arSubSubSubItem["LINK"];?>" title="<?=htmlspecialcharsbx($arSubSubSubItem["TEXT"])?>">
																						<span class="font_15"><?=$arSubSubSubItem['TEXT'];?></span>
																					</a>
																				</div>
																			</li>
																		<?endforeach;?>
																	</ul>
																<?endif;?>
															</li>
														<?endforeach;?>
													</ul>
												<?endif;?>
											</li>
										<?endforeach;?>
									</ul>
								<?endif;?>
							</li>
						<?endforeach;?>
					</ul>
				<?endif;?>
			</li>
		</ul>
	</div>
<?endif;?>