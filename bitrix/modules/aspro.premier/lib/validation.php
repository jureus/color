<?php

namespace Aspro\Premier;

use CPremier as Solution;

class Validation
{
    public static function isSolutionForm(): bool
    {
        if (defined('ADMIN_SECTION')) {
            return false;
        }

        if (!isset($_REQUEST[static::getFormFieldName()]) && !isset($_REQUEST['order'][static::getFormFieldName()])) {
            return false;
        }

        return true;
    }

    public static function isAgreementsRequired(): bool
    {
        if (Solution::getFrontParametrValue('SHOW_LICENCE') === 'N') {
            return false;
        }

        $isAsproLicense = Solution::getFrontParametrValue('LICENCE_TYPE') !== 'BITRIX';
        $isBitrixAgreementSelected = (bool) Solution::getFrontParametrValue('AGREEMENT');

        return $isAsproLicense || $isBitrixAgreementSelected;
    }

    public static function isCaptchaOnSubscribeRequired(): bool
    {
        return Solution::getFrontParametrValue('CAPTCHA_ON_SUBSCRIBE') === 'Y';
    }

    public static function getFormField(): string
    {
        return '<input type="hidden" name="'.static::getFormFieldName().'">';
    }

    public static function getFormFieldName(): string
    {
        return Solution::partnerName.'_'.Solution::solutionName.'_form_validate';
    }
}
