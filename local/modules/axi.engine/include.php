<?php

const AXI_ENGINE_CLASSES_PATH = __DIR__ . '/lib/';

@include_once "composer/vendor/autoload.php";

require_once "include/polyfills.php";
require_once "include/constants.php";
require_once "include/functions.php";
require_once "include/autoload.php";
require_once "include/handlers.php";
require_once "include/agents.php";

global $APPLICATION;
$APPLICATION->IncludeComponent('axi:badbrowser', '', [], ['HIDE_ICONS' => 'Y']);
