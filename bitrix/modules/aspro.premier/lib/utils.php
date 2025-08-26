<?php

namespace Aspro\Premier;

use Bitrix\Main\Config\Option;
use Bitrix\Main\IO\File;
use CPremier as Solution;

class Utils
{
    public static function implodeClasses(array $arClasses, string $delimiter = ' '): string
    {
        return implode($delimiter, $arClasses);
    }

    public static function getThemeParams(array &$arParams, array $paramNames = [])
    {
        if (!empty($arParams['THEME']) && is_array($arParams['THEME'])) {
            foreach ($paramNames as $name) {
                if (
                    !empty($arParams[$name])
                    && $arParams[$name] === 'FROM_THEME'
                    && $arParams['THEME'][$name]
                ) {
                    $arParams[$name] = $arParams['THEME'][$name];
                }
            }
        }
    }

    public static function setBottomPagerByLinesCount(array &$arParams)
    {
        if (!empty($arParams['THEME']) && is_array($arParams['THEME'])) {
            $arParams['DISPLAY_BOTTOM_PAGER'] = !empty($arParams['THEME']['SHOW_MORE']) && $arParams['THEME']['SHOW_MORE'];
        }
    }

    public static function getPathWithTimestamp(string $path): string
    {
        $test = [];

        $file = new File($_SERVER['DOCUMENT_ROOT'].$path);
        if (!$file->isExists()) {
            return $path;
        }

        return $path.'?'.$file->getModificationTime();
    }

    public static function getCurPageParamRawUrlEncoded(array|string $addParams = [], array $removeParams = [], ?bool $getIndexPage = null)
    {
        if (is_array($addParams)) {
            $tmp = '';
            foreach ($addParams as $key => $val) {
                $tmp .= (strlen($tmp) ? '&' : '').$key.'='.$val;
            }
            $addParams = $tmp;
        }

        $url = $GLOBALS['APPLICATION']->GetCurPageParam($addParams, $removeParams, $getIndexPage);

        return $url;
    }
}
