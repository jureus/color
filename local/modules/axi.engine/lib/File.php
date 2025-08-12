<?php

namespace Axi;

use CFile;

class File
{
	public const SIZES_MAP = [
		'XS' => ["width" => 70, "height" => 70],
		'SM' => ["width" => 110, "height" => 110],
		'MD' => ["width" => 220, "height" => 220],
		'LG' => ["width" => 400, "height" => 400],
		'XL' => ["width" => 1000, "height" => 1000],
	];

	/**
	 * @param $fileId int|string from b_file
	 * @param $arSizes array of allowed sizes [XS, SM, MD, LG, XL]
	 *
	 * @return array
	 */
	public static function getImageVariants($fileId, array $arSizes = ['XS', 'SM', 'MD', 'LG', 'XL']): array
	{
		$arResult = [];
		foreach ($arSizes as $size) {
			$arResult[$size] = CFile::ResizeImageGet(
				$fileId,
				self::SIZES_MAP[$size],
				BX_RESIZE_IMAGE_PROPORTIONAL_ALT
			)['src'];
		}

		return $arResult;
	}

	public static function getClassesFilePath($arClasses): array
	{
		$arResult = [];
		foreach ($arClasses as $class) {
			$reflection       = new \ReflectionClass($class);
			$arResult[$class] = $reflection->getFileName();
		}

		return $arResult;
	}
}
