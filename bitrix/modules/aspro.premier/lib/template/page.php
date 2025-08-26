<?php

namespace Aspro\Premier\Template;

use Aspro\Functions\CAsproPremier as SolutionFunctions;
use Aspro\Premier\Functions\Extensions;
use Bitrix\Main\Web\Json;

class Page
{
    public static function setLinkedBlocks(array $arResult = [], array $arParams = [], array &$templateData = [], array $arCrossLinked = [])
    {
        foreach ($arResult['DISPLAY_PROPERTIES'] as $code => $arFields) {
            if (strpos($code, 'LINK_') !== false) {
                $arLinked = [$code];
                if ($code === 'LINK_GOODS' && $arResult['DISPLAY_PROPERTIES']['LINK_GOODS_FILTER']) {
                    $arLinked[] = 'LINK_GOODS_FILTER';
                }

                $code = match ($code) {
                    'LINK_LANDINGS' => 'COLLECTIONS',
                    default => $code,
                };

                $templateData[str_replace('LINK_', '', $code)] = SolutionFunctions::getCrossLinkedItems($arResult, $arLinked, $arCrossLinked, $arParams);
            }
        }
    }

    public static function showCountdown(?bool $isShow = false)
    {
        if (!$isShow) {
            return;
        }

        $obScript = Json::encode([
            'appear' => ['.countdown'],
            'add' => Extensions::get('countdown'),
        ]);

        echo <<<SCRIPT
        <script>
            window.initCountdown?.();

            BX.Aspro.Loader.once($obScript);
        </script>
        SCRIPT;
    }
}
