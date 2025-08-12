<?php

namespace Axi\B24;

use Axi\Fields;
use Bitrix\Main\IO\File;
use Bitrix\Main\Security\Random;

class Disk extends Rest
{
	public static function addSubfolder($parentId, $name): array
	{
		$arData = [
			"id"   => $parentId,
			"data" => [
				"NAME" => $name,
			],
		];

		return self::query('disk.folder.addsubfolder', $arData);
	}

	/**
	 * @param int|string $fileSrc  b_file ID or relative SRC
	 * @param int $folderId  B24 disk folder ID
	 *
	 * @return array
	 * @throws \Bitrix\Main\ArgumentNullException
	 * @throws \Bitrix\Main\ArgumentTypeException
	 * @throws \Bitrix\Main\IO\FileNotFoundException
	 * @throws \Bitrix\Main\SystemException
	 */
	public static function uploadLocalFileToFolder(int|string $fileSrc, int $folderId): array
	{
		if (is_numeric($fileSrc)) {
			$arFile = \CFile::GetByID($fileSrc)->Fetch();
			if (!empty($arFile['SRC'])) {
				$fileSrc = $arFile['SRC'];
			}
		}
		$path = \Bitrix\Main\IO\Path::convertRelativeToAbsolute($fileSrc);
		$file = new File($path);
		if ($file->isReadable()) {
			$content = $file->getContents();
			if (empty($name)) {
				$prefix = time() . '-';
				$prefix .= Random::getInt(100, 999) . '-';
				$name   = Fields::translit($prefix . $file->getName()) . '.' . $file->getExtension();
			}
		} else {
			return ['FILE_NOT_FOUND' => $fileSrc];
		}

		return self::uploadContentToFolder($content, $name, $folderId);
	}

	public static function uploadContentToFolder(string $content, string $name, int $folderId): array
	{
		$arData = [
			"id"          => $folderId,
			"fileContent" => base64_encode($content),
			"data"        => [
				"NAME" => $name,
			],
		];

		return self::query('disk.folder.uploadfile', $arData);
	}
}