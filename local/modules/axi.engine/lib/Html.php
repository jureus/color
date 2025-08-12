<?php

namespace Axi;

class Html
{
	public static function compileClass($baseClass, $arMods = [])
	{
		$class = $baseClass;
		foreach ($arMods as $mod) {
			$class .= " {$baseClass}--{$mod}";
		}

		return $class;
	}
}
