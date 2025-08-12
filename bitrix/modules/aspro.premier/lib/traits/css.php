<?php

namespace Aspro\Premier\Traits;

use Bitrix\Main\IO;

trait Css
{
    public static $arCssVariables = [];

    public static function setCssVariables($arTheme)
    {
        // set theme colors vars values
        static::setThemeColorsValues();

        // set theme fonts
        static::setFonts($arTheme);

        // set theme maxwidth
        static::setMaxWidth($arTheme);

        // set css vars from buffer
        static::setCssVarFromBuffer();
    }

    public static function showCssVarFromBuffer()
    {
        $css = '';
        foreach (static::$arCssVariables as $property => $value) {
            $css .= $property.':'.$value.';';
        }
        $cssVars = '<style>html {'.$css.'}</style>';

        return $cssVars;
    }

    public static function setCssVarFromBuffer()
    {
        global $APPLICATION;
        $cssBlock = $APPLICATION->AddBufferContent(['CPremier', 'showCssVarFromBuffer']);
        echo $cssBlock;
    }

    public static function setMaxWidth($arTheme)
    {
        $page_width_padding = '32';
        $page_width = (int) str_replace(' ', '', static::$arParametrsList['MAIN']['OPTIONS']['PAGE_WIDTH']['LIST'][$arTheme['PAGE_WIDTH']]);

        $GLOBALS['APPLICATION']->AddHeadString('<style>html {--theme-page-width: '.$page_width.'px;--theme-page-width-padding: '.$page_width_padding.'px}</style>');
    }

    public static function getThemeColorsValues($siteId = '', $customColors = [])
    {
        $siteId = strlen($siteId) ? $siteId : (defined('SITE_ID') ? SITE_ID : '');
        $arThemeValues = static::GetFrontParametrsValues($siteId);

        if (
            $customColors
            && is_array($customColors)
            && array_key_exists('baseColor', $customColors)
        ) {
            $isBaseCustom = $isMoreCustom = true;

            $baseColor = trim($customColors['baseColor']);
            $moreColor = array_key_exists('moreColor', $customColors) ? trim($customColors['moreColor']) : $baseColor;

            $isMoreEnabled = $moreColor != $baseColor;
        } else {
            $isBaseCustom = $arThemeValues['BASE_COLOR'] == 'CUSTOM';
            $isMoreCustom = $arThemeValues['MORE_COLOR'] == 'CUSTOM';

            if ($isBaseCustom) {
                $baseColor = (strpos($arThemeValues['BASE_COLOR_CUSTOM'], '#') === false ? '#' : '').$arThemeValues['BASE_COLOR_CUSTOM'];
            } else {
                $arBaseColors = static::$arParametrsList['MAIN']['OPTIONS']['BASE_COLOR']['LIST'];
                $baseColor = $arBaseColors[$arThemeValues['BASE_COLOR']]['COLOR'];
            }

            $isMoreEnabled = $arThemeValues['USE_MORE_COLOR'] == 'Y';
            if ($isMoreEnabled) {
                if ($isMoreCustom) {
                    $moreColor = (strpos($arThemeValues['MORE_COLOR_CUSTOM'], '#') === false ? '#' : '').$arThemeValues['MORE_COLOR_CUSTOM'];
                } else {
                    $arMoreColors = static::$arParametrsList['MAIN']['OPTIONS']['MORE_COLOR']['LIST'];
                    $moreColor = $arMoreColors[$arThemeValues['MORE_COLOR']]['COLOR'];
                }
            } else {
                $moreColor = $baseColor;
            }
        }

        $itemsGap = $arThemeValues['ITEMS_GAP'] ?? '12px';
        $buttonBorderRadius = $arThemeValues['BUTTON_BORDER_RADIUS'] ?? '6px';
        $stickerBorderRadius = $arThemeValues['STICKER_BORDER_RADIUS'] ?? '4px';
        $outerBorderRadius = $arThemeValues['OUTER_BORDER_RADIUS'] ?? '12px';
        $imageBorderRadius = $arThemeValues['IMAGE_BORDER_RADIUS'] ?? '8px';
        $textTransform = 'none';
        $letterSpacing = 'normal';
        $buttonFontSize = '0%';
        $buttonPadding1px = '0%';
        $buttonPadding2px = '0%';

        // hsl color
        $colorHsl = static::hexToHSL($baseColor);
        $hueColor = $colorHsl[0];
        $saturationColor = $colorHsl[1];
        $lightnessColor = $colorHsl[2];

        // hsl more color
        $moreColorHsl = static::hexToHSL($moreColor);
        $hueMoreColor = $moreColorHsl[0];
        $saturationMoreColor = $moreColorHsl[1];
        $lightnessMoreColor = $moreColorHsl[2];

        $lightnessHoverDiff = -6;

        return [
            '--theme-base-color' => $baseColor,
            '--theme-base-opacity-color' => $baseColor.'1a',
            '--theme-more-color' => $moreColor,
            '--theme-text-transform' => $textTransform,
            '--theme-letter-spacing' => $letterSpacing,
            '--theme-button-font-size' => $buttonFontSize,
            '--theme-button-color-light' => $arThemeValues['BTN_COLOR'] === 'DARK' ? 'var(--OFF_toggle)' : 'var(--ON_toggle)',
            '--theme-button-color-dark' => $arThemeValues['BTN_COLOR'] === 'DARK' ? 'var(--ON_toggle)' : 'var(--OFF_toggle)',
            '--theme-button-padding-2px' => $buttonPadding2px,
            '--theme-button-padding-1px' => $buttonPadding1px,
            '--theme-button-border-radius' => $buttonBorderRadius,
            '--theme-sticker-border-radius' => $stickerBorderRadius,
            '--theme-outer-border-radius' => $outerBorderRadius,
            '--theme-image-border-radius' => $imageBorderRadius,
            '--theme-more-color-hue' => $hueMoreColor,
            '--theme-more-color-saturation' => $saturationMoreColor.'%',
            '--theme-more-color-lightness' => $lightnessMoreColor.'%',
            '--theme-base-color-hue' => $hueColor,
            '--theme-base-color-saturation' => $saturationColor.'%',
            '--theme-base-color-lightness' => $lightnessColor.'%',
            '--theme-lightness-hover-diff' => $lightnessHoverDiff.'%',
            '--theme-items-gap' => $itemsGap,
        ];
    }

