<?php

namespace Aspro\Premier\Functions;

use CPremier as Solution;

class Extensions
{
    public static function get(string $code, string $templatePath = ''): array
    {
        $arExtensions = static::getList($templatePath);

        $extension = $arExtensions[$code] ?? [];
        if ($extension) {
            $extension = array_filter($extension, fn($key) => in_array($key, ['js', 'css']), ARRAY_FILTER_USE_KEY);
            foreach ($extension as $type => $files) {
                foreach ($files as $key => $path) {
                    $fp = \Bitrix\Main\Application::getDocumentRoot().$path;
                    if (\Bitrix\Main\IO\File::isFileExists($fp)) {
                        $filetime = filemtime($fp);
                        $extension[$type][$key] .= '?'.$filetime;
                    }
                }
            }
        }

        return $extension;
    }

    protected static function getList(string $templatePath = ''): array
    {
        $path = $templatePath ?: SITE_TEMPLATE_PATH;

        if (Solution::isMobileTemplate() && !$templatePath) {
            $path = \Aspro\Premier\Mobile\General::$solutionPath;
        }

        return [
            'accordion' => [
                'css' => $path.'/css/autoload/accordion.css',
                'js' => $path.'/js/autoload/accordion.js',
            ],
            'animate' => [
                'css' => $path.'/css/animation/animation_ext.min.css',
            ],
            'alphanumeric' => [
                'js' => $path.'/js/jquery.alphanumeric.js',
            ],
            'back_url' => [
                'css' => $path.'/css/back-url.min.css',
            ],
            'banners' => [
                'css' => $path.'/css/conditional/banners.min.css',
            ],
            'banner_char' => [
                'css' => $path.'/css/conditional/banner_char.min.css',
            ],
            'basket' => [
                'js' => $path.'/js/basket.min.js',
                'css' => [
                    $path.'/css/basket.sale.min.css',
                ],
            ],
            'bigdata' => [
                'js' => $path.'/js/bigdata.js',
            ],
            'bootstrap' => [
                'js' => $path.'/vendor/bootstrap.js',
                'css' => [
                    $path.'/css/bootstrap.css',
                    $path.'/css/theme-elements.min.css',
                ],
            ],
            'bootstrap.lite' => [
                'js' => $path.'/js/lite.bootstrap.js',
            ],
            'bottom_icons_panel' => [
                'css' => $path.'/css/bottom-icons-panel.min.css',
            ],
            'bottom_icons_panel.region' => [
                'js' => $path.'/js/conditional/bottom-icons-panel.region.js',
            ],
            'brands' => [
                'css' => $path.'/css/conditional/brands.min.css',
            ],
            'catalog' => [
                'css' => $path.'/css/catalog.min.css',
                'rel' => [
                    Solution::partnerName.'_prices',
                    Solution::partnerName.'_pagination',
                ],
            ],
            'catalog_block' => [
                'css' => $path.'/css/catalog-block.min.css',
            ],
            'catalog_comments' => [
                'css' => $path.'/css/conditional/catalog-comments.css',
                'js' => $path.'/js/conditional/catalog-comments.js',
            ],
            'catalog_product_analog' => [
                'css' => $path.'/css/conditional/catalog-product-analog.css',
            ],
            'chip' => [
                'css' => $path.'/css/chip.min.css',
            ],
            'choise' => [
                'js' => $path.'/js/conditional/choise.js',
            ],
            'collaps' => [
                'js' => $path.'/js/conditional/collaps.js',
            ],
            'contacts' => [
                'css' => $path.'/css/conditional/contacts.min.css',
            ],
            'controls' => [
                'js' => $path.'/js/autoload/controls.js',
            ],
            'cookie' => [
                'js' => $path.'/vendor/jquery.cookie.js',
            ],
            'countdown' => [
                'css' => $path.'/css/conditional/countdown.css',
                'js' => [
                    $path.'/js/jquery.plugin.min.js',
                    $path.'/js/jquery.countdown.min.js',
                    $path.'/js/jquery.countdown-ru.min.js',
                    $path.'/js/conditional/countdown.js',
                ],
            ],
            'deal' => [
                'css' => $path.'/css/deal.min.css',
            ],
            'detail' => [
                'css' => $path.'/css/detail.min.css',
            ],
            'docs' => [
                'css' => $path.'/css/file-type.min.css',
            ],
            'drag_scroll' => [
                'css' => $path.'/css/dragscroll.min.css',
                'js' => $path.'/js/dragscroll.min.js',
            ],
            'drop' => [
                'css' => $path.'/css/conditional/drop.css',
                'js' => $path.'/js/conditional/drop.js',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/drop.php',
            ],
            'dropdown-products' => [
                'css' => $path.'/css/conditional/dropdown-products.min.css',
            ],
            'dropdown_select' => [
                'css' => $path.'/css/conditional/dropdown-select.min.css',
            ],
            'easing' => [
                'js' => $path.'/vendor/jquery.easing.js',
            ],
            'eye.password' => [
                'js' => $path.'/js/conditional/eye.password.min.js',
            ],
            'fadeslider' => [
                'js' => $path.'/js/conditional/fadeslider.js',
                'css' => [
                    $path.'/css/conditional/fadeslider.css',
                    $path.'/vendor/css/carousel/swiper/swiper-bundle.min.css',
                    $path.'/css/slider.swiper.min.css',
                    $path.'/css/slider.min.css',
                ],
            ],
            'fancybox' => [
                'js' => $path.'/js/jquery.fancybox.min.js',
                'css' => [
                    $path.'/css/jquery.fancybox.min.css',
                    $path.'/css/fancybox-gallery.min.css',
                ],
            ],
            'file_input' => [
                'js' => $path.'/js/conditional/file-input.js',
            ],
            'filter_panel' => [
                'css' => $path.'/css/filter-panel.min.css',
            ],
            'flexbox' => [
                'css' => $path.'/css/autoload/flexbox.min.css',
            ],
            'font-awesome' => [
                'css' => $path.'/css/fonts/font-awesome/css/font-awesome.min.css',
            ],
            'gallery' => [
                'css' => $path.'/css/gallery.min.css',
                'js' => $path.'/js/gallery.min.js',
            ],
            'header_opacity' => [
                'css' => $path.'/css/conditional/header-opacity.min.css',
            ],
            'hint' => [
                'css' => $path.'/css/conditional/hint.min.css',
                'js' => $path.'/js/conditional/hint.min.js',
            ],
            'iframe_appear' => [
                'js' => $path.'/js/conditional/iframe_appear.min.js',
            ],
            'index_tabs' => [
                'js' => $path.'/js/index-tabs.min.js',
            ],
            'intl_phone_input' => [
                'js' => [
                    $path.'/vendor/intl.phone/js/intlTelInput.js',
                ],
                'css' => [
                    $path.'/vendor/intl.phone/css/intlTelInput.css',
                    $path.'/css/intl.phone/intlTelCustom.css',
                ],
            ],
            'images' => [
                'css' => $path.'/css/autoload/images.min.css',
            ],
            'input_numeric' => [
                'js' => $path.'/js/conditional/input_numeric.js',
            ],
            'item_action' => [
                'css' => $path.'/css/item-action.min.css',
                'js' => $path.'/js/item-action.min.js',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/itemaction.php',
            ],
            'landings_list' => [
                'css' => $path.'/css/landings-list.min.css',
            ],
            'left_column' => [
                'css' => $path.'/css/conditional/left_column.css',
            ],
            'link_scroll' => [
                'js' => $path.'/js/sectionLinkScroll.min.js',
            ],
            'logo' => [
                'js' => $path.'/js/logo.min.js',
            ],
            'map' => [
                'css' => $path.'/css/conditional/map.min.css',
                'js' => $path.'/js/conditional/map.min.js',
            ],
            'map.front' => [
                'css' => $path.'/css/conditional/map.front.min.css',
            ],
            'map.items' => [
                'js' => $path.'/js/conditional/map.items.min.js',
            ],
            'menu_aim' => [
                'js' => $path.'/vendor/js/jquery.menu-aim.min.js',
            ],
            'menu_many_items' => [
                'js' => $path.'/js/menu_many_items.min.js',
                'css' => $path.'/css/menu_many_items.min.css',
            ],
            'metrika.goals' => [
                'js' => [
                    $path.'/js/metrika.goals.min.js',
                ],
                'rel' => [Solution::partnerName.'_cookie'],
            ],
            'mixitup' => [
                'css' => $path.'/css/conditional/mixitup.css',
                'js' => [
                    $path.'/js/conditional/mixitup.min.js',
                    $path.'/vendor/js/jquery.mixitup.min.js',
                ],
            ],
            'notice' => [
                'js' => $path.'/js/notice.min.js',
                'css' => $path.'/css/notice.min.css',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/notice.php',
            ],
            'order' => [
                'js' => $path.'/js/order.min.js',
                'css' => [
                    $path.'/css/order.min.css',
                ],
            ],
            'owl_carousel' => [
                'js' => [
                    $path.'/vendor/js/carousel/owl/owl.carousel.js',
                ],
                'css' => [
                    $path.'/vendor/css/carousel/owl/owl.carousel.css',
                    $path.'/vendor/css/carousel/owl/owl.theme.default.css',
                    // $path.'/css/owl-styles.css'
                ],
            ],
            'pagination' => [
                'js' => $path.'/js/conditional/pagination.js',
            ],
            'phone_input' => [
                'js' => [
                    $path.'/js/phone/phone_input.js',
                ],
            ],
            'phone_mask' => [
                'js' => [
                    $path.'/js/jquery.inputmask.bundle.min.js',
                ],
            ],
            'phonecode' => [
                'js' => $path.'/js/phonecode.min.js',
                'css' => $path.'/css/phonecode.min.css',
            ],
            'phoneorlogin' => [
                'js' => $path.'/js/phoneorlogin.min.js',
                'css' => $path.'/css/phoneorlogin.css',
            ],
            'phones_dropdown' => [
                'css' => $path.'/css/conditional/phones-dropdown.css',
            ],
            'popover' => [
                'js' => $path.'/js/conditional/popover.js',
                'css' => $path.'/css/conditional/popover.css',
            ],
            'popover.order_status' => [
                'css' => $path.'/css/conditional/popover_order_status.css',
            ],
            'prices' => [
                'css' => $path.'/css/conditional/prices.min.css',
                'js' => $path.'/js/conditional/prices.min.js',
                'rel' => [
                    Solution::partnerName.'_stickers',
                ],
            ],
            'profile' => [
                'css' => $path.'/css/profile.min.css',
            ],
            'rate' => [
                'css' => $path.'/css/conditional/rate.min.css',
            ],
            'rating' => [
                'css' => $path.'/css/rating.min.css',
            ],
            'read_more' => [
                'css' => $path.'/css/conditional/read_more.min.css',
            ],
            'regions.define' => [
                'js' => $path.'/js/regions.define.min.js',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/regionality.php',
            ],
            'regions.confirm' => [
                'css' => $path.'/css/regions.confirm.min.css',
                'js' => $path.'/js/regions.confirm.min.js',
                'rel' => [
                    Solution::partnerName.'_set_cookie_on_domains',
                ],
            ],
            'regions.popup' => [
                'css' => $path.'/css/regions.popup.min.css',
                'rel' => [
                    Solution::partnerName.'_skeleton',
                    Solution::partnerName.'_chip',
                    Solution::partnerName.'_set_cookie_on_domains',
                    Solution::partnerName.'_ui',
                ],
            ],
            'reviews' => [
                'css' => $path.'/css/reviews.min.css',
            ],
            'rounded_columns' => [
                'css' => $path.'/css/rounded-columns.min.css',
            ],
            'sale_linked' => [
                'css' => $path.'/css/sale-linked.min.css',
            ],
            'scroll_to_top' => [
                'css' => [
                    $path.'/css/scroll_to_top.min.css',
                ],
                'js' => [
                    $path.'/js/scroll_to_top.min.js',
                ],
            ],
            'scroll_header_tags' => [
                'css' => $path.'/css/scroll_header_tags.min.css',
            ],
            'searchtitle' => [
                'css' => $path.'/css/conditional/search-title.min.css',
                'js' => $path.'/js/conditional/searchtitle.js',
                'lang' => '/bitrix/modules/'.Solution::moduleID.'/lang/'.LANGUAGE_ID.'/lib/searchtitle.php',
            ],
            'search_page' => [
                'css' => $path.'/css/search-page.min.css',
            ],
            'section_gallery' => [
                'js' => $path.'/js/conditional/section_gallery.min.js',
            ],
            'section_toggle' => [
                'css' => $path.'/css/autoload/section-toggle.css',
                'js' => $path.'/js/autoload/section-toggle.js'
            ],
            'select_offer' => [
                'js' => $path.'/js/select_offer.min.js',
                'rel' => [Solution::partnerName.'_select_offer_func'],
            ],
            'select_offer_func' => [
                'js' => $path.'/js/select_offer_func.min.js',
            ],
            'select_offer_load' => [
                'js' => $path.'/js/select_offer_load.min.js',
            ],
            'set_cookie_on_domains' => [
                'js' => [
                    $path.'/js/setCookieOnDomains.js',
                ],
                'rel' => [Solution::partnerName.'_cookie'],
            ],
            'share' => [
                'css' => $path.'/css/share.min.css',
            ],
            'skeleton' => [
                'css' => $path.'/css/skeleton.css',
            ],
            'smart_filter' => [
                'js' => [
                    $path.'/js/smart-filter.min.js',
                ],
                'rel' => [
                    Solution::partnerName.'_smart_filter.script',
                    Solution::partnerName.'_smart_filter.ui',
                    Solution::partnerName.'_animate',
                ],
            ],
            'smart_filter.ui' => [
                'css' => $path.'/css/smart-filter.min.css',
            ],
            'stars' => [
                'js' => $path.'/js/conditional/stars.min.js',
            ],
            'stickers' => [
                'css' => $path.'/css/conditional/sticker.min.css',
            ],
            'stores_amount' => [
                'js' => $path.'/js/conditional/stores_amount.min.js',
            ],
            'stories' => [
                'css' => $path.'/css/conditional/stories.css',
                'js' => $path.'/js/conditional/stories.js',
            ],
            'swiper_init' => [
                'js' => $path.'/js/slider.swiper.min.js',
                'rel' => [
                    Solution::partnerName.'_swiper',
                ],
            ],
            'swiper' => [
                'js' => $path.'/vendor/js/carousel/swiper/swiper-bundle.min.js',
                'css' => [
                    $path.'/vendor/css/carousel/swiper/swiper-bundle.min.css',
                    $path.'/css/slider.swiper.min.css',
                    $path.'/css/slider.min.css',
                ],
                'rel' => [
                    Solution::partnerName.'_swiper_init',
                ],
            ],
            'swiper_events' => [
                'js' => $path.'/js/slider.swiper.galleryEvents.min.js',
            ],
            'tableScroller' => [
                'js' => $path.'/js/tableScroller.min.js',
            ],
            'tabs' => [
                'css' => $path.'/css/tabs.min.css',
            ],
            'tabs.history' => [
                'js' => [
                    $path.'/js/jquery.history.js',
                    $path.'/js/autoload/tabs-history.min.js',
                ],
            ],
            'toggle_panel' => [
                'css' => $path.'/css/toggle-panel.min.css',
            ],
            'ui' => [
                'js' => $path.'/js/jquery-ui.min.js',
            ],
            'ui-card' => [
                'css' => $path.'/css/conditional/ui-card.min.css',
            ],
            'ui-card.ratio' => [
                'css' => $path.'/css/conditional/ui-card.ratio.min.css',
            ],
            'ui-card.pattern' => [
                'css' => $path.'/css/conditional/ui-card.pattern.min.css',
            ],
            'blog-items' => [
                'css' => $path.'/css/conditional/blog-items.min.css',
            ],
            'uniform' => [
                'js' => $path.'/js/jquery.uniform.min.js',
            ],
            'validate' => [
                'rel' => [
                    Solution::partnerName.'_validate.script',
                    Solution::partnerName.'_phone_mask',
                ],
            ],
            'validate.script' => [
                'js' => [
                    $path.'/vendor/jquery.validate.min.js',
                    $path.'/js/conditional/validation.min.js',
                ],
            ],
            'video' => [
                'css' => $path.'/css/video-block.min.css',
            ],
            'video_banner' => [
                'js' => $path.'/js/conditional/video_banner.min.js',
            ],
            'viewed' => [
                'js' => $path.'/js/viewed.min.js',
            ],
            'vote' => [
                'js' => $path.'/js/conditional/vote.min.js',
            ],
        ];
    }

