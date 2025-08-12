<?php

namespace Aspro\Premier\Functions;

use CPremier as Solution;

class ExtensionsMobile
{
    public static function register($templatePath = '')
    {
        $path = $templatePath ? $templatePath : SITE_TEMPLATE_PATH;

        $arConfig = [
            'accordion' => [
                'css' => $path.'/css/block/accordion.css',
                'rel' => [
                    Solution::partnerName.'_accordion',
                ],
            ],
            'counter' => [
                'js' => $path.'/js/conditional/counter.min.js',
            ],
            'fancybox' => [
                'js' => $path.'/js/conditional/fancybox.min.js',
            ],
            'fancybox.plus' => [
                'js' => $path.'/js/conditional/fancybox.plus.min.js',
            ],
            'fancybox.video' => [
                'js' => $path.'/js/conditional/fancybox.video.min.js',
            ],
            'filter' => [
                'js' => $path.'/js/conditional/filter.min.js',
            ],
            'gallery' => [
                'css' => $path.'/css/block/gallery.min.css',
            ],
            'gesture' => [
                'js' => [
                    $path.'/js/conditional/gesture/TinyGesture.min.js',
                    $path.'/js/conditional/swipe.min.js',
                ],
            ],
            'popover.dropdown' => [
                'css' => $path.'/css/conditional/popover_dropdown.css',
            ],
            'popup.offers' => [
                'css' => $path.'/css/conditional/popup_offers.css',
                'js' => $path.'/js/conditional/popup_offers.js',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/mobile/popup_offers.php',
                'rel' => [
                    Solution::partnerName.'_filter_mobile',
                    Solution::partnerName.'_scrollbar_filter_mobile',
                ],
            ],
            'scrollbar_filter' => [
                'css' => $path.'/css/block/scrollbar-filter.min.css',
            ],
        ];

        foreach ($arConfig as $ext => $arExt) {
            \CJSCore::RegisterExt(Solution::partnerName.'_'.$ext.'_mobile', array_merge($arExt, ['skip_core' => true]));
        }
    }

    public static function init($arExtensions)
    {
        $arExtensions = is_array($arExtensions) ? $arExtensions : (array) $arExtensions;

        if ($arExtensions) {
            $arExtensions = array_map(function ($ext) {
                return strpos($ext, Solution::partnerName) !== false ? $ext : Solution::partnerName.'_'.$ext.'_mobile';
            }, $arExtensions);

            \CJSCore::Init($arExtensions);
        }
    }
}