    public static function setThemeColorsValues($siteId = '', $customColors = [])
    {
        $siteId = strlen($siteId) ? $siteId : (defined('SITE_ID') ? SITE_ID : '');

        $css = '';
        foreach (static::getThemeColorsValues($siteId, $customColors) as $property => $value) {
            $css .= $property.':'.$value.';';
        }

        $GLOBALS['APPLICATION']->AddHeadString('<style>html {'.$css.'}</style>');
    }

    public static function hexToRgb($hex, $alpha = false)
    {
        $hex = str_replace('#', '', $hex);
        $length = strlen($hex);
        $rgb[] = hexdec($length == 6 ? substr($hex, 0, 2) : ($length == 3 ? str_repeat(substr($hex, 0, 1), 2) : 0));
        $rgb[] = hexdec($length == 6 ? substr($hex, 2, 2) : ($length == 3 ? str_repeat(substr($hex, 1, 1), 2) : 0));
        $rgb[] = hexdec($length == 6 ? substr($hex, 4, 2) : ($length == 3 ? str_repeat(substr($hex, 2, 1), 2) : 0));
        if ($alpha) {
            $rgb[] = $alpha;
        }

        return $rgb;
    }

    public static function hexToHSL($color)
    {
        $rgbColor = static::hexToRgb($color);

        $r = $rgbColor[0] / 255;
        $g = $rgbColor[1] / 255;
        $b = $rgbColor[2] / 255;

        $min = min($r, $g, $b);
        $max = max($r, $g, $b);

        $L = ($min + $max) / 2;
        if ($min == $max) {
            $S = $H = 0;
        } else {
            if ($L < 0.5) {
                $S = ($max - $min) / ($max + $min);
            } else {
                $S = ($max - $min) / (2.0 - $max - $min);
            }

            if ($r == $max) {
                $H = ($g - $b) / ($max - $min);
            } elseif ($g == $max) {
                $H = 2.0 + ($b - $r) / ($max - $min);
            } elseif ($b == $max) {
                $H = 4.0 + ($r - $g) / ($max - $min);
            }
        }

        $out = [round(($H < 0 ? $H + 6 : $H) * 60),
            round($S * 100),
            round($L * 100),
        ];

        if (count($rgbColor) > 3) {
            $out[] = $rgbColor[3];
        } // copy alpha

        return $out;
    }

