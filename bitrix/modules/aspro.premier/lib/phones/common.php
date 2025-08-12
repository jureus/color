<?php

namespace Aspro\Premier\Phones;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Aspro\Premier\Functions\Extensions;
use Bitrix\Main\Localization\Loc;
use CPremier as Solution;

class Common extends Base
{
    protected $arViewOptions = [
        'PHONES' => [],
        'TOTAL_COUNT' => '',
        'ADDITIONAL_BLOCKS' => [],
        'ADDITIONAL_DROPDOWNS' => [],
        'DROPDOWN_TOP' => false,
        'WRAPPER_CLASS_LIST' => '',
        'MORE_ARROW' => '',
    ];

    public function __construct(array $arOptions = [])
    {
        parent::__construct($arOptions);

        if ($this->arConfig['IS_MOBILE']) {
            $this->viewName .= '_mobile';
        }
    }

    protected function prepareViewOptions(): void
    {
        $this->setViewOptions();
        $this->setPhones();
    }

    private function setViewOptions(): void
    {
        $this->arViewOptions['DROPDOWN_TOP'] = $this->arConfig['DROPDOWN_TOP'];
        $this->arViewOptions['MORE_ARROW'] = Solution::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/arrows.svg#down', '', ['WIDTH' => 5, 'HEIGHT' => 3]);

        $this->setWrapperClass();
        $this->setAdditionalBlocks();
    }

    private function setWrapperClass(): void
    {
        if ($this->arViewOptions['TOTAL_COUNT'] > 1) {
            $this->arViewOptions['WRAPPER_CLASS_LIST'] .= ' phones__inner--with_dropdown';
        }
    }

    protected function setPhones(): void
    {
        $arItem = $this->getPhoneProps(0);
        $arItem['WRAPPER_CLASS_LIST'] = '';

        if (!$arItem['DESCRIPTION']) {
            $arItem['LINK_CLASS_LIST'] = ' phones__phone-link--no_descript';
        }

        $this->arViewOptions['PHONES'][] = $arItem;

        // array phones
        if ($this->arViewOptions['TOTAL_COUNT'] >= 1) {
            for ($i = 1; $i < $this->arViewOptions['TOTAL_COUNT']; ++$i) {
                $arItem = $this->getPhoneProps($i);
                $arItem['WRAPPER_CLASS_LIST'] = $arItem['LINK_CLASS_LIST'] = '';

                if (!$arItem['DESCRIPTION']) {
                    $arItem['LINK_CLASS_LIST'] = ' phones__phone-link--no_descript';
                }

                $this->arViewOptions['PHONES'][] = $arItem;
            }
        }
    }

    private function setAdditionalBlocks(): void
    {
        global $APPLICATION;

        if ($this->arConfig['IS_DROPDOWN_CALLBACK']) {
            ob_start();
            SolutionFunctions::showBlockHtml([
                'FILE' => 'phones/button_view.php',
                'PARAMS' => [
                    'DATASET' => [
                        'NAME' => 'callback',
                        'PARAM_ID' => Solution::getFormID('callback'),
                    ],
                    'TEXT' => Loc::getMessage('CALLBACK'),
                    'WRAPPER_CLASS' => 'phones__dropdown-item phones__dropdown-item--callback',
                    'ADDITIONAL_CLASS' => 'btn-sm btn-wide',
                ],
            ]);
            $this->arViewOptions['ADDITIONAL_BLOCKS']['CALLBACK'] = trim(ob_get_clean());
        }

        $arAdditioonalDropdown = [];
        $this->arViewOptions['ADDITIONAL_DROPDOWNS'][] = &$arAdditioonalDropdown;

        if ($this->arConfig['IS_DROPDOWN_EMAIL']) {
            ob_start();
            Solution::showEmail([
                'CLASS' => 'phones__dropdown-value color_dark',
                'SHOW_SVG' => false,
                'TITLE' => Loc::getMessage('EMAIL'),
                'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
                'LINK_CLASS' => 'dark_link',
                'WRAPPER' => 'phones__dropdown-item phones__dropdown-item--email',
                'FONT_SIZE' => '14',
            ]);
            $arAdditioonalDropdown['EMAIL'] = trim(ob_get_clean());
        }

        if ($this->arConfig['IS_DROPDOWN_ADDRESS']) {
            ob_start();
            Solution::showAddress([
                'CLASS' => 'phones__dropdown-value color_dark',
                'SHOW_SVG' => false,
                'TITLE' => Loc::getMessage('ADDRESS'),
                'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
                'WRAPPER' => 'phones__dropdown-item phones__dropdown-item--address',
                'FONT_SIZE' => '14',
            ]);
            $arAdditioonalDropdown['ADDRESS'] = trim(ob_get_clean());
        }

        if ($this->arConfig['IS_DROPDOWN_SCHEDULE']) {
            ob_start();
            Solution::showSchedule([
                'CLASS' => 'phones__dropdown-value color_dark',
                'SHOW_SVG' => false,
                'TITLE' => Loc::getMessage('SCHEDULE'),
                'TITLE_CLASS' => 'phones__dropdown-title font_13 secondary-color',
                'WRAPPER' => 'phones__dropdown-item phones__dropdown-item--schedule',
                'FONT_SIZE' => '14',
            ]);
            $arAdditioonalDropdown['SCHEDULE'] = trim(ob_get_clean());
        }

        if ($this->arConfig['IS_DROPDOWN_SOCIAL']) {
            ob_start();
            include $_SERVER['DOCUMENT_ROOT'].SITE_DIR.'include/header/phones-social.info.php';
            $arAdditioonalDropdown['SOCIAL'] = trim(ob_get_clean());
        }
    }
}
