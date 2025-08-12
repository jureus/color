<?php

namespace Aspro\Premier\Traits\Admin;

use Bitrix\Main\Config\Option;
use CPremier as Solution;

trait Presets
{
    public static function getThemeParametrsValues($bFront = true, $arExcludeBlockCodes = [], $SITE_ID = '', $SITE_DIR = ''): array
    {
        $arThemeParametrsValues = [];

        $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');
        $SITE_DIR = strlen($SITE_DIR) ? $SITE_DIR : (defined('SITE_DIR') ? SITE_DIR : '');

        $arParametrs = $bFront
            ? Solution::GetFrontParametrsValues($SITE_ID, $SITE_DIR, false)
            : Solution::GetBackParametrsValues($SITE_ID, $SITE_DIR, false);

        foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
            if (empty($arBlock['OPTIONS']) || $arBlock['THEME'] !== 'Y' || in_array($blockCode, $arExcludeBlockCodes)) {
                continue;
            }

            foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                if ($arOption['THEME'] !== 'Y') {
                    continue;
                }

                if (isset($arParametrs[$optionCode])) {
                    if (
                        (
                            $optionCode === 'MORE_COLOR'
                            || $optionCode === 'MORE_COLOR_CUSTOM'
                        )
                        && $arParametrs['USE_MORE_COLOR'] === 'N'
                    ) {
                        continue;
                    }

                    if ($arOption['TYPE'] === 'backButton') {
                        continue;
                    }

                    $val = $arParametrs[$optionCode];

                    if (
                        $optionCode === 'BASE_COLOR_CUSTOM'
                        || $optionCode === 'CUSTOM_BGCOLOR_THEME'
                        || $optionCode === 'MORE_COLOR_CUSTOM'
                    ) {
                        $val = str_replace('#', '', $val);
                    }

                    $arThemeParametrsValues[$optionCode] = $val;

                    if (
                        is_array($arOption['LIST'])
                        && $arOption['LIST'][$val]
                        && is_array($arOption['LIST'][$val])
                    ) {
                        if (
                            $arOption['LIST'][$val]['ADDITIONAL_OPTIONS']
                            && is_array($arOption['LIST'][$val]['ADDITIONAL_OPTIONS'])
                        ) {
                            foreach ($arOption['LIST'][$val]['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                if (isset($arParametrs[$subAddOptionCode.'_'.$val])) {
                                    $subAddOptionValue = $arParametrs[$subAddOptionCode.'_'.$val];
                                } else {
                                    if ($arSubAddOption['TYPE'] === 'checkbox') {
                                        $subAddOptionValue = 'N';
                                    } else {
                                        $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                    }
                                }

                                $arThemeParametrsValues[$subAddOptionCode.'_'.$val] = $subAddOptionValue;
                            }
                        }

                        if (
                            $arOption['LIST'][$val]['TOGGLE_OPTIONS']
                            && is_array($arOption['LIST'][$val]['TOGGLE_OPTIONS'])
                            && $arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS']
                            && is_array($arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS'])
                        ) {
                            foreach ($arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS'] as $toggleOptionCode => $arToggleOption) {
                                if ($arToggleOption['TYPE'] !== 'link') {
                                    if (isset($arParametrs[$toggleOptionCode.'_'.$val])) {
                                        $toggleOptionValue = $arParametrs[$toggleOptionCode.'_'.$val];
                                    } else {
                                        if ($arToggleOption['TYPE'] === 'checkbox') {
                                            $toggleOptionValue = 'N';
                                        } else {
                                            $toggleOptionValue = $arToggleOption['DEFAULT'];
                                        }
                                    }

                                    $arThemeParametrsValues[$toggleOptionCode.'_'.$val] = $toggleOptionValue;
                                }

                                if (is_array($arToggleOption['ADDITIONAL_OPTIONS'])) {
                                    foreach ($arToggleOption['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                        if (isset($arParametrs[$subAddOptionCode.'_'.$val])) {
                                            $subAddOptionValue = $arParametrs[$subAddOptionCode.'_'.$val];
                                        } else {
                                            if ($arSubAddOption['TYPE'] === 'checkbox') {
                                                $subAddOptionValue = 'N';
                                            } else {
                                                $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                            }
                                        }

                                        $arThemeParametrsValues[$subAddOptionCode.'_'.$val] = $subAddOptionValue;
                                    }
                                }
                            }
                        }
                    }

                    static::_processThemeSubParams($val, $optionCode, $arOption, $arParametrs, $arThemeParametrsValues);

                    if ($arOption['DEPENDENT_PARAMS']) {
                        foreach ($arOption['DEPENDENT_PARAMS'] as $depOptionCode => $arDepOption) {
                            if ($arDepOption['THEME'] === 'Y') {
                                if (isset($arParametrs[$depOptionCode])) {
                                    $depOptionValue = $arParametrs[$depOptionCode];
                                } else {
                                    if ($arDepOption['TYPE'] === 'checkbox') {
                                        $depOptionValue = 'N';
                                    } else {
                                        $depOptionValue = $arDepOption['DEFAULT'];
                                    }
                                }

                                $arThemeParametrsValues[$depOptionCode] = $depOptionValue;

                                if (
                                    is_array($arDepOption['LIST'])
                                    && $arDepOption['LIST'][$depOptionValue]
                                    && is_array($arDepOption['LIST'][$depOptionValue])
                                ) {
                                    if (
                                        $arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']
                                        && is_array($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS'])
                                        && $arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS']
                                        && is_array($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS'])
                                    ) {
                                        foreach ($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS'] as $toggleOptionCode => $arToggleOption) {
                                            if ($arToggleOption['TYPE'] !== 'link') {
                                                if (isset($arParametrs[$toggleOptionCode.'_'.$depOptionValue])) {
                                                    $toggleOptionValue = $arParametrs[$toggleOptionCode.'_'.$depOptionValue];
                                                } else {
                                                    if ($arToggleOption['TYPE'] === 'checkbox') {
                                                        $toggleOptionValue = 'N';
                                                    } else {
                                                        $toggleOptionValue = $arToggleOption['DEFAULT'];
                                                    }
                                                }

                                                $arThemeParametrsValues[$toggleOptionCode.'_'.$depOptionValue] = $toggleOptionValue;

                                                if (is_array($arToggleOption['ADDITIONAL_OPTIONS'])) {
                                                    foreach ($arToggleOption['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                                        if (isset($arParametrs[$subAddOptionCode.'_'.$depOptionValue])) {
                                                            $subAddOptionValue = $arParametrs[$subAddOptionCode.'_'.$depOptionValue];
                                                        } else {
                                                            if ($arSubAddOption['TYPE'] === 'checkbox') {
                                                                $subAddOptionValue = 'N';
                                                            } else {
                                                                $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                                            }
                                                        }

                                                        $arThemeParametrsValues[$subAddOptionCode.'_'.$depOptionValue] = $subAddOptionValue;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                                static::_processThemeSubParams($arParametrs[$depOptionCode], $depOptionCode, $arDepOption, $arParametrs, $arThemeParametrsValues);
                            }
                        }
                    }
                } else {
                    if ($arOption['TYPE'] === 'checkbox') {
                        if ($arOption['THEME'] !== 'N') {
                            $arThemeParametrsValues[$optionCode] = 'N';
                        }
                    }
                }
            }
        }

        return $arThemeParametrsValues;
    }

    protected static function _processThemeSubParams($indexType, $optionCode, $arOption, $arParametrs, &$arThemeParametrsValues)
    {
        if (empty($arOption['SUB_PARAMS'])) {
            return;
        }

        if ($arOption['SUB_PARAMS'][$indexType]) {
            $arThemeParametrsValues['SORT_ORDER_'.$optionCode.'_'.$indexType] = $arParametrs['SORT_ORDER_'.$optionCode.'_'.$indexType];

            if (!$arThemeParametrsValues['SORT_ORDER_'.$optionCode.'_'.$indexType]) {
                $arThemeParametrsValues['SORT_ORDER_'.$optionCode.'_'.$indexType] = implode(',', array_keys($arOption['SUB_PARAMS'][$indexType]));
            }

            foreach ($arOption['SUB_PARAMS'][$indexType] as $blockCode => $arSubOption) {
                if ($arSubOption['THEME'] !== 'Y') {
                    continue;
                }

                if (is_array($arSubOption['INDEX_BLOCK_OPTIONS'])) {
                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'] as $topCode => $topValue) {
                            if (isset($arParametrs[$topCode.'_'.$blockCode.'_'.$indexType])) {
                                $arThemeParametrsValues[$topCode.'_'.$blockCode.'_'.$indexType] = $arParametrs[$topCode.'_'.$blockCode.'_'.$indexType];
                            } else {
                                $arThemeParametrsValues[$topCode.'_'.$blockCode.'_'.$indexType] = 'N';
                            }
                        }
                    }

                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomCode => $arBottomValue) {
                            if (isset($arParametrs[$bottomCode.'_'.$blockCode.'_'.$indexType])) {
                                $arThemeParametrsValues[$bottomCode.'_'.$blockCode.'_'.$indexType] = $arParametrs[$bottomCode.'_'.$blockCode.'_'.$indexType];
                            } else {
                                if ($arBottomValue['TYPE'] === 'checkbox') {
                                    $arThemeParametrsValues[$bottomCode.'_'.$blockCode.'_'.$indexType] = 'N';
                                }
                            }
                        }
                    }
                }

                if ($arSubOption['TEMPLATE']) {
                    if (isset($arParametrs[$indexType.'_'.$blockCode])) {
                        $arThemeParametrsValues[$indexType.'_'.$blockCode] = $arParametrs[$indexType.'_'.$blockCode];
                    } else {
                        $arThemeParametrsValues[$indexType.'_'.$blockCode] = 'N';
                    }

                    if (isset($arParametrs[$indexType.'_'.$blockCode.'_TEMPLATE'])) {
                        $arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE'] = $arParametrs[$indexType.'_'.$blockCode.'_TEMPLATE'];

                        if ($arSubOption['TEMPLATE']['TYPE'] === 'selectbox' && $arSubOption['TEMPLATE']['LIST']) {
                            $arSubOptionTemplateValue = $arSubOption['TEMPLATE']['LIST'][$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']];
                            if ($arSubOptionTemplateValue && is_array($arSubOptionTemplateValue) && $arSubOptionTemplateValue['ADDITIONAL_OPTIONS'] && is_array($arSubOptionTemplateValue['ADDITIONAL_OPTIONS'])) {
                                foreach ($arSubOptionTemplateValue['ADDITIONAL_OPTIONS'] as $addSubOptionTemplateCode => $arAddSubOptionTemplate) {
                                    if (isset($arParametrs[$indexType.'_'.$blockCode.'_'.$addSubOptionTemplateCode.'_'.$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']])) {
                                        $arThemeParametrsValues[$indexType.'_'.$blockCode.'_'.$addSubOptionTemplateCode.'_'.$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']] = $arParametrs[$indexType.'_'.$blockCode.'_'.$addSubOptionTemplateCode.'_'.$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']];
                                    } else {
                                        if ($arAddSubOptionTemplate['TYPE'] === 'checkbox') {
                                            $arThemeParametrsValues[$indexType.'_'.$blockCode.'_'.$addSubOptionTemplateCode.'_'.$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']] = 'N';
                                        } else {
                                            $arThemeParametrsValues[$indexType.'_'.$blockCode.'_'.$addSubOptionTemplateCode.'_'.$arThemeParametrsValues[$indexType.'_'.$blockCode.'_TEMPLATE']] = $arAddSubOptionTemplate['DEFAULT'];
                                        }
                                    }
                                }
                            }
                        }
                    }
                } else {
                    if (isset($arParametrs[$indexType.'_'.$blockCode])) {
                        $arThemeParametrsValues[$indexType.'_'.$blockCode] = $arParametrs[$indexType.'_'.$blockCode];
                    } else {
                        if ($arSubOption['TYPE'] === 'checkbox') {
                            if ($arSubOption['THEME'] !== 'N') {
                                $arThemeParametrsValues[$indexType.'_'.$blockCode] = 'N';
                            }
                        }
                    }
                }
            }
        }
    }

    public static function getPresetOptions($arThemeParametrsValues, $arExcludeBlockCodes = [])
    {
        $arPresetOptions = [];

        foreach (Solution::$arParametrsList as $blockCode => $arBlock) {
            if (empty($arBlock['OPTIONS']) || $arBlock['THEME'] !== 'Y' || in_array($blockCode, $arExcludeBlockCodes)) {
                continue;
            }

            foreach ($arBlock['OPTIONS'] as $optionCode => $arOption) {
                if ($arOption['THEME'] !== 'Y') {
                    continue;
                }

                if (isset($arThemeParametrsValues[$optionCode])) {
                    if (
                        (
                            $optionCode === 'MORE_COLOR'
                            || $optionCode === 'MORE_COLOR_CUSTOM'
                        )
                        && $arThemeParametrsValues['USE_MORE_COLOR'] === 'N'
                    ) {
                        continue;
                    }

                    if ($arOption['TYPE'] === 'backButton') {
                        continue;
                    }

                    $val = $arThemeParametrsValues[$optionCode];

                    if (
                        $optionCode === 'BASE_COLOR_CUSTOM'
                        || $optionCode === 'CUSTOM_BGCOLOR_THEME'
                        || $optionCode === 'MORE_COLOR_CUSTOM'
                    ) {
                        $val = str_replace('#', '', $val);
                    }

                    $arPresetOptions[$optionCode] = [
                        'VALUE' => $val,
                    ];

                    if (
                        is_array($arOption['LIST'])
                        && $arOption['LIST'][$val]
                        && is_array($arOption['LIST'][$val])
                    ) {
                        if (
                            $arOption['LIST'][$val]['ADDITIONAL_OPTIONS']
                            && is_array($arOption['LIST'][$val]['ADDITIONAL_OPTIONS'])
                        ) {
                            $arPresetOptions[$optionCode]['ADDITIONAL_OPTIONS'] = [];

                            foreach ($arOption['LIST'][$val]['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                if (isset($arThemeParametrsValues[$subAddOptionCode.'_'.$val])) {
                                    $subAddOptionValue = $arThemeParametrsValues[$subAddOptionCode.'_'.$val];
                                } else {
                                    if ($arSubAddOption['TYPE'] === 'checkbox') {
                                        $subAddOptionValue = 'N';
                                    } else {
                                        $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                    }
                                }

                                $arPresetOptions[$optionCode]['ADDITIONAL_OPTIONS'][$subAddOptionCode] = $subAddOptionValue;
                            }
                        }

                        if (
                            $arOption['LIST'][$val]['TOGGLE_OPTIONS']
                            && is_array($arOption['LIST'][$val]['TOGGLE_OPTIONS'])
                            && $arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS']
                            && is_array($arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS'])
                        ) {
                            $arPresetOptions[$optionCode]['TOGGLE_OPTIONS'] = [];

                            foreach ($arOption['LIST'][$val]['TOGGLE_OPTIONS']['OPTIONS'] as $toggleOptionCode => $arToggleOption) {
                                if (isset($arThemeParametrsValues[$toggleOptionCode.'_'.$val])) {
                                    $toggleOptionValue = $arThemeParametrsValues[$toggleOptionCode.'_'.$val];
                                } else {
                                    if ($arToggleOption['TYPE'] === 'checkbox') {
                                        $toggleOptionValue = 'N';
                                    } else {
                                        $toggleOptionValue = $arToggleOption['DEFAULT'];
                                    }
                                }

                                $arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode] = $toggleOptionValue;

                                if (is_array($arToggleOption['ADDITIONAL_OPTIONS'])) {
                                    $arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode] = [
                                        'VALUE' => $toggleOptionValue,
                                        'ADDITIONAL_OPTIONS' => [],
                                    ];

                                    foreach ($arToggleOption['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                        if (isset($arThemeParametrsValues[$subAddOptionCode.'_'.$val])) {
                                            $subAddOptionValue = $arThemeParametrsValues[$subAddOptionCode.'_'.$val];
                                        } else {
                                            if ($arSubAddOption['TYPE'] === 'checkbox') {
                                                $subAddOptionValue = 'N';
                                            } else {
                                                $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                            }
                                        }

                                        $arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]['ADDITIONAL_OPTIONS'][$subAddOptionCode] = $subAddOptionValue;
                                    }
                                }

                                if ($arToggleOption['TYPE'] === 'link') {
                                    if (is_array($arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode])) {
                                        unset($arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]['VALUE']);
                                    } else {
                                        unset($arPresetOptions[$optionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]);
                                    }
                                }
                            }
                        }
                    }

                    static::_processPresetOptionsSubParams($val, $optionCode, $arOption, $arThemeParametrsValues, $arPresetOptions);

                    if ($arOption['DEPENDENT_PARAMS']) {
                        $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'] = [];

                        foreach ($arOption['DEPENDENT_PARAMS'] as $depOptionCode => $arDepOption) {
                            if ($arDepOption['THEME'] === 'Y') {
                                if (isset($arThemeParametrsValues[$depOptionCode])) {
                                    $depOptionValue = $arThemeParametrsValues[$depOptionCode];
                                } else {
                                    if ($arDepOption['TYPE'] === 'checkbox') {
                                        $depOptionValue = 'N';
                                    } else {
                                        $depOptionValue = $arDepOption['DEFAULT'];
                                    }
                                }

                                $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode] = $depOptionValue;

                                if (
                                    is_array($arDepOption['LIST'])
                                    && $arDepOption['LIST'][$depOptionValue]
                                    && is_array($arDepOption['LIST'][$depOptionValue])
                                ) {
                                    if (
                                        $arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']
                                        && is_array($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS'])
                                        && $arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS']
                                        && is_array($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS'])
                                    ) {
                                        $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode] = [
                                            'VALUE' => $depOptionValue,
                                            'TOGGLE_OPTIONS' => [],
                                        ];

                                        foreach ($arDepOption['LIST'][$depOptionValue]['TOGGLE_OPTIONS']['OPTIONS'] as $toggleOptionCode => $arToggleOption) {
                                            if (isset($arThemeParametrsValues[$toggleOptionCode.'_'.$depOptionValue])) {
                                                $toggleOptionValue = $arThemeParametrsValues[$toggleOptionCode.'_'.$depOptionValue];
                                            } else {
                                                if ($arToggleOption['TYPE'] === 'checkbox') {
                                                    $toggleOptionValue = 'N';
                                                } else {
                                                    $toggleOptionValue = $arToggleOption['DEFAULT'];
                                                }
                                            }

                                            $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode] = $toggleOptionValue;

                                            if (is_array($arToggleOption['ADDITIONAL_OPTIONS'])) {
                                                $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode] = [
                                                    'VALUE' => $toggleOptionValue,
                                                    'ADDITIONAL_OPTIONS' => [],
                                                ];

                                                foreach ($arToggleOption['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $arSubAddOption) {
                                                    if (isset($arThemeParametrsValues[$subAddOptionCode.'_'.$depOptionValue])) {
                                                        $subAddOptionValue = $arThemeParametrsValues[$subAddOptionCode.'_'.$depOptionValue];
                                                    } else {
                                                        if ($arSubAddOption['TYPE'] === 'checkbox') {
                                                            $subAddOptionValue = 'N';
                                                        } else {
                                                            $subAddOptionValue = $arSubAddOption['DEFAULT'];
                                                        }
                                                    }

                                                    $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]['ADDITIONAL_OPTIONS'][$subAddOptionCode] = $subAddOptionValue;
                                                }
                                            }

                                            if ($arToggleOption['TYPE'] === 'link') {
                                                if (is_array($arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode])) {
                                                    unset($arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]['VALUE']);
                                                } else {
                                                    unset($arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode]['TOGGLE_OPTIONS'][$toggleOptionCode]);
                                                }
                                            }
                                        }
                                    }
                                }

                                if (array_key_exists('SUB_PARAMS', $arDepOption)) {
                                    $arPresetOptions[$optionCode]['DEPENDENT_PARAMS'][$depOptionCode] = [
                                        'VALUE' => $depOptionValue,
                                    ];

                                    static::_processPresetOptionsSubParams(
                                        $arThemeParametrsValues[$depOptionCode],
                                        $depOptionCode,
                                        $arDepOption,
                                        $arThemeParametrsValues,
                                        $arPresetOptions[$optionCode]['DEPENDENT_PARAMS']
                                    );
                                }
                            }
                        }
                    }

                    if (count(array_keys($arPresetOptions[$optionCode])) == 1) {
                        $arPresetOptions[$optionCode] = $val;
                    }
                } else {
                    if ($arOption['TYPE'] === 'checkbox') {
                        if ($arOption['THEME'] !== 'N') {
                            $arPresetOptions[$optionCode] = 'N';
                        }
                    }
                }
            }
        }

        return $arPresetOptions;
    }

    protected static function _processPresetOptionsSubParams($indexType, $optionCode, $arOption, $arThemeParametrsValues, &$arPresetOptions)
    {
        if (empty($arOption['SUB_PARAMS'])) {
            return;
        }
        $arPresetOptions[$optionCode]['SUB_PARAMS'] = [];
        $arPresetOptions[$optionCode]['ORDER'] = $arThemeParametrsValues['SORT_ORDER_'.$optionCode.'_'.$indexType];

        if (empty($arOption['SUB_PARAMS'][$indexType])) {
            return;
        }

        if (!$arPresetOptions[$optionCode]['ORDER']) {
            $arPresetOptions[$optionCode]['ORDER'] = implode(',', array_keys($arOption['SUB_PARAMS'][$indexType]));
        }

        foreach ($arOption['SUB_PARAMS'][$indexType] as $subOptionCode => $arSubOption) {
            if ($arSubOption['THEME'] === 'Y') {
                if (
                    $arSubOption['TEMPLATE']
                    || is_array($arSubOption['INDEX_BLOCK_OPTIONS'])
                ) {
                    $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode] = [];
                }

                if (is_array($arSubOption['INDEX_BLOCK_OPTIONS'])) {
                    $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS'] = [];

                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'])) {
                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['TOP'] = [];

                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'] as $topCode => $topValue) {
                            if (isset($arThemeParametrsValues[$topCode.'_'.$subOptionCode.'_'.$indexType])) {
                                $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['TOP'][$topCode] = $arThemeParametrsValues[$topCode.'_'.$subOptionCode.'_'.$indexType];
                            } else {
                                $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['TOP'][$topCode] = 'N';
                            }
                        }
                    }

                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['BOTTOM'] = [];

                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomCode => $arBottomValue) {
                            if (isset($arThemeParametrsValues[$bottomCode.'_'.$subOptionCode.'_'.$indexType])) {
                                $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['BOTTOM'][$bottomCode] = $arThemeParametrsValues[$bottomCode.'_'.$subOptionCode.'_'.$indexType];
                            } else {
                                if ($arBottomValue['TYPE'] === 'checkbox') {
                                    $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['INDEX_BLOCK_OPTIONS']['BOTTOM'][$bottomCode] = 'N';
                                }
                            }
                        }
                    }
                }

                if ($arSubOption['TEMPLATE']) {
                    if (isset($arThemeParametrsValues[$indexType.'_'.$subOptionCode])) {
                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['VALUE'] = $arThemeParametrsValues[$indexType.'_'.$subOptionCode];
                    } else {
                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['VALUE'] = 'N';
                    }

                    if (isset($arThemeParametrsValues[$indexType.'_'.$subOptionCode.'_TEMPLATE'])) {
                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['TEMPLATE'] = $arThemeParametrsValues[$indexType.'_'.$subOptionCode.'_TEMPLATE'];

                        if ($arSubOption['TEMPLATE']['TYPE'] === 'selectbox' && $arSubOption['TEMPLATE']['LIST']) {
                            $arSubOptionTemplateValue = $arSubOption['TEMPLATE']['LIST'][$arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['TEMPLATE']];
                            if ($arSubOptionTemplateValue && is_array($arSubOptionTemplateValue) && $arSubOptionTemplateValue['ADDITIONAL_OPTIONS'] && is_array($arSubOptionTemplateValue['ADDITIONAL_OPTIONS'])) {
                                $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['ADDITIONAL_OPTIONS'] = [];
                                foreach ($arSubOptionTemplateValue['ADDITIONAL_OPTIONS'] as $addSubOptionTemplateCode => $arAddSubOptionTemplate) {
                                    if (isset($arThemeParametrsValues[$indexType.'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['TEMPLATE']])) {
                                        $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['ADDITIONAL_OPTIONS'][$addSubOptionTemplateCode] = $arThemeParametrsValues[$indexType.'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['TEMPLATE']];
                                    } else {
                                        if ($arAddSubOptionTemplate['TYPE'] === 'checkbox') {
                                            $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['ADDITIONAL_OPTIONS'][$addSubOptionTemplateCode] = 'N';
                                        } else {
                                            $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['ADDITIONAL_OPTIONS'][$addSubOptionTemplateCode] = $arAddSubOptionTemplate['DEFAULT'];
                                        }
                                    }
                                }
                            }
                        }
                    }
                } else {
                    if (isset($arThemeParametrsValues[$indexType.'_'.$subOptionCode])) {
                        if (is_array($arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode])) {
                            $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['VALUE'] = $arThemeParametrsValues[$indexType.'_'.$subOptionCode];
                        } else {
                            $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode] = $arThemeParametrsValues[$indexType.'_'.$subOptionCode];
                        }
                    } else {
                        if ($arSubOption['TYPE'] === 'checkbox') {
                            if ($arSubOption['THEME'] !== 'N') {
                                if (is_array($arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode])) {
                                    $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode]['VALUE'] = 'N';
                                } else {
                                    $arPresetOptions[$optionCode]['SUB_PARAMS'][$subOptionCode] = 'N';
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public static function setFrontPresetOptions($arPresetOptions, $SITE_ID = ''): bool
    {
        if ($arPresetOptions && is_array($arPresetOptions)) {
            $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');

            if (strlen($curThematic = Solution::getCurrentThematic($SITE_ID))) {
                if (Solution::$arThematicsList && Solution::$arThematicsList[$curThematic]) {
                    $arPresetOptions = Solution::options_replace($arPresetOptions, Solution::$arThematicsList[$curThematic]['OPTIONS']);

                    if ($arPresetOptions) {
                        foreach ($arPresetOptions as $optionCode => $optionVal) {
                            if (!is_array($optionVal)) {
                                $_SESSION['THEME'][$SITE_ID][$optionCode] = $optionVal;
                            } else {
                                if (array_key_exists('VALUE', $optionVal)) {
                                    $propValue = $optionVal['VALUE'];
                                    $_SESSION['THEME'][$SITE_ID][$optionCode] = $propValue;

                                    if (array_key_exists('ADDITIONAL_OPTIONS', $optionVal)) {
                                        foreach ($optionVal['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                            $_SESSION['THEME'][$SITE_ID][$subAddOptionCode.'_'.$propValue] = $subAddOptionValue;
                                        }
                                    }

                                    if (array_key_exists('TOGGLE_OPTIONS', $optionVal)) {
                                        foreach ($optionVal['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                            if (is_array($toggleOptionValue)) {
                                                if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                    $_SESSION['THEME'][$SITE_ID][$toggleOptionCode.'_'.$propValue] = $toggleOptionValue['VALUE'];
                                                }

                                                if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                    foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                        $_SESSION['THEME'][$SITE_ID][$subAddOptionCode.'_'.$propValue] = $subAddOptionValue;
                                                    }
                                                }
                                            } else {
                                                $_SESSION['THEME'][$SITE_ID][$toggleOptionCode.'_'.$propValue] = $toggleOptionValue;
                                            }
                                        }
                                    }

                                    static::_setFrontPresetSubParams($optionCode, $optionVal, $SITE_ID);

                                    if (array_key_exists('DEPENDENT_PARAMS', $optionVal)) {
                                        foreach ($optionVal['DEPENDENT_PARAMS'] as $depOptionCode => $depOptionVal) {
                                            if (is_array($depOptionVal)) {
                                                if (array_key_exists('VALUE', $depOptionVal)) {
                                                    $_SESSION['THEME'][$SITE_ID][$depOptionCode] = $depOptionVal['VALUE'];

                                                    if (array_key_exists('TOGGLE_OPTIONS', $depOptionVal)) {
                                                        foreach ($depOptionVal['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                                            if (is_array($toggleOptionValue)) {
                                                                if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                                    $_SESSION['THEME'][$SITE_ID][$toggleOptionCode.'_'.$depOptionVal['VALUE']] = $toggleOptionValue['VALUE'];
                                                                }

                                                                if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                                    foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                                        $_SESSION['THEME'][$SITE_ID][$subAddOptionCode.'_'.$depOptionVal['VALUE']] = $subAddOptionValue;
                                                                    }
                                                                }
                                                            } else {
                                                                $_SESSION['THEME'][$SITE_ID][$toggleOptionCode.'_'.$depOptionVal['VALUE']] = $toggleOptionValue;
                                                            }
                                                        }
                                                    }
                                                }

                                                static::_setFrontPresetSubParams($depOptionCode, $depOptionVal, $SITE_ID);
                                            } else {
                                                $_SESSION['THEME'][$SITE_ID][$depOptionCode] = $depOptionVal;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    return true;
                }
            }
        }

        return false;
    }

    protected static function _setFrontPresetSubParams($optionCode, $arOption, $SITE_ID)
    {
        if (!array_key_exists('SUB_PARAMS', $arOption)) {
            return;
        }

        $optionValue = $arOption['VALUE'];
        foreach ($arOption['SUB_PARAMS'] as $subOptionCode => $arSubOption) {
            if (is_array($arSubOption)) {
                if (array_key_exists('VALUE', $arSubOption)) {
                    $_SESSION['THEME'][$SITE_ID][$optionValue.'_'.$subOptionCode] = $arSubOption['VALUE'];
                }

                if (array_key_exists('TEMPLATE', $arSubOption)) {
                    $_SESSION['THEME'][$SITE_ID][$optionValue.'_'.$subOptionCode.'_TEMPLATE'] = $arSubOption['TEMPLATE'];

                    if (is_array($arSubOption['ADDITIONAL_OPTIONS'])) {
                        foreach ($arSubOption['ADDITIONAL_OPTIONS'] as $addSubOptionTemplateCode => $addSubOptionTemplateValue) {
                            $_SESSION['THEME'][$SITE_ID][$optionValue.'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$arSubOption['TEMPLATE']] = $addSubOptionTemplateValue;
                        }
                    }
                }

                if (is_array($arSubOption['INDEX_BLOCK_OPTIONS'])) {
                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'] as $topCode => $topValue) {
                            $_SESSION['THEME'][$SITE_ID][$topCode.'_'.$subOptionCode.'_'.$optionValue] = $topValue;
                        }
                    }

                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomCode => $bottomValue) {
                            $_SESSION['THEME'][$SITE_ID][$bottomCode.'_'.$subOptionCode.'_'.$optionValue] = $bottomValue;
                        }
                    }
                }
            } else {
                $_SESSION['THEME'][$SITE_ID][$optionValue.'_'.$subOptionCode] = $arSubOption;
            }
        }

        if (array_key_exists('ORDER', $arOption)) {
            $_SESSION['THEME'][$SITE_ID]['SORT_ORDER_'.$optionCode.'_'.$optionValue] = $arOption['ORDER'];
        }
    }

    public static function setFrontParametrsOfPreset($presetId, $SITE_ID = ''): bool
    {
        return static::setFrontPresetOptions(static::getOptionsOfPreset($presetId), $SITE_ID);
    }

    public static function getOptionsOfPreset($presetId): array
    {
        $presetId = intval($presetId) > 0 ? intval($presetId) : 0;

        if ($presetId > 0) {
            if (
                Solution::$arPresetsList
                && isset(Solution::$arPresetsList[$presetId])
                && is_array(Solution::$arPresetsList[$presetId])
            ) {
                return Solution::$arPresetsList[$presetId]['OPTIONS'];
            }
        }

        return [];
    }

    public static function setBackPresetOptions($arPresetOptions, $SITE_ID = '')
    {
        if (
            $arPresetOptions
            && is_array($arPresetOptions)
        ) {
            $SITE_ID = strlen($SITE_ID) ? $SITE_ID : (defined('SITE_ID') ? SITE_ID : '');

            $_SESSION['THEME'][$SITE_ID] = [];

            if (strlen($curThematic = Solution::getCurrentThematic($SITE_ID))) {
                if (Solution::$arThematicsList && Solution::$arThematicsList[$curThematic]) {
                    $arPresetOptions = Solution::options_replace($arPresetOptions, Solution::$arThematicsList[$curThematic]['OPTIONS']);

                    if ($arPresetOptions) {
                        foreach ($arPresetOptions as $optionCode => $optionVal) {
                            if (!is_array($optionVal)) {
                                Option::set(Solution::moduleID, $optionCode, $optionVal, $SITE_ID);
                            } else {
                                if (array_key_exists('VALUE', $optionVal)) {
                                    $propValue = $optionVal['VALUE'];
                                    Option::set(Solution::moduleID, $optionCode, $propValue, $SITE_ID);

                                    if (array_key_exists('ADDITIONAL_OPTIONS', $optionVal)) {
                                        foreach ($optionVal['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                            Option::set(Solution::moduleID, $subAddOptionCode.'_'.$propValue, $subAddOptionValue, $SITE_ID);
                                        }
                                    }

                                    if (array_key_exists('TOGGLE_OPTIONS', $optionVal)) {
                                        foreach ($optionVal['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                            if (is_array($toggleOptionValue)) {
                                                if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                    Option::set(Solution::moduleID, $toggleOptionCode.'_'.$propValue, $toggleOptionValue['VALUE'], $SITE_ID);
                                                }

                                                if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                    foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                        Option::set(Solution::moduleID, $subAddOptionCode.'_'.$propValue, $subAddOptionValue, $SITE_ID);
                                                    }
                                                }
                                            } else {
                                                Option::set(Solution::moduleID, $toggleOptionCode.'_'.$propValue, $toggleOptionValue, $SITE_ID);
                                            }
                                        }
                                    }

                                    static::_setBackPresetSubParams($optionCode, $optionVal, $SITE_ID);

                                    if (array_key_exists('DEPENDENT_PARAMS', $optionVal)) {
                                        foreach ($optionVal['DEPENDENT_PARAMS'] as $depOptionCode => $depOptionVal) {
                                            if (is_array($depOptionVal)) {
                                                if (array_key_exists('VALUE', $depOptionVal)) {
                                                    Option::set(Solution::moduleID, $depOptionCode, $depOptionVal['VALUE'], $SITE_ID);
                                                }

                                                if (array_key_exists('TOGGLE_OPTIONS', $depOptionVal)) {
                                                    foreach ($depOptionVal['TOGGLE_OPTIONS'] as $toggleOptionCode => $toggleOptionValue) {
                                                        if (is_array($toggleOptionValue)) {
                                                            if (array_key_exists('VALUE', $toggleOptionValue)) {
                                                                Option::set(Solution::moduleID, $toggleOptionCode.'_'.$depOptionVal['VALUE'], $toggleOptionValue['VALUE'], $SITE_ID);
                                                            }

                                                            if (array_key_exists('ADDITIONAL_OPTIONS', $toggleOptionValue)) {
                                                                foreach ($toggleOptionValue['ADDITIONAL_OPTIONS'] as $subAddOptionCode => $subAddOptionValue) {
                                                                    Option::set(Solution::moduleID, $subAddOptionCode.'_'.$depOptionVal['VALUE'], $subAddOptionValue, $SITE_ID);
                                                                }
                                                            }
                                                        } else {
                                                            Option::set(Solution::moduleID, $toggleOptionCode.'_'.$depOptionVal['VALUE'], $toggleOptionValue, $SITE_ID);
                                                        }
                                                    }
                                                }

                                                static::_setBackPresetSubParams($depOptionCode, $depOptionVal, $SITE_ID);
                                            } else {
                                                Option::set(Solution::moduleID, $depOptionCode, $depOptionVal, $SITE_ID);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    return true;
                }
            }
        }

        return false;
    }

    protected static function _setBackPresetSubParams(string $optionCode, array $arOption, string $SITE_ID)
    {
        if (!array_key_exists('SUB_PARAMS', $arOption)) {
            return;
        }

        $arSubValues = [];

        $optionValue = $arOption['VALUE'];
        foreach ($arOption['SUB_PARAMS'] as $subOptionCode => $arSubOption) {
            if (is_array($arSubOption)) {
                if (array_key_exists('VALUE', $arSubOption)) {
                    $arSubValues[$subOptionCode] = $arSubOption['VALUE'];
                }

                if (array_key_exists('TEMPLATE', $arSubOption)) {
                    Option::set(Solution::moduleID, $optionValue.'_'.$subOptionCode.'_TEMPLATE', $arSubOption['TEMPLATE'], $SITE_ID);

                    if (array_key_exists('ADDITIONAL_OPTIONS', $arSubOption)) {
                        foreach ($arSubOption['ADDITIONAL_OPTIONS'] as $addSubOptionTemplateCode => $addSubOptionTemplateValue) {
                            Option::set(Solution::moduleID, $optionValue.'_'.$subOptionCode.'_'.$addSubOptionTemplateCode.'_'.$arSubOption['TEMPLATE'], $addSubOptionTemplateValue, $SITE_ID);
                        }
                    }
                }

                if (is_array($arSubOption['INDEX_BLOCK_OPTIONS'])) {
                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['TOP'] as $topCode => $topValue) {
                            Option::set(Solution::moduleID, $topCode.'_'.$subOptionCode.'_'.$optionValue, $topValue, $SITE_ID);
                        }
                    }

                    if (is_array($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'])) {
                        foreach ($arSubOption['INDEX_BLOCK_OPTIONS']['BOTTOM'] as $bottomCode => $bottomValue) {
                            Option::set(Solution::moduleID, $bottomCode.'_'.$subOptionCode.'_'.$optionValue, $bottomValue, $SITE_ID);
                        }
                    }
                }
            } else {
                $arSubValues[$subOptionCode] = $arSubOption;
            }
        }

        if ($arSubValues) {
            Option::set(Solution::moduleID, 'NESTED_OPTIONS_'.$optionCode.'_'.$optionValue, serialize($arSubValues), $SITE_ID);
        }

        if (array_key_exists('ORDER', $arOption)) {
            Option::set(Solution::moduleID, 'SORT_ORDER_'.$optionCode.'_'.$optionValue, $arOption['ORDER'], $SITE_ID);
        }
    }

    public static function setBackParametrsOfPreset($presetId, $SITE_ID = '')
    {
        return static::setBackPresetOptions(static::getOptionsOfPreset($presetId), $SITE_ID);
    }
}
