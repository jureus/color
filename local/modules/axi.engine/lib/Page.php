<?php

namespace Axi;

use Bitrix\Main\Context;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Web\DOM\Document;
use Bitrix\Main\Web\DOM\DocumentType;

class Page
{
	public static function isAdmin(): bool
	{
		$request = Context::getCurrent()->getRequest();

		return $request->isAdminSection();
	}

	public static function addCustomMeta(): void
	{
		$assets = Asset::getInstance();
		$assets->addString('<meta http-equiv="X-UA-Compatible" content="IE=edge"/>');
		$assets->addString('<meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE"/>');
		$assets->addString('<meta name="format-detection" content="telephone=no"/>');
		$assets->addString('<meta name="author" content="web-studio «AXI»"/>');
		$assets->addString('<meta name="cmsmagazine" content="3409e31470885128bfae3a42b9f15a2b"/>');
		$assets->addString('<meta name="yandex-verification" content=""/>');
	}

	public static function removeLogoLinkOnMainPage(&$content): void
	{
		global $APPLICATION;
		$isFrontPage = $APPLICATION->GetCurPage(true) == '/index.php';

		if ($isFrontPage) {
			$doc     = new Document();
			$docType = new DocumentType();
			$docType->setOwnerDocument($doc);
			$doc->appendChild($docType);
			$doc->loadHTML($content);
			$nodesLogo = $doc->querySelectorAll('.header_wrap .logo');
			foreach ($nodesLogo as $nodeLogo) {
				$oldLogoHtml = trim($nodeLogo->getInnerHTML());

				$logoLink      = $nodeLogo->querySelector('a');
				$linkInnerHtml = $logoLink->getInnerHtml();
				$linkClass     = $logoLink->getClassName();

				$logoSpan = $doc->createElement('span');
				$logoSpan->setInnerHtml($linkInnerHtml);
				$logoSpan->setClassName($linkClass);

				$nodeLogo->setInnerHtml('');
				$nodeLogo->appendChild($logoSpan);

				$content = str_replace($oldLogoHtml, $nodeLogo->getInnerHTML(), $content);
			}
		}
	}

	public static function replaceformLicenceLink(&$content): void
	{
		$content = str_replace('/include/licenses_detail.php', '/legal-info/privacy-policy/', $content);
	}

	public static function setCanonical(): void
	{
		if (self::isAdmin()) {
			return;
		}

		global $APPLICATION;
		$canonical = $APPLICATION->GetProperty("canonical");
		if (empty($canonical) && !defined('ERROR_404')) {
			$url = App::getInstance()->getUrl();
			$APPLICATION->SetPageProperty("canonical", $url);
		}
	}
}
