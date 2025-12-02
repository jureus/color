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
		$assets->addString('<meta name="format-detection" content="telephone=no"/>');
		$assets->addString('<meta name="author" content="web-studio «AXI»"/>');
		$assets->addString('<meta name="cmsmagazine" content="3409e31470885128bfae3a42b9f15a2b"/>');
		$assets->addString('<meta name="yandex-verification" content="5e78a3bff122a475"/>');
		$assets->addString('<meta name="google-site-verification" content="Zs4UGHQBlcxD4-cUrhP7XVhGJt_SMwT-xf7a8GJeZdM"/>');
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

			$nodesLogo = $doc->querySelectorAll('.header .logo');
			foreach ($nodesLogo as $nodeLogo) {
				$logoLink      = $nodeLogo->querySelector('a');
				$linkInnerHtml = $logoLink->getInnerHtml();
				$linkClass     = $logoLink->getClassName();

				$logoSpan = $doc->createElement('span');
				$logoSpan->setInnerHtml($linkInnerHtml);
				$logoSpan->setClassName($linkClass);

				$nodeLogo->setInnerHtml('');
				$nodeLogo->appendChild($logoSpan);

				$content = $doc->saveHTML();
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
