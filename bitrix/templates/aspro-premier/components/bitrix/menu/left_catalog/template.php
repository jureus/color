<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

ob_start();
  include 'side_brands.php';
$brandsHTML = trim(ob_get_clean());
?>
<?/* recursive menu callback */?>
<?$show_left_catalog_submenu = function (array $arResult, int $depth = 1) use (&$show_left_catalog_submenu, $brandsHTML, $arParams) {?>
  <div class="left-menu__item-dropdown height-100 border-left">
    <div class="left-menu__item-dropdown-container height-100 pt pt--left-menu pb pb--8">
      <div class="left-menu__item-dropdown-column height-100">
        <div class="left-menu__container height-100 scrollbar">
          <ul class="left-menu__wrapper line-block line-block--column line-block--align-normal line-block--gap line-block--gap-0 pl pl--0 height-100">
            <?foreach ($arResult as $arItem):?>
              <li class="left-menu__item line-block__item m m--0 static">
                <div class="left-menu__item-container<?=$arItem['CHILD'] ? ' left-menu__item-container--has-child' : '';?> p-inline p-inline--8">
                  <a href="<?=$arItem['LINK'];?>" class="left-menu__item-link<?=$arItem['SELECTED'] ? ' active fw-500' : '';?> font_15 button-rounded-x no-decoration p-block p-inline p-inline--12 flexbox">
                    <span class="line-block line-block--gap line-block--gap-12">
                      <span class="flex-1"><?=$arItem['TEXT'];?></span>

                      <?if ($arItem['CHILD']):?>
                        <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right', 'icon-block__icon icon-block__icon--dropdown fill-dark-light', ['WIDTH' => 4,'HEIGHT' => 5]);?>
                      <?endif;?>
                    </span>
                  </a>
                  
                  <?if ($arItem['CHILD'] && $arParams['MAX_LEVEL']):?>
                    <?$show_left_catalog_submenu($arItem['CHILD'], $depth+1);?>
                  <?endif;?>

                  <?/* banner|brands */?>
                  <?if ($arItem['CHILD']):?>
                    <?
                    $GLOBALS['arTopMenuBannersFilter'] = [
                      'PROPERTY_SHOW_MENU' => $arItem["LINK"]
                    ];
                    ob_start();
                      include 'side_banners.php';
                    $bannersHTML = trim(ob_get_clean());
                    ?>
                    <div class="left-menu__sidebar height-100<?=$depth > 1 ? ' left-menu__sidebar--hide-to-1100' : '';?>">
                      <?if ($bannersHTML):?>
                        <div class="left-menu__sidebar-content scrollbar height-100 p-inline p-inline--32 pt pt--left-menu pb pb--8">
                          <div class="line-block line-block--column line-block--align-normal line-block--gap line-block--gap-20">
                            <?if ($bannersHTML):?>
                              <div class="line-block__item">
                                <?=$bannersHTML;?>
                              </div>
                            <?endif;?>

                            <?if ($brandsHTML):?>
                              <div class="line-block__item">
                                <?include 'side_brands.php';?>
                              </div>
                            <?endif;?>
                          </div>
                        </div>
                      <?endif;?>
                    </div>
                  <?endif;?>
                  <?/* */?>
                </div>
              </li>
            <?endforeach;?>
          </ul>
        </div>
      </div>
    </div>
  </div>
<?};?>
<?/* */?>

<div class="layout__left-menu left-menu height-100">
  <div class="left-menu__container height-100 scrollbar pl pl--8">
    <ul class="left-menu__wrapper left-menu__wrapper--root line-block line-block--column line-block--align-normal line-block--gap line-block--gap-0">
      <?foreach ($arResult as $arItem):?>
        <?
        $bShowImg = (
          strlen($arItem['PARAMS']['PICTURE'] ?? '') 
          || isset($arItem['PARAMS']['SECTION_ICON'])
        ) && TSolution::getFrontParametrValue('LEFT_BLOCK_CATALOG_ICONS') === 'Y';
        ?>
        <li class="left-menu__item left-menu__item--root line-block__item m m--0 static">
          <div class="left-menu__item-container<?=$arItem['CHILD'] ? ' left-menu__item-container--has-child' : '';?> left-menu__item-container--root pr pr--8">
            <?/* link */?>
            <a href="<?=$arItem['LINK'];?>" class="left-menu__item-link<?=$arItem['SELECTED'] ? ' active fw-500' : '';?> left-menu__item-link--root font_15 button-rounded-x no-decoration p-block p-inline p-inline--12 flexbox">
              <span class="line-block line-block--gap line-block--gap-12">
                <?if ($bShowImg):?>
									<?
									$imageID = $arItem['PARAMS']['ICON'] ?? $arItem['PARAMS']['PICTURE'];
									$image = CFile::GetPath($imageID);
									?>
									<?if ($image):?>
										<span class="left-menu__item-icon">
											<?if (
												strpos($image, ".svg") !== false 
												&& TSolution::getFrontParametrValue('COLORED_CATALOG_ICON') === 'Y'
											):?>
												<?TSolution\Functions::showSVG([
													'PATH' => $image,
													'CLASS' => 'wrapper',
												]);?>
											<?else:?>
												<img class="lazyload" data-src="<?=$image;?>" src="<?=TSolution\Functions::showBlankImg($image);?>" alt="<?=$arChild['NAME'];?>" title="<?=$arChild['NAME']?>" />
											<?endif;?>
										</span>
									<?endif;?>
                <?endif;?>

                <span class="flex-1"><?=$arItem['TEXT'];?></span>

                <?if ($arItem['CHILD']):?>
                  <?=TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#right', 'icon-block__icon icon-block__icon--dropdown fill-dark-light', ['WIDTH' => 4,'HEIGHT' => 5]);?>
                <?endif;?>
              </span>
            </a>
            <?/* */?>

            <?/* submenu */?>
            <?if ($arItem['CHILD']):?>
              <?$show_left_catalog_submenu($arItem['CHILD']);?>
            <?endif;?>
            <?/* */?>
            
            <?/* banner|brands */?>
            <?if ($arItem['CHILD']):?>
              <?
              $GLOBALS['arTopMenuBannersFilter'] = [
                'PROPERTY_SHOW_MENU' => $arItem["LINK"]
              ];
              ob_start();
                include 'side_banners.php';
              $bannersHTML = trim(ob_get_clean());
              ?>
              <div class="left-menu__sidebar height-100">
                <?if ($bannersHTML || $brandsHTML):?>
                  <div class="left-menu__sidebar-content scrollbar height-100 p-inline p-inline--32 pt pt--left-menu pb pb--8">
                    <div class="line-block line-block--column line-block--align-normal line-block--gap line-block--gap-20">
                      <?if ($bannersHTML):?>
                        <div class="line-block__item">
                          <?=$bannersHTML;?>
                        </div>
                      <?endif;?>

                      <?if ($brandsHTML):?>
                        <div class="line-block__item">
                          <?include 'side_brands.php';?>
                        </div>
                      <?endif;?>
                    </div>
                  </div>
                <?endif;?>
              </div>
            <?endif;?>
            <?/* */?>
          </div>
        </li>
      <?endforeach;?>
    </ul>
  </div>
</div>