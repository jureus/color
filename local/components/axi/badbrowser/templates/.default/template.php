<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 * @var array $arResult
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @global CDatabase $DB
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $templateFile
 * @var string $templateFolder
 * @var string $componentPath
 * @var CBitrixComponent $component
 */
?>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
<head>
    <meta http-equiv="content-type" content="text/html; charset=windows-1251">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= Loc::getMessage('ABB_YOUR_BROSER_IS_OLD') ?> &mdash; <?= $arResult['SITE_INFO']['NAME'] ?></title>
    <?php $APPLICATION->ShowHead(true); ?>
</head>
<body>
<div class="away_wrap page_block">
    <div class="away_head">
        <a href="/" class="away_logo"></a>
    </div>
    <div class="away_content bad_browser">
        <h2><?= Loc::getMessage('ABB_YOUR_BROSER_IS_OLD') ?></h2>
        <div>
            <?= Loc::getMessage('ABB_DESRIPTION') ?>
            <div class="good_browsers">
                <a href="https://www.mozilla.org/" target="_blank" class="good_browser">
                    <div class="browser_icon firefox"></div>
                    <?= Loc::getMessage('ABB_FIREFOX') ?>
                </a>
                <a href="https://browser.yandex.ru/"
                   target="_blank" class="good_browser">
                    <div class="browser_icon yandex"></div>
                    <?= Loc::getMessage('ABB_YANDEX') ?>
                </a>
                <a href="https://www.google.com/chrome/" target="_blank" class="good_browser">
                    <div class="browser_icon chrome"></div>
                    <?= Loc::getMessage('ABB_CHROME') ?>
                </a>
                <a href="https://www.opera.com/" target="_blank" class="good_browser">
                    <div class="browser_icon opera"></div>
                    <?= Loc::getMessage('ABB_OPERA') ?>
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