    public static function setFonts($arTheme)
    {
        global $APPLICATION;

        $bSelfHostedFonts = $arTheme['SELF_HOSTED_FONTS'] !== 'N';

        $fontSize = $fontFamily = $fontTitleFamily = '';

        if (!$arTheme['CUSTOM_FONT']) {
            if (
                !$arTheme['FONT_STYLE']
                || !static::$arParametrsList['MAIN']['OPTIONS']['FONT_STYLE']['LIST'][$arTheme['FONT_STYLE']]
            ) {
                $arTheme['FONT_STYLE'] = 10;
            }

            $font_family = static::$arParametrsList['MAIN']['OPTIONS']['FONT_STYLE']['LIST'][$arTheme['FONT_STYLE']]['LINK'];
            $font_template = static::$arParametrsList['MAIN']['OPTIONS']['FONT_STYLE']['LIST'][$arTheme['FONT_STYLE']]['TEMPLATE_LINK'];

            $fontSize = static::$arParametrsList['MAIN']['OPTIONS']['FONT_STYLE']['LIST'][$arTheme['FONT_STYLE']]['VALUE'];
            $fontFamily = static::$arParametrsList['MAIN']['OPTIONS']['FONT_STYLE']['LIST'][$arTheme['FONT_STYLE']]['GROUP'];

            if (
                $bSelfHostedFonts
                && $font_template
                && ($fontPath = static::getFontPath($font_template))
            ) {
                $APPLICATION->SetAdditionalCSS($fontPath);
            } else {
                $APPLICATION->AddHeadString('<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>');
                $APPLICATION->AddHeadString('<link href="'.(\CMain::IsHTTPS() ? 'https' : 'http').'://fonts.googleapis.com/css?family='.$font_family.'" rel="preload" as="style" crossorigin>');
                $APPLICATION->AddHeadString('<link rel="stylesheet" href="'.(\CMain::IsHTTPS() ? 'https' : 'http').'://fonts.googleapis.com/css?family='.$font_family.'" crossorigin>');
            }
        } else {
            $fontSize = floatval($arTheme['CUSTOM_FONT_SIZE']).'px';

            $APPLICATION->AddHeadString('<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>');
            $APPLICATION->AddHeadString('<'.$arTheme['CUSTOM_FONT'].' rel="preload" as="style" crossorigin>');
            $APPLICATION->AddHeadString('<'.$arTheme['CUSTOM_FONT'].' rel="stylesheet" crossorigin>');
        }

        if ($arTheme['TITLE_FONT'] == 'Y') {
            if (
                $arTheme['TITLE_FONT_STYLE']
                && !static::$arParametrsList['MAIN']['OPTIONS']['TITLE_FONT']['DEPENDENT_PARAMS']['TITLE_FONT_STYLE']['LIST'][$arTheme['TITLE_FONT_STYLE']]
            ) {
                $arTheme['TITLE_FONT_STYLE'] = '';
            }

            if ($arTheme['TITLE_FONT_STYLE']) {
                $title_font = static::$arParametrsList['MAIN']['OPTIONS']['TITLE_FONT']['DEPENDENT_PARAMS']['TITLE_FONT_STYLE']['LIST'][$arTheme['TITLE_FONT_STYLE']];
                $title_font_family = $title_font['LINK'];
                $title_font_template = $title_font['TEMPLATE_LINK'];

                $fontTitleFamily = $title_font['TITLE'];

                if (
                    !isset($font_family)
                    || $title_font_family != $font_family
                ) {
                    if (
                        $bSelfHostedFonts
                        && $title_font_template
                        && ($fontPath = static::getFontPath($title_font_template))) {
                        $APPLICATION->SetAdditionalCSS($fontPath);
                    } else {
                        $APPLICATION->AddHeadString('<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>');
                        $APPLICATION->AddHeadString('<link href="'.(\CMain::IsHTTPS() ? 'https' : 'http').'://fonts.googleapis.com/css?family='.$title_font_family.'" rel="preload" as="style" crossorigin>');
                        $APPLICATION->AddHeadString('<link rel="stylesheet" href="'.(\CMain::IsHTTPS() ? 'https' : 'http').'://fonts.googleapis.com/css?family='.$title_font_family.'" crossorigin>');
                    }
                }
            }
        }

        static::setFontsVariables([
            'FONT_SIZE' => $fontSize,
            'FONT_FAMILY' => $fontFamily,
            'FONT_TITLE_FAMILY' => $fontTitleFamily,
            'FONT_TITLE_WEIGHT' => $arTheme['FONT_TITLE_WEIGHT'],
        ]);
    }

    protected static function getFontPath(string $font_template = '')
    {
        $originTemplatePath = '/bitrix/templates/'.static::templateName;

        $fontPath = '';
        if (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.$font_template)) {
            $fontPath = SITE_TEMPLATE_PATH.$font_template;
        } elseif (IO\File::isFileExists($_SERVER['DOCUMENT_ROOT'].$originTemplatePath.$font_template)) {
            $fontPath = $originTemplatePath.$font_template;
        }

        return $fontPath;
    }

    public static function setFontsVariables($arOptions)
    {
        $css = '';
        $arVariables = [
            'font-size' => str_replace(' ', '', $arOptions['FONT_SIZE']),
            '--theme-font-family' => $arOptions['FONT_FAMILY'],
            '--theme-font-title-family' => $arOptions['FONT_TITLE_FAMILY'] ? $arOptions['FONT_TITLE_FAMILY'] : 'var(--theme-font-family)',
            '--theme-font-title-weight' => $arOptions['FONT_TITLE_WEIGHT'],
        ];
        foreach ($arVariables as $property => $value) {
            $css .= $property.':'.$value.';';
        }

        $GLOBALS['APPLICATION']->AddHeadString('<style>html {'.$css.'}</style>');
    }

    public static function setDarkTheme()
    {
        global $APPLICATION;
        $APPLICATION->AddHeadString('<style>:root {--ON_toggle: initial; --OFF_toggle: }</style>');
    }
}
