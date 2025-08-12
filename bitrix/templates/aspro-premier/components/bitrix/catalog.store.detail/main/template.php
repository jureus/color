<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$bUseMap = $arParams['USE_MAP'] === 'Y' && $arResult['GPS_N'] && $arResult['GPS_S'];
$typeMap = $arParams['MAP_TYPE'] == 0 ? 'YANDEX' : 'GOOGLE';
$bUseFeedback = $arParams['USE_FEEDBACK'] === 'Y';

$arResult['PHONE'] = (is_array($arResult['PHONE']) ? $arResult['PHONE'] : ($arResult['PHONE'] ? [$arResult['PHONE']] : []));
$arResult['EMAIL'] = (is_array($arResult['EMAIL']) ? $arResult['EMAIL'] : ($arResult['EMAIL'] ? [$arResult['EMAIL']] : []));
$arResult['METRO'] = (is_array($arResult['METRO']) ? $arResult['METRO'] : ($arResult['METRO'] ? [$arResult['METRO']] : []));

$address = $arResult['ADDRESS'];

$arPhotos = [];
$imageID = ($arResult['IMAGE_ID'] ? $arResult['IMAGE_ID'] : false);
if ($imageID) {
    $arImage = CFile::ResizeImageGet($imageID, array('width' => 600, 'height' => 600), BX_RESIZE_IMAGE_PROPORTIONAL);
    $arPhotos[] = array(
        'ID' => $imageID,
        'ORIGINAL' => CFile::GetPath($imageID),
        'PREVIEW' => $arImage,
        'DESCRIPTION' => $address,
    );
}
if (is_array($arResult['MORE_PHOTOS'])) {
    foreach ($arResult['MORE_PHOTOS'] as $i => $photoID) {
        $arPhotos[] = array(
            'ID' => $photoID,
            'ORIGINAL' => CFile::GetPath($photoID),
            'PREVIEW' => CFile::ResizeImageGet($photoID, array('width' => 600, 'height' => 600), BX_RESIZE_IMAGE_PROPORTIONAL),
            'DESCRIPTION' => $address,
        );
    }
}

