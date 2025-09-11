<?php

namespace Design2u\Syncms\Logger;

use Bitrix\Main\Diag\LogFormatterInterface;
use Bitrix\Main\Type\DateTime;

class Formatter implements LogFormatterInterface
{
    public function format($message, array $context = []): string
    {
        $arMessage = [];
        $date = new DateTime();
        $arMessage[] = $date->format('[H:i:s d-m-Y]');

        if (is_array($message)) {

        } elseif (is_string($message) && !empty($context)) {
            $arMessage[] = str_replace(array_map(function ($key) {
                return "{" . $key . "}";
            }, array_keys($context)), array_values($context), $message);
        } else {
            $arMessage[] = $message;
        }

        return implode(' ', $arMessage) . "\n";
    }
}