<?php
namespace Aspro\Premier\Product;

use Aspro\Functions\CAsproPremier as SolutionFunctions;

class Template
{
	const VIEW_DETAIL = 'detail';
	const VIEW_BLOCK = 'block';
	const VIEW_LIST = 'list';

	protected static function getViewType(string $view = '')
	{
		return match ($view) {
			static::VIEW_DETAIL => static::VIEW_DETAIL,
			static::VIEW_LIST => static::VIEW_LIST,
			default => static::VIEW_BLOCK,
		};
	}

	public static function showProps(array $options = [], ?array $properties = [], ?int &$counter = 0)
	{
		if (empty($properties)) return;

		$config = array_merge([
			'VIEW' => 'block',
			'ITEM_PROP' => false,
			'COUNT_VISIBLE_PROPS' => false,
		], $options);

		foreach ($properties as $prop) {
			if (
				$config['COUNT_VISIBLE_PROPS'] !== false
				&& $counter >= $config['COUNT_VISIBLE_PROPS']
			) {
				return;
			}

			if (empty($prop['VALUE'])) continue;

			$propValue = $prop["DISPLAY_VALUE"] ?: $prop['VALUE'];
			$propValue = implode(', ', (array)$propValue);
			$propHint = $prop['HINT'] ?? '';

			static::showPropView($config, $prop['NAME'], $propValue, $propHint);

			if ($config['COUNT_VISIBLE_PROPS'] !== false) {
				$counter++;
			}
		}
	}

	public static function showPropView(array $options = [], string $propTitle = '', string $propValue = '', string $propHint = '')
	{
		$config = array_merge([
			'VIEW' => 'block',
			'ITEM_PROP' => false,
		], $options);

		SolutionFunctions::showBlockHtml([
			'FILE' => 'product/props_catalog_'.static::getViewType($config['VIEW']).'.php',
			'PROP_TITLE' => $propTitle ?: '#PROP_TITLE#',
			'PROP_VALUE' => $propValue ?: '#PROP_VALUE#',
			'HINT' => $propHint,
			'JS_CLASS' => $config['ITEM_PROP'] ? 'js-replace-prop' : 'js-prop',
			'PARAMS' => $config
		]);
	}
}