if ($bUseMap) {
    $mapLAT = $mapLON = $iCountShops = 0;
    $arPlacemarks = [];

    if($arResult['GPS_N'] && $arResult['GPS_S']){
        $mapLAT = floatval($arResult['GPS_N']);
        $mapLON = floatval($arResult['GPS_S']);

        $phones = '';
        $arResult['PHONE'] = (is_array($arResult['PHONE']) ? $arResult['PHONE'] : ($arResult['PHONE'] ? [$arResult['PHONE']] : []));
        foreach ($arResult['PHONE'] as $phone) {
            $phones .= '<div class="value"><a class="dark_link" rel= "nofollow" href="tel:'.str_replace(array(' ', ',', '-', '(', ')'), '', $phone).'">'.$phone.'</a></div>';
        }

        $emails = '';
        $arResult['EMAIL'] = (is_array($arResult['EMAIL']) ? $arResult['EMAIL'] : ($arResult['EMAIL'] ? [$arResult['EMAIL']] : []));
        foreach ($arResult['EMAIL'] as $email) {
            $emails .= '<a class="dark_link" href="mailto:' .$email. '">' .$email . '</a>';
        }

        $metrolist = '';
        $arResult['METRO'] = (is_array($arResult['METRO']) ? $arResult['METRO'] : ($arResult['METRO'] ? [$arResult['METRO']] : []));
        foreach ($arResult['METRO'] as $metro) {
            $metrolist .= '<span class="metro"><i></i>'. $metro . '</span>';
        }

        $popupOptions = [
            'ITEM' => [
                'NAME' => $address,
                'EMAIL' => $arResult['EMAIL'],
                'EMAIL_HTML' => $emails,
                'PHONE' => $arResult['PHONE'],
                'PHONE_HTML' => $phones,
                'METRO' => $arResult['METRO'],
                'METRO_HTML' => $metrolist,
                'SCHEDULE' => $arResult['SCHEDULE'],
                'DISPLAY_PROPERTIES' => [
                    'METRO' => [
                        'NAME' => Loc::getMessage('MYMS_TPL_METRO'),
                    ],
                    'SCHEDULE' => [
                        'NAME' => Loc::getMessage('MYMS_TPL_SCHEDULE'),
                    ],
                    'PHONE' => [
                        'NAME' =>  Loc::getMessage('MYMS_TPL_PHONE'),
                    ],
                    'EMAIL' => [
                        'NAME' => Loc::getMessage('MYMS_TPL_EMAIL'),
                    ]
                ]
            ],
            'PARAMS' => [
                'TITLE' => '',
                'BTN_CLASS' => 'btn btn-secondary-black',
            ],
            'SHOW_QUESTION_BTN' => 'Y',
            'SHOW_SOCIAL' => 'N',
            'SHOW_CLOSE' => 'N',
            'SHOW_TITLE' => 'N',
        ];

        $arPlacemarks[] = array(
            "LAT" => floatval($arResult['GPS_N']),
            "LON" => floatval($arResult['GPS_S']),
            "TEXT" => TSolution\Functions::getItemMapHtml($popupOptions),
        );
    }
}
?>
<div class="contacts-detail shop-detail" itemscope itemtype="http://schema.org/Organization">
    <? //hidden text for validate microdata
    ?>
    <div class="hidden">
        <span itemprop="name"><?= $address ?></span>
    </div>

    <div class="grid-list grid-list--items grid-list--items-1 grid-list--items-2-from-992">
        <? //gallery
        ?>
        <? if ($arPhotos) : ?>
            <?
            $countSlides = count($arPhotos);
            $arOptions = [
                'preloadImages' => false,
                'lazy' => false,
                'keyboard' => true,
                'init' => false,
                'loop' => false,
                'countSlides' => $countSlides,
                'slidesPerView' => 1,
                'pagination' => [
                    'enabled' => true,
                    'el' => ".contacts-detail__image__pagination",
                ],
                'type' => 'contacts_gallery',
            ];
            ?>
            <!-- noindex-->
            <div class="contacts-detail__image contacts-detail__image--gallery outer-rounded-x swipeignore">
                <div class="text-center gallery-big">
                    <div class="swiper slider-solution outer-rounded-x" data-plugin-options='<?= json_encode($arOptions) ?>'>
                        <div class="swiper-wrapper">
                            <? foreach ($arPhotos as $i => $arPhoto) : ?>
                                <div class="swiper-slide">
                                    <a href="<?= $arPhoto['ORIGINAL'] ?>" class="fancy" data-fancybox="item_slider" target="_blank" title="<?= $arPhoto['DESCRIPTION'] ?>">
                                        <div style="background-image:url('<?= $arPhoto['PREVIEW']['src'] ?>')"></div>
                                    </a>
                                </div>
                            <? endforeach; ?>
                        </div>
                    </div>
                    <? if ($arOptions['countSlides'] > 1) : ?>
                        <div class="slider-nav slider-nav--blur swiper-button-next">
                            <?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', 'stroke-use-svg-fff', [
                                'WIDTH' => 6,
                                'HEIGHT' => 12
                            ]); ?>
                        </div>
                        <div class="slider-nav slider-nav--blur swiper-button-prev">
                            <?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#left-hollow', 'stroke-use-svg-fff', [
                                'WIDTH' => 6,
                                'HEIGHT' => 12
                            ]); ?>
                        </div>
                        <div class="contacts-detail__image__pagination swiper-pagination--active-bullet-white swiper-pagination--flex theme-dark absolute z-index-1 pb pb--12"></div>
                    <? endif; ?>
                </div>
            </div>
            <!-- /noindex-->
        <? endif; ?>
        <?if($bUseMap):?>
            <div class="map-view relative outer-rounded-x overflow-block height-fit-content">
                <?if($typeMap == 'GOOGLE'):?>
                    <?$APPLICATION->IncludeComponent(
                        "bitrix:map.google.view",
                        "map",
                        array(
                            "API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'google_map_api_key', ''),
                            "INIT_MAP_TYPE" => "ROADMAP",
                            "COMPONENT_TEMPLATE" => "map",
                            "COMPOSITE_FRAME_MODE" => "A",
                            "COMPOSITE_FRAME_TYPE" => "AUTO",
                            "CONTROLS" => array(
                                0 => "SMALL_ZOOM_CONTROL",
                                1 => "TYPECONTROL",
                            ),
                            "OPTIONS" => array(
                                0 => "ENABLE_DBLCLICK_ZOOM",
                                1 => "ENABLE_DRAGGING",
                            ),
                            "MAP_DATA" => serialize(array("google_lat" => $mapLAT, "google_lon" => $mapLON, "google_scale" => 17, "PLACEMARKS" => $arPlacemarks)),
                            "MAP_HEIGHT" => "460px",
                            "MAP_WIDTH" => "100%",
                            "MAP_ID" => "",
                            "ZOOM_BLOCK" => array(
                                "POSITION" => "right center",
                            )
                        ),
                        false
                    );?>
                <?else:?>
                    <?$APPLICATION->IncludeComponent(
                        "bitrix:map.yandex.view",
                        "map",
                        array(
                            "API_KEY" => \Bitrix\Main\Config\Option::get('fileman', 'yandex_map_api_key', ''),
                            "INIT_MAP_TYPE" => "MAP",
                            "COMPONENT_TEMPLATE" => "map",
                            "COMPOSITE_FRAME_MODE" => "A",
                            "COMPOSITE_FRAME_TYPE" => "AUTO",
                            "CONTROLS" => array(
                                0 => "ZOOM",
                                1 => "SMALLZOOM",
                                2 => "TYPECONTROL",
                            ),
                            "OPTIONS" => array(
                                0 => "ENABLE_DBLCLICK_ZOOM",
                                1 => "ENABLE_DRAGGING",
                            ),
                            "MAP_DATA" => serialize(array("yandex_lat" => $mapLAT, "yandex_lon" => $mapLON, "yandex_scale" => 17, "PLACEMARKS" => $arPlacemarks)),
                            "MAP_HEIGHT" => "460px",
                            "MAP_WIDTH" => "100%",
                            "MAP_ID" => "",
                            "ZOOM_BLOCK" => array(
                                "POSITION" => "right center",
                            )
                        ),
                        false
                    );?>
                <?endif;?>
            </div>
        <?endif;?>
    </div>
    <div class="grid-list grid-list--items grid-list--items-4-from-1200 grid-list--items-3-from-992 grid-list--items-2-from-601 mt mt--12">
        <? if ($address) : ?>
            <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
                <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_ADDRESS') ?></div>
                <div class="font_15 color_dark mt mt--40"><?= $address ?></div>
            </div>
        <? endif; ?>

        <? if ($arResult['METRO']) : ?>
            <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
                <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_METRO') ?></div>
                <? foreach ($arResult['METRO'] as $i => $metro) : ?>
                    <div class="font_15 color_dark mt mt--40"><?= $metro ?></div>
                <? endforeach; ?>
            </div>
        <? endif; ?>

        <? if ($arResult['SCHEDULE']) : ?>
            <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
                <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_SCHEDULE') ?></div>
                <div class="font_15 color_dark mt mt--40"><?= $arResult['SCHEDULE'] ?></div>
            </div>
        <? endif; ?>
        
        <? if ($arResult['PHONE']) : ?>
            <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
                <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_PHONE') ?></div>
                <div class="mt mt--40 flexbox flexbox--align-start flex-grow-0">
                    <? foreach ($arResult['PHONE'] as $i => $phone) : ?>
                        <a class="font_15 no-decoration underline-hover" title="<?= htmlspecialcharsbx($arResult['DISPLAY_PROPERTIES']['PHONE']['DESCRIPTION'][$i]) ?>" href="<?= 'tel:' . str_replace(array(' ', '-', '(', ')'), '', $phone) ?>"><?= $phone ?></a>
                    <? endforeach; ?>
                </div>
            </div>
        <? endif; ?>
        <? if ($arResult['EMAIL']) : ?>
            <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
                <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_EMAIL') ?></div>
                <div class="mt mt--40 flexbox flexbox--align-start flex-grow-0">
                    <? foreach ($arResult['EMAIL'] as $i => $email) : ?>
                        <a class="font_15 no-decoration underline-hover" href="mailto:<?= $email ?>"><?= $email ?></a>
                    <? endforeach; ?>
                </div>
            </div>
        <? endif; ?>
        <div class="grid-list__item flexbox outer-rounded-x grey-bg p p--20">
            <div class="font_13 secondary-color flex-1"><?= Loc::getMessage('T_CONTACTS_SOCIALS') ?></div>
            <div class="mt mt--40">
                <? $APPLICATION->IncludeComponent(
                    "aspro:social.info.premier",
                    ".default",
                    array(
                        "CACHE_TYPE" => "A",
                        "CACHE_TIME" => "3600000",
                        "CACHE_GROUPS" => "N",
                        "COMPONENT_TEMPLATE" => ".default",
                        'SVG' => false,
                        'IMAGES' => true,
                        'ICONS' => true,
                        'SIZE' => 'large',
                        'HIDE_MORE' => false,
                    ),
                    false
                ); ?>
            </div>
        </div>
        <? if ($bUseFeedback) : ?>
            <button type="button" class="grid-list__item flexbox outer-rounded-x bordered p p--20 shadow-hovered shadow-no-border-hovered white-bg pointer stroke-grey-hover" data-event="jqm" data-param-id="aspro_premier_question" data-name="question">
                <div class="font_13 secondary-color flex-1"><?=Loc::getMessage('T_CONTACTS_QUESTION1')?></div>
                <div class="flexbox flexbox--direction-row flexbox--align-center flexbox--justify-between gap gap--12 mt mt--40 width-100 text-align-left flex-grow-0">
                    <div class="font_15 color_dark fw-500"><?= Loc::getMessage('T_CONTACTS_QUESTION2') ?></div>
                    <?= TSolution::showSpriteIconSvg(SITE_TEMPLATE_PATH . '/images/svg/arrows.svg#right-hollow', '', ['WIDTH' => 6, 'HEIGHT' => 12]); ?>
                </div>
            </button>
        <? endif; ?>
    </div>
    <?if(strlen($arResult['DESCRIPTION'])):?>
        <div itemprop="description" class="mt mt--48 mb mb--80 max-width-1092">
            <?=$arResult['DESCRIPTION']?>
        </div>
    <?endif;?>
</div>