    public static function register($templatePath = '')
    {
        $arConfig = static::getList($templatePath);

        foreach ($arConfig as $ext => $arExt) {
            \CJSCore::RegisterExt(static::getRealCode($ext), array_merge($arExt, ['skip_core' => true]));
        }
    }

    /**
     * Initializes one or more module extensions.
     *
     * This method accepts a list of extensions either as an array
     * or as a variable number of string arguments.
     *
     * Example usage:
     *   Extensions::init(['ext1', 'ext2']);
     *   Extensions::init('ext1', 'ext2');
     *   Extensions::init(['ext1', 'ext2'], 'ext3', ['ext4'], 'ext5');
     *
     * @param array|string ...$arExtensions A list of extensions passed either as an array or as multiple string arguments.
     * @return void
     */
    public static function init(...$arExtensions)
    {
        $arExtensions = array_merge(...array_map(
			function($ext) {
				return (array) $ext;
			}, $arExtensions
		));

        if ($arExtensions) {
            $arExtensions = array_map(function ($ext) {
                return static::getRealCode($ext);
            }, $arExtensions);

            \CJSCore::Init($arExtensions);
        }
    }

    public static function getRealCode(string $ext): string {
        return strpos($ext, Solution::partnerName) !== false ? $ext : Solution::partnerName.'_'.$ext;
    }

    public static function isInited(string $ext): bool {
        return \CJSCore::isExtensionLoaded(static::getRealCode($ext));
    }
}
