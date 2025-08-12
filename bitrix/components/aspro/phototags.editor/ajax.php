<?
namespace Aspro\Phootags\Components;

use Bitrix\Main\Loader,
	Bitrix\Main\Localization\Loc,
	Bitrix\Main\Web\Json,
	Bitrix\Main\SystemException,
	Aspro\Phototags\General,
	Aspro\Phototags\ORM\TagsTable;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);

$lang = isset($_REQUEST['lang']) ? trim($_REQUEST['lang']) : LANGUAGE_ID;
Loc::setCurrentLang($lang);
Loc::loadMessages(__FILE__);

class EditorController extends \Bitrix\Main\Engine\Controller {
	const moduleId = 'aspro.phototags';

	public function configureActions() {
		return [
			'saveTags' => [
				'prefilters' => [],
			],
			'deleteTag' => [
				'prefilters' => [],
			],
			'reloadInfoContent' => [
				'prefilters' => [],
			],
		];
	}

	protected function includeModules() {
		if (!Loader::includeModule(static::moduleId)) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_MODULE_NOT_INSTALLED'));
		}

		Loader::includeModule('iblock');
	}

	protected function checkSession($sessid) {
		if ($sessid !== bitrix_sessid()) {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_BAD_SESSID'));
		}
	}

	protected function generateTagXmlId($elementXmlId, $fileHash) {
		$xmlId = '';

		do {
			$rand = \Bitrix\Main\Security\Random::getString(TagsTable::XML_ID_RAND_PART_LENGTH);	
			$xmlId = $elementXmlId.'_'.$rand.'_'.$fileHash;

			$tag = TagsTable::getList([
				'filter' => [
					'=XML_ID' => $xmlId,
				],
				'limit' => 1,
				'select' => ['ID'],
			]);
		}
		while ($tag->fetch());

		return $xmlId;
	}

	public function saveTagsAction($tags, $sessid, $lang) {
		$this->checkSession($sessid);
		$this->includeModules();

		$tagsData = $elementsXmlIdById = [];
		$tags = Json::decode(urldecode($tags));
		$tags = is_array($tags) ? $tags : [];

		foreach ($tags as $i => $arTag) {
			$elementId = intval(isset($arTag['elementId']) ? $arTag['elementId'] : 0);
			$elementId = $elementId > 0 ? $elementId : null;

			$elementsXmlIdById[$elementId] = null;
		}

		// collect XML_ID of elements
		if ($elementsXmlIdById) {
			$dbRes = \CIBlockElement::getList(
				[],
				[
					'ID' => array_keys($elementsXmlIdById),
				],
				false,
				false,
				[
					'ID',
					'XML_ID',
				]
			);
			while ($arElement = $dbRes->Fetch()) {
				// TODO: create $arElement['XML_ID'] if empty
				$elementsXmlIdById[$arElement['ID']] = $arElement['XML_ID'];
			}
		}

		foreach ($tags as $i => $arTag) {
			$id = $arTag['id'];
			
			$elementId = intval(isset($arTag['elementId']) ? $arTag['elementId'] : 0);
			$elementId = $elementId > 0 ? $elementId : null;
			$elementXmlId = $elementsXmlIdById[$elementId] ?? '';

			$fileId = intval(isset($arTag['fileId']) ? $arTag['fileId'] : 0);
			$fileId = $fileId > 0 ? $fileId : null;
			$fileHash = $fileId ? General::getFileHash($fileId) : '';

			$field = $arTag['field'] ?? '';

			$x = isset($arTag['x']) ? floatval($arTag['x']) : 0;
			$y = isset($arTag['y']) ? floatval($arTag['y']) : 0;

			$productId = intval(isset($arTag['productId']) ? $arTag['productId'] : 0);
			$productId = $productId > 0 ? $productId : null;

			$title = $arTag['title'] ?? '';
			$_saveIndex = $arTag['_saveIndex'] ?? $i;

			$arTag = [
				'ELEMENT_ID' => $elementId,
				'FILE_ID' => $fileId,
				'FIELD' => $field,
				'X' => $x,
				'Y' => $y,
				'PRODUCT_ID' => $productId,
				'TITLE' => $title,
			];

			$tag = null;
			if ($id) {
				$tag = TagsTable::getByPrimary($id)->fetchObject();
				if ($tag) {
					if (
						$elementId != $tag->getElementId() ||
						$fileId != $tag->getFileId()
					) {
						$xmlId = $arTag['XML_ID'] = $this->generateTagXmlId($elementXmlId, $fileHash);
						$arTag['XML_ID'] = $xmlId;
					}

					$result = TagsTable::update($id, $arTag);
				}
			}

			if (!$tag) {
				$xmlId = $arTag['XML_ID'] = $this->generateTagXmlId($elementXmlId, $fileHash);
				$arTag['XML_ID'] = $xmlId;

				$result = TagsTable::add($arTag);
			}

			if ($result->isSuccess()) {
				$id = $result->getId();
				$tag = TagsTable::getByPrimary($id)->fetchObject();
				$tag->fill();

				$tagsData[$_saveIndex] = [
					'_saveIndex' => $_saveIndex,
					'id' => $tag['ID'],
					'xmlId' => $tag['XML_ID'],
					'elementId' => $tag['ELEMENT_ID'],
					'fileId' => $tag['FILE_ID'],
					'field' => $tag['FIELD'],
					'x' => round(floatval($tag['X']), TagsTable::COORDS_PRECISION),
					'y' => round(floatval($tag['Y']), TagsTable::COORDS_PRECISION),
					'productId' => $tag['PRODUCT_ID'],
					'title' => $tag['TITLE'],
				];
			}
			else {
				$errors = $result->getErrorMessages();
				throw new SystemException(reset($errors));
			}
		}

		return $tagsData;
	}

	public function deleteTagAction($id, $sessid, $lang) {
		$this->checkSession($sessid);
		$this->includeModules();

		if ($id) {
			$result = TagsTable::delete($id);
			if (!$result->isSuccess()) {
				$errors = $result->getErrorMessages();
				throw new SystemException(reset($errors));
			}
		}
		else {
			throw new SystemException(Loc::getMessage('ASPRO_PHOTOTAGS_EDITOR_ERROR_INVALID_TAGID'));
		}

		return true;
	}

	public function reloadInfoContentAction($cntTags, $cntFiles, $cntProducts) {
		$this->includeModules();

		return \Aspro\Phototags\Property\Phototags::getInfoContent($cntTags, $cntFiles, $cntProducts);
	}
}