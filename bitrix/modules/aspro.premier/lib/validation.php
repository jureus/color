<?php

namespace Aspro\Premier;

use CPremier as Solution;
use Bitrix\Main\IO\File;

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

        $isSolutionLicense = Solution::getFrontParametrValue('LICENCE_TYPE') !== 'BITRIX';
        if ($isSolutionLicense) {
            return static::checkSolutionAgreement();
        }

        $isBitrixAgreementSelected = (bool) Solution::getFrontParametrValue('AGREEMENT');
        return $isBitrixAgreementSelected;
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

    public static function checkSolutionAgreement(): bool
    {
        $path = static::getSolutionLicensePath();
        if (File::isFileExists($path)) {
            return strlen(trim(strip_tags(File::getFileContents($path)))) > 0;
        }

        return false;
    }

    public static function getSolutionLicensePath(): string
    {
        $path = \Bitrix\Main\Application::getInstance()->getDocumentRoot().SITE_DIR.'include/licenses_text.php';
        return str_replace('//', '/', $path);
    }
}
